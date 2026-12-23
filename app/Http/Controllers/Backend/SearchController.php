<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Searchs;
use App\Models\Language;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\SearchsRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class SearchController extends Controller
{

    private $searchsRepository;
    private $langIdDefault;
    private $lang;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(SearchsRepositoryInterface $searchsRepository)
    {
        $this->middleware('permission:search-list', ['only' => ['index', 'show']]);
        $this->searchsRepository = $searchsRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'search');
        View::share('titlePrefix', 'Tìm kiếm');
        View::share('descriptionPage', 'Tìm kiếm');

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = "Quản lý";
        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data" => "id",
                    "name" => "id",
                    "filter" => [
                        'label' => "ID",
                        "type" => "number"
                    ]
                ],
                [
                    "label" => "Đếm",
                    "data" => "count",
                    "name" => "Count",
                ],
                [
                    "label" => "Tên",
                    "data" => "name",
                    "name" => "name",
                    "filter" => [
                        'label' => "Từ khóa",
                        "type" => "text",
                        "class" => "multiple-remove",
                        "multiple" => "multiple=\"multiple\"",
                    ],
                ]
//                [
//                    "label" => "Action",
//                    "data" => "action",
//                    "name" => "action",
//                    "orderable" => false,
//                    "searchable" => false,
//                ],
            ],
            'order' => [0, 'desc'],
            'export' => [
                'excel' => [
                    'text' => '<i class="bi bi-box-arrow-down"></i>Export Search',
                    'titleAttr' => 'Excel CV',
                    'title' => 'Export-search',
                ]
            ],
            'url' => route('admin.search.show', ['index'])
        ];

        $configJson = json_encode($config, true);
        return view('backend.partials.page.index', compact('title', 'configJson', 'config'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $action = 'store';
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $title = "Thêm mới";
        $cate = getCate();


        return view('backend.partials.page.create_edit', compact('title', 'action', 'language'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate([
            'keyword_lang_vi' => 'required'
        ]);

        DB::beginTransaction();

        try {

            $data = $request->all();
            if (!isset($data['status']))
                $data['status'] = EnumCommon::STATUS_INACTIVE;

            $searchSuggest = $this->searchsRepository->create($data);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $searchSuggest->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.search.create')
                ->with('error', $messaggio)->withInput();
        }


        return redirect()->route('admin.search.index')
            ->with('success', 'Search Suggest created successfully.');
    }

    /**
     * Display the specified resource.
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {

        if ($request->ajax()) {
            //$request->merge(['length' => 1]);

            ini_set('memory_limit', '-1');

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->searchsRepository->paginate($start, $pageSize);

            $count_total = $this->searchsRepository->count([], []);
            $query = Searchs::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();


            return Datatables::of($data)->addIndexColumn()
                ->addColumn('token', function () {
                    return csrf_token();
                })->filter(function ($query) use ($request) {
                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })->with([
                    "recordsTotal" => $count_total,
                    "recordsFiltered" => $countFilter,
                ])
                ->rawColumns(['action'])
                ->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.search.index')->with('error', 'Search Suggest không tồn tại');
        }

        $searchSuggest = $this->searchsRepository->findById($id);
        $searchSuggest->detail->toArray();

        if (!$searchSuggest)
            return redirect()->route('admin.search.index')
                ->with('error', 'Search Suggest không tồn tại');

        return view('backend.partials.page.show', compact('searchSuggest'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Search $searchSuggest
     * @return \Illuminate\Http\Response
     */
    public function edit(Search $searchSuggest)
    {
        $action = 'update';
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $title = "Cập nhật";
        $item = $searchSuggest;
        $itemDetail = [];
        foreach ($searchSuggest->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }


        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'itemDetail', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Search $searchSuggest
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Search $searchSuggest)
    {
        request()->validate([
            'keyword_lang_vi' => 'required'
        ]);

        $data = $request->all();
        if (!isset($data['status']))
            $data['status'] = EnumCommon::STATUS_INACTIVE;

        $this->searchsRepository->update($searchSuggest->id, $data);

        $dataDetail = getDetail($data);

        if ($dataDetail) {
            foreach ($dataDetail as $k => $detail) {
                $language = DB::table('language')->where('code', '=', $k)->first();
                $searchSuggest->detail()->where('language_id', '=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.search.index')
            ->with('success', 'Search Suggest updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        //User::find($id)->delete();
        $input = $request->all();

        $cate = $this->searchsRepository->findById($input['id']);
        if ($cate) {
            if ($cate->{$input['name']} == StatusEnum::ACTIVATED()->value || $cate->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $cate->{$input['name']};
            $cate->update($input);
        }

        return true;
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (isset($searchBy) && !empty($searchBy)) {

            foreach ($searchBy as $val) {

                // need
                $val = formatParrams($val);

                if (key($val) == 'name')
                {
                    $query->orWhereRaw("`name` like '%" . addslashes($val['name']) . "%'");

                }
                if (key($val) == 'id')
                    $query->where(['id' => $val['id']]);
            }
        }
        if (!empty($value)) {
            $this->_filterColumn('name', $value, $query);
            $this->_filterColumn('id', $value, $query);
        }

    }

    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->orWhereRaw("`name` like '%" . addslashes($keyword) . "%'");
        }
        if ($column == 'id') {
            $query->orWhere('id', $keyword);
        }
    }
}

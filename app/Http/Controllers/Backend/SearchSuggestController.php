<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\SearchSuggest;
use App\Models\Language;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\SearchSuggestRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Artisan;

class SearchSuggestController extends Controller
{

    private $searchSuggestRepository;
    private $langIdDefault;
    private $lang;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(SearchSuggestRepositoryInterface $searchSuggestRepository)
    {
        $this->middleware('permission:search-suggest-list|search-suggest-create|search-suggest-edit|search-suggest-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:search-suggest-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:search-suggest-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:search-suggest-publisher', ['only' => ['destroy']]);
        $this->searchSuggestRepository = $searchSuggestRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'search-suggest');
        View::share('titlePrefix', 'Tìm kiếm gợi ý');
        View::share('descriptionPage', 'Tìm kiếm gợi ý');

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();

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
                    "label" => "Từ khóa",
                    "data" => "name",
                    "name" => "name",
                    "filter" => [
                        'label' => "Từ khóa",
                        "type" => "text",
                        "class" => "multiple-remove",
                        "multiple" => "multiple=\"multiple\"",
                    ],
                ],
                [
                    "label" => "Url",
                    "data" => "value",
                    "name" => "value",
                ],
                [
                    "label" => "Trạng thái",
                    "data" => "status",
                    "name" => "status",
                    "renderHtml" => $user->can('search-suggest-publisher') ?  'switch' : 'badge',
                ],
                [
                    "label" => "Hành động",
                    "data" => "action",
                    "name" => "action",
                    "orderable" => false,
                    "searchable" => false,
                ],
            ],
            'order' => [0, 'desc'],
            'url' => route('admin.search-suggest.show', ['index'])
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
            'name_lang_vi' => 'required'
        ]);

        DB::beginTransaction();

        try {

            $data = $request->all();

            $user = Auth::user();
            if(!$user->can('search-suggest-publisher'))
                $data['status'] = 0;

            $searchSuggest = $this->searchSuggestRepository->create($data);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $searchSuggest->detail()->create($detail);
                }
            }
            //Artisan::call('tntsearch:import', ['model' => 'App\\Models\\SearchSuggestDetail']);
            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.search-suggest.create')
                ->with('error', $messaggio)->withInput();
        }


        return redirect()->route('admin.search-suggest.index')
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

            ini_set('memory_limit', '-1');

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->searchSuggestRepository->paginate($start, $pageSize);

            $count_total = $this->searchSuggestRepository->count([], []);
            $query = SearchSuggest::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();


            return Datatables::of($data)->addIndexColumn()
                ->addColumn('token', function () {
                    return csrf_token();
                })->filter(function ($query) use ($request) {
                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })->addColumn('status', function ($row) {

                    $user = Auth::user();
                    if(!$user->can('search-suggest-publisher')){
                        if($row->status == 0 ){
                            $temps[] = [
                                'data' => 'Off',
                                'class' =>  'bg-secondary',
                            ];
                        }else{
                            $temps[] = [
                                'data' => 'On',
                                'class' =>  'bg-success' ,
                            ];
                        }

                        return $temps;
                    }
                    return $row->status;
                })->addColumn('name', function ($row) use ($request) {
                    $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();
                    return $temps->name;
                })->addColumn('value', function ($row) use ($request) {
                    $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();
                    return $temps->value;
                })->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.search-suggest.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';
                    $user = Auth::user();
                    if ($user->can('search-suggest-create'))
                        $btn .= '<a href="' . route('admin.search-suggest.edit', $row->id) . '" class="btn btn-info btn-sm">Edit</a>';

                    return $btn;
                })
                ->with([
                    "recordsTotal" => $count_total,
                    "recordsFiltered" => $countFilter,
                ])
                ->rawColumns(['action'])
                ->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.search-suggest.index')->with('error', 'Search Suggest không tồn tại');
        }

        $searchSuggest = $this->searchSuggestRepository->findById($id);
        $searchSuggest->detail->toArray();

        if (!$searchSuggest)
            return redirect()->route('admin.search-suggest.index')
                ->with('error', 'Search Suggest không tồn tại');

        return view('backend.partials.page.show', compact('searchSuggest'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\SearchSuggest $searchSuggest
     * @return \Illuminate\Http\Response
     */
    public function edit(SearchSuggest $searchSuggest)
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
     * @param \App\SearchSuggest $searchSuggest
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SearchSuggest $searchSuggest)
    {
        request()->validate([
            'name_lang_vi' => 'required'
        ]);

        $data = $request->all();

        $user = Auth::user();
        if(!$user->can('search-suggest-publisher'))
            unset($data['status']);

        $this->searchSuggestRepository->update($searchSuggest->id, $data);

        $dataDetail = getDetail($data);

        if ($dataDetail) {
            foreach ($dataDetail as $k => $detail) {
                $language = DB::table('language')->where('code', '=', $k)->first();
                $searchSuggest->detail()->where('language_id', '=', $language->id)->update($detail);
            }
        }
        //Artisan::call('tntsearch:import', ['model' => 'App\\Models\\SearchSuggestDetail']);

        return redirect()->route('admin.search-suggest.index')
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

        $cate = $this->searchSuggestRepository->findById($input['id']);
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
                    $query->whereIn('id', function ($query) use ($val) {
                        $query->select(DB::raw('search_suggest_id'))
                            ->from('search_suggest_detail')
                            ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                            ->whereRaw("`name` like '%" . $val[key($val)] . "%'");
                    });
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

    function _filterColumn($column, $name, &$query)
    {

        if ($column == 'name') {
            $query->orWhereIn('id', function ($query) use ($name) {
                $query->select(DB::raw('search_suggest_id'))
                    ->from('search_suggest_detail')
                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%" . $name . "%'");
            });
        }
        if ($column == 'id') {
            $query->orWhere('id', $name);
        }
    }
}

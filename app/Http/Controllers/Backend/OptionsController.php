<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Options;
use App\Models\Language;
use App\Repository\OptionsRepositoryInterface;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class OptionsController extends Controller
{

    private $optionsRepository;
    private $langIdDefault;
    private $lang;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(OptionsRepositoryInterface $optionsRepository)
    {
        $this->middleware('permission:options-list|options-create|options-edit|options-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:options-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:options-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:options-publisher', ['only' => ['destroy']]);
        $this->optionsRepository = $optionsRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'options');
        View::share('titlePrefix', 'Thuộc tính');
        View::share('descriptionPage', 'Thuộc tính');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->get('reset') == 1)
             $request->session()->put('filter', json_encode([], true));

        $tmp= json_decode($request->session()->get('filter'), true);

        $data = [];
        if(is_array($tmp)){
            foreach ($tmp as $val){
                foreach ($val as $k => $v){
                    $data[$k] = $v;
                }
            }
        }

        $user = Auth::user();

        $title = "Quản lý";
        $type = config('global.type_career');
        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data" => "id",
                    "name" => "id",
                ],
                [
                    "label" => "Tên",
                    "data" => "name",
                    "name" => "name",
                ],
//                [
//                    "label" => "Nổi bật",
//                    "data" => "featured",
//                    "name" => "featured",
//                    "renderHtml" => 'switch',
//                ],
                [
                    "label" => "Loại",
                    "data" => "type",
                    "name" => "type",
                    "filter" => [
                        'label' => "Loại",
                        "type" => "select",
//                        "class" => "multiple-remove",
//                        "multiple" => "multiple=\"multiple\"",
                        'data' => $type,
                        'value' => isset($data["type"]) ? $data["type"] : 0
                    ],
                ],
                [
                    "label" => "Trạng thái",
                    "data" => "status",
                    "name" => "status",
                    "renderHtml" => $user->can('options-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.options.show', ['index']),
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

        $type = config('global.type_career');

        return view('backend.partials.page.create_edit', compact('title', 'action', 'type', 'language'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate([
            'type' => 'required',
            'name_lang_vi' => 'required',
        ], [
            'name_lang_vi.required' => 'Vui lòng nhập Tên!',
            'type.required' => 'Vui lòng nhập Loại!',
        ]);

        DB::beginTransaction();

        try {

            $data = $request->all();

            $user = Auth::user();
            if(!$user->can('options-publisher'))
                $data['status'] = 0;

            $province = $this->optionsRepository->create($data);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $province->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.options.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.options.index')->with('success', 'Options created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if ($request->ajax()) {

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->optionsRepository->paginate($start, $pageSize);
            $count_total = $this->optionsRepository->count([], []);
            $query = Options::query();

            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if(!$user->can('options-publisher')){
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
            })->addColumn('parent_id', function ($row) {

                $provinces = Options::where(['id' => $row->parent_id])
                    ->with('detail', function ($query) {
                        $query->where('language_id', $this->langIdDefault);
                    })->get();

                $temp = !$provinces->isEmpty() ? $provinces->first()->detail->first()->name : '--';

                return $temp;
            })->addColumn('name', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->name : '';
            })->addColumn('type', function ($row) {
                $type = config('global.type_career');

                return $type[$row['type']];
            })->addColumn('action', function ($row) {
                $btn = '<a href="' . route('admin.options.show', $row->id)
                    . '" class="btn btn-primary btn-sm">View</a> ';
                $user = Auth::user();
                if ($user->can('options-create')) {
                    $btn .= '<a href="' . route('admin.options.edit', $row->id)
                        . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->filter(function ($query) use ($request) {
                $this->_filter($request['searchBy'], $request['search']['value'], $query);
            })->with([
                "recordsTotal" => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.options.index')->with('error', 'Options không tồn tại');
        }

        $options = $this->optionsRepository->findById($id);
        $options->detail->toArray();

        if (!$options) {
            return redirect()->route('admin.options.index')->with('error', 'Options không tồn tại');
        }

        return view('backend.partials.page.show', compact('options'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Options $option
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Options $option)
    {
        $action = 'update';
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $title = "Cập nhật";

        $item = $option;
        $itemDetail = [];

        foreach ($option->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }
        $type = config('global.type_career');

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'itemDetail', 'type', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Options $province
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        request()->validate([
            'type' => 'required',
            'name_lang_vi' => 'required',
        ], [
            'name_lang_vi.required' => 'Vui lòng nhập Tên!',
            'type.required' => 'Vui lòng nhập Loại!',
        ]);


        $data = $request->all();

        $user = Auth::user();
        if(!$user->can('options-publisher'))
            unset($data['status']);

        $page = $this->optionsRepository->findById($id);

        if (!$page) {
            return redirect()->route('admin.career.index')->with('error', 'career không tồn tại');
        }

        $this->optionsRepository->update($id, $data);
        $dataDetail = getDetail($data);

        if ($dataDetail) {
            foreach ($dataDetail as $k => $detail) {
                $language = DB::table('language')->where('code', '=', $k)->first();
                $page->detail()->where('language_id', '=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.options.index')->with('success', 'Options updated successfully');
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

        $province = $this->optionsRepository->findById($input['id']);
        if ($province) {
            if ($province->{$input['name']} == StatusEnum::ACTIVATED()->value || $province->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $province->{$input['name']};
            $province->update($input);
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

                if(key($val) == 'type'){
                    $query->where('type', $val['type']);
                }

            }
        }

        if (!empty($value)) {
            if(is_numeric($value)){
                $this->_filterColumn('id', $value, $query);
            }else{
                $this->_filterColumn('name', $value, $query);
            }
        }
    }

    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->whereIn('id', function ($query) use ($keyword) {
                $query->select(DB::raw('province_id'))
                    ->from('province_detail')
                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }

        if ($column == 'id') {

            $query->where('id', $keyword);
        }
    }
}

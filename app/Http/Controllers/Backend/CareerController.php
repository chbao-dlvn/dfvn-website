<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Page;
use App\Models\User;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\PagesRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Lang;

class CareerController extends Controller
{

    private $pagesRepository;
    private $langIdDefault;
    private $lang;

    public $category = 28;
    public $option = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(PagesRepositoryInterface $pagesRepository)
    {
        $this->middleware('permission:career-list|career-create|career-edit|career-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:career-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:career-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:career-publisher', ['only' => ['destroy']]);
        $this->pagesRepository = $pagesRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        $this->option = getOption($this->langIdDefault);

        View::share('routePage', 'career');
        View::share('titlePrefix', 'Tuyển dụng');
        View::share('descriptionPage', 'Tuyển dụng');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $title = "Quản lý";

        if ($request->get('reset') == 1)
            $request->session()->put('filter', json_encode([], true));

        $tmp = json_decode($request->session()->get('filter'), true);

        $data = [];
        if (is_array($tmp)) {
            foreach ($tmp as $val) {
                foreach ($val as $k => $v) {
                    $data[$k] = $v;
                }
            }
        }
        //dd($data);
        $user = Auth::user();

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
                [
                    "label" => "Url",
                    "data" => "url",
                    "name" => "url",
                    "renderHtml" => 'link',
                    "btnTxt" => 'Link',
                ],
                [
                    "label" => "Landing Page",
                    "data" => "featured",
                    "name" => "featured",
                    "renderHtml" => 'badge',
                    "filter" => [
                        "label" => "Landing Page",
                        "type" => "radio",
                        'value' => isset($data["featured"]) ? $data["featured"] : ''
                    ],
                ],
                [
                    "label" => "Danh mục",
                    "data" => "type",
                    "name" => "type",
                ],
                [
                    "label" => "Loại",
                    "data" => "option",
                    "name" => "option",
                    "visible" => true,
                    "renderHtml" => 'badge',
                    "filter" => [
                        'label' => "Loại",
                        "type" => "select",
                        "class" => "multiple-remove",
                        "multiple" => "multiple=\"multiple\"",
                        'data' => $this->option,
                        'value' => isset($data["option"]) ? $data["option"] : 0
                    ],
                ],
                [
                    "label" => "Ngày xuất bản",
                    "data" => "published_at",
                    "name" => "published_at",
                    "filter" => [
                        "label" => "Ngày xuất bản",
                        "type" => "date",
                        'data' => $this->option,
                        'value' => isset($data["published_at"]) ? $data["published_at"] : 0
                    ],
                ],
                [
                    "label" => "Ngày hết hạn",
                    "data" => "expired_at",
                    "name" => "expired_at",
                    "filter" => [
                        "label" => "Ngày hết hạn",
                        "type" => "date",
                        'data' => $this->option,
                        'value' => isset($data["expired_at"]) ? $data["expired_at"] : 0
                    ],
                ],
                [
                    "label" => "Trạng thái",
                    "data" => "status",
                    "name" => "status",
                    "renderHtml" => $user->can('career-publisher') ?  'switch' : 'badge',
                ],
                [
                    "label"      => "Người tạo",
                    "data"       => "created_by",
                    "name"       => "created_by",
                ],
                [
                    "label"      => "Người cập nhật",
                    "data"       => "updated_by",
                    "name"       => "updated_by",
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
            'url' => route('admin.career.show', ['index']),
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
        $title = "Thêm mới";
        $option = $this->option;

        $language = DB::table('language')->get(['code', 'name'])->toArray();


        return view('backend.partials.page.create_edit', compact('title', 'action', 'option', 'language'));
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
            'name_lang_vi' => 'required',
            'expired_at' =>  ['required','date','after:published_at',new \App\Rules\DateMultiFormat],
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
            'option' => 'required',
            'type' => 'required',
        ], [
                'name_lang_vi.required' => 'Vui lòng nhập Tên!',
                'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',
                'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
                'published_at.required' => 'Vui lòng nhập Ngày xuất bản!',
                'expired_at.required' => 'Vui lòng nhập Ngày hết hạn!',
                'expired_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
                'expired_at.after' => 'Vui lòng nhập Ngày hết hạn lớn hơn Ngày xuất bản!',
                'option.required' => 'Vui lòng nhập Thuộc tính!',
                'type.required' => 'Vui lòng nhập danh mục!',
            ]
        );

        DB::beginTransaction();
        try {

            $data = $request->all();

            if ($data['name_lang_en'] == null)
                $data['name_lang_en'] = $data['name_lang_vi'] . ' - English';

            if ($data['alias_lang_vi'] == null)
                $data['alias_lang_vi'] = formatUrl($data['name_lang_vi']);

            if ($data['alias_lang_en'] == null)
                $data['alias_lang_en'] = formatUrl($data['name_lang_en']);

            $data['alias_lang_vi'] = formatUrl($data['alias_lang_vi']);
            $data['alias_lang_en'] = formatUrl($data['alias_lang_en']);

            $user = Auth::user();
            if(!$user->can('career-publisher'))
                $data['status'] = 0;

            // check date
            if ($data['published_at'] > $data['expired_at']) {
                $messaggio = "Error: Ngày xuất bản phải nhỏ hơn ngày hết hạn!";
                return redirect()->route('admin.career.create')
                    ->with('error', $messaggio)->withInput();
            }

            $pages = $this->pagesRepository->create($data);
            $pages->category()->sync($this->category);

            if (isset($data['option']) && !empty($data['option']))
                $pages->option()->sync($data['option']);

            $dataDetail = getDetail($data, 1);
            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $pages->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " . " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.career.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.career.index')->with('success', 'Tuyển dụng created successfully.');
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
            $data = $this->pagesRepository->paginate($start, $pageSize, [['category', 'HAS', function ($query) {
                $query->where('type', EnumCommon::TYPE_CATEGORY_TUYENDUNG);
            }]]);
            $count_total = $this->pagesRepository->count([], []);
            $query = Page::query();
            $query->whereHas('category', function ($query) {
                $query->where('type', EnumCommon::TYPE_CATEGORY_TUYENDUNG);
            });
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $countFilter = $query->count();

//            $data = Page::query()->whereHas('category', function ($query) {
//                $query->where('type', EnumCommon::TYPE_CATEGORY_TUYENDUNG);
//            });
//
//            $query = Page::query()->whereHas('category', function ($query) {
//                $query->where('type', EnumCommon::TYPE_CATEGORY_TUYENDUNG);
//            });

//            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $request->session()->put('filter', json_encode($request['searchBy'], true));

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->filter(function ($query) use ($request) {

                $this->_filter($request['searchBy'], $request['search']['value'], $query);

            })->addColumn('updated_by', function ($row) {

                $user = User::where(['id' => $row->updated_by])->first();

                return $user ? $user->name : '';
            })->addColumn('created_by', function ($row) {

                $user = User::where(['id' => $row->created_by])->first();

                return $user ? $user->name : '';
            })->addColumn('type', function ($row) {
                $type = config('global.type_career_category');

                $temps = $row->type > 0 && isset($type[$row->type]) ? $type[$row->type] : '-';

                return $temps;
            })->addColumn('name', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->name : '';
            })->addColumn('url', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();
                //URL::forceRootUrl(env('APP_URL'));
                $route[] = route('frontend.tuyendung_detail', [
                    'slug' => $temps->alias,
                    'id' => $row->id,
                    'tuyendung_listing' => Lang::get('routes.tuyendung_listing')
                ]);

                return $route;

            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if(!$user->can('career-publisher')){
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
            })->addColumn('featured', function ($row) {

                if($row->featured ==0){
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

            })->addColumn('option', function ($row) {
                $temps = [];

                $listTag = $row->option()->with('detail', function ($query) {
                    $query->where('language_id', $this->langIdDefault);
                })->get();

                if ($listTag) {
                    foreach ($listTag as $key => $v) {
                        $temps[] = [
                            'data' => $v->detail->first()->name,
                            'class' => $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                        ];
                    }
                }

                return $temps;
            })->addColumn('action', function ($row) {
                $btn = '<a href="' . route('admin.career.show', $row->id)
                    . '" class="btn btn-primary btn-sm">View</a> ';
                $btn  .= '<a href="' . route('admin.career.history', $row->id)
                    . '" class="btn btn-light-danger btn-sm">History</a> ';
                $user = Auth::user();
                if ($user->can('career-create')) {
                    $btn .= '<a href="' . route('admin.career.edit', $row->id)
                        . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                "recordsTotal" => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.career.index')->with('error', 'pages không tồn tại');
        }

        $career = $this->pagesRepository->findById($id);
        $career->detail->toArray();

        if (!$career) {
            return redirect()->route('admin.career.index')->with('error', 'pages không tồn tại');
        }

        return view('backend.partials.page.show', compact('career'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Page $pages
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $action = 'update';
        $title = "Cập nhật";
        $option = $this->option;
        $language = DB::table('language')->get(['code', 'name'])->toArray();

        $page = $this->pagesRepository->findById($id);

        if (!$page) {
            return redirect()->route('admin.career.index')->with('error', 'pages không tồn tại');
        }

        $item = $page;

        $itemDetail = [];
        foreach ($page->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }


        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'itemDetail', 'option', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Page $page
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        request()->validate([
            'name_lang_vi' => 'required',
            'expired_at' =>  ['required','date','after:published_at',new \App\Rules\DateMultiFormat],
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
            'option' => 'required',
            'type' => 'required',
        ], [
                'name_lang_vi.required' => 'Vui lòng nhập Tên!',
                'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',
                'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
                'published_at.required' => 'Vui lòng nhập Ngày xuất bản!',
                'expired_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
                'expired_at.required' => 'Vui lòng nhập Ngày hết hạn!',
                'expired_at.after' => 'Vui lòng nhập Ngày hết hạn lớn hơn Ngày xuất bản!',
                'option.required' => 'Vui lòng nhập Thuộc tính!',
                'type.required' => 'Vui lòng nhập danh mục!',
            ]
        );

        $page = $this->pagesRepository->findById($id);

        if (!$page) {
            return redirect()->route('admin.career.index')->with('error', 'pages không tồn tại');
        }


        $data = $request->all();

        if ($data['name_lang_en'] == null)
            $data['name_lang_en'] = $data['name_lang_vi'] . ' - English';

        if ($data['alias_lang_vi'] == null)
            $data['alias_lang_vi'] = formatUrl($data['name_lang_vi']);

        if ($data['alias_lang_en'] == null)
            $data['alias_lang_en'] = formatUrl($data['name_lang_en']);

        $data['alias_lang_vi'] = formatUrl($data['alias_lang_vi']);
        $data['alias_lang_en'] = formatUrl($data['alias_lang_en']);

        // check date
        if ($data['published_at'] > $data['expired_at']) {
            $messaggio = "Error: Ngày xuất bản phải nhỏ hơn ngày hết hạn!";
            return redirect()->route('admin.career.edit', $page)
                ->with('error', $messaggio)->withInput();
        }

        //always inactive when edit => rule from DLVN 25/10
        $data['status'] = 0;

        $this->pagesRepository->update($page->id, $data);

        if (isset($data['option']) && !empty($data['option']))
            $page->option()->sync($data['option']);

        $dataDetail = getDetail($data, 1);

        if ($dataDetail) {
            foreach ($dataDetail as $k => $detail) {
                $language = DB::table('language')->where('code', '=', $k)->first();
                $page->detail()->where('language_id', '=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.career.index')->with('success', 'pages updated successfully');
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

        $province = $this->pagesRepository->findById($input['id']);
        if ($province) {
            if ($province->{$input['name']} == StatusEnum::ACTIVATED()->value || $province->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $province->{$input['name']};

            $input['logs'] = getLogs($province, $input);
            $province->update($input);
        }

        return true;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Page $pages
     *
     * @return \Illuminate\Http\Response
     */
    public function history(int $id)
    {
        $pages = $this->pagesRepository->findById($id);
        if(empty($pages->logs))
            $history = [];
        else
            $history = json_decode($pages->logs, true);
        return view('backend.partials.page.history', compact( 'pages','history'));
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));
        //xxx'+or+substr(@@datadir,1,15)='/var/lib/mysql/'+or+''='

        if (isset($searchBy) && !empty($searchBy)) {
            foreach ($searchBy as $val) {

                // need
                $val = formatParrams($val);

                if (key($val) == 'featured') {
                    $query->where('featured', $val['featured']);
                    //dd($query->getQuery()->dump());
                }

                if (key($val) == 'published_at') {
                    $query->whereBetween('published_at', [$val['published_at'][0]['start'], $val['published_at'][0]['end']]);
                }

                if (key($val) == 'expired_at') {
                    $query->whereBetween('expired_at', [$val['expired_at'][0]['start'], $val['expired_at'][0]['end']]);
                }

                if (key($val) == 'option') {
                    foreach ($val['option'] as $val) {
                        $query->whereHas('option', function ($query) use ($val) {
                            $query->where('options_id', $val);
                        });
                    }
                }

            }
        }
        if (!empty($value)) {
            $value = trim(addslashes($value));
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
                $query->select(DB::raw('page_id'))
                    ->from('pages_detail')
                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }
        if ($column == 'id') {

            $query->where('id', $keyword);
        }
    }
}

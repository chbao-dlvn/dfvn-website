<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Layout;
use App\Models\Page;
use App\Models\User;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\PagesRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class NewsCareerController extends Controller
{

    private $pagesRepository;
    private $langIdDefault;
    private $lang;
    public $categoryId = 29;
    public $category = [];
    public $tag = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(PagesRepositoryInterface $pagesRepository)
    {

//        INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
//        (null, 'news-career-delete', 'web', '2023-06-30 14:35:09', '2023-06-30 14:35:09'),
//        (null, 'news-career-edit', 'web', '2023-06-30 14:35:01', '2023-06-30 14:35:01'),
//        (null, 'news-career-create', 'web', '2023-06-30 14:34:53', '2023-06-30 14:34:53'),
//        (null, 'news-career-list', 'web', '2023-06-30 14:34:06', '2023-06-30 14:34:06');

        $this->middleware('permission:news-career-list|news-career-create|news-career-edit|news-career-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:news-career-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:news-career-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:news-career-publisher', ['only' => ['destroy']]);
        $this->pagesRepository = $pagesRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        View::share('routePage', 'news-career');
        View::share('titlePrefix', 'Tin tức tuyển dụng');
        View::share('descriptionPage', 'Tin tức tuyển dụng');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $title= "Quản lý";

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
        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data"  => "id",
                    "name"  => "id",
                ],
                [
                    "label" => "Tên",
                    "data"  => "name",
                    "name"  => "name",
                ],
                [
                    "label" => "Url",
                    "data"  => "url",
                    "name"  => "url",
                    "renderHtml" => 'link',
                    "btnTxt" => 'Link',
                ],
                [
                    "label"      => "Published At",
                    "data"       => "published_at",
                    "name"       => "published_at",
                ],
                [
                    "label"      => "Hình ảnh",
                    "data"       => "image",
                    "name"       => "image",
                    "renderHtml" => 'image',
                ],
                [
                    "label"      => "Trạng thái",
                    "data"       => "status",
                    "name"       => "status",
                    "renderHtml" => $user->can('news-career-publisher') ?  'switch' : 'badge',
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
                    "label"      => "Hành động",
                    "data"       => "action",
                    "name"       => "action",
                    "orderable"  => false,
                    "searchable" => false,
                ],
            ],

            'order' => [0, 'desc'],
            'url' => route('admin.news-career.show', ['index']),
        ];
        $configJson = json_encode($config, true);

        return view('backend.partials.page.index', compact('title','configJson', 'config'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $action = 'store';
        $title= "Thêm mới";


        $language = DB::table('language')->get(['code','name'])->toArray();

        $layout = [];
        $listLayout = Layout::all();
        if(!$listLayout->isEmpty()) {
            foreach($listLayout as $c) {
                $layout[$c->id] = $c->name;
            }
        }

        return view('backend.partials.page.create_edit', compact('title','action', 'language'));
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
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
        ],[
            'name_lang_vi.required' => 'Vui lòng nhập Tên!',
            'published_at.required' => 'Vui lòng nhập Ngày đăng!',
            'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
            'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',

        ]);

        DB::beginTransaction();
        try {

            $data = $request->all();

            if ($data['name_lang_en'] == null)
                $data['name_lang_en'] = $data['name_lang_vi']. ' - English';

            if ($data['alias_lang_vi'] == null)
                $data['alias_lang_vi'] = formatUrl($data['name_lang_vi']);

            if ($data['alias_lang_en'] == null)
                $data['alias_lang_en'] = formatUrl($data['name_lang_en']);

            $data['alias_lang_vi'] = formatUrl($data['alias_lang_vi']);
            $data['alias_lang_en'] = formatUrl($data['alias_lang_en']);

            $user = Auth::user();
            if(!$user->can('news-career-publisher'))
                $data['status'] = 0;

            $data['layout'] = 10;

            $pages = $this->pagesRepository->create($data);

            $pages->category()->sync($this->categoryId);

            $dataDetail = getDetail($data, 1);

            if($dataDetail){
                foreach ($dataDetail as $k => $detail){

                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $pages->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.news-career.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.news-career.index')->with('success', 'pages created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if ($request->ajax()) {

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->pagesRepository->paginate($start, $pageSize, [['category','HAS',function($query){
                $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
                $query->where('id', $this->categoryId);
            }]]);
            $count_total = $this->pagesRepository->count([], []);
            $query = Page::query();
            $query->whereHas('category', function($query){
                $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
                $query->where('id', $this->categoryId);
            });
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();

//            $data = Page::query()->whereHas('category', function ($query) {
//                $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
//            });
//
//            $query = Page::query()->whereHas('category', function ($query) {
//                $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
//            });

//            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $request->session()->put('filter', json_encode($request['searchBy'], true));

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->filter(function ($query) use($request) {

                $this->_filter($request['searchBy'], $request['search']['value'], $query);

            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if(!$user->can('news-career-publisher')){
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
            })->addColumn('updated_by', function ($row) {

                $user = User::where(['id' => $row->updated_by])->first();

                return $user ? $user->name : '';
            })->addColumn('created_by', function ($row) {

                $user = User::where(['id' => $row->created_by])->first();

                return $user ? $user->name : '';
            })->addColumn('name', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->name : '';
            })->addColumn('url', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();


                $listCate = $row->category()->with('detail', function($query) {
                    $query->where('language_id', $this->langIdDefault);
                })->get();

                if ($listCate){
                    foreach ($listCate as $key => $v) {

                        //URL::forceRootUrl(env('APP_URL'));
                        $route[$key] = route('frontend.post_detail', [
                            'cateSlug' => $v->detail->first()->alias,
                            'cateId'=> $v->detail->first()->category_id,
                            'postSlug' => $temps->alias,
                            'postId' => $row->id
                        ]);
                    }
                }
                return $route;
            })->addColumn('image', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->image : '';
            })->addColumn('action', function ($row) {
                $btn  = '<a href="' . route('admin.news-career.show', $row->id)
                    . '" class="btn btn-primary btn-sm">View</a> ';
                $btn  .= '<a href="' . route('admin.news-career.history', $row->id)
                    . '" class="btn btn-light-danger btn-sm">History</a> ';
                $user = Auth::user();
                if ($user->can('news-career-create')) {
                    $btn .= '<a href="' . route('admin.news-career.edit', $row->id)
                        . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                "recordsTotal" => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.news-career.index')->with('error', 'pages không tồn tại');
        }

        $newsCareer = $this->pagesRepository->findById($id);
        $newsCareer->detail->toArray();

        if (!$newsCareer) {
            return redirect()->route('admin.news-career.index')->with('error', 'pages không tồn tại');
        }

        return view('backend.partials.page.show', compact('newsCareer'));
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

        $language = DB::table('language')->get(['code','name'])->toArray();

        $page = $this->pagesRepository->findById($id);

        if (!$page) {
            return redirect()->route('admin.news-career.index')->with('error', 'pages không tồn tại');
        }

        $item = $page;

        $itemDetail = [];
        foreach ($page->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }


        return view('backend.partials.page.create_edit', compact('title', 'action','item','itemDetail', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Page             $page
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        request()->validate([
            'name_lang_vi' => 'required',
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
        ],[
            'name_lang_vi.required' => 'Vui lòng nhập Tên!',
            'published_at.required' => 'Vui lòng nhập Ngày đăng!',
            'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
            'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',
        ]);

        $page = $this->pagesRepository->findById($id);

        if (!$page) {
            return redirect()->route('admin.news-career.index')->with('error', 'pages không tồn tại');
        }


        $data = $request->all();

        if ($data['name_lang_en'] == null)
            $data['name_lang_en'] = $data['name_lang_vi']. ' - English';

        if ($data['alias_lang_vi'] == null)
            $data['alias_lang_vi'] = formatUrl($data['name_lang_vi']);

        if ($data['alias_lang_en'] == null)
            $data['alias_lang_en'] = formatUrl($data['name_lang_en']);

        $data['alias_lang_vi'] = formatUrl($data['alias_lang_vi']);
        $data['alias_lang_en'] = formatUrl($data['alias_lang_en']);

        //always inactive when edit => rule from DLVN 25/10
        $data['status'] = 0;

        $data['layout'] = 10;
        //always inactive when edit => rule from DLVN 25/10
        $data['status'] = 0;
        $this->pagesRepository->update($page->id, $data);

        $page->category()->sync($this->categoryId);

        $dataDetail = getDetail($data, 1);

        if($dataDetail){
            foreach ($dataDetail as $k => $detail){
                $language = DB::table('language')->where('code', '=', $k)->first();
                $page->detail()->where('language_id','=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.news-career.index')->with('success', 'pages updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        //User::find($id)->delete();
        $input = $request->all();

        $pages = $this->pagesRepository->findById($input['id']);
        if($pages){
            if($pages->{$input['name']} == StatusEnum::ACTIVATED()->value || $pages->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $pages->{$input['name']};

            $input['logs'] = getLogs($pages, $input);
            $pages->update($input);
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

        if (isset($searchBy) && !empty($searchBy)) {
            foreach ($searchBy as $val) {

                // need
                $val = formatParrams($val);

                if(key($val) == 'category'){
                    $query->whereHas('category', function ($query) use($val) {
                        $query->where('category_id', $val);
                    });
                }

                if(key($val) == 'tag')
                    $query->whereHas('tag', function ($query) use($val) {
                        $query->where('tag_id', $val);
                    });

//                if(key($val) == 'layout')
//                    $query->where('layout', $val);
            }
        }
        if(is_numeric($value)){
            $this->_filterColumn('id', $value, $query);
        }else{
            $this->_filterColumn('name', $value, $query);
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

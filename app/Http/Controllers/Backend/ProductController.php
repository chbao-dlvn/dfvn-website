<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Layout;
use App\Models\Page;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\PagesRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class ProductController extends Controller
{

    private $pagesRepository;
    private $langIdDefault;
    private $lang;

    public $category = [];
    public $tag = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(PagesRepositoryInterface $pagesRepository)
    {
        $this->middleware('permission:products-list|products-create|products-edit|products-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:products-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:products-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:products-publisher', ['only' => ['destroy']]);
        $this->pagesRepository = $pagesRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $this->category = getCate(EnumCommon::TYPE_CATEGORY_PRODUCT);
        $this->tag  = getTag(EnumCommon::TYPE_TAG_PRODUCT, $this->langIdDefault);

        View::share('routePage', 'products');
        View::share('titlePrefix', 'Sản phẩm');
        View::share('descriptionPage', 'Sản phẩm');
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
                    "label"      => "Danh mục",
                    "data"       => "category",
                    "name"       => "category",
                    "renderHtml" => 'badge',
                    "filter" => [
                        'label' => "Danh mục",
                        "type" => "select",
                        //"class" => "multiple-remove",
                        //"multiple" => "multiple="multiple",
                        'data' => $this->category,
                        'value' => isset($data["category"]) ? $data["category"] : 0
                    ],
                ],
                [
                    "label"      => "Thẻ",
                    "data"       => "tag",
                    "name"       => "tag",
                    "renderHtml" => 'badge',
                    "filter" => [
                        'label' => "Thẻ",
                        "type" => "select",
                        //"class" => "multiple-remove",
                        //"multiple" => "multiple="multiple",
                        'data' => $this->tag,
                        'value' => isset($data["tag"]) ? $data["tag"] : 0
                    ],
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
                    "renderHtml" => $user->can('products-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.products.show', ['index']),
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
        $category = $this->category;
        $tag = $this->tag;

        $mPage = new Page();
        $language = DB::table('language')->get(['code','name'])->toArray();

        $layout = [];
        $layout[22] = 'LAYOUT PRODUCT DETAIL';

        $lang = DB::table('language')->where('code', app()->getLocale())->first();
        $langIdDefault = $lang ? $lang->id : 1;
        $listProduct = [];
        $products = $mPage->getProducts($langIdDefault);
        foreach ($products as $pro){
            $listProduct[$pro->id] = $pro->name . ' ['.$pro->cate_name.']';
        }

        return view('backend.partials.page.create_edit', compact('title','action','category', 'layout', 'tag', 'language', 'listProduct'));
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
            'image_lang_vi' => 'required',
            'thumbnail_product_lang_vi' => 'required',
            'layout' => 'required',
            'category' => 'required',
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
            'short_description_lang_vi' => 'required',
            'alias_lang_vi' => 'required|unique:pages_detail,alias',
        ],[
            'name_lang_vi.required' => 'Vui lòng nhập Tên!',
            'image_lang_vi.required' => 'Vui lòng nhập Hình!',
            'thumbnail_product_lang_vi.required' => 'Vui lòng nhập Hình Thumbnail!',
            'layout.required' => 'Vui lòng nhập Layout!',
            'category.required' => 'Vui lòng nhập Category!',
            'published_at.required' => 'Vui lòng nhập Ngày đăng!',
            'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
            'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',
            'short_description_lang_vi.required' => 'Vui lòng nhập Short Description!',
            'alias_lang_vi.required' => 'Vui lòng nhập alias',
            'alias_lang_vi.unique' => 'Alias đã tồn tại',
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
            if(!$user->can('products-publisher'))
                $data['status'] = 0;

            $pages = $this->pagesRepository->create($data);

            if (isset($data['category']) && !empty($data['category']))
                $pages->category()->sync($data['category']);

            if (isset($data['tag']) && !empty($data['tag']))
                $pages->tag()->sync($data['tag']);

            if (isset($data['children']) && !empty($data['children']))
                $pages->children()->sync($data['children']);

            $dataDetail = getDetail($data, 1);

            if($dataDetail){
                foreach ($dataDetail as $k => $detail){
                    $dataLayout = [];
                    // get data layout
                    foreach ($detail as $kl => $vl){
                        if (strpos($kl,'layout_') !== false){
                            $dataLayout[$kl] = $vl;
                            unset($detail[$kl]);
                        }
                    }
                    $detail['data_layout'] = json_encode($dataLayout, true);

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
            return redirect()->route('admin.products.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.products.index')->with('success', 'pages created successfully.');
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
                $query->where('type', EnumCommon::TYPE_CATEGORY_PRODUCT);
            }]]);
            $count_total = $this->pagesRepository->count([], []);
            $query = Page::query();
            $query->whereHas('category', function($query){
                $query->where('type', EnumCommon::TYPE_CATEGORY_PRODUCT);
            })->with('child');
            $this->_filter($request['searchBy'], $request['search']['value'], $query);

            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->filter(function ($query) use($request) {

                $this->_filter($request['searchBy'], $request['search']['value'], $query);

            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if(!$user->can('products-publisher')){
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
            })->addColumn('category', function ($row) {
                $temps = [];

                $listCate = $row->category()->with('detail', function($query) {
                    $query->where('language_id', $this->langIdDefault);
                })->get();

                if ($listCate){
                    foreach ($listCate as $key => $v) {
                        $temps[] = [
                            'data'=> $v->detail->first()->name,
                            'class'=> $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                        ];
                    }
                }

                return $temps;
            })->addColumn('tag', function ($row) {
                $temps = [];

                $listTag = $row->tag()->with('detail', function($query) {
                    $query->where('language_id', $this->langIdDefault);
                })->get();

                if ($listTag){
                    foreach ($listTag as $key => $v) {
                        $temps[] = [
                            'data'=> $v->detail->first()->name,
                            'class'=> $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                        ];
                    }
                }

                return $temps;
            })->addColumn('layout', function ($row) {
                $listLayout = config('global.type_layout');
                $layout = Layout::where('id', $row->layout)->get()->toArray();

                return $layout ? $listLayout[$layout[0]['type']] : '';
            })->addColumn('action', function ($row) {
                $btn  = '<a href="' . route('admin.products.show', $row->id)
                    . '" class="btn btn-primary btn-sm">View</a> ';
                $btn  .= '<a href="' . route('admin.products.history', $row->id)
                    . '" class="btn btn-light-danger btn-sm">History</a> ';
                $user = Auth::user();
                if ($user->can('products-create')) {
                    $btn .= '<a href="' . route('admin.products.edit', $row->id)
                        . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                "recordsTotal" => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.products.index')->with('error', 'pages không tồn tại');
        }

        $products = $this->pagesRepository->findById($id);
        $products->detail->toArray();

        if (!$products) {
            return redirect()->route('admin.products.index')->with('error', 'pages không tồn tại');
        }

        return view('backend.partials.page.show', compact('products'));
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
        $category = $this->category;
        $tag = $this->tag;

        $language = DB::table('language')->get(['code','name'])->toArray();

        $page = $this->pagesRepository->findById($id);

        if (!$page) {
            return redirect()->route('admin.products.index')->with('error', 'pages không tồn tại');
        }

        $item = $page;

        $itemDetail = [];
        foreach ($page->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        $layout = [];
        $layout[22] = 'LAYOUT PRODUCT DETAIL';

        $mPage = new Page();
        $lang = DB::table('language')->where('code', app()->getLocale())->first();
        $langIdDefault = $lang ? $lang->id : 1;
        $listProduct = [];
        $products = $mPage->getProducts($langIdDefault);
        foreach ($products as $pro){
            $listProduct[$pro->id] = $pro->name . ' ['.$pro->cate_name.']';
        }

        return view('backend.partials.page.create_edit', compact('title', 'action','item','itemDetail', 'layout', 'category', 'tag', 'language', 'listProduct'));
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
            'image_lang_vi' => 'required',
            'thumbnail_product_lang_vi' => 'required',
            'layout' => 'required',
            'category' => 'required',
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
            'short_description_lang_vi' => 'required',
            'alias_lang_vi' => 'required',
        ],[
            'name_lang_vi.required' => 'Vui lòng nhập Tên!',
            'image_lang_vi.required' => 'Vui lòng nhập Hình!',
            'thumbnail_product_lang_vi.required' => 'Vui lòng nhập Hình Thumbnail!',
            'layout.required' => 'Vui lòng nhập Layout!',
            'category.required' => 'Vui lòng nhập Category!',
            'published_at.required' => 'Vui lòng nhập Ngày đăng!',
            'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
            'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',
            'short_description_lang_vi.required' => 'Vui lòng nhập Short Description!',
            'alias_lang_vi.required' => 'Vui lòng nhập alias',
        ]);

        $page = $this->pagesRepository->findById($id);

        if (!$page) {
            return redirect()->route('admin.products.index')->with('error', 'pages không tồn tại');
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

        $data['tag'] = isset($data['tag']) ? $data['tag'] : [];
        $data['category'] = isset($data['category']) ? $data['category'] : [];
        $data['children'] = isset($data['children']) ? $data['children'] : [];

        //always inactive when edit => rule from DLVN 25/10
        $data['status'] = 0;

        $this->pagesRepository->update($page->id, $data);

        $page->category()->sync($data['category']);
        $page->tag()->sync($data['tag']);
        $page->children()->sync($data['children']);

        $dataDetail = getDetail($data, 1);

        if($dataDetail){
            foreach ($dataDetail as $k => $detail){
                $dataLayout = [];
                // get data layout
                foreach ($detail as $kl => $vl){
                    if (strpos($kl,'layout_') !== false){
                        $dataLayout[$kl] = $vl;
                        unset($detail[$kl]);
                    }
                }
                $detail['data_layout'] = json_encode($dataLayout, true);

                $language = DB::table('language')->where('code', '=', $k)->first();
                $page->detail()->where('language_id','=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'pages updated successfully');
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

                if(key($val) == 'category')
                    $query->whereHas('category', function ($query) use($val) {
                        $query->where('category_id', $val);
                    });
                if(key($val) == 'tag')
                    $query->whereHas('tag', function ($query) use($val) {
                        $query->where('tag_id', $val);
                    });

//                if(key($val) == 'layout')
//                    $query->where('layout', $val);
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

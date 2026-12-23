<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Language;
use App\Models\Layout;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\CategoryRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class CategoryController extends Controller
{

    private $categoryRepository;
    private $langIdDefault;
    private $lang;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->middleware('permission:category-list|category-create|category-edit|category-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:category-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:category-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:category-publisher', ['only' => ['destroy']]);
        $this->categoryRepository = $categoryRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'category');
        View::share('titlePrefix', 'Danh mục');
        View::share('descriptionPage', 'Danh mục');

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cate = getCate();
        $title = "Quản lý";

        $user = Auth::user();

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
                    "label" => "Tên",
                    "data" => "name",
                    "name" => "name",
                ],
                /*
                [
                    "label" => "Url",
                    "data"  => "url",
                    "name"  => "url",
                    "renderHtml" => 'link',
                    "btnTxt" => 'Link',
                ],
                */
                [
                    "label" => "Danh mục cha",
                    "data" => "parent_id",
                    "name" => "parent_id",
                    "filter" => [
                        'label' => "Danh mục cha",
                        "type" => "select",
                        //"class" => "multiple-remove",
                        //"multiple" => "multiple="multiple",
                        'data' => $cate
                    ],
                ],
                [
                    "label" => "Loại",
                    "data" => "type",
                    "name" => "type",
                ],
                [
                    "label" => "Hình ảnh",
                    "data" => "image",
                    "name" => "image",
                    "renderHtml" => 'image',
                ],
                [
                    "label" => "Trạng thái",
                    "data" => "status",
                    "name" => "status",
                    "renderHtml" => $user->can('category-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.category.show', ['index'])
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

        $layout = [];
        $listLayout = Layout::all();
        if (!$listLayout->isEmpty()) {
            foreach ($listLayout as $c) {
                $layout[$c->id] = $c->name;
            }
        }

        return view('backend.partials.page.create_edit', compact('title', 'action', 'cate', 'layout', 'language'));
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
            'name_lang_vi' => 'required',
        ]);
        DB::beginTransaction();
        try {

            $data = $request->all();

            if(!$this->_check3GiaiPhap($data['parent_id']) && $data['status'] == 1){
                return redirect()->route('admin.category.index')
                    ->with('error', 'Danh mục sản phâm giới hạn 3.');
            }

            $user = Auth::user();
            if(!$user->can('category-publisher'))
                $data['status'] = 0;

            $category = $this->categoryRepository->create($data);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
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
                    if (empty($detail['alias']))
                        $detail['alias'] = formatUrl($detail['name']);

                    $category->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            DB::rollBack();

            return redirect()->route('admin.category.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.category.index')
            ->with('success', 'Category created successfully.');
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
            $data = $this->categoryRepository->paginate($start, $pageSize);
            $count_total = $this->categoryRepository->count([], []);
            $query = Category::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();


            return Datatables::of($data)->addIndexColumn()
                ->addColumn('token', function () {
                    return csrf_token();
                })->filter(function ($query) use ($request) {
                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })->addColumn('status', function ($row) {

                    $user = Auth::user();
                    if(!$user->can('category-publisher')){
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
                })->addColumn('image', function ($row) {

                    $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                    return $temps ? $temps->image : '';
                })->addColumn('parent_id', function ($row) {

                    $categories = Category::where(['id' => $row->parent_id])
                        ->with('detail', function ($query) {
                            $query->where('language_id', $this->langIdDefault);
                        })->get();

                    $temp = !$categories->isEmpty() ? $categories->first()->detail->first()->name : '--';

                    return $temp;
                })
                /*
                ->addColumn('url', function ($row) {
                    $route = [];
                    if($row['type'] == 4){
                        //URL::forceRootUrl(env('APP_URL'));
                        $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();
                        $route[] = route('frontend.listing', [
                            'cateSlug' => $temps->alias,
                            'cateId'=> $row['id'],
                        ]);
                    }
                    return $route;
                })
                */
                ->addColumn('type', function ($row) {

                    $temp = config('global.type_category');

                    return isset($temp[$row->type]) ? $temp[$row->type] : '--';
                })->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.category.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';
                    $user = Auth::user();
                    if ($user->can('category-create'))
                        $btn .= '<a href="' . route('admin.category.edit', $row->id) . '" class="btn btn-info btn-sm">Edit</a>';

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
            return redirect()->route('admin.category.index')->with('error', 'Category không tồn tại');
        }

        $category = $this->categoryRepository->findById($id);
        $category->detail->toArray();

        if (!$category)
            return redirect()->route('admin.category.index')
                ->with('error', 'Category không tồn tại');

        return view('backend.partials.page.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Category $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        $action = 'update';
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $title = "Cập nhật";
        $item = $category;
        $itemDetail = [];
        foreach ($category->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        $cate = getCate();

        $layout = [];
        $listLayout = Layout::all();
        if (!$listLayout->isEmpty()) {
            foreach ($listLayout as $c) {
                $layout[$c->id] = $c->name;
            }
        }

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'itemDetail', 'cate', 'layout', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Category $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        request()->validate([
            'name_lang_vi' => 'required',
        ]);

        $data = $request->all();

        if(!$this->_check3GiaiPhap($data['parent_id']) && $data['status'] == 1){
            return redirect()->route('admin.category.index')
                ->with('error', 'Danh mục sản phâm giới hạn 3.');
        }

        $user = Auth::user();
        if(!$user->can('category-publisher'))
            unset($data['status']);

        $this->categoryRepository->update($category->id, $data);

        $dataDetail = getDetail($data);

        if ($dataDetail) {
            foreach ($dataDetail as $k => $detail) {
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
                if (empty($detail['alias']))
                    $detail['alias'] = formatUrl($detail['name']);
                $category->detail()->where('language_id', '=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.category.index')
            ->with('success', 'Category updated successfully');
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

        $cate = $this->categoryRepository->findById($input['id']);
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

                if (key($val) == 'parent_id')
                    $query->where(['parent_id' => $val]);
                if (key($val) == 'id')
                    $query->where(['id' => $val['id']]);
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

    function _check3GiaiPhap($id){
        $cateProduct = DB::table('categories')->where('id', '=', $id)
           ->first();

        if ($cateProduct && $cateProduct->parent_id == 0 && $cateProduct->type == 2){
            $cateParentProduct = DB::table('categories')->where('parent_id', '=', $cateProduct->id)
                ->where('type', '=', 2)
                ->where('status', '=', 1)->get()->toArray();
            if($cateParentProduct && count($cateParentProduct) >= 3){
                return false;
            }
        }

        return true;
    }

    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->whereIn('id', function ($query) use ($keyword) {
                $query->select(DB::raw('category_id'))
                    ->from('categories_detail')
                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }
        if ($column == 'id') {

            $query->where('id', $keyword);
        }
    }
}

<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Language;
use App\Repository\BannerRepositoryInterface;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class BannerController extends Controller
{

    private $bannerRepository;
    private $langIdDefault;
    private $lang;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(BannerRepositoryInterface $bannerRepository)
    {
        $this->middleware('permission:banner-list|banner-create|banner-edit|banner-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:banner-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:banner-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:banner-publisher', ['only' => ['destroy']]);
        $this->bannerRepository = $bannerRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'banner');
        View::share('titlePrefix', 'Banner');
        View::share('descriptionPage', 'Banner');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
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
                    "label"      => "Hình ảnh nền",
                    "data"       => "image",
                    "name"       => "image",
                    "renderHtml" => 'image',
                ],
                [
                    "label"      => "Ảnh trên nền",
                    "data"       => "image2",
                    "name"       => "image2",
                    "renderHtml" => 'image',
                ],
                [
                    "label" => "Trang đích",
                    "data"  => "link_to",
                    "name"  => "link_to",
                ],
                [
                    "label" => "Sắp xếp",
                    "data"  => "sort",
                    "name"  => "sort",
                ],
                [
                    "label" => "Vị trí",
                    "data"  => "position",
                    "name"  => "position",
                    "filter" => [
                    'label' => "Vị trí",
                    "type" => "select",
                    'data' => config('global.position_banner'),
                    'value' => isset($data["position"]) ? $data["position"] : 0
                    ],
                ],
                [
                    "label"      => "Trạng thái",
                    "data"       => "status",
                    "name"       => "status",
                    "renderHtml" => $user->can('banner-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.banner.show', ['index']),
        ];
        $title= "Quản lý";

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
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title= "Thêm mới";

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
            'image_lang_vi' => 'required',
        ]);

        DB::beginTransaction();

        try {

            $data = $request->all();

            $user = Auth::user();
            if(!$user->can('banner-publisher'))
                $data['status'] = 0;

            $banner = $this->bannerRepository->create($data);

            $dataDetail = getDetail($data);

            if($dataDetail){
                foreach ($dataDetail as $k => $detail){
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $banner->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.banner.create')
                ->with('error', $messaggio)->withInput();

        }

        return redirect()->route('admin.banner.index')->with('success', 'Banner created successfully.');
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
            $data = $this->bannerRepository->paginate($start, $pageSize);
            $count_total = $this->bannerRepository->count([], []);
            $query = Banner::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();
            $request->session()->put('filter', json_encode($request['searchBy'], true));

            return Datatables::of($data)->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })->addColumn('token', function ($row) {
                return csrf_token();
            })->addColumn('status', function ($row) {

                    $user = Auth::user();
                    if(!$user->can('banner-publisher')){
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
            })->addColumn('image2', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->image2 : '';
            })->addColumn('position', function ($row) {

                $temps = config('global.position_banner');

                return isset($temps[$row->position]) ? $temps[$row->position] : '';
            })->addColumn('token', function($row){
                return csrf_token();
            })->addColumn('action', function ($row) {
                $btn  = '<a href="' . route('admin.banner.show', $row->id)
                        . '" class="btn btn-primary btn-sm">View</a> ';
                $user = Auth::user();
                if ($user->can('banner-create')) {
                    $btn .= '<a href="' . route('admin.banner.edit', $row->id)
                            . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                    "recordsTotal"    => $count_total,
                    "recordsFiltered" => $countFilter,
                ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.banner.index')->with('error', 'Banner không tồn tại');
        }

        $banner = $this->bannerRepository->findById($id);
        $banner->detail->toArray();

        if (!$banner) {
            return redirect()->route('admin.banner.index')->with('error', 'Banner không tồn tại');
        }

        return view('backend.partials.page.show', compact('banner'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Banner $banner
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Banner $banner)
    {
        $action = 'update';
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title= "Cập nhật";
        $item = $banner;
        $itemDetail = [];
        foreach ($banner->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        return view('backend.partials.page.create_edit', compact('title','action','item','itemDetail', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Banner             $banner
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Banner $banner)
    {
        request()->validate([
            'name_lang_vi' => 'required',
            'image_lang_vi' => 'required',
        ]);

        $data = $request->all();

        $user = Auth::user();
        if(!$user->can('banner-publisher'))
            unset($data['status']);

        $this->bannerRepository->update($banner->id, $data);
        $dataDetail = getDetail($data);

        if($dataDetail){
            foreach ($dataDetail as $k => $detail){
                $language = DB::table('language')->where('code', '=', $k)->first();
                $banner->detail()->where('language_id','=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.banner.index')->with('success', 'Banner updated successfully');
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

        $banner = $this->bannerRepository->findById($input['id']);
        if($banner){
            if($banner->{$input['name']} == StatusEnum::ACTIVATED()->value || $banner->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $banner->{$input['name']};
            $banner->update($input);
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

                if(key($val) == 'position'){
                    $query->where('position', $val['position']);
                }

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
                $query->select(DB::raw('banner_id'))
                    ->from('banner_detail')
                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }
        if ($column == 'id') {
            $query->orWhere('id', $keyword);
        }
    }
}

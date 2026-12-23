<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Language;
use App\Models\Slide;
use App\Repository\BannerRepositoryInterface;
use App\Repository\SlideRepositoryInterface;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class SlideController extends Controller
{

    private $slideRepository;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(SlideRepositoryInterface $slideRepository)
    {
        $this->middleware('permission:slide-list|slide-create|slide-edit|slide-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:slide-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:slide-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:slide-publisher', ['only' => ['destroy']]);
        $this->slideRepository = $slideRepository;

        View::share('routePage', 'slide');
        View::share('titlePrefix', 'Slide');
        View::share('descriptionPage', 'Slide');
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
                    "label"      => "Hình ảnh",
                    "data"       => "image",
                    "name"       => "image",
                    "renderHtml" => 'image',
                ],
                [
                    "label" => "Sắp xếp",
                    "data"  => "sort",
                    "name"  => "sort",
                ],
                [
                    "label" => "Loại",
                    "data"  => "type",
                    "name"  => "type",
                    "filter" => [
                        'label' => "Loại",
                        "type" => "select",
                        'data' => config('global.list_type_slide')
                    ],
                ],
                [
                    "label"      => "Trạng thái",
                    "data"       => "status",
                    "name"       => "status",
                    "renderHtml" => $user->can('slide-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.slide.show', ['index']),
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
            $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';
            $data['image_lang_en'] = $data['image_lang_en'] ?? $data['image_lang_vi'];

            $user = Auth::user();
            if(!$user->can('slide-publisher'))
                $data['status'] = 0;

            $slide = $this->slideRepository->create($data);

            $dataDetail = getDetail($data);

            if($dataDetail){
                foreach ($dataDetail as $k => $detail){
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $slide->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.slide.create')
                ->with('error', $messaggio)->withInput();

        }

        return redirect()->route('admin.slide.index')->with('success', 'Slide created successfully.');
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
            $data = $this->slideRepository->paginate($start, $pageSize);
            $count_total = $this->slideRepository->count([], []);
            $query = Slide::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })->addColumn('token', function ($row) {
                return csrf_token();
            })->addColumn('status', function ($row) {

                    $user = Auth::user();
                    if(!$user->can('slide-publisher')){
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

                $temps = $row->detail()->where('language_id', '=', getCurrentLangId())->first();

                return $temps ? $temps->name : '';
            })->addColumn('image', function ($row) {

                $temps = $row->detail()->where('language_id', '=', getCurrentLangId())->first();

                return $temps ? $temps->image : '';
            })->addColumn('type', function ($row) {

                $optionArr = config('global.list_type_slide');

                return $optionArr[$row->type] ?? '---';
            })->addColumn('action', function ($row) {
                $btn  = '<a href="' . route('admin.slide.show', $row->id)
                        . '" class="btn btn-primary btn-sm">View</a> ';
                $user = Auth::user();
                if ($user->can('slide-create')) {
                    $btn .= '<a href="' . route('admin.slide.edit', $row->id)
                            . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                    "recordsTotal"    => $count_total,
                    "recordsFiltered" => $countFilter,
                ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.slide.index')->with('error', 'Slide không tồn tại');
        }

        $slide = $this->slideRepository->findById($id);
        $slide->detail->toArray();

        if (!$slide) {
            return redirect()->route('admin.slide.index')->with('error', 'Slide không tồn tại');
        }

        return view('backend.partials.page.show', compact('slide'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Slide $slide
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Slide $slide)
    {
        $action = 'update';
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title= "Cập nhật";
        $item = $slide;
        $itemDetail = [];
        foreach ($slide->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        return view('backend.partials.page.create_edit', compact('title','action','item','itemDetail', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Slide             $slide
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Slide $slide)
    {
        request()->validate([
            'name_lang_vi' => 'required',
            'image_lang_vi' => 'required',
        ]);

        $data = $request->all();
        $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';
        $data['image_lang_en'] = $data['image_lang_en'] ?? $data['image_lang_vi'];

        $user = Auth::user();
        if(!$user->can('slide-publisher'))
            unset($data['status']);

        $this->slideRepository->update($slide->id, $data);
        $dataDetail = getDetail($data);

        if($dataDetail){
            foreach ($dataDetail as $k => $detail){
                $language = DB::table('language')->where('code', '=', $k)->first();
                $slide->detail()->where('language_id','=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.slide.index')->with('success', 'Slide updated successfully');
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

        $slide = $this->slideRepository->findById($input['id']);
        if($slide){
            if($slide->{$input['name']} == StatusEnum::ACTIVATED()->value || $slide->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $slide->{$input['name']};
            $slide->update($input);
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

                if (key($val) == 'type') {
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
                $query->select(DB::raw('slide_id'))
                    ->from('slide_detail')
                    ->whereRaw("`language_id` = " . getCurrentLangId())
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }
        if ($column == 'id') {

            $query->where('id', $keyword);
        }
    }
}

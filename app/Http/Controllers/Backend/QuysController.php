<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Quys;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\QuyRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class QuysController extends Controller
{
    private $quyRepository;

    public $category = [];
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(QuyRepositoryInterface $quyRepository)
    {
        $this->middleware('permission:quy-list|quy-create|quy-edit|quy-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:quy-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:quy-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:quy-publisher', ['only' => ['destroy']]);
        $this->quyRepository = $quyRepository;

        $this->category = getCate(EnumCommon::TYPE_CATEGORY_QUY);

        View::share('routePage', 'quy');
        View::share('titlePrefix', 'Quỹ đầu tư');
        View::share('descriptionPage', 'Quỹ đầu tư');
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
                    "label" => "Tên Quỹ con/ Kỳ định giá",
                    "data"  => "name",
                    "name"  => "name",
                ],
                [
                    "label"      => "Danh mục",
                    "data"       => "category_id",
                    "name"       => "category_id",
                    "renderHtml" => 'badge',
                    "filter" => [
                        'label' => "Danh mục",
                        "type" => "select",
                        'data' => $this->category,
                        'value' => ''
                    ],
                ],
                [
                    "label"      => "Ngày publish",
                    "data"       => "published_at",
                    "name"       => "published_at",
                    "filter" => [
                        "label" => "Ngày publish",
                        "type" => "date",
                        'data' => [],
                        'value' => isset($data["published_at"]) ? $data["published_at"] : 0
                    ],
                ],
                [
                    "label"      => "Trạng thái",
                    "data"       => "status",
                    "name"       => "status",
                    "renderHtml" => $user->can('quy-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.quy.show', ['index']),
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
        $category = $this->category;
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title= "Thêm mới";

        return view('backend.partials.page.create_edit', compact('title','action','category', 'language'));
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
            'category_id' => 'required',
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
        ],[
            'name_lang_vi.required' => 'Tên không được rỗng',
            'category_id.required' => 'Danh mục không được rỗng',
            'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',
            'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
            'published_at.required' => 'Ngày công bố không được rỗng'
        ]);

        DB::beginTransaction();

        try {

            $data = $request->all();
            $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';

            $data['status'] = 0;

            $quy = $this->quyRepository->create($data);

            $dataDetail = getDetail($data);

            if($dataDetail){
                foreach ($dataDetail as $k => $detail){
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $quy->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();

            return redirect()->route('admin.quy.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.quy.index')->with('success', 'Quy created successfully.');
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
            $data = $this->quyRepository->paginate($start, $pageSize);
            $count_total = $this->quyRepository->count([], []);
            $query = Quys::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->filter(function ($query) use ($request) {
                $this->_filter($request['searchBy'], $request['search']['value'], $query);
            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if(!$user->can('quy-publisher')){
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
            })->addColumn('published_at', function ($row) {
                return date('Y-m-d H:i:s', strtotime($row->published_at));
            })->addColumn('category_id', function ($row) {
                $temps = [];

                $cate = $row->category()->with('detail', function($query) {
                    $query->where('language_id', getCurrentLangId());
                })->get();

                if ($cate){
                    foreach ($cate as $key => $v) {
                        $temps[] = [
                            'data'=> $v->detail->first()->name,
                            'class'=> $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                        ];
                    }
                }

                return $temps;
            })->addColumn('action', function ($row) {
                $btn  = '<a href="' . route('admin.quy.show', $row->id)
                        . '" class="btn btn-primary btn-sm">View</a> ';
                $btn  .= '<a href="' . route('admin.quy.history', $row->id)
                    . '" class="btn btn-light-danger btn-sm">History</a> ';
                $user = Auth::user();
                if ($user->can('quy-create')) {
                    $btn .= '<a href="' . route('admin.quy.edit', $row->id)
                            . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                "recordsTotal"    => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.quy.index')->with('error', 'Quy không tồn tại');
        }

        $quy = $this->quyRepository->findById($id);
        $quy->detail->toArray();

        if (!$quy) {
            return redirect()->route('admin.quy.index')->with('error', 'Quy không tồn tại');
        }

        return view('backend.partials.page.show', compact('quy'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Quy $quy
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Quys $quy)
    {
        $action = 'update';
        $category = $this->category;
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title = "Cập nhật";
        $item = $quy;
        $itemDetail = [];
        foreach ($quy->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        return view('backend.partials.page.create_edit', compact('title','action','item','itemDetail', 'category', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Quy             $quy
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Quys $quy)
    {
        request()->validate([
            'name_lang_vi' => 'required',
            'category_id' => 'required',
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
        ],[
            'name_lang_vi.required' => 'Tên không được rỗng',
            'category_id.required' => 'Danh mục không được rỗng',
            'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',
            'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
            'published_at.required' => 'Ngày công bố không được rỗng'
        ]);

        $data = $request->all();
        $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';

        $data['status'] = 0;

        $this->quyRepository->update($quy->id, $data);
        $dataDetail = getDetail($data);

        if($dataDetail){
            foreach ($dataDetail as $k => $detail){
                $language = DB::table('language')->where('code', '=', $k)->first();
                $quy->detail()->where('language_id','=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.quy.index')->with('success', 'Quy updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {

        $input = $request->all();

        $quy = $this->quyRepository->findById($input['id']);
        if($quy){
            if($quy->{$input['name']} == StatusEnum::ACTIVATED()->value || $quy->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $quy->{$input['name']};

            $attributes = array_keys($quy->toArray());
            if(!in_array('logs',$attributes))
            {
                Schema::table('quys', function ($table) {
                    $table->text('logs')->nullable()->create();
                });
            }
            $input['typeLog'] = 'unpublish';
            if($input[$input['name']] == 1)
                $input['typeLog'] = 'publish';
            $input['logs'] = getLogs($quy, $input);
            $quy->update($input);
        }

        return true;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Quy $quy
     *
     * @return \Illuminate\Http\Response
     */
    public function history(int $id)
    {
        $pages = $this->quyRepository->findById($id);
        if(empty($pages->logs))
            $history = [];
        else
            $history = json_decode($pages->logs, true);
        return view('backend.partials.page.history', compact( 'pages','history'));
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (!empty($value)) {
            $this->_filterColumn('name', $value, $query);
            $this->_filterColumn('id', $value, $query);
        }
        if (isset($searchBy) && !empty($searchBy)) {
            foreach ($searchBy as $val) {

                // need
                $val = formatParrams($val);

                if (key($val) == 'category_id') {
                    $query->whereHas('category', function ($query) use($val) {
                        $query->where('category_id', $val);
                    });
                }
                if (key($val) == 'published_at') {
                    $query->whereBetween('published_at', [$val['published_at'][0]['start'], $val['published_at'][0]['end']]);
                }
            }
        }
    }


    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->orWhereIn('id', function ($query) use ($keyword) {
                $query->select(DB::raw('quys_id'))
                    ->from('quy_detail')
                    ->whereRaw("`language_id` = " . (int)getCurrentLangId())
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }

        if ($column == 'id') {
            $query->orWhere('id', $keyword);
        }
    }
}

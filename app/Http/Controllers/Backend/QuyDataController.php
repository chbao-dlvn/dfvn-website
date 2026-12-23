<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\QuyData;
use App\Repository\QuyDataRepositoryInterface;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class QuyDataController extends Controller
{
    private $quyDataRepository;

    public $quys = [];
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(QuyDataRepositoryInterface $quyDataRepository)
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
        $this->quyDataRepository = $quyDataRepository;

        $this->quys = getQuys();

        View::share('routePage', 'quy-value');
        View::share('titlePrefix', 'Data Quỹ');
        View::share('descriptionPage', 'Data Quỹ');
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
                    "label" => "Tên Quỹ Con/Kỳ định giá",
                    "data"  => "quys_id",
                    "name"  => "quys_id",
                    "renderHtml" => 'badge',
                    "filter" => [
                        'label' => "Quỹ",
                        "type" => "select",
                        'data' => $this->quys,
                        'value' => ''
                    ],
                ],
                [
                    "label" => "Tên Quỹ Cha/Lãi suất",
                    "data"  => "category_id",
                    "name"  => "category_id",
                    "renderHtml" => 'badge',
                ],
                [
                    "label"      => "Giá trị",
                    "data"       => "value",
                    "name"       => "value"
                ],
                [
                    "label"      => "Đơn vị",
                    "data"       => "type",
                    "name"       => "type"
                ],
                [
                    "label"      => "Ngày công bố",
                    "data"       => "published_at",
                    "name"       => "published_at",
                    "filter" => [
                        "label" => "Ngày công bố",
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
            'url' => route('admin.quy-value.show', ['index']),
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
        $quys = $this->quys;
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title= "Thêm mới";

        return view('backend.partials.page.create_edit', compact('title','action','quys', 'language'));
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
            'quys_id' => 'required',
            'value' => 'required|regex:"^\d+(,\d+)?$"|not_regex:([<>/a-z])',
            'type' => 'required',
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
        ],[
            'quys_id.required' => 'Quỹ/kỳ không được rỗng',
            'value.required' => 'Value không được rỗng',
            'value.regex' => 'Value sai định dạng 1111,11',
            'value.not_regex' => 'Value phải > 0',
            'type.required' => 'Loại không được rỗng',
            'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',
            'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
            'published_at.required' => 'Ngày công bố không được rỗng'
        ]);

        DB::beginTransaction();

        try {

            $data = $request->all();
            $pos = strpos($data['value'], '.');
            $pos2 = substr_count($data['value'], ',');

            if ($pos || $pos2 >= 2) {
                return redirect()->route('admin.quy-value.index')->with('error', 'quy value sai định dạng 11111,21');
            }

            $data['status'] = 0;

            $data['value'] = removeXss($data['value']);
            $this->quyDataRepository->create($data);

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();

            return redirect()->route('admin.quy-value.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.quy-value.index')->with('success', 'Quy data created successfully.');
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
            $data = $this->quyDataRepository->paginate($start, $pageSize);
            $count_total = $this->quyDataRepository->count([], []);
            $query = QuyData::query();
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
            })->addColumn('quys_id', function ($row) {
                $temps = [];

                $quy = $row->quys()->with('detail', function($query) {
                    $query->where('language_id', getCurrentLangId());
                })->get();

                if ($quy){
                    foreach ($quy as $key => $v) {
                        $temps[] = [
                            'data'=> $v->detail->first()->name,
                            'class'=> $key % 2 == 0 ? 'bg-success' : 'bg-secondary',
                        ];
                    }
                }

                return $temps;
            })->addColumn('category_id', function ($row) {
                $temps = [];
                $quy = $row->quys()->where('id', $row->quys_id)->get();

                if ($quy){
                    foreach ($quy as $key => $v) {
                        $categories = Category::where(['status' => EnumCommon::STATUS_ACTIVE, 'id' => $v->category_id])
                            ->with('detail', function ($query) {
                                $query->where('language_id', getCurrentLangId());
                            })->first();
                        $temps[] = [
                            'data'=> $categories ? $categories->detail->first()->name: '',
                            'class'=> $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                        ];
                    }
                }

                return $temps;
            })->addColumn('published_at', function ($row) {
                return date('Y-m-d H:i:s', strtotime($row->published_at));
            })->addColumn('action', function ($row) {
                $btn  = '<a href="' . route('admin.quy-value.show', $row->id)
                        . '" class="btn btn-primary btn-sm">View</a> ';
                $btn  .= '<a href="' . route('admin.quy-value.history', $row->id)
                    . '" class="btn btn-light-danger btn-sm">History</a> ';
                $user = Auth::user();
                if ($user->can('quy-create')) {
                    $btn .= '<a href="' . route('admin.quy-value.edit', $row->id)
                            . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                "recordsTotal"    => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.quy-value.index')->with('error', 'Quy data không tồn tại');
        }

        $quyValue = $this->quyDataRepository->findById($id);

        if (!$quyValue) {
            return redirect()->route('admin.quy-value.index')->with('error', 'Quy data không tồn tại');
        }

        return view('backend.partials.page.show', compact('quyValue'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\QuyData $quy
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $action = 'update';
        $quys = $this->quys;
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title = "Cập nhật";
        $item = $this->quyDataRepository->findById($id);

        return view('backend.partials.page.create_edit', compact('title','action', 'item', 'quys', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\QuyData             $quy
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        request()->validate([
            'quys_id' => 'required',
            'value' => 'required|regex:"^\d+(,\d+)?$"|not_regex:([<>/a-z])',
            'type' => 'required',
            'published_at' => ['required','date',new \App\Rules\DateMultiFormat,'after:'. date('2016-m-d')],
        ],[
            'quys_id.required' => 'Quỹ/kỳ không được rỗng',
            'value.required' => 'Value không được rỗng',
            'value.regex' => 'Value sai định dạng 1111,11',
            'value.not_regex' => 'Value phải > 0',
            'type.required' => 'Loại không được rỗng',
            'published_at.after' => 'Năm xuất bản phải lớn hơn hoặc bằng 2016',
            'published_at.date' => 'Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ',
            'published_at.required' => 'Ngày công bố không được rỗng'
        ]);

        $data = $request->all();
        $pos = strpos($data['value'], '.');

        $pos2 = substr_count($data['value'], ',');

        if ($pos || $pos2 >= 2) {
            return redirect()->route('admin.quy-value.index')->with('error', 'quy value sai định dạng 11111,21');
        }

        $data['status'] = 0;

        $quy = $this->quyDataRepository->findById($id);
        if (!$quy) {
            return redirect()->route('admin.quy-value.index')->with('error', 'quy value không tồn tại');
        }

        $this->quyDataRepository->update($quy->id, $data);

        return redirect()->route('admin.quy-value.index')->with('success', 'Quy data updated successfully');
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

        $quy = $this->quyDataRepository->findById($input['id']);
        if($quy){
            if($quy->{$input['name']} == StatusEnum::ACTIVATED()->value || $quy->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $quy->{$input['name']};

            $attributes = array_keys($quy->toArray());

            if(!in_array('logs',$attributes))
            {
                Schema::table('quy_data', function ($table) {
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
        $pages = $this->quyDataRepository->findById($id);
        if(empty($pages->logs))
            $history = [];
        else
            $history = json_decode($pages->logs, true);
        return view('backend.partials.page.history', compact( 'pages', 'history'));
    }

    public function _filter($searchBy, $value, &$query)
    {
        if (isset($searchBy) && !empty($searchBy)) {
            foreach ($searchBy as $val) {

                // need
                $val = formatParrams($val);

                if (key($val) == 'quys_id') {
                    $query->orWhere('quys_id', $val['quys_id']);
                }
                if (key($val) == 'published_at') {
                    $query->whereBetween('published_at', [$val['published_at'][0]['start'], $val['published_at'][0]['end']]);
                }
            }
        }
    }

}

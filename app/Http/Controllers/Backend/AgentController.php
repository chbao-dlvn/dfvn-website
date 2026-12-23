<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Agent;
use App\Models\Province;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\AgentRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AgentController extends Controller
{

    private $agentRepository;
    private $langIdDefault;
    private $lang;

    public $provinces = [];
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(AgentRepositoryInterface $agentRepository)
    {
        $this->middleware('permission:agent-list|agent-create|agent-edit|agent-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:agent-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:agent-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:agent-publisher', ['only' => ['destroy']]);
        $this->agentRepository = $agentRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $provinces = Province::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('parent_id', '<>', 0)
            ->with('detail', function($query) {
                $query->where('language_id', $this->langIdDefault);
            })->get();

        if(!$provinces->isEmpty()) {
            foreach($provinces as $c) {
                $this->provinces[$c->id] = $c->detail->first()->name;
            }
        }

        View::share('routePage', 'agent');
        View::share('titlePrefix', 'CS Public');
        View::share('descriptionPage', 'CS Public');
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
                    "label" => "Tỉnh thành",
                    "data"  => "province_id",
                    "name"  => "province_id",
                ],
                [
                    "label" => "Tên",
                    "data"  => "name",
                    "name"  => "name",
                ],
                [
                    "label"      => "SĐT",
                    "data"       => "phone",
                    "name"       => "phone"
                ],
                [
                    "label"      => "Địa chỉ",
                    "data"       => "address",
                    "name"       => "address",
                ],
                [
                    "label"      => "Tọa độ",
                    "data"       => "latLang",
                    "name"       => "latLang",
                ],
                [
                    "label"      => "Trạng thái",
                    "data"       => "status",
                    "name"       => "status",
                    "renderHtml" => $user->can('agent-publisher') ?  'switch' : 'badge',
                ],
                [
                    "label"      => "Hành động",
                    "data"       => "action",
                    "name"       => "action",
                    'class' => 'noExport',
                    "orderable"  => false,
                    "searchable" => false,
                ],
            ],

            'order' => [0, 'desc'],
            'export' => [
                'excel' => [
                    'text' => '<i class="bi bi-box-arrow-down"></i>Export SC Public',
                    'titleAttr' => 'Excel SC Public',
                    'title' => 'Export-SC-Public',
                ]
            ],
            'url' => route('admin.agent.show', ['index']),
        ];
        $title= "Quản lý";

        $configJson = json_encode($config, true);

        if (!Schema::hasColumn('agents', 'sort'))
        {
            Schema::table('agents', function ($table) {
                $table->integer('sort')->nullable()->create();
            });
        }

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
        $province = $this->provinces;
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title= "Thêm mới";

        return view('backend.partials.page.create_edit', compact('title','action','province', 'language'));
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
            'address_lang_vi' => 'required',
        ]);

        DB::beginTransaction();

        try {

            $data = $request->all();
            $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';
            $data['phone'] = $data['phone'] ?? '--';
            $data['fax'] = $data['fax'] ?? '--';

            $user = Auth::user();
            if(!$user->can('agent-publisher'))
                $data['status'] = 0;

            $agent = $this->agentRepository->create($data);

            $dataDetail = getDetail($data);

            if($dataDetail){
                foreach ($dataDetail as $k => $detail){
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $agent->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();

            return redirect()->route('admin.agent.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.agent.index')->with('success', 'Agent created successfully.');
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
            $data = $this->agentRepository->paginate($start, $pageSize);
            $count_total = $this->agentRepository->count([], []);
            $query = Agent::query();
            $this->_filter('', $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->filter(function ($query) use ($request) {
                $this->_filter('', $request['search']['value'], $query);
            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if(!$user->can('agent-publisher')){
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
            })->addColumn('province_id', function ($row) {

                return getProvinceById($row['province_id']);
            })->addColumn('name', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->name : '';
            })->addColumn('latLang', function ($row) {

                return $row['lat'].' - '.$row['lng'];
            })->addColumn('address', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->address : '';
            })->addColumn('action', function ($row) {
                $btn  = '<a href="' . route('admin.agent.show', $row->id)
                        . '" class="btn btn-primary btn-sm">View</a> ';
                $user = Auth::user();
                if ($user->can('agent-create')) {
                    $btn .= '<a href="' . route('admin.agent.edit', $row->id)
                            . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                "recordsTotal"    => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.agent.index')->with('error', 'Agent không tồn tại');
        }

        $agent = $this->agentRepository->findById($id);
        $agent->detail->toArray();

        if (!$agent) {
            return redirect()->route('admin.agent.index')->with('error', 'Agent không tồn tại');
        }

        return view('backend.partials.page.show', compact('agent'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Agent $agent
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Agent $agent)
    {
        $action = 'update';
        $province = $this->provinces;
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title = "Cập nhật";
        $item = $agent;
        $itemDetail = [];
        foreach ($agent->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        return view('backend.partials.page.create_edit', compact('title','action','item','itemDetail', 'province', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Agent             $agent
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Agent $agent)
    {
        request()->validate([
            'name_lang_vi' => 'required',
            'address_lang_vi' => 'required',
        ]);

        $data = $request->all();
        $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';
        $data['phone'] = $data['phone'] ?? '--';
        $data['fax'] = $data['fax'] ?? '--';

        $user = Auth::user();
        if(!$user->can('agent-publisher'))
            unset($data['status']);

        $this->agentRepository->update($agent->id, $data);
        $dataDetail = getDetail($data);

        if($dataDetail){
            foreach ($dataDetail as $k => $detail){
                $language = DB::table('language')->where('code', '=', $k)->first();
                $agent->detail()->where('language_id','=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.agent.index')->with('success', 'Agent updated successfully');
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

        $agent = $this->agentRepository->findById($input['id']);
        if($agent){
            if($agent->{$input['name']} == StatusEnum::ACTIVATED()->value || $agent->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $agent->{$input['name']};
            $agent->update($input);
        }

        return true;
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (!empty($value)) {
            $this->_filterColumn('name', $value, $query);
            $this->_filterColumn('id', $value, $query);
        }
    }


    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->orWhereIn('id', function ($query) use ($keyword) {
                $query->select(DB::raw('agent_id'))
                    ->from('agent_detail')
                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }

        if ($column == 'id') {
            $query->orWhere('id', $keyword);
        }
    }
}

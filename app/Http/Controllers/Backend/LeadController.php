<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\LeadsRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class LeadController extends Controller
{

    private $leadsRepository;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(LeadsRepositoryInterface $leadsRepository)
    {
//        INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (NULL, 'leads-list', 'web', '2022-09-26 12:06:09', '2022-09-26 12:06:09'), (NULL, 'leads-create', 'web', '2022-09-26 12:06:09', '2022-09-26 12:06:09'), (NULL, 'leads-edit', 'web', '2022-09-26 12:06:09', '2022-09-26 12:06:09'), (NULL, 'leads-delete', 'web', '2022-09-26 12:06:09', '2022-09-26 12:06:09');

        $this->middleware('permission:leads-list|leads-create|leads-edit|leads-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:leads-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:leads-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:leads-publisher', ['only' => ['destroy']]);
        $this->leadsRepository = $leadsRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $this->category = getCate(EnumCommon::TYPE_CATEGORY_PRODUCT);
        $this->tag  = getTag(EnumCommon::TYPE_TAG_PRODUCT, $this->langIdDefault);

        View::share('routePage', 'leads');
        View::share('titlePrefix', 'AD');
        View::share('descriptionPage', 'AD');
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
                    "label" => "Mã Code",
                    "data"  => "source",
                    "name"  => "source",
                ],
                [
                    "label" => "Url",
                    "data"  => "url",
                    "name"  => "url",
                    "renderHtml" => 'link'
                ],
                [
                    "label"      => "Email",
                    "data"       => "email",
                    "name"       => "email",
                ],
                [
                    "label"      => "Trạng thái",
                    "data"       => "status",
                    "name"       => "status",
                    "renderHtml" => $user->can('leads-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.leads.show', ['index']),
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

        return view('backend.partials.page.create_edit', compact('title','action'));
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
            'name' => 'required',
            'email' => 'required|email',
            'source' => 'required|unique:leads',
        ],[
            'name.required' => 'Vui lòng nhập Tên!',
            'email.required' => 'Vui lòng nhập Email!',
            'source.required' => 'Vui lòng nhập Source!',
            'source.unique' => 'Source đã tồn tại!',
        ]);


        DB::beginTransaction();
        try {

            $data = $request->all();
            $data['source'] = strtolower($data['source']);

            $user = Auth::user();
            if(!$user->can('leads-publisher'))
                $data['status'] = 0;

            checkXss($data, 1);
            $this->leadsRepository->create($data);

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.leads.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.leads.index')->with('success', 'leads created successfully.');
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
            $data = $this->leadsRepository->paginate($start, $pageSize, []);
            $count_total = $this->leadsRepository->count([], []);
            $query = Lead::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);

            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->filter(function ($query) use($request) {

                $this->_filter($request['searchBy'], $request['search']['value'], $query);

            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if(!$user->can('leads-publisher')){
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
            })->addColumn('url', function ($row) {
                return [
                    route('frontend.calculate_tool',['calculate_tool' => \Illuminate\Support\Facades\Lang::get('routes.calculate_tool')])."?utm_source=".$row->source,
//                    route('frontend.calculate_tool',['calculate_tool' => \Illuminate\Support\Facades\Lang::get('routes.calculate_tool')])."?pro=ULP5&source=".$row->source,
//                    route('frontend.calculate_tool',['calculate_tool' => \Illuminate\Support\Facades\Lang::get('routes.calculate_tool')])."?pro=ILP&source=".$row->source,
//                    route('frontend.calculate_tool',['calculate_tool' => \Illuminate\Support\Facades\Lang::get('routes.calculate_tool')])."?pro=MTL101&source=".$row->source,
//                    route('frontend.calculate_tool_sub',['calculate_tool_v2' => \Illuminate\Support\Facades\Lang::get('routes.calculate_tool_v2')])."?pro=ADD3&source=".$row->source,
//                    route('frontend.calculate_tool_sub',['calculate_tool_v2' => \Illuminate\Support\Facades\Lang::get('routes.calculate_tool_v2')])."?pro=HCO&source=".$row->source,
//                    route('frontend.calculate_tool_sub',['calculate_tool_v2' => \Illuminate\Support\Facades\Lang::get('routes.calculate_tool_v2')])."?pro=CI88_ADD_UL&source=".$row->source,
                ];
            })->addColumn('action', function ($row) {
                $btn  = '<a href="' . route('admin.leads.show', $row->id)
                    . '" class="btn btn-primary btn-sm">View</a> ';
                $btn  .= '<a href="' . route('admin.leads.history', $row->id)
                    . '" class="btn btn-light-danger btn-sm">History</a> ';
                $user = Auth::user();
                if ($user->can('leads-create')) {
                    $btn .= '<a href="' . route('admin.leads.edit', $row->id)
                        . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                "recordsTotal" => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.leads.index')->with('error', 'leads không tồn tại');
        }

        $leads = $this->leadsRepository->findById($id);

        if (!$leads) {
            return redirect()->route('admin.leads.index')->with('error', 'leads không tồn tại');
        }

        return view('backend.partials.page.show', compact('leads'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Page $leads
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $action = 'update';
        $title = "Cập nhật";
        $page = $this->leadsRepository->findById($id);

        if (!$page) {
            return redirect()->route('admin.leads.index')->with('error', 'leads không tồn tại');
        }

        $item = $page;

        return view('backend.partials.page.create_edit', compact('title', 'action','item'));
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
            'name' => 'required',
            'email' => 'required|email',
            'source' => 'required|unique:leads,source,'.$id,
        ],[
            'name.required' => 'Vui lòng nhập Tên!',
            'email.required' => 'Vui lòng nhập Email!',
            'source.required' => 'Vui lòng nhập Source!',
            'source.unique' => 'Source đã tồn tại!',
        ]);

        $page = $this->leadsRepository->findById($id);
        if (!$page) {
            return redirect()->route('admin.leads.index')->with('error', 'leads không tồn tại');
        }


        $data = $request->all();
        $data['source'] = strtolower($data['source']);
        //always inactive when edit => rule from DLVN 25/10
        $data['status'] = 0;
        checkXss($data, 1);
        $this->leadsRepository->update($page->id, $data);

        return redirect()->route('admin.leads.index')->with('success', 'leads updated successfully');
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

        $leads = $this->leadsRepository->findById($input['id']);
        if($leads){
            if($leads->{$input['name']} == StatusEnum::ACTIVATED()->value || $leads->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $leads->{$input['name']};

            $input['logs'] = getLogs($leads, $input);

            $input['typeLog'] = 'unpublish';
            if($input[$input['name']] == 1)
                $input['typeLog'] = 'publish';
            $input['logs'] = getLogs($leads, $input);

            unset($input['name']);
            $leads->update($input);
        }

        return true;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Page $leads
     *
     * @return \Illuminate\Http\Response
     */
    public function history(int $id)
    {
        $leads = $this->leadsRepository->findById($id);
        if(empty($leads->logs))
            $history = [];
        else
            $history = json_decode($leads->logs, true);
        return view('backend.partials.page.history', compact( 'leads','history'));
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (!empty($value)) {
            if(is_numeric($value)){
                $this->_filterColumn('id', $value, $query);
            }else{
                $this->_filterColumn('name', $value, $query);
                $this->_filterColumn('source', $value, $query);
            }
        }
        //dd($query->toSql());
    }

    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->whereRaw("`name` like '%" . $keyword . "%'");
        }
        if ($column == 'source') {
            $query->orWhereRaw("`source` like '%" . $keyword . "%'");
        }
        if ($column == 'id') {
            $query->where('id', $keyword);
        }
    }
}

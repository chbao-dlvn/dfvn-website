<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\Language;
use App\Repository\ProvinceRepositoryInterface;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class ProvinceController extends Controller
{

    private $provinceRepository;
    private $langIdDefault;
    private $lang;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(ProvinceRepositoryInterface $provinceRepository)
    {
        $this->middleware('permission:province-list|province-create|province-edit|province-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:province-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:province-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:province-publisher', ['only' => ['destroy']]);
        $this->provinceRepository = $provinceRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'province');
        View::share('titlePrefix', 'Tỉnh thành');
        View::share('descriptionPage', 'Tỉnh thành');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();

        $title = "Quản lý";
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
                    "label" => "Cấp cha",
                    "data" => "parent_id",
                    "name" => "parent_id",
                ],
                [
                    "label" => "Loại",
                    "data" => "type",
                    "name" => "type",
                ],
                [
                    "label" => "Sắp xếp",
                    "data" => "sort",
                    "name" => "sort",
                ],
                [
                    "label" => "Trạng thái",
                    "data" => "status",
                    "name" => "status",
                    "renderHtml" => $user->can('province-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.province.show', ['index']),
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

        $prov = getProvinceCms();

        return view('backend.partials.page.create_edit', compact('title', 'action', 'prov', 'language'));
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
            'name_lang_vi' => 'required'
        ]);

        DB::beginTransaction();

        try {

            $data = $request->all();
            $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';

            $user = Auth::user();
            if(!$user->can('province-publisher'))
                $data['status'] = 0;

            $province = $this->provinceRepository->create($data);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $province->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.province.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.province.index')->with('success', 'Province created successfully.');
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
            $data = $this->provinceRepository->paginate($start, $pageSize);
            $count_total = $this->provinceRepository->count([], []);
            $query = Province::query();
            $this->_filter('', $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if(!$user->can('province-publisher')){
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
            })->addColumn('parent_id', function ($row) {

                $provinces = Province::where(['id' => $row->parent_id])
                    ->with('detail', function ($query) {
                        $query->where('language_id', $this->langIdDefault);
                    })->get();

                $temp = !$provinces->isEmpty() ? $provinces->first()->detail->first()->name : '--';

                return $temp;
            })->addColumn('name', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->name : '';
            })->addColumn('type', function ($row) {

                $temps = [
                    'area' => 'Khu vực',
                    'province' => 'Tỉnh thành',
                    'district' => 'Quận/Huyện',
                ];

                return isset($temps[$row->type]) ? $temps[$row->type]: '-';
            })->addColumn('action', function ($row) {
                $btn = '<a href="' . route('admin.province.show', $row->id)
                    . '" class="btn btn-primary btn-sm">View</a> ';
                $user = Auth::user();
                if ($user->can('province-create')) {
                    $btn .= '<a href="' . route('admin.province.edit', $row->id)
                        . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->filter(function ($query) use ($request) {
                $this->_filter('', $request['search']['value'], $query);
            })->with([
                "recordsTotal" => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.province.index')->with('error', 'Province không tồn tại');
        }

        $province = $this->provinceRepository->findById($id);
        $province->detail->toArray();

        if (!$province) {
            return redirect()->route('admin.province.index')->with('error', 'Province không tồn tại');
        }

        return view('backend.partials.page.show', compact('province'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Province $province
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Province $province)
    {
        $action = 'update';
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $title = "Cập nhật";

        $item = $province;
        $itemDetail = [];
        foreach ($province->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }
        $prov = getProvinceCms();

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'itemDetail', 'prov', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Province $province
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Province $province)
    {
        request()->validate([
            'name_lang_vi' => 'required',

        ]);

        $data = $request->all();
        $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';

        $user = Auth::user();
        if(!$user->can('province-publisher'))
            unset($data['status']);

        $this->provinceRepository->update($province->id, $data);
        $dataDetail = getDetail($data);

        if ($dataDetail) {
            foreach ($dataDetail as $k => $detail) {
                $language = DB::table('language')->where('code', '=', $k)->first();
                $province->detail()->where('language_id', '=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.province.index')->with('success', 'Province updated successfully');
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

        $province = $this->provinceRepository->findById($input['id']);
        if ($province) {
            if ($province->{$input['name']} == StatusEnum::ACTIVATED()->value || $province->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $province->{$input['name']};
            $province->update($input);
        }

        return true;
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (!empty($value)) {
            $this->_filterColumn('parent_id', $value, $query);
            $this->_filterColumn('name', $value, $query);
            $this->_filterColumn('id', $value, $query);
        }
    }


    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'parent_id') {
            $query->orWhereIn('id', function ($query) use ($keyword) {
                $query->select(DB::raw('id'))
                    ->from('province')
                    ->whereIn('parent_id', function ($query) use ($keyword) {
                        $query->select(DB::raw('id'))
                            ->from('province')
                            ->whereRaw("`parent_id` = 0")
                            ->whereIn('id', function ($query) use ($keyword) {
                                $query->select(DB::raw('province_id'))
                                    ->from('province_detail')
                                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                                    ->whereRaw("`name` like '%" . $keyword . "%'");
                            });
                    });
            });
        }

        if ($column == 'name') {
            $query->orWhereIn('id', function ($query) use ($keyword) {
                $query->select(DB::raw('province_id'))
                    ->from('province_detail')
                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }

        if ($column == 'id') {

            $query->orWhere('id', $keyword);
        }
    }
}

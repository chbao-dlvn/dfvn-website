<?php

namespace App\Http\Controllers\Backend;

use App\Enums\EnumCommon;
use App\Models\Lead;
use App\Repository\LeadCalculateRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LeadCalculate;
use DB;
use DataTables;
use Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class LeadCalculateController extends Controller
{

    private $leadCalculateRepository;

    public $option = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(LeadCalculateRepositoryInterface $leadCalculateRepository)
    {
        $this->leadCalculateRepository = $leadCalculateRepository;

        $this->middleware('permission:lead-calculate-list', ['only' => ['index', 'store', 'show']]);
        View::share('routePage', 'lead-calculate');
        View::share('titlePrefix', 'Khách hàng tính phí');
        View::share('descriptionPage', 'Khách hàng tính phí');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $title = "Quản lý";
        $btnCreat = false;

        if ($request->get('reset') == 1)
            $request->session()->put('filter', json_encode([], true));
        $tmp = json_decode($request->session()->get('filter'), true);

        if (!Schema::hasColumn('lead_calculate', 'current_url'))
        {
            Schema::table('lead_calculate', function ($t) {
                $t->string('current_url')->nullable()->create();
            });
        }
        $data = [];
        if (is_array($tmp)) {
            foreach ($tmp as $val) {
                foreach ($val as $k => $v) {
                    $data[$k] = $v;
                }
            }
        }
        $mLeadCalculate = new LeadCalculate();
        $leadAll = $mLeadCalculate->getSource();

        $listAd = DB::table('leads')->pluck('source')->toArray();

        $leadReturn = [];
        if ($leadAll){
            foreach ($leadAll as $l){
                if (array_search(strtolower($l->source), $listAd) === false){
                    $leadReturn[$l->source] = 'Nguồn: '.$l->source;
                }
            }
        }

        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data" => "id",
                    "name" => "id",
                    "renderHtml" => 'html',
                ],
                [
                    "label" => "Ngày liên hệ",
                    "data" => "created_at",
                    "name" => "created_at",
                    "filter" => [
                        "label" => "Ngày liên hệ",
                        "type" => "date",
                        'value' => isset($data["created_at"]) ? $data["created_at"] : 0
                    ],
                ],
                [
                    "label" => "Họ tên",
                    "data" => "name",
                    "name" => "name",
                ],
                [
                    "label" => "Ngày sinh",
                    "data" => "birthday",
                    "name" => "birthday",
                ],
                [
                    "label" => "SĐT",
                    "data" => "phone",
                    "name" => "phone",
                ],
                [
                    "label" => "Email",
                    "data" => "email",
                    "name" => "email",
                ],
                [
                    "label" => "KH đồng ý TV",
                    "data" => "agree_noidung2",
                    "name" => "agree_noidung2",
                    "renderHtml" => 'custom',
                ],
                [
                    "label" => "Tỉnh thành",
                    "data" => "province",
                    "name" => "province",
                ],
                [
                    "label" => "Quận",
                    "data" => "district",
                    "name" => "district",
                ],
                [
                    "label" => "Sản phẩm",
                    "data" => "product",
                    "name" => "product",
                    "filter" => [
                        "label" => "Sản Phẩm",
                        "type" => "select",
                        "data" => [
                            'An Tâm Song Hành' => 'An Tâm Song Hành',
                            'An Thịnh Đầu Tư' => 'An Thịnh Đầu Tư',
                            'Đại Gia An Phúc' => 'Đại Gia An Phúc',
                            'An Nhàn Hưu Trí' => 'An Nhàn Hưu Trí',
                            'Tai Nạn Cao Cấp' => 'Tai Nạn Cao Cấp',
                            'Chăm Sóc Sức Khỏe Toàn Cầu' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                            'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện'
                        ],
                        "value" => isset($data["product"]) ? $data["product"] : 0
                    ],
                ],
                [
                    "label" => "Nguồn",
                    "data" => "source",
                    "name" => "source",
                    "filter" => [
                        "label" => "Nguồn",
                        "type" => "select",
                        "data" => $leadReturn,
                        "value" => isset($data["source"]) ? $data["source"] : 0
                    ],
                ],
                [
                    "label" => "Giới tính",
                    "data" => "gender",
                    "name" => "gender",
                ],
                [
                    "label" => "Thu nhập",
                    "data" => "income",
                    "name" => "income",
                ],
                [
                    "label" => "Tổng mức bảo vệ",
                    "data" => "total_money",
                    "name" => "total_money",
                ], [
                    "label" => "Tổng phí",
                    "data" => "total_fee",
                    "name" => "total_fee",
                ],
                [
                    "label" => "Loại",
                    "data" => "type",
                    "name" => "type",
                ],
                [
                    "label" => "Đã xem",
                    "data" => "seen",
                    "name" => "seen",
                    "renderHtml" => 'custom',
                ],
                [
                    "label" => "Link tracking",
                    "data" => "current_url",
                    "name" => "current_url",
                ],
                [
                    "label" => "Link pdf",
                    "data" => "link_pdf",
                    "name" => "link_pdf",
                ],
                [
                    "label" => "Đường dẫn",
                    "data" => "link",
                    "name" => "link",
                    "renderHtml" => 'link',
                ],
                [
                    "label" => "Sản phẩm phụ",
                    "data" => "sub_product",
                    "name" => "sub_product",
                ],
                [
                    "label" => "Hành động",
                    'class' => 'noExport',
                    "data" => "action",
                    "name" => "action",
                    "orderable" => false,
                    "searchable" => false,
                ]
            ],
            'order' => [0, 'desc'],
            'export' => [
                'excel' => [
                    'text' => '<i class="bi bi-box-arrow-down"></i>Export Lead',
                    'titleAttr' => 'Excel Khách tính phí',
                    'title' => 'Export-lead-calculate',
                ]
            ],
            'url' => route('admin.lead-calculate.show', ['index'])
        ];

        $configJson = json_encode($config, true);
        return view('backend.partials.page.index', compact('btnCreat', 'title', 'configJson', 'config'));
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

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->leadCalculateRepository->paginate($start, $pageSize);
            $count_total = $this->leadCalculateRepository->count([], []);

            $query = LeadCalculate::query()
                ->whereNotIn('source', DB::table('leads')->pluck('source'));
            if (!isset($request['searchBy'][0]['source'])){
                $query->orWhere('source', '=',null)
                    ->orWhere('source', '=','');
            }

            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $countFilter = $query->count();


            return Datatables::of($data)->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $query->whereNotIn('source', DB::table('leads')->pluck('source'));

                    if (!isset($request['searchBy'][0]['source'])){
                        $query->orWhere('source', '=',null)
                            ->orWhere('source', '=','');
                    }

                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })
                ->addColumn('token', function ($row) {
                    return csrf_token();
                })->addColumn('link', function ($row) {
                    //URL::forceRootUrl(env('APP_URL'));
                    $route[] = route('admin.lead-calculate.show', [
                        'lead_calculate' => $row->id
                    ]);

                    return $route;
                })->addColumn('link_pdf', function ($row) {
                    //URL::forceRootUrl(env('APP_URL'));
                    $route[] = $row->link_pdf ? env('APP_URL'). $row->link_pdf : "";

                    return $route;
                })->addColumn('province', function ($row) {
                    $list = getProvince(getCurrentLangId());
                    return isset($list[$row->province]) ? $list[$row->province] : $row->province;
                })->addColumn('district', function ($row) {
                    $list = getProvinceCms(getCurrentLangId());
                    return isset($list[$row->district]) ? $list[$row->district] : $row->district;
                })->addColumn('seen', function ($row) {
                    $temp = config('global.status_seen');
                    return isset($temp[$row->seen]) ? $temp[$row->seen] : '--';
                })->addColumn('type', function ($row) {
                    $temp = config('global.type_contact');
                    return isset($temp[$row->type]) ? $temp[$row->type] : '--';
                })->addColumn('gender', function ($row) {
                    return $row->gender == "0" ? 'Nữ' : "Nam";
                })->addColumn('created_at', function ($row) {
                    return date('Y-m-d H:i:s', strtotime($row->created_at));
                })->addColumn('birthday', function ($row) {
                    return date('d/m/Y', strtotime($row->birthday));
                })->addColumn('agree_noidung2', function ($row) {
                    return $row->agree_noidung2 == "1" ? "Có" : "Không";
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.lead-calculate.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';

                    return $btn;
                })->with([
                    "recordsTotal"    => $count_total,
                    "recordsFiltered" => $countFilter,
                ])
                ->rawColumns(['action'])
                ->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.lead-calculate.index')->with('error', 'LeadCalculate không tồn tại');
        }

        $leadCalculate = LeadCalculate::find($id);

        if (!$leadCalculate)
            return redirect()->route('admin.lead-calculate.index')
                ->with('error', 'LeadCalculate không tồn tại');

        if ($leadCalculate->seen === EnumCommon::STATUS_NOT_SEEN) {
            $leadCalculate->seen = EnumCommon::STATUS_SEEN;
            $leadCalculate->save();
        }

        return view('backend.partials.page.show', compact('leadCalculate'));
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (isset($searchBy) && !empty($searchBy)) {
            foreach ($searchBy as $val) {

                // need
                $val = formatParrams($val);

                if (key($val) == 'created_at') {
                    $query->whereBetween('created_at', [$val['created_at'][0]['start'], $val['created_at'][0]['end']]);
                }
                if (key($val) == 'source') {
                    $query->where('source', $val['source'])
                        ->where('source', '<>', null)
                        ->where('source', '<>', '');
                }
                if (key($val) == 'product') {
                    $query->where('product', $val['product']);
                }

            }
        }

        if (!empty($value)) {
            $this->_filterColumn('phone', $value, $query);
            $this->_filterColumn('email', $value, $query);
            $this->_filterColumn('full_name', $value, $query);
            $this->_filterColumn('id', $value, $query);
        }
    }


    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'email') {
            $query->orWhereRaw("`email` like '%" . $keyword . "%'");
        }

        if ($column == 'name') {
            $query->orWhereRaw("`name` like '%" . $keyword . "%'");
        }
        if ($column == 'phone') {
            $query->orWhereRaw("`phone` like '%" . $keyword . "%'");
        }
        if ($column == 'id') {
            $query->orWhere('id', $keyword);
        }
    }
}


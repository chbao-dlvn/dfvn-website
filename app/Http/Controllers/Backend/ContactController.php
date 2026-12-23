<?php

namespace App\Http\Controllers\Backend;

use App\Enums\EnumCommon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use DB;
use DataTables;
use Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Repository\ContactRepositoryInterface;

class ContactController extends Controller
{

    private $contactRepository;

    public $option = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(ContactRepositoryInterface $contactRepository)
    {
        $this->contactRepository = $contactRepository;

        $this->middleware('permission:contact-list', ['only' => ['index', 'store', 'show']]);
        View::share('routePage', 'contact');
        View::share('titlePrefix', 'Liên hệ');
        View::share('descriptionPage', 'Liên hệ');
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

        $data = [];
        if (is_array($tmp)) {
            foreach ($tmp as $val) {
                foreach ($val as $k => $v) {
                    $data[$k] = $v;
                }
            }
        }
        if (!Schema::hasColumn('contact', 'current_url'))
        {
            Schema::table('contact', function ($t) {
                $t->string('current_url')->nullable()->create();
            });
        }

        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data" => "id",
                    "name" => "id",
                ],
                [
                    "label" => "Ngày liên hệ",
                    "data" => "created_at",
                    "name" => "created_at",
                    "filter" => [
                        "label" => "Ngày liên hệ",
                        "type" => "date",
                        'data' => $this->option,
                        'value' => isset($data["created_at"]) ? $data["created_at"] : 0
                    ],
                ],
                [
                    "label" => "Họ tên",
                    "data" => "full_name",
                    "name" => "full_name",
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
                    "label" => "From",
                    "data" => "address",
                    "name" => "address",
                ],
                [
                    "label" => "Khách hàng",
                    "data" => "dang_la",
                    "name" => "dang_la",
                ],
                [
                    "label" => "Link tracking",
                    "data" => "current_url",
                    "name" => "current_url",
                ],
                [
                    "label" => "Đã xem",
                    "data" => "seen",
                    "name" => "seen",
                    "renderHtml" => 'custom',
                ],
                [
                    "label" => "Nội dung",
                    "data" => "content",
                    "name" => "content"
                ],
                [
                    "label" => "Hành động",
                    "data" => "action",
                    "class" => "noExport",
                    "name" => "action",
                    "orderable" => false,
                    "searchable" => false,
                ],
            ],
            'order' => [0, 'desc'],
            'export' => [
                'excel' => [
                    'text' => '<i class="bi bi-box-arrow-down"></i>Export Contact',
                    'titleAttr' => 'Excel Contact',
                    'title' => 'Export-contact',
                ]
            ],
            'url' => route('admin.contact.show', ['index'])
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
            $data = $this->contactRepository->paginate($start, $pageSize);
            $count_total = $this->contactRepository->count([], []);
            $query = Contact::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $countFilter = $query->count();


            return Datatables::of($data)->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $query->where('dang_la', '<>', '');
                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })
                ->addColumn('token', function ($row) {
                    return csrf_token();
                })->addColumn('address', function ($row) {
                    $list = getProvince(getCurrentLangId());
                    return isset($list[$row->address]) ? $list[$row->address] : $row->address;
                })->addColumn('seen', function ($row) {
                    $temp = config('global.status_seen');
                    return isset($temp[$row->seen]) ? $temp[$row->seen] : '--';
                })->addColumn('dang_la', function ($row) {
                    $temp = config('global.iam');
                    return isset($temp[$row->dang_la]) ? $temp[$row->dang_la].' khách hàng' : '--';
                })->addColumn('created_at', function ($row) {
                    return date('Y-m-d H:i:s', strtotime($row->created_at));
                })->addColumn('agree_noidung2', function ($row) {
                    return $row->agree_noidung2 == "1" ? 'Có' : 'Không';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.contact.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';

                    return $btn;
                })->with([
                    "recordsTotal"    => $count_total,
                    "recordsFiltered" => $countFilter,
                ])
                ->rawColumns(['action'])
                ->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.contact.index')->with('error', 'Contact không tồn tại');
        }

        $contact = Contact::find($id);

        if (!$contact)
            return redirect()->route('admin.contact.index')
                ->with('error', 'Contact không tồn tại');

        if ($contact->seen === EnumCommon::STATUS_NOT_SEEN) {
            $contact->seen = EnumCommon::STATUS_SEEN;
            $contact->save();
        }

        return view('backend.partials.page.show', compact('contact'));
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

        if ($column == 'full_name') {
            $query->orWhereRaw("`full_name` like '%" . $keyword . "%'");
        }
        if ($column == 'phone') {
            $query->orWhereRaw("`phone` like '%" . $keyword . "%'");
        }
        if ($column == 'id') {
            $query->orWhere('id', $keyword);
        }
    }
}

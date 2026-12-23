<?php

namespace App\Http\Controllers\Backend;

use App\Enums\EnumCommon;
use App\Models\FormCarrer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use DataTables;
use Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Repository\FormCareerRepositoryInterface;

class FormCareerController extends Controller
{
    public $option = [];
    private $formCareerRepository;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(FormCareerRepositoryInterface $formCareerRepository)
    {
        $this->formCareerRepository = $formCareerRepository;

        $this->middleware('permission:form-career-list', ['only' => ['index', 'show']]);
        View::share('routePage', 'form-career');
        View::share('titlePrefix', 'Quản lý CV');
        View::share('descriptionPage', 'Quản lý CV');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $title = "Quản lý";

        if ($request->get('reset') == 1)
            $request->session()->put('filter', json_encode([], true));
        $tmp = json_decode($request->session()->get('filter'), true);

        if (!Schema::hasColumn('form_career', 'current_url'))
        {
            Schema::table('form_career', function ($t) {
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

        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data" => "id",
                    "name" => "id",
                ],
                [
                    "label" => "Họ tên",
                    "data" => "name",
                    "name" => "name",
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
                    "label" => "Vị trí",
                    "data" => "job",
                    "name" => "job",
                ],
                [
                    "label" => "File",
                    "data" => "file",
                    "name" => "file",
                    "renderHtml" => 'link',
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
                    "label" => "Ngày nộp CV",
                    "data" => "created_at",
                    "name" => "created_at",
                    "filter" => [
                        "label" => "Ngày nộp CV",
                        "type" => "date",
                        'data' => $this->option,
                        'value' => isset($data["created_at"]) ? $data["created_at"] : 0
                    ],
                ],
                [
                    "label" => "Hành động",
                    'class' => 'noExport',
                    "data" => "action",
                    "name" => "action",
                    "orderable" => false,
                    "searchable" => false,
                ],
            ],
            'order' => [0, 'desc'],
            'export' => [
                'excel' => [
                    'text' => '<i class="bi bi-box-arrow-down"></i>Export CV',
                    'titleAttr' => 'Excel CV',
                    'title' => 'Export-cv',
                ]
            ],
            'url' => route('admin.form-career.show', ['index'])
        ];

        $btnCreat = false;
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
            $data = $this->formCareerRepository->paginate($start, $pageSize);
            $count_total = $this->formCareerRepository->count([], []);
            $query = FormCarrer::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })
                ->addColumn('token', function ($row) {
                    return csrf_token();
                })->addColumn('file', function ($row) use ($request) {

                    $route[] =  $request->getSchemeAndHttpHost().$row['file'];

                    return $route;
                })->addColumn('seen', function ($row) {
                    $temp = config('global.status_seen');
                    return isset($temp[$row->seen]) ? $temp[$row->seen] : '--';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.form-career.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';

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

        $formCareer = FormCarrer::find($id);

        if (!$formCareer)
            return redirect()->route('admin.contact.index')
                ->with('error', 'Contact không tồn tại');

        if ($formCareer->seen === EnumCommon::STATUS_NOT_SEEN) {
            $formCareer->seen = EnumCommon::STATUS_SEEN;
            $formCareer->save();
        }

        return view('backend.partials.page.show', compact('formCareer'));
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
            $value = trim(addslashes($value));
            $this->_filterColumn('job', $value, $query);
            $this->_filterColumn('phone', $value, $query);
            $this->_filterColumn('email', $value, $query);
            $this->_filterColumn('name', $value, $query);
            $this->_filterColumn('id', $value, $query);
        }
    }


    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'email') {
            $query->orWhereRaw("`email` like '%" . $keyword . "%'");
        }

        if ($column == 'job') {
            $query->orWhereRaw("`job` like '%" . $keyword . "%'");
        }

        if ($column == 'full_name') {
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

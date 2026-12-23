<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Hash;
use Illuminate\Support\Arr;
use DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Admin\InformationDisclosure\InformationDisclosureRequest;
use Illuminate\Support\Facades\View;
use Validator;
use App\Repository\InformationDisclosureRepositoryInterface;
use Illuminate\Support\Facades\App;
use App\Models\InformationDisclosure;
use App\Models\Language;


class InformationDisclosureController extends Controller
{

    private $informationDisclosureRepository;
    private $langIdDefault;
    private $lang;

    public $roles = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(InformationDisclosureRepositoryInterface $informationDisclosureRepository)
    {

        $this->middleware('permission:information-disclosure-list|information-disclosure-create|information-disclosure-edit|information-disclosure-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:information-disclosure-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:information-disclosure-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:information-disclosure-publisher', ['only' => ['destroy']]);
        $this->informationDisclosureRepository = $informationDisclosureRepository;
        $years = [];
        for ($year = 2014; $year <= 2031; $year++) {
            $years[$year] = $year;
        }
        $this->yearsId = $years;
        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'information-disclosure');
        View::share('titlePrefix', 'Công bố thông tin');
        View::share('descriptionPage', 'Công bố thông tin');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $lang = 'vi';
        // $title = "Quản lý";
        // $informationDisclosures =  $this->informationDisclosureRepository->getListinformationDisclosure($lang, 20);
        // return view('backend.pages.information-disclosure.index', compact('title', 'informationDisclosures', 'lang'));

        $user = Auth::user();

        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data"  => "id",
                    "name"  => "id",
                ],
                [
                    "label" => "Information Disclosure",
                    "data"  => "name",
                    "name"  => "name",
                ],
                [
                    "label" => "Fund Category",
                    "data" => "category_infomation_disclo",
                    "name" => "category_infomation_disclo",
                    "width" => "130px",
                    "filter" => [
                        'label' => "Fund Category",
                        "type" => "select",
                        'data' => config('global.list_information_disclosure_fund_category')
                    ],
                ],
                [
                    "label" => "Document Type",
                    "data" => "disclosure_categor_value",
                    "name" => "disclosure_categor_value",
                    "width" => "130px",
                    "filter" => [
                        'label' => "Document Type",
                        "type" => "select",
                        'data' => config('global.list_information_disclosure_category')
                    ],
                ],
                [
                    "label" => "Year",
                    "data" => "disclosure_year",
                    "name" => "disclosure_year",
                    "width" => "50px",
                    "filter" => [
                        'label' => "Year",
                        "type" => "select",
                        'data' => $this->yearsId
                    ],
                ],
                [
                    "label" => "Created date",
                    "data"  => "document_date",
                    "name"  => "document_date",
                    "width" => "180px",
                ],
                [
                    "label" => "Language",
                    "data" => "lang",
                    "name" => "lang",
                    "width" => "50px",
                ],
                [
                    "label"      => "Published",
                    "data"       => "status",
                    "name"       => "status",
                    "width"      => "80px",
                    "renderHtml" => $user->can('information-disclosure-publisher') ?  'switch' : 'badge',
                ],
                [
                    "label"      => "Action",
                    "data"       => "action",
                    "name"       => "action",
                    "width"      => "180px",
                    "orderable"  => false,
                    "searchable" => false,
                ],
            ],
            'autoWidth' => false,
            'order' => [0, 'desc'],
            'url' => route('admin.information-disclosure.show', ['index']),
        ];
        $title = "Quản lý";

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
        // $title = "Thêm mới";
        // return view('backend.pages.information-disclosure.create', compact('title'));


        $action = 'store';
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $title = "Thêm mới";
        $cate = [];
        $listFormLiterature = InformationDisclosure::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->with('detail', function ($query) {
                $query->where('language_id', $this->langIdDefault);
            })->get();

        if (!$listFormLiterature->isEmpty()) {
            foreach ($listFormLiterature as $c) {
                $cate[$c->id] = $c->detail()->first()->name;
            }
        }

        return view('backend.partials.page.create_edit', compact('title', 'action', 'cate', 'language'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(InformationDisclosureRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->all();

            $user = Auth::user();
            if (!$user->can('information-disclosure-publisher'))
                $data['status'] = 0;

            foreach ($data as $key => $value) {
                if (strpos($key, "name_lang_") !== false || strpos($key, "body_info_disclosure_value_lang_") !== false) {
                    $data[$key] = $data[$key] ?? " ";
                } elseif (strpos($key, "document_uri_lang_") !== false) {
                    if ($value == null) {
                        $data[$key] = " ";
                    } else {
                        $data[$key] = json_encode($data[$key]);
                    }
                }
            }

            $informationDisclosure = $this->informationDisclosureRepository->create($data);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $informationDisclosure->detail()->create($detail);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.information-disclosure.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.information-disclosure.index')
            ->with('success', 'Information disclosure created successfully');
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
            $data = $this->informationDisclosureRepository->paginate($start, $pageSize);

            $count_total = $this->informationDisclosureRepository->count([], []);
            $query = InformationDisclosure::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })->addColumn('token', function ($row) {
                    return csrf_token();
                })->addColumn('status', function ($row) {

                    $user = Auth::user();
                    if (!$user->can('information-disclosure-publisher')) {
                        if ($row->status == 0) {
                            $temps[] = [
                                'data' => 'Off',
                                'class' =>  'bg-secondary',
                            ];
                        } else {
                            $temps[] = [
                                'data' => 'On',
                                'class' =>  'bg-success',
                            ];
                        }

                        return $temps;
                    }
                    return $row->status;
                })->addColumn('name', function ($row) {
                    $temps = $row->detail()->where('name', '<>', "")->orderby('language_id')->first();
                    return $temps ? $temps->name : '';
                })
                ->addColumn('category_infomation_disclo', function ($row) {

                    $temp = config('global.list_information_disclosure_fund_category');

                    return isset($temp[$row->category_infomation_disclo]) ? $temp[$row->category_infomation_disclo] : '--';
                })
                ->addColumn('disclosure_categor_value', function ($row) {

                    $temp = config('global.list_information_disclosure_category');

                    return isset($temp[$row->disclosure_categor_value]) ? $temp[$row->disclosure_categor_value] : '--';
                })
                ->addColumn('lang', function ($row) {
                    $temps = "";

                    $listLang = $row->detail()->where('name', '<>', "")->orderby('language_id')->get();
                    if ($listLang) {
                        foreach ($listLang as $key => $v) {
                            switch ($v->language_id) {
                                case "1":
                                    $temps = $temps . EnumCommon::LANG_VI . ", ";
                                    break;
                                case "2":
                                    $temps = $temps . EnumCommon::LANG_EN . ", ";
                                    break;
                            }
                        }
                        $temps = rtrim($temps, ', ');
                    }

                    return $temps;
                })
                /*
                ->addColumn('document_date', function ($row) {
                    return date('d/m/Y', strtotime($row->document_date));
                })
                */
                ->addColumn('action', function ($row) {
                    $btn  = '<a href="' . route('admin.information-disclosure.show', $row->id)
                        . '" class="btn btn-primary btn-sm">View</a> ';
                    $btn  .= '<a href="' . route('admin.information-disclosure.history', $row->id) . '" class="btn btn-light-danger btn-sm">History</a> ';
                    $user = Auth::user();
                    if ($user->can('information-disclosure-create')) {
                        $btn .= '<a href="' . route('admin.information-disclosure.edit', $row->id)
                            . '" class="btn btn-info btn-sm">Edit</a>';
                    }

                    return $btn;
                })->with([
                    "recordsTotal"    => $count_total,
                    "recordsFiltered" => $countFilter,
                ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.information-disclosure.index')->with('error', 'Công bố thông tin không tồn tại');
        }

        $informationDisclosure = $this->informationDisclosureRepository->findById($id);
        $informationDisclosure->detail->toArray();

        if (!$informationDisclosure) {
            return redirect()->route('admin.information-disclosure.index')->with('error', 'Biểu mẫu không tồn tại');
        }

        return view('backend.partials.page.show', compact('informationDisclosure'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Page $pages
     *
     * @return \Illuminate\Http\Response
     */
    public function history(int $id)
    {
        $pages = $this->informationDisclosureRepository->findById($id);
        if (empty($pages->logs))
            $history = [];
        else
            $history = json_decode($pages->logs, true);
        return view('backend.partials.page.history', compact('pages', 'history'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InformationDisclosure  $informationDisclosure
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $action = 'update';
        $title = "Cập nhật";
        $language = DB::table('language')->get(['code', 'name'])->toArray();

        $informationDisclosure = $this->informationDisclosureRepository->findById($id);

        if (!$informationDisclosure) {
            return redirect()->route('admin.information-disclosure.index')->with('error', 'information disclosure không tồn tại');
        }

        $item = $informationDisclosure;
        $itemDetail = [];

        foreach ($informationDisclosure->detail->toArray() as $detail) {
            if (!empty($detail['document_uri'])) {
                $detail['document_uri'] = json_decode($detail['document_uri'], true);
            }
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        $cate = [];
        $listFormLiterature = InformationDisclosure::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('id', '<>', $informationDisclosure->id)
            ->with('detail', function ($query) {
                $query->where('language_id', $this->langIdDefault);
            })->get();

        if (!$listFormLiterature->isEmpty()) {
            foreach ($listFormLiterature as $c) {
                $cate[$c->id] = $c->detail()->first()->name;
            }
        }

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'itemDetail', 'cate', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\User $user
     * @return \Illuminate\Http\Response
     */
    public function update(InformationDisclosureRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $informationDisclosure = $this->informationDisclosureRepository->findById($id);

            if (!$informationDisclosure) {
                return redirect()->route('admin.information-disclosure.index')->with('error', 'information disclosure không tồn tại');
            }

            $data = $request->all();
            $user = Auth::user();
            if (!$user->can('information-disclosure-publisher'))
                $data['status'] = 0;

            foreach ($data as $key => $value) {
                if (strpos($key, "name_lang_") !== false || strpos($key, "body_info_disclosure_value_lang_") !== false) {
                    $data[$key] = $data[$key] ?? " ";
                } elseif (strpos($key, "document_uri_lang_") !== false) {
                    if ($value == null) {
                        $data[$key] = " ";
                    } else {
                        $data[$key] = json_encode($data[$key], JSON_UNESCAPED_UNICODE);
                    }
                }
            }
            $this->informationDisclosureRepository->update($informationDisclosure->id, $data);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $informationDisclosure->detail()->where('language_id', '=', $language->id)->update($detail);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.information-disclosure.create')
                ->with('error', $messaggio)->withInput();
        }
        return redirect()->route('admin.information-disclosure.index')->with('success', 'Infomation Disclosure updated successfully!');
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

        $cate = $this->informationDisclosureRepository->findById($input['id']);
        if ($cate) {
            if ($cate->{$input['name']} == StatusEnum::ACTIVATED()->value || $cate->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $cate->{$input['name']};
            $cate->update($input);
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

                if (key($val) == 'category_infomation_disclo') {
                    $query->where('category_infomation_disclo', $val['category_infomation_disclo']);
                }

                if (key($val) == 'disclosure_categor_value') {
                    $query->where('disclosure_categor_value', $val['disclosure_categor_value']);
                }

                if (key($val) == 'disclosure_year') {
                    $query->where('disclosure_year', $val['disclosure_year']);
                }
            }
        }
        if (!empty($value)) {
            if (is_numeric($value)) {
                $this->_filterColumn('id', $value, $query);
            } else {
                $this->_filterColumn('name', $value, $query);
            }
        }
    }

    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->whereIn('id', function ($query) use ($keyword) {
                $query->select(DB::raw('infomation_disclosure_id'))
                    ->from('dfvn_infomation_disclosure_detail')
                    ->whereRaw("`language_id` = " . getCurrentLangId())
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }
        if ($column == 'id') {
            $query->where('id', $keyword);
        }
    }
}

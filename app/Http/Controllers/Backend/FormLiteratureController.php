<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\FormLiterature;
use App\Models\Language;
use Illuminate\Http\Request;
//use Yajra\DataTables\Facades\DataTables;
use DataTables;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Repository\FormLiteratureRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use App\Http\Requests\Admin\FormLiterature\FormLiteratureRequest;

class FormLiteratureController extends Controller
{

    private $formLiteratureRepository;
    private $langIdDefault;
    private $lang;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(FormLiteratureRepositoryInterface $formLiteratureRepository)
    {
        $this->middleware('permission:form-literature-list|form-literature-create|form-literature-edit|form-literature-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:form-literature-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:form-literature-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:form-literature-publisher', ['only' => ['destroy']]);
        $this->formLiteratureRepository = $formLiteratureRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'form-literature');
        View::share('titlePrefix', 'Biểu mẫu');
        View::share('descriptionPage', 'Biểu mẫu');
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
                    "label" => "Forms & Literature",
                    "data"  => "name",
                    "name"  => "name",
                ],
                [
                    "label" => "Category",
                    "data" => "category",
                    "name" => "category",
                    "width" => "150px",
                    "filter" => [
                        'label' => "Category",
                        "type" => "select",
                        'data' => config('global.list_category_form_literature')
                    ],
                ],
                [
                    "label" => "Sub Category",
                    "data" => "sub_category",
                    "name" => "sub_category",
                    "width" => "120px",
                    "filter" => [
                        'label' => "Sub Category",
                        "type" => "select",
                        'data' => config('global.list_sub_category_form_literature')
                    ],
                ],
                [
                    "label" => "Doc Date",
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
                    "renderHtml" => $user->can('form-literature-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.form-literature.show', ['index']),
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
        $action = 'store';
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $title = "Thêm mới";
        $cate = [];
        $listFormLiterature = FormLiterature::where(['status' => EnumCommon::STATUS_ACTIVE])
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FormLiteratureRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->all();

            $user = Auth::user();
            if (!$user->can('form-literature-publisher'))
                $data['status'] = 0;

            foreach ($data as $key => $value) {
                if (strpos($key, "name_lang_") !== false || strpos($key, "document_uri_lang_") !== false) {
                    $data[$key] = $data[$key] ?? " ";
                }
            }

            $formLiterature = $this->formLiteratureRepository->create($data);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $detail['document_uri'] = json_encode([$detail['document_uri']]);

                    $formLiterature->detail()->create($detail);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.form-literature.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.form-literature.index')
            ->with('success', 'Tạo mới biểu mẫu thành công!');
    }

    /**
     * Display the specified resource.
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if ($request->ajax()) {

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->formLiteratureRepository->paginate($start, $pageSize);
            $count_total = $this->formLiteratureRepository->count([], []);
            $query = FormLiterature::query();
            $this->_filter($request['searchBy'], $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })->addColumn('token', function ($row) {
                    return csrf_token();
                })->addColumn('status', function ($row) {

                    $user = Auth::user();
                    if (!$user->can('form-literature-publisher')) {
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
                    $btn  = '<a href="' . route('admin.form-literature.show', $row->id)
                        . '" class="btn btn-primary btn-sm">View</a> ';
                    $btn  .= '<a href="' . route('admin.form-literature.history', $row->id) . '" class="btn btn-light-danger btn-sm">History</a> ';
                    $user = Auth::user();
                    if ($user->can('form-literature-create')) {
                        $btn .= '<a href="' . route('admin.form-literature.edit', $row->id)
                            . '" class="btn btn-info btn-sm">Edit</a>';
                    }

                    return $btn;
                })->with([
                    "recordsTotal"    => $count_total,
                    "recordsFiltered" => $countFilter,
                ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.form-literature.index')->with('error', 'Biểu mẫu không tồn tại');
        }

        $formLiterature = $this->formLiteratureRepository->findById($id);
        $formLiterature->detail->toArray();

        if (!$formLiterature) {
            return redirect()->route('admin.form-literature.index')->with('error', 'Biểu mẫu không tồn tại');
        }

        return view('backend.partials.page.show', compact('formLiterature'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\FormLiterature  $formLiterature
     * @return \Illuminate\Http\Response
     */
    public function edit(FormLiterature $formLiterature)
    {
        $action = 'update';
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $title = "Cập nhật";

        $item = $formLiterature;
        $itemDetail = [];
        foreach ($formLiterature->detail->toArray() as $detail) {
            if (!empty($detail['document_uri'])) {
                $detail['document_uri'] = json_decode($detail['document_uri'], true)[0];
            }
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        $cate = [];
        $listFormLiterature = FormLiterature::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('id', '<>', $formLiterature->id)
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
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\FormLiterature  $formLiterature
     * @return \Illuminate\Http\Response
     */
    public function update(FormLiteratureRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $formLiterature = $this->formLiteratureRepository->findById($id);

            if (!$formLiterature) {
                return redirect()->route('admin.form-literature.index')->with('error', 'Biểu mẫu không tồn tại');
            }

            $data = $request->all();

            $user = Auth::user();
            if (!$user->can('form-literature-publisher'))
                $data['status'] = 0;

            foreach ($data as $key => $value) {
                if (strpos($key, "name_lang_") !== false || strpos($key, "document_uri_lang_") !== false) {
                    $data[$key] = $data[$key] ?? " ";
                }
            }

            $this->formLiteratureRepository->update($formLiterature->id, $data);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $detail['document_uri'] = json_encode([$detail['document_uri']]);
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $formLiterature->detail()->where('language_id', '=', $language->id)->update($detail);
                }
            }
            DB::commit();
        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.form-literature.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.form-literature.index')
            ->with('success', 'Cập nhật Biểu mẫu thành công!');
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

        $cate = $this->formLiteratureRepository->findById($input['id']);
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

                if (key($val) == 'sub_category') {
                    $query->where('sub_category', $val['sub_category']);
                }
                if (key($val) == 'category') {
                    $query->where('category', $val['category']);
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
                $query->select(DB::raw('formsliterature_id'))
                    ->from('dfvn_formsliterature_detail')
                    ->whereRaw("`language_id` = " . getCurrentLangId())
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }
        if ($column == 'id') {
            $query->where('id', $keyword);
        }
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
        $pages = $this->formLiteratureRepository->findById($id);
        if (empty($pages->logs))
            $history = [];
        else
            $history = json_decode($pages->logs, true);
        return view('backend.partials.page.history', compact('pages', 'history'));
    }
}

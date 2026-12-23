<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\FundDocument;
use App\Models\Language;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Repository\FundDocumentRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use App\Http\Requests\Admin\FundDocument\FundDocumentRequest;
use App\Models\Category;

class FundDocumentController extends Controller
{

    private $fundDocumentRepository;
    private $langIdDefault;
    private $lang;

    public $category = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(FundDocumentRepositoryInterface $fundDocumentRepository)
    {
        $this->middleware('permission:fund-document-list|fund-document-create|fund-document-edit|fund-document-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:fund-document-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:fund-document-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:fund-document-publisher', ['only' => ['destroy']]);
        $this->fundDocumentRepository = $fundDocumentRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $this->category = Category::where('categories.status', EnumCommon::STATUS_ACTIVE)
            ->where('categories.type', EnumCommon::TYPE_CATEGORY_FUND_DOCUMENT)
            ->join('categories_detail', 'categories_detail.category_id', '=', 'categories.id')
            ->where('categories_detail.language_id', $this->langIdDefault)
            ->pluck('categories_detail.name', 'categories.id')
            ->toArray();

        $years = [];
        for ($year = 2014; $year <= 2031; $year++) {
            $years[$year] = $year;
        }
        $this->yearsId = $years;

        View::share('routePage', 'fund-document');
        View::share('titlePrefix', 'Tài liệu quỹ');
        View::share('descriptionPage', 'Tài liệu quỹ');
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
                    "label" => "Fund Document",
                    "data"  => "name",
                    "name"  => "name",
                ],
                [
                    "label" => "Category",
                    "data" => "category",
                    "name" => "category",
                    "renderHtml" => 'badge',
                    "filter" => [
                        'label' => "Category",
                        "type" => "select",
                        'data' => $this->category,
                        'value' => isset($data["category"]) ? $data["category"] : 0
                    ],
                ],
                [
                    "label" => "Document Year",
                    "data"  => "document_year",
                    "name"  => "document_year",
                    "width" => "150px",
                    "filter" => [
                        'label' => "Document Year",
                        "type" => "select",
                        'data' => $this->yearsId
                    ],
                ],
                [
                    "label" => "Document Date",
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
                    "label"      => "Status",
                    "data"       => "status",
                    "name"       => "status",
                    "width"      => "80px",
                    "renderHtml" => $user->can('fund-document-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.fund-document.show', ['index']),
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
        $category = $this->category;
        $listFundDocument = FundDocument::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->with('detail', function ($query) {
                $query->where('language_id', $this->langIdDefault);
            })->get();

        if (!$listFundDocument->isEmpty()) {
            foreach ($listFundDocument as $c) {
                $cate[$c->id] = $c->detail()->first()->name;
            }
        }

        return view('backend.partials.page.create_edit', compact('title', 'action', 'cate', 'category', 'language'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FundDocumentRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->all();

            $user = Auth::user();
            if (!$user->can('fund-document-publisher'))
                $data['status'] = 0;

            foreach ($data as $key => $value) {
                if (strpos($key, "name_lang_") !== false || strpos($key, "document_uri_lang_") !== false) {
                    $data[$key] = $data[$key] ?? " ";
                }
            }

            $fundDocument = $this->fundDocumentRepository->create($data);

            if (isset($data['category']) && !empty($data['category']))
                $fundDocument->category()->sync($data['category']);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $detail['document_uri'] = json_encode([$detail['document_uri']]);
                    $fundDocument->detail()->create($detail);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.fund-document.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.fund-document.index')
            ->with('success', 'Tạo mới tài liệu quỹ thành công!');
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
            $data = $this->fundDocumentRepository->paginate($start, $pageSize, [['category', 'HAS', function ($query) {
                $query->where('type', EnumCommon::TYPE_CATEGORY_FUND_DOCUMENT);
            }]]);
            $count_total = $this->fundDocumentRepository->count([], []);

            $query = FundDocument::query();
            $query->whereHas('category', function ($query) {
                $query->where('type', EnumCommon::TYPE_CATEGORY_FUND_DOCUMENT);
            });
            $this->_filter($request['searchBy'], $request['search']['value'], $query);

            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->filter(function ($query) use ($request) {

                $this->_filter($request['searchBy'], $request['search']['value'], $query);
            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if (!$user->can('fund-document-publisher')) {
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
                ->addColumn('category', function ($row) {
                    $temps = [];

                    $listCate = $row->category()->with('detail', function ($query) {
                        $query->where('language_id', $this->langIdDefault);
                    })->get();

                    if ($listCate) {
                        foreach ($listCate as $key => $v) {
                            $temps[] = [
                                'data' => $v->detail->first()->name,
                                'class' => $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                            ];
                        }
                    }

                    return $temps;
                })->addColumn('action', function ($row) {
                    $btn  = '<a href="' . route('admin.fund-document.show', $row->id)
                        . '" class="btn btn-primary btn-sm">View</a> ';
                    $btn  .= '<a href="' . route('admin.fund-document.history', $row->id)
                        . '" class="btn btn-light-danger btn-sm">History</a> ';
                    $user = Auth::user();
                    if ($user->can('fund-document-create')) {
                        $btn .= '<a href="' . route('admin.fund-document.edit', $row->id)
                            . '" class="btn btn-info btn-sm">Edit</a>';
                    }

                    return $btn;
                })->with([
                    "recordsTotal" => $count_total,
                    "recordsFiltered" => $countFilter,
                ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.fund-document.index')->with('error', 'pages không tồn tại');
        }

        $fundDocument = $this->fundDocumentRepository->findById($id);
        $fundDocument->detail->toArray();

        if (!$fundDocument) {
            return redirect()->route('admin.fund-document.index')->with('error', 'pages không tồn tại');
        }

        return view('backend.partials.page.show', compact('fundDocument'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\FundDocument  $fundDocument
     * @return \Illuminate\Http\Response
     */
    public function edit(FundDocument $fundDocument)
    {
        $action = 'update';
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $title = "Cập nhật";

        $item = $fundDocument;
        $itemDetail = [];
        foreach ($fundDocument->detail->toArray() as $detail) {
            if (!empty($detail['document_uri'])) {
                $detail['document_uri'] = json_decode($detail['document_uri'], true)[0];
            }
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        $item['category'] = $fundDocument->category->first()->id;

        $category = $this->category;

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'itemDetail', 'category', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\FundDocument  $fundDocument
     * @return \Illuminate\Http\Response
     */
    public function update(FundDocumentRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $fundDocument = $this->fundDocumentRepository->findById($id);

            if (!$fundDocument) {
                return redirect()->route('admin.fund-document.index')->with('error', 'Tài liệu quỹ không tồn tại');
            }

            $data = $request->all();

            $user = Auth::user();
            if (!$user->can('fund-document-publisher'))
                $data['status'] = 0;

            foreach ($data as $key => $value) {
                if (strpos($key, "name_lang_") !== false || strpos($key, "document_uri_lang_") !== false) {
                    $data[$key] = $data[$key] ?? " ";
                }
            }

            $this->fundDocumentRepository->update($fundDocument->id, $data);

            if (isset($data['category']) && !empty($data['category']))
                $fundDocument->category()->sync($data['category']);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['document_uri'] = json_encode([$detail['document_uri']]);
                    $fundDocument->detail()->where('language_id', '=', $language->id)->update($detail);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.fund-document.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.fund-document.index')
            ->with('success', 'Cập nhật Tài liệu quỹ thành công!');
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

        $cate = $this->fundDocumentRepository->findById($input['id']);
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

                if (key($val) == 'category')
                    $query->whereHas('category', function ($query) use ($val) {
                        $query->where('category_id', $val);
                    });

                if (key($val) == 'document_year') {
                    $query->where('document_year', $val['document_year']);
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
                $query->select(DB::raw('fund_document_id'))
                    ->from('dfvn_fund_document_detail')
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
     * @param \App\Page $fundDocuments
     *
     * @return \Illuminate\Http\Response
     */
    public function history(int $id)
    {
        $fundDocument = $this->fundDocumentRepository->findById($id);
        if (empty($fundDocument->logs))
            $history = [];
        else
            $history = json_decode($fundDocument->logs, true);
        return view('backend.partials.page.history', compact('fundDocument', 'history'));
    }
}

<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\InvestorRelationsNews;
use App\Models\Language;
use App\Http\Requests\Admin\InvestorRelationsNews\InvestorRelationsNewsRequest;
use App\Repository\InvestorRelationsNewsRepositoryInterface;
use DataTables;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class InvestorRelationsNewsController extends Controller
{

    private $repository;
    private $langIdDefault;
    private $lang;
    private $routeName;
    private $pageName;
    private $tableName;
    public $category = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(InvestorRelationsNewsRepositoryInterface $newsRepository)
    {
        $this->routeName = "dfvn-news";
        $this->pageName = "Tin Tức";
        $this->tableName = "dfvn_news";
        $this->middleware('permission:' . $this->routeName . '-list|' . $this->routeName . '-create|' . $this->routeName . '-edit|' . $this->routeName . '-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:' . $this->routeName . '-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:' . $this->routeName . '-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . $this->routeName . '-publisher', ['only' => ['destroy']]);
        $this->repository = $newsRepository;
        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        $this->category = getCate(EnumCommon::TYPE_CATEGORY_NEWS);

        View::share('routePage', $this->routeName);
        View::share('titlePrefix', $this->pageName);
        View::share('descriptionPage', $this->pageName);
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
                    "label" => "Name",
                    "data" => "name",
                    "name" => "name",
                ],
                [
                    "label"      => "Category",
                    "data"       => "category",
                    "name"       => "category",
                    "renderHtml" => 'badge',
                    "filter" => [
                        'label' => "Category",
                        "type" => "select",
                        //"class" => "multiple-remove",
                        //"multiple" => "multiple="multiple",
                        'data' => $this->category,
                        'value' => isset($data["category"]) ? $data["category"] : 0
                    ],
                ],
                [
                    "label" => "Post Date",
                    "data" => "published_at",
                    "name" => "published_at",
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
                    "renderHtml" => $user->can($this->routeName . '-publisher') ?  'switch' : 'badge',
                ],
                [
                    "label" => "Action",
                    "data" => "action",
                    "name" => "action",
                    "width" => "180px",
                    "orderable" => false,
                    "searchable" => false,
                ],
            ],
            'autoWidth' => false,
            'order' => [0, 'desc'],
            'url' => route('admin.' . $this->routeName . '.show', ['index'])
        ];

        $configJson = json_encode($config, true);
        return view('backend.partials.page.index', compact('title', 'configJson', 'config'));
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
        //Show List
        if ($request->ajax()) {

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->repository->paginate($start, $pageSize, [['category', 'HAS', function ($query) {
                $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
            }]]);
            $count_total = $this->repository->count([], []);

            $query = InvestorRelationsNews::query();
            $query->whereHas('category', function ($query) {
                $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
            });
            $this->_filter($request['searchBy'], $request['search']['value'], $query);

            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()
                ->addColumn('token', function ($row) {
                    return csrf_token();
                })
                ->filter(function ($query) use ($request) {

                    $this->_filter($request['searchBy'], $request['search']['value'], $query);
                })
                ->addColumn('status', function ($row) {

                    $user = Auth::user();
                    if (!$user->can('pages-publisher')) {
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
                })
                ->addColumn('name', function ($row) {

                    $temps = $row->detail()->where('name', '<>', "")->orderby('language_id')->first();

                    return $temps ? $temps->name : '';
                })
                ->addColumn('lang', function ($row) {
                    $temps = "";
                    
                    $listLang = $row->detail()->where('name', '<>', "")->orderby('language_id')->get();
                    if ($listLang){
                        foreach ($listLang as $key => $v) {
                            switch ($v->language_id){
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
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.' . $this->routeName . '.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';
                    $btn  .= '<a href="' . route('admin.' . $this->routeName . '.history', $row->id) . '" class="btn btn-light-danger btn-sm">History</a> ';
                    $user = Auth::user();
                    if ($user->can($this->routeName . '-create'))
                        $btn .= '<a href="' . route('admin.' . $this->routeName . '.edit', $row->id) . '" class="btn btn-info btn-sm">Edit</a>';

                    return $btn;
                })
                ->with([
                    "recordsTotal" => $count_total,
                    "recordsFiltered" => $countFilter,
                ])
                ->rawColumns(['action'])->make(true);
        } else {
            //View Detail
            if (!is_numeric($id)) {
                return redirect()->route('admin.' . $this->routeName . '.index')->with('error', $this->pageName . ' không tồn tại');
            }

            $dfvnNews = InvestorRelationsNews::find($id);
            $dfvnNews->detail->toArray();

            if (!$dfvnNews)
                return redirect()->route('admin.' . $this->routeName . '.index')
                    ->with('error', $this->pageName . ' không tồn tại');

            return view('backend.partials.page.show', compact('dfvnNews'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $action = 'store';
        $title = "Thêm mới";
        $category = $this->category;

        $language = DB::table('language')->get(['code', 'name'])->toArray();

        return view('backend.partials.page.create_edit', compact('title', 'action', 'category', 'language'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\InvestorRelationsNewsRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(InvestorRelationsNewsRequest $request)
    {
        DB::beginTransaction();

        try {

            $data = $request->all();

            $user = Auth::user();
            if (!$user->can($this->routeName . '-publisher'))
                $data['status'] = 0;

            $news = $this->repository->create($data);

            if (isset($data['category']) && !empty($data['category']))
                $news->category()->sync($data['category']);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $detail['image'] = json_encode([$detail['image']]);
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;

                    $news->detail()->create($detail);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.' . $this->routeName . '.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.' . $this->routeName . '.index')
            ->with('success', $this->pageName . ' thêm mới thành công.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param int                        $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $action = 'update';
        $title = "Cập nhật";
        $category = $this->category;

        $language = DB::table('language')->get(['code', 'name'])->toArray();

        $news = $this->repository->findById($id);

        if (!$news) {
            return redirect()->route('admin.' . $this->routeName . '.index')->with('error', $this->pageName . ' không tồn tại');
        }

        $item = $news;
        $item['category'] = $news->category->first()->id;

        $itemDetail = [];
        foreach ($news->detail->toArray() as $detail) {
            $detail['image'] = json_decode($detail['image'], true)[0];
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'itemDetail', 'category', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\InvestorRelationsNewsRequest  $request
     * @param int                                                     $id
     * @return \Illuminate\Http\Response
     */
    public function update(InvestorRelationsNewsRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $news = $this->repository->findById($id);

            if (!$news) {
                return redirect()->route('admin.' . $this->routeName . '.index')->with('error', $this->pageName . ' không tồn tại');
            }

            $data = $request->all();

            if (!isset($data['sticky']))
                $data['sticky'] = '0';

            if (!isset($data['highlights']))
                $data['highlights'] = '0';

            $this->repository->update($news->id, $data);

            if (isset($data['category']) && !empty($data['category']))
                $news->category()->sync($data['category']);

            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $detail['image'] = json_encode([$detail['image']]);
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $news->detail()->where('language_id', '=', $language->id)->update($detail);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.' . $this->routeName . '.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.' . $this->routeName . '.index')
            ->with('success', $this->pageName . ' cập nhật thành công.');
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
        $cate = $this->repository->findById($input['id']);
        if ($cate) {
            if ($cate->{$input['name']} == StatusEnum::ACTIVATED()->value || $cate->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $cate->{$input['name']};
            $cate->update($input);
        }

        return true;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int       $id
     * @return \Illuminate\Http\Response
     */
    public function history(int $id)
    {
        $news = $this->repository->findById($id);
        if (empty($news->logs))
            $history = [];
        else
            $history = json_decode($news->logs, true);
        return view('backend.partials.page.history', compact('news', 'history'));
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (isset($searchBy) && !empty($searchBy)) {
            foreach ($searchBy as $val) {

                // need
                $val = formatParrams($val);

                if (key($val) == 'category') {
                    // get all cate
                    $list = [];
                    getParrentCate($list, (int) $val['category']);

                    $query->whereHas('category', function ($query) use ($list) {
                        $query->whereIn('category_id', $list);
                    });
                }

                if (key($val) == 'tag')
                    $query->whereHas('tag', function ($query) use ($val) {
                        $query->where('tag_id', (int) $val['tag']);
                    });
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
                $query->select(DB::raw($this->tableName . '_id'))
                    ->from($this->tableName . '_detail')
                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }
        if ($column == 'id') {

            $query->where('id', $keyword);
        }
    }
}

<?php

namespace App\Http\Controllers\Backend;

use App\Models\Language;
use App\Models\Layout;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use DataTables;
use Auth;
use App\Repository\LayoutRepositoryInterface;

class LayoutController extends Controller
{

    private $layoutRepository;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(LayoutRepositoryInterface $layoutRepository)
    {
        $this->layoutRepository = $layoutRepository;
        $this->middleware('permission:layout-list|layout-create|layout-edit|layout-delete', ['only' => ['index', 'store','get', 'show']]);
        $this->middleware('permission:layout-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:layout-edit', ['only' => ['edit', 'update','destroy']]);
//        $this->middleware('permission:layout-delete', ['only' => ['destroy']]);
        View::share('routePage', 'layout');
        View::share('titlePrefix', 'Bố cục');
        View::share('descriptionPage', 'Bố cục');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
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
                    "label" => "Đường dẫn",
                    "data" => "path",
                    "name" => "path",
                ],
                [
                    "label" => "Loại",
                    "data" => "type",
                    "name" => "type",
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
            'url' => route('admin.layout.show', ['index'])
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
        $title = "Thêm mới";
        $typeLayout = config('global.type_layout');

        return view('backend.partials.page.create_edit', compact('title', 'action', 'typeLayout'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'path' => 'required',
            'type' => 'required',
        ]);

        $data = $request->all();
        $this->layoutRepository->create($data);


        return redirect()->route('admin.layout.index')
            ->with('success', 'Layout created successfully');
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
            $data = Layout::select('id', 'name', 'path', 'type')->get();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('type', function ($row) {

                    $list = config('global.type_layout');

                    return isset($list[$row->type]) ? $list[$row->type] : '';
                })->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.layout.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';
                    $user = Auth::user();
                    if ($user->can('layout-create'))
                        $btn .= '<a href="' . route('admin.layout.edit', $row->id) . '" class="btn btn-info btn-sm">Edit</a>';

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.layout.index')->with('error', 'Role không tồn tại');
        }

        $layout = Layout::find($id);

        if (!$layout)
            return redirect()->route('admin.layout.index')
                ->with('error', 'Layout không tồn tại');

        return view('backend.partials.page.show', compact('layout'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Layout $layout
     * @return \Illuminate\Http\Response
     */
    public function edit(Layout $layout)
    {
        $item = $layout;
        $action = 'update';
        $title = "Cập nhật";
        $typeLayout = config('global.type_layout');

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'typeLayout'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Layout $layout
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Layout $layout)
    {
        $this->validate($request, [
            'name' => 'required',
            'path' => 'required',
            'type' => 'required',
        ]);

        $data = $request->all();
        $this->layoutRepository->update($layout->id, $data);

        return redirect()->route('admin.layout.index')
            ->with('success', 'Role updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("layout")->where('id', $id)->delete();
        return redirect()->route('admin.layout.index')
            ->with('success', 'Role deleted successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function getAction(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $layout = DB::table("layout")->where('id', $data['id']);

            if($data['routePage'] == 'category'){
                $category = \Illuminate\Support\Facades\DB::table('categories_detail')->where('category_id', '=', $data['idRoute'])->get();
                foreach ($category->toArray() as $detail) {
                    $dataLayout[$detail->language_id] = json_decode($detail->data_layout, true);
                    $dataLayout[$detail->language_id]['lang'] = Language::where('id', $detail->language_id)->first()->code;
                }
            }

            if(in_array($data['routePage'] , ['pages', 'news', 'products'])){
                $page= \Illuminate\Support\Facades\DB::table('pages_detail')->where('page_id', '=', $data['idRoute'])->get();
                foreach ($page->toArray() as $detail) {
                    $dataLayout[$detail->language_id] = json_decode($detail->data_layout, true);
                    $dataLayout[$detail->language_id]['lang'] = Language::where('id', $detail->language_id)->first()->code;
                }
            }

            $data = [
                'vi' => view("backend.partials.form.layout.".$layout->first()->path, $dataLayout[1] ?? ['lang' => 'vi'])->toHtml(),
                'en' => view("backend.partials.form.layout.".$layout->first()->path, $dataLayout[2] ?? ['lang'=>'en'])->toHtml(),
            ];
            return response()->json($data);
        }

        return false;
    }
}

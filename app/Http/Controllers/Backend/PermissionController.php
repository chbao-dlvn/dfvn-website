<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use DB;
use DataTables;
use Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\View;


class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:permission-list|permission-create|permission-edit|permission-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:permission-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:permission-edit', ['only' => ['edit', 'update', 'show', 'destroy']]);
//        $this->middleware('permission:permission-delete', ['only' => ['destroy']]);

        View::share('routePage', 'permissions');
        View::share('titlePrefix', 'Quyền');
        View::share('descriptionPage', 'Quyền');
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
                    "label" => "Đối tượng",
                    "data" => "guard_name",
                    "name" => "guard_name",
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
            'url' => route('admin.permissions.show', ['index'])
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
        return view('backend.partials.page.create_edit', compact('title', 'action'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            request()->validate([
                'name' => 'required',
//                'guard_name' => 'required',
            ]);
            $request['guard_name'] = 'web';
            Permission::create($request->all());

            // set all to admin
            $permission = Permission::pluck('id')->all();
            $role = Role::find(1);
            $role->syncPermissions($permission);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Có lỗi: '. $e->getMessage());

        }

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission created successfully');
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


            if (empty($request->search['value']))
                $data = Permission::select('id', 'name', 'guard_name')->get();
            else {
                $data = Permission::select('id', 'name', 'guard_name')
                    ->orWhere('name', 'like', '%' . $request->search['value'] . '%')
                    ->orWhere('guard_name', 'like', '%' . $request->search['value'] . '%')
                    ->orWhere(
                        ['id' => (int)$request->search['value']]
                    );
            }


            return Datatables::of($data)->addIndexColumn()
                ->addColumn('token', function ($row) {
                    return csrf_token();
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.permissions.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';
//                                 $user = Auth::user();
//                                 if($user->can('permission-create'))
//                                    $btn .= '<a href="'.route('admin.permissions.edit',$row->id).'" class="btn btn-info btn-sm">Edit</a>';

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.permissions.index')->with('error', 'Permission không tồn tại');
        }

        $permissions = Permission::find($id);

        if (!$permissions)
            return redirect()->route('admin.permissions.index')
                ->with('error', 'Permission không tồn tại');

        return view('backend.partials.page.show', compact('permissions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $action = 'update';
        $title = "Cập nhật";
        if (!is_numeric($id)) {
            return redirect()->route('admin.permissions.index')->with('error', 'Permission không tồn tại');
        }

        $permission = Permission::find($id);
        $item = $permission;

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        DB::beginTransaction();

        try {

            $this->validate($request, [
                'name' => 'required',
//                'guard_name' => 'required',
            ]);


            $permission = Permission::find($id);
            $permission->name = $request->input('name');
            $permission->guard_name = 'web';
            $permission->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Có lỗi: '. $e->getMessage());

        }



        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("permissions")->where('id', $id)->delete();
        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission deleted successfully');
    }
}

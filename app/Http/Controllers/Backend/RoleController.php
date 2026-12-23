<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use DataTables;
use Auth;

class RoleController extends Controller
{

    public $permissions = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:role-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:role-edit', ['only' => ['edit', 'update', 'show']]);
        $this->middleware('permission:role-delete', ['only' => ['destroy']]);

        $permission = Permission::all();
        if (!$permission->isEmpty()) {
            foreach ($permission as $c) {
                if ($c->name == 'contact-list') {
                    $this->permissions[$c->name][$c->id] = $c->name;
                    continue;
                }
                if ($c->name == 'contact-potential') {
                    $this->permissions[$c->name][$c->id] = $c->name;
                    continue;
                }

                $tmp = explode('-', $c->name);
                unset($tmp[count($tmp) - 1]);
                $this->permissions[implode('', $tmp)][$c->id] = $c->name;
            }
        }
        //        dd($this->permissions);

        $tmp = config('role.role_menu');
        foreach ($tmp as $key => $val) {
            foreach ($this->permissions as $k => $c) {
                if ($key == $k) {
                    if ($key == 'permission') {
                        unset($c[10]);
                        unset($c[11]);
                    }
                    if ($key == 'leadcalculate') {
                        unset($c[109]);
                        unset($c[110]);
                        unset($c[111]);
                    }
                    $tmp[$key]['list']  = $c;
                }
            }
        }
        //        dd($tmp);
        $this->permissions = $tmp;

        View::share('routePage', 'roles');
        View::share('titlePrefix', 'Vai trò');
        View::share('descriptionPage', 'Vai trò');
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
                    "label" => "Quyền",
                    "name" => "permissions",
                    "orderable" => false,
                    "more" => [
                        "data" => null,
                        "defaultContent" => '',
                        "className" => 'dt-control',
                    ]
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
            'url' => route('admin.roles.show', ['index'])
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
        $permissions = $this->permissions;
        $title = "Thêm mới";

        return view('backend.partials.page.create_edit', compact('title', 'action', 'permissions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|unique:roles,name',
            '*' => new \App\Rules\ValidationRequest,
        ]);

        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($request->input('permissions'));

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role created successfully');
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

            if (empty($request->search['value']))
                $data = Role::select('id', 'name')->get();
            else {
                $data = Role::select('id', 'name')
                    ->where('name', 'like', '%' . $request->search['value'] . '%')
                    ->orWhere(
                        ['id' => (int) $request->search['value']]
                    );
            }


            return Datatables::of($data)->addIndexColumn()
                ->addColumn('token', function () {
                    return csrf_token();
                })
                ->addColumn('permissions', function ($row) {
                    $temps = [];
                    foreach ($row->getPermissionNames() as $key =>  $v) {
                        $temps[] = [
                            'data' => $v,
                            'class' => $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                        ];
                    }
                    return $temps;
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.roles.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';
                    $user = Auth::user();
                    if ($user->can('role-create'))
                        $btn .= '<a href="' . route('admin.roles.edit', $row->id) . '" class="btn btn-info btn-sm">Edit</a>';
                    if ($user->can('role-delete'))
                        $btn .= ' <a href="javascript:void(0)" data-id="' . $row->id . '" class="btn btn-danger btn-sm delete-js">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.roles.index')->with('error', 'Role không tồn tại');
        }

        $roles = Role::find($id);
        $roles->permissions;

        if (!$roles)
            return redirect()->route('admin.roles.index')
                ->with('error', 'Role không tồn tại');

        return view('backend.partials.page.show', compact('roles'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $action = 'update';
        if (!is_numeric($id)) {
            return redirect()->route('admin.roles.index')->with('error', 'Role không tồn tại');
        }
        $title = "Cập nhật";
        $role = Role::find($id);
        $item = $role;
        $permissions = $this->permissions;

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            '*' => new \App\Rules\ValidationRequest,
        ]);

        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();

        if ($id == 1) {
            $permission = Permission::pluck('id')->all();
            $role->syncPermissions($permission);
        } else {
            $role->syncPermissions($request->input('permissions'));
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $id = (int) $request->input('id');
        if ($id > 1)
            DB::table("roles")->where('id', $id)->delete();
        return 1;
    }
}

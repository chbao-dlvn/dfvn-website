<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use DB;
use Hash;
use Illuminate\Support\Arr;
use DataTables;
use Auth;
use App\Repository\UserRepositoryInterface;
use App\Http\Requests\Admin\User\UserPostRequest;
use App\Http\Requests\Admin\User\UserUpdateRequest;
use Illuminate\Support\Facades\View;
use Validator;

class UserController extends Controller
{

    private $userRepository;
    public $roles = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(UserRepositoryInterface $userRepository)
    {
        $this->middleware('permission:user-list|user-create|user-edit|user-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update', 'show', 'destroy']]);
//        $this->middleware('permission:user-delete', ['only' => ['destroy']]);
        $this->userRepository = $userRepository;

        $roles = Role::all();
        if (!$roles->isEmpty()) {
            foreach ($roles as $c) {
                $this->roles[$c->id] = $c->name;
            }
        }

        View::share('routePage', 'users');
        View::share('titlePrefix', 'Người dùng');
        View::share('descriptionPage', 'Người dùng');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = "Quản lý";
        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data" => "id",
                    "name" => "id",
//                    "searchable" => true,
//                    "orderable" => true,
//                    "visible" => true,
                ],
                [
                    "label" => "Tên",
                    "data" => "name",
                    "name" => "name",
                ],
                [
                    "label" => "Email",
                    "data" => "email",
                    "name" => "email",
                ],
                [
                    "label" => "Vai trò",
                    "data" => "roles",
                    "name" => "roles",
                    "renderHtml" => 'badge',
                ],
                [
                    "label" => "Trạng thái",
                    "data" => "status",
                    "name" => "status",
                    "renderHtml" => 'switch',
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
            'url' => route('admin.users.show', ['index'])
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
        $roles = Role::pluck('name', 'name')->all();
        $title = "Thêm mới";

        return view('backend.partials.page.create_edit', compact('title', 'action', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserPostRequest $request)
    {
        // Lấy tất cả các data được post lên
        $input = $request->all();
        // Lấy tất cả các data đã được validate
       $request->validated();

        $input['password'] = Hash::make($input['password']);
        if (!isset($input['status']))
            $input['status'] = EnumCommon::STATUS_INACTIVE;

        $user = $this->userRepository->create($input);
        $user->assignRole(array_map('intval', $request->input('roles')));

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully');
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
            $data = $this->userRepository->paginate($start, $pageSize);
            $count_total = $this->userRepository->count([], []);
            $query = User::query();
            $this->_filter('', $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $this->_filter('', $request['search']['value'], $query);
                })->addColumn('roles', function ($row) {
                    $temps = [];
                    foreach ($row->getRoleNames() as $key => $v) {
                        $temps[] = [
                            'data' => $v,
                            'class' => $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                        ];
                    }
                    return $temps;
                })
                ->addColumn('token', function ($row) {
                    return csrf_token();
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.users.show', $row->id) . '" class="btn btn-primary btn-sm">View</a> ';
                    $user = Auth::user();
                    if ($user->can('user-create'))
                        $btn .= '<a href="' . route('admin.users.edit', $row->id) . '" class="btn btn-info btn-sm">Edit</a>';

                    return $btn;
                })->with([
                    "recordsTotal"    => $count_total,
                    "recordsFiltered" => $countFilter,
                ])
                ->rawColumns(['action'])
                ->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.users.index')->with('error', 'User không tồn tại');
        }

        $users = $this->userRepository->findById($id);

        if (!$users)
            return redirect()->route('admin.users.index')
                ->with('error', 'User không tồn tại');

        return view('backend.partials.page.show', compact('users'));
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
            return redirect()->route('admin.users.index')->with('error', 'User không tồn tại');
        }

        $user = $this->userRepository->findById($id);
        $item = $user;
        $roles = $this->roles;

        return view('backend.partials.page.create_edit', compact('title', 'action', 'item', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\User $user
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdateRequest $request, User $user)
    {

        // Lấy tất cả các data đã được validate
       // $request->validated();
        $input = $request->all();

        if (!isset($input['status']))
            $input['status'] = EnumCommon::STATUS_INACTIVE;

        if (!empty($input['password']) && $input['password'] !== '*********' && $input['confirm-password'] !== '*********') {
            $input['password'] = Hash::make($input['password']);
        } else {
            $input = Arr::except($input, array('password'));
        }

        $this->userRepository->update($user->id, $input);
        DB::table('model_has_roles')->where('model_id', $user->id)->delete();

        $user->assignRole(array_map('intval', $request->input('roles')));

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        //User::find($id)->delete();
        $input = $request->all();

        // except admin
        if ($input['id'] == 1)
            return true;
        $user = $this->userRepository->findById($input['id']);
        if ($user) {
            if ($user->{$input['name']} == StatusEnum::ACTIVATED()->value || $user->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $user->{$input['name']};
            unset($input['name']);
            $user->update($input);
        }

        return true;
    }

    public function changePassword()
    {
        return view('backend.users.change-password');
    }

    public function updatePassword(Request $request)
    {
        $data = [];
        foreach ($request->all() as $v){
            $data[$v['name']] = $v['value'] ;
        }

        // validate incoming request
        $validator = Validator::make($data, [
            'old_password' => 'required',
            'new_password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@#$%^&*]).*$/',
            ],
            'new_password_confirmation' => 'required',
        ],[
            'old_password.required' => 'Vui lòng nhập Mật khẩu hiện tại!',
            'new_password.required' => 'Vui lòng nhập khẩu mới!',
            'new_password.min' => 'Password cần chứa ít nhất 8 ký tự bào gồm: ký tự in hoa,ký tự in thường, chữ số, và ít nhất 1 ký tự đặc biệt (!@#$%^&*)',
            'new_password.regex' => 'Password cần chứa ít nhất 8 ký tự bào gồm: ký tự in hoa,ký tự in thường, chữ số, và ít nhất 1 ký tự đặc biệt (!@#$%^&*)',
            'new_password_confirmation.required' => 'Vui lòng nhập lại khẩu mới!',
            'new_password.confirmed' => 'Mật khẩu mới nhập lại không đúng!',

        ]);

        if ($validator->fails()) {

            return response()->json([
                'error' => 1,
                'mss' => $validator->errors()->first()
            ]);
        }
//
//        # Validation
//        $request->validate([
//            'old_password' => 'required',
//            'new_password' => [
//                'required',
//                'confirmed',
//                'min:8',
//                'regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@#$%^&*]).*$/',
//            ],
//            'new_password_confirmation' => 'required',
//        ],[
//            'old_password.required' => 'Vui lòng Mật khẩu hiện tại!',
//            'new_password.required' => 'Vui lòng nhập khẩu mới!',
//            'new_password.min' => 'Password cần chứa ít nhất 8 ký tự bào gồm: ký tự in hoa,ký tự in thường, chữ số, và ít nhất 1 ký tự đặc biệt (!@#$%^&*)',
//            'new_password.regex' => 'Password cần chứa ít nhất 8 ký tự bào gồm: ký tự in hoa,ký tự in thường, chữ số, và ít nhất 1 ký tự đặc biệt (!@#$%^&*)',
//            'new_password_confirmation.required' => 'Vui lòng nhập lại khẩu mới!',
//            'new_password.confirmed' => 'Mật khẩu mới nhập lại không đúng!',
//
//        ]);


        #Match Password
        if(Hash::check($data['new_password'], auth()->user()->password)){
            return response()->json([
                'error' => 1,
                'mss' => "Mật khẩu mới phải khác mật khẩu hiện tại!"
            ]);
        }

        #Match The Old Password
        if(!Hash::check($data['old_password'], auth()->user()->password)){
            return response()->json([
                'error' => 1,
                'mss' => "Mật khẩu hiện tại không đúng!"
            ]);
        }


        #Update the new Password
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($data['new_password'])
        ]);

        return response()->json([
            'error' => 0,
            'mss' => "Đổi mật khẩu thành công!"
        ]);
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (!empty($value)) {
            $this->_filterColumn('name', $value, $query);
            $this->_filterColumn('id', $value, $query);
        }
    }


    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->orWhereRaw("`name` like '%" . $keyword . "%'");
        }

        if ($column == 'id') {
            $query->orWhere('id', $keyword);
        }
    }

//    public function query1Action(){
//        try {
//            //SELECT * FROM `users` Where status = 0 ORDER BY RAND() limit 1 FOR UPDATE SKIP LOCKED;
//            $data = \DB::select(\DB::raw("
//                                     SELECT * FROM `users` Where status = 0 ORDER BY RAND() limit 1 FOR UPDATE SKIP LOCKED;
//
//                                "
//            ));
//            $id = $data[0]->id;
//            dd(\DB::transaction(function () use ($id) {
//                Cache::store('file')->put('key', [1], 600);
//                //                $data = User::lockForUpdate()->inRandomOrder()->where('status', 0)->first();
//                $data = User::lockForUpdate()->find($id);
//                $data->status = 1;
//                $data->save();
//                sleep(5);
//                \DB::commit();
//                dd($data->toArray());
//            }));
//        }
//        catch(Exception $e) {
//            \DB::rollBack();
//            dd($e->getMessage());
//        }
//    }
//
//    public function query2Action(){
//        try {
//
//            dd(\DB::transaction(function() {
//                $idLock = Cache::store('file')->get('key');
//                $data = User::lockForUpdate()->inRandomOrder()->where('status', 0)->first();
//                dd($data->toArray());
//            }));
//        }
//        catch(Exception $e) {
//            dd($e->getMessage());
//        }
//
//    }
}

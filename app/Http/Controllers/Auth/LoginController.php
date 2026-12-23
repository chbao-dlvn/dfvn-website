<?php

namespace App\Http\Controllers\Auth;

use App\Enums\EnumCommon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Session;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
//use LdapRecord\Laravel\Auth\ListensForLdapBindFailure;

class LoginController extends Controller
{
    //use ListensForLdapBindFailure;
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::ADMIN;

    protected $maxLoginAttempts;

    /**
     * Thời gian khóa tài khoản (phút).
     */
    protected $lockoutTime;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->maxLoginAttempts = env('MAX_LOGIN_ATTEMPTS', 5);
        $this->lockoutTime = env('LOCKOUT_TIME', 15);
        //$this->listenForLdapBindFailure();
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        $url = url()->previous();

        if (str_contains($url, 'cms') || str_contains($url, 'dlvnuat') || str_contains($url, 'dlvnwebuat')  ||  str_contains($url, 'uat.starseed.fr') || str_contains($url, 'laravel-starseed.com') || str_contains($url, 'daichi.starseed.fr') || str_contains($url, '127.0.0.1')) {
            if (!Session::has('beforeLogin') && $url != route('frontend.home') && !str_contains($url, '/api')) {
                Session::put('beforeLogin', $url);
            }
        }

        return view('backend.auth.login');
    }

    /**
     * Kiểm tra số lần đăng nhập sai
     */
    protected function hasTooManyLoginAttempts(Request $request)
    {
        return RateLimiter::tooManyAttempts($this->throttleKey($request), $this->maxLoginAttempts);
    }

    /**
     * Tăng số lần nhập sai
     */
    protected function incrementLoginAttempts(Request $request)
    {
        RateLimiter::hit($this->throttleKey($request), $this->lockoutTime * 60); // Thời gian khóa tài khoản tính bằng giây
    }

    /**
     * Khóa tài khoản tạm thời bằng IP người dùng.
     */
    protected function throttleKey(Request $request)
    {
        return 'login|' . $request->ip();
    }

    /**
     * Thông báo thời gian khóa tài khoản sau khi vượt quá số lần nhập sai.
     */
    protected function secondsRemainingOnLockout(Request $request)
    {
        return RateLimiter::availableIn($this->throttleKey($request));
    }


    public function login(Request $request)
    {

        $this->validateLogin($request);

        $user_by_email = User::where('email',  $request->email)->get()->first();
        if ($user_by_email == null) {
            return redirect()->route("admin.login")->with('error', 'Oppes! Tên người dùng và mật khẩu không khớp.')->withInput();
            // return response()->json([
            //     'error' => 'Thông tin xác thực không khớp với cơ sở dữ liệu của chúng tôi.'
            // ], 401);
        }

        if ($user_by_email->status != EnumCommon::STATUS_ACTIVE) {
            return redirect()->route("admin.login")->with('error', 'Oppes! Tên người dùng và mật khẩu không khớp.')->withInput();
        }

        // xác thực qua LDAP
        if ($user_by_email->login_type == 1) {
            if (Auth::attempt(['mail' => $request->email, 'password' => $request->password])) {
                //Auth::login($user_by_email);
                return redirect()->route("admin.dashboard.index");
            } else {
                $this->incrementLoginAttempts($request);
                return redirect()->route("admin.login")->with('error', 'Oppes! Tên người dùng và mật khẩu không khớp.')->withInput();
                // return response()->json([
                //     'error' => 'This account is not activated.'
                // ], 401);
            }
        }

        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            //   dd('ccccccc');
            // throw ValidationException::withMessages([
            //     $this->username() => [trans('auth.throttle', ['seconds' => $this->secondsRemainingOnLockout($request)])],
            // ]);

            return redirect()->route("admin.login")->with('error', 'Bạn đã đăng nhập không thành công 5 lần. Tài khoản bị khóa trong 15 phút.')->withInput();
        }

        // Xác thực qua CMS
        if (Hash::check($request->password, $user_by_email->password) && $user_by_email->status == EnumCommon::STATUS_ACTIVE) {
            Auth::login($user_by_email);
            return redirect()->route("admin.dashboard.index");
        } else {
            $this->incrementLoginAttempts($request);
            return redirect()->route("admin.login")->with('error', 'Oppes! Tên người dùng và mật khẩu không khớp.')->withInput();
            // return response()->json([
            //     'error' => 'Credentials do not match our database.'
            // ], 401);
        }
    }

    protected function credentials(Request $request)
    {
        return [
            'mail' => $request->email,
            'password' => $request->password,
            'status' => 1,
            'fallback' => [
                'status' => 1,
                'email' => $request->email,
                'password' => $request->password,
            ],
        ];
        // return ['email' => $request->email, 'password' => $request->password, 'status' => 1];

        ////////////////////////////////

        //Legacy code
        // if (Auth::attempt($credentials)) {
        //     $user = Auth::user();
        //     $user->status = 1;
        //     $user->assignRole(env('LDAP_ROLE_ID', 5));
        //     $user->save();
        // }

        // return [
        //     'mail' => $request->email,
        //     'password' => $request->password,
        //     'status' => 1,
        //     'fallback' => [
        //         'status' => 1,
        //         'email' => $request->email,
        //         'password' => $request->password,
        //     ],
        // ];
    }

    protected function sendLoginResponse(Request $request)
    {

        if (Session::has('beforeLogin')) {

            $url = Session::get('beforeLogin');

            Session::forget('beforeLogin');

            return redirect($url);
        }

        return redirect()->route("admin.dashboard.index");
    }


    protected function sendFailedLoginResponse(Request $request)
    {
        // throw ValidationException::withMessages([
        //     $this->username() => [trans('auth.failed')],
        // ])->redirectTo('login');

        return redirect()->route("admin.login")->with('error', 'Oppes! Tên người dùng và mật khẩu không khớp.')->withInput();
    }

    /**
     * Write code on Method

     *

     * @return response()

     */

    public function postLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $request['status'] = 1;

        $credentials = [
            'mail' => $request->email,
            'password' => $request->password,
            'status' => 1,
            'fallback' => [
                'email' => $request->email,
                'password' => $request->password,
            ],
        ]; //$request->only('email', 'password', 'status');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('admin.dashboard')
                ->withSuccess('You have Successfully loggedin');
        }

        return redirect()->route("admin.login")->with('error', 'Oppes! Tên người dùng và mật khẩu không khớp.')->withInput();
    }

    protected function loggedOut(Request $request)
    {
        return redirect(RouteServiceProvider::ADMIN);
    }
}

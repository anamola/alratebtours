<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function getLogin()
    {
        // Fresh CSRF/session for login to avoid 419 Page Expired
        if (!session()->isStarted()) {
            session()->start();
        }
        session()->regenerateToken();

        return view('admin.Auth.logn');
    }
    public function __construct()
    {
        $this->middleware('guest:admin')->except('logout');
    }

    public function loginStore(Request $request){

        $request->validate([
            'email'    => 'required',
            'password' => 'required',
        ], [
            'email.required'=>'يرجي كتابه البريد الالكتروني بطريقه صحيحه',
            'password.required'=>'يرجي كتابه كلمه السر الخاصه بك',
        ]);

        if (Auth::guard('admin')->attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $admin = Auth::guard('admin')->user();

            if (!$admin->is_active) {
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('error', 'تم تعطيل هذا الحساب. تواصل مع المدير العام.');
            }

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'يوجد خطا في الباسورد او الايميل');

    }

//    public function save(){
//
//        $admin = new App\Models\Admin();
//        $admin -> name ="Mostafa";
//        $admin -> email ="sasa@gmail.com";
//        $admin -> username ="sasa@gmail.com";
//        $admin -> password = bcrypt("admin");
//        $admin -> save();
//
//    }
//
//    public function login(LoginRequest $request){
//
//        $remember_me = $request->has('remember_me') ? true : false;
//
//        if (auth()->guard('admin')->attempt(['email' => $request->input("email"), 'password' => $request->input("password")], $remember_me)) {
//           // notify()->success('تم الدخول بنجاح  ');
//            return redirect() -> route('admin.dashboard');
//        }
//       // notify()->error('خطا في البيانات  برجاء المجاولة مجدا ');
//        return redirect()->back()->with(['error' => 'هناك خطا بالبيانات']);
//    }
//

    public function logout(Request $request) {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('get.admin.login');
    }





}

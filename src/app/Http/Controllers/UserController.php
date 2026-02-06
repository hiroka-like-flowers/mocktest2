<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Http\Requests\AdminLoginRequest;

class UserController extends Controller
{
    public function storeUser(RegisterRequest $request){
        $user=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);
        Auth::login($user);
        return redirect('/login');
    }

    public function loginUser(UserLoginRequest $request){
        $credentials=$request->only('email', 'password');

        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors([
                'email' => 'ログイン情報が登録されていません'
            ])->withInput();
        }
        return redirect()->route('attendance.index');
    }

    public function loginAdmin(AdminLoginRequest $request){
        $credentials=$request->only('email', 'password');

        if(Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/admin/attendance/list');
        }
        return back()->withErrors([
            'email' => 'ログイン情報が登録されていません'
        ]);
    }

    public function Userlogout(){
        auth()->logout();
        return redirect('/login');
    }
    public function Adminlogout(){
        auth('admin')->logout();
        return redirect('/admin/login');
    }
}

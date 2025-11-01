<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\users;

class LoginFlController extends Controller
{
    public function showSignin(){
        return view('login.SIGNIN-FLASHCARD');
    }
    public function showSignup(){
        return view('login.SIGNUP-FLASHCARD');
    }

    public function showMultistep(){
        return view('login.MULTISTEP-FLASHCARD');
    }

     public function signup(Request $request) {
        $request->validate([
            'user_name' => 'required|string|max:50|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required|string|min:6',
        ]);

        $user = new users();
        $user->user_name = $request->input('user_name');
        $user->email = $request->input('email');
        $user->password = bcrypt($request->input('password'));
        $user->password_confirmation = $request->input('password_confirmation');
        $user->save();
        return redirect('/signin')->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }


// Xử lý đăng nhập
public function signin(Request $request)
{
    $request->validate([
        'email' => 'required|string',
        'password' => 'required|string',
    ]);

    $login = [
        'email' => $request->input('email'),
        'password' => $request->input('password'),
    ];

    if (Auth::attempt($login)) {
        $loginUser = Auth::user();
        Session::put('loginUser', $loginUser);

        // Kiểm tra xem user này đã có thông tin trong bảng data_user chưa
        $dataExists = \App\Models\data_user::where('user_id', $loginUser->user_id)->exists();

        if ($dataExists) {
            // Nếu đã có dữ liệu => về home-master
            return redirect()->route('home-master')->with('success', 'Đăng nhập thành công!');
        } else {
            // Nếu chưa có dữ liệu => sang form multistep
            return redirect('/multistep')->with('success', 'Đăng nhập thành công! Vui lòng điền thông tin cá nhân.');
        }
    } else {
        return redirect('/signin')->with('error', 'Email hoặc mật khẩu không đúng. Vui lòng thử lại.');
    }
}


    // Đăng xuất
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/signin');
    }
}
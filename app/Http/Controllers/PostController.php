<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function showPost() {
    $user = session('loginUser');

    if (!$user) {
        return redirect()->route('signin.form')->withErrors(['login' => 'Vui lòng đăng nhập trước']);
    }

    return view('flashcard.post', compact('user'));
}
}
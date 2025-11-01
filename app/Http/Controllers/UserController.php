<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\study_sets;

class UserController extends Controller
{
    public function showMaster(){
        return view('flashcard.master');
    }

    public function showUser() {
    $user = session('loginUser');
    $study_sets = study_sets::all();

    if (!$user) {
        return redirect()->route('signin.form')->withErrors(['login' => 'Vui lòng đăng nhập trước']);
    }

    return view('flashcard.user', compact('user','study_sets'));
    }

}
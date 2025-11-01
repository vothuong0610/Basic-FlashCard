<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeFLController extends Controller
{
    public function showHome(){
        return view('landingPage.home.HOME-FLASHCARD');
    }
}
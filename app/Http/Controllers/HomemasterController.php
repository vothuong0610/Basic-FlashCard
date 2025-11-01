<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomemasterController extends Controller
{
    public function showHomeMaster(){
        return view('flashcard.home');
    }
}
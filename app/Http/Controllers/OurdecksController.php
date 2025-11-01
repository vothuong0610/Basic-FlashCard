<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OurdecksController extends Controller
{
    public function showOurdecks(){
        return view('flashcard.ourdecks');
    }
}
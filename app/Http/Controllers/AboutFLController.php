<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutFLController extends Controller
{
    public function showAbout(){
        return view('landingPage.about.ABOUTME-FLASHCARD');
    }
}
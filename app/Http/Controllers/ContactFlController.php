<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactFlController extends Controller
{
    public function showContact(){
        return view('landingPage.contact.CONTACT-FLASHCARD');
    }
}
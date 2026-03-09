<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
     public function fnpgprincipale(){
        return view('welcome');
    }

    public function fngetform () {
    return view('welcome'); 
}
}
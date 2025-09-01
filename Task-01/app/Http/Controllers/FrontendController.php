<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(){
        return view('frontend.index');
    }

     public function resume(){
        return view('frontend.resume');
    }
    public function projects(){
        return view('frontend.projects');
    }
    public function contact(){
        return view('frontend.contact');
    }
       
}



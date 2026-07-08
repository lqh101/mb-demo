<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BaseController extends Controller
{
    public function home(){
        $userPosts = [];
        if(Auth::check()){
            $userPosts = Auth::user()->userHasPosts()->paginate(6);
        }
        return view('base.home',compact('userPosts'));
    }
    public function help(){
        return view('base.help');
    }
    public function about(){
        return view('base.about');
    }
}

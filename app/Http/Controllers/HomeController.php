<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;
class HomeController extends Controller
{

    // public function __construct()
    // {
    //     $this->middleware(['auth','verified']);
    // }

    public function index(){
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.home');

		}else{
            return view('mobile.home');
		}

        // return view('dekstop.home');
    }
}

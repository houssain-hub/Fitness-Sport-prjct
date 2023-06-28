<?php

namespace App\Http\Controllers;

use App\Models\coaching;
use App\Models\support;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('exercice.create');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $supports=support::all();
        $coachings=coaching::all();
        return view('home',compact('coachings','supports'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Town;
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
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
    public function leftMenu()
    {
        $towns = Town::all();
        return view('left_sidebar.blade', [
            'towns' => $towns
        ]);
    }
}

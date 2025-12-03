<?php

namespace App\Http\Controllers;
use Auth;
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
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return redirect()->route('dashboard.realtime');
    }
    public function logout(Request $request) {
      Auth::logout();
      return redirect('/login');
    }
}

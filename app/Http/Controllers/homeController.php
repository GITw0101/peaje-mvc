<?php

namespace App\Http\Controllers;

use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;

class homeController extends Controller
{
    function __construct()
    {
        $this->middleware('auth');
    }
    public function home()
    {
        return view('home');
    }
}

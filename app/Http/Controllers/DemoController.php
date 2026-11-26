<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DemoController extends Controller
{
    public function callView()
    {
        return view('w2');
    }

    public function lozenge()
    {
        return view('lozenge');
    }
}

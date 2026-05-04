<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class RateController extends Controller
{
    public function index()
    {
        return view('admin.rates.index');
    }
}

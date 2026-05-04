<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AssignmentController extends Controller
{
    public function index()
    {
        return view('admin.assignments.index');
    }
}

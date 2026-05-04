<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        return view('admin.drivers.index');
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        // store driver data
    }

    public function edit($id)
    {
        return view('admin.drivers.edit');
    }

    public function update(Request $request, $id)
    {
        // update driver data
    }

    public function destroy($id)
    {
        // delete driver
    }
}

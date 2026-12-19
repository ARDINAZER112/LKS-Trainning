<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stadium;

class StadiumController extends Controller
{
    public function index()
    {
        $stadiums = Stadium::with('sections')->orderBy('name')->get();

        return view('admin.stadiums', compact('stadiums'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index()
    {
        $startupsCount = \App\Models\Startup::count();
        $productsCount = \App\Models\Product::count();
        $incubationsCount = \App\Models\IncubationProgram::count();

        return view('admin.dashboard', compact('startupsCount', 'productsCount', 'incubationsCount'));
    }
}

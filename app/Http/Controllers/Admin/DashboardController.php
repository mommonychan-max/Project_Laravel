<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\Destination;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProvinces = Province::count();

        $totalDestinations = Destination::count();

        $recentDestinations = Destination::with('province')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProvinces',
            'totalDestinations',
            'recentDestinations'
        ));
    }
}

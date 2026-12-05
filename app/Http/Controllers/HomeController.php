<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\Destination;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Get all provinces
        $provinces = Province::orderBy('name')->get();

        // Get destinations and their province information
        $query = Destination::with('province');

        // Search destination by name
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', '%' . $search . '%');
        }

        // Get destinations
        $destinations = $query->latest()->get();

        return view('home', compact(
            'provinces',
            'destinations'
        ));
    }
}

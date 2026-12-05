<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\Destination;

class ProvinceController extends Controller
{
    // Show all provinces
    public function index()
    {
        $provinces = Province::withCount('destinations')
            ->orderBy('name')
            ->get();

        return view('provinces.index', compact('provinces'));
    }

    // Show destinations for one province
    public function show($id)
    {
        $province = Province::findOrFail($id);

        $destinations = Destination::with('province')
            ->where('province_id', $province->id)
            ->latest()
            ->get();

        return view('provinces.show', compact(
            'province',
            'destinations'
        ));
    }
}

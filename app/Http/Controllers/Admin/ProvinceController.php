<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProvinceController extends Controller
{
    public function index()
    {
        $provinces = Province::withCount('destinations')
            ->orderBy('name')
            ->get();

        return view('admin.provinces.index', compact('provinces'));
    }

    public function create()
    {
        return view('admin.provinces.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:provinces,name'],
            'description' => ['nullable', 'string'],
        ]);

        Province::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.provinces.index')
            ->with('success', 'Province created successfully.');
    }

    public function edit(Province $province)
    {
        return view('admin.provinces.edit', compact('province'));
    }

    
public function update(Request $request, Province $province)
{
    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'max:255',
            'unique:provinces,name,' . $province->id,
        ],
        'description' => ['nullable', 'string'],
        'image' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ]);

    // Update province information
    $province->name = $validated['name'];
    $province->slug = Str::slug($validated['name']);
    $province->description = $validated['description'] ?? null;

    // Upload new province photo if selected
    if ($request->hasFile('image')) {

        // Delete the previous uploaded photo
        if (
            $province->image &&
            !str_starts_with($province->image, 'http')
        ) {
            Storage::disk('public')->delete($province->image);
        }

        // Save the new photo
        $province->image = $request->file('image')
            ->store('provinces', 'public');
    }

    $province->save();

    return redirect()
        ->route('admin.provinces.index')
        ->with('success', 'Province updated successfully.');
}
 

    public function destroy(Province $province)
    {
        if ($province->destinations()->exists()) {
            return redirect()
                ->route('admin.provinces.index')
                ->with('error', 'This province has destinations and cannot be deleted.');
        }

        $province->delete();

        return redirect()
            ->route('admin.provinces.index')
            ->with('success', 'Province deleted successfully.');
    }
}

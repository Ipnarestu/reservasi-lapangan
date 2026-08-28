<?php

namespace App\Http\Controllers;

use App\Models\VenueFacility;
use Illuminate\Http\Request;

class VenueFacilityController extends Controller
{
    public function index()
    {
        $facilities = VenueFacility::all();
        return view('admin.venuefacility.index', compact('facilities'));  // Ubah dari admin.venuefacilities.index
    }

    public function create()
    {
        return view('admin.venuefacility.create');  // Ubah dari admin.venuefacilities.create
    }

    public function store(Request $request)
    {
        $request->validate([
            'facility_name' => 'required|string|max:255',
            'detail' => 'required|string',
            'icon' => 'nullable|string|max:50',
            'is_available' => 'boolean',
        ]);

        VenueFacility::create($request->all());

        return redirect()->route('venuefacility.index')
                         ->with('success', 'Fasilitas venue berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $facility = VenueFacility::findOrFail($id);
        return view('admin.venuefacility.edit', compact('facility'));  // Ubah dari admin.venuefacilities.edit
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'facility_name' => 'required|string|max:255',
            'detail' => 'required|string',
            'icon' => 'nullable|string|max:50',
            'is_available' => 'boolean',
        ]);

        $facility = VenueFacility::findOrFail($id);
        $facility->update($request->all());

        return redirect()->route('venuefacility.index')
                         ->with('success', 'Fasilitas venue berhasil diupdate!');
    }

    public function destroy($id)
    {
        $facility = VenueFacility::findOrFail($id);
        $facility->delete();

        return redirect()->route('venuefacility.index')
                         ->with('success', 'Fasilitas venue berhasil dihapus!');
    }
}
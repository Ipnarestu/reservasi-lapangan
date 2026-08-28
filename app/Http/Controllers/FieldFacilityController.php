<?php

namespace App\Http\Controllers;

use App\Models\FieldFacility;
use Illuminate\Http\Request;

class FieldFacilityController extends Controller
{
    public function index()
    {
        $facilities = FieldFacility::all();
        return view('admin.fieldfacility.index', compact('facilities'));  // Ubah dari admin.fieldfacilities.index
    }

    public function create()
    {
        return view('admin.fieldfacility.create');  // Ubah dari admin.fieldfacilities.create
    }

    public function store(Request $request)
    {
        $request->validate([
            'facility_name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
        ]);

        FieldFacility::create($request->all());

        return redirect()->route('fieldfacility.index')
                         ->with('success', 'Fasilitas lapangan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $facility = FieldFacility::findOrFail($id);
        return view('admin.fieldfacility.edit', compact('facility'));  // Ubah dari admin.fieldfacilities.edit
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'facility_name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
        ]);

        $facility = FieldFacility::findOrFail($id);
        $facility->update($request->all());

        return redirect()->route('fieldfacility.index')
                         ->with('success', 'Fasilitas lapangan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $facility = FieldFacility::findOrFail($id);
        $facility->delete();

        return redirect()->route('fieldfacility.index')
                         ->with('success', 'Fasilitas lapangan berhasil dihapus!');
    }
}
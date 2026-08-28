<?php

namespace App\Http\Controllers;

use App\Models\FieldType;
use Illuminate\Http\Request;

class FieldTypeController extends Controller
{
    public function index()
    {
        $fieldTypes = FieldType::with('fields')->get();
        return view('admin.fieldtype.index', compact('fieldTypes'));  // Ubah dari admin.fieldtypes.index
    }

    public function create()
    {
        return view('admin.fieldtype.create');  // Ubah dari admin.fieldtypes.create
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_type_name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'facilities' => 'required|string',
            'information' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'field_size' => 'nullable|string',
            'sport_type' => 'nullable|string',
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('storage/field_types'), $fotoName);
        }

        FieldType::create([
            'field_type_name' => $request->field_type_name,
            'price' => $request->price,
            'facilities' => $request->facilities,
            'information' => $request->information,
            'foto' => $fotoName ?? 'default.jpg',
            'field_size' => $request->field_size,
            'sport_type' => $request->sport_type,
        ]);

        return redirect()->route('fieldtype.index')
                         ->with('success', 'Tipe lapangan berhasil ditambahkan!');
    }

    public function detailField($id)
    {
        $fieldType = FieldType::with('fields')->findOrFail($id);
        return view('detail-field', compact('fieldType'));
    }

    public function edit($id)
    {
        $fieldType = FieldType::findOrFail($id);
        return view('admin.fieldtype.edit', compact('fieldType'));  // Ubah dari admin.fieldtypes.edit
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'field_type_name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'facilities' => 'required|string',
            'information' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'field_size' => 'nullable|string',
            'sport_type' => 'nullable|string',
        ]);

        $fieldType = FieldType::findOrFail($id);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('storage/field_types'), $fotoName);
            $fieldType->foto = $fotoName;
        }

        $fieldType->update($request->except('foto'));

        return redirect()->route('fieldtype.index')
                         ->with('success', 'Tipe lapangan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $fieldType = FieldType::findOrFail($id);
        $fieldType->delete();

        return redirect()->route('fieldtype.index')
                         ->with('success', 'Tipe lapangan berhasil dihapus!');
    }
}
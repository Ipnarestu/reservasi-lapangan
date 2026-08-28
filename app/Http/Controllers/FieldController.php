<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\FieldType;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function index()
    {
        $fields = Field::with('fieldType')->get();
        return view('admin.field.index', compact('fields'));  // Ubah dari admin.fields.index
    }

    public function create()
    {
        $fieldTypes = FieldType::all();
        return view('admin.field.create', compact('fieldTypes'));  // Ubah dari admin.fields.create
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_type_id' => 'required|exists:field_types,id',
            'field_name' => 'required|string|max:255',
            'status' => 'required|in:a,b,m',
        ]);

        Field::create($request->all());

        return redirect()->route('field.index')
                         ->with('success', 'Lapangan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $field = Field::with('fieldType')->findOrFail($id);
        return view('admin.field.show', compact('field'));  // Ubah dari admin.fields.show
    }

    public function edit($id)
    {
        $field = Field::findOrFail($id);
        $fieldTypes = FieldType::all();
        return view('admin.field.edit', compact('field', 'fieldTypes'));  // Ubah dari admin.fields.edit
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'field_type_id' => 'required|exists:field_types,id',
            'field_name' => 'required|string|max:255',
            'status' => 'required|in:a,b,m',
        ]);

        $field = Field::findOrFail($id);
        $field->update($request->all());

        return redirect()->route('field.index')
                         ->with('success', 'Lapangan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $field = Field::findOrFail($id);
        $field->delete();

        return redirect()->route('field.index')
                         ->with('success', 'Lapangan berhasil dihapus!');
    }
}
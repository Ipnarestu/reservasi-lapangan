@extends('layouts.admin')

@section('title', 'Edit Tipe Lapangan')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('fieldtype.index') }}" class="btn btn-outline-secondary me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4><i class="fas fa-edit text-success me-2"></i>Edit Tipe Lapangan</h4>
</div>

<form action="{{ route('fieldtype.update', $fieldType->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="mb-3">
                <label for="field_type_name" class="form-label fw-bold">Nama Tipe Lapangan</label>
                <input type="text" name="field_type_name" id="field_type_name" 
                       class="form-control @error('field_type_name') is-invalid @enderror" 
                       value="{{ old('field_type_name', $fieldType->field_type_name) }}" required>
                @error('field_type_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="price" class="form-label fw-bold">Harga per Jam</label>
                <input type="number" name="price" id="price" 
                       class="form-control @error('price') is-invalid @enderror" 
                       value="{{ old('price', $fieldType->price) }}" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="facilities" class="form-label fw-bold">Fasilitas</label>
                <input type="text" name="facilities" id="facilities" 
                       class="form-control @error('facilities') is-invalid @enderror" 
                       value="{{ old('facilities', $fieldType->facilities) }}" required>
                @error('facilities')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="information" class="form-label fw-bold">Informasi</label>
                <textarea name="information" id="information" 
                          class="form-control @error('information') is-invalid @enderror" 
                          rows="3" required>{{ old('information', $fieldType->information) }}</textarea>
                @error('information')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label fw-bold">Foto</label>
                @if($fieldType->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/field_types/' . $fieldType->foto) }}" 
                             alt="Current Image" style="max-height: 100px;">
                    </div>
                @endif
                <input type="file" name="foto" id="foto" 
                       class="form-control @error('foto') is-invalid @enderror" 
                       accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="field_size" class="form-label fw-bold">Ukuran Lapangan</label>
                <input type="text" name="field_size" id="field_size" 
                       class="form-control @error('field_size') is-invalid @enderror" 
                       value="{{ old('field_size', $fieldType->field_size) }}" placeholder="Contoh: 25x15 meter">
                @error('field_size')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="sport_type" class="form-label fw-bold">Jenis Olahraga</label>
                <input type="text" name="sport_type" id="sport_type" 
                       class="form-control @error('sport_type') is-invalid @enderror" 
                       value="{{ old('sport_type', $fieldType->sport_type) }}" placeholder="Contoh: Futsal">
                @error('sport_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="card-footer bg-transparent">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-2"></i>Update
            </button>
            <a href="{{ route('fieldtype.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection
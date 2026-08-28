@extends('layouts.admin')

@section('title', 'Tambah Lapangan')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('field.index') }}" class="btn btn-outline-secondary me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4><i class="fas fa-plus-circle text-success me-2"></i>Tambah Lapangan</h4>
</div>

<form action="{{ route('field.store') }}" method="POST">
    @csrf
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="mb-3">
                <label for="field_type_id" class="form-label fw-bold">Tipe Lapangan</label>
                <select name="field_type_id" id="field_type_id" class="form-select @error('field_type_id') is-invalid @enderror" required>
                    <option value="">Pilih Tipe Lapangan</option>
                    @foreach($fieldTypes as $type)
                        <option value="{{ $type->id }}" {{ old('field_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->field_type_name }}
                        </option>
                    @endforeach
                </select>
                @error('field_type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="field_name" class="form-label fw-bold">Nama Lapangan</label>
                <input type="text" name="field_name" id="field_name" 
                       class="form-control @error('field_name') is-invalid @enderror" 
                       value="{{ old('field_name') }}" placeholder="Contoh: Futsal A1" required>
                @error('field_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label fw-bold">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="a" {{ old('status') == 'a' ? 'selected' : '' }}>Tersedia</option>
                    <option value="b" {{ old('status') == 'b' ? 'selected' : '' }}>Dipesan</option>
                    <option value="m" {{ old('status') == 'm' ? 'selected' : '' }}>Maintenance</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="card-footer bg-transparent">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-2"></i>Simpan
            </button>
            <a href="{{ route('field.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection
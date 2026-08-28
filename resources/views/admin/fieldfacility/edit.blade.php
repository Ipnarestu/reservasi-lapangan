@extends('layouts.admin')

@section('title', 'Edit Fasilitas Lapangan')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('fieldfacility.index') }}" class="btn btn-outline-secondary me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4><i class="fas fa-edit text-success me-2"></i>Edit Fasilitas Lapangan</h4>
</div>

<form action="{{ route('fieldfacility.update', $facility->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="mb-3">
                <label for="facility_name" class="form-label fw-bold">Nama Fasilitas</label>
                <input type="text" name="facility_name" id="facility_name" 
                       class="form-control @error('facility_name') is-invalid @enderror" 
                       value="{{ old('facility_name', $facility->facility_name) }}" required>
                @error('facility_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="icon" class="form-label fw-bold">Icon (Font Awesome)</label>
                <input type="text" name="icon" id="icon" 
                       class="form-control @error('icon') is-invalid @enderror" 
                       value="{{ old('icon', $facility->icon) }}" placeholder="Contoh: fa-snowflake">
                <small class="text-muted">Kosongkan jika tidak ada icon</small>
                @error('icon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="card-footer bg-transparent">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-2"></i>Update
            </button>
            <a href="{{ route('fieldfacility.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection
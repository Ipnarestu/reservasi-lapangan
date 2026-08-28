@extends('layouts.admin')

@section('title', 'Edit Fasilitas Venue')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('venuefacility.index') }}" class="btn btn-outline-secondary me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4><i class="fas fa-edit text-success me-2"></i>Edit Fasilitas Venue</h4>
</div>

<form action="{{ route('venuefacility.update', $facility->id) }}" method="POST" enctype="multipart/form-data">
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
                <label for="detail" class="form-label fw-bold">Deskripsi</label>
                <textarea name="detail" id="detail" 
                          class="form-control @error('detail') is-invalid @enderror" 
                          rows="3" required>{{ old('detail', $facility->detail) }}</textarea>
                @error('detail')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="icon" class="form-label fw-bold">Icon (Font Awesome)</label>
                <input type="text" name="icon" id="icon" 
                       class="form-control @error('icon') is-invalid @enderror" 
                       value="{{ old('icon', $facility->icon) }}" placeholder="Contoh: fa-swimming-pool">
                <small class="text-muted">Kosongkan jika tidak ada icon</small>
                @error('icon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label fw-bold">Gambar</label>
                @if($facility->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/venue_facilities/' . $facility->image) }}" 
                             alt="Current Image" style="max-height: 100px;">
                    </div>
                @endif
                <input type="file" name="image" id="image" 
                       class="form-control @error('image') is-invalid @enderror" 
                       accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="is_available" class="form-label fw-bold">Status</label>
                <select name="is_available" id="is_available" class="form-select @error('is_available') is-invalid @enderror">
                    <option value="1" {{ $facility->is_available == 1 ? 'selected' : '' }}>Tersedia</option>
                    <option value="0" {{ $facility->is_available == 0 ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
                @error('is_available')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="card-footer bg-transparent">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-2"></i>Update
            </button>
            <a href="{{ route('venuefacility.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection
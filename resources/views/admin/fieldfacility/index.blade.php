@extends('layouts.admin')

@section('title', 'Kelola Fasilitas Lapangan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-tools text-success me-2"></i>Kelola Fasilitas Lapangan</h4>
    <a href="{{ route('fieldfacility.create') }}" class="btn btn-success">
        <i class="fas fa-plus me-2"></i>Tambah Fasilitas
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Fasilitas</th>
                <th>Icon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($facilities as $facility)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $facility->facility_name }}</strong></td>
                    <td><i class="fas {{ $facility->icon ?? 'fa-check-circle' }}"></i> {{ $facility->icon ?? '-' }}</td>
                    <td>
                        <a href="{{ route('fieldfacility.edit', $facility->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('fieldfacility.delete', $facility->id) }}" class="btn btn-danger btn-sm" 
                           onclick="return confirm('Yakin ingin menghapus fasilitas ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4">
                        <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada fasilitas lapangan</p>
                        <a href="{{ route('fieldfacility.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus me-2"></i>Tambah Fasilitas
                        </a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
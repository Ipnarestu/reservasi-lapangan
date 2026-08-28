@extends('layouts.admin')

@section('title', 'Kelola Lapangan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-futbol text-success me-2"></i>Kelola Lapangan</h4>
    <a href="{{ route('field.create') }}" class="btn btn-success">
        <i class="fas fa-plus me-2"></i>Tambah Lapangan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Lapangan</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fields as $field)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $field->field_name }}</strong></td>
                    <td>{{ $field->fieldType->field_type_name ?? '-' }}</td>
                    <td>
                        @if($field->status == 'a')
                            <span class="badge bg-success">Tersedia</span>
                        @elseif($field->status == 'b')
                            <span class="badge bg-warning text-dark">Dipesan</span>
                        @else
                            <span class="badge bg-danger">Maintenance</span>
                        @endif
                    </td>
                    <td>{{ $field->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('field.edit', $field->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('field.delete', $field->id) }}" class="btn btn-danger btn-sm" 
                           onclick="return confirm('Yakin ingin menghapus lapangan ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <i class="fas fa-futbol fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada data lapangan</p>
                        <a href="{{ route('field.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus me-2"></i>Tambah Lapangan
                        </a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
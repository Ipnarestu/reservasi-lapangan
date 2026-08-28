@extends('layouts.admin')

@section('title', 'Kelola Tipe Lapangan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-list text-success me-2"></i>Kelola Tipe Lapangan</h4>
    <a href="{{ route('fieldtype.create') }}" class="btn btn-success">
        <i class="fas fa-plus me-2"></i>Tambah Tipe Lapangan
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
                <th>Nama</th>
                <th>Harga/Jam</th>
                <th>Ukuran</th>
                <th>Jenis Olahraga</th>
                <th>Total Lapangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fieldTypes as $type)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $type->field_type_name }}</strong></td>
                    <td>Rp {{ number_format($type->price, 0, ',', '.') }}</td>
                    <td>{{ $type->field_size ?? '-' }}</td>
                    <td>{{ $type->sport_type ?? '-' }}</td>
                    <td>{{ $type->fields->count() }}</td>
                    <td>
                        <a href="{{ route('fieldtype.edit', $type->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('fieldtype.delete', $type->id) }}" class="btn btn-danger btn-sm" 
                           onclick="return confirm('Yakin ingin menghapus tipe lapangan ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-list fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada tipe lapangan</p>
                        <a href="{{ route('fieldtype.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus me-2"></i>Tambah Tipe Lapangan
                        </a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
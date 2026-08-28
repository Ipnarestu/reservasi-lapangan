@extends('layouts.admin')

@section('title', 'Detail Pelanggan')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4><i class="fas fa-user text-success me-2"></i>Detail Pelanggan</h4>
</div>

<div class="row">
    <!-- Informasi Pelanggan -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Pelanggan</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Nama</th>
                        <td>{{ $customer->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $customer->email }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $customer->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td><span class="badge bg-info">{{ $customer->role }}</span></td>
                    </tr>
                    <tr>
                        <th>Bergabung</th>
                        <td>{{ $customer->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

  <!-- Statistik dengan warna hijau -->
<div class="row g-3">
    <div class="col-6">
        <div class="stat-card bg-success-light">
            <div class="number">{{ $totalBookings }}</div>
            <div class="label">Total Booking</div>
        </div>
    </div>
    <div class="col-6">
        <div class="stat-card bg-success-light">
            <div class="number">{{ $completedBookings }}</div>
            <div class="label">Booking Selesai</div>
        </div>
    </div>
    <div class="col-6">
        <div class="stat-card bg-success-light">
            <div class="number">{{ $pendingBookings }}</div>
            <div class="label">Booking Pending</div>
        </div>
    </div>
    <div class="col-6">
        <div class="stat-card bg-success-light">
            <div class="number">Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
            <div class="label">Total Belanja</div>
        </div>
    </div>
</div>

<!-- Tombol Aksi -->
<div class="mt-3">
    <a href="{{ route('admin.customers.transactions', $customer->id) }}" class="btn btn-success">
        <i class="fas fa-receipt me-2"></i>Lihat Semua Transaksi
    </a>
    <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-secondary">
        <i class="fas fa-edit me-2"></i>Edit Pelanggan
    </a>
</div>
@endsection
@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h4><i class="fas fa-users text-success me-2"></i>Data Pelanggan</h4>
    <span class="badge bg-success p-2">
        <i class="fas fa-users me-1"></i>Total: {{ $totalCustomers }} Pelanggan
    </span>
</div>

<!-- Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card bg-success-light">
            <div class="number">{{ $totalCustomers }}</div>
            <div class="label">Total Pelanggan</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-success-light">
            <div class="number">{{ $activeCustomers }}</div>
            <div class="label">Pelanggan Aktif (30 hari)</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-success-light">
            <div class="number">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="label">Total Pendapatan</div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-responsive">
    <table class="table table-hover">
        <!-- ============================================ -->
        <!-- HEADER TABEL WARNA HIJAU -->
        <!-- ============================================ -->
        <thead style="background: linear-gradient(135deg, #2e7d32, #388e3c); color: white;">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Total Booking</th>
                <th>Booking Selesai</th>
                <th>Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $customer->name }}</strong></td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone ?? '-' }}</td>
           <td>
    <span style="font-weight: 600; color: #000;">{{ $customer->transactions_count }}</span>
</td>
<td>
    <span style="font-weight: 600; color: #000;">{{ $customer->transactions_count }}</span>
</td>
                <td>{{ $customer->created_at->format('d/m/Y') }}</td>
   <td class="text-center">
    <a href="{{ route('admin.customers.show', $customer->id) }}" 
       class="btn btn-sm" title="Detail" style="color: #555;">
        <i class="fas fa-eye"></i>
    </a>
    <a href="{{ route('admin.customers.edit', $customer->id) }}" 
       class="btn btn-sm" title="Edit" style="color: #555;">
        <i class="fas fa-edit"></i>
    </a>
    <a href="{{ route('admin.customers.transactions', $customer->id) }}" 
       class="btn btn-sm" title="Transaksi" style="color: #555;">
        <i class="fas fa-receipt"></i>
    </a>
    <form action="{{ route('admin.customers.delete', $customer->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm" 
                onclick="return confirm('Yakin ingin menghapus pelanggan ini?')"
                title="Hapus" style="color: #555;">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-4">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada pelanggan</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if($customers->hasPages())
    <div class="mt-3">
        {{ $customers->links() }}
    </div>
@endif

<style>
    .stat-card {
        border-radius: 15px;
        padding: 20px 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        text-align: center;
        height: 100%;
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9) !important;
        border-left: 4px solid #2e7d32;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .stat-card .number {
        font-size: 2rem;
        font-weight: 700;
        color: #1b5e20;
    }

    .stat-card .label {
        color: #2e7d32;
        font-size: 0.9rem;
        font-weight: 500;
        margin-top: 2px;
    }

    /* Button Hover Effects */
    .btn-success:hover {
        background: #1b5e20;
        border-color: #1b5e20;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 125, 50, 0.3);
    }

    .btn-secondary:hover {
        background: #495057;
        border-color: #495057;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
    }

    .btn-sm {
        border-radius: 8px;
        padding: 5px 10px;
        transition: all 0.3s ease;
    }

    /* Badge */
    .badge.bg-success {
        background: linear-gradient(135deg, #2e7d32, #388e3c) !important;
        padding: 5px 12px;
        border-radius: 20px;
    }
</style>
@endsection
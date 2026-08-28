@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h4><i class="fas fa-receipt text-success me-2"></i>Manajemen Transaksi</h4>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.transactions.export') }}" class="btn btn-success">
            <i class="fas fa-file-excel me-2"></i>Export Excel
        </a>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-danger">
            <i class="fas fa-file-pdf me-2"></i>Laporan PDF
        </a>
    </div>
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

<!-- Filter -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">
        <form action="{{ route('admin.transactions') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="status" class="form-label fw-bold">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Diverifikasi</option>
                    <option value="process" {{ request('status') == 'process' ? 'selected' : '' }}>Diproses</option>
                    <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Selesai</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Gagal</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="payment_method" class="form-label fw-bold">Metode Pembayaran</label>
                <select name="payment_method" id="payment_method" class="form-select">
                    <option value="">Semua Metode</option>
                    <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="search" class="form-label fw-bold">Cari</label>
                <input type="text" name="search" id="search" class="form-control" 
                       placeholder="Cari user atau lapangan..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $transaction->user->name ?? '-' }}</strong>
                        <br>
                        <small class="text-muted">{{ $transaction->user->email ?? '-' }}</small>
                    </td>
                    <td>
                        <strong>{{ $transaction->field->field_name ?? '-' }}</strong>
                        <br>
                        <small class="text-muted">{{ $transaction->field->fieldType->field_type_name ?? '-' }}</small>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($transaction->booking_date)->format('d/m/Y') }}</td>
                    <td>{{ $transaction->start_time }} - {{ $transaction->end_time }}</td>
                    <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                    <td>
                        @if($transaction->payment)
                            @if($transaction->payment->payment_method == 'qris')
                                <span class="badge bg-info">QRIS</span>
                            @else
                                <span class="badge bg-warning">Cash</span>
                            @endif
                        @else
                            <span class="badge bg-secondary">-</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $statusLabels = ['pending' => 'Menunggu', 'verified' => 'Diverifikasi', 'process' => 'Diproses', 'done' => 'Selesai', 'failed' => 'Gagal', 'rejected' => 'Ditolak'];
                            $statusColors = ['pending' => 'warning', 'verified' => 'info', 'process' => 'primary', 'done' => 'success', 'failed' => 'danger', 'rejected' => 'danger'];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$transaction->status] ?? 'secondary' }}">
                            {{ $statusLabels[$transaction->status] ?? $transaction->status }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.transactions.detail', $transaction->id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            @if($transaction->status == 'pending')
                                <form action="{{ route('admin.transactions.confirm', $transaction->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi booking ini?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif
                            
                            <form action="{{ route('admin.transactions.delete', $transaction->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus transaksi ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada transaksi</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($transactions->hasPages())
    <div class="mt-3">
        {{ $transactions->links() }}
    </div>
@endif
@endsection
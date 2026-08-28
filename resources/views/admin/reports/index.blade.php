@extends('layouts.admin')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-file-pdf text-danger me-2"></i>Laporan Transaksi</h4>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">
        <form action="{{ route('admin.reports.pdf') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label fw-bold">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" class="form-control">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label fw-bold">Tanggal Akhir</label>
                <input type="date" name="end_date" id="end_date" class="form-control">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-danger w-100">
                    <i class="fas fa-file-pdf me-2"></i>Download PDF
                </button>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaction->user->name ?? '-' }}</td>
                    <td>{{ $transaction->field->field_name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($transaction->booking_date)->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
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
                        <a href="{{ route('admin.reports.single.pdf', $transaction->id) }}" class="btn btn-sm btn-danger">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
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
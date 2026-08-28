@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-receipt text-success me-2"></i>Manajemen Transaksi</h4>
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
                    <td>{{ $transaction->user->name ?? '-' }}</td>
                    <td>{{ $transaction->field->field_name ?? '-' }}</td>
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
                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'verified' => 'Diverifikasi',
                                'process' => 'Diproses',
                                'done' => 'Selesai',
                                'failed' => 'Gagal',
                                'rejected' => 'Ditolak'
                            ];
                            $statusColors = [
                                'pending' => 'warning',
                                'verified' => 'info',
                                'process' => 'primary',
                                'done' => 'success',
                                'failed' => 'danger',
                                'rejected' => 'danger'
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$transaction->status] ?? 'secondary' }}">
                            {{ $statusLabels[$transaction->status] ?? $transaction->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.transactions.detail', $transaction->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('admin.transactions.delete', $transaction->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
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
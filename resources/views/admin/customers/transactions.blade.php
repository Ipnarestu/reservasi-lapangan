@extends('layouts.admin')

@section('title', 'Transaksi Pelanggan')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-outline-secondary me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4><i class="fas fa-receipt text-success me-2"></i>Transaksi - {{ $customer->name }}</h4>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total</th>
                <th>Metode</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
            <tr>
                <td>{{ $loop->iteration }}</td>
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
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4">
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
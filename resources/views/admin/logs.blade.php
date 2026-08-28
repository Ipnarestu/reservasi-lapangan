@extends('layouts.admin')

@section('title', 'Log Aktivitas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-history text-success me-2"></i>Log Aktivitas</h4>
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
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Aktivitas</th>
                <th>Pelaksana</th>
                <th>ID Transaksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $log->created_at->format('d/m/Y') }}</td>
                    <td>{{ $log->created_at->format('H:i:s') }}</td>
                    <td>
                        @php
                            $logMessage = $log->log;
                            $actionLabels = [
                                'customer_create_booking' => 'Customer membuat booking',
                                'customer_upload_proof' => 'Customer upload bukti',
                                'customer_cancel_booking' => 'Customer membatalkan booking',
                                'receptionist_toProcess_order' => 'Resepsionis memproses order',
                                'receptionist_verify_order' => 'Resepsionis verifikasi order',
                                'receptionist_fail_order' => 'Resepsionis gagalkan order',
                                'receptionist_reject_order' => 'Resepsionis tolak order',
                                'receptionist_checkin' => 'Resepsionis check-in',
                                'receptionist_input_player_data' => 'Resepsionis input data pemain',
                                'receptionist_checkout' => 'Resepsionis check-out',
                                'customer_pay_transaction' => 'Customer bayar transaksi',
                            ];
                            $label = $actionLabels[$logMessage] ?? $logMessage;
                        @endphp
                        <span class="badge bg-info">{{ $label }}</span>
                    </td>
                    <td>{{ $log->executor->name ?? 'System' }}</td>
                    <td>
                        @if($log->transaction_id)
                            <a href="#" class="text-primary">#{{ $log->transaction_id }}</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada log aktivitas</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($logs->hasPages())
    <div class="mt-3">
        {{ $logs->links() }}
    </div>
@endif
@endsection
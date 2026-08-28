<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #2e7d32; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th { background: #2e7d32; color: white; padding: 10px; text-align: left; }
        table td { padding: 8px 10px; border-bottom: 1px solid #ddd; }
        table tr:nth-child(even) { background: #f9f9f9; }
        .footer { margin-top: 30px; text-align: center; color: #666; font-size: 10px; }
        .total { font-size: 14px; font-weight: bold; margin-top: 15px; }
        .total span { color: #2e7d32; }
        .summary { margin-top: 15px; padding: 10px; background: #f5f5f5; border-radius: 5px; }
        .summary table { margin: 0; }
        .summary table td { padding: 5px 15px; border: none; }
        .status-pending { color: #ffc107; }
        .status-verified { color: #0dcaf0; }
        .status-process { color: #0d6efd; }
        .status-done { color: #198754; }
        .status-failed { color: #dc3545; }
        .status-rejected { color: #dc3545; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>🏸 SPORT CENTER</h2>
        <p>Jl. Olahraga No. 123, Kota Sport</p>
        <p><strong>LAPORAN TRANSAKSI</strong></p>
        <p>
            Periode: 
            @if($startDate && $endDate)
                {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @else
                Semua Transaksi
            @endif
        </p>
        <p>Tanggal Cetak: {{ $generatedAt->format('d/m/Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <table>
            <tr>
                <td><strong>Total Transaksi:</strong> {{ $totalBookings }}</td>
                <td><strong>Total Pendapatan:</strong> Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                <td><strong>Menunggu:</strong> {{ $pendingCount ?? 0 }}</td>
                <td><strong>Diverifikasi:</strong> {{ $verifiedCount ?? 0 }}</td>
                <td><strong>Selesai:</strong> {{ $doneCount ?? 0 }}</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total</th>
                <th>Metode</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $transaction)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $transaction->user->name ?? '-' }}</td>
                    <td>{{ $transaction->field->field_name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($transaction->booking_date)->format('d/m/Y') }}</td>
                    <td>{{ $transaction->start_time }} - {{ $transaction->end_time }}</td>
                    <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                    <td>
                        @if($transaction->payment)
                            {{ strtoupper($transaction->payment->payment_method ?? '-') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="status-{{ $transaction->status }}">
                        @php
                            $statusLabels = ['pending' => 'Menunggu', 'verified' => 'Diverifikasi', 'process' => 'Diproses', 'done' => 'Selesai', 'failed' => 'Gagal', 'rejected' => 'Ditolak'];
                        @endphp
                        {{ $statusLabels[$transaction->status] ?? $transaction->status }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Sport Center - Laporan dibuat secara otomatis oleh sistem
    </div>
</body>
</html>
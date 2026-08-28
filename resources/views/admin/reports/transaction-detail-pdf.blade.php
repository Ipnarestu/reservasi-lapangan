<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - Sport Center</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #2e7d32;
            padding-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            color: #2e7d32;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 12px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e9ecef;
        }
        .info-table .label {
            font-weight: bold;
            width: 150px;
            color: #333;
        }
        .info-table .value {
            color: #555;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
        }
        .status-pending { background: #ffc107; color: #000; }
        .status-verified { background: #0dcaf0; color: #000; }
        .status-process { background: #0d6efd; color: #fff; }
        .status-done { background: #198754; color: #fff; }
        .status-failed { background: #dc3545; color: #fff; }
        .status-rejected { background: #dc3545; color: #fff; }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #e9ecef;
            padding-top: 15px;
        }
        .total-box {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-top: 15px;
        }
        .total-box .amount {
            font-size: 18px;
            font-weight: bold;
            color: #2e7d32;
        }
        .payment-method {
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
            font-weight: bold;
        }
        .payment-qris { background: #0dcaf0; color: #000; }
        .payment-cash { background: #ffc107; color: #000; }
    </style>
</head>
<body>
    <div class="header">
        <h2>🏸 SPORT CENTER</h2>
        <p>Jl. Olahraga No. 123, Kota Sport</p>
        <p><strong>DETAIL TRANSAKSI</strong></p>
        <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">ID Transaksi</td>
            <td class="value">#{{ $transaction->id }}</td>
        </tr>
        <tr>
            <td class="label">User</td>
            <td class="value">{{ $transaction->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Email</td>
            <td class="value">{{ $transaction->user->email ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Lapangan</td>
            <td class="value">{{ $transaction->field->field_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tipe Lapangan</td>
            <td class="value">{{ $transaction->field->fieldType->field_type_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Booking</td>
            <td class="value">{{ \Carbon\Carbon::parse($transaction->booking_date)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Jam</td>
            <td class="value">{{ $transaction->start_time }} - {{ $transaction->end_time }}</td>
        </tr>
        <tr>
            <td class="label">Durasi</td>
            <td class="value">{{ $transaction->duration_hours }} jam</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td class="value">
                @php
                    $statusLabels = [
                        'pending' => 'Menunggu',
                        'verified' => 'Diverifikasi',
                        'process' => 'Diproses',
                        'done' => 'Selesai',
                        'failed' => 'Gagal',
                        'rejected' => 'Ditolak'
                    ];
                @endphp
                <span class="status-badge status-{{ $transaction->status }}">
                    {{ $statusLabels[$transaction->status] ?? $transaction->status }}
                </span>
            </td>
        </tr>
        <tr>
            <td class="label">Total Harga</td>
            <td class="value"><strong>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td class="label">Metode Pembayaran</td>
            <td class="value">
                @if($transaction->payment)
                    @if($transaction->payment->payment_method == 'qris')
                        <span class="payment-method payment-qris">QRIS</span>
                    @elseif($transaction->payment->payment_method == 'cash')
                        <span class="payment-method payment-cash">Cash</span>
                    @else
                        {{ $transaction->payment->payment_method }}
                    @endif
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">Status Pembayaran</td>
            <td class="value">
                @if($transaction->payment)
                    @if($transaction->payment->status == 'pending')
                        <span class="status-badge status-pending">Menunggu</span>
                    @elseif($transaction->payment->status == 'verified')
                        <span class="status-badge status-done">Diverifikasi</span>
                    @elseif($transaction->payment->status == 'rejected')
                        <span class="status-badge status-rejected">Ditolak</span>
                    @else
                        {{ $transaction->payment->status }}
                    @endif
                @else
                    -
                @endif
            </td>
        </tr>
        @if($transaction->player)
            <tr>
                <td class="label">Nama Pemain</td>
                <td class="value">{{ $transaction->player->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">No. Telepon Pemain</td>
                <td class="value">{{ $transaction->player->phone ?? '-' }}</td>
            </tr>
        @endif
        <tr>
            <td class="label">Dibuat Pada</td>
            <td class="value">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</td>
        </tr>
        <tr>
            <td class="label">Diperbarui Pada</td>
            <td class="value">{{ $transaction->updated_at->format('d/m/Y H:i:s') }}</td>
        </tr>
    </table>

    <div class="total-box">
        <div>Total Pembayaran</div>
        <div class="amount">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</div>
        <div style="font-size: 10px; color: #666; margin-top: 5px;">
            {{ $transaction->duration_hours }} jam @ Rp {{ number_format($transaction->field->fieldType->price ?? 0, 0, ',', '.') }}/jam
        </div>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Sport Center - Dokumen ini dibuat secara otomatis oleh sistem
    </div>
</body>
</html>
@extends('layouts.admin')

@section('title', 'Detail Transaksi')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.transactions') }}" class="btn btn-outline-secondary me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h4><i class="fas fa-receipt text-success me-2"></i>Detail Transaksi #{{ $transaction->id }}</h4>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Transaksi</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>ID Transaksi</th>
                        <td>#{{ $transaction->id }}</td>
                    </tr>
                    <tr>
                        <th>User</th>
                        <td>{{ $transaction->user->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $transaction->user->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Lapangan</th>
                        <td>{{ $transaction->field->field_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tipe Lapangan</th>
                        <td>{{ $transaction->field->fieldType->field_type_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Booking</th>
                        <td>{{ \Carbon\Carbon::parse($transaction->booking_date)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Jam</th>
                        <td>{{ $transaction->start_time }} - {{ $transaction->end_time }}</td>
                    </tr>
                    <tr>
                        <th>Durasi</th>
                        <td>{{ $transaction->duration_hours }} jam</td>
                    </tr>
                    <tr>
                        <th>Total Harga</th>
                        <td><strong>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Metode Pembayaran</th>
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
                    </tr>
                    <tr>
                        <th>Status</th>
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
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    @if($transaction->player)
                    <tr>
                        <th>Nama Pemain</th>
                        <td>{{ $transaction->player->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. Telepon Pemain</th>
                        <td>{{ $transaction->player->phone ?? '-' }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <!-- Update Status -->
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Update Status</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.transactions.status', $transaction->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                            <option value="verified" {{ $transaction->status == 'verified' ? 'selected' : '' }}>Diverifikasi</option>
                            <option value="process" {{ $transaction->status == 'process' ? 'selected' : '' }}>Diproses</option>
                            <option value="done" {{ $transaction->status == 'done' ? 'selected' : '' }}>Selesai</option>
                            <option value="failed" {{ $transaction->status == 'failed' ? 'selected' : '' }}>Gagal</option>
                            <option value="rejected" {{ $transaction->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Informasi Pembayaran & Verifikasi -->
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Verifikasi Pembayaran</h5>
            </div>
            <div class="card-body">
                @if($transaction->payment)
                    <table class="table table-borderless">
                        <tr>
                            <th>Metode</th>
                            <td>
                                @if($transaction->payment->payment_method == 'qris')
                                    <span class="badge bg-info">QRIS</span>
                                @else
                                    <span class="badge bg-warning">Cash</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status Pembayaran</th>
                            <td>
                                @if($transaction->payment->status == 'pending')
                                    <span class="badge bg-warning">Menunggu Verifikasi</span>
                                @elseif($transaction->payment->status == 'verified')
                                    <span class="badge bg-success">Diverifikasi</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @if($transaction->payment->bukti)
                            <tr>
                                <th>Bukti Pembayaran</th>
                                <td>
                                    <a href="{{ asset('images/bukti/' . $transaction->payment->bukti) }}" 
                                       target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fas fa-image me-1"></i>Lihat Bukti
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Aksi Verifikasi</th>
                                <td>
                                    @if($transaction->payment->status == 'pending' && $transaction->status == 'pending')
                                        <form action="{{ route('admin.transactions.confirm', $transaction->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-sm" 
                                                    onclick="return confirm('Verifikasi pembayaran ini?')">
                                                <i class="fas fa-check me-1"></i>Verifikasi
                                            </button>
                                        </form>
                                        
                                        <form action="{{ route('admin.transactions.status', $transaction->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Tolak pembayaran ini?')">
                                                <i class="fas fa-times me-1"></i>Tolak
                                            </button>
                                        </form>
                                    @elseif($transaction->payment->status == 'verified')
                                        <span class="text-success"><i class="fas fa-check-circle me-1"></i>Sudah Diverifikasi</span>
                                    @else
                                        <span class="text-danger"><i class="fas fa-times-circle me-1"></i>Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @else
                            <tr>
                                <th>Bukti Pembayaran</th>
                                <td>
                                    <span class="text-muted">Belum ada bukti diupload</span>
                                    @if($transaction->payment->payment_method == 'cash')
                                        <br>
                                        <span class="badge bg-warning">Pembayaran Cash - Verifikasi manual saat check-in</span>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    </table>
                @else
                    <p class="text-muted">Belum ada data pembayaran</p>
                @endif
            </div>
        </div>

        <!-- Tombol Checkout -->
        @if($transaction->status == 'verified' || $transaction->status == 'process')
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-check-double me-2"></i>Check-out</h5>
                </div>
                <div class="card-body">
                    <p>Lakukan check-out untuk menyelesaikan transaksi ini.</p>
                    <form action="{{ route('admin.transactions.checkout', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success w-100" 
                                onclick="return confirm('Yakin ingin melakukan check-out untuk transaksi ini?')">
                            <i class="fas fa-check-double me-2"></i>Check-out Sekarang
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
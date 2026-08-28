<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = Transaction::with(['user', 'field.fieldType', 'payment']);
        
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('booking_date', [$this->startDate, $this->endDate]);
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'User',
            'Email',
            'Lapangan',
            'Tipe Lapangan',
            'Tanggal Booking',
            'Jam Mulai',
            'Jam Selesai',
            'Durasi (Jam)',
            'Total Harga',
            'Metode Pembayaran',
            'Status',
            'Dibuat Pada'
        ];
    }

    public function map($transaction): array
    {
        $statusLabels = [
            'pending' => 'Menunggu',
            'verified' => 'Diverifikasi',
            'process' => 'Diproses',
            'done' => 'Selesai',
            'failed' => 'Gagal',
            'rejected' => 'Ditolak'
        ];

        return [
            $transaction->id,
            $transaction->user->name ?? '-',
            $transaction->user->email ?? '-',
            $transaction->field->field_name ?? '-',
            $transaction->field->fieldType->field_type_name ?? '-',
            \Carbon\Carbon::parse($transaction->booking_date)->format('d/m/Y'),
            $transaction->start_time,
            $transaction->end_time,
            $transaction->duration_hours,
            $transaction->total_price,
            $transaction->payment->payment_method ?? '-',
            $statusLabels[$transaction->status] ?? $transaction->status,
            $transaction->created_at->format('d/m/Y H:i:s')
        ];
    }
}
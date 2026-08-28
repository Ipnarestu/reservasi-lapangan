<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'log',
        'executor_id',
    ];

    /**
     * Get the transaction that owns the log.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id', 'id');
    }

    /**
     * Get the executor (user) that created the log.
     */
    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id', 'id');
    }

    /**
     * Get the executor name.
     */
    public function getExecutorNameAttribute()
    {
        return $this->executor ? $this->executor->name : 'System';
    }

    /**
     * Get formatted log message.
     */
    public function getFormattedLogAttribute()
    {
        // Parse log format: YmdHis_action
        $parts = explode('_', $this->log);
        $date = isset($parts[0]) ? substr($parts[0], 0, 8) : '';
        $time = isset($parts[0]) ? substr($parts[0], 8) : '';
        $action = isset($parts[1]) ? implode('_', array_slice($parts, 1)) : '';

        $formattedDate = $date ? date('d/m/Y', strtotime($date)) : '';
        $formattedTime = $time ? date('H:i:s', strtotime($time)) : '';

        $actionLabels = [
            'customer_create_booking' => 'Customer membuat booking',
            'customer_upload_proof' => 'Customer upload bukti pembayaran',
            'customer_cancel_booking' => 'Customer membatalkan booking',
            'receptionist_toProcess_order' => 'Resepsionis memproses order',
            'receptionist_verify_order' => 'Resepsionis memverifikasi order',
            'receptionist_fail_order' => 'Resepsionis menggagalkan order',
            'receptionist_reject_order' => 'Resepsionis menolak order',
            'receptionist_checkin' => 'Resepsionis melakukan check-in',
            'receptionist_input_player_data' => 'Resepsionis input data pemain',
            'receptionist_checkout' => 'Resepsionis melakukan check-out',
            'customer_pay_transaction' => 'Customer membayar transaksi',
        ];

        $actionLabel = $actionLabels[$action] ?? $action;

        return [
            'date' => $formattedDate,
            'time' => $formattedTime,
            'action' => $actionLabel,
            'full' => $formattedDate . ' ' . $formattedTime . ' - ' . $actionLabel,
        ];
    }
}
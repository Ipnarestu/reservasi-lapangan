<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'field_id',
        'booking_date',
        'duration_hours',
        'end_time',
        'status', // pending, verified, process, done, failed, rejected
        'total_price',
        'start_time'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function player()
    {
        return $this->belongsTo(Player::class, 'id', 'transaction_id');
    }

    public function field()
    {
        return $this->belongsTo(Field::class, 'field_id', 'id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'id', 'transaction_id');
    }

    public function getDurationInHours()
    {
        return $this->duration_hours;
    }

    public function getTotalPrice()
    {
        return $this->field->fieldType->price * $this->duration_hours;
    }
}
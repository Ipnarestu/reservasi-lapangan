<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'field_type_id',
        'field_name',
        'status', // a=available, b=booked, m=maintenance
    ];

    public function fieldType()
    {
        return $this->belongsTo(FieldType::class, 'field_type_id', 'id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'field_id', 'id');
    }

    public function isAvailable()
    {
        return $this->status === 'a';
    }
}
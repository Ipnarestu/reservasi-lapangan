<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenueFacility extends Model
{
    use HasFactory;
    
    protected $table = 'venue_facilities';
    
    protected $fillable = [
        'facility_name',
        'detail',
        'icon',
        'image',  // Pastikan ada
        'is_available'
    ];
}
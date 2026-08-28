<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldType extends Model
{
    use HasFactory;
    
    protected $table = 'field_types';
    
    protected $fillable = [
        'field_type_name',
        'foto',
        'price',
        'facilities',
        'information',
        'field_size',
        'sport_type'
    ];

    public function fields()
    {
        return $this->hasMany(Field::class, 'field_type_id', 'id');
    }

    public function getAvailableFields()
    {
        return $this->hasMany(Field::class, 'field_type_id', 'id')
                    ->where('status', 'a');
    }
}
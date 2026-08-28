<?php

namespace Database\Seeders;

use App\Models\Field;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FieldSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Field::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $fields = [
            // Futsal (field_type_id = 1)
            ['field_type_id' => 1, 'field_name' => 'Futsal A1', 'status' => 'a'],
            ['field_type_id' => 1, 'field_name' => 'Futsal A2', 'status' => 'a'],
            ['field_type_id' => 1, 'field_name' => 'Futsal A3', 'status' => 'a'],
            
            // Padel (field_type_id = 2)
            ['field_type_id' => 2, 'field_name' => 'Padel B1', 'status' => 'a'],
            ['field_type_id' => 2, 'field_name' => 'Padel B2', 'status' => 'a'],
            
            // Badminton (field_type_id = 3)
            ['field_type_id' => 3, 'field_name' => 'Badminton C1', 'status' => 'a'],
            ['field_type_id' => 3, 'field_name' => 'Badminton C2', 'status' => 'a'],
            ['field_type_id' => 3, 'field_name' => 'Badminton C3', 'status' => 'a'],
            
            // Tenis (field_type_id = 4)
           ['field_type_id' => 4, 'field_name' => 'Tenis D1', 'status' => 'a'],
            ['field_type_id' => 4, 'field_name' => 'Tenis D2', 'status' => 'a'],
        ];

         [
                'field_type_name' => 'Lapangan Tenis',
                'price' => 180000,
                'facilities' => 'Net, Raket, Bola Tenis, Lantai Keras',
                'information' => 'Lapangan tenis standar ukuran 23.77x8.23 meter. Dilengkapi dengan net berkualitas dan permukaan keras yang nyaman.',
                'foto' => 'Tenis.jpeg',  // Nama file sesuai dengan yang diupload
                'field_size' => '23.77x8.23 meter',
                'sport_type' => 'Tenis'
            ];


        foreach ($fields as $field) {
            Field::create($field);
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\FieldType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FieldTypeSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        FieldType::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $fieldTypes = [
            [
                'field_type_name' => 'Lapangan Futsal',
                'price' => 150000,
                'facilities' => 'Lampu, Jaring, Bola, Lantai Sintetis',
                'information' => 'Lapangan futsal standar ukuran 25x15 meter dengan lantai sintetis berkualitas tinggi. Cocok untuk latihan dan pertandingan santai.',
                'foto' => 'Futsal.jpeg',  // Nama file sesuai dengan yang diupload
                'field_size' => '25x15 meter',
                'sport_type' => 'Futsal'
            ],
            [
                'field_type_name' => 'Lapangan Padel',
                'price' => 200000,
                'facilities' => 'Lampu, Jaring, Raket, Bola Padel',
                'information' => 'Lapangan padel dengan ukuran 20x10 meter. Dilengkapi dengan dinding kaca dan pencahayaan yang baik.',
                'foto' => 'Padel.jpeg',  // Nama file sesuai dengan yang diupload
                'field_size' => '20x10 meter',
                'sport_type' => 'Padel'
            ],
            [
                'field_type_name' => 'Lapangan Badminton',
                'price' => 100000,
                'facilities' => 'Net, Raket, Shuttlecock, Lantai Kayu',
                'information' => 'Lapangan badminton standar ukuran 13.4x6.1 meter. Dilengkapi dengan net berkualitas dan pencahayaan yang baik.',
                'foto' => 'Badminton.jpeg',  // Nama file sesuai dengan yang diupload
                'field_size' => '13.4x6.1 meter',
                'sport_type' => 'Badminton'
            ],

             [
                'field_type_name' => 'Lapangan Tenis',
                'price' => 180000,
                'facilities' => 'Net, Raket, Bola Tenis, Lantai Keras',
                'information' => 'Lapangan tenis standar ukuran 23.77x8.23 meter. Dilengkapi dengan net berkualitas dan permukaan keras yang nyaman.',
                'foto' => 'Tenis.jpeg',  // Nama file sesuai dengan yang diupload
                'field_size' => '23.77x8.23 meter',
                'sport_type' => 'Tenis'
            ],
        ];

        foreach ($fieldTypes as $fieldType) {
            FieldType::create($fieldType);
        }
    }
}
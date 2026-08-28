<?php

namespace Database\Seeders;

use App\Models\VenueFacility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VenueFacilitySeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        VenueFacility::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $facilities = [
            [
                'facility_name' => 'Musholla / Masjid',
                'detail' => 'Musholla yang nyaman untuk ibadah, dilengkapi dengan tempat wudhu dan sajadah',
                'icon' => 'fa-mosque',
                'image' => 'Musholla.jpeg',  // Nama file sesuai dengan yang diupload
                'is_available' => true
            ],
            [
                'facility_name' => 'Kamar Mandi / Toilet',
                'detail' => 'Toilet bersih dengan air mengalir, dilengkapi dengan sabun dan hand sanitizer',
                'icon' => 'fa-toilet',
                'image' => 'Kamar Mandi.jpeg',  // Nama file sesuai dengan yang diupload
                'is_available' => true
            ],
            [
                'facility_name' => 'Kantin / Cafeteria',
                'detail' => 'Kantin dengan berbagai pilihan makanan dan minuman sehat untuk mengisi energi',
                'icon' => 'fa-utensils',
                'image' => 'Kantin.jpeg',  // Nama file sesuai dengan yang diupload
                'is_available' => true
            ],
            [
                'facility_name' => 'Area Parkir',
                'detail' => 'Area parkir yang luas dan aman untuk kendaraan roda dua dan roda empat',
                'icon' => 'fa-parking',
                'image' => 'Parkir.jpeg',  // Nama file sesuai dengan yang diupload
                'is_available' => true
            ],
        ];

        foreach ($facilities as $facility) {
            VenueFacility::create($facility);
        }
    }
}
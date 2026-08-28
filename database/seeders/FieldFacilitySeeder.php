<?php

namespace Database\Seeders;

use App\Models\FieldFacility;
use Illuminate\Database\Seeder;

class FieldFacilitySeeder extends Seeder
{
    public function run()
    {
        FieldFacility::truncate();
        
        $facilities = [
            ['facility_name' => 'Lampu', 'icon' => 'fa-lightbulb'],
            ['facility_name' => 'AC', 'icon' => 'fa-snowflake'],
            ['facility_name' => 'Ruang Ganti', 'icon' => 'fa-tshirt'],
            ['facility_name' => 'Toilet', 'icon' => 'fa-toilet'],
            ['facility_name' => 'Parkir', 'icon' => 'fa-parking'],
            ['facility_name' => 'WiFi', 'icon' => 'fa-wifi'],
            ['facility_name' => 'Kantin', 'icon' => 'fa-utensils'],
        ];

        foreach ($facilities as $facility) {
            FieldFacility::create($facility);
        }
    }
}
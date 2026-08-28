<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Nonaktifkan foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate users
        User::truncate();
        
        // Aktifkan kembali foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $users = [
            [
                'name' => 'Admin Sport',
                'email' => 'admin@sport.com',
                'phone' => '081234567890',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Receptionis Sport',
                'email' => 'receptionis@sport.com',
                'phone' => '081234567891',
                'password' => Hash::make('receptionis123'),
                'role' => 'resepsionis',
            ],
            [
                'name' => 'Customer 1',
                'email' => 'customer1@gmail.com',
                'phone' => '081234567892',
                'password' => Hash::make('customer123'),
                'role' => 'customer',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
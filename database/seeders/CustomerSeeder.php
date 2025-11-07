<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@gmail.com',
                'customer_name' => 'Admin',
                'password' => Hash::make('admin123'),
                'phone' => '081234567890',
                'account_type' => 'Perusahaan',
                'company_name' => 'PT. FallFor4',
                'role' => 'Admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'email' => 'internetcepat@gmail.com',
                'customer_name' => 'Internet Cepat Buat Apa',
                'password' => Hash::make('internetcepatbuatapa'),
                'phone' => '089876543210',
                'account_type' => 'Pribadi',
                'company_name' => null,
                'role' => 'User',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('customers')->insert($users);
    }
}

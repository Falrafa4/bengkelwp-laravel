<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Perbaikan',
                'image' => 'product-2.jpg',
                'description' => 'Jasa Perbaikan di Bengkel Wahyu Putra',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Produksi Baru',
                'image' => 'product-matras-2.jpg',
                'description' => 'Jasa Produksi Baru di Bengkel Wahyu Putra',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];

        DB::table('services')->insert($services);
    }
}
    
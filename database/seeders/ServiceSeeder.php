<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::insert([
            [
                'name' => 'Grooming Reguler & Spa',
                'type' => 'grooming',
                'description' => 'Layanan mandi, potong kuku, pembersihan telinga, dan perapian bulu per sesi jam.',
                'max_capacity' => 3, //maksimal hewan per jam
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Penitipan Hewan (Pet Hotel)',
                'type' => 'boarding',
                'description' => 'Layanan penginapan hewan per malam dengan pengawasan rutin',
                'max_capacity' => 10, //maksimal 10 hewan saja yang dititipkan
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

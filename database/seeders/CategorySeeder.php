<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['Komputer', 'Perangkat komputasi laboratorium'],
            ['Jaringan', 'Perangkat komunikasi dan jaringan'],
            ['Elektronik', 'Perangkat pendukung dan alat ukur'],
        ];

        foreach ($daftar as [$nama, $keterangan]) {
            Category::firstOrCreate(
                ['name' => $nama],
                ['description' => $keterangan]
            );
        }
    }
}

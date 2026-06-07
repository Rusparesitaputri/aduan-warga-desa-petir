<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Infrastruktur'],
            ['name' => 'Lingkungan'],
            ['name' => 'Kesehatan'],
            ['name' => 'Keamanan'],
        ];

        foreach ($data as $item) {
            Category::create($item);
        }
    }
}
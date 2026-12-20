<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Peralatan elektronik',
            ],
            [
                'name' => 'Furniture',
                'description' => 'Peralatan dan perlengkapan ruangan',
            ],
            [
                'name' => 'Alat Tulis',
                'description' => 'Perlengkapan alat tulis kantor',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}

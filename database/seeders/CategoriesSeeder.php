<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Umum',
                'description' => 'Pertanyaan pengetahuan umum',
                'color' => '#007bff'
            ],
            [
                'name' => 'Teknologi',
                'description' => 'Seputar teknologi dan programming',
                'color' => '#28a745'
            ],
            [
                'name' => 'Sejarah',
                'description' => 'Sejarah Indonesia dan dunia',
                'color' => '#dc3545'
            ],
            [
                'name' => 'Olahraga',
                'description' => 'Seputar dunia olahraga',
                'color' => '#ffc107'
            ],
            [
                'name' => 'Entertainment',
                'description' => 'Film, musik, dan hiburan',
                'color' => '#6f42c1'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
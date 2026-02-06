<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News\ArticleCategory;
use Illuminate\Support\Str;

class ArticleCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Digiyok Event', 'is_active' => 1],
            ['name' => 'UMKM', 'is_active' => 1],
            ['name' => 'SEKOLAH', 'is_active' => 1],
            ['name' => 'Tech Updates', 'is_active' => 1],
            ['name' => 'Website', 'is_active' => 1],
            ['name' => 'Digital Marketing', 'is_active' => 1],
            ['name' => 'Green IT', 'is_active' => 1],
        ];

        foreach ($categories as $category) {
            ArticleCategory::firstOrCreate(
                ['name' => $category['name']],
                [
                    'slug' => Str::slug($category['name']),
                    'is_active' => $category['is_active']
                ]
            );
        }

        $this->command->info('Article categories seeded successfully!');
    }
}

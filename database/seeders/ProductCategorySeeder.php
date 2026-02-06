<?php

namespace Database\Seeders;

use App\Models\Sales\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Ready Products',
                'description' => 'Off-the-shelf software products ready for deployment',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Customizable Software',
                'description' => 'Software solutions that can be customized for clients',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'SaaS Solutions',
                'description' => 'Cloud-based Software as a Service solutions',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Add-ons & Extensions',
                'description' => 'Add-on modules and extensions for existing products',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('tm_product_categories')->insert($categories);
    }
}

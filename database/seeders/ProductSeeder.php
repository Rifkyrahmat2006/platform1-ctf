<?php

namespace Database\Seeders;

use App\Models\Sales\Product;
use App\Models\Sales\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'product_code' => 'ECS-PRO-001',
                'name' => 'E-Commerce Store Builder',
                'slug' => 'ecommerce-store-builder',
                'description' => 'Complete e-commerce platform with advanced features including inventory management, payment processing, and analytics dashboard.',
                'category_id' => 1, // Ready Products
                'brand_id' => 1, // DigiYok
                'version_label' => '1.0.0',
                'technology_stack' => json_encode(['PHP', 'Laravel', 'Vue.js', 'MySQL']),
                'dependencies' => json_encode(['Composer', 'Node.js', 'Redis']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_code' => 'MCA-001',
                'name' => 'Mobile CRM App',
                'slug' => 'mobile-crm-app',
                'description' => 'Customer relationship management mobile application with offline sync capabilities and real-time notifications.',
                'category_id' => 2, // Customizable Software
                'brand_id' => 1, // DigiYok
                'version_label' => '2.1.0',
                'technology_stack' => json_encode(['React Native', 'Node.js', 'MongoDB']),
                'dependencies' => json_encode(['Expo', 'Firebase']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_code' => 'DAS-001',
                'name' => 'Data Analytics Suite',
                'slug' => 'data-analytics-suite',
                'description' => 'Comprehensive data analytics platform for small to medium businesses with advanced reporting, machine learning capabilities, and real-time insights.',
                'category_id' => 3, // SaaS Solutions
                'brand_id' => 2, // TechForge
                'version_label' => '3.0.0',
                'technology_stack' => json_encode(['Python', 'Django', 'React', 'PostgreSQL']),
                'dependencies' => json_encode(['Docker', 'Redis', 'Elasticsearch']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_code' => 'AGM-001',
                'name' => 'API Gateway Manager',
                'slug' => 'api-gateway-manager',
                'description' => 'Enterprise-grade API gateway with rate limiting, authentication, monitoring, and analytics capabilities.',
                'category_id' => 3, // SaaS Solutions
                'brand_id' => 3, // CloudFlow
                'version_label' => '1.5.0',
                'technology_stack' => json_encode(['Go', 'Redis', 'PostgreSQL', 'Docker']),
                'dependencies' => json_encode(['Docker', 'Kubernetes', 'Helm']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_code' => 'TMP-001',
                'name' => 'Task Management Pro',
                'slug' => 'task-management-pro',
                'description' => 'Advanced task and project management tool with team collaboration, time tracking, and productivity analytics.',
                'category_id' => 1, // Ready Products
                'brand_id' => 4, // DevSuite
                'version_label' => '4.2.0',
                'technology_stack' => json_encode(['Vue.js', 'Laravel', 'MySQL', 'Redis']),
                'dependencies' => json_encode(['Composer', 'Node.js', 'Redis']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('tm_products')->insert($products);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalesOrderSeeder extends Seeder
{
    public function run()
    {
        $salesOrders = [
            [
                'order_number' => 'ORD-2024-001',
                'product_license_id' => 1,
                'customer_id' => null,
                'customer_name' => 'John Doe',
                'customer_email' => 'john.doe@example.com',
                'customer_phone' => '+1234567890',
                'customer_company' => 'Tech Solutions Inc.',
                'customer_address' => '123 Business St, Tech City, TC 12345',
                'status' => 'completed',
                'subtotal' => 299.99,
                'discount_amount' => 0.00,
                'tax_amount' => 29.99,
                'total_amount' => 329.98,
                'notes' => 'First-time customer, priority support included.',
                'activated_at' => now()->subDays(25),
                'completed_at' => now()->subDays(29),
                'created_at' => now()->subDays(30),
                'updated_at' => now()->subDays(29),
            ],
            [
                'order_number' => 'ORD-2024-002',
                'product_license_id' => 3,
                'customer_id' => null,
                'customer_name' => 'Jane Smith',
                'customer_email' => 'jane.smith@business.com',
                'customer_phone' => '+1987654321',
                'customer_company' => 'Business Pro LLC',
                'customer_address' => '456 Enterprise Ave, Business City, BC 54321',
                'status' => 'completed',
                'subtotal' => 299.99,
                'discount_amount' => 50.00,
                'tax_amount' => 25.00,
                'total_amount' => 274.99,
                'notes' => 'Applied discount code NEW20 for 20% off.',
                'activated_at' => now()->subDays(10),
                'completed_at' => now()->subDays(14),
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(14),
            ],
            [
                'order_number' => 'ORD-2024-003',
                'product_license_id' => 7,
                'customer_id' => null,
                'customer_name' => 'Mike Johnson',
                'customer_email' => 'mike.johnson@startup.co',
                'customer_phone' => '+1122334455',
                'customer_company' => 'Startup Innovations',
                'customer_address' => '789 Innovation Blvd, Startup Valley, SV 98765',
                'status' => 'running',
                'subtotal' => 999.99,
                'discount_amount' => 0.00,
                'tax_amount' => 99.99,
                'total_amount' => 1099.98,
                'notes' => 'Enterprise customer, requires custom setup.',
                'completed_at' => null,
                'activated_at' => now()->subDays(3),
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(2),
            ],
            [
                'order_number' => 'ORD-2024-004',
                'product_license_id' => 5,
                'customer_id' => null,
                'customer_name' => 'Sarah Wilson',
                'customer_email' => 'sarah.wilson@freelance.com',
                'customer_phone' => '+1555666777',
                'customer_company' => null,
                'customer_address' => '321 Freelancer St, Remote City, RC 11111',
                'status' => 'pending',
                'subtotal' => 199.99,
                'discount_amount' => 0.00,
                'tax_amount' => 19.99,
                'total_amount' => 219.98,
                'notes' => 'Freelancer license, standard terms apply.',
                'completed_at' => null,
                'activated_at' => now()->subDays(1),
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDay(),
            ]
        ];

        DB::table('tm_sales_orders')->insert($salesOrders);
    }
}
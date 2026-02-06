<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductLicenseSeeder extends Seeder
{
    public function run()
    {
        $productLicenses = [
            // E-Commerce Solution Pro licenses
            [
                'product_id' => 1,
                'license_type_id' => 1, // Lifetime
                'price' => 299.99,
                'trial_duration' => null,
                'discount' => null,
                'seat_limit' => 1,
                'usage_limit' => null,
                'terms_and_conditions' => 'Standard license terms for single user lifetime access.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 1,
                'license_type_id' => 4, // Trial
                'price' => null,
                'trial_duration' => 14,
                'discount' => null,
                'seat_limit' => 1,
                'usage_limit' => null,
                'terms_and_conditions' => '14-day free trial with full features access.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Mobile CRM App licenses
            [
                'product_id' => 2,
                'license_type_id' => 2, // Monthly Subscription
                'price' => 29.99,
                'trial_duration' => null,
                'discount' => null,
                'seat_limit' => 5,
                'usage_limit' => null,
                'terms_and_conditions' => 'Monthly subscription for up to 5 users.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 2,
                'license_type_id' => 3, // Yearly Subscription
                'price' => 299.99,
                'trial_duration' => null,
                'discount' => 16.67,
                'seat_limit' => 5,
                'usage_limit' => null,
                'terms_and_conditions' => 'Annual subscription with 2 months free.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Desktop Accounting Suite licenses
            [
                'product_id' => 3,
                'license_type_id' => 1, // Lifetime
                'price' => 199.99,
                'trial_duration' => null,
                'discount' => null,
                'seat_limit' => 3,
                'usage_limit' => null,
                'terms_and_conditions' => 'Lifetime license for up to 3 computers.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 3,
                'license_type_id' => 4, // Trial
                'price' => null,
                'trial_duration' => 30,
                'discount' => null,
                'seat_limit' => 1,
                'usage_limit' => null,
                'terms_and_conditions' => '30-day free trial with limited features.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // API Gateway Manager licenses
            [
                'product_id' => 4,
                'license_type_id' => 3, // Yearly Subscription
                'price' => 999.99,
                'trial_duration' => null,
                'discount' => null,
                'seat_limit' => null,
                'usage_limit' => 10000, // API calls per month
                'terms_and_conditions' => 'Enterprise license with 10,000 API calls per month.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Security Audit Tool licenses
            [
                'product_id' => 5,
                'license_type_id' => 1, // Lifetime
                'price' => 399.99,
                'trial_duration' => null,
                'discount' => null,
                'seat_limit' => 1,
                'usage_limit' => null,
                'terms_and_conditions' => 'Professional security audit tool license.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 5,
                'license_type_id' => 5, // Freemium
                'price' => null,
                'trial_duration' => null,
                'discount' => null,
                'seat_limit' => 1,
                'usage_limit' => 10, // 10 scans per month
                'terms_and_conditions' => 'Free version with basic security scanning features.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('tm_product_licenses')->insert($productLicenses);
    }
}
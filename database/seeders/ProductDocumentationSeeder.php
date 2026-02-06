<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductDocumentationSeeder extends Seeder
{
    public function run()
    {
        $documentation = [
            // Documentation for E-Commerce Store Builder
            [
                'product_id' => 1,
                'title' => 'E-Commerce Store Builder - Quick Start Guide',
                'slug' => 'ecommerce-quick-start-guide',
                'description' => 'Getting started guide for E-Commerce Store Builder with installation requirements and setup instructions.',
                'document_type' => 'pdf',
                'file_path' => '/docs/ecommerce/quick-start.pdf',
                'file_name' => 'ecommerce-quick-start.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 2048576, // 2MB
                'is_published' => true,
                'created_at' => now()->subDays(30),
                'updated_at' => now()->subDays(15),
            ],
            [
                'product_id' => 1,
                'title' => 'E-Commerce Store Builder - API Reference',
                'slug' => 'ecommerce-api-reference',
                'description' => 'Complete API reference for integrating with external systems and authentication.',
                'document_type' => 'pdf',
                'file_path' => '/docs/ecommerce/api-reference.pdf',
                'file_name' => 'ecommerce-api-reference.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 1572864, // 1.5MB
                'is_published' => false,
                'created_at' => now()->subDays(25),
                'updated_at' => now()->subDays(10),
            ],
            // Documentation for Mobile CRM App
            [
                'product_id' => 2,
                'title' => 'Mobile CRM - User Manual',
                'slug' => 'mobile-crm-user-manual',
                'description' => 'Comprehensive user manual covering all Mobile CRM application features and functionality.',
                'document_type' => 'docx',
                'file_path' => '/docs/mobile-crm/user-manual.docx',
                'file_name' => 'mobile-crm-user-manual.docx',
                'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'file_size' => 3145728, // 3MB
                'is_published' => true,
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(5),
            ],
            [
                'product_id' => 2,
                'title' => 'Mobile CRM - Configuration Guide',
                'slug' => 'mobile-crm-configuration-guide',
                'description' => 'Step-by-step configuration guide for optimal Mobile CRM performance.',
                'document_type' => 'pdf',
                'file_path' => '/docs/mobile-crm/configuration.pdf',
                'file_name' => 'mobile-crm-configuration.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 2097152, // 2MB
                'is_published' => false,
                'created_at' => now()->subDays(18),
                'updated_at' => now()->subDays(3),
            ],
            // Documentation for Data Analytics Suite
            [
                'product_id' => 3,
                'title' => 'Data Analytics Suite - Installation Guide',
                'slug' => 'data-analytics-installation-guide',
                'description' => 'Complete installation instructions and system requirements for Data Analytics Suite.',
                'document_type' => 'docx',
                'file_path' => '/docs/analytics/installation.docx',
                'file_name' => 'data-analytics-installation.docx',
                'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'file_size' => 2621440, // 2.5MB
                'is_published' => true,
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(8),
            ],
            [
                'product_id' => 4,
                'title' => 'API Gateway Manager - Quick Deploy',
                'slug' => 'api-gateway-quick-deploy',
                'description' => 'Quick deployment guide for API Gateway Manager with Kubernetes setup.',
                'document_type' => 'pdf',
                'file_path' => '/docs/api-gateway/quick-deploy.pdf',
                'file_name' => 'api-gateway-quick-deploy.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 1048576, // 1MB
                'is_published' => true,
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(1),
            ],
            // Documentation for Task Management Pro
            [
                'product_id' => 5,
                'title' => 'Task Management Pro - Team Collaboration',
                'slug' => 'task-management-team-collaboration',
                'description' => 'Team collaboration features and productivity enhancement guide.',
                'document_type' => 'pdf',
                'file_path' => '/docs/task-mgmt/collaboration.pdf',
                'file_name' => 'task-management-collaboration.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 1835008, // 1.75MB
                'is_published' => true,
                'created_at' => now()->subDays(8),
                'updated_at' => now(),
            ]
        ];

        DB::table('tm_product_documentation')->insert($documentation);
    }
}
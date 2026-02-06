<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectPositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            [
                'name' => 'Project Director',
                'code' => 'PD',
                'description' => 'Direktur Proyek - Bertanggung jawab atas keseluruhan proyek',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Project Manager',
                'code' => 'PM',
                'description' => 'Manajer Proyek - Mengelola operasional harian proyek',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Technical Lead',
                'code' => 'TL',
                'description' => 'Pemimpin Teknis - Bertanggung jawab atas aspek teknis proyek',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Quality Assurance',
                'code' => 'QA',
                'description' => 'Quality Assurance - Memastikan kualitas deliverable proyek',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('crm_project_positions')->insert($positions);
    }
}
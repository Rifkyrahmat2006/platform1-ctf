<?php

namespace Database\Seeders;

use App\Modules\Internship\Models\InternshipReason;
use Illuminate\Database\Seeder;

class InternshipReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reasons = [
            [
                'icon' => 'fas fa-chalkboard-teacher',
                'title' => 'Mentoring Profesional',
                'description' => 'Dibimbing langsung oleh praktisi berpengalaman di bidangnya',
                'is_active' => true,
            ],
            [
                'icon' => 'fas fa-project-diagram',
                'title' => 'Proyek Nyata',
                'description' => 'Terlibat dalam proyek digital yang sesungguhnya dan menantang',
                'is_active' => true,
            ],
            [
                'icon' => 'fas fa-certificate',
                'title' => 'Sertifikat Resmi',
                'description' => 'Dapatkan sertifikat yang diakui sebagai portofolio Anda',
                'is_active' => true,
            ],
            [
                'icon' => 'fas fa-users',
                'title' => 'Networking',
                'description' => 'Bangun jaringan dengan profesional dan sesama peserta magang',
                'is_active' => true,
            ],
        ];

        foreach ($reasons as $reason) {
            InternshipReason::create($reason);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\CRM\Service;
use Illuminate\Database\Seeder;

class CRMServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['name' => 'Social Media', 'service_number' => '110'],
            ['name' => 'System Information', 'service_number' => '220'],
            ['name' => 'Website', 'service_number' => '330'],
            ['name' => 'Marketing', 'service_number' => '440'],
            ['name' => 'Multiple', 'service_number' => '550'],
            ['name' => 'Digital Production', 'service_number' => '660'],
            ['name' => 'Event', 'service_number' => '770'],
            ['name' => 'Data Science', 'service_number' => '880'],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['service_number' => $service['service_number']],
                [
                    'name' => $service['name'],
                    'is_active' => true,
                    'created_by' => 1,
                    'updated_by' => 1,
                ]
            );
        }
    }
}
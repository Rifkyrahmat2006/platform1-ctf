<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DigitalMarketing\ContentPlan;

class ContentPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 25 content plans using factory
        ContentPlan::factory()->count(25)->create();

        $this->command->info('25 Content Plans created successfully!');
    }
}

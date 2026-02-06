<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DigitalMarketing\Brand;
use App\Models\DigitalMarketing\Channel;
use App\Models\DigitalMarketing\ContentType;
use App\Models\DigitalMarketing\ContentPillar;
use App\Models\DigitalMarketing\ContentStatus;

class DigitalMarketingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Channels (Platform)
        $channels = [
            ['name' => 'Instagram', 'icon' => 'mdi mdi-instagram', 'color' => '#E4405F'],
            ['name' => 'Meta Ads', 'icon' => 'mdi mdi-facebook', 'color' => '#1877F2'],
            ['name' => 'TikTok', 'icon' => 'mdi mdi-music-note', 'color' => '#000000'],
            ['name' => 'LinkedIn', 'icon' => 'mdi mdi-linkedin', 'color' => '#0A66C2'],
            ['name' => 'Website', 'icon' => 'mdi mdi-web', 'color' => '#1cc88a'],
        ];

        foreach ($channels as $channel) {
            Channel::firstOrCreate(['name' => $channel['name']], $channel);
        }

        // Seed Content Types
        $contentTypes = [
            ['name' => 'Image', 'icon' => 'mdi mdi-image', 'color' => '#4e73df'],
            ['name' => 'Video', 'icon' => 'mdi mdi-video', 'color' => '#e74a3b'],
            ['name' => 'Artikel', 'icon' => 'mdi mdi-file-document', 'color' => '#1cc88a'],
        ];

        foreach ($contentTypes as $type) {
            ContentType::firstOrCreate(['name' => $type['name']], $type);
        }

        // Seed Content Pillars
        $pillars = [
            ['name' => 'Interactive', 'color' => '#4e73df', 'description' => 'Konten yang mengajak audiens untuk berinteraksi'],
            ['name' => 'Ads', 'color' => '#f6c23e', 'description' => 'Konten iklan/promosi produk atau jasa'],
            ['name' => 'Entertain', 'color' => '#36b9cc', 'description' => 'Konten hiburan untuk audiens'],
            ['name' => 'Special Moment', 'color' => '#e74a3b', 'description' => 'Konten untuk momen spesial (hari raya, anniversary, dll)'],
            ['name' => 'Education', 'color' => '#1cc88a', 'description' => 'Konten edukatif yang memberikan nilai tambah'],
            ['name' => 'Inspiration', 'color' => '#858796', 'description' => 'Konten inspiratif dan motivasi'],
            ['name' => 'Awareness', 'color' => '#5a5c69', 'description' => 'Konten untuk meningkatkan brand awareness'],
        ];

        foreach ($pillars as $pillar) {
            ContentPillar::firstOrCreate(['name' => $pillar['name']], $pillar);
        }

        // Seed Content Statuses
        $statuses = [
            ['name' => 'Scheduled', 'color' => '#4E73DF', 'order' => 1],
            ['name' => 'In Progress', 'color' => '#F6C23E', 'order' => 2],
            ['name' => 'Published', 'color' => '#1CC88A', 'order' => 3],
            ['name' => 'Overdue', 'color' => '#E74A3B', 'order' => 4],
            ['name' => 'Cancelled', 'color' => '#5A5C69', 'order' => 5],
        ];

        foreach ($statuses as $status) {
            ContentStatus::firstOrCreate(['name' => $status['name']], $status);
        }

        // Seed Brands (sample data)
        $brands = [
            ['name' => 'Digiyok', 'color' => '#4E73DF'],
            ['name' => 'Client A', 'color' => '#1CC88A'],
            ['name' => 'Client B', 'color' => '#F6C23E'],
        ];

        foreach ($brands as $brand) {
            Brand::firstOrCreate(['name' => $brand['name']], $brand);
        }

        $this->command->info('Digital Marketing reference data seeded successfully!');
    }
}

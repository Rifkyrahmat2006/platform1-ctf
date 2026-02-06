<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Admin',
                'bio' => 'Admin'
            ],
            [
                'name' => 'Dwita Isma Aprilia',
                'bio' => 'Digital Marketing Specialist'
            ],
            [
                'name' => 'Fannya Ayuputri',
                'bio' => 'Chief Marketing Officer'
            ],
            [
                'name' => 'Maulana Yusuf',
                'bio' => 'Admin'
            ],
            [
                'name' => 'Muhammad Ihsan Fawzi',
                'bio' => 'IT Consultant || Lecturer'
            ],
            [
                'name' => 'Sonia Tania',
                'bio' => 'Dokter Gigi ODAC'
            ],
            [
                'name' => 'Zakiyyan Zain Alkaf',
                'bio' => 'Lecturer - Industrial Engineering'
            ],
        ];

        foreach ($authors as $author) {
            Author::firstOrCreate(
                ['name' => $author['name']],
                ['bio' => $author['bio']]
            );
        }

        $this->command->info('Authors seeded successfully!');
    }
}

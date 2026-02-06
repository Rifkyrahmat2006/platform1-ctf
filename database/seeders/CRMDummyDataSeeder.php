<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\CRM\Client;
use App\Models\CRM\Project;
use Illuminate\Database\Seeder;
use App\Models\CRM\WhatsAppTemplate;

class CRMDummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ===== WHATSAPP TEMPLATES =====
        $templates = [
            [
                'name' => 'Greeting Baru',
                'slug' => 'greeting-baru',
                'category' => 'greeting',
                'message' => "Halo {client_name}! 👋\n\nPerkenalkan, saya dari tim {company}.\n\nTerima kasih sudah tertarik dengan layanan kami. Ada yang bisa kami bantu?\n\nSalam hangat,\nTim {company}",
                'description' => 'Template untuk menyapa client baru',
                'is_active' => true,
            ],
            [
                'name' => 'Follow Up Project',
                'slug' => 'follow-up-project',
                'category' => 'follow-up',
                'message' => "Halo {client_name}! 👋\n\nSemoga kabar Anda baik. Kami ingin follow up terkait project {project_name}.\n\nApakah ada update atau hal yang perlu didiskusikan?\n\nTerima kasih 🙏",
                'description' => 'Template untuk follow up progress project',
                'is_active' => true,
            ],
            [
                'name' => 'Penawaran Proposal',
                'slug' => 'penawaran-proposal',
                'category' => 'proposal',
                'message' => "Halo {client_name}! 👋\n\nTerima kasih atas waktu diskusinya.\n\nBerikut kami lampirkan proposal untuk project {project_name} dengan estimasi budget {project_budget}.\n\nMohon review dan kabari kami jika ada pertanyaan.\n\nSalam,\nTim {company}",
                'description' => 'Template untuk mengirim proposal',
                'is_active' => true,
            ],
            [
                'name' => 'Reminder Invoice',
                'slug' => 'reminder-invoice',
                'category' => 'invoice',
                'message' => "Halo {client_name}! 👋\n\nSemoga kabar Anda baik.\n\nKami ingin mengingatkan terkait invoice untuk project {project_name}.\n\nMohon konfirmasi jika sudah melakukan pembayaran atau jika ada kendala.\n\nTerima kasih 🙏",
                'description' => 'Template untuk reminder pembayaran',
                'is_active' => true,
            ],
            [
                'name' => 'Terima Kasih Project Selesai',
                'slug' => 'thank-you-project-selesai',
                'category' => 'thank-you',
                'message' => "Halo {client_name}! 🎉\n\nProject {project_name} telah selesai!\n\nTerima kasih atas kepercayaannya kepada {company}. Semoga hasil kerja kami memuaskan.\n\nJika ada project lain di masa depan, jangan ragu untuk menghubungi kami.\n\nSalam sukses! 🚀",
                'description' => 'Template ucapan terima kasih setelah project selesai',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            WhatsAppTemplate::firstOrCreate(
                ['slug' => $template['slug']],
                $template
            );
        }

        $this->command->info('WhatsApp templates created successfully!');

        // ===== CLIENTS =====
        $clients = [
            [
                'name' => 'Budi Santoso',
                'company' => 'PT Maju Bersama',
                'email' => 'budi@majubersama.com',
                'whatsapp_number' => '081234567890',
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'notes' => 'Client lama, komunikasi lancar',
            ],
            [
                'name' => 'Siti Rahayu',
                'company' => 'CV Karya Mandiri',
                'email' => 'siti@karyamandiri.co.id',
                'whatsapp_number' => '082345678901',
                'address' => 'Jl. Gatot Subroto No. 45, Bandung',
                'notes' => 'Fokus di bidang retail',
            ],
            [
                'name' => 'Ahmad Wijaya',
                'company' => 'Wijaya Group',
                'email' => 'ahmad@wijayagroup.com',
                'whatsapp_number' => '083456789012',
                'address' => 'Jl. Diponegoro No. 78, Surabaya',
                'notes' => 'Potensial untuk project besar',
            ],
            [
                'name' => 'Dewi Lestari',
                'company' => null,
                'email' => 'dewi.lestari@gmail.com',
                'whatsapp_number' => '084567890123',
                'address' => 'Jl. Malioboro No. 12, Yogyakarta',
                'notes' => 'Freelancer, butuh website portfolio',
            ],
            [
                'name' => 'Rudi Hermawan',
                'company' => 'PT Teknologi Nusantara',
                'email' => 'rudi@teknusa.id',
                'whatsapp_number' => '085678901234',
                'address' => 'Jl. Asia Afrika No. 90, Bandung',
                'notes' => 'Startup di bidang teknologi',
            ],
            [
                'name' => 'Maria Gonzales',
                'company' => 'Batik Heritage Indonesia',
                'email' => 'maria@batikheritage.com',
                'whatsapp_number' => '086789012345',
                'address' => 'Jl. Solo No. 55, Semarang',
                'notes' => 'Export batik ke luar negeri',
            ],
            [
                'name' => 'Hendra Kusuma',
                'company' => 'Kusuma Properties',
                'email' => 'hendra@kusumaproperties.co.id',
                'whatsapp_number' => '087890123456',
                'address' => 'Jl. Thamrin No. 200, Jakarta',
                'notes' => 'Bisnis properti dan real estate',
            ],
            [
                'name' => 'Linda Sari',
                'company' => 'Sari Catering',
                'email' => 'linda@saricatering.com',
                'whatsapp_number' => '088901234567',
                'address' => 'Jl. Kebon Jeruk No. 33, Jakarta Barat',
                'notes' => 'Catering untuk event corporate',
            ],
        ];

        $createdClients = [];
        foreach ($clients as $client) {
            $createdClients[] = Client::firstOrCreate(
                ['whatsapp_number' => $client['whatsapp_number']],
                $client
            );
        }

        $this->command->info('Clients created successfully!');

        // ===== PROJECTS =====
        $projectCategories = ['Website', 'Mobile App', 'UI/UX Design', 'Branding', 'Digital Marketing', 'Maintenance'];
        
        $projects = [
            // Client 1 - Budi (Active, multiple projects)
            [
                'client_id' => $createdClients[0]->id,
                'name' => 'Website Company Profile',
                'category' => 'Website',
                'description' => 'Pembuatan website company profile dengan fitur lengkap',
                'budget' => 15000000,
                'start_date' => Carbon::now()->subMonths(8),
                'end_date' => Carbon::now()->subMonths(6),
                'status' => 'done',
            ],
            [
                'client_id' => $createdClients[0]->id,
                'name' => 'Redesign Website',
                'category' => 'UI/UX Design',
                'description' => 'Redesign tampilan website agar lebih modern',
                'budget' => 8000000,
                'start_date' => Carbon::now()->subMonths(2),
                'end_date' => Carbon::now()->subMonth(),
                'status' => 'done',
            ],
            [
                'client_id' => $createdClients[0]->id,
                'name' => 'Mobile App Development',
                'category' => 'Mobile App',
                'description' => 'Pengembangan aplikasi mobile untuk customer',
                'budget' => 50000000,
                'start_date' => Carbon::now()->subWeeks(2),
                'end_date' => Carbon::now()->addMonths(3),
                'status' => 'running',
            ],

            // Client 2 - Siti (Active)
            [
                'client_id' => $createdClients[1]->id,
                'name' => 'E-commerce Website',
                'category' => 'Website',
                'description' => 'Pembuatan website e-commerce untuk penjualan retail',
                'budget' => 25000000,
                'start_date' => Carbon::now()->subMonth(),
                'end_date' => Carbon::now()->addMonths(2),
                'status' => 'running',
            ],

            // Client 3 - Ahmad (Pipeline)
            [
                'client_id' => $createdClients[2]->id,
                'name' => 'Corporate Branding',
                'category' => 'Branding',
                'description' => 'Rebranding perusahaan termasuk logo dan identity',
                'budget' => 35000000,
                'start_date' => Carbon::now()->addWeeks(2),
                'end_date' => Carbon::now()->addMonths(4),
                'status' => 'pipeline',
            ],

            // Client 4 - Dewi (Done, dormant)
            [
                'client_id' => $createdClients[3]->id,
                'name' => 'Portfolio Website',
                'category' => 'Website',
                'description' => 'Website portfolio personal',
                'budget' => 5000000,
                'start_date' => Carbon::now()->subMonths(10),
                'end_date' => Carbon::now()->subMonths(9),
                'status' => 'done',
            ],

            // Client 5 - Rudi (Multiple projects, active)
            [
                'client_id' => $createdClients[4]->id,
                'name' => 'Startup Landing Page',
                'category' => 'Website',
                'description' => 'Landing page untuk startup teknologi',
                'budget' => 10000000,
                'start_date' => Carbon::now()->subMonths(5),
                'end_date' => Carbon::now()->subMonths(4),
                'status' => 'done',
            ],
            [
                'client_id' => $createdClients[4]->id,
                'name' => 'Digital Marketing Campaign',
                'category' => 'Digital Marketing',
                'description' => 'Kampanye digital marketing untuk launch produk',
                'budget' => 20000000,
                'start_date' => Carbon::now()->subMonth(),
                'end_date' => null,
                'status' => 'running',
            ],

            // Client 6 - Maria (Done, recent)
            [
                'client_id' => $createdClients[5]->id,
                'name' => 'E-commerce Batik',
                'category' => 'Website',
                'description' => 'Website e-commerce untuk penjualan batik',
                'budget' => 30000000,
                'start_date' => Carbon::now()->subMonths(4),
                'end_date' => Carbon::now()->subMonth(),
                'status' => 'done',
            ],

            // Client 7 - Hendra (Dormant, old project)
            [
                'client_id' => $createdClients[6]->id,
                'name' => 'Property Listing Website',
                'category' => 'Website',
                'description' => 'Website listing properti',
                'budget' => 40000000,
                'start_date' => Carbon::now()->subMonths(14),
                'end_date' => Carbon::now()->subMonths(10),
                'status' => 'done',
            ],

            // Client 8 - Linda (Pipeline)
            [
                'client_id' => $createdClients[7]->id,
                'name' => 'Catering Website & App',
                'category' => 'Website',
                'description' => 'Website dan aplikasi pemesanan catering',
                'budget' => 45000000,
                'start_date' => Carbon::now()->addMonth(),
                'end_date' => Carbon::now()->addMonths(5),
                'status' => 'pipeline',
            ],

            // Cancelled project example
            [
                'client_id' => $createdClients[6]->id,
                'name' => 'VR Property Tour',
                'category' => 'Mobile App',
                'description' => 'Aplikasi VR untuk tour properti - dibatalkan karena budget',
                'budget' => 100000000,
                'start_date' => Carbon::now()->subMonths(6),
                'end_date' => null,
                'status' => 'cancelled',
                'notes' => 'Dibatalkan karena kendala budget dari client',
            ],
        ];

        foreach ($projects as $project) {
            Project::firstOrCreate(
                [
                    'client_id' => $project['client_id'],
                    'name' => $project['name']
                ],
                $project
            );
        }

        $this->command->info('Projects created successfully!');

        // Update relationship_started_at for all clients
        foreach ($createdClients as $client) {
            $client->updateRelationshipStartDate();
        }

        $this->command->info('Client relationship dates updated!');
        $this->command->info('CRM dummy data seeding completed! ✅');
    }
}

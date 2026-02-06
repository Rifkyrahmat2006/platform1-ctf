<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rbac\Module;
use App\Models\Rbac\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ===== CREATE MODULES =====
        $modules = [
            [
                'name' => 'Admin Website',
                'slug' => 'admin-website',
                'icon' => 'fas fa-cogs',
                'description' => 'Manajemen admin website, pengaturan sistem, RBAC, dan konten website',
                'order' => 1,
            ],
            [
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'icon' => 'fas fa-bullhorn',
                'description' => 'Manajemen digital marketing, content plan, dan campaign',
                'order' => 2,
            ],
            [
                'name' => 'CRM',
                'slug' => 'crm',
                'icon' => 'fas fa-users',
                'description' => 'Customer Relationship Management - Manajemen pelanggan dan leads',
                'order' => 3,
            ],
            [
                'name' => 'Internship',
                'slug' => 'internship',
                'icon' => 'fas fa-graduation-cap',
                'description' => 'Manajemen program magang (posisi, lamaran, penempatan, tugas, dll)',
                'order' => 4,
            ],
            [
                'name' => 'Sales',
                'slug' => 'sales',
                'icon' => 'fas fa-shopping-cart',
                'description' => 'Manajemen penjualan, order, invoice, dan transaksi',
                'order' => 5,
            ],
        ];

        $moduleMap = [];
        foreach ($modules as $moduleData) {
            $module = Module::updateOrCreate(
                ['slug' => $moduleData['slug']],
                $moduleData
            );
            $moduleMap[$moduleData['slug']] = $module->id;
        }

        // ===== CREATE PERMISSIONS WITH MODULES =====
        $permissions = [
            // ==================== ADMIN WEBSITE ====================
            // Dashboard
            ['name' => 'admin.dashboard.view', 'module' => 'admin-website', 'description' => 'Akses dashboard admin'],
            
            // Bio Link (Tools Marketing - merged into admin-website)
            ['name' => 'tools.biolink.view', 'module' => 'admin-website', 'description' => 'Lihat bio link'],
            ['name' => 'tools.biolink.create', 'module' => 'admin-website', 'description' => 'Buat bio link'],
            ['name' => 'tools.biolink.edit', 'module' => 'admin-website', 'description' => 'Edit bio link'],
            ['name' => 'tools.biolink.delete', 'module' => 'admin-website', 'description' => 'Hapus bio link'],
            
            // Carousel
            ['name' => 'admin.carousel.view', 'module' => 'admin-website', 'description' => 'Lihat carousel'],
            ['name' => 'admin.carousel.create', 'module' => 'admin-website', 'description' => 'Buat carousel'],
            ['name' => 'admin.carousel.edit', 'module' => 'admin-website', 'description' => 'Edit carousel'],
            ['name' => 'admin.carousel.delete', 'module' => 'admin-website', 'description' => 'Hapus carousel'],
            
            // Articles
            ['name' => 'admin.articles.view', 'module' => 'admin-website', 'description' => 'Lihat artikel'],
            ['name' => 'admin.articles.create', 'module' => 'admin-website', 'description' => 'Buat artikel'],
            ['name' => 'admin.articles.edit', 'module' => 'admin-website', 'description' => 'Edit artikel'],
            ['name' => 'admin.articles.delete', 'module' => 'admin-website', 'description' => 'Hapus artikel'],
            ['name' => 'admin.articles.publish', 'module' => 'admin-website', 'description' => 'Publish artikel'],
            
            // Partners
            ['name' => 'admin.partners.view', 'module' => 'admin-website', 'description' => 'Lihat partners'],
            ['name' => 'admin.partners.create', 'module' => 'admin-website', 'description' => 'Buat partners'],
            ['name' => 'admin.partners.edit', 'module' => 'admin-website', 'description' => 'Edit partners'],
            ['name' => 'admin.partners.delete', 'module' => 'admin-website', 'description' => 'Hapus partners'],
            
            // Contact Us
            ['name' => 'admin.contact-us.view', 'module' => 'admin-website', 'description' => 'Lihat contact us'],
            ['name' => 'admin.contact-us.edit', 'module' => 'admin-website', 'description' => 'Edit contact us'],
            ['name' => 'admin.contact-us.delete', 'module' => 'admin-website', 'description' => 'Hapus contact us'],
            
            // Social Media (Footer)
            ['name' => 'admin.social-media.view', 'module' => 'admin-website', 'description' => 'Lihat social media'],
            ['name' => 'admin.social-media.create', 'module' => 'admin-website', 'description' => 'Buat social media'],
            ['name' => 'admin.social-media.edit', 'module' => 'admin-website', 'description' => 'Edit social media'],
            ['name' => 'admin.social-media.delete', 'module' => 'admin-website', 'description' => 'Hapus social media'],
            
            // Services
            ['name' => 'admin.services.view', 'module' => 'admin-website', 'description' => 'Lihat services'],
            ['name' => 'admin.services.create', 'module' => 'admin-website', 'description' => 'Buat services'],
            ['name' => 'admin.services.edit', 'module' => 'admin-website', 'description' => 'Edit services'],
            ['name' => 'admin.services.delete', 'module' => 'admin-website', 'description' => 'Hapus services'],
            
            // ==================== DIGITAL MARKETING ====================
            // Content Plan
            ['name' => 'content-plan.view', 'module' => 'digital-marketing', 'description' => 'Lihat content plan'],
            ['name' => 'content-plan.create', 'module' => 'digital-marketing', 'description' => 'Buat content plan'],
            ['name' => 'content-plan.edit', 'module' => 'digital-marketing', 'description' => 'Edit content plan'],
            ['name' => 'content-plan.delete', 'module' => 'digital-marketing', 'description' => 'Hapus content plan'],
            
            // Channel
            ['name' => 'channel.view', 'module' => 'digital-marketing', 'description' => 'Lihat channel'],
            ['name' => 'channel.create', 'module' => 'digital-marketing', 'description' => 'Buat channel'],
            ['name' => 'channel.edit', 'module' => 'digital-marketing', 'description' => 'Edit channel'],
            ['name' => 'channel.delete', 'module' => 'digital-marketing', 'description' => 'Hapus channel'],
            
            // Content Type
            ['name' => 'content-type.view', 'module' => 'digital-marketing', 'description' => 'Lihat content type'],
            ['name' => 'content-type.create', 'module' => 'digital-marketing', 'description' => 'Buat content type'],
            ['name' => 'content-type.edit', 'module' => 'digital-marketing', 'description' => 'Edit content type'],
            ['name' => 'content-type.delete', 'module' => 'digital-marketing', 'description' => 'Hapus content type'],
            
            // Content Pillar
            ['name' => 'content-pillar.view', 'module' => 'digital-marketing', 'description' => 'Lihat content pillar'],
            ['name' => 'content-pillar.create', 'module' => 'digital-marketing', 'description' => 'Buat content pillar'],
            ['name' => 'content-pillar.edit', 'module' => 'digital-marketing', 'description' => 'Edit content pillar'],
            ['name' => 'content-pillar.delete', 'module' => 'digital-marketing', 'description' => 'Hapus content pillar'],
            
            // Content Status
            ['name' => 'content-status.view', 'module' => 'digital-marketing', 'description' => 'Lihat content status'],
            ['name' => 'content-status.create', 'module' => 'digital-marketing', 'description' => 'Buat content status'],
            ['name' => 'content-status.edit', 'module' => 'digital-marketing', 'description' => 'Edit content status'],
            ['name' => 'content-status.delete', 'module' => 'digital-marketing', 'description' => 'Hapus content status'],
            
            // Brand
            ['name' => 'brand.view', 'module' => 'digital-marketing', 'description' => 'Lihat brand'],
            ['name' => 'brand.create', 'module' => 'digital-marketing', 'description' => 'Buat brand'],
            ['name' => 'brand.edit', 'module' => 'digital-marketing', 'description' => 'Edit brand'],
            ['name' => 'brand.delete', 'module' => 'digital-marketing', 'description' => 'Hapus brand'],

            // ==================== CRM ====================
            // CRM Overview
            ['name' => 'crm.overview.view', 'module' => 'crm', 'description' => 'Lihat overview CRM'],

            // Leads
            ['name' => 'crm.leads.view', 'module' => 'crm', 'description' => 'Lihat leads'],
            ['name' => 'crm.leads.create', 'module' => 'crm', 'description' => 'Buat lead baru'],
            ['name' => 'crm.leads.edit', 'module' => 'crm', 'description' => 'Edit lead'],
            ['name' => 'crm.leads.delete', 'module' => 'crm', 'description' => 'Hapus lead'],
            ['name' => 'crm.leads.convert', 'module' => 'crm', 'description' => 'Convert lead ke client'],

            // Clients
            ['name' => 'crm.clients.view', 'module' => 'crm', 'description' => 'Lihat clients'],
            ['name' => 'crm.clients.create', 'module' => 'crm', 'description' => 'Buat client baru'],
            ['name' => 'crm.clients.edit', 'module' => 'crm', 'description' => 'Edit client'],
            ['name' => 'crm.clients.delete', 'module' => 'crm', 'description' => 'Hapus client'],

            // Projects
            ['name' => 'crm.projects.view', 'module' => 'crm', 'description' => 'Lihat projects'],
            ['name' => 'crm.projects.create', 'module' => 'crm', 'description' => 'Buat project baru'],
            ['name' => 'crm.projects.edit', 'module' => 'crm', 'description' => 'Edit project'],
            ['name' => 'crm.projects.delete', 'module' => 'crm', 'description' => 'Hapus project'],

            // Project Positions (PIC)
            ['name' => 'crm.positions.view', 'module' => 'crm', 'description' => 'Lihat posisi PIC'],
            ['name' => 'crm.positions.create', 'module' => 'crm', 'description' => 'Buat posisi PIC'],
            ['name' => 'crm.positions.edit', 'module' => 'crm', 'description' => 'Edit posisi PIC'],
            ['name' => 'crm.positions.delete', 'module' => 'crm', 'description' => 'Hapus posisi PIC'],

            // Services (Kategori)
            ['name' => 'crm.services.view', 'module' => 'crm', 'description' => 'Lihat kategori service'],
            ['name' => 'crm.services.create', 'module' => 'crm', 'description' => 'Buat kategori service'],
            ['name' => 'crm.services.edit', 'module' => 'crm', 'description' => 'Edit kategori service'],
            ['name' => 'crm.services.delete', 'module' => 'crm', 'description' => 'Hapus kategori service'],

            // WhatsApp Templates
            ['name' => 'crm.whatsapp-templates.view', 'module' => 'crm', 'description' => 'Lihat WhatsApp templates'],
            ['name' => 'crm.whatsapp-templates.create', 'module' => 'crm', 'description' => 'Buat WhatsApp template'],
            ['name' => 'crm.whatsapp-templates.edit', 'module' => 'crm', 'description' => 'Edit WhatsApp template'],
            ['name' => 'crm.whatsapp-templates.delete', 'module' => 'crm', 'description' => 'Hapus WhatsApp template'],

            // Hampers
            ['name' => 'crm.hampers.view', 'module' => 'crm', 'description' => 'Lihat hampers tracking'],
            ['name' => 'crm.hampers.create', 'module' => 'crm', 'description' => 'Buat hampers tracking'],
            ['name' => 'crm.hampers.edit', 'module' => 'crm', 'description' => 'Edit hampers tracking'],
            ['name' => 'crm.hampers.delete', 'module' => 'crm', 'description' => 'Hapus hampers tracking'],

            // ==================== INTERNSHIP ====================
            // Dashboard
            ['name' => 'internship.dashboard.admin', 'module' => 'internship', 'description' => 'Akses dashboard admin magang'],
            ['name' => 'internship.dashboard.intern', 'module' => 'internship', 'description' => 'Akses dashboard intern'],
            
            // Reasons
            ['name' => 'internship.reasons.view', 'module' => 'internship', 'description' => 'Lihat alasan magang'],
            ['name' => 'internship.reasons.create', 'module' => 'internship', 'description' => 'Buat alasan magang'],
            ['name' => 'internship.reasons.edit', 'module' => 'internship', 'description' => 'Edit alasan magang'],
            ['name' => 'internship.reasons.delete', 'module' => 'internship', 'description' => 'Hapus alasan magang'],
            
            // Positions
            ['name' => 'internship.positions.view', 'module' => 'internship', 'description' => 'Lihat posisi magang'],
            ['name' => 'internship.positions.create', 'module' => 'internship', 'description' => 'Buat posisi magang'],
            ['name' => 'internship.positions.edit', 'module' => 'internship', 'description' => 'Edit posisi magang'],
            ['name' => 'internship.positions.delete', 'module' => 'internship', 'description' => 'Hapus posisi magang'],
            ['name' => 'internship.positions.publish', 'module' => 'internship', 'description' => 'Publish posisi magang'],
            
            // Applications
            ['name' => 'internship.applications.view', 'module' => 'internship', 'description' => 'Lihat semua lamaran'],
            ['name' => 'internship.applications.view-own', 'module' => 'internship', 'description' => 'Lihat lamaran sendiri'],
            ['name' => 'internship.applications.submit', 'module' => 'internship', 'description' => 'Submit lamaran magang'],
            ['name' => 'internship.applications.review', 'module' => 'internship', 'description' => 'Review lamaran'],
            ['name' => 'internship.applications.approve', 'module' => 'internship', 'description' => 'Approve lamaran'],
            ['name' => 'internship.applications.reject', 'module' => 'internship', 'description' => 'Reject lamaran'],
            
            // Placements
            ['name' => 'internship.placements.view', 'module' => 'internship', 'description' => 'Lihat semua penempatan'],
            ['name' => 'internship.placements.view-own', 'module' => 'internship', 'description' => 'Lihat penempatan sendiri'],
            ['name' => 'internship.placements.create', 'module' => 'internship', 'description' => 'Buat penempatan'],
            ['name' => 'internship.placements.edit', 'module' => 'internship', 'description' => 'Edit penempatan'],
            ['name' => 'internship.placements.terminate', 'module' => 'internship', 'description' => 'Terminate penempatan'],
            
            // Attendances
            ['name' => 'internship.attendances.view', 'module' => 'internship', 'description' => 'Lihat semua kehadiran'],
            ['name' => 'internship.attendances.view-own', 'module' => 'internship', 'description' => 'Lihat kehadiran sendiri'],
            ['name' => 'internship.attendances.checkin', 'module' => 'internship', 'description' => 'Check in kehadiran'],
            ['name' => 'internship.attendances.checkout', 'module' => 'internship', 'description' => 'Check out kehadiran'],
            ['name' => 'internship.attendances.approve', 'module' => 'internship', 'description' => 'Approve kehadiran'],
            ['name' => 'internship.attendances.export', 'module' => 'internship', 'description' => 'Export data kehadiran'],
            
            // Tasks
            ['name' => 'internship.tasks.view', 'module' => 'internship', 'description' => 'Lihat semua tugas'],
            ['name' => 'internship.tasks.view-own', 'module' => 'internship', 'description' => 'Lihat tugas sendiri'],
            ['name' => 'internship.tasks.create', 'module' => 'internship', 'description' => 'Buat tugas'],
            ['name' => 'internship.tasks.assign', 'module' => 'internship', 'description' => 'Assign tugas ke intern'],
            ['name' => 'internship.tasks.edit', 'module' => 'internship', 'description' => 'Edit tugas'],
            ['name' => 'internship.tasks.delete', 'module' => 'internship', 'description' => 'Hapus tugas'],
            ['name' => 'internship.tasks.submit', 'module' => 'internship', 'description' => 'Submit tugas'],
            ['name' => 'internship.tasks.review', 'module' => 'internship', 'description' => 'Review tugas'],
            
            // Logbooks
            ['name' => 'internship.logbooks.view', 'module' => 'internship', 'description' => 'Lihat semua logbook'],
            ['name' => 'internship.logbooks.view-own', 'module' => 'internship', 'description' => 'Lihat logbook sendiri'],
            ['name' => 'internship.logbooks.create', 'module' => 'internship', 'description' => 'Buat logbook'],
            ['name' => 'internship.logbooks.edit', 'module' => 'internship', 'description' => 'Edit logbook'],
            ['name' => 'internship.logbooks.delete', 'module' => 'internship', 'description' => 'Hapus logbook'],
            ['name' => 'internship.logbooks.submit', 'module' => 'internship', 'description' => 'Submit logbook'],
            ['name' => 'internship.logbooks.review', 'module' => 'internship', 'description' => 'Review logbook'],
            ['name' => 'internship.logbooks.approve', 'module' => 'internship', 'description' => 'Approve logbook'],
            
            // Evaluations
            ['name' => 'internship.evaluations.view', 'module' => 'internship', 'description' => 'Lihat semua evaluasi'],
            ['name' => 'internship.evaluations.view-own', 'module' => 'internship', 'description' => 'Lihat evaluasi sendiri'],
            ['name' => 'internship.evaluations.create', 'module' => 'internship', 'description' => 'Buat evaluasi'],
            ['name' => 'internship.evaluations.edit', 'module' => 'internship', 'description' => 'Edit evaluasi'],
            ['name' => 'internship.evaluations.submit', 'module' => 'internship', 'description' => 'Submit evaluasi'],
            ['name' => 'internship.evaluations.approve', 'module' => 'internship', 'description' => 'Approve evaluasi'],
            
            // Certificates
            ['name' => 'internship.certificates.view', 'module' => 'internship', 'description' => 'Lihat semua sertifikat'],
            ['name' => 'internship.certificates.view-own', 'module' => 'internship', 'description' => 'Lihat sertifikat sendiri'],
            ['name' => 'internship.certificates.create', 'module' => 'internship', 'description' => 'Buat sertifikat'],
            ['name' => 'internship.certificates.issue', 'module' => 'internship', 'description' => 'Issue sertifikat'],
            ['name' => 'internship.certificates.download', 'module' => 'internship', 'description' => 'Download sertifikat'],
            
            // Reports
            ['name' => 'internship.reports.view', 'module' => 'internship', 'description' => 'Lihat laporan magang'],
            ['name' => 'internship.reports.export', 'module' => 'internship', 'description' => 'Export laporan magang'],

            // ==================== SALES ====================
            // Reports/Dashboard
            ['name' => 'sales.reports.view', 'module' => 'sales', 'description' => 'Lihat sales dashboard/reports'],
            ['name' => 'sales.reports.export', 'module' => 'sales', 'description' => 'Export sales reports'],
            
            // Categories
            ['name' => 'sales.categories.view', 'module' => 'sales', 'description' => 'Lihat kategori produk'],
            ['name' => 'sales.categories.create', 'module' => 'sales', 'description' => 'Buat kategori produk'],
            ['name' => 'sales.categories.edit', 'module' => 'sales', 'description' => 'Edit kategori produk'],
            ['name' => 'sales.categories.delete', 'module' => 'sales', 'description' => 'Hapus kategori produk'],
            
            // Brand
            ['name' => 'sales.brand.view', 'module' => 'sales', 'description' => 'Lihat brand produk'],
            ['name' => 'sales.brand.create', 'module' => 'sales', 'description' => 'Buat brand produk'],
            ['name' => 'sales.brand.edit', 'module' => 'sales', 'description' => 'Edit brand produk'],
            ['name' => 'sales.brand.delete', 'module' => 'sales', 'description' => 'Hapus brand produk'],
            
            // Products
            ['name' => 'sales.products.view', 'module' => 'sales', 'description' => 'Lihat produk'],
            ['name' => 'sales.products.create', 'module' => 'sales', 'description' => 'Buat produk'],
            ['name' => 'sales.products.edit', 'module' => 'sales', 'description' => 'Edit produk'],
            ['name' => 'sales.products.delete', 'module' => 'sales', 'description' => 'Hapus produk'],
            
            // License Types
            ['name' => 'sales.license-types.view', 'module' => 'sales', 'description' => 'Lihat tipe lisensi'],
            ['name' => 'sales.license-types.create', 'module' => 'sales', 'description' => 'Buat tipe lisensi'],
            ['name' => 'sales.license-types.edit', 'module' => 'sales', 'description' => 'Edit tipe lisensi'],
            ['name' => 'sales.license-types.delete', 'module' => 'sales', 'description' => 'Hapus tipe lisensi'],
            
            // Licenses
            ['name' => 'sales.licenses.view', 'module' => 'sales', 'description' => 'Lihat lisensi produk'],
            ['name' => 'sales.licenses.create', 'module' => 'sales', 'description' => 'Buat lisensi produk'],
            ['name' => 'sales.licenses.edit', 'module' => 'sales', 'description' => 'Edit lisensi produk'],
            ['name' => 'sales.licenses.delete', 'module' => 'sales', 'description' => 'Hapus lisensi produk'],
            
            // Orders
            ['name' => 'sales.orders.view', 'module' => 'sales', 'description' => 'Lihat orders'],
            ['name' => 'sales.orders.create', 'module' => 'sales', 'description' => 'Buat order'],
            ['name' => 'sales.orders.edit', 'module' => 'sales', 'description' => 'Edit order'],
            ['name' => 'sales.orders.delete', 'module' => 'sales', 'description' => 'Hapus order'],
            ['name' => 'sales.orders.process', 'module' => 'sales', 'description' => 'Process order'],
            
            // Documentation
            ['name' => 'sales.documentation.view', 'module' => 'sales', 'description' => 'Lihat dokumentasi produk'],
            ['name' => 'sales.documentation.create', 'module' => 'sales', 'description' => 'Buat dokumentasi produk'],
            ['name' => 'sales.documentation.edit', 'module' => 'sales', 'description' => 'Edit dokumentasi produk'],
            ['name' => 'sales.documentation.delete', 'module' => 'sales', 'description' => 'Hapus dokumentasi produk'],
        ];

        foreach ($permissions as $permData) {
            Permission::updateOrCreate(
                ['name' => $permData['name'], 'guard_name' => 'web'],
                [
                    'module_id' => $moduleMap[$permData['module']] ?? null,
                    'description' => $permData['description'] ?? null,
                ]
            );
        }

        // ===== CREATE ROLES =====
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $adminWebsite = Role::firstOrCreate(['name' => 'Admin Website', 'guard_name' => 'web']);
        $marketing = Role::firstOrCreate(['name' => 'Marketing', 'guard_name' => 'web']);
        $crmAdmin = Role::firstOrCreate(['name' => 'CRM Admin', 'guard_name' => 'web']);
        $salesManager = Role::firstOrCreate(['name' => 'Sales Manager', 'guard_name' => 'web']);
        $internshipAdmin = Role::firstOrCreate(['name' => 'Internship Admin', 'guard_name' => 'web']);
        $supervisor = Role::firstOrCreate(['name' => 'Supervisor', 'guard_name' => 'web']);
        $intern = Role::firstOrCreate(['name' => 'Intern', 'guard_name' => 'web']);
        $contentEditor = Role::firstOrCreate(['name' => 'Content Editor', 'guard_name' => 'web']);
        $salesStaff = Role::firstOrCreate(['name' => 'Sales Staff', 'guard_name' => 'web']);

        // ===== ASSIGN PERMISSIONS TO ROLES =====
        
        // Super Admin - all permissions
        $superAdmin->syncPermissions(Permission::all());
        
        // Admin Website - full admin website access
        $adminWebsite->syncPermissions(
            Permission::where('name', 'like', 'admin.%')
                ->orWhere('name', 'like', 'tools.%')
                ->orWhere('name', 'like', 'content-plan.%')
                ->orWhere('name', 'like', 'channel.%')
                ->orWhere('name', 'like', 'content-type.%')
                ->orWhere('name', 'like', 'content-pillar.%')
                ->orWhere('name', 'like', 'content-status.%')
                ->orWhere('name', 'like', 'brand.%')
                ->get()
        );
        
        // CRM Admin - full CRM access + dashboard
        $crmAdmin->syncPermissions([
            'admin.dashboard.view',
            'crm.overview.view',
            'crm.clients.view',
            'crm.clients.create',
            'crm.clients.edit',
            'crm.clients.delete',
            'crm.leads.view',
            'crm.leads.create',
            'crm.leads.edit',
            'crm.leads.delete',
            'crm.leads.convert',
            'crm.projects.view',
            'crm.projects.create',
            'crm.projects.edit',
            'crm.projects.delete',
            'crm.positions.view',
            'crm.positions.create',
            'crm.positions.edit',
            'crm.positions.delete',
            'crm.services.view',
            'crm.services.create',
            'crm.services.edit',
            'crm.services.delete',
            'crm.hampers.view',
            'crm.hampers.create',
            'crm.hampers.edit',
            'crm.hampers.delete',
            'crm.whatsapp-templates.view',
            'crm.whatsapp-templates.create',
            'crm.whatsapp-templates.edit',
            'crm.whatsapp-templates.delete',
        ]);

        // Sales Manager - full sales access + dashboard
        $salesManager->syncPermissions(
            Permission::where('name', 'like', 'sales.%')
                ->orWhere('name', '=', 'admin.dashboard.view')
                ->get()
        );
        
        // Internship Admin - full internship module access
        $internshipAdmin->syncPermissions([
            'admin.dashboard.view',
            'internship.dashboard.admin',
            'internship.reasons.view',
            'internship.reasons.create',
            'internship.reasons.edit',
            'internship.reasons.delete',
            'internship.positions.view',
            'internship.positions.create',
            'internship.positions.edit',
            'internship.positions.delete',
            'internship.positions.publish',
            'internship.applications.view',
            'internship.applications.review',
            'internship.applications.approve',
            'internship.applications.reject',
            'internship.placements.view',
            'internship.placements.create',
            'internship.placements.edit',
            'internship.placements.terminate',
            'internship.attendances.view',
            'internship.attendances.approve',
            'internship.attendances.export',
            'internship.tasks.view',
            'internship.tasks.create',
            'internship.tasks.assign',
            'internship.tasks.edit',
            'internship.tasks.delete',
            'internship.tasks.review',
            'internship.logbooks.view',
            'internship.logbooks.review',
            'internship.logbooks.approve',
            'internship.evaluations.view',
            'internship.evaluations.create',
            'internship.evaluations.edit',
            'internship.evaluations.submit',
            'internship.evaluations.approve',
            'internship.certificates.view',
            'internship.certificates.create',
            'internship.certificates.issue',
            'internship.certificates.download',
            'internship.reports.view',
            'internship.reports.export',
        ]);
        
        // Supervisor - limited admin access for internship
        $supervisor->syncPermissions([
            'admin.dashboard.view',
            'internship.dashboard.admin',
            'internship.positions.view',
            'internship.applications.view',
            'internship.applications.review',
            'internship.placements.view',
            'internship.attendances.view',
            'internship.attendances.approve',
            'internship.tasks.view',
            'internship.tasks.create',
            'internship.tasks.assign',
            'internship.tasks.review',
            'internship.logbooks.view',
            'internship.logbooks.review',
            'internship.logbooks.approve',
            'internship.evaluations.view',
            'internship.evaluations.create',
            'internship.evaluations.edit',
            'internship.evaluations.submit',
        ]);
        
        // Intern - own data access only
        $intern->syncPermissions([
            'internship.dashboard.intern',
            'internship.positions.view',
            'internship.applications.view-own',
            'internship.applications.submit',
            'internship.placements.view-own',
            'internship.attendances.view-own',
            'internship.attendances.checkin',
            'internship.attendances.checkout',
            'internship.tasks.view-own',
            'internship.tasks.submit',
            'internship.logbooks.view-own',
            'internship.logbooks.create',
            'internship.logbooks.edit',
            'internship.logbooks.submit',
            'internship.evaluations.view-own',
            'internship.certificates.view-own',
            'internship.certificates.download',
        ]);

        // Content Editor - articles and content management
        $contentEditor->syncPermissions([
            'admin.dashboard.view',
            'admin.articles.view',
            'admin.articles.create',
            'admin.articles.edit',
            'admin.articles.delete',
            'admin.articles.publish',
            'admin.carousel.view',
            'admin.carousel.create',
            'admin.carousel.edit',
            'admin.carousel.delete',
            'admin.partners.view',
            'admin.partners.create',
            'admin.partners.edit',
            'admin.partners.delete',
            'admin.social-media.view',
            'admin.social-media.create',
            'admin.social-media.edit',
            'admin.social-media.delete',
            'admin.services.view',
            'admin.services.create',
            'admin.services.edit',
            'admin.services.delete',
            'admin.contact-us.view',
            'admin.contact-us.edit',
            'admin.contact-us.delete',
            'tools.biolink.view',
            'tools.biolink.create',
            'tools.biolink.edit',
            'tools.biolink.delete',
            'content-plan.view',
            'content-plan.create',
            'content-plan.edit',
            'content-plan.delete',
            'channel.view',
            'content-type.view',
            'content-pillar.view',
            'content-status.view',
            'brand.view',
        ]);

        // Sales Staff - limited sales access
        $salesStaff->syncPermissions([
            'admin.dashboard.view',
            'sales.reports.view',
            'sales.products.view',
            'sales.categories.view',
            'sales.brand.view',
            'sales.licenses.view',
            'sales.license-types.view',
            'sales.orders.view',
            'sales.orders.create',
            'sales.orders.edit',
            'sales.orders.process',
            'sales.documentation.view',
        ]);

        // Marketing - Can access content plan features
        $marketing->syncPermissions([
            'admin.dashboard.view',
            'content-plan.view',
            'content-plan.create',
            'content-plan.edit',
            'content-plan.delete',
            'channel.view',
            'content-type.view',
            'content-pillar.view',
            'content-status.view',
            'brand.view',
        ]);

        // Admin - General admin role
        $admin->syncPermissions([
            'admin.dashboard.view',
            'admin.carousel.view',
            'admin.carousel.create',
            'admin.carousel.edit',
            'admin.carousel.delete',
            'admin.articles.view',
            'admin.articles.create',
            'admin.articles.edit',
            'admin.articles.delete',
            'admin.partners.view',
            'admin.partners.create',
            'admin.partners.edit',
            'admin.partners.delete',
            'admin.social-media.view',
            'admin.social-media.create',
            'admin.social-media.edit',
            'admin.social-media.delete',
            'tools.biolink.view',
            'tools.biolink.create',
            'tools.biolink.edit',
            'tools.biolink.delete',
            'admin.services.view',
            'admin.services.create',
            'admin.services.edit',
            'admin.services.delete',
            'admin.contact-us.view',
            'admin.contact-us.edit',
            'admin.contact-us.delete',
        ]);

        $this->command->info('Roles and permissions with modules created successfully!');
    }
}

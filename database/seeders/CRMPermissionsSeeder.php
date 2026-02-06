<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CRMPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ===== CRM MODULE PERMISSIONS =====
        $permissions = [
            // CRM Overview
            'crm.overview.view',
            
            // Clients
            'crm.clients.view',
            'crm.clients.create',
            'crm.clients.edit',
            'crm.clients.delete',
            
            // Leads
            'crm.leads.view',
            'crm.leads.create',
            'crm.leads.edit',
            'crm.leads.delete',
            'crm.leads.convert',
            
            // Projects
            'crm.projects.view',
            'crm.projects.create',
            'crm.projects.edit',
            'crm.projects.delete',
            
            // Project Positions (NEW)
            'crm.positions.view',
            'crm.positions.create',
            'crm.positions.edit',
            'crm.positions.delete',
            
            // Services (Kategori)
            'crm.services.view',
            'crm.services.create',
            'crm.services.edit',
            'crm.services.delete',

            // Hampers
            'crm.hampers.view',
            'crm.hampers.create',
            'crm.hampers.edit',
            'crm.hampers.delete',
            
            // WhatsApp Templates
            'crm.whatsapp-templates.view',
            'crm.whatsapp-templates.create',
            'crm.whatsapp-templates.edit',
            'crm.whatsapp-templates.delete',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        $this->command->info('CRM permissions created successfully!');

        // ===== CREATE OR GET ROLES =====
        
        // Super Admin - should already exist
        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web'
        ]);

        // Admin Sales - new role for CRM
        $adminSales = Role::firstOrCreate([
            'name' => 'Admin Sales',
            'guard_name' => 'web'
        ]);

        // ===== ASSIGN PERMISSIONS TO ROLES =====
        
        // Super Admin - all CRM permissions
        $superAdmin->givePermissionTo($permissions);

        // Admin Sales - full CRUD for leads, clients, projects & positions
        $adminSales->givePermissionTo($permissions);

        $this->command->info('CRM roles and permissions assigned successfully!');

        // ===== CREATE ADMIN SALES USER =====
        $adminCRMUser = User::firstOrCreate(
            ['email' => 'crmadmin@digiyok.com'],
            [
                'name' => 'CRM Admin',
                'username' => 'crm.admin',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $adminCRMUser->assignRole('CRM Admin');
        $this->command->info('CRM module seeding completed!');
        $this->command->info('');
        $this->command->info('=== CRM LOGIN CREDENTIALS ===');
        $this->command->info('Admin Sales:');
        $this->command->info('  Email: crmadmin@digiyok.com');
        $this->command->info('  Username: admin.sales');
        $this->command->info('  Password: password');
        $this->command->info('=============================');
    }
}

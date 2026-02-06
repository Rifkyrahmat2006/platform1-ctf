<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
            $this->call([
                BrandSeeder::class,
                ProductCategorySeeder::class,
                LicenseTypeSeeder::class,
                ProductSeeder::class,
                ProductLicenseSeeder::class,
                SalesOrderSeeder::class,
                ProductDocumentationSeeder::class,            
                ArticleCategorySeeder::class,
                AuthorSeeder::class,
                ContentPlanSeeder::class,
                CRMDummyDataSeeder::class,
                // CRMPermissionsSeeder::class,
                // CRMServiceSeeder::class,
                DigitalMarketingSeeder::class,
                // InternshipModuleSeeder::class,
                InternshipReasonSeeder::class,
                ProjectPositionSeeder::class,
                RolesAndPermissionsSeeder::class,
                UserSeeder::class,
        ]);
    }
}

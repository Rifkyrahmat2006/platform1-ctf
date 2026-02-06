<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Modules\HR\Models\Department;
use App\Modules\Internship\Models\InternshipPosition;

class InternshipModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Departments
        $itDept = Department::create([
            'code' => 'IT',
            'name' => 'Information Technology',
            'description' => 'IT Department',
            'is_active' => true,
        ]);

        $marketingDept = Department::create([
            'code' => 'MKT',
            'name' => 'Marketing',
            'description' => 'Marketing Department',
            'is_active' => true,
        ]);

        $financeDept = Department::create([
            'code' => 'FIN',
            'name' => 'Finance',
            'description' => 'Finance Department',
            'is_active' => true,
        ]);

        // Create Super Admin User
        $superAdmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@digiyok.com',
            'username' => 'superadmin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $superAdmin->assignRole('Super Admin');

        // Create Internship Admin User
        $internshipAdmin = User::create([
            'name' => 'Admin Internship',
            'email' => 'admin.intern@digiyok.com',
            'username' => 'admin.intern',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $internshipAdmin->assignRole('Internship Admin');

        // Create Supervisor User
        $supervisor = User::create([
            'name' => 'Supervisor IT',
            'email' => 'supervisor@digiyok.com',
            'username' => 'supervisor',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $supervisor->assignRole('Supervisor');

        // Create Sample Intern Users
        $intern1 = User::create([
            'name' => 'John Doe',
            'email' => 'john.intern@example.com',
            'username' => 'john.intern',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $intern1->assignRole('Intern');

        $intern2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane.intern@example.com',
            'username' => 'jane.intern',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $intern2->assignRole('Intern');

        // Create Sample Internship Positions
        InternshipPosition::create([
            'code' => 'INT-2024-001',
            'title' => 'Web Developer Internship',
            'department_id' => $itDept->id,
            'description' => 'We are looking for passionate web developer interns to join our team.',
            'requirements' => "- Currently pursuing or recently completed a degree in Computer Science or related field\n- Basic knowledge of HTML, CSS, JavaScript\n- Familiarity with PHP and Laravel is a plus",
            'responsibilities' => "- Assist in developing and maintaining web applications\n- Write clean and efficient code\n- Participate in code reviews\n- Collaborate with the development team",
            'qualifications' => "- Strong problem-solving skills\n- Good communication skills\n- Ability to work in a team",
            'skills_required' => 'HTML, CSS, JavaScript, PHP, Laravel, Git',
            'duration_months' => 3,
            'available_slots' => 3,
            'filled_slots' => 0,
            'start_date' => now()->addMonth(),
            'end_date' => now()->addMonths(4),
            'application_deadline' => now()->addDays(20),
            'status' => 'open',
            'is_paid' => true,
            'allowance_amount' => 1500000,
            'work_location' => 'Jakarta Office',
            'work_type' => 'hybrid',
            'created_by' => $internshipAdmin->id,
        ]);

        InternshipPosition::create([
            'code' => 'INT-2024-002',
            'title' => 'Digital Marketing Internship',
            'department_id' => $marketingDept->id,
            'description' => 'Join our marketing team and learn about digital marketing strategies.',
            'requirements' => "- Currently pursuing a degree in Marketing, Communications, or related field\n- Basic understanding of social media platforms\n- Creative and enthusiastic",
            'responsibilities' => "- Assist in social media management\n- Create content for various platforms\n- Analyze marketing metrics\n- Support marketing campaigns",
            'qualifications' => "- Good writing skills\n- Creative thinking\n- Familiarity with Canva or Adobe Creative Suite",
            'skills_required' => 'Social Media Marketing, Content Creation, Copywriting, Analytics',
            'duration_months' => 3,
            'available_slots' => 2,
            'filled_slots' => 0,
            'start_date' => now()->addMonth(),
            'end_date' => now()->addMonths(4),
            'application_deadline' => now()->addDays(20),
            'status' => 'open',
            'is_paid' => true,
            'allowance_amount' => 1200000,
            'work_location' => 'Jakarta Office',
            'work_type' => 'onsite',
            'created_by' => $internshipAdmin->id,
        ]);

        InternshipPosition::create([
            'code' => 'INT-2024-003',
            'title' => 'UI/UX Designer Internship',
            'department_id' => $itDept->id,
            'description' => 'Learn and grow your UI/UX design skills with real projects.',
            'requirements' => "- Currently pursuing a degree in Design, HCI, or related field\n- Portfolio demonstrating design work\n- Knowledge of design principles",
            'responsibilities' => "- Create wireframes and prototypes\n- Design user interfaces\n- Conduct user research\n- Collaborate with developers",
            'qualifications' => "- Proficiency in Figma or Adobe XD\n- Understanding of user-centered design\n- Strong visual design skills",
            'skills_required' => 'Figma, Adobe XD, UI Design, UX Research, Prototyping',
            'duration_months' => 4,
            'available_slots' => 2,
            'filled_slots' => 0,
            'start_date' => now()->addMonth(),
            'end_date' => now()->addMonths(5),
            'application_deadline' => now()->addDays(25),
            'status' => 'open',
            'is_paid' => true,
            'allowance_amount' => 1500000,
            'work_location' => 'Jakarta Office / Remote',
            'work_type' => 'hybrid',
            'created_by' => $internshipAdmin->id,
        ]);

        $this->command->info('Internship module sample data created successfully!');
        $this->command->info('');
        $this->command->info('=== LOGIN CREDENTIALS ===');
        $this->command->info('Super Admin:');
        $this->command->info('  Email: superadmin@digiyok.com');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('Internship Admin:');
        $this->command->info('  Email: admin.intern@digiyok.com');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('Supervisor:');
        $this->command->info('  Email: supervisor@digiyok.com');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('Intern 1:');
        $this->command->info('  Email: john.intern@example.com');
        $this->command->info('  Password: password');
        $this->command->info('========================');
    }
}

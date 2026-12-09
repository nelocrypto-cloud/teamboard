<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Announcement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@teamboard.test',
            'password' => Hash::make('password'),
            'department' => 'IT & Systems',
            'job_title' => 'Intranet Administrator',
            'phone' => '+237 670 000 001',
        ]);

        $employees = [
            [
                'name' => 'Yecheke Bonya Oryn',
                'email' => 'oryn.bonya@teamboard.test',
                'password' => Hash::make('password'),
                'department' => 'Engineering',
                'job_title' => 'Lead Systems Architect',
                'phone' => '+237 670 000 002',
            ],
            [
                'name' => 'Sarah Ndi',
                'email' => 'sarah.ndi@teamboard.test',
                'password' => Hash::make('password'),
                'department' => 'Human Resources',
                'job_title' => 'HR Coordinator',
                'phone' => '+237 670 000 003',
            ],
            [
                'name' => 'Paul Mbarga',
                'email' => 'paul.mbarga@teamboard.test',
                'password' => Hash::make('password'),
                'department' => 'Finance',
                'job_title' => 'Operations Accountant',
                'phone' => '+237 670 000 004',
            ],
        ];

        foreach ($employees as $emp) {
            User::create($emp);
        }

        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Welcome to TeamBoard Intranet!',
            'body' => 'Our internal notice board and employee directory are now live. Please update your profile details and check here daily for company updates.',
            'category' => 'General',
            'is_pinned' => true,
        ]);

        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Scheduled Server Maintenance',
            'body' => 'The internal database server will undergo routine backup and security checks this Friday at 5:00 PM.',
            'category' => 'IT Notice',
            'is_pinned' => false,
        ]);
    }
}

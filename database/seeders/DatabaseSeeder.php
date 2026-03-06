<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        $admin = \App\Models\User::create([
            'name' => 'Society Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create Demo Society
        $society = \App\Models\Society::create([
            'name' => 'Sunrise Residency',
            'address' => '123 Main Street, Cityville',
            'registration_number' => 'REG-2026-XYZ'
        ]);

        // Create Wings
        $wingA = \App\Models\Wing::create(['society_id' => $society->id, 'name' => 'A']);
        $wingB = \App\Models\Wing::create(['society_id' => $society->id, 'name' => 'B']);

        // Create Members
        $member1 = \App\Models\User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);
        
        $member2 = \App\Models\User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        // Create Flats
        $flat1 = \App\Models\Flat::create([
            'wing_id' => $wingA->id,
            'user_id' => $member1->id,
            'flat_number' => '101',
            'area' => 1200,
            'type' => '2 BHK'
        ]);

        $flat2 = \App\Models\Flat::create([
            'wing_id' => $wingB->id,
            'user_id' => $member2->id,
            'flat_number' => '205',
            'area' => 1500,
            'type' => '3 BHK'
        ]);

        // Record some dummy expenses
        \App\Models\Expense::create([
            'title' => 'Plumbing Repair',
            'amount' => 1500,
            'expense_date' => now()->subDays(5),
            'description' => 'Fixed leakage in Wing A'
        ]);

        // Run BillService to generate for current month
        $billService = new \App\Services\BillService();
        $billService->generateMonthlyBills(
            now()->format('Y-m'),
            now()->addDays(15)->format('Y-m-d'),
            [
                ['name' => 'Maintenance Charge', 'amount' => 2000],
                ['name' => 'Sinking Fund', 'amount' => 500],
                ['name' => 'Water Bill', 'amount' => 200]
            ]
        );

        // Raise a demo complaint
        \App\Models\Complaint::create([
            'user_id' => $member1->id,
            'subject' => 'Lift not working in Wing A',
            'description' => 'The lift in Wing A has been making weird noises and stops randomly.',
            'status' => 'Open',
        ]);
    }
}

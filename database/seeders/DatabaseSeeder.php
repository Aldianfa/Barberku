<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\User;
use App\Enums\EmployeeRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call service category and service seeders
        $this->call([
            ServiceCategorySeeder::class,
            ServiceSeeder::class,
            ProductCategorySeeder::class,
            ProductSeeder::class,
        ]);

        // 1. Create a Branch
        $branch = Branch::create([
            'name' => 'BarberKu Main Branch',
            'phone' => '08123456789',
            'address' => 'Jl. Merdeka No. 45, Jakarta',
        ]);

        // 2. Create Employees & Users for each role
        $roles = [
            [
                'name' => 'Owner Al',
                'username' => 'owner',
                'email' => 'owner@barberku.com',
                'role' => EmployeeRole::OWNER,
                'code' => 'EMP-OWN-001',
            ],
            [
                'name' => 'Developer Bob',
                'username' => 'developer',
                'email' => 'developer@barberku.com',
                'role' => EmployeeRole::DEVELOPER,
                'code' => 'EMP-DEV-001',
            ],
            [
                'name' => 'Cashier Charlie',
                'username' => 'cashier',
                'email' => 'cashier@barberku.com',
                'role' => EmployeeRole::CASHIER,
                'code' => 'EMP-CSH-001',
            ],
            [
                'name' => 'Barber Dan',
                'username' => 'barber',
                'email' => 'barber@barberku.com',
                'role' => EmployeeRole::BARBER,
                'code' => 'EMP-BAR-001',
                'specialty' => 'Classic Haircut & Beard Grooming',
            ],
        ];

        foreach ($roles as $r) {
            $employee = Employee::create([
                'branch_id' => $branch->id,
                'employee_code' => $r['code'],
                'name' => $r['name'],
                'phone' => '0823456789' . rand(0, 9),
                'gender' => 'male',
                'birth_date' => '1995-05-15',
                'specialty' => $r['specialty'] ?? 'General Styling',
                'hire_date' => '2025-01-10',
                'is_active' => true,
            ]);

            User::create([
                'employee_id' => $employee->id,
                'username' => $r['username'],
                'email' => $r['email'],
                'password' => Hash::make('password'), // standard test password
                'role' => $r['role'],
                'is_active' => true,
            ]);
        }

        // 3. Create Membership Packages
        $packages = [
            [
                'name' => 'Silver VIP',
                'description' => 'Great choice for regular monthly haircuts. Includes 5 visits and basic styling advice.',
                'price' => 150000,
                'duration_days' => 30,
                'visit_limit' => 5,
            ],
            [
                'name' => 'Gold Premium',
                'description' => 'Includes 10 visits, priority bookings, free hair wash on every visit, and hair styling recommendation.',
                'price' => 280000,
                'duration_days' => 60,
                'visit_limit' => 10,
            ],
            [
                'name' => 'Platinum Elite',
                'description' => 'Ultimate styling experience. 20 visits, unlimited styling counsel, free beard shave & wash on every visit.',
                'price' => 500000,
                'duration_days' => 90,
                'visit_limit' => 20,
            ],
        ];

        $packageModels = [];
        foreach ($packages as $pkg) {
            $packageModels[] = \App\Models\MembershipPackage::create($pkg);
        }

        // 4. Create Customers
        $customers = [
            [
                'customer_code' => 'CUST-000001',
                'name' => 'Rian Wijaya',
                'phone' => '081299998881',
                'gender' => 'male',
                'birthday' => '1998-08-20',
                'email' => 'rian@example.com',
                'notes' => 'Regular customer, prefers pompadour haircuts.',
                'hair_style' => 'Pompadour',
                'hair_type' => 'Thick Straight',
                'allergy' => 'Sensitive scalp - avoid strong chemicals',
            ],
            [
                'customer_code' => 'CUST-000002',
                'name' => 'Siti Aminah',
                'phone' => '081299998882',
                'gender' => 'female',
                'birthday' => '2000-02-12',
                'email' => 'siti@example.com',
                'notes' => 'Prefers quick hair trim and coloring.',
                'hair_style' => 'Short Layer Cut',
                'hair_type' => 'Fine Wavy',
                'allergy' => 'Allergic to specific brand hair dye',
            ],
            [
                'customer_code' => 'CUST-000003',
                'name' => 'Budi Santoso',
                'phone' => '081299998883',
                'gender' => 'male',
                'birthday' => '1992-12-05',
                'email' => 'budi@example.com',
                'notes' => 'Usually gets clean shave and low fade haircut.',
                'hair_style' => 'Low Fade',
                'hair_type' => 'Coarse Curly',
                'allergy' => 'None',
            ],
        ];

        foreach ($customers as $idx => $cust) {
            $customer = \App\Models\Customer::create([
                'customer_code' => $cust['customer_code'],
                'name' => $cust['name'],
                'phone' => $cust['phone'],
                'gender' => $cust['gender'],
                'birthday' => $cust['birthday'],
                'email' => $cust['email'],
                'notes' => $cust['notes'],
            ]);

            \App\Models\CustomerNote::create([
                'customer_id' => $customer->id,
                'hair_style' => $cust['hair_style'],
                'hair_type' => $cust['hair_type'],
                'allergy' => $cust['allergy'],
                'notes' => 'Preferred style notes loaded from initial profile.',
            ]);

            // Subscribe first 2 customers to a membership package
            if ($idx < 2) {
                $pkg = $packageModels[$idx];
                \App\Models\CustomerMembership::create([
                    'customer_id' => $customer->id,
                    'membership_package_id' => $pkg->id,
                    'purchase_date' => now()->toDateString(),
                    'expired_date' => now()->addDays($pkg->duration_days)->toDateString(),
                    'remaining_visit' => $pkg->visit_limit - 1, // 1 visit already used
                    'status' => \App\Enums\MembershipStatus::ACTIVE,
                ]);
            }
        }
    }
}

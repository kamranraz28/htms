<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $propertyId = DB::table('properties')->first()->id;
        $branchId = DB::table('branches')->first()->id;

        // Departments
        $departments = [
            ['code' => 'FO', 'name' => 'Front Office', 'description' => 'Front desk, reception, concierge'],
            ['code' => 'HK', 'name' => 'Housekeeping', 'description' => 'Room cleaning, laundry, linen'],
            ['code' => 'FB', 'name' => 'Food & Beverage', 'description' => 'Restaurants, bars, room service'],
            ['code' => 'KIT', 'name' => 'Kitchen', 'description' => 'Culinary operations'],
            ['code' => 'ENG', 'name' => 'Engineering', 'description' => 'Maintenance, repairs, utilities'],
            ['code' => 'SEC', 'name' => 'Security', 'description' => 'Safety, surveillance, access control'],
            ['code' => 'HR', 'name' => 'Human Resources', 'description' => 'Recruitment, training, payroll'],
            ['code' => 'ACC', 'name' => 'Accounts', 'description' => 'Finance, billing, auditing'],
            ['code' => 'MKT', 'name' => 'Sales & Marketing', 'description' => 'Sales, marketing, revenue'],
            ['code' => 'SPA', 'name' => 'Spa & Recreation', 'description' => 'Spa, gym, pool, activities'],
        ];

        $deptIds = [];
        foreach ($departments as $d) {
            $deptIds[$d['code']] = DB::table('departments')->insertGetId([
                'property_id' => $propertyId,
                'branch_id' => $branchId,
                'name' => $d['name'],
                'code' => $d['code'],
                'description' => $d['description'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Designations
        $designations = [
            ['dept' => 'FO', 'name' => 'Front Desk Manager', 'grade' => 'A'],
            ['dept' => 'FO', 'name' => 'Front Desk Supervisor', 'grade' => 'B'],
            ['dept' => 'FO', 'name' => 'Front Desk Agent', 'grade' => 'C'],
            ['dept' => 'FO', 'name' => 'Concierge', 'grade' => 'C'],
            ['dept' => 'HK', 'name' => 'Housekeeping Manager', 'grade' => 'A'],
            ['dept' => 'HK', 'name' => 'Housekeeping Supervisor', 'grade' => 'B'],
            ['dept' => 'HK', 'name' => 'Room Attendant', 'grade' => 'C'],
            ['dept' => 'HK', 'name' => 'Laundry Supervisor', 'grade' => 'B'],
            ['dept' => 'FB', 'name' => 'Restaurant Manager', 'grade' => 'A'],
            ['dept' => 'FB', 'name' => 'Restaurant Supervisor', 'grade' => 'B'],
            ['dept' => 'FB', 'name' => 'Waiter/Waitress', 'grade' => 'C'],
            ['dept' => 'FB', 'name' => 'Bartender', 'grade' => 'C'],
            ['dept' => 'KIT', 'name' => 'Executive Chef', 'grade' => 'A'],
            ['dept' => 'KIT', 'name' => 'Sous Chef', 'grade' => 'B'],
            ['dept' => 'KIT', 'name' => 'Line Cook', 'grade' => 'C'],
            ['dept' => 'ENG', 'name' => 'Chief Engineer', 'grade' => 'A'],
            ['dept' => 'ENG', 'name' => 'Maintenance Technician', 'grade' => 'C'],
            ['dept' => 'SEC', 'name' => 'Security Manager', 'grade' => 'A'],
            ['dept' => 'SEC', 'name' => 'Security Guard', 'grade' => 'C'],
            ['dept' => 'HR', 'name' => 'HR Manager', 'grade' => 'A'],
            ['dept' => 'HR', 'name' => 'HR Executive', 'grade' => 'B'],
            ['dept' => 'ACC', 'name' => 'Chief Accountant', 'grade' => 'A'],
            ['dept' => 'ACC', 'name' => 'Accountant', 'grade' => 'B'],
            ['dept' => 'ACC', 'name' => 'Night Auditor', 'grade' => 'C'],
            ['dept' => 'MKT', 'name' => 'Sales Manager', 'grade' => 'A'],
            ['dept' => 'MKT', 'name' => 'Marketing Executive', 'grade' => 'B'],
            ['dept' => 'SPA', 'name' => 'Spa Manager', 'grade' => 'A'],
            ['dept' => 'SPA', 'name' => 'Therapist', 'grade' => 'C'],
        ];

        $desigIds = [];
        foreach ($designations as $d) {
            $desigIds[$d['name']] = DB::table('designations')->insertGetId([
                'department_id' => $deptIds[$d['dept']],
                'name' => $d['name'],
                'grade' => $d['grade'],
                'is_active' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Employees
        $employees = [
            ['code' => 'EMP-001', 'first_name' => 'Abdul', 'last_name' => 'Karim', 'email' => 'abdul.karim@sksinn.com', 'phone' => '+8801700000001', 'gender' => 'male', 'department' => 'FO', 'designation' => 'Front Desk Manager', 'basic_salary' => 65000, 'joining' => '2022-01-15', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-002', 'first_name' => 'Shahana', 'last_name' => 'Parvin', 'email' => 'shahana.p@sksinn.com', 'phone' => '+8801700000002', 'gender' => 'female', 'department' => 'FO', 'designation' => 'Front Desk Supervisor', 'basic_salary' => 45000, 'joining' => '2022-03-01', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-003', 'first_name' => 'Rafiq', 'last_name' => 'Hasan', 'email' => 'rafiq.h@sksinn.com', 'phone' => '+8801700000003', 'gender' => 'male', 'department' => 'FO', 'designation' => 'Front Desk Agent', 'basic_salary' => 25000, 'joining' => '2023-06-10', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-004', 'first_name' => 'Fahmida', 'last_name' => 'Akter', 'email' => 'fahmida.a@sksinn.com', 'phone' => '+8801700000004', 'gender' => 'female', 'department' => 'HK', 'designation' => 'Housekeeping Manager', 'basic_salary' => 60000, 'joining' => '2022-02-20', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-005', 'first_name' => 'Jahid', 'last_name' => 'Hossain', 'email' => 'jahid.h@sksinn.com', 'phone' => '+8801700000005', 'gender' => 'male', 'department' => 'HK', 'designation' => 'Housekeeping Supervisor', 'basic_salary' => 35000, 'joining' => '2022-08-15', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-006', 'first_name' => 'Nasrin', 'last_name' => 'Sultana', 'email' => 'nasrin.s@sksinn.com', 'phone' => '+8801700000006', 'gender' => 'female', 'department' => 'FB', 'designation' => 'Restaurant Manager', 'basic_salary' => 70000, 'joining' => '2021-11-01', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-007', 'first_name' => 'Shahidul', 'last_name' => 'Islam', 'email' => 'shahidul.i@sksinn.com', 'phone' => '+8801700000007', 'gender' => 'male', 'department' => 'KIT', 'designation' => 'Executive Chef', 'basic_salary' => 90000, 'joining' => '2021-10-01', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-008', 'first_name' => 'Mizanur', 'last_name' => 'Rahman', 'email' => 'mizanur.r@sksinn.com', 'phone' => '+8801700000008', 'gender' => 'male', 'department' => 'ENG', 'designation' => 'Chief Engineer', 'basic_salary' => 65000, 'joining' => '2022-01-10', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-009', 'first_name' => 'Farzana', 'last_name' => 'Haque', 'email' => 'farzana.h@sksinn.com', 'phone' => '+8801700000009', 'gender' => 'female', 'department' => 'ACC', 'designation' => 'Chief Accountant', 'basic_salary' => 75000, 'joining' => '2021-12-01', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-010', 'first_name' => 'Mahbub', 'last_name' => 'Alam', 'email' => 'mahbub.a@sksinn.com', 'phone' => '+8801700000010', 'gender' => 'male', 'department' => 'HR', 'designation' => 'HR Manager', 'basic_salary' => 65000, 'joining' => '2022-04-01', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-011', 'first_name' => 'Selina', 'last_name' => 'Begum', 'email' => 'selina.b@sksinn.com', 'phone' => '+8801700000011', 'gender' => 'female', 'department' => 'MKT', 'designation' => 'Sales Manager', 'basic_salary' => 70000, 'joining' => '2022-05-15', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-012', 'first_name' => 'Khalid', 'last_name' => 'Siddique', 'email' => 'khalid.s@sksinn.com', 'phone' => '+8801700000012', 'gender' => 'male', 'department' => 'SEC', 'designation' => 'Security Manager', 'basic_salary' => 45000, 'joining' => '2022-06-01', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-013', 'first_name' => 'Tahmina', 'last_name' => 'Zaman', 'email' => 'tahmina.z@sksinn.com', 'phone' => '+8801700000013', 'gender' => 'female', 'department' => 'SPA', 'designation' => 'Spa Manager', 'basic_salary' => 50000, 'joining' => '2023-01-10', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-014', 'first_name' => 'Golam', 'last_name' => 'Mostafa', 'email' => 'golam.m@sksinn.com', 'phone' => '+8801700000014', 'gender' => 'male', 'department' => 'KIT', 'designation' => 'Sous Chef', 'basic_salary' => 45000, 'joining' => '2023-03-01', 'type' => 'permanent', 'status' => 'active'],
            ['code' => 'EMP-015', 'first_name' => 'Rokeya', 'last_name' => 'Khatun', 'email' => 'rokeya.k@sksinn.com', 'phone' => '+8801700000015', 'gender' => 'female', 'department' => 'FB', 'designation' => 'Waiter/Waitress', 'basic_salary' => 20000, 'joining' => '2024-01-15', 'type' => 'probation', 'status' => 'active'],
        ];

        $employeeIds = [];
        foreach ($employees as $e) {
            $basic = $e['basic_salary'];
            $houseRent = $basic * 0.4;
            $medical = $basic * 0.1;
            $conveyance = $basic * 0.05;
            $special = $basic * 0.05;
            $total = $basic + $houseRent + $medical + $conveyance + $special;

            $employeeIds[] = DB::table('employees')->insertGetId([
                'property_id' => $propertyId,
                'branch_id' => $branchId,
                'department_id' => $deptIds[$e['department']],
                'designation_id' => $desigIds[$e['designation']],
                'employee_code' => $e['code'],
                'first_name' => $e['first_name'],
                'last_name' => $e['last_name'],
                'email' => $e['email'],
                'phone' => $e['phone'],
                'gender' => $e['gender'],
                'date_of_birth' => now()->subYears(rand(25, 55))->subDays(rand(0, 365)),
                'nationality' => 'Bangladeshi',
                'nid_no' => (string)rand(1000000000, 9999999999),
                'present_address' => 'Hotel Staff Quarters, SKS INN Resort',
                'city' => "Cox's Bazar",
                'state' => 'Chittagong',
                'zip' => '4700',
                'joining_date' => $e['joining'],
                'employment_type' => $e['type'],
                'employment_status' => $e['status'],
                'salary_type' => 'monthly',
                'basic_salary' => $basic,
                'house_rent' => $houseRent,
                'medical_allowance' => $medical,
                'conveyance_allowance' => $conveyance,
                'special_allowance' => $special,
                'total_salary' => $total,
                'bank_name' => 'Sonali Bank Ltd.',
                'bank_account' => 'SKS' . rand(1000000, 9999999),
                'emergency_contact_name' => 'Spouse/Mother/Father',
                'emergency_contact_phone' => '+88017' . rand(10000000, 99999999),
                'emergency_contact_relation' => 'Spouse',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountingSeeder extends Seeder
{
    public function run(): void
    {
        $propertyId = DB::table('properties')->first()->id;
        $branchId = DB::table('branches')->first()->id;

        // Account Categories
        $categories = [
            ['name' => 'Current Assets', 'code' => 'CA', 'type' => 'asset', 'normal_balance' => 'debit', 'sort_order' => 1],
            ['name' => 'Fixed Assets', 'code' => 'FA', 'type' => 'asset', 'normal_balance' => 'debit', 'sort_order' => 2],
            ['name' => 'Current Liabilities', 'code' => 'CL', 'type' => 'liability', 'normal_balance' => 'credit', 'sort_order' => 3],
            ['name' => 'Long Term Liabilities', 'code' => 'LL', 'type' => 'liability', 'normal_balance' => 'credit', 'sort_order' => 4],
            ['name' => 'Equity', 'code' => 'EQ', 'type' => 'equity', 'normal_balance' => 'credit', 'sort_order' => 5],
            ['name' => 'Operating Revenue', 'code' => 'OR', 'type' => 'income', 'normal_balance' => 'credit', 'sort_order' => 6],
            ['name' => 'Other Income', 'code' => 'OI', 'type' => 'income', 'normal_balance' => 'credit', 'sort_order' => 7],
            ['name' => 'Operating Expenses', 'code' => 'OE', 'type' => 'expense', 'normal_balance' => 'debit', 'sort_order' => 8],
            ['name' => 'Administrative Expenses', 'code' => 'AE', 'type' => 'expense', 'normal_balance' => 'debit', 'sort_order' => 9],
            ['name' => 'Cost of Goods Sold', 'code' => 'COGS', 'type' => 'expense', 'normal_balance' => 'debit', 'sort_order' => 10],
        ];

        $catIds = [];
        foreach ($categories as $c) {
            $catIds[$c['code']] = DB::table('account_categories')->insertGetId([
                'name' => $c['name'],
                'code' => $c['code'],
                'type' => $c['type'],
                'normal_balance' => $c['normal_balance'],
                'sort_order' => $c['sort_order'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Chart of Accounts
        $accounts = [
            // Current Assets
            ['cat' => 'CA', 'code' => 'CA-001', 'name' => 'Cash on Hand', 'type' => 'asset', 'system' => true, 'balance' => 500000],
            ['cat' => 'CA', 'code' => 'CA-002', 'name' => 'Cash at Bank - Sonali Bank', 'type' => 'asset', 'system' => true, 'balance' => 2500000],
            ['cat' => 'CA', 'code' => 'CA-003', 'name' => 'Accounts Receivable', 'type' => 'asset', 'system' => true, 'balance' => 350000],
            ['cat' => 'CA', 'code' => 'CA-004', 'name' => 'Inventory - Food & Beverage', 'type' => 'asset', 'system' => true, 'balance' => 450000],
            ['cat' => 'CA', 'code' => 'CA-005', 'name' => 'Inventory - Linen & Supplies', 'type' => 'asset', 'system' => true, 'balance' => 280000],
            ['cat' => 'CA', 'code' => 'CA-006', 'name' => 'Prepaid Expenses', 'type' => 'asset', 'system' => false, 'balance' => 120000],
            ['cat' => 'CA', 'code' => 'CA-007', 'name' => 'Advance to Vendors', 'type' => 'asset', 'system' => false, 'balance' => 85000],

            // Fixed Assets
            ['cat' => 'FA', 'code' => 'FA-001', 'name' => 'Building & Infrastructure', 'type' => 'asset', 'system' => true, 'balance' => 250000000],
            ['cat' => 'FA', 'code' => 'FA-002', 'name' => 'Furniture & Fixtures', 'type' => 'asset', 'system' => true, 'balance' => 35000000],
            ['cat' => 'FA', 'code' => 'FA-003', 'name' => 'Kitchen Equipment', 'type' => 'asset', 'system' => true, 'balance' => 15000000],
            ['cat' => 'FA', 'code' => 'FA-004', 'name' => 'IT Equipment & Software', 'type' => 'asset', 'system' => true, 'balance' => 8000000],
            ['cat' => 'FA', 'code' => 'FA-005', 'name' => 'Vehicles', 'type' => 'asset', 'system' => false, 'balance' => 12000000],
            ['cat' => 'FA', 'code' => 'FA-006', 'name' => 'Accumulated Depreciation', 'type' => 'asset', 'system' => true, 'balance' => -45000000],

            // Current Liabilities
            ['cat' => 'CL', 'code' => 'CL-001', 'name' => 'Accounts Payable', 'type' => 'liability', 'system' => true, 'balance' => 280000],
            ['cat' => 'CL', 'code' => 'CL-002', 'name' => 'Accrued Expenses', 'type' => 'liability', 'system' => true, 'balance' => 185000],
            ['cat' => 'CL', 'code' => 'CL-003', 'name' => 'Advance Deposits', 'type' => 'liability', 'system' => true, 'balance' => 320000],
            ['cat' => 'CL', 'code' => 'CL-004', 'name' => 'VAT Payable', 'type' => 'liability', 'system' => true, 'balance' => 95000],
            ['cat' => 'CL', 'code' => 'CL-005', 'name' => 'Tax Payable', 'type' => 'liability', 'system' => true, 'balance' => 120000],
            ['cat' => 'CL', 'code' => 'CL-006', 'name' => 'Employee Payable', 'type' => 'liability', 'system' => true, 'balance' => 450000],

            // Long Term Liabilities
            ['cat' => 'LL', 'code' => 'LL-001', 'name' => 'Bank Loan - Construction', 'type' => 'liability', 'system' => true, 'balance' => 150000000],
            ['cat' => 'LL', 'code' => 'LL-002', 'name' => 'Bank Loan - Equipment', 'type' => 'liability', 'system' => false, 'balance' => 25000000],

            // Equity
            ['cat' => 'EQ', 'code' => 'EQ-001', 'name' => 'Owner\'s Capital', 'type' => 'equity', 'system' => true, 'balance' => 300000000],
            ['cat' => 'EQ', 'code' => 'EQ-002', 'name' => 'Retained Earnings', 'type' => 'equity', 'system' => true, 'balance' => -52000000],
            ['cat' => 'EQ', 'code' => 'EQ-003', 'name' => 'Drawings', 'type' => 'equity', 'system' => false, 'balance' => 0],

            // Operating Revenue
            ['cat' => 'OR', 'code' => 'OR-001', 'name' => 'Room Revenue', 'type' => 'income', 'system' => true, 'balance' => 0],
            ['cat' => 'OR', 'code' => 'OR-002', 'name' => 'Food & Beverage Revenue', 'type' => 'income', 'system' => true, 'balance' => 0],
            ['cat' => 'OR', 'code' => 'OR-003', 'name' => 'Banquet & Event Revenue', 'type' => 'income', 'system' => true, 'balance' => 0],
            ['cat' => 'OR', 'code' => 'OR-004', 'name' => 'Spa & Recreation Revenue', 'type' => 'income', 'system' => true, 'balance' => 0],
            ['cat' => 'OR', 'code' => 'OR-005', 'name' => 'Laundry Revenue', 'type' => 'income', 'system' => false, 'balance' => 0],
            ['cat' => 'OR', 'code' => 'OR-006', 'name' => 'Transport Revenue', 'type' => 'income', 'system' => false, 'balance' => 0],

            // Other Income
            ['cat' => 'OI', 'code' => 'OI-001', 'name' => 'Interest Income', 'type' => 'income', 'system' => false, 'balance' => 0],
            ['cat' => 'OI', 'code' => 'OI-002', 'name' => 'Commission Income', 'type' => 'income', 'system' => false, 'balance' => 0],
            ['cat' => 'OI', 'code' => 'OI-003', 'name' => 'Miscellaneous Income', 'type' => 'income', 'system' => false, 'balance' => 0],

            // Operating Expenses
            ['cat' => 'OE', 'code' => 'OE-001', 'name' => 'Housekeeping Expenses', 'type' => 'expense', 'system' => true, 'balance' => 0],
            ['cat' => 'OE', 'code' => 'OE-002', 'name' => 'Laundry Expenses', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'OE', 'code' => 'OE-003', 'name' => 'Linen Expenses', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'OE', 'code' => 'OE-004', 'name' => 'Front Office Expenses', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'OE', 'code' => 'OE-005', 'name' => 'Kitchen Fuel & Gas', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'OE', 'code' => 'OE-006', 'name' => 'Repairs & Maintenance', 'type' => 'expense', 'system' => true, 'balance' => 0],
            ['cat' => 'OE', 'code' => 'OE-007', 'name' => 'Utility Expenses', 'type' => 'expense', 'system' => true, 'balance' => 0],
            ['cat' => 'OE', 'code' => 'OE-008', 'name' => 'Marketing & Promotion', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'OE', 'code' => 'OE-009', 'name' => 'Commission Expenses', 'type' => 'expense', 'system' => false, 'balance' => 0],

            // Administrative Expenses
            ['cat' => 'AE', 'code' => 'AE-001', 'name' => 'Salary & Wages', 'type' => 'expense', 'system' => true, 'balance' => 0],
            ['cat' => 'AE', 'code' => 'AE-002', 'name' => 'Staff Welfare', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'AE', 'code' => 'AE-003', 'name' => 'Rent & Rates', 'type' => 'expense', 'system' => true, 'balance' => 0],
            ['cat' => 'AE', 'code' => 'AE-004', 'name' => 'Insurance', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'AE', 'code' => 'AE-005', 'name' => 'Legal & Professional Fees', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'AE', 'code' => 'AE-006', 'name' => 'Office Supplies', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'AE', 'code' => 'AE-007', 'name' => 'Telephone & Internet', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'AE', 'code' => 'AE-008', 'name' => 'Depreciation', 'type' => 'expense', 'system' => true, 'balance' => 0],
            ['cat' => 'AE', 'code' => 'AE-009', 'name' => 'Bank Charges', 'type' => 'expense', 'system' => false, 'balance' => 0],
            ['cat' => 'AE', 'code' => 'AE-010', 'name' => 'Miscellaneous Expenses', 'type' => 'expense', 'system' => false, 'balance' => 0],

            // Cost of Goods Sold
            ['cat' => 'COGS', 'code' => 'COGS-001', 'name' => 'Food Cost', 'type' => 'expense', 'system' => true, 'balance' => 0],
            ['cat' => 'COGS', 'code' => 'COGS-002', 'name' => 'Beverage Cost', 'type' => 'expense', 'system' => true, 'balance' => 0],
        ];

        foreach ($accounts as $a) {
            DB::table('chart_of_accounts')->insert([
                'account_category_id' => $catIds[$a['cat']],
                'property_id' => $propertyId,
                'branch_id' => $branchId,
                'account_code' => $a['code'],
                'account_name' => $a['name'],
                'slug' => str()->slug($a['name']),
                'description' => $a['name'] . ' account',
                'account_type' => $a['type'],
                'is_system' => $a['system'],
                'is_active' => true,
                'opening_balance' => $a['balance'],
                'current_balance' => $a['balance'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Payment Methods
        $paymentMethods = [
            ['name' => 'Cash', 'code' => 'CASH', 'type' => 'cash', 'sort_order' => 1],
            ['name' => 'Credit Card', 'code' => 'CC', 'type' => 'card', 'sort_order' => 2],
            ['name' => 'Debit Card', 'code' => 'DC', 'type' => 'card', 'sort_order' => 3],
            ['name' => 'Bank Transfer', 'code' => 'BANK', 'type' => 'bank', 'sort_order' => 4],
            ['name' => 'Mobile Banking (bKash)', 'code' => 'BKASH', 'type' => 'mobile', 'sort_order' => 5],
            ['name' => 'Mobile Banking (Nagad)', 'code' => 'NAGAD', 'type' => 'mobile', 'sort_order' => 6],
            ['name' => 'Cheque', 'code' => 'CHQ', 'type' => 'cheque', 'sort_order' => 7],
            ['name' => 'Online Payment', 'code' => 'ONLINE', 'type' => 'online', 'sort_order' => 8],
            ['name' => 'Travel Agent Credit', 'code' => 'TAC', 'type' => 'credit', 'sort_order' => 9],
            ['name' => 'Company Billing', 'code' => 'COBILL', 'type' => 'credit', 'sort_order' => 10],
        ];

        foreach ($paymentMethods as $pm) {
            DB::table('payment_methods')->insert(array_merge($pm, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Cost Centers
        $costCenters = [
            ['code' => 'CC-FO', 'name' => 'Front Office'],
            ['code' => 'CC-HK', 'name' => 'Housekeeping'],
            ['code' => 'CC-FB', 'name' => 'Food & Beverage'],
            ['code' => 'CC-KIT', 'name' => 'Kitchen'],
            ['code' => 'CC-SPA', 'name' => 'Spa & Recreation'],
            ['code' => 'CC-BQT', 'name' => 'Banquet'],
            ['code' => 'CC-ADM', 'name' => 'Administration'],
            ['code' => 'CC-MKT', 'name' => 'Sales & Marketing'],
            ['code' => 'CC-ENG', 'name' => 'Engineering & Maintenance'],
        ];

        foreach ($costCenters as $cc) {
            DB::table('cost_centers')->insert([
                'property_id' => $propertyId,
                'name' => $cc['name'],
                'code' => $cc['code'],
                'description' => "{$cc['name']} cost center",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

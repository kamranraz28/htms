<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            ['name' => 'access-admin', 'guard_name' => 'web', 'display_name' => 'Access Admin', 'group' => 'Admin'],
            ['name' => 'manage-users', 'guard_name' => 'web', 'display_name' => 'Manage Users', 'group' => 'Admin'],
            ['name' => 'manage-roles', 'guard_name' => 'web', 'display_name' => 'Manage Roles', 'group' => 'Admin'],
            ['name' => 'manage-permissions', 'guard_name' => 'web', 'display_name' => 'Manage Permissions', 'group' => 'Admin'],
            ['name' => 'manage-properties', 'guard_name' => 'web', 'display_name' => 'Manage Properties', 'group' => 'Admin'],
            ['name' => 'manage-branches', 'guard_name' => 'web', 'display_name' => 'Manage Branches', 'group' => 'Admin'],
            ['name' => 'manage-settings', 'guard_name' => 'web', 'display_name' => 'Manage Settings', 'group' => 'Admin'],
            ['name' => 'manage-backups', 'guard_name' => 'web', 'display_name' => 'Manage Backups', 'group' => 'Admin'],
            ['name' => 'view-activity-logs', 'guard_name' => 'web', 'display_name' => 'View Activity Logs', 'group' => 'Admin'],
            ['name' => 'manage-rooms', 'guard_name' => 'web', 'display_name' => 'Manage Rooms', 'group' => 'PMS'],
            ['name' => 'manage-room-types', 'guard_name' => 'web', 'display_name' => 'Manage Room Types', 'group' => 'PMS'],
            ['name' => 'manage-buildings', 'guard_name' => 'web', 'display_name' => 'Manage Buildings', 'group' => 'PMS'],
            ['name' => 'manage-floors', 'guard_name' => 'web', 'display_name' => 'Manage Floors', 'group' => 'PMS'],
            ['name' => 'manage-guests', 'guard_name' => 'web', 'display_name' => 'Manage Guests', 'group' => 'PMS'],
            ['name' => 'view-guests', 'guard_name' => 'web', 'display_name' => 'View Guests', 'group' => 'PMS'],
            ['name' => 'manage-reservations', 'guard_name' => 'web', 'display_name' => 'Manage Reservations', 'group' => 'PMS'],
            ['name' => 'create-reservations', 'guard_name' => 'web', 'display_name' => 'Create Reservations', 'group' => 'PMS'],
            ['name' => 'modify-reservations', 'guard_name' => 'web', 'display_name' => 'Modify Reservations', 'group' => 'PMS'],
            ['name' => 'cancel-reservations', 'guard_name' => 'web', 'display_name' => 'Cancel Reservations', 'group' => 'PMS'],
            ['name' => 'process-checkin', 'guard_name' => 'web', 'display_name' => 'Process Check-in', 'group' => 'PMS'],
            ['name' => 'process-checkout', 'guard_name' => 'web', 'display_name' => 'Process Check-out', 'group' => 'PMS'],
            ['name' => 'manage-rate-plans', 'guard_name' => 'web', 'display_name' => 'Manage Rate Plans', 'group' => 'PMS'],
            ['name' => 'manage-promo-codes', 'guard_name' => 'web', 'display_name' => 'Manage Promo Codes', 'group' => 'PMS'],
            ['name' => 'run-night-audit', 'guard_name' => 'web', 'display_name' => 'Run Night Audit', 'group' => 'PMS'],
            ['name' => 'manage-outlets', 'guard_name' => 'web', 'display_name' => 'Manage Outlets', 'group' => 'Restaurant'],
            ['name' => 'manage-menu', 'guard_name' => 'web', 'display_name' => 'Manage Menu', 'group' => 'Restaurant'],
            ['name' => 'manage-tables', 'guard_name' => 'web', 'display_name' => 'Manage Tables', 'group' => 'Restaurant'],
            ['name' => 'process-pos-orders', 'guard_name' => 'web', 'display_name' => 'Process POS Orders', 'group' => 'Restaurant'],
            ['name' => 'manage-kot', 'guard_name' => 'web', 'display_name' => 'Manage KOT', 'group' => 'Restaurant'],
            ['name' => 'manage-recipes', 'guard_name' => 'web', 'display_name' => 'Manage Recipes', 'group' => 'Restaurant'],
            ['name' => 'manage-housekeeping', 'guard_name' => 'web', 'display_name' => 'Manage Housekeeping', 'group' => 'Housekeeping'],
            ['name' => 'assign-tasks', 'guard_name' => 'web', 'display_name' => 'Assign Tasks', 'group' => 'Housekeeping'],
            ['name' => 'manage-laundry', 'guard_name' => 'web', 'display_name' => 'Manage Laundry', 'group' => 'Housekeeping'],
            ['name' => 'manage-linen', 'guard_name' => 'web', 'display_name' => 'Manage Linen', 'group' => 'Housekeeping'],
            ['name' => 'manage-banquet-halls', 'guard_name' => 'web', 'display_name' => 'Manage Banquet Halls', 'group' => 'Banquet'],
            ['name' => 'manage-event-bookings', 'guard_name' => 'web', 'display_name' => 'Manage Event Bookings', 'group' => 'Banquet'],
            ['name' => 'manage-event-resources', 'guard_name' => 'web', 'display_name' => 'Manage Event Resources', 'group' => 'Banquet'],
            ['name' => 'manage-departments', 'guard_name' => 'web', 'display_name' => 'Manage Departments', 'group' => 'HR'],
            ['name' => 'manage-employees', 'guard_name' => 'web', 'display_name' => 'Manage Employees', 'group' => 'HR'],
            ['name' => 'manage-attendance', 'guard_name' => 'web', 'display_name' => 'Manage Attendance', 'group' => 'HR'],
            ['name' => 'manage-leave', 'guard_name' => 'web', 'display_name' => 'Manage Leave', 'group' => 'HR'],
            ['name' => 'manage-payroll', 'guard_name' => 'web', 'display_name' => 'Manage Payroll', 'group' => 'HR'],
            ['name' => 'manage-shifts', 'guard_name' => 'web', 'display_name' => 'Manage Shifts', 'group' => 'HR'],
            ['name' => 'manage-loans', 'guard_name' => 'web', 'display_name' => 'Manage Loans', 'group' => 'HR'],
            ['name' => 'manage-accounts', 'guard_name' => 'web', 'display_name' => 'Manage Chart of Accounts', 'group' => 'Accounting'],
            ['name' => 'manage-journal-entries', 'guard_name' => 'web', 'display_name' => 'Manage Journal Entries', 'group' => 'Accounting'],
            ['name' => 'manage-invoices', 'guard_name' => 'web', 'display_name' => 'Manage Invoices', 'group' => 'Accounting'],
            ['name' => 'manage-transactions', 'guard_name' => 'web', 'display_name' => 'Manage Transactions', 'group' => 'Accounting'],
            ['name' => 'manage-fixed-assets', 'guard_name' => 'web', 'display_name' => 'Manage Fixed Assets', 'group' => 'Accounting'],
            ['name' => 'manage-budgets', 'guard_name' => 'web', 'display_name' => 'Manage Budgets', 'group' => 'Accounting'],
            ['name' => 'view-financial-reports', 'guard_name' => 'web', 'display_name' => 'View Financial Reports', 'group' => 'Accounting'],
            ['name' => 'manage-vendors', 'guard_name' => 'web', 'display_name' => 'Manage Vendors', 'group' => 'Inventory'],
            ['name' => 'manage-inventory', 'guard_name' => 'web', 'display_name' => 'Manage Inventory', 'group' => 'Inventory'],
            ['name' => 'manage-warehouses', 'guard_name' => 'web', 'display_name' => 'Manage Warehouses', 'group' => 'Inventory'],
            ['name' => 'manage-purchase-requisitions', 'guard_name' => 'web', 'display_name' => 'Manage Purchase Requisitions', 'group' => 'Inventory'],
            ['name' => 'manage-purchase-orders', 'guard_name' => 'web', 'display_name' => 'Manage Purchase Orders', 'group' => 'Inventory'],
            ['name' => 'manage-grn', 'guard_name' => 'web', 'display_name' => 'Manage GRN', 'group' => 'Inventory'],
            ['name' => 'manage-stock-movements', 'guard_name' => 'web', 'display_name' => 'Manage Stock Movements', 'group' => 'Inventory'],
            ['name' => 'manage-crm', 'guard_name' => 'web', 'display_name' => 'Manage CRM', 'group' => 'CRM'],
            ['name' => 'manage-loyalty', 'guard_name' => 'web', 'display_name' => 'Manage Loyalty', 'group' => 'CRM'],
            ['name' => 'manage-campaigns', 'guard_name' => 'web', 'display_name' => 'Manage Campaigns', 'group' => 'CRM'],
            ['name' => 'view-feedback', 'guard_name' => 'web', 'display_name' => 'View Feedback', 'group' => 'CRM'],
            ['name' => 'manage-transport', 'guard_name' => 'web', 'display_name' => 'Manage Transport', 'group' => 'Transport'],
            ['name' => 'manage-vehicles', 'guard_name' => 'web', 'display_name' => 'Manage Vehicles', 'group' => 'Transport'],
            ['name' => 'manage-drivers', 'guard_name' => 'web', 'display_name' => 'Manage Drivers', 'group' => 'Transport'],
            ['name' => 'manage-recreation', 'guard_name' => 'web', 'display_name' => 'Manage Recreation', 'group' => 'Recreation'],
            ['name' => 'view-executive-reports', 'guard_name' => 'web', 'display_name' => 'View Executive Reports', 'group' => 'Reports'],
            ['name' => 'view-occupancy-reports', 'guard_name' => 'web', 'display_name' => 'View Occupancy Reports', 'group' => 'Reports'],
            ['name' => 'view-revenue-reports', 'guard_name' => 'web', 'display_name' => 'View Revenue Reports', 'group' => 'Reports'],
            ['name' => 'export-reports', 'guard_name' => 'web', 'display_name' => 'Export Reports', 'group' => 'Reports'],
        ];

        foreach ($permissions as $data) {
            $perm = Permission::create(['name' => $data['name'], 'guard_name' => $data['guard_name']]);
            DB::table('permissions')->where('id', $perm->id)->update([
                'display_name' => $data['display_name'],
                'group' => $data['group'],
            ]);
        }

        $superAdminRole = Role::create(['name' => 'super-admin', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $superAdminRole->id)->update([
            'display_name' => 'Super Admin',
            'description' => 'Full system access',
            'is_system' => true,
        ]);
        $superAdminRole->givePermissionTo(Permission::all());

        $propertyAdminRole = Role::create(['name' => 'property-admin', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $propertyAdminRole->id)->update([
            'display_name' => 'Property Admin',
            'description' => 'Property level administration',
            'is_system' => true,
        ]);
        $propertyAdminRole->givePermissionTo([
            'manage-rooms', 'manage-room-types', 'manage-buildings', 'manage-floors',
            'manage-guests', 'view-guests', 'manage-reservations', 'create-reservations',
            'modify-reservations', 'cancel-reservations', 'process-checkin', 'process-checkout',
            'manage-rate-plans', 'manage-promo-codes', 'run-night-audit',
            'manage-outlets', 'manage-menu', 'manage-tables', 'process-pos-orders', 'manage-kot',
            'manage-housekeeping', 'assign-tasks', 'manage-laundry', 'manage-linen',
            'manage-banquet-halls', 'manage-event-bookings', 'manage-event-resources',
            'manage-departments', 'manage-employees', 'manage-attendance', 'manage-leave', 'manage-payroll',
            'manage-accounts', 'manage-journal-entries', 'manage-invoices', 'manage-transactions',
            'manage-vendors', 'manage-inventory', 'manage-purchase-orders', 'manage-grn',
            'manage-crm', 'manage-loyalty', 'manage-transport', 'manage-recreation',
            'view-executive-reports', 'view-occupancy-reports', 'view-revenue-reports', 'export-reports',
        ]);

        $frontDeskRole = Role::create(['name' => 'front-desk', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $frontDeskRole->id)->update([
            'display_name' => 'Front Desk',
            'description' => 'Front desk operations',
            'is_system' => true,
        ]);
        $frontDeskRole->givePermissionTo(['view-guests', 'manage-guests', 'create-reservations', 'modify-reservations', 'process-checkin', 'process-checkout']);

        $reservationOfficerRole = Role::create(['name' => 'reservation-officer', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $reservationOfficerRole->id)->update([
            'display_name' => 'Reservation Officer',
            'description' => 'Manage reservations',
            'is_system' => true,
        ]);
        $reservationOfficerRole->givePermissionTo(['view-guests', 'manage-guests', 'manage-reservations', 'create-reservations', 'modify-reservations', 'cancel-reservations', 'manage-rate-plans', 'manage-promo-codes']);

        $hkManagerRole = Role::create(['name' => 'housekeeping-manager', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $hkManagerRole->id)->update([
            'display_name' => 'Housekeeping Manager',
            'description' => 'Manage housekeeping operations',
            'is_system' => true,
        ]);
        $hkManagerRole->givePermissionTo(['manage-housekeeping', 'assign-tasks', 'manage-laundry', 'manage-linen']);

        $hkStaffRole = Role::create(['name' => 'housekeeping-staff', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $hkStaffRole->id)->update([
            'display_name' => 'Housekeeping Staff',
            'description' => 'Housekeeping tasks',
            'is_system' => true,
        ]);
        $hkStaffRole->givePermissionTo(['manage-housekeeping']);

        $restMgrRole = Role::create(['name' => 'restaurant-manager', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $restMgrRole->id)->update([
            'display_name' => 'Restaurant Manager',
            'description' => 'Manage restaurant operations',
            'is_system' => true,
        ]);
        $restMgrRole->givePermissionTo(['manage-outlets', 'manage-menu', 'manage-tables', 'process-pos-orders', 'manage-kot', 'manage-recipes']);

        $cashierRole = Role::create(['name' => 'cashier', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $cashierRole->id)->update([
            'display_name' => 'Cashier',
            'description' => 'Process payments',
            'is_system' => true,
        ]);
        $cashierRole->givePermissionTo(['process-pos-orders', 'manage-invoices', 'manage-transactions']);

        $accountantRole = Role::create(['name' => 'accountant', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $accountantRole->id)->update([
            'display_name' => 'Accountant',
            'description' => 'Accounting operations',
            'is_system' => true,
        ]);
        $accountantRole->givePermissionTo(['manage-accounts', 'manage-journal-entries', 'manage-invoices', 'manage-transactions', 'manage-fixed-assets', 'manage-budgets', 'view-financial-reports']);

        $hrMgrRole = Role::create(['name' => 'hr-manager', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $hrMgrRole->id)->update([
            'display_name' => 'HR Manager',
            'description' => 'Manage HR operations',
            'is_system' => true,
        ]);
        $hrMgrRole->givePermissionTo(['manage-departments', 'manage-employees', 'manage-attendance', 'manage-leave', 'manage-payroll', 'manage-shifts', 'manage-loans']);

        $storeMgrRole = Role::create(['name' => 'store-manager', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $storeMgrRole->id)->update([
            'display_name' => 'Store Manager',
            'description' => 'Manage inventory',
            'is_system' => true,
        ]);
        $storeMgrRole->givePermissionTo(['manage-vendors', 'manage-inventory', 'manage-warehouses', 'manage-purchase-requisitions', 'manage-purchase-orders', 'manage-grn', 'manage-stock-movements']);

        $travelDeskRole = Role::create(['name' => 'travel-desk-officer', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $travelDeskRole->id)->update([
            'display_name' => 'Travel Desk Officer',
            'description' => 'Manage transport bookings',
            'is_system' => true,
        ]);
        $travelDeskRole->givePermissionTo(['manage-transport', 'manage-vehicles', 'manage-drivers']);

        $crmMgrRole = Role::create(['name' => 'crm-manager', 'guard_name' => 'web']);
        DB::table('roles')->where('id', $crmMgrRole->id)->update([
            'display_name' => 'CRM Manager',
            'description' => 'Manage CRM operations',
            'is_system' => true,
        ]);
        $crmMgrRole->givePermissionTo(['manage-crm', 'manage-loyalty', 'manage-campaigns', 'view-feedback']);

        $superAdminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@sksinn.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        $superAdminUser->assignRole('super-admin');
    }
}

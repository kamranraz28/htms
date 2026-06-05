<?php

// Load auth routes (login, register, password reset, etc.)
require __DIR__.'/auth.php';

// Redirect after login based on role
Route::get('/dashboard', function () {
    $user = request()->user();
    if (! $user) return redirect('/login');

    $roleRedirects = [
        'super-admin' => 'admin.dashboard',
        'property-admin' => 'admin.dashboard',
        'front-desk' => 'pms.rooms.index',
        'reservation-officer' => 'pms.reservations.index',
        'housekeeping-manager' => 'housekeeping.dashboard',
        'housekeeping-staff' => 'housekeeping.dashboard',
        'restaurant-manager' => 'restaurant.dashboard',
        'cashier' => 'restaurant.pos-orders.index',
        'accountant' => 'accounting.dashboard',
        'hr-manager' => 'hr.dashboard',
        'store-manager' => 'inventory.items.index',
        'travel-desk-officer' => 'transport.bookings.index',
        'crm-manager' => 'crm.loyalty-tiers.index',
    ];

    $role = $user->roles->first()?->name;
    $route = $roleRedirects[$role] ?? 'pms.rooms.index';

    if (Route::has($route)) {
        return redirect()->route($route);
    }
    return redirect()->route('pms.rooms.index');
})->middleware(['auth', 'verified'])->name('dashboard');

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\TaxSettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PMS\BedTypeController;
use App\Http\Controllers\PMS\BuildingController;
use App\Http\Controllers\PMS\CheckInController;
use App\Http\Controllers\PMS\CheckOutController;
use App\Http\Controllers\PMS\FloorController;
use App\Http\Controllers\PMS\GuestController;
use App\Http\Controllers\PMS\NightAuditController;
use App\Http\Controllers\PMS\PromoCodeController;
use App\Http\Controllers\PMS\RatePlanController;
use App\Http\Controllers\PMS\ReservationController;
use App\Http\Controllers\PMS\RoomCategoryController;
use App\Http\Controllers\PMS\RoomController;
use App\Http\Controllers\PMS\RoomPriceController;
use App\Http\Controllers\PMS\RoomTypeController;
use App\Http\Controllers\PMS\TravelAgentController;
use App\Http\Controllers\Restaurant\KOTController;
use App\Http\Controllers\Restaurant\MenuCategoryController;
use App\Http\Controllers\Restaurant\MenuItemController;
use App\Http\Controllers\Restaurant\OutletController;
use App\Http\Controllers\Restaurant\PosOrderController;
use App\Http\Controllers\Restaurant\RecipeController;
use App\Http\Controllers\Restaurant\TableController;
use App\Http\Controllers\Restaurant\TableReservationController;
use App\Http\Controllers\Housekeeping\HousekeepingDashboardController;
use App\Http\Controllers\Housekeeping\HousekeepingTaskController;
use App\Http\Controllers\Housekeeping\LaundryController;
use App\Http\Controllers\Housekeeping\LinenController;
use App\Http\Controllers\Banquet\BanquetHallController;
use App\Http\Controllers\Banquet\EventBookingController;
use App\Http\Controllers\Banquet\EventResourceController;
use App\Http\Controllers\HR\AttendanceController;
use App\Http\Controllers\HR\DepartmentController;
use App\Http\Controllers\HR\DesignationController;
use App\Http\Controllers\HR\EmployeeController;
use App\Http\Controllers\HR\LeaveController;
use App\Http\Controllers\HR\LoanController;
use App\Http\Controllers\HR\PayrollController;
use App\Http\Controllers\HR\ShiftAssignmentController;
use App\Http\Controllers\HR\ShiftController;
use App\Http\Controllers\Accounting\AccountReportController;
use App\Http\Controllers\Accounting\AccountingDashboardController;
use App\Http\Controllers\Accounting\BudgetController;
use App\Http\Controllers\Accounting\ChartOfAccountController;
use App\Http\Controllers\Accounting\CostCenterController;
use App\Http\Controllers\Accounting\FixedAssetController;
use App\Http\Controllers\Accounting\InvoiceController;
use App\Http\Controllers\Accounting\JournalEntryController;
use App\Http\Controllers\Accounting\TransactionController;
use App\Http\Controllers\Inventory\GoodsReceivedNoteController;
use App\Http\Controllers\Inventory\InventoryItemController;
use App\Http\Controllers\Inventory\PurchaseOrderController;
use App\Http\Controllers\Inventory\PurchaseRequisitionController;
use App\Http\Controllers\Inventory\StockMovementController;
use App\Http\Controllers\Inventory\VendorController;
use App\Http\Controllers\Inventory\WarehouseController;
use App\Http\Controllers\CRM\CampaignController;
use App\Http\Controllers\CRM\GuestFeedbackController;
use App\Http\Controllers\CRM\LoyaltyController;
use App\Http\Controllers\Transport\DriverController;
use App\Http\Controllers\Transport\TransportBookingController;
use App\Http\Controllers\Transport\VehicleController;
use App\Http\Controllers\Recreation\RecreationActivityController;
use App\Http\Controllers\Recreation\RecreationBookingController;
use App\Http\Controllers\Report\ExecutiveReportController;
use App\Http\Controllers\Report\OccupancyReportController;
use App\Http\Controllers\Report\RevenueReportController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Super Admin routes
    Route::prefix('admin')->name('admin.')->middleware(['role:super-admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::resource('properties', PropertyController::class);
        Route::resource('branches', BranchController::class);
        Route::get('settings', [SystemSettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SystemSettingController::class, 'update'])->name('settings.update');
        Route::resource('backups', BackupController::class)->only(['index', 'store', 'destroy']);
        Route::get('backups/{backup}/download', [BackupController::class, 'download'])->name('backups.download');
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs');
        Route::resource('tax-settings', TaxSettingController::class);
    });

    // PMS Routes
    Route::prefix('pms')->name('pms.')->group(function () {
        Route::resource('buildings', BuildingController::class);
        Route::resource('floors', FloorController::class);
        Route::resource('room-categories', RoomCategoryController::class);
        Route::resource('room-types', RoomTypeController::class);
        Route::resource('rooms', RoomController::class);
        Route::get('rooms/{room}/maintenance', [RoomController::class, 'maintenance'])->name('rooms.maintenance');
        Route::resource('bed-types', BedTypeController::class);
        Route::resource('room-prices', RoomPriceController::class);
        Route::resource('rate-plans', RatePlanController::class);
        Route::resource('promo-codes', PromoCodeController::class);

        // Guest routes
        Route::resource('guests', GuestController::class);
        Route::post('guests/{guest}/blacklist', [GuestController::class, 'blacklist'])->name('guests.blacklist');
        Route::post('guests/{guest}/vip', [GuestController::class, 'toggleVip'])->name('guests.vip');

        // Reservation routes
        Route::resource('reservations', ReservationController::class);
        Route::get('reservations/{reservation}/details', [ReservationController::class, 'details'])->name('reservations.details');
        Route::post('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
        Route::get('availability', [ReservationController::class, 'checkAvailability'])->name('reservations.availability');

        // Check-in/Check-out
        Route::resource('check-ins', CheckInController::class);
        Route::post('check-ins/group', [CheckInController::class, 'groupCheckIn'])->name('check-ins.group');
        Route::resource('check-outs', CheckOutController::class);
        Route::post('check-outs/{checkOut}/split-billing', [CheckOutController::class, 'splitBilling'])->name('check-outs.split-billing');
        Route::post('check-outs/{checkOut}/refund', [CheckOutController::class, 'processRefund'])->name('check-outs.refund');

        // Night Audit
        Route::get('night-audit', [NightAuditController::class, 'index'])->name('night-audit.index');
        Route::post('night-audit/run', [NightAuditController::class, 'run'])->name('night-audit.run');

        // Travel Agents
        Route::resource('travel-agents', TravelAgentController::class);
    });

    // Restaurant Routes
    Route::prefix('restaurant')->name('restaurant.')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Restaurant\RestaurantDashboardController::class, 'index'])->name('dashboard');
        Route::resource('outlets', OutletController::class);
        Route::resource('outlets.tables', TableController::class)->shallow();
        Route::resource('menu-categories', MenuCategoryController::class);
        Route::resource('menu-items', MenuItemController::class);
        Route::resource('kots', KOTController::class);
        Route::post('kots/{kot}/status', [KOTController::class, 'updateStatus'])->name('kots.status');
        Route::resource('pos-orders', PosOrderController::class);
        Route::post('pos-orders/{posOrder}/payment', [PosOrderController::class, 'processPayment'])->name('pos-orders.payment');
        Route::post('pos-orders/{posOrder}/mark-paid', [PosOrderController::class, 'markPaid'])->name('pos-orders.mark-paid');
        Route::get('pos-orders/{posOrder}/voucher', [PosOrderController::class, 'voucher'])->name('pos-orders.voucher');
        Route::post('pos-orders/{posOrder}/split-bill', [PosOrderController::class, 'splitBill'])->name('pos-orders.split-bill');
        Route::post('pos-orders/{posOrder}/room-charge', [PosOrderController::class, 'roomCharge'])->name('pos-orders.room-charge');
        Route::resource('table-reservations', TableReservationController::class);
        Route::resource('recipes', RecipeController::class);
        Route::get('payments', [App\Http\Controllers\Restaurant\PosPaymentController::class, 'index'])->name('payments.index');
    });

    // Housekeeping Routes
    Route::prefix('housekeeping')->name('housekeeping.')->group(function () {
        Route::get('dashboard', [HousekeepingDashboardController::class, 'index'])->name('dashboard');
        Route::resource('tasks', HousekeepingTaskController::class);
        Route::post('tasks/{task}/assign', [HousekeepingTaskController::class, 'assign'])->name('tasks.assign');
        Route::post('tasks/{task}/complete', [HousekeepingTaskController::class, 'markComplete'])->name('tasks.complete');
        Route::resource('laundry', LaundryController::class);
        Route::resource('linen', LinenController::class);
    });

    // Banquet Routes
    Route::prefix('banquet')->name('banquet.')->group(function () {
        Route::resource('halls', BanquetHallController::class);
        Route::resource('event-bookings', EventBookingController::class);
        Route::get('event-calendar', [EventBookingController::class, 'calendar'])->name('event-bookings.calendar');
        Route::resource('event-resources', EventResourceController::class);
    });

    // HR Routes
    Route::prefix('hr')->name('hr.')->group(function () {
        Route::get('dashboard', [\App\Http\Controllers\HR\HRDashboardController::class, 'index'])->name('dashboard');
        Route::resource('departments', DepartmentController::class);
        Route::resource('designations', DesignationController::class);
        Route::resource('employees', EmployeeController::class);
        Route::post('employees/{employee}/upload-document', [EmployeeController::class, 'uploadDocument'])->name('employees.upload-document');
        Route::resource('attendances', AttendanceController::class);
        Route::get('attendances/report', [AttendanceController::class, 'report'])->name('attendances.report');
        Route::post('attendances/mark-bulk', [AttendanceController::class, 'markBulk'])->name('attendances.mark-bulk');
        Route::resource('leaves', LeaveController::class);
        Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
        Route::resource('shifts', ShiftController::class);
        Route::post('shifts/assign', [ShiftController::class, 'assign'])->name('shifts.assign');
        Route::get('shifts/assignments', [ShiftController::class, 'assignments'])->name('shifts.assignments');
        Route::resource('shift-assignments', ShiftAssignmentController::class);
        Route::resource('payrolls', PayrollController::class);
        Route::get('payrolls/{payroll}/payslip', [PayrollController::class, 'viewPayslip'])->name('payrolls.payslip');
        Route::post('payrolls/generate', [PayrollController::class, 'generate'])->name('payrolls.generate');
        Route::post('payrolls/process-bulk', [PayrollController::class, 'processBulk'])->name('payrolls.process-bulk');
        Route::resource('loans', LoanController::class);
        Route::post('loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
        Route::post('loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');
        Route::post('loans/{loan}/disburse', [LoanController::class, 'disburse'])->name('loans.disburse');
    });

    // Accounting Routes
    Route::prefix('accounting')->name('accounting.')->group(function () {
        Route::get('dashboard', [AccountingDashboardController::class, 'index'])->name('dashboard');
        Route::resource('chart-of-accounts', ChartOfAccountController::class);
        Route::resource('journal-entries', JournalEntryController::class);
        Route::post('journal-entries/{journalEntry}/post', [JournalEntryController::class, 'post'])->name('journal-entries.post');
        Route::post('journal-entries/{journalEntry}/void', [JournalEntryController::class, 'void'])->name('journal-entries.void');
        Route::resource('invoices', InvoiceController::class);
        Route::post('invoices/{invoice}/send', [InvoiceController::class, 'send'])->name('invoices.send');
        Route::get('invoices/{invoice}/send', [InvoiceController::class, 'confirmSend'])->name('invoices.confirm-send');
        Route::resource('transactions', TransactionController::class);
        Route::resource('fixed-assets', FixedAssetController::class);
        Route::get('fixed-assets/{fixedAsset}/calculate-depreciation', [FixedAssetController::class, 'calculateDepreciation'])->name('fixed-assets.calculate-depreciation');
        Route::resource('budgets', BudgetController::class);
        Route::post('budgets/{budget}/approve', [BudgetController::class, 'approve'])->name('budgets.approve');
        Route::resource('cost-centers', CostCenterController::class);

        // Reports
        Route::get('reports/balance-sheet', [AccountReportController::class, 'balanceSheet'])->name('reports.balance-sheet');
        Route::get('reports/profit-loss', [AccountReportController::class, 'profitLoss'])->name('reports.profit-loss');
        Route::get('reports/trial-balance', [AccountReportController::class, 'trialBalance'])->name('reports.trial-balance');
        Route::get('reports/cash-flow', [AccountReportController::class, 'cashFlow'])->name('reports.cash-flow');
        Route::get('reports/vat', [AccountReportController::class, 'vatReport'])->name('reports.vat');
    });

    // Inventory Routes
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::resource('vendors', VendorController::class);
        Route::resource('items', InventoryItemController::class);
        Route::resource('warehouses', WarehouseController::class);
        Route::resource('purchase-requisitions', PurchaseRequisitionController::class);
        Route::post('purchase-requisitions/{purchaseRequisition}/approve', [PurchaseRequisitionController::class, 'approve'])->name('purchase-requisitions.approve');
        Route::resource('purchase-orders', PurchaseOrderController::class);
        Route::post('purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
        Route::resource('goods-received-notes', GoodsReceivedNoteController::class);
        Route::resource('stock-movements', StockMovementController::class);
        Route::post('stock-movements/transfer', [StockMovementController::class, 'transfer'])->name('stock-movements.transfer');
        Route::post('stock-movements/adjust', [StockMovementController::class, 'adjust'])->name('stock-movements.adjust');
    });

    // CRM Routes
    Route::prefix('crm')->name('crm.')->group(function () {
        Route::resource('loyalty-tiers', LoyaltyController::class);
        Route::get('loyalty-points', [LoyaltyController::class, 'points'])->name('loyalty-points');
        Route::resource('campaigns', CampaignController::class);
        Route::post('campaigns/{campaign}/send', [CampaignController::class, 'send'])->name('campaigns.send');
        Route::resource('feedback', GuestFeedbackController::class);
    });

    // Transport Routes
    Route::prefix('transport')->name('transport.')->group(function () {
        Route::resource('vehicles', VehicleController::class);
        Route::resource('drivers', DriverController::class);
        Route::resource('bookings', TransportBookingController::class);
    });

    // Recreation Routes
    Route::prefix('recreation')->name('recreation.')->group(function () {
        Route::resource('activities', RecreationActivityController::class);
        Route::resource('bookings', RecreationBookingController::class);
    });

    // Report Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('executive', [ExecutiveReportController::class, 'index'])->name('executive');
        Route::get('executive/data', [ExecutiveReportController::class, 'data'])->name('executive.data');
        Route::get('occupancy', [OccupancyReportController::class, 'index'])->name('occupancy');
        Route::get('occupancy/export/{format}', [OccupancyReportController::class, 'export'])->name('occupancy.export');
        Route::get('revenue', [RevenueReportController::class, 'index'])->name('revenue');
        Route::get('revenue/export/{format}', [RevenueReportController::class, 'export'])->name('revenue.export');
    });
});

// API Routes
require __DIR__.'/api.php';

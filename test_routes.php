<?php
define('LARAVEL_START', microtime(true));

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

$user = App\Models\User::where('email', 'admin@sksinn.com')->first();
if (!$user) {
    echo "ERROR: Admin user not found\n";
    exit(1);
}

Auth::login($user);

$encrypter = $app->make(Illuminate\Encryption\Encrypter::class);
$sessionId = session()->getId();
$csrfToken = csrf_token();
$encryptedSession = $encrypter->encrypt($sessionId, false);

echo "SESSION_ID=" . $sessionId . "\n";
echo "CSRF_TOKEN=" . $csrfToken . "\n";
echo "ENCRYPTED_SESSION=" . urlencode($encryptedSession) . "\n";
echo "---\n";

// Get the version string from Inertia
$inertiaVersion = md5(file_get_contents(__DIR__.'/public/mix-manifest.json'));

// Now make actual HTTP requests to test routes using cURL functions
$ch = curl_init();
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_COOKIE, "sks-inn-resort-erp-session=" . $encryptedSession);

$routes = [
    // Main admin
    ["GET", "http://127.0.0.1:8000/admin/dashboard"],
    ["GET", "http://127.0.0.1:8000/admin/users"],
    ["GET", "http://127.0.0.1:8000/admin/users/create"],
    ["GET", "http://127.0.0.1:8000/admin/roles"],
    ["GET", "http://127.0.0.1:8000/admin/roles/create"],
    ["GET", "http://127.0.0.1:8000/admin/permissions"],
    ["GET", "http://127.0.0.1:8000/admin/permissions/create"],
    ["GET", "http://127.0.0.1:8000/admin/properties"],
    ["GET", "http://127.0.0.1:8000/admin/properties/create"],
    ["GET", "http://127.0.0.1:8000/admin/branches"],
    ["GET", "http://127.0.0.1:8000/admin/branches/create"],
    ["GET", "http://127.0.0.1:8000/admin/activity-logs"],
    ["GET", "http://127.0.0.1:8000/admin/backups"],
    ["GET", "http://127.0.0.1:8000/admin/settings"],
    ["GET", "http://127.0.0.1:8000/admin/tax-settings"],
    // PMS
    ["GET", "http://127.0.0.1:8000/pms/rooms"],
    ["GET", "http://127.0.0.1:8000/pms/rooms/create"],
    ["GET", "http://127.0.0.1:8000/pms/room-types"],
    ["GET", "http://127.0.0.1:8000/pms/room-types/create"],
    ["GET", "http://127.0.0.1:8000/pms/room-categories"],
    ["GET", "http://127.0.0.1:8000/pms/room-categories/create"],
    ["GET", "http://127.0.0.1:8000/pms/room-prices"],
    ["GET", "http://127.0.0.1:8000/pms/room-prices/create"],
    ["GET", "http://127.0.0.1:8000/pms/bed-types"],
    ["GET", "http://127.0.0.1:8000/pms/bed-types/create"],
    ["GET", "http://127.0.0.1:8000/pms/floors"],
    ["GET", "http://127.0.0.1:8000/pms/floors/create"],
    ["GET", "http://127.0.0.1:8000/pms/buildings"],
    ["GET", "http://127.0.0.1:8000/pms/buildings/create"],
    ["GET", "http://127.0.0.1:8000/pms/guests"],
    ["GET", "http://127.0.0.1:8000/pms/guests/create"],
    ["GET", "http://127.0.0.1:8000/pms/reservations"],
    ["GET", "http://127.0.0.1:8000/pms/reservations/create"],
    ["GET", "http://127.0.0.1:8000/pms/check-ins"],
    ["GET", "http://127.0.0.1:8000/pms/check-ins/create"],
    ["GET", "http://127.0.0.1:8000/pms/check-outs"],
    ["GET", "http://127.0.0.1:8000/pms/check-outs/create"],
    ["GET", "http://127.0.0.1:8000/pms/promo-codes"],
    ["GET", "http://127.0.0.1:8000/pms/promo-codes/create"],
    ["GET", "http://127.0.0.1:8000/pms/rate-plans"],
    ["GET", "http://127.0.0.1:8000/pms/rate-plans/create"],
    ["GET", "http://127.0.0.1:8000/pms/travel-agents"],
    ["GET", "http://127.0.0.1:8000/pms/travel-agents/create"],
    ["GET", "http://127.0.0.1:8000/pms/night-audit"],
    ["GET", "http://127.0.0.1:8000/pms/availability"],
    // Restaurant
    ["GET", "http://127.0.0.1:8000/restaurant/outlets"],
    ["GET", "http://127.0.0.1:8000/restaurant/outlets/create"],
    ["GET", "http://127.0.0.1:8000/restaurant/menu-categories"],
    ["GET", "http://127.0.0.1:8000/restaurant/menu-categories/create"],
    ["GET", "http://127.0.0.1:8000/restaurant/menu-items"],
    ["GET", "http://127.0.0.1:8000/restaurant/menu-items/create"],
    ["GET", "http://127.0.0.1:8000/restaurant/recipes"],
    ["GET", "http://127.0.0.1:8000/restaurant/recipes/create"],
    ["GET", "http://127.0.0.1:8000/restaurant/pos-orders"],
    ["GET", "http://127.0.0.1:8000/restaurant/pos-orders/create"],
    ["GET", "http://127.0.0.1:8000/restaurant/kots"],
    ["GET", "http://127.0.0.1:8000/restaurant/kots/create"],
    ["GET", "http://127.0.0.1:8000/restaurant/table-reservations"],
    ["GET", "http://127.0.0.1:8000/restaurant/table-reservations/create"],
    // Housekeeping
    ["GET", "http://127.0.0.1:8000/housekeeping/dashboard"],
    ["GET", "http://127.0.0.1:8000/housekeeping/tasks"],
    ["GET", "http://127.0.0.1:8000/housekeeping/tasks/create"],
    ["GET", "http://127.0.0.1:8000/housekeeping/laundry"],
    ["GET", "http://127.0.0.1:8000/housekeeping/laundry/create"],
    ["GET", "http://127.0.0.1:8000/housekeeping/linen"],
    ["GET", "http://127.0.0.1:8000/housekeeping/linen/create"],
    // HR
    ["GET", "http://127.0.0.1:8000/hr/employees"],
    ["GET", "http://127.0.0.1:8000/hr/employees/create"],
    ["GET", "http://127.0.0.1:8000/hr/departments"],
    ["GET", "http://127.0.0.1:8000/hr/departments/create"],
    ["GET", "http://127.0.0.1:8000/hr/designations"],
    ["GET", "http://127.0.0.1:8000/hr/designations/create"],
    ["GET", "http://127.0.0.1:8000/hr/shifts"],
    ["GET", "http://127.0.0.1:8000/hr/shifts/create"],
    ["GET", "http://127.0.0.1:8000/hr/shift-assignments"],
    ["GET", "http://127.0.0.1:8000/hr/shift-assignments/create"],
    ["GET", "http://127.0.0.1:8000/hr/attendance"],
    ["GET", "http://127.0.0.1:8000/hr/attendance/create"],
    ["GET", "http://127.0.0.1:8000/hr/leave-requests"],
    ["GET", "http://127.0.0.1:8000/hr/leave-requests/create"],
    ["GET", "http://127.0.0.1:8000/hr/loans"],
    ["GET", "http://127.0.0.1:8000/hr/loans/create"],
    ["GET", "http://127.0.0.1:8000/hr/payroll"],
    ["GET", "http://127.0.0.1:8000/hr/payroll/create"],
    // Accounting
    ["GET", "http://127.0.0.1:8000/accounting/chart-of-accounts"],
    ["GET", "http://127.0.0.1:8000/accounting/chart-of-accounts/create"],
    ["GET", "http://127.0.0.1:8000/accounting/journal-entries"],
    ["GET", "http://127.0.0.1:8000/accounting/journal-entries/create"],
    ["GET", "http://127.0.0.1:8000/accounting/transactions"],
    ["GET", "http://127.0.0.1:8000/accounting/transactions/create"],
    ["GET", "http://127.0.0.1:8000/accounting/invoices"],
    ["GET", "http://127.0.0.1:8000/accounting/invoices/create"],
    ["GET", "http://127.0.0.1:8000/accounting/budgets"],
    ["GET", "http://127.0.0.1:8000/accounting/budgets/create"],
    ["GET", "http://127.0.0.1:8000/accounting/cost-centers"],
    ["GET", "http://127.0.0.1:8000/accounting/cost-centers/create"],
    ["GET", "http://127.0.0.1:8000/accounting/fixed-assets"],
    ["GET", "http://127.0.0.1:8000/accounting/fixed-assets/create"],
    ["GET", "http://127.0.0.1:8000/accounting/reports/trial-balance"],
    ["GET", "http://127.0.0.1:8000/accounting/reports/profit-loss"],
    ["GET", "http://127.0.0.1:8000/accounting/reports/balance-sheet"],
    ["GET", "http://127.0.0.1:8000/accounting/reports/cash-flow"],
    ["GET", "http://127.0.0.1:8000/accounting/reports/vat"],
    // Inventory
    ["GET", "http://127.0.0.1:8000/inventory/items"],
    ["GET", "http://127.0.0.1:8000/inventory/items/create"],
    ["GET", "http://127.0.0.1:8000/inventory/warehouses"],
    ["GET", "http://127.0.0.1:8000/inventory/warehouses/create"],
    ["GET", "http://127.0.0.1:8000/inventory/vendors"],
    ["GET", "http://127.0.0.1:8000/inventory/vendors/create"],
    ["GET", "http://127.0.0.1:8000/inventory/purchase-requisitions"],
    ["GET", "http://127.0.0.1:8000/inventory/purchase-requisitions/create"],
    ["GET", "http://127.0.0.1:8000/inventory/purchase-orders"],
    ["GET", "http://127.0.0.1:8000/inventory/purchase-orders/create"],
    ["GET", "http://127.0.0.1:8000/inventory/goods-received-notes"],
    ["GET", "http://127.0.0.1:8000/inventory/goods-received-notes/create"],
    ["GET", "http://127.0.0.1:8000/inventory/stock-movements"],
    ["GET", "http://127.0.0.1:8000/inventory/stock-movements/create"],
    // CRM
    ["GET", "http://127.0.0.1:8000/crm/guests"],
    ["GET", "http://127.0.0.1:8000/crm/loyalty"],
    ["GET", "http://127.0.0.1:8000/crm/campaigns"],
    ["GET", "http://127.0.0.1:8000/crm/feedback"],
    // Transport
    ["GET", "http://127.0.0.1:8000/transport/vehicles"],
    ["GET", "http://127.0.0.1:8000/transport/vehicles/create"],
    ["GET", "http://127.0.0.1:8000/transport/drivers"],
    ["GET", "http://127.0.0.1:8000/transport/drivers/create"],
    ["GET", "http://127.0.0.1:8000/transport/bookings"],
    ["GET", "http://127.0.0.1:8000/transport/bookings/create"],
    // Banquet
    ["GET", "http://127.0.0.1:8000/banquet/halls"],
    ["GET", "http://127.0.0.1:8000/banquet/halls/create"],
    ["GET", "http://127.0.0.1:8000/banquet/event-booking"],
    ["GET", "http://127.0.0.1:8000/banquet/event-booking/create"],
    ["GET", "http://127.0.0.1:8000/banquet/event-resources"],
    ["GET", "http://127.0.0.1:8000/banquet/event-resources/create"],
    // Recreation
    ["GET", "http://127.0.0.1:8000/recreation/activities"],
    ["GET", "http://127.0.0.1:8000/recreation/activities/create"],
    ["GET", "http://127.0.0.1:8000/recreation/bookings"],
    ["GET", "http://127.0.0.1:8000/recreation/bookings/create"],
    // Reports
    ["GET", "http://127.0.0.1:8000/reports/executive"],
    ["GET", "http://127.0.0.1:8000/reports/occupancy"],
    ["GET", "http://127.0.0.1:8000/reports/revenue"],
];

$success = 0;
$errors = [];

foreach ($routes as $route) {
    $method = $route[0];
    $url = $route[1];
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "X-Inertia: true",
        "X-Inertia-Version: $inertiaVersion",
    ]);
    curl_setopt($ch, CURLOPT_COOKIE, "sks-inn-resort-erp-session=" . $encryptedSession);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers = substr($result, 0, $headerSize);
    $body = substr($result, $headerSize);
    
    $path = parse_url($url, PHP_URL_PATH);
    
    if ($httpCode >= 200 && $httpCode < 400) {
        $success++;
        echo "[OK] $httpCode $path\n";
    } else {
        $errorInfo = ["code" => $httpCode, "path" => $path];
        // Extract error message from body
        if (preg_match('/<title>(.*?)<\/title>/', $body, $m)) {
            $errorInfo["title"] = trim($m[1]);
        }
        if (preg_match('/<h1[^>]*>(.*?)<\/h1>/s', $body, $m)) {
            $errorInfo["heading"] = trim(strip_tags($m[1]));
        }
        // Check for Inertia error page data
        if (preg_match('/data-page="([^"]+)"/', $body, $m)) {
            $decoded = json_decode(html_entity_decode($m[1]), true);
            if (isset($decoded['props']['errors']) && !empty($decoded['props']['errors'])) {
                $errorInfo["inertia_errors"] = $decoded['props']['errors'];
            }
        }
        // Check for 500 error details
        if ($httpCode == 500 && preg_match('/message["\':]\s*["\']([^"\']+)["\']/', $body, $m)) {
            $errorInfo["message"] = $m[1];
        }
        if ($httpCode == 500 && preg_match('/file["\':]\s*["\']([^"\']+)["\']/', $body, $m)) {
            $errorInfo["file"] = $m[1];
        }
        if ($httpCode == 500 && preg_match('/line["\':]\s*(\d+)/', $body, $m)) {
            $errorInfo["line"] = $m[1];
        }
        $errors[] = $errorInfo;
        echo "[ERR] $httpCode $path\n";
    }
}

curl_close($ch);

echo "\n========================================\n";
echo "Total: " . count($routes) . ", OK: $success, Errors: " . count($errors) . "\n";
echo "========================================\n\n";

if (!empty($errors)) {
    echo "ERROR DETAILS:\n";
    foreach ($errors as $e) {
        echo "---\n";
        echo "Path: " . $e["path"] . "\n";
        echo "HTTP Code: " . $e["code"] . "\n";
        if (isset($e["title"])) echo "Title: " . $e["title"] . "\n";
        if (isset($e["heading"])) echo "Heading: " . $e["heading"] . "\n";
        if (isset($e["message"])) echo "Error: " . $e["message"] . "\n";
        if (isset($e["file"])) echo "File: " . $e["file"] . "\n";
        if (isset($e["line"])) echo "Line: " . $e["line"] . "\n";
        if (isset($e["inertia_errors"])) echo "Inertia Errors: " . json_encode($e["inertia_errors"]) . "\n";
    }
}

$request->session()->save();
$kernel->terminate($request, $response);

<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== USERS & ROLES ===\n";
foreach (App\Models\User::with('roles')->get() as $u) {
    $roles = $u->roles->pluck('name')->join(', ');
    echo "{$u->id}: {$u->name} [{$roles}]\n";
}

echo "\n=== HOUSEKEEPING STAFF USERS ===\n";
$staff = App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'housekeeping-staff'))->get();
foreach ($staff as $u) {
    echo "{$u->id}: {$u->name}\n";
}

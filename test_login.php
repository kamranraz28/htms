<?php
define('LARAVEL_START', microtime(true));

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$user = App\Models\User::where('email', 'admin@sksinn.com')->first();
if ($user) {
    echo "User found: " . $user->name . " (ID: " . $user->id . ")\n";
    Auth::login($user);
    $session = session()->getId();
    echo "Session ID: " . $session . "\n";
    
    // Get the CSRF token from session
    echo "CSRF Token: " . csrf_token() . "\n";
    
    // Save the session
    $request->session()->save();
    
    // Output session data
    $payload = $request->session()->all();
    echo "Session data:\n";
    print_r($payload);
} else {
    echo "User not found\n";
}

$kernel->terminate($request, $response);

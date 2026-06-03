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
    Auth::login($user);
    $sessionId = session()->getId();
    $csrfToken = csrf_token();
    
    // Manually encrypt the session ID the same way Laravel does
    $encrypter = $app->make(Illuminate\Encryption\Encrypter::class);
    $encrypted = $encrypter->encrypt($sessionId, false);
    
    echo "SESSION_ID=" . $sessionId . "\n";
    echo "CSRF_TOKEN=" . $csrfToken . "\n";
    echo "ENCRYPTED_SESSION=" . $encrypted . "\n";
    
    $request->session()->save();
}

$kernel->terminate($request, $response);

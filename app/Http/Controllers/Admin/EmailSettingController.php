<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Response;

class EmailSettingController extends Controller
{
    public function index(): Response
    {
        $this->authorize('configureEmail');

        return $this->renderInertia('Admin/EmailSettings/Index', [
            'config' => [
                'mail_driver' => config('mail.default'),
                'mail_host' => config('mail.mailers.smtp.host'),
                'mail_port' => config('mail.mailers.smtp.port'),
                'mail_username' => config('mail.mailers.smtp.username'),
                'mail_encryption' => config('mail.mailers.smtp.encryption'),
                'mail_from_address' => config('mail.from.address'),
                'mail_from_name' => config('mail.from.name'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorize('configureEmail');
        $validated = $request->validate([
            'mail_driver' => 'required|string|in:smtp,sendmail,log,mail',
            'mail_host' => 'required_if:mail_driver,smtp|string|max:255',
            'mail_port' => 'required_if:mail_driver,smtp|integer',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'nullable|string|in:tls,ssl,null',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name' => 'required|string|max:255',
        ]);

        $this->updateEnvFile($validated);

        return $this->redirectBack('Email settings updated successfully');
    }

    public function test(Request $request): RedirectResponse
    {
        $this->authorize('configureEmail');
        $request->validate(['email' => 'required|email']);

        try {
            Mail::raw('Test email from SKS Inn Resort ERP', function ($message) use ($request) {
                $message->to($request->email)->subject('Test Email');
            });

            return $this->redirectBack('Test email sent successfully');
        } catch (\Exception $e) {
            return $this->redirectBack('Failed to send test email: ' . $e->getMessage(), 'error');
        }
    }

    protected function updateEnvFile(array $values): void
    {
        $envFile = base_path('.env');
        foreach ($values as $key => $value) {
            $envKey = strtoupper($key);
            if ($value === 'null') {
                $value = '';
            }
            file_put_contents($envFile, preg_replace(
                "/^{$envKey}=.*/m",
                "{$envKey}={$value}",
                file_get_contents($envFile)
            ));
        }
    }
}

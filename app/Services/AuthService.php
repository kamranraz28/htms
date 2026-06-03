<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService extends BaseService
{
    public function __construct(
        protected UserRepository $userRepo,
    ) {}

    public function login(array $credentials): array
    {
        return $this->tryCatch(function () use ($credentials) {
            $user = $this->userRepo->findByEmail($credentials['email']);

            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                return $this->error('Invalid credentials', null, 401);
            }

            if (!empty($credentials['two_factor_code'])) {
                $verified = $this->verifyTwoFactor($user, $credentials['two_factor_code']);
                if (!$verified['success']) {
                    return $verified;
                }
            }

            $token = $user->createToken('auth-token')->plainTextToken;

            return $this->success([
                'user'         => $user->load('roles', 'permissions'),
                'access_token' => $token,
                'token_type'   => 'Bearer',
            ], 'Login successful');
        });
    }

    public function logout(): array
    {
        try {
            auth()->user()->currentAccessToken()->delete();
            return $this->success(null, 'Logged out successfully');
        } catch (\Throwable $e) {
            return $this->error('Logout failed: ' . $e->getMessage());
        }
    }

    public function refreshToken(): array
    {
        try {
            $user = auth()->user();
            $user->currentAccessToken()->delete();
            $token = $user->createToken('auth-token')->plainTextToken;

            return $this->success([
                'access_token' => $token,
                'token_type'   => 'Bearer',
            ], 'Token refreshed');
        } catch (\Throwable $e) {
            return $this->error('Token refresh failed: ' . $e->getMessage());
        }
    }

    public function twoFactorChallenge($user): array
    {
        try {
            $code = random_int(100000, 999999);
            $user->update(['two_factor_code' => Hash::make($code), 'two_factor_expires_at' => now()->addMinutes(10)]);

            // Send code via email/SMS
            // Mail::to($user->email)->send(new TwoFactorCodeMail($code));

            return $this->success(['expires_in' => 10], 'Two-factor code sent');
        } catch (\Throwable $e) {
            return $this->error('Failed to send 2FA code: ' . $e->getMessage());
        }
    }

    public function verifyTwoFactor($user, $code): array
    {
        if (!$user->two_factor_code || now()->greaterThan($user->two_factor_expires_at)) {
            return $this->error('Two-factor code expired or not found', null, 401);
        }

        if (!Hash::check($code, $user->two_factor_code)) {
            return $this->error('Invalid two-factor code', null, 401);
        }

        $user->update(['two_factor_code' => null, 'two_factor_expires_at' => null]);

        return $this->success(null, 'Two-factor verification successful');
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $result = $this->authService->apiLogin($validated['email'], $validated['password']);

        if (!$result['success']) {
            return $this->jsonError($result['message'], null, 401);
        }

        return $this->jsonSuccess($result['data'], 'Login successful');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->jsonSuccess(null, 'Logged out successfully');
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:50',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        $token = $user->createToken('api-token')->plainTextToken;

        return $this->jsonSuccess(['user' => $user, 'token' => $token], 'Registration successful', 201);
    }

    public function refresh(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        $token = $request->user()->createToken('api-token')->plainTextToken;

        return $this->jsonSuccess(['token' => $token], 'Token refreshed');
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($validated);

        return $status === Password::RESET_LINK_SENT
            ? $this->jsonSuccess(null, 'Reset link sent to your email')
            : $this->jsonError('Unable to send reset link', null, 400);
    }

    public function user(Request $request): JsonResponse
    {
        return $this->jsonSuccess($request->user()->load('roles', 'permissions', 'property', 'branch'));
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginUserRequest;
use App\Http\Requests\Api\RegisterUserRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponses;

    // User Registration
    public function register(RegisterUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = Auth::guard('api')->login($user);

        return $this->ok(
            'Registered successfully',
            $this->formatToken($token, $user)
        );
    }

    // User Login
    public function login(LoginUserRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return $this->error('Invalid credentials', 401);
        }

        $user = Auth::guard('api')->user();

        return $this->ok(
            'Login successful',
            $this->formatToken($token, $user)
        );
    }

    // Get authenticated user
    public function me()
    {
        return $this->ok(
            'User retrieved',
            Auth::guard('api')->user()
        );
    }

    // Refresh token
    public function refresh()
    {
        $guard = Auth::guard('api');
        $token = $guard->refresh();
        $user = $guard->user();

        return $this->ok(
            'Token refreshed',
            $this->formatToken($token, $user)
        );
    }

    // Logout
    public function logout()
    {
        Auth::guard('api')->logout();

        return $this->ok('Successfully logged out', null);
    }

    // Format token response with abilities
    protected function formatToken(string $token, User $user): array
    {
        $abilities = $user->is_manager
            ? ['create', 'update', 'delete']
            : ['update-own', 'delete-own'];

        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
            'abilities' => $abilities,
        ];
    }
}
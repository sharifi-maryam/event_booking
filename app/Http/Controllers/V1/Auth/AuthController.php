<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\LoginRequest;
use App\Http\Requests\V1\Auth\RegisterRequest;
use App\Http\Resources\V1\Auth\UserResource;
use App\Models\V1\User\User;
use App\Repositories\V1\User\UserRepository;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        protected UserRepository $userRepository,
    )
    {
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return ApiResponse::success([
            'message' => __('auth.logged_out'),
        ]);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = $this->userRepository->findByEmail($request->email);

        if (!$user || !Hash::check($request->password, $user->password)) {
            return ApiResponse::errorCode('UNAUTHORIZED');
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return ApiResponse::success([
            'message' => __('auth.logged_in'),
            'token' => $token,
            'role' => $user->role
        ]);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->userRepository->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => trim($request->password),
            'role' => User::ROLE_USER,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return ApiResponse::success([
            'message' => __('auth.registered'),
            'token' => $token,
            'user' => new UserResource($user),
        ], 201);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
<<<<<<< HEAD
use Illuminate\Http\Request;

class AuthUserApiController extends Controller
{
    //
}
=======
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthUserApiController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $otp = (string) rand(1000, 9999);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'otp_code' => $otp,
        ]);

        return response()->json([
            'message'  => 'Registrasi berhasil. Verifikasi OTP diperlukan.',
            'otp_demo' => $otp,
            'user'     => $user,
        ], 201);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp'   => ['required', 'digits:4'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->otp_code !== (string) $request->otp) {
            return response()->json([
                'message' => 'Email atau kode OTP tidak valid.',
            ], 422);
        }

        $user->update([
            'email_verified_at' => now(),
            'otp_code'          => null,
        ]);

        return response()->json([
            'message' => 'Email berhasil diverifikasi.',
            'user'    => $user,
        ]);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $fieldType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $user = User::where($fieldType, $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Kredensial login salah.',
            ], 401);
        }

        if (is_null($user->email_verified_at)) {
            return response()->json([
                'message' => 'Email belum diverifikasi.',
            ], 403);
        }

        $token = $user->createToken('klinik-pratama-tanjung')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => User::latest()->get(),
        ]);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'password'          => Hash::make($request->password),
            'email_verified_at' => $request->boolean('verified') ? now() : null,
        ]);

        return response()->json([
            'message' => 'User berhasil dibuat.',
            'data'    => $user,
        ], 201);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'data' => $user,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $data = [
            'name'              => $request->name,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'email_verified_at' => $request->boolean('verified')
                ? ($user->email_verified_at ?? now())
                : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'message' => 'User berhasil diperbarui.',
            'data'    => $user->fresh(),
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($request->user()?->id === $user->id) {
            return response()->json([
                'message' => 'Tidak dapat menghapus akun sendiri.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus.',
        ]);
    }
}
>>>>>>> origin/feat/login_register

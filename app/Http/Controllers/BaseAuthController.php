<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use function Laravel\Prompts\warning;

abstract class BaseAuthController extends Controller
{
    abstract protected function getRole(): string; // this method will be implemented in the child controllers to return the role of the user (Customer or Admin)

    public function Register(RegisterRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $this->getRole(), // this is the only difference between Customer and Admin controllers, so we will implement it in the BaseAuthController and override it in the child controllers
            ]);

            $user->assignRole($this->getRole());

            $user->sendEmailVerificationNotification();
            $Token = $user->createToken(
                'auth_token',
                ['*'],
                now()->addDays(7)
            )->plainTextToken;

            DB::commit(); // ✅ كل حاجة تمام — احفظ

            return response()->json([
                'message' => 'User registered successfully',
                'user' => $user,
                'token' => $Token
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack(); // ❌ في غلط — امسح كل حاجة

            return response()->json([
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function Login(LoginRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {

            return response()->json([
                'message' => 'Invalid email or password'
            ], 401);

        }

        if ($user->type !== $this->getRole()) {
            warning('this is user data: ' . $user);
            warning('Unauthorized access attempt by user ID: ' . $user->id . ' and this is getRole method value: ' . $this->getRole());
            return response()->json(['message' => 'Unauthorized Access'], 403);
        }

        $user->tokens()->delete();

        $Token = $user->createToken(
            'auth_token',
            ['*'],
            now()->addDays(7)
        )->plainTextToken;

        return response()->json([
            'message' => 'User logged in successfully',
            'user' => $user,
            'token' => $Token
        ], 200);
    }

    public function Logout(Request $request)
    {

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'User logged out successfully'
        ], 200);
    }

    public function User(Request $request)
    {
        $user = auth()->user();

        if ($user->type !== $this->getRole()) {
            return response()->json(['message' => 'Unauthorized Access'], 403);
        }

        return response()->json([
            'message' => 'User retrieved successfully',
            'user' => $user
        ], 200);
    }

    public function Refresh(Request $request)
    {
        $user = auth()->user();

        $user->tokens()->delete();

        $Token = $user->createToken(
            'auth_token',
            ['*'],
            now()->addDays(7)
        )->plainTextToken;

        return response()->json([
            'message' => 'Token refreshed successfully',
            'token' => $Token
        ], 200);
    }


    public function ForgetPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status !== Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json(['message' => 'Reset password email sent successfully'], 200);
    }

    public function ResetForgetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Invalid or expired token'], 400);
        }

        return response()->json(['message' => 'Password reset successfully'], 200);
    }

    public function verifyEmailConfirm(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return response()->json(['message' => 'Invalid verification link'], 400);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => 'Email already verified'], 400);
        }

        $user->markEmailAsVerified();

        return response()->json(['message' => 'Email verified successfully'], 200);
    }
}

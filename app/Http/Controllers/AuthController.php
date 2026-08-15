<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Otp;
use App\Mail\ResetPasswordOtpMail;
use App\Mail\VerifyEmailOtpMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return $this->errorResponse('Invalid credentials', 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
        ], 'Login successful', 200);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone_number' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'lat' => 'required|string|max:255',
            'lng' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'password' => 'required|string|min:8',
        ]);

        // Create the user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'client', // Default role
        ]);

        // Create profile
        $user->profile()->create([
            'phone_number' => $validated['phone_number'],
            'address' => $validated['address'],
            'lat' => $validated['lat'],
            'lng' => $validated['lng'],
            'city_id' => $validated['city_id'],
        ]);

        // Generate email verification OTP
        $code = sprintf("%06d", mt_rand(100000, 999999));
        Otp::updateOrCreate(
            ['email' => $user->email, 'type' => 'email_verification'],
            [
                'code' => $code,
                'expires_at' => now()->addHours(24),
            ]
        );

        // Send email
        Mail::to($user->email)->send(new VerifyEmailOtpMail($code));

        return $this->successResponse($user, 'User registered successfully. Verification email sent.', 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->successResponse(null, 'Logged out successfully', 200);
    }

    public function forgetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $code = sprintf("%06d", mt_rand(100000, 999999));
        Otp::updateOrCreate(
            ['email' => $request->email, 'type' => 'password_reset'],
            [
                'code' => $code,
                'expires_at' => now()->addMinutes(15),
            ]
        );

        Mail::to($request->email)->send(new ResetPasswordOtpMail($code));

        return $this->successResponse(null, 'Reset OTP sent successfully to your email', 200);
    }

    public function validateOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
        ]);

        $otpRecord = Otp::where('email', $request->email)
            ->where('type', 'password_reset')
            ->first();

        if (!$otpRecord || $otpRecord->code !== $request->otp || $otpRecord->isExpired()) {
            return $this->errorResponse('Invalid or expired OTP', 400);
        }

        return $this->successResponse(null, 'OTP is valid', 200);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $otpRecord = Otp::where('email', $request->email)
            ->where('type', 'password_reset')
            ->first();

        if (!$otpRecord || $otpRecord->code !== $request->otp || $otpRecord->isExpired()) {
            return $this->errorResponse('Invalid or expired OTP', 400);
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete used OTP
        $otpRecord->delete();

        return $this->successResponse(null, 'Password has been reset successfully', 200);
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $user = $request->user();

        $otpRecord = Otp::where('email', $user->email)
            ->where('type', 'email_verification')
            ->first();

        if (!$otpRecord || $otpRecord->code !== $request->otp || $otpRecord->isExpired()) {
            return $this->errorResponse('Invalid or expired OTP', 400);
        }

        $user->email_verified_at = now();
        $user->save();

        // Delete used OTP
        $otpRecord->delete();

        return $this->successResponse($user, 'Email verified successfully', 200);
    }

    public function resendVerificationEmail(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->errorResponse('Email is already verified', 400);
        }

        $code = sprintf("%06d", mt_rand(100000, 999999));
        Otp::updateOrCreate(
            ['email' => $user->email, 'type' => 'email_verification'],
            [
                'code' => $code,
                'expires_at' => now()->addHours(24),
            ]
        );

        Mail::to($user->email)->send(new VerifyEmailOtpMail($code));

        return $this->successResponse(null, 'Verification code sent successfully to your email', 200);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Mail\VerifyEmail;
use App\Mail\ResetPassword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:6|confirmed',
                'mobile_number' => 'nullable|string|max:20',
                'gst_number' => 'nullable|string|max:50',
                'company_name' => 'nullable|string|max:255',
                'complete_address' => 'nullable|string',
                'delivery_address' => 'nullable|string',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'mobile_number' => $validated['mobile_number'] ?? null,
                'gst_number' => $validated['gst_number'] ?? null,
                'company_name' => $validated['company_name'] ?? null,
                'complete_address' => $validated['complete_address'] ?? null,
                'delivery_address' => $validated['delivery_address'] ?? null,
                'is_active' => 0,
            ]);

            // Send verification email. If sending fails the account still exists,
            // so the app can retry with /auth/resend-verification.
            $emailSent = $this->sendVerificationEmail($user);

            return response()->json([
                'success' => true,
                'message' => $emailSent
                    ? 'Registration successful. Please check your email to verify your account.'
                    : 'Registration successful, but we could not send the verification email. Please use "Resend verification email" or try again later.',
                'email_sent' => $emailSent,
                'data' => [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'mobile_number' => $user->mobile_number,
                    'gst_number' => $user->gst_number,
                    'company_name' => $user->company_name,
                    'complete_address' => $user->complete_address,
                    'delivery_address' => $user->delivery_address,
                ],
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            // Attempt to authenticate with JWT
            $token = Auth::guard('api')->attempt($credentials);

            if (!$token) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid email or password',
                    'errors' => [],
                ], 401);
            }

            $user = Auth::guard('api')->user();

            // Check if account is active (email verified)
            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please verify your email address before logging in. Check your inbox for a verification link.',
                    'errors' => ['email' => ['Email not verified']],
                ], 403);
            }

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'expires_in' => auth('api')->factory()->getTTL() * 60,
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Get current user profile
     */
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'User retrieved successfully',
            'data' => Auth::guard('api')->user(),
        ]);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::guard('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful',
            'data' => [],
        ]);
    }

    /**
     * Verify user email
     */
    public function verifyEmail(Request $request, $id, $hash)
    {
        try {
            $user = User::findOrFail($id);

            if ($user->hasVerifiedEmail()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Email already verified',
                    'data' => ['email_verified' => true],
                ]);
            }

            if (!hash_equals($hash, sha1($user->email))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid verification link',
                    'data' => [],
                ], 400);
            }

            $user->markEmailAsVerified();
            $user->update(['is_active' => 1]);

            return response()->json([
                'success' => true,
                'message' => 'Email verified successfully. You can now log in.',
                'data' => [
                    'email_verified' => true,
                    'user' => $user,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Verification failed',
                'data' => [],
            ], 400);
        }
    }

    /**
     * Resend verification email
     */
    public function resendVerification(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with that email address.',
            ], 404);
        }

        if ($user->is_active || $user->hasVerifiedEmail()) {
            return response()->json([
                'success' => true,
                'message' => 'Email already verified. You can sign in now.',
                'data' => ['email_verified' => true],
            ]);
        }

        if (!$this->sendVerificationEmail($user)) {
            return response()->json([
                'success' => false,
                'message' => 'We could not send the verification email right now. Please try again later.',
            ], 503);
        }

        return response()->json([
            'success' => true,
            'message' => 'Verification email sent to ' . $user->email,
            'data' => ['email' => $user->email],
        ]);
    }

    /**
     * Send the verification email (link opens the website's verify page).
     * Returns false and logs the reason if sending fails.
     */
    private function sendVerificationEmail(User $user): bool
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(24),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        try {
            Mail::to($user->email)->send(new VerifyEmail($user, $verificationUrl));
        } catch (\Throwable $e) {
            Log::error('Verification email failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            Log::error('Verification email was NOT delivered: MAIL_MAILER is "' . config('mail.default') . '". Set SMTP settings in .env.', [
                'user_id' => $user->id,
            ]);
        }

        return true;
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'mobile_number' => 'nullable|string|max:20',
                'gst_number' => 'nullable|string|max:255',
                'company_name' => 'nullable|string|max:255',
                'complete_address' => 'nullable|string',
                'delivery_address' => 'nullable|string',
            ]);

            // Email cannot be changed - explicitly exclude it
            $validated = collect($validated)->except(['email'])->toArray();

            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => $user,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Profile update failed',
                'errors' => ['error' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * Change user password
     */
    public function changePassword(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();

            $validated = $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:6|confirmed',
            ]);

            // Check current password
            if (!Hash::check($validated['current_password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect',
                    'errors' => [],
                ], 422);
            }

            // Update password
            $user->update([
                'password' => Hash::make($validated['new_password']),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully',
                'data' => [],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Password change failed',
                'errors' => ['error' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * Forgot password - generate and send new password
     */
    public function forgotPassword(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email|exists:users',
            ]);

            $user = User::where('email', $validated['email'])->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                    'errors' => [],
                ], 404);
            }

            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your account is not yet verified. Please check your inbox and click the verification link first.',
                    'errors' => ['email' => ['Account not verified']],
                ], 403);
            }

            // Generate a random 6-digit password
            $newPassword = strval(random_int(100000, 999999));

            // Update user password
            $user->update([
                'password' => Hash::make($newPassword),
            ]);

            // Send email with new password
            Mail::to($user->email)->send(new ResetPassword($user, $newPassword));

            return response()->json([
                'success' => true,
                'message' => 'Password reset successful. Check your email for the new password.',
                'data' => [
                    'email' => $user->email,
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Password reset failed',
                'errors' => ['error' => $e->getMessage()],
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerifyEmail;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class RegisterController extends Controller
{
    public function __construct(private CartService $cartService)
    {
    }

    public function showRegisterForm(Request $request)
    {
        return view('auth.register', $this->generateCaptcha($request));
    }

    /**
     * Generate a simple arithmetic captcha, store the answer in the session
     * and return the operands for the view.
     */
    private function generateCaptcha(Request $request): array
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);

        $request->session()->put('captcha_answer', $a + $b);

        return ['captchaA' => $a, 'captchaB' => $b];
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'mobile_number' => 'required|max:20',
            'password' => 'required|min:6|confirmed',
            'gst_number' => 'nullable|max:255',
            'company_name' => 'nullable|max:255',
            'complete_address' => 'nullable|max:500',
            'delivery_address' => 'nullable|max:500',
            'captcha' => ['required', 'integer', function ($attribute, $value, $fail) use ($request) {
                $answer = $request->session()->get('captcha_answer');

                if ($answer === null || (int) $value !== (int) $answer) {
                    $fail('The security check answer is incorrect. Please try again.');
                }
            }],
        ]);

        // Invalidate the captcha so the same answer cannot be reused.
        $request->session()->forget('captcha_answer');

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'mobile_number' => $validated['mobile_number'],
            'gst_number' => $validated['gst_number'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'complete_address' => $validated['complete_address'] ?? null,
            'delivery_address' => $validated['delivery_address'] ?? null,
            'is_active' => 0,
        ]);

        // Generate verification URL
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(24),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        // Send verification email
        Mail::to($user->email)->send(new VerifyEmail($user, $verificationUrl));

        // Do NOT auto-login - user must verify email first
        return redirect('/email/verify-notice')
            ->with('email', $user->email)
            ->with('message', 'Registration successful! Please check your email to verify your account.');
    }

    public function showSuccessMessage()
    {
        return view('auth.register-success');
    }
}

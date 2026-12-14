<?php

namespace App\Http\Controllers;

use App\Mail\ContactEnquiry;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        $products = Product::active()->orderBy('name')->get(['id', 'name']);

        $this->generateCaptcha();

        return view('contact', compact('products'));
    }

    /**
     * Generate a simple arithmetic captcha and store the operands in the
     * session (the contact view reads captcha_num1 / captcha_num2).
     */
    private function generateCaptcha(): void
    {
        session([
            'captcha_num1' => random_int(1, 9),
            'captcha_num2' => random_int(1, 9),
        ]);
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'phone'       => 'required|string|max:20',
            'description' => 'required|string|max:2000',
            'products'    => 'nullable|array',
            'products.*'  => 'integer|exists:products,id',
            'captcha'     => ['required', 'integer', function ($attribute, $value, $fail) use ($request) {
                $expected = (int) $request->session()->get('captcha_num1')
                    + (int) $request->session()->get('captcha_num2');

                if (! $request->session()->has('captcha_num1') || (int) $value !== $expected) {
                    $fail('The security check answer is incorrect. Please try again.');
                }
            }],
        ]);

        // Invalidate the captcha so the same answer cannot be reused.
        $request->session()->forget(['captcha_num1', 'captcha_num2']);

        $selectedProducts = [];
        if (!empty($validated['products'])) {
            $selectedProducts = Product::whereIn('id', $validated['products'])->pluck('name')->toArray();
        }

        Mail::to(config('app.admin_email'))->bcc('greenmediamail@gmail.com')->send(
            new ContactEnquiry($validated, $selectedProducts)
        );

        return back()->with('success', 'Thank you for contacting us! We will get back to you shortly.');
    }
}

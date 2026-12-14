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
        $products = Product::orderBy('name')->get(['id', 'name']);
        return view('contact', compact('products'));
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
        ]);

        $selectedProducts = [];
        if (!empty($validated['products'])) {
            $selectedProducts = Product::whereIn('id', $validated['products'])->pluck('name')->toArray();
        }

        // Mail::to(config('app.admin_email'))->send(
        //     new ContactEnquiry($validated, $selectedProducts)
        // );
        Mail::to(config('app.admin_email'))
        ->cc('gmtdeveloper1@gmail.com')              
        ->bcc('greenmedialeads@gmail.com')            
        ->send(new ContactEnquiry($validated, $selectedProducts));

        return back()->with('success', 'Thank you for contacting us! We will get back to you shortly.');
    }
}

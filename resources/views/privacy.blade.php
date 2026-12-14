@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')
<div class="bg-gradient-to-r from-brand to-brand-dark text-gray-900 py-16">


    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row md:items-center justify-between gap-4">

        <h1 class="text-3xl font-bold text-gray-900">Privacy Policy</h1>

        <ol class="flex items-center space-x-4 text-sm text-gray-700 pr-4">
            <li>
                <a href="{{ route('home') }}" class="hover:text-gray-900 transition-colors">Home</a>
            </li>
            &nbsp;&nbsp;&nbsp;
            <li class="flex items-center text-blue-300">
                <span class="mx-2">/</span>
                &nbsp;&nbsp;&nbsp;
                <span class="text-gray-900 font-medium">Privacy Policy</span>
            </li>
        </ol>

    </div>

</div>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 flex justify-center">
    <div class="bg-white rounded-lg shadow-md p-8 ">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Privacy Policy</h1>

        <div class="prose prose-lg max-w-none text-gray-700 space-y-6">
            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">Introduction</h2>
                <p>
                    Welcome to Plast India. We are committed to protecting your privacy and ensuring you have a positive
                    experience on our website. This Privacy Policy explains how we collect, use, disclose, and safeguard
                    your information.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">1. Information We Collect</h2>
                <p>We may collect information about you in a variety of ways. The information we may collect on the Site
                    includes:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Personal Data:</strong> Name, email address, phone number, delivery address, and payment
                        information when you create an account or place an order.</li>
                    <li><strong>Device Information:</strong> IP address, browser type, operating system, and pages
                        visited.</li>
                    <li><strong>Usage Data:</strong> Information about your interactions with our website and products.
                    </li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">2. How We Use Your Information</h2>
                <p>We use the information we collect in the following ways:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>To process your orders and send related information</li>
                    <li>To email regarding your account or order</li>
                    <li>To improve our website and services</li>
                    <li>To respond to your inquiries and customer service requests</li>
                    <li>To administer contests, promotions, and surveys</li>
                    <li>To comply with legal obligations</li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">3. Disclosure of Your Information</h2>
                <p>We may share your information with:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Service providers who assist us in operating our website and conducting our business</li>
                    <li>Law enforcement when required by law</li>
                    <li>Third parties when required by law or to protect our rights</li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">4. Security of Your Information</h2>
                <p>
                    We use administrative, technical, and physical security measures to protect your personal
                    information. However, no method of transmission over the Internet or electronic storage is 100%
                    secure.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">5. Your Rights</h2>
                <p>You have the right to:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Access your personal information</li>
                    <li>Correct inaccurate information</li>
                    <li>Request deletion of your information</li>
                    <li>Opt-out of marketing communications</li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">6. Contact Us</h2>
                <p>
                    If you have questions about this Privacy Policy, please contact us at:
                    <br><strong>Email:</strong> sharadjaswani@yahoo.in
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">7. Changes to This Privacy Policy</h2>
                <p>
                    We may update this Privacy Policy from time to time. Any changes will be posted on this page with an
                    updated effective date.
                </p>
            </section>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200">
            <p class="text-gray-600 text-sm">
                <strong>Last Updated:</strong> March 26, 2026
            </p>
        </div>
    </div>
</div>
@endsection
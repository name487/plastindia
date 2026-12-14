@extends('layouts.app')

@section('title', 'Terms & Conditions')

@section('content')
<div class="bg-gradient-to-r from-brand to-brand-dark text-gray-900 py-16">


    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row md:items-center justify-between gap-4">

        <h1 class="text-3xl font-bold text-gray-900">Terms & Conditions</h1>

        <ol class="flex items-center space-x-4 text-sm text-gray-700 pr-4">
            <li>
                <a href="{{ route('home') }}" class="hover:text-gray-900 transition-colors">Home</a>
            </li>
            &nbsp;&nbsp;&nbsp;
            <li class="flex items-center text-blue-300">
                <span class="mx-2">/</span>
                &nbsp;&nbsp;&nbsp;
                <span class="text-gray-900 font-medium">Terms & Conditions</span>
            </li>
        </ol>

    </div>

</div>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 flex justify-center">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Terms & Conditions</h1>

        <div class="prose prose-lg max-w-none text-gray-700 space-y-6">
            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">1. Agreement to Terms</h2>
                <p>
                    By accessing and using this website, you accept and agree to be bound by the terms and provision of
                    this agreement. If you do not agree to abide by the above, please do not use this service.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">2. Use License</h2>
                <p>
                    Permission is granted to temporarily download one copy of the materials (information or software)
                    from Plast India's website for personal, non-commercial transitory viewing only.</p>
                <p>This is the grant
                    of a license, not a transfer of title, and under this license you may not:
                </p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Modifying or copying the materials</li>
                    <li>Using the materials for any commercial purpose or for any public display</li>
                    <li>Attempting to decompile or reverse engineer any software contained on the website</li>
                    <li>Removing any copyright or other proprietary notations from the materials</li>
                    <li>Transferring the materials to another person or "mirroring" the materials on any other server
                    </li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">3. Disclaimer</h2>
                <p>
                    The materials on Plast India's website are provided on an 'as is' basis. Plast India makes no
                    warranties, expressed or implied, and hereby disclaims and negates all other warranties including,
                </p>

                <p>without limitation, implied warranties or conditions of merchantability, fitness for a particular
                    purpose, or non-infringement of intellectual property or other violation of rights.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">4. Limitations</h2>
                <p>
                    In no event shall Plast India or its suppliers be liable for any damages (including, without
                    limitation, damages for loss of data or profit, or due to business interruption) arising out of the
                    use or inability</p>
                <p> to use the materials on Plast India's website.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">5. Accuracy of Materials</h2>
                <p>
                    The materials appearing on Plast India's website could include technical, typographical, or
                    photographic errors. Plast India does not warrant that any of the materials on its website are
                    accurate,</p>
                <p>complete, or current. Plast India may make changes to the materials contained on its
                    website at any time without notice.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">6. Links</h2>
                <p>
                    Plast India has not reviewed all of the sites linked to its website and is not responsible for the
                    contents of any such linked site. The inclusion of any link does not imply endorsement by Plast
                    India of the</p>
                <p> site. Use of any such linked website is at the user's own risk.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">7. Modifications</h2>
                <p>
                    Plast India may revise these terms of service for its website at any time without notice. By using
                    this website, you are agreeing to be bound by the then current version of these terms of service.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">8. Governing Law</h2>
                <p>
                    These terms and conditions are governed by and construed in accordance with the laws of India, and
                    you irrevocably submit to the exclusive jurisdiction of the courts in that location.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">9. Product Information</h2>
                <p>
                    All product descriptions, pricing, and availability information are subject to change without
                    notice. We do not warrant that product descriptions, pricing, or other content on this website is
                    accurate,</p>
                <p>complete, reliable, current, or error-free.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">10. Limitation of Liability</h2>
                <p>
                    To the fullest extent permitted by law, Plast India shall not be liable for any indirect,
                    incidental, special, consequential, or punitive damages, regardless of the cause or theory of
                    liability.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">11. Contact Us</h2>
                <p>
                    If you have any questions about these Terms & Conditions, please contact us at:
                    <br><strong>Email:</strong> sharadjaswani@yahoo.in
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
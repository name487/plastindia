@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">About Plast India</h1>
            <p class="text-xl text-blue-100">Learn more about our company and mission</p>
        </div>
    </div>

    <!-- About Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Left Column -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Who We Are</h2>
                <p class="text-gray-600 text-lg mb-4">
                    Plast India is a leading online retail company dedicated to providing high-quality products and exceptional customer service.
                </p>
                <p class="text-gray-600 text-lg mb-4">
                    Founded with a mission to make quality products accessible to everyone, we strive to deliver excellence in every aspect of our business.
                </p>
                <p class="text-gray-600 text-lg">
                    Our commitment to customer satisfaction, product quality, and innovation sets us apart in the market.
                </p>
            </div>

            <!-- Right Column -->
            <div class="space-y-8">
                <!-- Vision -->
                <div class="bg-blue-50 p-6 rounded-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Our Vision</h3>
                    <p class="text-gray-600">
                        To be the most trusted online shopping platform, offering a wide range of quality products with exceptional service.
                    </p>
                </div>

                <!-- Mission -->
                <div class="bg-green-50 p-6 rounded-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Our Mission</h3>
                    <p class="text-gray-600">
                        To provide customers with access to premium products at competitive prices, ensuring a seamless shopping experience.
                    </p>
                </div>

                <!-- Values -->
                <div class="bg-purple-50 p-6 rounded-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Our Values</h3>
                    <ul class="text-gray-600 space-y-2">
                        <li>✓ Quality and Excellence</li>
                        <li>✓ Customer-Centric Service</li>
                        <li>✓ Integrity and Transparency</li>
                        <li>✓ Innovation and Growth</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 my-16 pt-16 border-t border-gray-200">
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2">1000+</div>
                <p class="text-gray-600 text-lg">Products</p>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-green-600 mb-2">5000+</div>
                <p class="text-gray-600 text-lg">Happy Customers</p>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-purple-600 mb-2">98%</div>
                <p class="text-gray-600 text-lg">Satisfaction Rate</p>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="bg-gray-50 rounded-lg p-12 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Get in Touch</h2>
            <p class="text-gray-600 mb-6">Have questions? We'd love to hear from you!</p>
            <div class="space-y-3">
                <p class="text-lg"><strong>Email:</strong> info@plastindia.com</p>
                <p class="text-lg"><strong>Phone:</strong> +91 1234567890</p>
                <p class="text-lg"><strong>Address:</strong> Plast India Headquarters, City, Country</p>
            </div>
        </div>
    </div>
@endsection

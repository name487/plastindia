@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-brand to-brand-dark text-gray-900 py-16">
    <!-- <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">About Plast India</h1>
            <p class="text-xl text-gray-700">Learn more about our company and mission</p>
        </div> -->

    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row md:items-center justify-between gap-4">

        <h1 class="text-3xl font-bold text-gray-900">About Us</h1>

        <ol class="flex items-center space-x-4 text-sm text-gray-700 pr-4">
            <li>
                <a href="{{ route('home') }}" class="hover:text-gray-900 transition-colors">Home</a>
            </li>
            &nbsp;&nbsp;&nbsp;
            <li class="flex items-center text-blue-300">
                <span class="mx-2">/</span>
                &nbsp;&nbsp;&nbsp;
                <span class="text-gray-900 font-medium">About Us</span>
            </li>
        </ol>

    </div>

</div>

<!-- About Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-6">OUR STORY</h2>
            <p class="text-gray-600 text-lg mb-4">
                Running a successful business since 1981
            </p>
            <p class="text-gray-600 text-lg mb-4">
                Plast India Packaging (P) Ltd. operates its business from Mumbai, Maharashtra (India).
            </p>
            <p class="text-gray-600 text-lg">
                In the year 1981, Our Company "Plast India Packaging (P) Ltd." was established by Mr. Sharad M. Jaswani
                & Mr. Paras M. Jaswani. Their vast experience and remarkable leadership qualities have always motivated
                the personnel to work with dedication and make their organization stand as a top ranking industry in
                Plastic Raw Materials Supplier & Plastic Injection Moulding. Introduction of two young directors Mr.
                Darshan S. Jaswani (Director Marketing) in the year 2004 and Mr. Nigam S. Jaswani (Director Finance) in
                the year 2007 brought new ideas and technological innovations which helped in uplifting the firm.
            </p>
        </div>


        <div class="space-y-8">

            <img src="/0001.jpg" alt="About Us" class="w-full  rounded-lg shadow-lg"
                style="height: 440px; object-fit: cover;">
        </div>
    </div>



    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 py-16">

        <div class="space-y-8">

            <img src="/about-us2.jpg" alt="About Us" class="w-full rounded-lg shadow-lg"
                style="height: 440px; object-fit: cover;">
        </div>
        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Plast India Group Of Companies</h2>
            
            <p class="text-gray-600 text-lg mb-4">
                The three companies i.e. M/s. Plast India Packaging Pvt Ltd, M/s. Plast India Corporation & M/s. Shree
                Raj Polymers specialize in providing: Plastic raw materials of leading brands like Reliance,
                Haldia,BASF, LG, Bayer, Samsung, Basell, Supreme, Ineos etc Reprocess / recycled plastic material of the
                finest quality. Finished plastic product as per customer requirement from its advance injection molding
                unit.
            </p>
            <p class="text-gray-600 text-lg">
                Our strong supply chain ensures timely delivery of raw material and Finish products making us capable of
                fulfilling customer requirement at any point of time with competitive prices. We are regarded as the one
                stop destination for offering complete solution for raw material requirements and are known as trust
                worthy supplier in India. The company boasts of efficient system that involve material planning,
                logistics management and cost effective executions.
            </p>
        </div>



    </div>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Our Services</h2>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
                    Plast India group of companies provide different services to its client making sure the complete
                    solutions to an idea at single point. The various services provided are : -
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 py-16">

                <div
                    class="group p-8 rounded-2xl border border-gray-100 bg-gray-50 hover:border-blue-500 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-6 text-brand-text">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-text transition-colors">Raw
                        Material</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Tailored plastic solutions designed specifically to
                        your industrial specifications and requirements.</p>
                </div>

                <div
                    class="group p-8 rounded-2xl border border-gray-100 bg-gray-50 hover:border-blue-500 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-6 text-brand-text">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-text transition-colors">Plastic
                        Manufacturing Unit</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">The production work is taken under supervision of
                        skilled and qualified operators working with the us for more than 20 years.We have new advance
                        technology injection machines.</p>
                </div>

                <div
                    class="group p-8 rounded-2xl border border-gray-100 bg-gray-50 hover:border-blue-500 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-6 text-brand-text">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-text transition-colors">Mold
                        Making</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Plast India Group of Companies is a complete
                        package as it provides service from the primary stage of research and development to
                        finalization of the molds.</p>
                </div>

            </div>
        </div>
    </section>



    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Why Plast India?</h2>
            <p class="text-gray-600 text-lg mb-4">
                Our core principle is to ensure total client satisfaction. Our research team works continuously towards
                developing new and innovative products for our clients. Our development professionals understand the
                value of technological advancements and place thorough efforts to convert prototype into a
                market-friendly product. We work keeping in mind the objective of reduction in cost of products to
                compete.
            </p>

            <h2 class="text-3xl font-bold text-gray-900 mb-6">Customers Select and Trust Plast India Group because:</h2>
            <p class="text-gray-600 text-lg mb-4">
                We built our business on products and relationships.<br>
                We believed credibility, honesty and great product are only way to do business.<br>
                By working with so many successful customer, our company has acquired knowledge and expertise in many
                areas and uses them to improve products on timely bases.<br>
                We put innovative ideas and knowledge into our design of equipment and are able to provide valuable
                business knowledge.
            </p>

        </div>


        <div class="space-y-8">

            <img src="/pic5.jpg" alt="About Us" class="w-full  rounded-lg shadow-lg"
                style="height: 440px; object-fit: cover;">
        </div>
    </div>




    <!-- Our Team -->

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 py-16">

        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Who We Are</h2>
            <p class="text-gray-600 text-lg mb-4">
                Plast India is a leading online retail company dedicated to providing high-quality products and
                exceptional customer service.
            </p>
            <p class="text-gray-600 text-lg mb-4">
                Founded with a mission to make quality products accessible to everyone, we strive to deliver excellence
                in every aspect of our business.
            </p>
            <p class="text-gray-600 text-lg">
                Our commitment to customer satisfaction, product quality, and innovation sets us apart in the market.
            </p>
        </div>


        <div class="space-y-8">

            <div class="bg-blue-50 p-6 rounded-lg">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Our Vision</h3>
                <p class="text-gray-600">
                    To be the most trusted online shopping platform, offering a wide range of quality products with
                    exceptional service.
                </p>
            </div>


            <div class="bg-green-50 p-6 rounded-lg">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Our Mission</h3>
                <p class="text-gray-600">
                    To provide customers with access to premium products at competitive prices, ensuring a seamless
                    shopping experience.
                </p>
            </div>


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
            <div class="text-4xl font-bold text-brand-text mb-2">1000+</div>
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
    <!-- <div class="bg-gray-50 rounded-lg p-12 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Get in Touch</h2>
        <p class="text-gray-600 mb-6">Have questions? We'd love to hear from you!</p>
        <div class="space-y-3">
            <p class="text-lg"><strong>Email:</strong> info@plastindia.com</p>
            <p class="text-lg"><strong>Phone:</strong> +91 1234567890</p>
            <p class="text-lg"><strong>Address:</strong> Plast India Headquarters, City, Country</p>
        </div>
    </div> -->
</div>
@endsection
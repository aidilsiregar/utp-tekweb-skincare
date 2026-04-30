<?php
require_once 'config/database.php';
include 'includes/header.php';
?>

<section class="bg-gradient-to-r from-pink-500 to-purple-600 text-white py-12">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-2">About GlowSkincare</h1>
        <p class="text-lg">Your trusted partner for radiant, healthy skin</p>
    </div>
</section>

<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-md p-8 mb-8" data-aos="fade-up">
                <h2 class="text-2xl font-bold mb-4">Our Story</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Founded in 2026, GlowSkincare was born from a passion for clean, effective, and accessible skincare. 
                    We believe that everyone deserves to feel confident in their own skin, and we're committed to providing 
                    high-quality products that deliver real results.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Today, GlowSkincare has grown into a trusted destination for skincare enthusiasts, offering a curated 
                    selection of products from the best brands worldwide, along with our own line of innovative formulations.
                </p>
            </div>
            
            <div class="bg-white rounded-xl shadow-md p-8 mb-8" data-aos="fade-up">
                <h2 class="text-2xl font-bold mb-4">Our Mission</h2>
                <p class="text-gray-600 leading-relaxed">
                    To empower individuals to achieve their healthiest, most radiant skin through education, 
                    transparency, and access to premium skincare products. We're dedicated to making clean beauty 
                    accessible to everyone, without compromising on quality or effectiveness.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-md p-6 text-center" data-aos="fade-up" data-aos-delay="0">
                    <i class="bi bi-gem text-4xl text-pink-500 mb-3"></i>
                    <h3 class="font-bold text-lg mb-2">Premium Quality</h3>
                    <p class="text-gray-600 text-sm">Only the highest quality ingredients and formulations</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 text-center" data-aos="fade-up" data-aos-delay="100">
                    <i class="bi bi-shield-check text-4xl text-pink-500 mb-3"></i>
                    <h3 class="font-bold text-lg mb-2">100% Authentic</h3>
                    <p class="text-gray-600 text-sm">Guaranteed authentic products from authorized distributors</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 text-center" data-aos="fade-up" data-aos-delay="200">
                    <i class="bi bi-heart text-4xl text-pink-500 mb-3"></i>
                    <h3 class="font-bold text-lg mb-2">Customer Love</h3>
                    <p class="text-gray-600 text-sm">Thousands of happy customers trust their skin to us</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
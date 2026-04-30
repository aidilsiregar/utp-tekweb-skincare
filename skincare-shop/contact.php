<?php
require_once 'config/database.php';
include 'includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // Here you would typically send an email or save to database
    $success = "Thank you for your message! We'll get back to you soon.";
}
?>

<section class="bg-gradient-to-r from-pink-500 to-purple-600 text-white py-12">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-2">Contact Us</h1>
        <p class="text-lg">We'd love to hear from you</p>
    </div>
</section>

<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            <div class="lg:w-1/3">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Get in Touch</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <i class="bi bi-geo-alt text-2xl text-pink-500"></i>
                            <div>
                                <p class="font-semibold">Address</p>
                                <p class="text-gray-600">Jl. Skincare Raya No. 123<br>Bogor, Indonesia</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-3">
                            <i class="bi bi-envelope text-2xl text-pink-500"></i>
                            <div>
                                <p class="font-semibold">Email</p>
                                <p class="text-gray-600">hello@glowskincare.com</p>
                                <p class="text-gray-600">support@glowskincare.com</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-3">
                            <i class="bi bi-telephone text-2xl text-pink-500"></i>
                            <div>
                                <p class="font-semibold">Phone</p>
                                <p class="text-gray-600">+62 812-3456-7890</p>
                                <p class="text-gray-600">+62 21-1234-5678</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-3">
                            <i class="bi bi-clock text-2xl text-pink-500"></i>
                            <div>
                                <p class="font-semibold">Business Hours</p>
                                <p class="text-gray-600">Monday - Friday: 9 AM - 6 PM</p>
                                <p class="text-gray-600">Saturday: 10 AM - 4 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="lg:w-2/3">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Send Us a Message</h3>
                    
                    <?php if(isset($success)): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <?= $success ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 mb-2">Your Name *</label>
                                <input type="text" name="name" required 
                                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Email Address *</label>
                                <input type="email" name="email" required 
                                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">Subject *</label>
                            <input type="text" name="subject" required 
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">Message *</label>
                            <textarea name="message" rows="5" required 
                                      class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500"></textarea>
                        </div>
                        
                        <button type="submit" class="bg-pink-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-pink-600 transition">
                            <i class="bi bi-send"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Map -->
        <div class="mt-8">
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="h-64 bg-gray-200 flex items-center justify-center">
                    <p class="text-gray-500">Google Maps Location Here</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
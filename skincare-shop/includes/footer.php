<!-- Footer -->
<footer class="bg-gray-900 text-white pt-12 pb-6 mt-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <i class="bi bi-flower2 text-3xl text-pink-400"></i>
                    <span class="text-2xl font-bold">GlowSkincare</span>
                </div>
                <p class="text-gray-400 mt-2">Your trusted skincare destination for radiant and healthy skin since 2026.</p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="text-gray-400 hover:text-pink-400 transition"><i class="bi bi-instagram text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-pink-400 transition"><i class="bi bi-facebook text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-pink-400 transition"><i class="bi bi-twitter-x text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-pink-400 transition"><i class="bi bi-youtube text-xl"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h3 class="text-xl font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="about.php" class="text-gray-400 hover:text-pink-400 transition">About Us</a></li>
                    <li><a href="contact.php" class="text-gray-400 hover:text-pink-400 transition">Contact Us</a></li>
                    <li><a href="products.php" class="text-gray-400 hover:text-pink-400 transition">All Products</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-pink-400 transition">FAQs</a></li>
                </ul>
            </div>
            
            <!-- Categories -->
            <div>
                <h3 class="text-xl font-semibold mb-4">Categories</h3>
                <ul class="space-y-2">
                    <li><a href="products.php?category=Cleanser" class="text-gray-400 hover:text-pink-400 transition">Cleanser</a></li>
                    <li><a href="products.php?category=Toner" class="text-gray-400 hover:text-pink-400 transition">Toner</a></li>
                    <li><a href="products.php?category=Moisturizer" class="text-gray-400 hover:text-pink-400 transition">Moisturizer</a></li>
                    <li><a href="products.php?category=Serum" class="text-gray-400 hover:text-pink-400 transition">Serum</a></li>
                    <li><a href="products.php?category=Sunscreen" class="text-gray-400 hover:text-pink-400 transition">Sunscreen</a></li>
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div>
                <h3 class="text-xl font-semibold mb-4">Newsletter</h3>
                <p class="text-gray-400 mb-3">Subscribe for exclusive offers and skincare tips!</p>
                <form id="newsletter-form" class="flex flex-col space-y-2">
                    <input type="email" placeholder="Your email address" 
                           class="px-4 py-2 rounded-lg bg-gray-800 text-white border border-gray-700 focus:outline-none focus:border-pink-500">
                    <button type="submit" class="btn-primary px-4 py-2 rounded-lg text-white font-semibold">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
        
        <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-400">
            <p>&copy; 2026 GlowSkincare. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
    
    // Newsletter subscription
    document.getElementById('newsletter-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Thank you for subscribing! Check your email for exclusive offers.');
        this.reset();
    });
</script>
</body>
</html>
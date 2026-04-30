<?php
require_once 'config/database.php';
include 'includes/header.php';

// Get statistics
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(DISTINCT category) FROM products")->fetchColumn();

// Get latest products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
$latest_products = $stmt->fetchAll();

// Get featured products (random)
$stmt = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 4");
$featured_products = $stmt->fetchAll();

// Get best sellers (top 4 by stock - simulated)
$stmt = $pdo->query("SELECT * FROM products ORDER BY stock ASC LIMIT 4");
$bestsellers = $stmt->fetchAll();

// Get products on sale (price > 100000)
$stmt = $pdo->query("SELECT * FROM products WHERE price > 100000 LIMIT 4");
$sale_products = $stmt->fetchAll();
?>

<!-- Hero Section with Slider -->
<section class="relative overflow-hidden">
    <div class="gradient-bg text-white py-20 md:py-32">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="md:w-1/2 text-center md:text-left mb-8 md:mb-0" data-aos="fade-right">
                    <h1 class="text-4xl md:text-6xl font-bold mb-4 leading-tight">
                        Glow Up Your<br>Skincare Routine
                    </h1>
                    <p class="text-xl mb-8 text-gray-100">Discover premium skincare & cosmetic products for your radiant skin. Get 20% off your first purchase!</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="products.php" class="bg-white text-pink-600 px-8 py-3 rounded-full font-semibold hover:shadow-xl transition inline-block text-center">
                            Shop Now <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="about.php" class="border-2 border-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-pink-600 transition text-center">
                            Learn More
                        </a>
                    </div>
                    <div class="flex gap-8 justify-center md:justify-start mt-8">
                        <div>
                            <div class="text-2xl font-bold"><?= $total_products ?>+</div>
                            <div class="text-sm text-gray-200">Products</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold"><?= $total_categories ?>+</div>
                            <div class="text-sm text-gray-200">Categories</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold">10k+</div>
                            <div class="text-sm text-gray-200">Happy Customers</div>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/2" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=500" alt="Skincare Products" class="rounded-2xl shadow-2xl">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Shop by Categories</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Find the perfect products for your skin type and concerns</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <a href="products.php?category=Cleanser" class="category-card bg-gradient-to-br from-pink-100 to-pink-50 p-6 rounded-xl text-center hover:shadow-lg transition" data-aos="zoom-in" data-aos-delay="0">
                <i class="bi bi-droplet text-4xl text-pink-500"></i>
                <p class="mt-2 font-semibold">Cleanser</p>
                <p class="text-xs text-gray-500">Clean & Fresh</p>
            </a>
            <a href="products.php?category=Toner" class="category-card bg-gradient-to-br from-purple-100 to-purple-50 p-6 rounded-xl text-center hover:shadow-lg transition" data-aos="zoom-in" data-aos-delay="100">
                <i class="bi bi-water text-4xl text-purple-500"></i>
                <p class="mt-2 font-semibold">Toner</p>
                <p class="text-xs text-gray-500">Balance & Hydrate</p>
            </a>
            <a href="products.php?category=Moisturizer" class="category-card bg-gradient-to-br from-blue-100 to-blue-50 p-6 rounded-xl text-center hover:shadow-lg transition" data-aos="zoom-in" data-aos-delay="200">
                <i class="bi bi-gem text-4xl text-blue-500"></i>
                <p class="mt-2 font-semibold">Moisturizer</p>
                <p class="text-xs text-gray-500">Hydrate & Protect</p>
            </a>
            <a href="products.php?category=Serum" class="category-card bg-gradient-to-br from-green-100 to-green-50 p-6 rounded-xl text-center hover:shadow-lg transition" data-aos="zoom-in" data-aos-delay="300">
                <i class="bi bi-sun text-4xl text-green-500"></i>
                <p class="mt-2 font-semibold">Serum</p>
                <p class="text-xs text-gray-500">Targeted Treatment</p>
            </a>
            <a href="products.php?category=Sunscreen" class="category-card bg-gradient-to-br from-yellow-100 to-yellow-50 p-6 rounded-xl text-center hover:shadow-lg transition" data-aos="zoom-in" data-aos-delay="400">
                <i class="bi bi-moon-stars text-4xl text-yellow-600"></i>
                <p class="mt-2 font-semibold">Sunscreen</p>
                <p class="text-xs text-gray-500">UV Protection</p>
            </a>
            <a href="products.php?category=Night%20Care" class="category-card bg-gradient-to-br from-red-100 to-red-50 p-6 rounded-xl text-center hover:shadow-lg transition" data-aos="zoom-in" data-aos-delay="500">
                <i class="bi bi-moon text-4xl text-red-500"></i>
                <p class="mt-2 font-semibold">Night Care</p>
                <p class="text-xs text-gray-500">Repair & Restore</p>
            </a>
        </div>
    </div>
</section>

<!-- Banner Promo 1 -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="bg-gradient-to-r from-pink-500 to-purple-600 rounded-2xl overflow-hidden" data-aos="zoom-in">
            <div class="flex flex-col md:flex-row items-center justify-between p-8 md:p-12">
                <div class="text-white mb-6 md:mb-0">
                    <h3 class="text-2xl md:text-3xl font-bold mb-2">Summer Sale!</h3>
                    <p class="text-lg mb-4">Get up to 50% off on selected items</p>
                    <div class="flex gap-3">
                        <span class="bg-white text-pink-600 px-3 py-1 rounded-full font-bold">50% OFF</span>
                        <span class="bg-white text-pink-600 px-3 py-1 rounded-full font-bold">FREE SHIP</span>
                    </div>
                </div>
                <a href="products.php" class="bg-white text-pink-600 px-6 py-2 rounded-full font-semibold hover:shadow-lg transition">
                    Shop Now <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Featured Products</h2>
            <p class="text-gray-600">Hand-picked just for you</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach($featured_products as $index => $product): ?>
            <div class="product-card bg-white rounded-xl shadow-md overflow-hidden group" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="relative overflow-hidden h-64">
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute top-2 right-2 bg-pink-500 text-white text-xs px-2 py-1 rounded-full">FEATURED</div>
                </div>
                <div class="p-4">
                    <span class="text-xs text-pink-500 font-semibold"><?= htmlspecialchars($product['category']) ?></span>
                    <h3 class="font-semibold text-lg mt-1 line-clamp-2"><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="flex items-center mt-2">
                        <div class="flex text-yellow-400 text-sm">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                        </div>
                        <span class="text-xs text-gray-500 ml-2">(4.5)</span>
                    </div>
                    <div class="flex justify-between items-center mt-3">
                        <div>
                            <span class="text-pink-600 font-bold text-lg">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                            <?php if($product['stock'] > 0): ?>
                                <span class="text-xs text-green-500 block">In Stock</span>
                            <?php else: ?>
                                <span class="text-xs text-red-500 block">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                        <a href="product-detail.php?id=<?= $product['id'] ?>" class="bg-pink-500 text-white px-3 py-2 rounded-lg hover:bg-pink-600 transition text-sm">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="products.php" class="btn-primary text-white px-8 py-3 rounded-full font-semibold inline-block">
                View All Products <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Latest Products -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Latest Arrivals</h2>
            <p class="text-gray-600">Fresh new products added recently</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach($latest_products as $index => $product): ?>
            <div class="product-card bg-white rounded-xl shadow-md overflow-hidden group" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="relative overflow-hidden h-64">
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                        <a href="product-detail.php?id=<?= $product['id'] ?>" class="bg-white text-pink-600 px-4 py-2 rounded-lg font-semibold">
                            Quick View
                        </a>
                    </div>
                </div>
                <div class="p-4">
                    <span class="text-xs text-pink-500 font-semibold"><?= htmlspecialchars($product['category']) ?></span>
                    <h3 class="font-semibold text-lg mt-1 line-clamp-1"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="text-gray-600 text-sm mt-1 line-clamp-2"><?= htmlspecialchars(substr($product['description'], 0, 60)) ?>...</p>
                    <div class="flex justify-between items-center mt-3">
                        <span class="text-pink-600 font-bold text-xl">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                        <a href="product-detail.php?id=<?= $product['id'] ?>" class="text-pink-500 hover:text-pink-600">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Sale Products Banner -->
<section class="py-12 bg-gradient-to-r from-red-500 to-orange-500 text-white">
    <div class="container mx-auto px-4 text-center" data-aos="zoom-in">
        <i class="bi bi-tag text-5xl mb-4"></i>
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Flash Sale!</h2>
        <p class="text-xl mb-6">Limited time offer. Hurry up!</p>
        <div class="flex justify-center gap-4 mb-8">
            <div class="bg-white text-pink-600 px-4 py-2 rounded-lg font-bold text-2xl">12</div>
            <div class="bg-white text-pink-600 px-4 py-2 rounded-lg font-bold text-2xl">34</div>
            <div class="bg-white text-pink-600 px-4 py-2 rounded-lg font-bold text-2xl">56</div>
            <div class="bg-white text-pink-600 px-4 py-2 rounded-lg font-bold text-2xl">78</div>
        </div>
        <a href="products.php" class="bg-white text-pink-600 px-8 py-3 rounded-full font-semibold hover:shadow-lg transition">
            Shop Flash Sale <i class="bi bi-lightning-charge"></i>
        </a>
    </div>
</section>

<!-- Best Sellers -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Best Sellers</h2>
            <p class="text-gray-600">Customer favorites & top-rated products</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach($bestsellers as $index => $product): ?>
            <div class="bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-48 object-cover">
                <div class="p-4">
                    <div class="flex items-center mb-2">
                        <i class="bi bi-trophy-fill text-yellow-500"></i>
                        <span class="text-xs text-gray-500 ml-1">Best Seller</span>
                    </div>
                    <h3 class="font-semibold line-clamp-1"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="text-pink-600 font-bold mt-2">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div data-aos="flip-left" data-aos-delay="0">
                <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-truck text-3xl text-pink-500"></i>
                </div>
                <h3 class="font-semibold text-xl mb-2">Free Shipping</h3>
                <p class="text-gray-600">On orders over Rp 500,000</p>
            </div>
            <div data-aos="flip-left" data-aos-delay="100">
                <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-shield-check text-3xl text-pink-500"></i>
                </div>
                <h3 class="font-semibold text-xl mb-2">Authentic Products</h3>
                <p class="text-gray-600">100% genuine skincare</p>
            </div>
            <div data-aos="flip-left" data-aos-delay="200">
                <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-arrow-repeat text-3xl text-pink-500"></i>
                </div>
                <h3 class="font-semibold text-xl mb-2">30 Days Return</h3>
                <p class="text-gray-600">Easy return policy</p>
            </div>
            <div data-aos="flip-left" data-aos-delay="300">
                <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-headset text-3xl text-pink-500"></i>
                </div>
                <h3 class="font-semibold text-xl mb-2">24/7 Support</h3>
                <p class="text-gray-600">Customer service ready</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">What Our Customers Say</h2>
            <p class="text-gray-600">Trusted by thousands of happy customers</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-md p-6" data-aos="fade-up" data-aos-delay="0">
                <div class="flex text-yellow-400 mb-3">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
                <p class="text-gray-600 mb-4">"Amazing products! My skin has never looked better. The Vitamin C serum is a game changer!"</p>
                <div class="flex items-center">
                    <i class="bi bi-person-circle text-3xl text-gray-400 mr-3"></i>
                    <div>
                        <p class="font-semibold">Sarah M.</p>
                        <p class="text-xs text-gray-500">Verified Buyer</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6" data-aos="fade-up" data-aos-delay="100">
                <div class="flex text-yellow-400 mb-3">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
                <p class="text-gray-600 mb-4">"Fast shipping and great customer service. The moisturizer is perfect for my dry skin."</p>
                <div class="flex items-center">
                    <i class="bi bi-person-circle text-3xl text-gray-400 mr-3"></i>
                    <div>
                        <p class="font-semibold">Jessica W.</p>
                        <p class="text-xs text-gray-500">Verified Buyer</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6" data-aos="fade-up" data-aos-delay="200">
                <div class="flex text-yellow-400 mb-3">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                </div>
                <p class="text-gray-600 mb-4">"Finally found a sunscreen that doesn't leave white cast. Will definitely repurchase!"</p>
                <div class="flex items-center">
                    <i class="bi bi-person-circle text-3xl text-gray-400 mr-3"></i>
                    <div>
                        <p class="font-semibold">Amanda K.</p>
                        <p class="text-xs text-gray-500">Verified Buyer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Instagram Feed Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Follow Us @GlowSkincare</h2>
            <p class="text-gray-600">Share your skincare journey with us</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-6 gap-2">
            <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                <img src="https://images.unsplash.com/photo-1674867688568-933ab7e65636?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTkxfHxza2luY2FyZSUyMG1vZGVsfGVufDB8fDB8fHww" class="w-full h-full object-cover">
            </div>
            <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                <img src="https://plus.unsplash.com/premium_photo-1708333927598-a13a4944de1c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NTJ8fHdvbWFuJTIwc2tpbmNhcmV8ZW58MHx8MHx8fDA%3D" class="w-full h-full object-cover">
            </div>
            <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                <img src="https://media.istockphoto.com/id/637875108/photo/keeping-her-skin-clean-and-smooth.webp?a=1&b=1&s=612x612&w=0&k=20&c=vHPXW8LgFi70BgVzE4MS7fUMrJOURGynJ6vbCT6WkmE=" class="w-full h-full object-cover">
            </div>
            <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                <img src="https://images.unsplash.com/photo-1680833912160-66bc71fed0a3?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8a29zbWV0aWslMjBtb2RlbHxlbnwwfHwwfHx8MA%3D%3D" class="w-full h-full object-cover">
            </div>
            <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                <img src="https://images.unsplash.com/photo-1726440092320-82b0ded4e6d1?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8Y29zbWV0aWMlMjB3b21hbnxlbnwwfHwwfHx8MA%3D%3D" class="w-full h-full object-cover">
            </div>
            <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                <img src="https://media.istockphoto.com/id/2252566046/id/foto/wanita-muda-bersantai-dengan-masker-wajah-dan-penutup-mata-hijau.jpg?s=612x612&w=0&k=20&c=_UqsIyapk-sPUlUpsawPqmkMzaS4IbBW_fEglX3R6P4=" class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
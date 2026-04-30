<?php
require_once 'config/database.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if(!$product) {
    echo '<div class="container mx-auto px-4 py-16 text-center">
            <i class="bi bi-emoji-frown text-6xl text-gray-400 mb-4"></i>
            <h2 class="text-2xl font-bold mb-2">Product Not Found</h2>
            <p class="text-gray-600 mb-4">The product you are looking for does not exist.</p>
            <a href="products.php" class="bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600">Back to Products</a>
          </div>';
    include 'includes/footer.php';
    exit();
}

// Get related products (same category)
$stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt->execute([$product['category'], $id]);
$related_products = $stmt->fetchAll();

// Add to cart handling
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = (int)$_POST['quantity'];
    
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if(isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $quantity;
    } else {
        $_SESSION['cart'][$id] = $quantity;
    }
    
    $success = "Product added to cart successfully!";
}
?>

<!-- Breadcrumb -->
<div class="bg-gray-100 py-3">
    <div class="container mx-auto px-4">
        <div class="text-sm text-gray-600">
            <a href="index.php" class="hover:text-pink-500">Home</a> / 
            <a href="products.php" class="hover:text-pink-500">Products</a> / 
            <a href="products.php?category=<?= urlencode($product['category']) ?>" class="hover:text-pink-500"><?= htmlspecialchars($product['category']) ?></a> / 
            <span class="text-gray-800"><?= htmlspecialchars($product['name']) ?></span>
        </div>
    </div>
</div>

<!-- Product Detail -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <?php if(isset($success)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?= $success ?> <a href="cart.php" class="font-semibold underline">View Cart</a>
            </div>
        <?php endif; ?>
        
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Product Image -->
            <div class="lg:w-1/2" data-aos="fade-right">
                <div class="sticky top-24">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>" class="w-full h-auto object-cover">
                    </div>
                    <!-- Thumbnail Gallery -->
                    <div class="flex gap-4 mt-4">
                        <div class="w-20 h-20 rounded-lg border-2 border-pink-500 overflow-hidden cursor-pointer">
                            <img src="<?= $product['image_url'] ?>" alt="Thumb 1" class="w-full h-full object-cover">
                        </div>
                        <div class="w-20 h-20 rounded-lg border border-gray-300 overflow-hidden cursor-pointer hover:border-pink-500">
                            <img src="https://via.placeholder.com/100x100?text=View+2" alt="Thumb 2" class="w-full h-full object-cover">
                        </div>
                        <div class="w-20 h-20 rounded-lg border border-gray-300 overflow-hidden cursor-pointer hover:border-pink-500">
                            <img src="https://via.placeholder.com/100x100?text=View+3" alt="Thumb 3" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="lg:w-1/2" data-aos="fade-left">
                <div class="mb-4">
                    <span class="text-pink-500 font-semibold bg-pink-50 px-3 py-1 rounded-full text-sm">
                        <?= htmlspecialchars($product['category']) ?>
                    </span>
                </div>
                
                <h1 class="text-3xl md:text-4xl font-bold mb-4"><?= htmlspecialchars($product['name']) ?></h1>
                
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex text-yellow-400">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                    </div>
                    <span class="text-gray-600">4.5/5 (120 reviews)</span>
                    <span class="text-green-500">✓ Verified</span>
                </div>
                
                <div class="mb-4">
                    <span class="text-3xl font-bold text-pink-600">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                    <?php if($product['price'] > 100000): ?>
                        <span class="text-gray-500 line-through ml-2">Rp <?= number_format($product['price'] * 1.2, 0, ',', '.') ?></span>
                        <span class="text-green-500 ml-2">Save 20%</span>
                    <?php endif; ?>
                </div>
                
                <div class="mb-4">
                    <?php if($product['stock'] > 10): ?>
                        <span class="text-green-600"><i class="bi bi-check-circle-fill"></i> In Stock</span>
                    <?php elseif($product['stock'] > 0): ?>
                        <span class="text-orange-600"><i class="bi bi-exclamation-triangle-fill"></i> Only <?= $product['stock'] ?> left!</span>
                    <?php else: ?>
                        <span class="text-red-600"><i class="bi bi-x-circle-fill"></i> Out of Stock</span>
                    <?php endif; ?>
                </div>
                
                <div class="prose prose-sm mb-6">
                    <h3 class="font-semibold text-lg mb-2">Description</h3>
                    <p class="text-gray-600 leading-relaxed"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                </div>
                
                <div class="border-t border-b py-4 mb-6">
                    <div class="flex items-center gap-4">
                        <span class="font-semibold">Share:</span>
                        <a href="#" class="text-gray-500 hover:text-pink-500"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-gray-500 hover:text-pink-500"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="text-gray-500 hover:text-pink-500"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-gray-500 hover:text-pink-500"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                
                <!-- Add to Cart Form -->
                <?php if($product['stock'] > 0): ?>
                <form method="POST" class="flex flex-col sm:flex-row gap-4">
                    <div class="flex items-center border rounded-lg">
                        <button type="button" id="decrease-qty" class="px-4 py-2 border-r hover:bg-gray-100">-</button>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?= $product['stock'] ?>" 
                               class="w-20 text-center border-0 focus:outline-none">
                        <button type="button" id="increase-qty" class="px-4 py-2 border-l hover:bg-gray-100">+</button>
                    </div>
                    <button type="submit" name="add_to_cart" class="flex-1 bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600 transition font-semibold">
                        <i class="bi bi-bag-plus"></i> Add to Cart
                    </button>
                    <button type="button" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition">
                        <i class="bi bi-heart"></i> Wishlist
                    </button>
                </form>
                <?php else: ?>
                    <button disabled class="w-full bg-gray-300 text-gray-500 px-6 py-3 rounded-lg cursor-not-allowed">
                        Out of Stock
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Product Details Tabs -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="border-b">
                <div class="flex overflow-x-auto">
                    <button class="tab-btn active px-6 py-3 text-pink-600 border-b-2 border-pink-600 font-semibold">Description</button>
                    <button class="tab-btn px-6 py-3 text-gray-600 hover:text-pink-600 font-semibold">Ingredients</button>
                    <button class="tab-btn px-6 py-3 text-gray-600 hover:text-pink-600 font-semibold">How to Use</button>
                    <button class="tab-btn px-6 py-3 text-gray-600 hover:text-pink-600 font-semibold">Reviews (120)</button>
                </div>
            </div>
            <div class="p-6">
                <div class="tab-content active">
                    <h3 class="font-semibold text-lg mb-3">Product Description</h3>
                    <p class="text-gray-600 leading-relaxed"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                </div>
                <div class="tab-content hidden">
                    <h3 class="font-semibold text-lg mb-3">Ingredients</h3>
                    <p class="text-gray-600">Water, Glycerin, Niacinamide, Hyaluronic Acid, Vitamin C, Vitamin E, Natural Extracts, Preservatives.</p>
                    <p class="text-gray-600 mt-2">Free from: Parabens, Sulfates, Phthalates, Mineral Oil.</p>
                </div>
                <div class="tab-content hidden">
                    <h3 class="font-semibold text-lg mb-3">How to Use</h3>
                    <ol class="list-decimal list-inside text-gray-600 space-y-2">
                        <li>Cleanse your face with gentle cleanser</li>
                        <li>Apply toner to prepare your skin</li>
                        <li>Take appropriate amount of product</li>
                        <li>Gently massage onto face and neck</li>
                        <li>Use morning and night for best results</li>
                    </ol>
                </div>
                <div class="tab-content hidden">
                    <h3 class="font-semibold text-lg mb-3">Customer Reviews</h3>
                    <div class="text-center py-8">
                        <i class="bi bi-chat-dots text-5xl text-gray-400 mb-3"></i>
                        <p class="text-gray-500">Be the first to review this product</p>
                        <button class="mt-3 bg-pink-500 text-white px-4 py-2 rounded-lg">Write a Review</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if(!empty($related_products)): ?>
<section class="py-12">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl md:text-3xl font-bold mb-8 text-center">You May Also Like</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach($related_products as $related): ?>
            <div class="product-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="<?= $related['image_url'] ?>" alt="<?= $related['name'] ?>" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-md mb-1 line-clamp-1"><?= htmlspecialchars($related['name']) ?></h3>
                    <p class="text-pink-600 font-bold">Rp <?= number_format($related['price'], 0, ',', '.') ?></p>
                    <a href="product-detail.php?id=<?= $related['id'] ?>" class="mt-2 inline-block text-pink-500 text-sm hover:underline">
                        View Details →
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
    // Quantity controls
    const quantityInput = document.getElementById('quantity');
    const decreaseBtn = document.getElementById('decrease-qty');
    const increaseBtn = document.getElementById('increase-qty');
    const maxStock = <?= $product['stock'] ?>;
    
    if(decreaseBtn && increaseBtn) {
        decreaseBtn.addEventListener('click', () => {
            let value = parseInt(quantityInput.value);
            if(value > 1) {
                quantityInput.value = value - 1;
            }
        });
        
        increaseBtn.addEventListener('click', () => {
            let value = parseInt(quantityInput.value);
            if(value < maxStock) {
                quantityInput.value = value + 1;
            }
        });
    }
    
    // Tabs functionality
    const tabs = document.querySelectorAll('.tab-btn');
    const contents = document.querySelectorAll('.tab-content');
    
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active', 'text-pink-600', 'border-b-2', 'border-pink-600'));
            tabs.forEach(t => t.classList.add('text-gray-600'));
            tab.classList.add('active', 'text-pink-600', 'border-b-2', 'border-pink-600');
            tab.classList.remove('text-gray-600');
            
            contents.forEach(content => content.classList.add('hidden'));
            contents[index].classList.remove('hidden');
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
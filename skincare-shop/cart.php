<?php
require_once 'config/database.php';
include 'includes/header.php';

// Initialize cart if not exists
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart updates
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update_cart'])) {
        foreach($_POST['quantity'] as $id => $qty) {
            if($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = min($qty, 99); // Max 99 items
            }
        }
        $message = "Cart updated successfully!";
    } elseif(isset($_POST['remove_item'])) {
        $id = $_POST['remove_item'];
        unset($_SESSION['cart'][$id]);
        $message = "Item removed from cart!";
    } elseif(isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
        $message = "Cart cleared!";
    }
}

// Get cart items details
$cart_items = [];
$total = 0;

if(!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    
    foreach($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price'] * $quantity;
        $cart_items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
        $total += $subtotal;
    }
}

// Calculate shipping
$shipping = ($total > 500000) ? 0 : 20000;
$grand_total = $total + $shipping;
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-pink-500 to-purple-600 text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Shopping Cart</h1>
        <p class="text-lg">Review and manage your items</p>
    </div>
</section>

<section class="py-12">
    <div class="container mx-auto px-4">
        <?php if(isset($message)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <?= $message ?>
            </div>
        <?php endif; ?>
        
        <?php if(empty($cart_items)): ?>
            <!-- Empty Cart -->
            <div class="text-center py-16 bg-white rounded-xl shadow-md">
                <i class="bi bi-cart-x text-6xl text-gray-400 mb-4"></i>
                <h2 class="text-2xl font-bold text-gray-700 mb-2">Your cart is empty</h2>
                <p class="text-gray-500 mb-6">Looks like you haven't added any items yet</p>
                <a href="products.php" class="bg-pink-500 text-white px-8 py-3 rounded-lg hover:bg-pink-600 transition inline-block">
                    <i class="bi bi-shop"></i> Continue Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-4 bg-gray-50 border-b">
                            <div class="grid grid-cols-12 gap-4 text-sm font-semibold text-gray-600">
                                <div class="col-span-6">Product</div>
                                <div class="col-span-2 text-center">Price</div>
                                <div class="col-span-2 text-center">Quantity</div>
                                <div class="col-span-2 text-right">Subtotal</div>
                            </div>
                        </div>
                        
                        <form method="POST">
                            <?php foreach($cart_items as $item): 
                                $product = $item['product'];
                                $quantity = $item['quantity'];
                            ?>
                            <div class="p-4 border-b hover:bg-gray-50 transition">
                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <div class="col-span-6">
                                        <div class="flex items-center gap-4">
                                            <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>" 
                                                 class="w-20 h-20 object-cover rounded-lg">
                                            <div>
                                                <h3 class="font-semibold text-gray-800"><?= htmlspecialchars($product['name']) ?></h3>
                                                <p class="text-sm text-gray-500"><?= htmlspecialchars($product['category']) ?></p>
                                                <button type="submit" name="remove_item" value="<?= $product['id'] ?>" 
                                                        class="text-red-500 text-sm hover:underline mt-1">
                                                    <i class="bi bi-trash"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-2 text-center">
                                        <span class="font-semibold">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" name="quantity[<?= $product['id'] ?>]" value="<?= $quantity ?>" 
                                               min="1" max="<?= $product['stock'] ?>" 
                                               class="w-20 text-center border rounded-lg px-2 py-1 mx-auto block">
                                    </div>
                                    <div class="col-span-2 text-right">
                                        <span class="font-semibold text-pink-600">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <div class="p-4 bg-gray-50 flex justify-between">
                                <button type="submit" name="update_cart" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition">
                                    <i class="bi bi-arrow-repeat"></i> Update Cart
                                </button>
                                <button type="submit" name="clear_cart" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 transition" 
                                        onclick="return confirm('Clear entire cart?')">
                                    <i class="bi bi-trash3"></i> Clear Cart
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="mt-6">
                        <a href="products.php" class="text-pink-500 hover:underline">
                            <i class="bi bi-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                        <h3 class="text-xl font-bold mb-4">Order Summary</h3>
                        
                        <div class="space-y-3 border-b pb-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold">Rp <?= number_format($total, 0, ',', '.') ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping</span>
                                <?php if($shipping == 0): ?>
                                    <span class="text-green-500">Free Shipping</span>
                                <?php else: ?>
                                    <span>Rp <?= number_format($shipping, 0, ',', '.') ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="flex justify-between mt-4 pb-4 border-b">
                            <span class="text-lg font-bold">Total</span>
                            <span class="text-2xl font-bold text-pink-600">Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                        </div>
                        
                        <?php if($total < 500000): ?>
                            <div class="mt-4 p-3 bg-yellow-50 rounded-lg">
                                <p class="text-sm text-yellow-800">
                                    <i class="bi bi-info-circle"></i> 
                                    Add Rp <?= number_format(500000 - $total, 0, ',', '.') ?> more to get free shipping!
                                </p>
                            </div>
                        <?php endif; ?>
                        
                        <a href="checkout.php" class="block w-full bg-pink-500 text-white text-center py-3 rounded-lg font-semibold hover:bg-pink-600 transition mt-6">
                            <i class="bi bi-credit-card"></i> Proceed to Checkout
                        </a>
                        
                        <div class="mt-4 text-center text-sm text-gray-500">
                            <i class="bi bi-shield-check"></i> Secure payment guaranteed
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
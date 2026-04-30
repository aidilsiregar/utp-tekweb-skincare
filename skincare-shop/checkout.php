<?php
require_once 'config/database.php';

if(!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    redirect('login.php');
}

include 'includes/header.php';

// Check if cart is empty
if(empty($_SESSION['cart'])) {
    redirect('cart.php');
}

// Get cart items
$cart_items = [];
$total = 0;

$ids = array_keys($_SESSION['cart']);
if(!empty($ids)) {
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

$shipping = ($total > 500000) ? 0 : 20000;
$grand_total = $total + $shipping;

// Get user data for prefill
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Process order
$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $required = ['fullname', 'address', 'phone', 'city', 'postal_code', 'payment_method'];
    $valid = true;
    
    foreach($required as $field) {
        if(empty($_POST[$field])) {
            $error = "Please fill in all required fields";
            $valid = false;
            break;
        }
    }
    
    if($valid && empty($cart_items)) {
        $error = "Your cart is empty";
        $valid = false;
    }
    
    if($valid) {
        $fullname = trim($_POST['fullname']);
        $address = trim($_POST['address']);
        $phone = trim($_POST['phone']);
        $city = trim($_POST['city']);
        $postal_code = trim($_POST['postal_code']);
        $payment_method = $_POST['payment_method'];
        
        // Generate order number
        $order_number = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        
        try {
            $pdo->beginTransaction();
            
            // Insert order
            $stmt = $pdo->prepare("INSERT INTO orders (order_number, user_id, fullname, address, phone, city, postal_code, total_amount, shipping_cost, grand_total, payment_method, status, created_at) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
            $result = $stmt->execute([
                $order_number, 
                $_SESSION['user_id'], 
                $fullname, 
                $address, 
                $phone, 
                $city, 
                $postal_code, 
                $total, 
                $shipping, 
                $grand_total, 
                $payment_method
            ]);
            
            if(!$result) {
                throw new Exception("Failed to create order");
            }
            
            $order_id = $pdo->lastInsertId();
            
            // Insert order items and update stock
            foreach($cart_items as $item) {
                // Insert order item
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->execute([$order_id, $item['product']['id'], $item['quantity'], $item['product']['price']]);
                
                // Update stock
                $new_stock = $item['product']['stock'] - $item['quantity'];
                $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
                $stmt->execute([$new_stock, $item['product']['id']]);
            }
            
            $pdo->commit();
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            // Store order number for success page
            $_SESSION['last_order'] = $order_number;
            
            // Redirect to success page
            echo "<script>window.location.href = 'order-success.php';</script>";
            exit();
            
        } catch(Exception $e) {
            $pdo->rollBack();
            $error = "Failed to process order: " . $e->getMessage();
            error_log("Checkout error: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - GlowSkincare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Simple Header for Checkout -->
    <div class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold text-pink-500">
                    <i class="bi bi-flower2"></i> GlowSkincare
                </a>
                <a href="cart.php" class="text-gray-600 hover:text-pink-500">
                    <i class="bi bi-arrow-left"></i> Back to Cart
                </a>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Checkout</h1>
        
        <?php if($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <i class="bi bi-exclamation-triangle-fill mr-2"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Checkout Form -->
            <div class="lg:w-2/3">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-bold mb-6">Shipping Information</h2>
                    
                    <form method="POST" id="checkout-form" onsubmit="return validateForm()">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 mb-2 font-semibold">Full Name *</label>
                                <input type="text" name="fullname" id="fullname" required 
                                       value="<?= htmlspecialchars($user['fullname'] ?? '') ?>"
                                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 mb-2 font-semibold">Phone Number *</label>
                                <input type="tel" name="phone" id="phone" required 
                                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 mb-2 font-semibold">Address *</label>
                                <textarea name="address" id="address" rows="3" required 
                                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500"></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 mb-2 font-semibold">City *</label>
                                <input type="text" name="city" id="city" required 
                                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 mb-2 font-semibold">Postal Code *</label>
                                <input type="text" name="postal_code" id="postal_code" required 
                                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            </div>
                        </div>
                        
                        <h3 class="text-xl font-bold mt-8 mb-4">Payment Method</h3>
                        <div class="space-y-3">
                            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="bank_transfer" required class="mr-3">
                                <i class="bi bi-bank2 text-2xl text-blue-500 mr-3"></i>
                                <div>
                                    <span class="font-semibold">Bank Transfer</span>
                                    <p class="text-sm text-gray-500">BCA, Mandiri, BNI, BRI</p>
                                </div>
                            </label>
                            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="credit_card" class="mr-3">
                                <i class="bi bi-credit-card text-2xl text-green-500 mr-3"></i>
                                <div>
                                    <span class="font-semibold">Credit / Debit Card</span>
                                    <p class="text-sm text-gray-500">Visa, Mastercard, JCB</p>
                                </div>
                            </label>
                            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="e_wallet" class="mr-3">
                                <i class="bi bi-wallet2 text-2xl text-orange-500 mr-3"></i>
                                <div>
                                    <span class="font-semibold">E-Wallet</span>
                                    <p class="text-sm text-gray-500">GoPay, OVO, DANA, ShopeePay</p>
                                </div>
                            </label>
                        </div>
                        
                        <button type="submit" class="w-full bg-pink-500 text-white py-3 rounded-lg font-semibold hover:bg-pink-600 transition mt-8">
                            <i class="bi bi-check-circle"></i> Place Order
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                    <h3 class="text-xl font-bold mb-4">Your Order</h3>
                    
                    <div class="max-h-64 overflow-y-auto mb-4">
                        <?php foreach($cart_items as $item): ?>
                        <div class="flex gap-3 mb-3 pb-3 border-b">
                            <img src="<?= htmlspecialchars($item['product']['image_url']) ?>" class="w-16 h-16 object-cover rounded">
                            <div class="flex-1">
                                <p class="font-semibold text-sm"><?= htmlspecialchars($item['product']['name']) ?></p>
                                <p class="text-xs text-gray-500">Qty: <?= $item['quantity'] ?></p>
                                <p class="text-pink-600 font-semibold text-sm">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="space-y-2 border-t pt-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <?php if($shipping == 0): ?>
                                <span class="text-green-500">Free</span>
                            <?php else: ?>
                                <span>Rp <?= number_format($shipping, 0, ',', '.') ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="flex justify-between font-bold text-lg pt-2 border-t">
                            <span>Total</span>
                            <span class="text-pink-600">Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                        </div>
                    </div>
                    
                    <?php if($total < 500000): ?>
                        <div class="mt-4 p-3 bg-yellow-50 rounded-lg">
                            <p class="text-sm text-yellow-800">
                                <i class="bi bi-info-circle"></i> 
                                Add Rp <?= number_format(500000 - $total, 0, ',', '.') ?> more to get free shipping!
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
    function validateForm() {
        let fullname = document.getElementById('fullname').value.trim();
        let phone = document.getElementById('phone').value.trim();
        let address = document.getElementById('address').value.trim();
        let city = document.getElementById('city').value.trim();
        let postal = document.getElementById('postal_code').value.trim();
        
        if(!fullname || !phone || !address || !city || !postal) {
            alert('Please fill in all shipping information fields');
            return false;
        }
        
        let paymentSelected = false;
        let payments = document.querySelectorAll('input[name="payment_method"]');
        for(let i = 0; i < payments.length; i++) {
            if(payments[i].checked) {
                paymentSelected = true;
                break;
            }
        }
        
        if(!paymentSelected) {
            alert('Please select a payment method');
            return false;
        }
        
        return confirm('Confirm your order?');
    }
    </script>
</body>
</html>
<?php
require_once 'config/database.php';

if(!isset($_SESSION['last_order'])) {
    redirect('index.php');
}

$order_number = $_SESSION['last_order'];
unset($_SESSION['last_order']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - GlowSkincare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center py-12">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-xl shadow-md p-8 max-w-2xl mx-auto text-center">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="bi bi-check-lg text-5xl text-green-500"></i>
                </div>
                
                <h1 class="text-3xl font-bold mb-2">Order Successful!</h1>
                <p class="text-gray-600 mb-4">Thank you for your purchase</p>
                
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <p class="text-gray-600">Order Number</p>
                    <p class="text-2xl font-bold text-pink-600"><?= htmlspecialchars($order_number) ?></p>
                </div>
                
                <p class="text-gray-600 mb-6">
                    We've sent a confirmation email with your order details.<br>
                    You can track your order status in your account.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="orders.php" class="bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600 transition">
                        <i class="bi bi-box"></i> View My Orders
                    </a>
                    <a href="products.php" class="border border-pink-500 text-pink-500 px-6 py-2 rounded-lg hover:bg-pink-50 transition">
                        <i class="bi bi-shop"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
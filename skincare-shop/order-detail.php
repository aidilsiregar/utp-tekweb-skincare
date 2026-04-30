<?php
require_once 'config/database.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if(!$order) {
    redirect('orders.php');
}

// Get order items
$stmt = $pdo->prepare("SELECT oi.*, p.name, p.image_url FROM order_items oi 
                       JOIN products p ON oi.product_id = p.id 
                       WHERE oi.order_id = ?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Detail - GlowSkincare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Simple Header -->
    <div class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold text-pink-500">
                    <i class="bi bi-flower2"></i> GlowSkincare
                </a>
                <a href="orders.php" class="text-gray-600 hover:text-pink-500">
                    <i class="bi bi-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Order Details</h1>
        <p class="text-gray-600 mb-6">Order #<?= htmlspecialchars($order['order_number']) ?></p>
        
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6 border-b">
                <div class="flex flex-wrap justify-between gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Order Date</p>
                        <p class="font-semibold"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Order Status</p>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                            <?php 
                            $status_colors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'processing' => 'bg-blue-100 text-blue-800',
                                'shipped' => 'bg-purple-100 text-purple-800',
                                'delivered' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                            echo $status_colors[$order['status']] ?? 'bg-gray-100';
                            ?>">
                            <?= ucfirst($order['status']) ?>
                        </span>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Payment Method</p>
                        <p><?= str_replace('_', ' ', ucfirst($order['payment_method'])) ?></p>
                    </div>
                </div>
            </div>
            
            <div class="p-6 border-b">
                <h3 class="font-bold text-lg mb-4">Shipping Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Full Name</p>
                        <p><?= htmlspecialchars($order['fullname']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Phone</p>
                        <p><?= htmlspecialchars($order['phone']) ?></p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-gray-500 text-sm">Address</p>
                        <p><?= nl2br(htmlspecialchars($order['address'])) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">City</p>
                        <p><?= htmlspecialchars($order['city']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Postal Code</p>
                        <p><?= htmlspecialchars($order['postal_code']) ?></p>
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                <h3 class="font-bold text-lg mb-4">Order Items</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Product</th>
                                <th class="px-4 py-2 text-center">Quantity</th>
                                <th class="px-4 py-2 text-right">Price</th>
                                <th class="px-4 py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($items as $item): ?>
                            <tr class="border-b">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="<?= htmlspecialchars($item['image_url']) ?>" class="w-12 h-12 object-cover rounded">
                                        <span><?= htmlspecialchars($item['name']) ?></span>
                                    </div>
                                 </td>
                                <td class="px-4 py-3 text-center">x <?= $item['quantity'] ?></td>
                                <td class="px-4 py-3 text-right">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                <td class="px-4 py-3 text-right font-semibold">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right font-semibold">Subtotal</td>
                                <td class="px-4 py-3 text-right">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right font-semibold">Shipping</td>
                                <td class="px-4 py-3 text-right">Rp <?= number_format($order['shipping_cost'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right font-bold text-lg">Total</td>
                                <td class="px-4 py-3 text-right font-bold text-pink-600 text-lg">
                                    Rp <?= number_format($order['grand_total'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
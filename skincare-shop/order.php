<?php
require_once 'config/database.php';

if(!isLoggedIn()) {
    redirect('login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - GlowSkincare</title>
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
                <div class="flex gap-4">
                    <a href="index.php" class="text-gray-600 hover:text-pink-500">Home</a>
                    <a href="products.php" class="text-gray-600 hover:text-pink-500">Products</a>
                    <a href="logout.php" class="text-red-500 hover:text-red-600">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">My Orders</h1>
        
        <?php
        // Get user orders
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$_SESSION['user_id']]);
        $orders = $stmt->fetchAll();
        ?>
        
        <?php if(empty($orders)): ?>
            <div class="text-center py-16 bg-white rounded-xl shadow-md">
                <i class="bi bi-box-seam text-6xl text-gray-400 mb-4"></i>
                <h2 class="text-2xl font-bold mb-2">No Orders Yet</h2>
                <p class="text-gray-600 mb-6">You haven't placed any orders yet</p>
                <a href="products.php" class="bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600">
                    Start Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach($orders as $order): ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6 border-b bg-gray-50">
                            <div class="flex flex-wrap justify-between items-center gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Order Number</p>
                                    <p class="font-bold text-lg"><?= htmlspecialchars($order['order_number']) ?></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Date</p>
                                    <p><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Total</p>
                                    <p class="font-bold text-pink-600">Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></p>
                                </div>
                                <div>
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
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
                                <a href="order-detail.php?id=<?= $order['id'] ?>" class="text-pink-500 hover:underline">
                                    View Details →
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
require_once '../config/database.php';

if(!isAdmin()) {
    redirect('../login.php');
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';
$params = [];

if($search) {
    $where = "WHERE name LIKE ? OR category LIKE ?";
    $params = ["%$search%", "%$search%"];
}

// Get total
$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM products $where");
$totalStmt->execute($params);
$total = $totalStmt->fetchColumn();
$total_pages = ceil($total / $limit);

// Get products
$sql = "SELECT * FROM products $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get statistics
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$lowStock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock < 10")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GlowSkincare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-900 text-white fixed h-full overflow-y-auto">
            <div class="p-6 border-b border-gray-800">
                <div class="flex items-center space-x-2">
                    <i class="bi bi-flower2 text-2xl text-pink-400"></i>
                    <span class="text-xl font-bold">GlowSkincare</span>
                </div>
                <p class="text-xs text-gray-400 mt-1">Admin Panel</p>
            </div>
            <nav class="mt-6">
                <a href="index.php" class="flex items-center space-x-3 px-6 py-3 bg-pink-600">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="products.php" class="flex items-center space-x-3 px-6 py-3 hover:bg-gray-800 transition">
                    <i class="bi bi-box-seam"></i>
                    <span>Products</span>
                </a>
                <a href="orders.php" class="flex items-center space-x-3 px-6 py-3 hover:bg-gray-800 transition">
                    <i class="bi bi-cart"></i>
                    <span>Orders</span>
                </a>
                <a href="users.php" class="flex items-center space-x-3 px-6 py-3 hover:bg-gray-800 transition">
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </a>
                <hr class="my-4 border-gray-800">
                <a href="../index.php" class="flex items-center space-x-3 px-6 py-3 hover:bg-gray-800 transition">
                    <i class="bi bi-house"></i>
                    <span>View Website</span>
                </a>
                <a href="../logout.php" class="flex items-center space-x-3 px-6 py-3 hover:bg-gray-800 transition">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Bar -->
            <div class="bg-white shadow-sm px-8 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <img src="https://via.placeholder.com/40" alt="Admin" class="w-10 h-10 rounded-full">
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Total Products</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2"><?= $totalProducts ?></p>
                            </div>
                            <i class="bi bi-box-seam text-4xl text-pink-400"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Total Users</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2"><?= $totalUsers ?></p>
                            </div>
                            <i class="bi bi-people text-4xl text-blue-400"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Low Stock Items</p>
                                <p class="text-3xl font-bold text-orange-500 mt-2"><?= $lowStock ?></p>
                            </div>
                            <i class="bi bi-exclamation-triangle text-4xl text-orange-400"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Total Orders</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2">0</p>
                            </div>
                            <i class="bi bi-cart text-4xl text-green-400"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Products Table -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="p-6 border-b">
                        <div class="flex justify-between items-center">
                            <h2 class="text-xl font-semibold">Recent Products</h2>
                            <a href="create.php" class="bg-pink-500 text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition">
                                <i class="bi bi-plus-circle"></i> Add Product
                            </a>
                        </div>
                        
                        <!-- Search -->
                        <form method="GET" class="mt-4">
                            <div class="flex gap-2">
                                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
                                       placeholder="Search products..." 
                                       class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                                <button type="submit" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
                                    <i class="bi bi-search"></i> Search
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <?php if(empty($products)): ?>
                                    <tr>
                                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                            No products found
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($products as $product): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4"><?= $product['id'] ?></td>
                                        <td class="px-6 py-4">
                                            <img src="<?= $product['image_url'] ?>" class="w-12 h-12 object-cover rounded">
                                        </td>
                                        <td class="px-6 py-4 font-medium"><?= htmlspecialchars($product['name']) ?></td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 bg-pink-100 text-pink-600 rounded-full text-xs">
                                                <?= htmlspecialchars($product['category']) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">Rp <?= number_format($product['price'], 0, ',', '.') ?></td>
                                        <td class="px-6 py-4">
                                            <?php if($product['stock'] < 10 && $product['stock'] > 0): ?>
                                                <span class="text-orange-500 font-semibold"><?= $product['stock'] ?></span>
                                            <?php elseif($product['stock'] == 0): ?>
                                                <span class="text-red-500 font-semibold">Out of Stock</span>
                                            <?php else: ?>
                                                <span class="text-green-500"><?= $product['stock'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <a href="edit.php?id=<?= $product['id'] ?>" 
                                                   class="text-blue-500 hover:text-blue-700">
                                                    <i class="bi bi-pencil-square text-lg"></i>
                                                </a>
                                                <a href="delete.php?id=<?= $product['id'] ?>" 
                                                   onclick="return confirm('Are you sure you want to delete this product?')"
                                                   class="text-red-500 hover:text-red-700">
                                                    <i class="bi bi-trash3 text-lg"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if($total_pages > 1): ?>
                    <div class="px-6 py-4 border-t">
                        <div class="flex justify-center space-x-2">
                            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" 
                                   class="px-3 py-1 border rounded <?= $i == $page ? 'bg-pink-500 text-white' : 'hover:bg-gray-100' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
require_once 'config/database.php';
include 'includes/header.php';

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

// Filter by category
$category = isset($_GET['category']) ? $_GET['category'] : '';
// Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
// Sort
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'latest';

// Build query
$where = [];
$params = [];

if($category) {
    $where[] = "category = ?";
    $params[] = $category;
}

if($search) {
    $where[] = "(name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Order by
switch($sort) {
    case 'price_low':
        $orderBy = "ORDER BY price ASC";
        break;
    case 'price_high':
        $orderBy = "ORDER BY price DESC";
        break;
    case 'name_asc':
        $orderBy = "ORDER BY name ASC";
        break;
    default:
        $orderBy = "ORDER BY created_at DESC";
}

// Get total products for pagination
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products $whereClause");
$countStmt->execute($params);
$totalProducts = $countStmt->fetchColumn();
$totalPages = ceil($totalProducts / $limit);

// Get products
$sql = "SELECT * FROM products $whereClause $orderBy LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get all categories for filter
$categories = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll();
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-pink-500 to-purple-600 text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Our Products</h1>
        <p class="text-lg">Discover our complete collection of skincare products</p>
    </div>
</section>

<!-- Filter and Sort Section -->
<section class="py-8 bg-white border-b">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <!-- Filter by Category -->
            <div class="flex flex-wrap gap-2">
                <a href="products.php" class="px-4 py-2 rounded-full <?= !$category ? 'bg-pink-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?> transition">
                    All
                </a>
                <?php foreach($categories as $cat): ?>
                <a href="?category=<?= urlencode($cat['category']) ?>&search=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>" 
                   class="px-4 py-2 rounded-full <?= $category == $cat['category'] ? 'bg-pink-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?> transition">
                    <?= htmlspecialchars($cat['category']) ?>
                </a>
                <?php endforeach; ?>
            </div>
            
            <!-- Sort By -->
            <div class="flex items-center gap-2">
                <label class="text-gray-600">Sort by:</label>
                <select id="sort-select" class="px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    <option value="latest" <?= $sort == 'latest' ? 'selected' : '' ?>>Latest</option>
                    <option value="price_low" <?= $sort == 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_high" <?= $sort == 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="name_asc" <?= $sort == 'name_asc' ? 'selected' : '' ?>>Name: A to Z</option>
                </select>
            </div>
        </div>
        
        <!-- Search Bar Mobile/Desktop -->
        <div class="mt-4">
            <form method="GET" class="flex gap-2">
                <?php if($category): ?>
                    <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
                <?php endif; ?>
                <?php if($sort): ?>
                    <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
                <?php endif; ?>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
                       placeholder="Search products..." 
                       class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                <button type="submit" class="bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600 transition">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Products Grid -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <!-- Results count -->
        <div class="mb-6 text-gray-600">
            Showing <?= count($products) ?> of <?= $totalProducts ?> products
        </div>
        
        <?php if(empty($products)): ?>
            <!-- No results -->
            <div class="text-center py-12">
                <i class="bi bi-emoji-frown text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-2">No products found</h3>
                <p class="text-gray-500">Try adjusting your search or filter criteria</p>
                <a href="products.php" class="inline-block mt-4 bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600">
                    Clear filters
                </a>
            </div>
        <?php else: ?>
            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($products as $product): ?>
                <div class="product-card bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-xl transition">
                    <div class="relative overflow-hidden h-64">
                        <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>" 
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                        <?php if($product['stock'] < 10 && $product['stock'] > 0): ?>
                            <div class="absolute top-2 left-2 bg-orange-500 text-white text-xs px-2 py-1 rounded-full">
                                Low Stock
                            </div>
                        <?php elseif($product['stock'] == 0): ?>
                            <div class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                Out of Stock
                            </div>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                            <a href="product-detail.php?id=<?= $product['id'] ?>" class="bg-white text-pink-600 px-4 py-2 rounded-lg font-semibold mx-1">
                                Quick View
                            </a>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs text-pink-500 font-semibold bg-pink-50 px-2 py-1 rounded">
                                <?= htmlspecialchars($product['category']) ?>
                            </span>
                            <div class="flex text-yellow-400 text-sm">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                        </div>
                        <h3 class="font-semibold text-lg mb-1 line-clamp-1"><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="text-gray-600 text-sm mb-2 line-clamp-2"><?= htmlspecialchars(substr($product['description'], 0, 80)) ?>...</p>
                        <div class="flex justify-between items-center mt-3">
                            <div>
                                <span class="text-pink-600 font-bold text-xl">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                                <?php if($product['stock'] > 0): ?>
                                    <span class="text-xs text-green-500 block">In Stock</span>
                                <?php else: ?>
                                    <span class="text-xs text-red-500 block">Out of Stock</span>
                                <?php endif; ?>
                            </div>
                            <div class="flex gap-2">
                                <a href="product-detail.php?id=<?= $product['id'] ?>" class="bg-pink-500 text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition text-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if($totalPages > 1): ?>
            <div class="flex justify-center mt-12">
                <nav class="flex gap-2">
                    <?php if($page > 1): ?>
                        <a href="?page=<?= $page-1 ?>&category=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>" 
                           class="px-4 py-2 border rounded-lg hover:bg-gray-100 transition">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    <?php endif; ?>
                    
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if($i == $page): ?>
                            <span class="px-4 py-2 bg-pink-500 text-white rounded-lg"><?= $i ?></span>
                        <?php elseif($i <= 3 || $i > $totalPages - 3 || ($i >= $page-1 && $i <= $page+1)): ?>
                            <a href="?page=<?= $i ?>&category=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>" 
                               class="px-4 py-2 border rounded-lg hover:bg-gray-100 transition">
                                <?= $i ?>
                            </a>
                        <?php elseif($i == 4 && $page > 4): ?>
                            <span class="px-4 py-2">...</span>
                        <?php elseif($i == $totalPages-3 && $page < $totalPages-3): ?>
                            <span class="px-4 py-2">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if($page < $totalPages): ?>
                        <a href="?page=<?= $page+1 ?>&category=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>" 
                           class="px-4 py-2 border rounded-lg hover:bg-gray-100 transition">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<script>
    // Sort select handler
    document.getElementById('sort-select').addEventListener('change', function() {
        const url = new URL(window.location.href);
        url.searchParams.set('sort', this.value);
        window.location.href = url.toString();
    });
</script>

<?php include 'includes/footer.php'; ?>
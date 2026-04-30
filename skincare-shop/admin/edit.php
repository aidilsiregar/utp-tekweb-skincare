<?php
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if(!$product) {
    header('Location: index.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    $image_url = $_POST['image_url'];
    
    $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, price=?, description=?, stock=?, image_url=? WHERE id=?");
    $stmt->execute([$name, $category, $price, $description, $stock, $image_url, $id]);
    
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold mb-6">Edit Product</h1>
            
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Product Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Category</label>
                    <select name="category" required class="w-full px-4 py-2 border rounded-lg">
                        <option value="Cleanser" <?= $product['category'] == 'Cleanser' ? 'selected' : '' ?>>Cleanser</option>
                        <option value="Toner" <?= $product['category'] == 'Toner' ? 'selected' : '' ?>>Toner</option>
                        <option value="Moisturizer" <?= $product['category'] == 'Moisturizer' ? 'selected' : '' ?>>Moisturizer</option>
                        <option value="Serum" <?= $product['category'] == 'Serum' ? 'selected' : '' ?>>Serum</option>
                        <option value="Sunscreen" <?= $product['category'] == 'Sunscreen' ? 'selected' : '' ?>>Sunscreen</option>
                        <option value="Night Care" <?= $product['category'] == 'Night Care' ? 'selected' : '' ?>>Night Care</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Price (Rp)</label>
                    <input type="number" name="price" value="<?= $product['price'] ?>" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Stock</label>
                    <input type="number" name="stock" value="<?= $product['stock'] ?>" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Image URL</label>
                    <input type="url" name="image_url" value="<?= $product['image_url'] ?>" class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="5" required class="w-full px-4 py-2 border rounded-lg"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" class="bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600">Update Product</button>
                    <a href="index.php" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
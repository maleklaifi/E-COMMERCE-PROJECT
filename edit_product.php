<?php
session_start();
require 'db.php';

// Gatekeeper
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// 1. Fetch categories for the dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// 2. Fetch current product data
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $image_url = $_POST['image_url'];

    // 3. Update query
    $sql = "UPDATE products SET name = ?, price = ?, category_id = ?, image_url = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $price, $category_id, $image_url, $id])) {
        header("Location: products_list.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow mx-auto" style="max-width: 600px;">
            <div class="card-body">
                <h3 class="mb-4">Edit Product</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Product Image URL</label>
                        <input type="text" name="image_url" class="form-control" value="<?= htmlspecialchars($product['image_url'] ?? '') ?>" placeholder="Paste link here">
                        <?php if(!empty($product['image_url'])): ?>
                            <div class="mt-2 text-center">
                                <p class="small text-muted mb-1">Current preview:</p>
                                <img src="<?= $product['image_url'] ?>" style="max-width: 150px; border-radius: 8px;" class="shadow-sm">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-bold">Update Product</button>
                    <div class="text-center mt-3">
                        <a href="products_list.php" class="text-decoration-none text-muted">Back to List</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
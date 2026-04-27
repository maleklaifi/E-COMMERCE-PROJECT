<?php
session_start();
require 'db.php';

// Safety check: Only let logged-in users see this
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$products = $pdo->query("SELECT products.*, categories.name as cat_name FROM products JOIN categories ON products.category_id = categories.id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Our Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>
    <div class="container">
        <div class="row">
            <?php foreach ($products as $p): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= !empty($p['image_url']) ? $p['image_url'] : 'https://via.placeholder.com/300' ?>"
                            class="card-img-top" alt="product image" style="height: 200px; object-fit: cover;">

                        <div class="card-body">
                            <span class="badge bg-primary mb-2"><?= $p['cat_name'] ?></span>
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($p['name']) ?></h5>
                            <p class="card-text text-success fs-5">$<?= number_format($p['price'], 2) ?></p>
                            <div class="d-grid">
                                <button class="btn btn-dark">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>
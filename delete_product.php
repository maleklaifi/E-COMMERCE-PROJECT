<?php
require 'db.php';

// Check if an ID was sent in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // SQL to delete the product
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$id])) {
        // Redirect back to the product list after deleting
        header("Location: products_list.php");
        exit();
    }
}
?>
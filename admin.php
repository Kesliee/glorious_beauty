<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Fetch products
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Glorious Beauty</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { padding: 40px 8%; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .admin-table th, .admin-table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .admin-table img { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .btn-action { padding: 5px 10px; text-decoration: none; border-radius: 4px; color: #fff; font-size: 0.85rem; }
        .btn-edit { background: #2196F3; }
        .btn-delete { background: #f44336; }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="admin-header">
        <h1>Admin Control Panel</h1>
        <div>
            <a href="messages.php" class="btn" style="background: #555; text-decoration: none;">View Messages</a>
            <a href="logout.php" class="btn" style="background: #f44336; text-decoration: none;">Logout</a>
        </div>
    </div>

    <h3>Add New Product</h3>
    <form action="addProduct.php" method="post" enctype="multipart/form-data" style="max-width: 100%; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 40px;">
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="number" step="0.01" name="price" placeholder="Price ($)" required>
        <select name="category" required style="padding: 12px; border-radius: 6px; border: 1px solid #ccc;">
            <option value="skincare">Skincare</option>
            <option value="makeup">Makeup</option>
            <option value="fragrance">Fragrance</option>
        </select>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit" style="grid-column: 1/-1;">Add Product</button>
    </form>

    <h3>Current Products</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><img src="<?= htmlspecialchars($p['image']) ?>" alt=""></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= ucfirst(htmlspecialchars($p['category'])) ?></td>
                <td>$<?= number_format((float)$p['price'], 2) ?></td>
                <td>
                    <a href="editProduct.php?id=<?= $p['id'] ?>" class="btn-action btn-edit">Edit</a>
                    <a href="deleteProduct.php?id=<?= $p['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
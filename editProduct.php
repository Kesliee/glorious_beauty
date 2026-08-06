<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: admin.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $price    = trim($_POST['price']);
    $category = trim($_POST['category']);
    $imagePath = $product['image'];

    // Check if new image was uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $dest_path = './images/' . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $imagePath = 'images/' . $newFileName;
        }
    }

    $updateStmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, category = ?, image = ? WHERE id = ?");
    $updateStmt->execute([$name, $price, $category, $imagePath, $id]);

    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product | Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div style="max-width: 500px; margin: 50px auto; padding: 20px;">
    <h2>Edit Product</h2>
    <form action="editProduct.php?id=<?= $id ?>" method="post" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
        
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
        
        <label>Category</label>
        <select name="category" required style="padding: 12px; border-radius: 6px; border: 1px solid #ccc;">
            <option value="skincare" <?= $product['category'] === 'skincare' ? 'selected' : '' ?>>Skincare</option>
            <option value="makeup" <?= $product['category'] === 'makeup' ? 'selected' : '' ?>>Makeup</option>
            <option value="fragrance" <?= $product['category'] === 'fragrance' ? 'selected' : '' ?>>Fragrance</option>
        </select>

        <label>Current Image</label>
        <img src="<?= htmlspecialchars($product['image']) ?>" width="100" style="margin-bottom: 10px; border-radius: 6px;">
        
        <label>Replace Image (Optional)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Update Product</button>
        <a href="admin.php" style="display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none;">Cancel</a>
    </form>
</div>
</body>
</html>
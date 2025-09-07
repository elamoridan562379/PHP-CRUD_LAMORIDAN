<?php
require_once 'product.php';
$product = new Product();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: main.php");
    exit;
}

$data = $product->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($product->update($id, $_POST['name'], $_POST['price'], $_POST['quantity'])) {
        header("Location: main.php");
        exit;
    } else {
        echo "Failed to update product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Edit Product</h2>
    <form method="post">
        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" value="<?= $data['name'] ?>" required class="form-control">
        </div>
        <div class="mb-3">
            <label>Price:</label>
            <input type="number" step="0.01" name="price" value="<?= $data['price'] ?>" required class="form-control">
        </div>
        <div class="mb-3">
            <label>Quantity:</label>
            <input type="number" name="quantity" value="<?= $data['quantity'] ?>" required class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="main.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>

<?php
require_once 'product.php';

$product = new Product();

$id = $_GET['id'] ?? null;

if ($id) {
    $product->delete($id);
}

header("Location: main.php");
exit;
?>

<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['tambah_keranjang'])) {
    $product_id = (int) $_POST['product_id'];
    $qty        = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;

    $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ? AND is_active = 1");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $produk = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($produk && $produk['stock'] > 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $qty;
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }

        if ($_SESSION['cart'][$product_id] > $produk['stock']) {
            $_SESSION['cart'][$product_id] = $produk['stock'];
        }
    }

    header("Location: ../Public/index.php?status=masuk_keranjang");
    exit;
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    unset($_SESSION['cart'][$id_hapus]);

    header("Location: ../Public/checkout.php");
    exit;
}
?>
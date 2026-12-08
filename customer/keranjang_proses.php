<?php
session_start();
require '../includes/mysqlconn.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_keranjang'])) {
    $product_id = (int) $_POST['product_id'];
    $qty        = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;

    $q = "SELECT stock FROM products WHERE id = $product_id AND is_active = 1 LIMIT 1";
    $r = @mysqli_query($dbc, $q);

    if ($r && mysqli_num_rows($r) == 1) {
        $produk = mysqli_fetch_array($r, MYSQLI_ASSOC);

        if ($produk['stock'] > 0) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] += $qty;
            } else {
                $_SESSION['cart'][$product_id] = $qty;
            }

            if ($_SESSION['cart'][$product_id] > $produk['stock']) {
                $_SESSION['cart'][$product_id] = $produk['stock'];
            }
        }
    }

    mysqli_close($dbc);
    header("Location: ../Public/HTML/index.php?status=masuk_keranjang");
    exit();
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    unset($_SESSION['cart'][$id_hapus]);

    mysqli_close($dbc);
    header("Location: ../Public/HTML/checkout.php");
    exit();
}
?>
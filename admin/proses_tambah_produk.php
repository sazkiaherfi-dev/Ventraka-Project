<?php
session_start();
include '../koneksi.php';

if (isset($_POST['tambah'])) {
    $name        = trim($_POST['name']);
    $category    = trim($_POST['category']);
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $description = trim($_POST['description']);
    $image_path  = "";

    // Cek jika admin mengupload foto produk ke folder image
    if ($_FILES['image']['name'] != "") {
        $nama_file = time() . "_" . $_FILES['image']['name'];
        $tmp_file  = $_FILES['image']['tmp_name'];
        $tujuan    = "../image/" . $nama_file;

        if (move_uploaded_file($tmp_file, $tujuan)) {
            $image_path = "image/" . $nama_file;
        }
    }

    $sql  = "INSERT INTO products (name, category, price, stock, description, image_path) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiiss", $name, $category, $price, $stock, $description, $image_path);

    if ($stmt->execute()) {
        echo "<script>
                alert('Produk berhasil ditambahkan!');
                window.location='kelola_produk.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambah produk!');
                window.location='kelola_produk.php';
              </script>";
    }
    $stmt->close();
}
?>
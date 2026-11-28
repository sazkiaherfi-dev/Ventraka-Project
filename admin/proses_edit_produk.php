<?php
session_start();
include '../koneksi.php';

if (isset($_POST['update'])) {
    $id          = $_POST['id'];
    $name        = trim($_POST['name']);
    $category    = trim($_POST['category']);
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $description = trim($_POST['description']);

    // Ambil data lama untuk mengecek gambar lama
    $cek = $conn->prepare("SELECT image_path FROM products WHERE id = ?");
    $cek->bind_param("i", $id);
    $cek->execute();
    $data_lama  = $cek->get_result()->fetch_assoc();
    $image_path = $data_lama['image_path'];
    $cek->close();

    // Jika ada foto baru yang diupload
    if ($_FILES['image']['name'] != "") {
        $nama_file = time() . "_" . $_FILES['image']['name'];
        $tmp_file  = $_FILES['image']['tmp_name'];
        $tujuan    = "../image/" . $nama_file;

        if (move_uploaded_file($tmp_file, $tujuan)) {
            // Hapus foto lama jika ada
            if ($image_path != "" && file_exists("../" . $image_path)) {
                unlink("../" . $image_path);
            }
            $image_path = "image/" . $nama_file;
        }
    }

    $sql  = "UPDATE products SET name=?, category=?, price=?, stock=?, description=?, image_path=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiissi", $name, $category, $price, $stock, $description, $image_path, $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data produk berhasil diubah!');
                window.location='kelola_produk.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengubah data!');
                window.location='kelola_produk.php';
              </script>";
    }
    $stmt->close();
}
?>
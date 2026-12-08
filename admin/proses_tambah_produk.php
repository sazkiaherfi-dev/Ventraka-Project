<?php
include 'cek_Admin.php';
require '../includes/mysqlconn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $errors = array();

    // Validasi input wajib
    if (empty(trim($_POST['name']))) {
        $errors[] = 'Nama produk wajib diisi.';
    } else {
        $name = mysqli_real_escape_string($dbc, trim($_POST['name']));
    }

    if (empty($_POST['category'])) {
        $errors[] = 'Kategori produk wajib dipilih.';
    } else {
        $category = mysqli_real_escape_string($dbc, trim($_POST['category']));
    }

    if (!isset($_POST['price']) || $_POST['price'] === '') {
        $errors[] = 'Harga produk wajib diisi.';
    } else {
        $price = (int) $_POST['price'];
    }

    if (!isset($_POST['stock']) || $_POST['stock'] === '') {
        $errors[] = 'Stok produk wajib diisi.';
    } else {
        $stock = (int) $_POST['stock'];
    }

    $description = isset($_POST['description']) ? mysqli_real_escape_string($dbc, trim($_POST['description'])) : '';

    // Validasi & upload gambar ke folder ../image/
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = array('jpg', 'jpeg', 'png', 'webp', 'gif');

        if (in_array($ext, $allowed)) {
            $image_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['image']['name']);
            $target_dir = '../image/';

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image_name)) {
                $errors[] = 'Gagal mengunggah file gambar ke server.';
            }
        } else {
            $errors[] = 'Format gambar harus JPG, JPEG, PNG, WEBP, atau GIF.';
        }
    } else {
        $errors[] = 'Gambar produk wajib diunggah.';
    }

    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        $q = "INSERT INTO products (name, category, price, stock, description, image_path) 
              VALUES ('$name', '$category', $price, $stock, '$description', '$image_name')";
        $r = @mysqli_query($dbc, $q);

        if ($r && mysqli_affected_rows($dbc) == 1) {
            mysqli_close($dbc);
            echo "<script>
                    alert('Produk berhasil ditambahkan!');
                    window.location='../Public/HTML/admin.php';
                  </script>";
            exit();
        } else {
            $err_msg = addslashes(mysqli_error($dbc));
            mysqli_close($dbc);
            echo "<script>
                    alert('Gagal menyimpan produk ke database: $err_msg');
                    window.location='../Public/HTML/admin.php';
                  </script>";
            exit();
        }
    } else {
        $pesan = addslashes(implode('\\n', $errors));
        mysqli_close($dbc);
        echo "<script>
                alert('$pesan');
                window.location='../Public/HTML/admin.php';
              </script>";
        exit();
    }
} else {
    header('Location: ../Public/HTML/admin.php');
    exit();
}
?>
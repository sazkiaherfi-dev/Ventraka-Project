<?php # Edit Produk - Mengikuti Pola Script 10.3
// Halaman ini digunakan untuk mengedit data produk di dashboard admin.

$page_title = 'Edit Produk - Ventraka';
include ('../includes/header.php');
echo '<h1>Edit Produk</h1>';

// Cek validitas ID produk melalui GET (dari link tabel) atau POST (dari submit form):
if ( (isset($_GET['id'])) && (is_numeric($_GET['id'])) ) {
	$id = $_GET['id'];
} elseif ( (isset($_POST['id'])) && (is_numeric($_POST['id'])) ) {
	$id = $_POST['id'];
} else {
	echo '<p class="error">Halaman ini diakses dengan cara yang salah.</p>';
	include ('../includes/footer.php');
	exit();
}

require ('../includes/mysqlconn.php');

// Cek apakah form sudah disubmit:
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	$errors = array();

	// Validasi Nama Produk:
	if (empty($_POST['name'])) {
		$errors[] = 'Anda lupa memasukkan nama produk.';
	} else {
		$name = mysqli_real_escape_string($dbc, trim($_POST['name']));
	}

	// Validasi Kategori:
	if (empty($_POST['category'])) {
		$errors[] = 'Anda lupa memasukkan kategori produk.';
	} else {
		$category = mysqli_real_escape_string($dbc, trim($_POST['category']));
	}

	// Validasi Harga:
	if (empty($_POST['price']) || !is_numeric($_POST['price'])) {
		$errors[] = 'Anda lupa memasukkan harga produk yang valid.';
	} else {
		$price = mysqli_real_escape_string($dbc, trim($_POST['price']));
	}

	// Validasi Stok:
	if (!isset($_POST['stock']) || $_POST['stock'] === '' || !is_numeric($_POST['stock'])) {
		$errors[] = 'Anda lupa memasukkan jumlah stok yang valid.';
	} else {
		$stock = mysqli_real_escape_string($dbc, trim($_POST['stock']));
	}

	// Validasi Deskripsi:
	if (empty($_POST['description'])) {
		$errors[] = 'Anda lupa memasukkan deskripsi produk.';
	} else {
		$description = mysqli_real_escape_string($dbc, trim($_POST['description']));
	}

	if (empty($errors)) { // Jika semua input valid

		// Ambil image_path lama dari database:
		$q_cek = "SELECT image_path FROM products WHERE id=$id LIMIT 1";
		$r_cek = @mysqli_query($dbc, $q_cek);
		$data_lama = mysqli_fetch_array($r_cek, MYSQLI_ASSOC);
		$image_path = $data_lama['image_path'];

		// Cek jika ada file gambar baru yang diunggah:
		if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
			$nama_file = time() . "_" . basename($_FILES['image']['name']);
			$tmp_file  = $_FILES['image']['tmp_name'];
			$tujuan    = "../image/" . $nama_file;

			if (move_uploaded_file($tmp_file, $tujuan)) {
				// Hapus file foto lama jika ada:
				if (!empty($image_path) && file_exists("../" . $image_path)) {
					unlink("../" . $image_path);
				}
				$image_path = mysqli_real_escape_string($dbc, "image/" . $nama_file);
			} else {
				echo '<p class="error">Gagal mengunggah gambar baru.</p>';
			}
		}

		// Jalankan query UPDATE:
		$q = "UPDATE products SET name='$name', category='$category', price='$price', stock='$stock', description='$description', image_path='$image_path' WHERE id=$id LIMIT 1";
		$r = @mysqli_query($dbc, $q);

		if (mysqli_affected_rows($dbc) == 1 || $r) {
			echo '<p>Data produk berhasil diperbarui.</p>';
			echo '<p><a href="../Public/HTML/admin.php">&laquo; Kembali ke Dashboard Admin</a></p>';
		} else {
			echo '<p class="error">Data produk gagal diperbarui karena kesalahan sistem.</p>';
			echo '<p>' . mysqli_error($dbc) . '<br>Query: ' . $q . '</p>';
		}

	} else { // Tampilkan daftar error validasi
		echo '<p class="error">Terjadi kesalahan berikut:<br>';
		foreach ($errors as $msg) {
			echo " - $msg<br>\n";
		}
		echo '</p><p>Silakan coba lagi.</p>';
	}

} // Akhir pengkondisian submit POST

// Selalu tampilkan form edit yang sudah terisi data produk saat ini:
$q = "SELECT name, category, price, stock, description, image_path FROM products WHERE id=$id";
$r = @mysqli_query($dbc, $q);

if (mysqli_num_rows($r) == 1) {

	$row = mysqli_fetch_array($r, MYSQLI_NUM);

	echo '<form action="proses_edit_produk.php" method="post" enctype="multipart/form-data">
	<p>Nama Produk: <input type="text" name="name" size="30" maxlength="100" value="' . htmlspecialchars($row[0]) . '"></p>
	<p>Kategori: <input type="text" name="category" size="25" maxlength="50" value="' . htmlspecialchars($row[1]) . '"></p>
	<p>Harga (Rp): <input type="number" name="price" value="' . $row[2] . '"></p>
	<p>Stok: <input type="number" name="stock" value="' . $row[3] . '"></p>
	<p>Deskripsi:<br><textarea name="description" rows="4" cols="40">' . htmlspecialchars($row[4]) . '</textarea></p>
	<p>Gambar Saat Ini:<br>';
	if (!empty($row[5])) {
		echo '<img src="../' . htmlspecialchars($row[5]) . '" width="120" alt="Produk"><br>';
	}
	echo 'Ganti Gambar (opsional): <input type="file" name="image" accept="image/*"></p>
	<p><input type="submit" name="submit" value="Simpan Perubahan"></p>
	<input type="hidden" name="id" value="' . $id . '">
	</form>';

} else {
	echo '<p class="error">Halaman ini diakses dengan cara yang salah.</p>';
}

mysqli_close($dbc);

include ('../includes/footer.php');
?>
<?php # Edit Profil Customer - Mengikuti Pola Script 10.3
// Halaman ini digunakan oleh customer untuk memperbarui data profilnya sendiri.

session_start();

$page_title = 'Edit Profil - Ventraka';
include ('../includes/header.php');
echo '<h1>Edit Profil Saya</h1>';

// Cek apakah user sudah login melalui SESSION:
if (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id'])) {
	$id = $_SESSION['user_id'];
} else {
	echo '<p class="error">Silakan login terlebih dahulu untuk mengakses halaman ini.</p>';
	include ('../includes/footer.php');
	exit();
}

require ('../includes/mysqlconn.php');

// Cek apakah form sudah disubmit:
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	$errors = array();

	// Validasi Nama Lengkap:
	if (empty($_POST['nama'])) {
		$errors[] = 'Anda lupa memasukkan nama lengkap.';
	} else {
		$nama = mysqli_real_escape_string($dbc, trim($_POST['nama']));
	}

	// Validasi Email:
	if (empty($_POST['email'])) {
		$errors[] = 'Anda lupa memasukkan alamat email.';
	} else {
		$e = mysqli_real_escape_string($dbc, trim($_POST['email']));
	}

	if (empty($errors)) { // Jika semua input valid

		// Cek apakah email sudah dipakai oleh akun lain:
		$q = "SELECT id FROM users WHERE email='$e' AND id != $id";
		$r = @mysqli_query($dbc, $q);
		if (mysqli_num_rows($r) == 0) {

			// Jalankan query UPDATE:
			$q = "UPDATE users SET nama='$nama', email='$e' WHERE id=$id LIMIT 1";
			$r = @mysqli_query($dbc, $q);
			if (mysqli_affected_rows($dbc) == 1 || $r) {

				// Perbarui juga session nama jika disimpan di session:
				$_SESSION['nama'] = $nama;

				echo '<p>Profil Anda berhasil diperbarui.</p>';

			} else {
				echo '<p class="error">Profil gagal diperbarui karena kesalahan sistem. Mohon maaf atas ketidaknyamanannya.</p>';
				echo '<p>' . mysqli_error($dbc) . '<br>Query: ' . $q . '</p>';
			}

		} else { // Email sudah dipakai user lain
			echo '<p class="error">Alamat email tersebut sudah terdaftar pada akun lain.</p>';
		}

	} else { // Tampilkan daftar error validasi
		echo '<p class="error">Terjadi kesalahan berikut:<br>';
		foreach ($errors as $msg) {
			echo " - $msg<br>\n";
		}
		echo '</p><p>Silakan coba lagi.</p>';
	}

} // Akhir pengkondisian submit POST

// Selalu tampilkan form profil yang terisi data terbaru dari database:
$q = "SELECT nama, email FROM users WHERE id=$id";
$r = @mysqli_query($dbc, $q);

if (mysqli_num_rows($r) == 1) {

	$row = mysqli_fetch_array($r, MYSQLI_NUM);

	echo '<form action="edit_profil.php" method="post">
	<p>Nama Lengkap: <input type="text" name="nama" size="30" maxlength="60" value="' . htmlspecialchars($row[0]) . '"></p>
	<p>Alamat Email: <input type="text" name="email" size="30" maxlength="60" value="' . htmlspecialchars($row[1]) . '"></p>
	<p><input type="submit" name="submit" value="Simpan Perubahan"></p>
	</form>';

} else {
	echo '<p class="error">Data pengguna tidak ditemukan.</p>';
}

mysqli_close($dbc);

include ('../includes/footer.php');
?>
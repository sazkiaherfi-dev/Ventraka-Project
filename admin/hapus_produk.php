<?php
$page_title = 'Hapus Produk';
include ('../includes/header.php');
echo '<h1>Hapus Produk</h1>';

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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	if ($_POST['sure'] == 'Yes') {
		$q = "DELETE FROM products WHERE id=$id LIMIT 1";
		$r = @mysqli_query ($dbc, $q);
		if (mysqli_affected_rows($dbc) == 1) {
			echo '<p>Produk berhasil dihapus.</p>';
		} else {
			echo '<p class="error">Produk gagal dihapus karena kesalahan sistem.</p>';
			echo '<p>' . mysqli_error($dbc) . '<br>Query: ' . $q . '</p>';
		}
	} else {
		echo '<p>Produk TIDAK jadi dihapus.</p>';
	}

} else {

	$q = "SELECT name FROM products WHERE id=$id";
	$r = @mysqli_query ($dbc, $q);

	if (mysqli_num_rows($r) == 1) {
		$row = mysqli_fetch_array ($r, MYSQLI_NUM);
		echo "<h3>Nama Produk: $row[0]</h3>
		Apakah Anda yakin ingin menghapus produk ini?";

		echo '<form action="hapus_produk.php" method="post">
	<input type="radio" name="sure" value="Yes"> Yes
	<input type="radio" name="sure" value="No" checked="checked"> No
	<input type="submit" name="submit" value="Submit">
	<input type="hidden" name="id" value="' . $id . '">
	</form>';
	} else {
		echo '<p class="error">Halaman ini diakses dengan cara yang salah.</p>';
	}

}

mysqli_close($dbc);
include ('../includes/footer.php');
?>
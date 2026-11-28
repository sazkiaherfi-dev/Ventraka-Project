<?php
include 'cek_Admin.php';
include '../koneksi.php';

if (isset($_POST['update_order'])) {
    $order_id       = (int) $_POST['order_id'];
    $status         = $_POST['status'];
    $payment_status = $_POST['payment_status'];

    $sql  = "UPDATE orders SET status = ?, payment_status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $status, $payment_status, $order_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Status pesanan berhasil diperbarui!');
                window.location='pesanan_masuk.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memperbarui status pesanan!');
                window.location='pesanan_masuk.php';
              </script>";
    }
    $stmt->close();
}
?>
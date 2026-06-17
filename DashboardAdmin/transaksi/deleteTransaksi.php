<?php
require "../../koneksi.php";

function deleteTransaksi($id) {
    global $conn;

    $id = mysqli_real_escape_string($conn, $id);
    $query = "DELETE FROM laporan_transaksi WHERE id_transaksi = '$id'";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

if (isset($_GET["id"])) {
    $transaksiId = $_GET["id"];

    if (deleteTransaksi($transaksiId) > 0) {
        echo "<script>alert('Data transaksi berhasil dihapus'); document.location.href = 'transaksi.php';</script>";
    } else {
        echo "<script>alert('Data transaksi gagal dihapus'); document.location.href = 'transaksi.php';</script>";
    }
} else {
    echo "<script>alert('ID transaksi tidak ditemukan'); document.location.href = 'transaksi.php';</script>";
}
?>
<?php
require "../../koneksi.php";

// Fungsi delete untuk hapus data buku berdasarkan id_buku
function delete($id) {
    global $conn;

    // Hapus data buku dari tabel
    $query = "DELETE FROM buku WHERE id_buku = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// Ambil id buku dari parameter URL
$bukuId = (int)$_GET["id"]; // casting ke int agar aman

if (delete($bukuId) > 0) {
    echo "
    <script>
        alert('Data buku berhasil dihapus');
        document.location.href = 'daftarBuku.php';
    </script>";
} else {
    echo "
    <script>
        alert('Data buku gagal dihapus');
        document.location.href = 'daftarBuku.php';
    </script>";
}

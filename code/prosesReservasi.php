<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] === true) {
    echo "Akses ditolak.";
    exit();
}

require '../../koneksi.php';

$username = $_SESSION['username'];
$stmtUser = $conn->prepare("SELECT id_user FROM user WHERE username = ?");
$stmtUser->bind_param("s", $username);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
if ($resultUser->num_rows === 0) {
    echo "User tidak ditemukan.";
    exit();
}
$user = $resultUser->fetch_assoc();
$id_user = $user['id_user'];

$id_buku = isset($_POST['id_buku']) ? intval($_POST['id_buku']) : 0;
$tanggal_pinjam = $_POST['tanggal_pinjam'] ?? null;
$tanggal_kembali = $_POST['tanggal_kembali'] ?? null;
$status = $_POST['status'] ?? null;

if ($id_buku <= 0 || !$tanggal_pinjam || !$tanggal_kembali || !$status) {
    echo "Data tidak lengkap.";
    exit();
}

if (strtotime($tanggal_kembali) < strtotime($tanggal_pinjam)) {
    echo "Tanggal kembali harus sama atau setelah tanggal pinjam.";
    exit();
}

$durasi = (strtotime($tanggal_kembali) - strtotime($tanggal_pinjam)) / (60 * 60 * 24);
if ($durasi < 1) {
    echo "Durasi peminjaman minimal 1 hari.";
    exit();
}

$stmtBuku = $conn->prepare("SELECT judul_buku FROM buku WHERE id_buku = ?");
$stmtBuku->bind_param("i", $id_buku);
$stmtBuku->execute();
$resultBuku = $stmtBuku->get_result();
if ($resultBuku->num_rows === 0) {
    echo "Buku tidak ditemukan.";
    exit();
}
$buku = $resultBuku->fetch_assoc();
$judul_buku = $buku['judul_buku'];

// Generate id_transaksi unik pakai uniqid()
$id_transaksi = 'TRX' . uniqid() . $id_user . $id_buku;

$tanggal_dikembalikan = ($status === 'dikembalikan') ? date('Y-m-d') : null;

$conn->begin_transaction();

try {
    // Insert ke laporan_transaksi tanpa kolom auto_increment id
    $stmtInsert = $conn->prepare("
        INSERT INTO laporan_transaksi (
            id_transaksi, id_user, id_buku, judul_buku,
            tanggal_pinjam, tanggal_kembali, tanggal_dikembalikan
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmtInsert->bind_param(
        "siissss",
        $id_transaksi,
        $id_user,
        $id_buku,
        $judul_buku,
        $tanggal_pinjam,
        $tanggal_kembali,
        $tanggal_dikembalikan
    );
    if (!$stmtInsert->execute()) {
        throw new Exception("Gagal reservasi: " . $stmtInsert->error);
    }

    // Insert ke peminjaman tanpa kolom auto_increment id
    $stmtPeminjaman = $conn->prepare("
        INSERT INTO peminjaman (
            id_transaksi, id_user, id_buku, tanggal_pinjam, tanggal_kembali, status, durasi
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmtPeminjaman->bind_param(
        "siisssi",
        $id_transaksi,
        $id_user,
        $id_buku,
        $tanggal_pinjam,
        $tanggal_kembali,
        $status,
        $durasi
    );
    if (!$stmtPeminjaman->execute()) {
        throw new Exception("Gagal menambahkan ke tabel peminjaman: " . $stmtPeminjaman->error);
    }

    $conn->commit();
    echo "Berhasil reservasi. Durasi peminjaman: $durasi hari.";
} catch (Exception $e) {
    $conn->rollback();
    echo $e->getMessage();
}

$stmtInsert->close();
$stmtPeminjaman->close();
$stmtBuku->close();
$stmtUser->close();
$conn->close();

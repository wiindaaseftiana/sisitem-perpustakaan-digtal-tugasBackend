<?php
session_start();
include 'koneksi.php'; // koneksi database

// Ambil data dari form login dengan filter dan trim
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validasi input kosong
if (empty($username) || empty($password)) {
    header("Location: login.php?error=empty");
    exit();
}

// Fungsi verifikasi password (plain text)
function verify_password($input_password, $db_password) {
    return $input_password === $db_password;
}

// Cek di tabel admin
$stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if ($admin) {
    if (verify_password($password, $admin['password'])) {
        // Login berhasil sebagai admin
        $_SESSION['id_admin'] = $admin['id_admin'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['is_admin'] = true;
        $_SESSION['nama'] = $admin['nama'];
        // Redirect ke dashboard admin
        echo "<script>
                alert('Login berhasil! Selamat datang Admin.');
                window.location.href = 'DashboardAdmin/dashboardAdmin.php';
              </script>";
        exit();
    } else {
        header("Location: login.php?error=wrongpass");
        exit();
    }
}

// Jika bukan admin, cek di tabel user
$stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    if (verify_password($password, $user['password'])) {
        // Login berhasil sebagai user biasa
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = false;
        $_SESSION['nama'] = $user['nama']; // kalau ada nama_user di tabel user
        // Redirect ke dashboard member
        $safeUsername = htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8');
        echo "<script>
                alert('Login berhasil! Selamat datang, {$safeUsername}.');
                window.location.href = 'DashboardMember/dashboardMember.php';
              </script>";
        exit();
    } else {
        header("Location: login.php?error=wrongpass");
        exit();
    }
}

// Username tidak ditemukan
header("Location: login.php?error=nouser");
exit();
?>

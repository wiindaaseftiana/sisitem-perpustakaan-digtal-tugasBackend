<?php
// api_register.php - API khusus untuk pendaftaran akun anggota (user) baru

// =======================================================
// SET HEADERS UNTUK CORS
// =======================================================
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include file koneksi database
include 'koneksi.php';

// =======================================================
// FUNGSI UNTUK MENGIRIM RESPONSE JSON
// =======================================================
function sendResponse($status, $message, $data = null) {
    // Tentukan status respons berdasarkan kode HTTP
    $response_status = ($status >= 200 && $status < 300) ? "success" : "error";
    
    http_response_code($status);
    echo json_encode([
        "status" => $response_status,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

// =======================================================
// PROSES REGISTRASI
// =======================================================
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    sendResponse(405, "Metode tidak diizinkan");
}

try {
    // Baca data JSON yang dikirim dari Flutter
    $input = json_decode(file_get_contents("php://input"), true);
    
    // Log received data untuk debugging
    error_log("Received registration attempt: " . print_r($input, true));

    // --- 1. Validasi Input ---
    // Tambahkan 'email' dan 'no_hp' ke required_fields
    $required_fields = ['nama', 'npm', 'username', 'password', 'alamat', 'ttl', 'email', 'no_hp'];
    foreach ($required_fields as $field) {
        if (empty($input[$field])) {
            sendResponse(400, "Field '$field' harus diisi.");
        }
    }

    $nama = trim($input['nama']);
    $npm = trim($input['npm']);
    $username = trim($input['username']);
    $password = trim($input['password']); // Catatan: Sebaiknya gunakan hashing (mis. password_hash)
    $alamat = trim($input['alamat']);
    $ttl = trim($input['ttl']); // Format: Tempat, YYYY-MM-DD
    // AMBIL NILAI EMAIL DAN NO_HP
    $email = trim($input['email']);
    $no_hp = trim($input['no_hp']);

    // --- 2. Cek Duplikasi Username, NPM, dan EMAIL ---
    
    // Cek duplikasi Username
    $sql_check_user = "SELECT id_user FROM user WHERE username = ?";
    $stmt_check_user = $conn->prepare($sql_check_user);
    $stmt_check_user->bind_param("s", $username);
    $stmt_check_user->execute();
    $stmt_check_user->store_result();
    
    if ($stmt_check_user->num_rows > 0) {
        $stmt_check_user->close();
        sendResponse(409, "Username sudah digunakan. Silakan pilih username lain.");
    }
    $stmt_check_user->close();

    // Cek duplikasi NPM
    $sql_check_npm = "SELECT id_user FROM user WHERE npm = ?";
    $stmt_check_npm = $conn->prepare($sql_check_npm);
    $stmt_check_npm->bind_param("s", $npm);
    $stmt_check_npm->execute();
    $stmt_check_npm->store_result();
    
    if ($stmt_check_npm->num_rows > 0) {
        $stmt_check_npm->close();
        sendResponse(409, "NPM sudah terdaftar. Silakan hubungi admin jika ada masalah.");
    }
    $stmt_check_npm->close();

    // Cek duplikasi EMAIL
    $sql_check_email = "SELECT id_user FROM user WHERE email = ?";
    $stmt_check_email = $conn->prepare($sql_check_email);
    $stmt_check_email->bind_param("s", $email);
    $stmt_check_email->execute();
    $stmt_check_email->store_result();
    
    if ($stmt_check_email->num_rows > 0) {
        $stmt_check_email->close();
        sendResponse(409, "Alamat email sudah terdaftar. Silakan gunakan email lain.");
    }
    $stmt_check_email->close();

    // --- 3. Masukkan Data ke Database ---
    
    // TAMBAHKAN kolom 'no_hp' dan 'email' ke query INSERT
    $sql_insert = "INSERT INTO user (nama, npm, username, password, alamat, ttl, no_hp, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    
    // Bind parameter: ssssss + ss = 8 string
    $stmt_insert->bind_param("ssssssss", 
        $nama, 
        $npm, 
        $username, 
        $password, 
        $alamat, 
        $ttl,
        $no_hp, // Nilai baru
        $email  // Nilai baru
    );
    
    if ($stmt_insert->execute()) {
        // Registrasi berhasil
        $new_id = $conn->insert_id;
        $stmt_insert->close();
        
        $response_data = [
            "id_user" => $new_id,
            "username" => $username,
            "email" => $email
        ];
        
        sendResponse(200, "Registrasi berhasil! Anda dapat login sekarang.", $response_data);
        
    } else {
        // Gagal menyimpan data
        $error_message = $stmt_insert->error;
        $stmt_insert->close();
        error_log("Registration DB error: " . $error_message);
        sendResponse(500, "Gagal menyimpan data ke database. Silakan coba lagi. Error: " . $error_message);
    }

} catch (Exception $e) {
    // ERROR HANDLING
    error_log("Registration error: " . $e->getMessage());
    sendResponse(500, "Terjadi kesalahan sistem: " . $e->getMessage());
}

// Tutup koneksi database
$conn->close();
?>
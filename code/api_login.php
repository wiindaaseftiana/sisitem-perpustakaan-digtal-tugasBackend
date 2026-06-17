<?php
// api_login.php - API khusus untuk login dari Flutter

// =======================================================
// SET HEADERS UNTUK CORS - DIPERBAIKI
// =======================================================
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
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
    http_response_code($status);
    echo json_encode([
        "status" => $status == 200 ? "success" : "error",
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

// =======================================================
// PROSES LOGIN - HANYA UNTUK USER/MEMBER SAJA
// =======================================================
try {
    // Baca data JSON yang dikirim dari Flutter
    $input = json_decode(file_get_contents("php://input"), true);
    
    // Log received data untuk debugging
    error_log("Received login attempt: " . print_r($input, true));

    // Validasi input
    if (!isset($input['username']) || !isset($input['password'])) {
        sendResponse(400, "Username dan password harus diisi");
    }

    $username = trim($input['username']);
    $password = trim($input['password']);

    if (empty($username) || empty($password)) {
        sendResponse(400, "Username dan password tidak boleh kosong");
    }

    // ✅ CEK DI TABEL USER (MEMBER) SAJA - ADMIN TIDAK DIIZINKAN
    $sql_user = "SELECT id_user, nama, npm, username, alamat, ttl FROM user WHERE username = ? AND password = ?";
    $stmt_user = $conn->prepare($sql_user);
    $stmt_user->bind_param("ss", $username, $password);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();

    if ($result_user->num_rows > 0) {
        // LOGIN SEBAGAI MEMBER BERHASIL
        $user = $result_user->fetch_assoc();
        
        // Gabungkan data user langsung dengan tipe user
        // Sekarang, $response_data akan menjadi Map datar (flat)
        $user_data_flat = [
            "id_user" => $user['id_user'],
            "nama" => $user['nama'],
            "npm" => $user['npm'],
            "username" => $user['username'],
            "password" => $password, // Jika ingin disertakan
            "alamat" => $user['alamat'],
            "ttl" => $user['ttl'],
            "user_type" => "member" // Tambahkan user_type di sini
        ];
        
        $stmt_user->close();
        // Kirim data user_data_flat di bawah kunci "data"
        sendResponse(200, "Login berhasil", $user_data_flat); 
    } else {

        sendResponse(401, "Username atau password salah. Hanya member yang dapat login melalui aplikasi mobile.");
    }

} catch (Exception $e) {
    // ERROR HANDLING
    error_log("Login error: " . $e->getMessage());
    sendResponse(500, "Terjadi kesalahan sistem: " . $e->getMessage());
}

// Tutup koneksi database
$conn->close();
?>
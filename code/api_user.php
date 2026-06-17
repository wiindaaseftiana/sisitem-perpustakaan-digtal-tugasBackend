<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// =======================================================
// KONEKSI DATABASE
// =======================================================
include 'koneksi.php';

// =======================================================
// FUNGSI UNTUK RESPONSE JSON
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
// CRUD OPERASI BERDASARKAN METHOD
// =======================================================
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {

        // ===================================================
        // GET: Ambil semua user atau satu user berdasarkan id
        // ===================================================
        case 'GET':
            // TAMBAHKAN kolom no_hp dan email di SELECT
            $select_cols = "id_user, nama, npm, username, alamat, ttl, no_hp, email"; 

            if (isset($_GET['id_user'])) {
                $id_user = intval($_GET['id_user']);
                $stmt = $conn->prepare("SELECT $select_cols FROM user WHERE id_user = ?");
                $stmt->bind_param("i", $id_user);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    sendResponse(200, "Data user ditemukan", $result->fetch_assoc());
                } else {
                    sendResponse(404, "User tidak ditemukan");
                }
            } else {
                $result = $conn->query("SELECT $select_cols FROM user");
                $users = $result->fetch_all(MYSQLI_ASSOC);
                sendResponse(200, "Data semua user berhasil diambil", $users);
            }
            break;

        // ===================================================
        // POST: Tambah user baru
        // ===================================================
        case 'POST':
            $input = json_decode(file_get_contents("php://input"), true);

            if (
                empty($input['nama']) || empty($input['npm']) ||
                empty($input['username']) || empty($input['password'])
            ) {
                sendResponse(400, "Field nama, npm, username, dan password wajib diisi");
            }

            $nama = $input['nama'];
            $npm = $input['npm'];
            $username = $input['username'];
            $password = $input['password'];
            $alamat = $input['alamat'] ?? null;
            $ttl = $input['ttl'] ?? null;
            // TAMBAHKAN no_hp dan email
            $no_hp = $input['no_hp'] ?? null;
            $email = $input['email'] ?? null;

            // Masukkan no_hp dan email ke query INSERT
            $stmt = $conn->prepare("INSERT INTO user (nama, npm, username, password, alamat, ttl, no_hp, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            // Tambahkan 'ss' pada bind_param untuk no_hp dan email
            $stmt->bind_param("ssssssss", $nama, $npm, $username, $password, $alamat, $ttl, $no_hp, $email);

            if ($stmt->execute()) {
                sendResponse(200, "User baru berhasil ditambahkan");
            } else {
                sendResponse(500, "Gagal menambahkan user: " . $stmt->error);
            }
            break;

        // ===================================================
        // PUT: Update data user berdasarkan id_user
        // ===================================================
        case 'PUT':
            if (!isset($_GET['id_user'])) {
                sendResponse(400, "Parameter id_user wajib disertakan untuk update data");
            }

            $id_user = intval($_GET['id_user']);
            $input = json_decode(file_get_contents("php://input"), true);
            
            // Masukkan no_hp dan email ke query UPDATE
            $stmt = $conn->prepare("
                UPDATE user SET 
                    nama = ?, 
                    npm = ?, 
                    username = ?, 
                    password = ?, 
                    alamat = ?, 
                    ttl = ?,
                    no_hp = ?,
                    email = ?
                WHERE id_user = ?
            ");
            // Tambahkan 'ss' pada bind_param untuk no_hp dan email
            $stmt->bind_param(
                "sssssssi",
                $input['nama'],
                $input['npm'],
                $input['username'],
                $input['password'],
                $input['alamat'],
                $input['ttl'],
                $input['no_hp'],  // Kolom baru
                $input['email'],  // Kolom baru
                $id_user
            );

            if ($stmt->execute()) {
                sendResponse(200, "Data user berhasil diperbarui");
            } else {
                sendResponse(500, "Gagal memperbarui user: " . $stmt->error);
            }
            break;

        // ===================================================
        // DELETE: Hapus user berdasarkan id_user
        // ===================================================
        case 'DELETE':
            if (!isset($_GET['id_user'])) {
                sendResponse(400, "Parameter id_user wajib disertakan untuk menghapus data");
            }

            $id_user = intval($_GET['id_user']);
            $stmt = $conn->prepare("DELETE FROM user WHERE id_user = ?");
            $stmt->bind_param("i", $id_user);

            if ($stmt->execute()) {
                sendResponse(200, "User berhasil dihapus");
            } else {
                sendResponse(500, "Gagal menghapus user: " . $stmt->error);
            }
            break;

        // ===================================================
        // METHOD TIDAK DIIZINKAN
        // ===================================================
        default:
            sendResponse(405, "Metode HTTP tidak diizinkan");
            break;
    }
} catch (Exception $e) {
    sendResponse(500, "Terjadi kesalahan server: " . $e->getMessage());
}

// Tutup koneksi
$conn->close();
?>
<?php
// =======================================================
// api_buku.php - API CRUD untuk tabel buku
// =======================================================

// =======================================================
// SET HEADERS UNTUK CORS
// =======================================================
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
// INCLUDE KONEKSI DATABASE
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
// METHOD REQUEST HANDLER
// =======================================================
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {

        // ===================================================
        // 1️⃣ GET - Ambil semua buku atau buku tertentu
        // ===================================================
        case 'GET':
            if (isset($_GET['id_buku'])) {
                $id_buku = intval($_GET['id_buku']);
                $sql = "SELECT * FROM buku WHERE id_buku = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id_buku);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $buku = $result->fetch_assoc();
                    sendResponse(200, "Data buku ditemukan", $buku);
                } else {
                    sendResponse(404, "Buku tidak ditemukan");
                }

            } else {
                $sql = "SELECT * FROM buku ORDER BY id_buku DESC";
                $result = $conn->query($sql);
                $bukuList = [];

                while ($row = $result->fetch_assoc()) {
                    $bukuList[] = $row;
                }

                sendResponse(200, "Daftar semua buku", $bukuList);
            }
            break;

        // ===================================================
        // 2️⃣ POST - Tambah data buku baru
        // ===================================================
        case 'POST':
            $input = json_decode(file_get_contents("php://input"), true);

            if (
                empty($input['judul_buku']) || empty($input['kategori']) ||
                empty($input['deskripsi']) || empty($input['penerbit']) ||
                empty($input['bahasa']) || empty($input['terbit'])
            ) {
                sendResponse(400, "Semua field wajib diisi.");
            }

            $judul_buku = $input['judul_buku'];
            $kategori = $input['kategori'];
            $deskripsi = $input['deskripsi'];
            $halaman = $input['halaman'] ?? null;
            $penerbit = $input['penerbit'];
            $bahasa = $input['bahasa'];
            $tahun_terbit = $input['tahun_terbit'];
            $cover_url = $input['cover_url'] ?? null;
            $id_admin = $input['id_admin'];

            $sql = "INSERT INTO buku (judul_buku, kategori, deskripsi, halaman, penerbit, bahasa, tahun_terbit, cover_url, id_admin)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssissssi", $judul_buku, $kategori, $deskripsi, $halaman, $penerbit, $bahasa, $tahun_terbit, $cover_url, $id_admin);

            if ($stmt->execute()) {
                sendResponse(200, "Buku berhasil ditambahkan");
            } else {
                sendResponse(500, "Gagal menambahkan buku: " . $stmt->error);
            }
            break;

        // ===================================================
        // 3️⃣ PUT - Update data buku berdasarkan ID
        // ===================================================
        case 'PUT':
            parse_str(file_get_contents("php://input"), $_PUT);

            if (empty($_PUT['id_buku'])) {
                sendResponse(400, "ID buku wajib diisi untuk update");
            }

            $id_buku = intval($_PUT['id_buku']);
            $judul_buku = $_PUT['judul_buku'] ?? '';
            $kategori = $_PUT['kategori'] ?? '';
            $deskripsi = $_PUT['deskripsi'] ?? '';
            $halaman = $_PUT['halaman'] ?? '';
            $penerbit = $_PUT['penerbit'] ?? '';
            $bahasa = $_PUT['bahasa'] ?? '';
            $tahun_terbit = $_PUT['tahun_terbit'] ?? '';
            $cover_url = $_PUT['cover_url'] ?? '';
            $id_admin = $_PUT['id_admin'] ?? '';

            $sql = "UPDATE buku SET judul_buku=?, kategori=?, deskripsi=?, halaman=?, penerbit=?, bahasa=?, tahun_terbit=?, cover_url=?, id_admin=? WHERE id_buku=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssissssii", $judul_buku, $kategori, $deskripsi, $halaman, $penerbit, $bahasa, $tahun_terbit, $cover_url, $id_admin, $id_buku);

            if ($stmt->execute()) {
                sendResponse(200, "Data buku berhasil diperbarui");
            } else {
                sendResponse(500, "Gagal memperbarui buku: " . $stmt->error);
            }
            break;

        // ===================================================
        // 4️⃣ DELETE - Hapus data buku berdasarkan ID
        // ===================================================
        case 'DELETE':
            parse_str(file_get_contents("php://input"), $_DELETE);

            if (empty($_DELETE['id_buku'])) {
                sendResponse(400, "ID buku wajib diisi untuk dihapus");
            }

            $id_buku = intval($_DELETE['id_buku']);
            $sql = "DELETE FROM buku WHERE id_buku = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id_buku);

            if ($stmt->execute()) {
                sendResponse(200, "Buku berhasil dihapus");
            } else {
                sendResponse(500, "Gagal menghapus buku: " . $stmt->error);
            }
            break;

        // ===================================================
        // METHOD TIDAK DIKENAL
        // ===================================================
        default:
            sendResponse(405, "Metode HTTP tidak diizinkan");
    }

} catch (Exception $e) {
    error_log("API Buku Error: " . $e->getMessage());
    sendResponse(500, "Terjadi kesalahan sistem: " . $e->getMessage());
}

// Tutup koneksi
$conn->close();
?>

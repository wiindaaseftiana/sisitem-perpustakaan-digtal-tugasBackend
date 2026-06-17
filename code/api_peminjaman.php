<?php
// =======================================================
// api_peminjaman.php - API CRUD untuk tabel peminjaman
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
// FUNGSI GENERATE ID TRANSAKSI
// =======================================================
function generateIdTransaksi() {
    return 'TRX-' . date('Ymd') . '-' . rand(1000, 9999);
}

// =======================================================
// METHOD REQUEST HANDLER
// =======================================================
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {

        // ===================================================
        // 1️⃣ GET - Ambil semua peminjaman atau peminjaman tertentu
        // ===================================================
        case 'GET':
            // GET by ID peminjaman
            if (isset($_GET['id_peminjaman'])) {
                $id_peminjaman = intval($_GET['id_peminjaman']);
                $sql = "SELECT p.*, b.judul_buku, b.cover_url, u.nama as nama_user 
                        FROM peminjaman p 
                        LEFT JOIN buku b ON p.id_buku = b.id_buku 
                        LEFT JOIN user u ON p.id_user = u.id_user 
                        WHERE p.id_peminjaman = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id_peminjaman);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $peminjaman = $result->fetch_assoc();
                    sendResponse(200, "Data peminjaman ditemukan", $peminjaman);
                } else {
                    sendResponse(404, "Peminjaman tidak ditemukan");
                }

            // GET by ID user (riwayat peminjaman user)
            } else if (isset($_GET['id_user'])) {
                $id_user = intval($_GET['id_user']);
                $sql = "SELECT p.*, b.judul_buku, b.cover_url, b.penerbit, b.tahun_terbit
                        FROM peminjaman p 
                        LEFT JOIN buku b ON p.id_buku = b.id_buku 
                        WHERE p.id_user = ? 
                        ORDER BY p.tanggal_pinjam DESC";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id_user);
                $stmt->execute();
                $result = $stmt->get_result();
                
                $peminjamanList = [];
                while ($row = $result->fetch_assoc()) {
                    $peminjamanList[] = $row;
                }

                sendResponse(200, "Riwayat peminjaman user", $peminjamanList);

            // GET semua peminjaman (untuk admin)
            } else {
                $sql = "SELECT p.*, b.judul_buku, b.cover_url, u.nama as nama_user 
                        FROM peminjaman p 
                        LEFT JOIN buku b ON p.id_buku = b.id_buku 
                        LEFT JOIN user u ON p.id_user = u.id_user 
                        ORDER BY p.tanggal_pinjam DESC";
                $result = $conn->query($sql);
                $peminjamanList = [];

                while ($row = $result->fetch_assoc()) {
                    $peminjamanList[] = $row;
                }

                sendResponse(200, "Daftar semua peminjaman", $peminjamanList);
            }
            break;

        // ===================================================
        // 2️⃣ POST - Tambah data peminjaman baru
        // ===================================================
        case 'POST':
            $input = json_decode(file_get_contents("php://input"), true);

            // Validasi input wajib
            if (empty($input['id_user']) || empty($input['id_buku']) || empty($input['tanggal_pinjam'])) {
                sendResponse(400, "ID user, ID buku, dan tanggal pinjam wajib diisi.");
            }

            $id_user = intval($input['id_user']);
            $id_buku = intval($input['id_buku']);
            $tanggal_pinjam = $input['tanggal_pinjam'];
            $tanggal_kembali = $input['tanggal_kembali'] ?? null;
            $durasi = $input['durasi'] ?? 7; // Default 7 hari
            $status = $input['status'] ?? 'Dipinjam';
            $id_transaksi = generateIdTransaksi();

            // Hitung tanggal kembali otomatis jika tidak disediakan
            if (!$tanggal_kembali) {
                $tanggal_kembali = date('Y-m-d', strtotime($tanggal_pinjam . " + $durasi days"));
            }

            // Cek apakah buku sudah dipinjam dan belum dikembalikan
            $sql_check = "SELECT id_peminjaman FROM peminjaman 
                         WHERE id_buku = ? AND status = 'Dipinjam'";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("i", $id_buku);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();

            if ($result_check->num_rows > 0) {
                sendResponse(400, "Buku sedang dipinjam oleh user lain");
            }

            // Insert data peminjaman
            $sql = "INSERT INTO peminjaman (id_user, id_buku, id_transaksi, tanggal_pinjam, tanggal_kembali, durasi, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iissiis", $id_user, $id_buku, $id_transaksi, $tanggal_pinjam, $tanggal_kembali, $durasi, $status);

            if ($stmt->execute()) {
                // Ambil data peminjaman yang baru dibuat
                $id_peminjaman_baru = $stmt->insert_id;
                $sql_select = "SELECT p.*, b.judul_buku, b.cover_url, b.penerbit 
                              FROM peminjaman p 
                              LEFT JOIN buku b ON p.id_buku = b.id_buku 
                              WHERE p.id_peminjaman = ?";
                $stmt_select = $conn->prepare($sql_select);
                $stmt_select->bind_param("i", $id_peminjaman_baru);
                $stmt_select->execute();
                $result_select = $stmt_select->get_result();
                $peminjaman_baru = $result_select->fetch_assoc();

                sendResponse(200, "Peminjaman berhasil dibuat", $peminjaman_baru);
            } else {
                sendResponse(500, "Gagal membuat peminjaman: " . $stmt->error);
            }
            break;

        // ===================================================
        // 3️⃣ PUT - Update data peminjaman (khusus status)
        // ===================================================
        case 'PUT':
            parse_str(file_get_contents("php://input"), $_PUT);

            if (empty($_PUT['id_peminjaman'])) {
                sendResponse(400, "ID peminjaman wajib diisi untuk update");
            }

            $id_peminjaman = intval($_PUT['id_peminjaman']);
            $status = $_PUT['status'] ?? '';
            $tanggal_kembali = $_PUT['tanggal_kembali'] ?? null;

            // Build query dynamic berdasarkan field yang diupdate
            $update_fields = [];
            $params = [];
            $types = "";

            if (!empty($status)) {
                $update_fields[] = "status = ?";
                $params[] = $status;
                $types .= "s";
            }

            if (!empty($tanggal_kembali)) {
                $update_fields[] = "tanggal_kembali = ?";
                $params[] = $tanggal_kembali;
                $types .= "s";
            }

            if (empty($update_fields)) {
                sendResponse(400, "Tidak ada data yang diupdate");
            }

            $params[] = $id_peminjaman;
            $types .= "i";

            $sql = "UPDATE peminjaman SET " . implode(", ", $update_fields) . " WHERE id_peminjaman = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                sendResponse(200, "Data peminjaman berhasil diperbarui");
            } else {
                sendResponse(500, "Gagal memperbarui peminjaman: " . $stmt->error);
            }
            break;

        // ===================================================
        // 4️⃣ DELETE - Hapus data peminjaman
        // ===================================================
        case 'DELETE':
            parse_str(file_get_contents("php://input"), $_DELETE);

            if (empty($_DELETE['id_peminjaman'])) {
                sendResponse(400, "ID peminjaman wajib diisi untuk dihapus");
            }

            $id_peminjaman = intval($_DELETE['id_peminjaman']);
            
            // Cek apakah peminjaman ada
            $sql_check = "SELECT status FROM peminjaman WHERE id_peminjaman = ?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("i", $id_peminjaman);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();

            if ($result_check->num_rows == 0) {
                sendResponse(404, "Peminjaman tidak ditemukan");
            }

            $peminjaman = $result_check->fetch_assoc();
            if ($peminjaman['status'] == 'Dipinjam') {
                sendResponse(400, "Tidak dapat menghapus peminjaman yang masih aktif");
            }

            $sql = "DELETE FROM peminjaman WHERE id_peminjaman = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id_peminjaman);

            if ($stmt->execute()) {
                sendResponse(200, "Peminjaman berhasil dihapus");
            } else {
                sendResponse(500, "Gagal menghapus peminjaman: " . $stmt->error);
            }
            break;

        // ===================================================
        // METHOD TIDAK DIKENAL
        // ===================================================
        default:
            sendResponse(405, "Metode HTTP tidak diizinkan");
    }

} catch (Exception $e) {
    error_log("API Peminjaman Error: " . $e->getMessage());
    sendResponse(500, "Terjadi kesalahan sistem: " . $e->getMessage());
}

// Tutup koneksi
$conn->close();
?>
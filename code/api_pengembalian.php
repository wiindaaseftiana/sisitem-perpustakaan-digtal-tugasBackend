<?php
// =======================================================
// api_pengembalian.php - API CRUD untuk tabel pengembalian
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
// FUNGSI GENERATE ID TRANSAKSI PENGEMBALIAN
// =======================================================
function generateIdTransaksiPengembalian() {
    return 'RTN-' . date('Ymd') . '-' . rand(1000, 9999);
}

// =======================================================
// METHOD REQUEST HANDLER
// =======================================================
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {

        // ===================================================
        // 1️⃣ GET - Ambil semua pengembalian atau pengembalian tertentu
        // ===================================================
        case 'GET':
            // GET by ID pengembalian
            if (isset($_GET['id_pengembalian'])) {
                $id_pengembalian = intval($_GET['id_pengembalian']);
                $sql = "SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, 
                                b.judul_buku, b.cover_url, u.nama as nama_user 
                        FROM pengembalian pg 
                        LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
                        LEFT JOIN buku b ON p.id_buku = b.id_buku 
                        LEFT JOIN user u ON pg.id_user = u.id_user 
                        WHERE pg.id_pengembalian = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id_pengembalian);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $pengembalian = $result->fetch_assoc();
                    sendResponse(200, "Data pengembalian ditemukan", $pengembalian);
                } else {
                    sendResponse(404, "Pengembalian tidak ditemukan");
                }

            // GET by ID peminjaman
            } else if (isset($_GET['id_peminjaman'])) {
                $id_peminjaman = intval($_GET['id_peminjaman']);
                $sql = "SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
                                b.judul_buku, b.cover_url, u.nama as nama_user 
                        FROM pengembalian pg 
                        LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
                        LEFT JOIN buku b ON p.id_buku = b.id_buku 
                        LEFT JOIN user u ON pg.id_user = u.id_user 
                        WHERE pg.id_peminjaman = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id_peminjaman);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $pengembalian = $result->fetch_assoc();
                    sendResponse(200, "Data pengembalian ditemukan", $pengembalian);
                } else {
                    sendResponse(404, "Pengembalian tidak ditemukan untuk peminjaman ini");
                }

            // GET by ID user (riwayat pengembalian user)
            } else if (isset($_GET['id_user'])) {
                $id_user = intval($_GET['id_user']);
                $sql = "SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
                                b.judul_buku, b.cover_url, b.penerbit, b.tahun_terbit
                        FROM pengembalian pg 
                        LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
                        LEFT JOIN buku b ON p.id_buku = b.id_buku 
                        WHERE pg.id_user = ? 
                        ORDER BY pg.tanggal_dikembalikan DESC";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id_user);
                $stmt->execute();
                $result = $stmt->get_result();
                
                $pengembalianList = [];
                while ($row = $result->fetch_assoc()) {
                    $pengembalianList[] = $row;
                }

                sendResponse(200, "Riwayat pengembalian user", $pengembalianList);

            // GET semua pengembalian (untuk admin)
            } else {
                $sql = "SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
                                b.judul_buku, b.cover_url, u.nama as nama_user 
                        FROM pengembalian pg 
                        LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
                        LEFT JOIN buku b ON p.id_buku = b.id_buku 
                        LEFT JOIN user u ON pg.id_user = u.id_user 
                        ORDER BY pg.tanggal_dikembalikan DESC";
                $result = $conn->query($sql);
                $pengembalianList = [];

                while ($row = $result->fetch_assoc()) {
                    $pengembalianList[] = $row;
                }

                sendResponse(200, "Daftar semua pengembalian", $pengembalianList);
            }
            break;

        // ===================================================
        // 2️⃣ POST - Tambah data pengembalian baru
        // ===================================================
        case 'POST':
            $input = json_decode(file_get_contents("php://input"), true);

            // Validasi input wajib
            if (empty($input['id_peminjaman']) || empty($input['id_user'])) {
                sendResponse(400, "ID peminjaman dan ID user wajib diisi.");
            }

            $id_peminjaman = intval($input['id_peminjaman']);
            $id_user = intval($input['id_user']);
            $tanggal_dikembalikan = $input['tanggal_dikembalikan'] ?? date('Y-m-d');
            $id_transaksi = generateIdTransaksiPengembalian();

            // Cek apakah peminjaman ada dan statusnya masih Dipinjam
            $sql_check_peminjaman = "SELECT id_peminjaman, status FROM peminjaman 
                                   WHERE id_peminjaman = ? AND id_user = ?";
            $stmt_check = $conn->prepare($sql_check_peminjaman);
            $stmt_check->bind_param("ii", $id_peminjaman, $id_user);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();

            if ($result_check->num_rows == 0) {
                sendResponse(404, "Peminjaman tidak ditemukan atau tidak sesuai dengan user");
            }

            $peminjaman = $result_check->fetch_assoc();
            if ($peminjaman['status'] == 'Dikembalikan') {
                sendResponse(400, "Buku sudah dikembalikan sebelumnya");
            }

            // Cek apakah sudah ada data pengembalian untuk peminjaman ini
            $sql_check_pengembalian = "SELECT id_pengembalian FROM pengembalian 
                                     WHERE id_peminjaman = ?";
            $stmt_check2 = $conn->prepare($sql_check_pengembalian);
            $stmt_check2->bind_param("i", $id_peminjaman);
            $stmt_check2->execute();
            $result_check2 = $stmt_check2->get_result();

            if ($result_check2->num_rows > 0) {
                sendResponse(400, "Buku sudah dikembalikan sebelumnya");
            }

            // Mulai transaction
            $conn->begin_transaction();

            try {
                // 1. Insert data pengembalian
                $sql_pengembalian = "INSERT INTO pengembalian (id_peminjaman, id_transaksi, id_user, tanggal_dikembalikan)
                                    VALUES (?, ?, ?, ?)";
                $stmt_pengembalian = $conn->prepare($sql_pengembalian);
                $stmt_pengembalian->bind_param("isis", $id_peminjaman, $id_transaksi, $id_user, $tanggal_dikembalikan);

                if (!$stmt_pengembalian->execute()) {
                    throw new Exception("Gagal menyimpan data pengembalian: " . $stmt_pengembalian->error);
                }

                // 2. Update status peminjaman menjadi Dikembalikan
                $sql_update_peminjaman = "UPDATE peminjaman SET status = 'Dikembalikan', tanggal_kembali = ? 
                                         WHERE id_peminjaman = ?";
                $stmt_update = $conn->prepare($sql_update_peminjaman);
                $stmt_update->bind_param("si", $tanggal_dikembalikan, $id_peminjaman);

                if (!$stmt_update->execute()) {
                    throw new Exception("Gagal update status peminjaman: " . $stmt_update->error);
                }

                // Commit transaction
                $conn->commit();

                // Ambil data pengembalian yang baru dibuat
                $id_pengembalian_baru = $stmt_pengembalian->insert_id;
                $sql_select = "SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
                                      b.judul_buku, b.cover_url, b.penerbit 
                              FROM pengembalian pg 
                              LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
                              LEFT JOIN buku b ON p.id_buku = b.id_buku 
                              WHERE pg.id_pengembalian = ?";
                $stmt_select = $conn->prepare($sql_select);
                $stmt_select->bind_param("i", $id_pengembalian_baru);
                $stmt_select->execute();
                $result_select = $stmt_select->get_result();
                $pengembalian_baru = $result_select->fetch_assoc();

                sendResponse(200, "Buku berhasil dikembalikan", $pengembalian_baru);

            } catch (Exception $e) {
                // Rollback transaction jika ada error
                $conn->rollback();
                throw $e;
            };

        // ===================================================
        // 3️⃣ PUT - Update data pengembalian
        // ===================================================
        case 'PUT':
            parse_str(file_get_contents("php://input"), $_PUT);

            if (empty($_PUT['id_pengembalian'])) {
                sendResponse(400, "ID pengembalian wajib diisi untuk update");
            }

            $id_pengembalian = intval($_PUT['id_pengembalian']);
            $tanggal_dikembalikan = $_PUT['tanggal_dikembalikan'] ?? null;

            // Build query dynamic berdasarkan field yang diupdate
            $update_fields = [];
            $params = [];
            $types = "";

            if (!empty($tanggal_dikembalikan)) {
                $update_fields[] = "tanggal_dikembalikan = ?";
                $params[] = $tanggal_dikembalikan;
                $types .= "s";
            }

            if (empty($update_fields)) {
                sendResponse(400, "Tidak ada data yang diupdate");
            }

            $params[] = $id_pengembalian;
            $types .= "i";

            $sql = "UPDATE pengembalian SET " . implode(", ", $update_fields) . " WHERE id_pengembalian = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                sendResponse(200, "Data pengembalian berhasil diperbarui");
            } else {
                sendResponse(500, "Gagal memperbarui pengembalian: " . $stmt->error);
            }
            break;

        // ===================================================
        // 4️⃣ DELETE - Hapus data pengembalian
        // ===================================================
        case 'DELETE':
            parse_str(file_get_contents("php://input"), $_DELETE);

            if (empty($_DELETE['id_pengembalian'])) {
                sendResponse(400, "ID pengembalian wajib diisi untuk dihapus");
            }

            $id_pengembalian = intval($_DELETE['id_pengembalian']);
            
            // Mulai transaction
            $conn->begin_transaction();

            try {
                // Ambil data pengembalian untuk mendapatkan id_peminjaman
                $sql_select = "SELECT id_peminjaman FROM pengembalian WHERE id_pengembalian = ?";
                $stmt_select = $conn->prepare($sql_select);
                $stmt_select->bind_param("i", $id_pengembalian);
                $stmt_select->execute();
                $result_select = $stmt_select->get_result();

                if ($result_select->num_rows == 0) {
                    sendResponse(404, "Pengembalian tidak ditemukan");
                }

                $pengembalian = $result_select->fetch_assoc();
                $id_peminjaman = $pengembalian['id_peminjaman'];

                // 1. Hapus data pengembalian
                $sql_delete = "DELETE FROM pengembalian WHERE id_pengembalian = ?";
                $stmt_delete = $conn->prepare($sql_delete);
                $stmt_delete->bind_param("i", $id_pengembalian);

                if (!$stmt_delete->execute()) {
                    throw new Exception("Gagal menghapus pengembalian: " . $stmt_delete->error);
                }

                // 2. Update status peminjaman kembali menjadi Dipinjam
                $sql_update = "UPDATE peminjaman SET status = 'Dipinjam', tanggal_kembali = NULL 
                              WHERE id_peminjaman = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("i", $id_peminjaman);

                if (!$stmt_update->execute()) {
                    throw new Exception("Gagal update status peminjaman: " . $stmt_update->error);
                }

                // Commit transaction
                $conn->commit();

                sendResponse(200, "Pengembalian berhasil dibatalkan");

            } catch (Exception $e) {
                // Rollback transaction jika ada error
                $conn->rollback();
                throw $e;
            }

        // ===================================================
        // METHOD TIDAK DIKENAL
        // ===================================================
        default:
            sendResponse(405, "Metode HTTP tidak diizinkan");
    }

} catch (Exception $e) {
    error_log("API Pengembalian Error: " . $e->getMessage());
    sendResponse(500, "Terjadi kesalahan sistem: " . $e->getMessage());
}

// Tutup koneksi
$conn->close();
?>
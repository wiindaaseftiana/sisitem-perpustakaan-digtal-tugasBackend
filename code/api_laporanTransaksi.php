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
        // 1️⃣ GET - Ambil semua laporan, berdasarkan user, atau id transaksi
        // ===================================================
        case 'GET':
            // GET by ID transaksi
            if (isset($_GET['id_transaksi'])) {
                $id_transaksi = $_GET['id_transaksi'];
                // [PERBAIKAN WAJIB] Tambahkan b.penerbit (dan b.cover_url jika belum)
                $sql = "SELECT lt.*, u.nama AS nama_user, b.judul_buku AS nama_buku, b.penerbit, b.cover_url
                        FROM laporan_transaksi lt
                        LEFT JOIN user u ON lt.id_user = u.id_user
                        LEFT JOIN buku b ON lt.id_buku = b.id_buku
                        WHERE lt.id_transaksi = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $id_transaksi);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    sendResponse(200, "Laporan transaksi ditemukan", $result->fetch_assoc());
                } else {
                    sendResponse(404, "Laporan transaksi tidak ditemukan");
                }

            // GET berdasarkan ID user (riwayat transaksi user)
            } else if (isset($_GET['id_user'])) {
                $id_user = intval($_GET['id_user']);
                // Perbaikan ini sudah benar dari langkah sebelumnya:
                $sql = "SELECT lt.*, b.judul_buku, b.cover_url, b.penerbit 
                        FROM laporan_transaksi lt
                        LEFT JOIN buku b ON lt.id_buku = b.id_buku
                        WHERE lt.id_user = ?
                        ORDER BY lt.tanggal_pinjam DESC";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id_user);
                $stmt->execute();
                $result = $stmt->get_result();

                $laporanList = [];
                while ($row = $result->fetch_assoc()) {
                    $laporanList[] = $row;
                }

                sendResponse(200, "Riwayat laporan transaksi user", $laporanList);

            // GET semua laporan (admin)
            } else {
                // Perbaikan agar konsisten
                $sql = "SELECT lt.*, u.nama AS nama_user, b.judul_buku, b.penerbit, b.cover_url
                        FROM laporan_transaksi lt
                        LEFT JOIN user u ON lt.id_user = u.id_user
                        LEFT JOIN buku b ON lt.id_buku = b.id_buku
                        ORDER BY lt.tanggal_pinjam DESC";
                $result = $conn->query($sql);

                $laporanList = [];
                while ($row = $result->fetch_assoc()) {
                    $laporanList[] = $row;
                }

                sendResponse(200, "Daftar semua laporan transaksi", $laporanList);
            }
            break;

        // ===================================================
    // 2️⃣ POST - Tambah laporan transaksi (MASTER + CHILD)
    // ===================================================
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);

        // Validasi input wajib
        if (empty($input['id_transaksi']) || empty($input['id_user']) || empty($input['id_buku']) || empty($input['tanggal_pinjam']) || empty($input['tanggal_kembali'])) {
            sendResponse(400, "Semua field wajib diisi: id_transaksi, id_user, id_buku, tanggal_pinjam, dan tanggal_kembali.");
        }

        $id_transaksi = $input['id_transaksi'];
        $id_user = intval($input['id_user']);
        $id_buku = intval($input['id_buku']);
        $judul_buku = $input['judul_buku'] ?? null; // Ambil judul buku
        $tanggal_pinjam = $input['tanggal_pinjam'];
        $tanggal_kembali = $input['tanggal_kembali'];
        $status = $input['status'] ?? 'dipinjam';
        
        // Asumsi: Anda TIDAK menggunakan kolom tanggal_dikembalikan saat POST awal
        $tanggal_dikembalikan = $input['tanggal_dikembalikan'] ?? NULL;

        // --- 1. INSERT KE TABEL laporan_transaksi (Sertakan id_buku & judul_buku) ---
        // Pastikan urutan dan jumlah placeholder (?) sesuai dengan urutan kolom di bawah
        $sql_master = "INSERT INTO laporan_transaksi 
                    (id_transaksi, id_user, id_buku, judul_buku, tanggal_pinjam, tanggal_kembali, tanggal_dikembalikan, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt_master = $conn->prepare($sql_master);
        // Tipe: s(string) i(int) i(int) s(string) s(string) s(string) s(string) s(string)
        $stmt_master->bind_param("siisssss", 
            $id_transaksi, 
            $id_user, 
            $id_buku, 
            $judul_buku, 
            $tanggal_pinjam, 
            $tanggal_kembali, 
            $tanggal_dikembalikan, 
            $status
        );

        if (!$stmt_master->execute()) {
            sendResponse(500, "Gagal membuat laporan transaksi master: " . $stmt_master->error);
        }
        
        // --- 2. INSERT KE TABEL ANAK: peminjaman (Sertakan id_transaksi yang sama) ---
        // ASUMSI: Tabel peminjaman Anda HANYA butuh id_transaksi, id_buku, id_user, tgl_pinjam, tgl_kembali, status
        $sql_child = "INSERT INTO peminjaman (id_transaksi, id_user, id_buku, tanggal_pinjam, tanggal_kembali, status) 
                    VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_child = $conn->prepare($sql_child);
        
        // Tipe: s(string) i(int) i(int) s(string) s(string) s(string)
        $stmt_child->bind_param("siisss", 
            $id_transaksi, 
            $id_user, 
            $id_buku, 
            $tanggal_pinjam, 
            $tanggal_kembali, 
            $status
        );

        if ($stmt_child->execute()) {
            sendResponse(200, "Peminjaman berhasil ditambahkan ke kedua tabel.");
        } else {
            // Rollback: Hapus master record jika child gagal
            $conn->query("DELETE FROM laporan_transaksi WHERE id_transaksi = '$id_transaksi'");
            sendResponse(500, "Gagal menambahkan detail peminjaman (FOREIGN KEY CONSTRAINT SEHARUSNYA SUDAH TERATASI, cek relasi di phpMyAdmin).");
        }
        break;
        
            // ===================================================
            // 3️⃣ PUT - Update status atau tanggal dikembalikan
            // ===================================================
            case 'PUT':
                parse_str(file_get_contents("php://input"), $_PUT);

                if (empty($_PUT['id_transaksi'])) {
                    sendResponse(400, "id_transaksi wajib diisi untuk update");
                }

                $id_transaksi = $_PUT['id_transaksi'];
                $status = $_PUT['status'] ?? null;
                $tanggal_dikembalikan = $_PUT['tanggal_dikembalikan'] ?? null;

                $update_fields = [];
                $params = [];
                $types = "";

                if (!empty($status)) {
                    $update_fields[] = "status = ?";
                    $params[] = $status;
                    $types .= "s";
                }

                if (!empty($tanggal_dikembalikan)) {
                    $update_fields[] = "tanggal_dikembalikan = ?";
                    $params[] = $tanggal_dikembalikan;
                    $types .= "s";
                }

                if (empty($update_fields)) {
                    sendResponse(400, "Tidak ada data yang diupdate");
                }

                $params[] = $id_transaksi;
                $types .= "s";

                $sql = "UPDATE laporan_transaksi SET " . implode(", ", $update_fields) . " WHERE id_transaksi = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param($types, ...$params);

                if ($stmt->execute()) {
                    sendResponse(200, "Laporan transaksi berhasil diperbarui");
                } else {
                    sendResponse(500, "Gagal memperbarui laporan transaksi: " . $stmt->error);
                }
                break;

        // ===================================================
        // 4️⃣ DELETE - Hapus laporan transaksi
        // ===================================================
        case 'DELETE':
            parse_str(file_get_contents("php://input"), $_DELETE);

            if (empty($_DELETE['id_transaksi'])) {
                sendResponse(400, "id_transaksi wajib diisi untuk dihapus");
            }

            $id_transaksi = $_DELETE['id_transaksi'];

            $sql = "DELETE FROM laporan_transaksi WHERE id_transaksi = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $id_transaksi);

            if ($stmt->execute()) {
                sendResponse(200, "Laporan transaksi berhasil dihapus");
            } else {
                sendResponse(500, "Gagal menghapus laporan transaksi: " . $stmt->error);
            }
            break;

        // ===================================================
        // METHOD TIDAK DIKENAL
        // ===================================================
        default:
            sendResponse(405, "Metode HTTP tidak diizinkan");
    }

} catch (Exception $e) {
    error_log("API Laporan Transaksi Error: " . $e->getMessage());
    sendResponse(500, "Terjadi kesalahan sistem: " . $e->getMessage());
}

// Tutup koneksi
$conn->close();
?>

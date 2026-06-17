const express = require('express');
const router = express.Router();
const db = require('../config/db');
const { verifyToken, verifyAdmin } = require('../middleware/auth');

// Helper function to generate Transaction ID
function generateIdTransaksi() {
  const dateStr = new Date().toISOString().slice(0, 10).replace(/-/g, '');
  const randomSuffix = Math.floor(1000 + Math.random() * 9000);
  return `TRX-${dateStr}-${randomSuffix}`;
}

// =======================================================
// 1️⃣ GET - Ambil data peminjaman
// =======================================================
router.get('/', verifyToken, async (req, res) => {
  const { id_peminjaman, id_user } = req.query;

  try {
    // 1. GET By ID Peminjaman
    if (id_peminjaman) {
      const sql = `
        SELECT p.*, b.judul_buku, b.cover_url, u.nama as nama_user 
        FROM peminjaman p 
        LEFT JOIN buku b ON p.id_buku = b.id_buku 
        LEFT JOIN user u ON p.id_user = u.id_user 
        WHERE p.id_peminjaman = ?`;
      const [rows] = await db.query(sql, [id_peminjaman]);

      if (rows.length > 0) {
        // Cek otorisasi: admin atau pemilik data
        if (req.user.role !== 'admin' && req.user.id !== rows[0].id_user) {
          return res.status(403).json({ status: 'error', message: 'Akses ditolak' });
        }
        return res.status(200).json({ status: 'success', message: 'Data peminjaman ditemukan', data: rows[0] });
      } else {
        return res.status(404).json({ status: 'error', message: 'Peminjaman tidak ditemukan' });
      }
    }

    // 2. GET By ID User (Riwayat Peminjaman User)
    if (id_user) {
      // Cek otorisasi
      if (req.user.role !== 'admin' && req.user.id !== parseInt(id_user)) {
        return res.status(403).json({ status: 'error', message: 'Akses ditolak' });
      }

      const sql = `
        SELECT p.*, b.judul_buku, b.cover_url, b.penerbit, b.tahun_terbit
        FROM peminjaman p 
        LEFT JOIN buku b ON p.id_buku = b.id_buku 
        WHERE p.id_user = ? 
        ORDER BY p.tanggal_pinjam DESC`;
      const [rows] = await db.query(sql, [id_user]);
      return res.status(200).json({ status: 'success', message: 'Riwayat peminjaman user', data: rows });
    }

    // 3. GET Semua Peminjaman (Khusus Admin)
    if (req.user.role !== 'admin') {
      // Jika bukan admin, default ambil milik user sendiri
      const sql = `
        SELECT p.*, b.judul_buku, b.cover_url, b.penerbit, b.tahun_terbit
        FROM peminjaman p 
        LEFT JOIN buku b ON p.id_buku = b.id_buku 
        WHERE p.id_user = ? 
        ORDER BY p.tanggal_pinjam DESC`;
      const [rows] = await db.query(sql, [req.user.id]);
      return res.status(200).json({ status: 'success', message: 'Daftar peminjaman Anda', data: rows });
    }

    const sql = `
      SELECT p.*, b.judul_buku, b.cover_url, u.nama as nama_user 
      FROM peminjaman p 
      LEFT JOIN buku b ON p.id_buku = b.id_buku 
      LEFT JOIN user u ON p.id_user = u.id_user 
      ORDER BY p.tanggal_pinjam DESC`;
    const [rows] = await db.query(sql);
    return res.status(200).json({ status: 'success', message: 'Daftar semua peminjaman', data: rows });

  } catch (err) {
    console.error('GET Peminjaman Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// =======================================================
// 2️⃣ POST - Tambah data peminjaman baru (Reservasi Buku)
// =======================================================
router.post('/', verifyToken, async (req, res) => {
  const { id_buku, tanggal_pinjam, tanggal_kembali, status } = req.body;
  const id_user = req.user.role === 'admin' ? req.body.id_user : req.user.id;

  if (!id_buku || !tanggal_pinjam) {
    return res.status(400).json({ status: 'error', message: 'Buku dan tanggal pinjam harus diisi.' });
  }

  const pStatus = status || 'Dipinjam';
  const durasi = req.body.durasi || 7;

  // Hitung tanggal kembali otomatis jika tidak disediakan
  let calcTanggalKembali = tanggal_kembali;
  if (!calcTanggalKembali) {
    const tPinjam = new Date(tanggal_pinjam);
    tPinjam.setDate(tPinjam.getDate() + parseInt(durasi));
    calcTanggalKembali = tPinjam.toISOString().slice(0, 10);
  }

  const connection = await db.getConnection();

  try {
    // 1. Cek apakah buku sedang dipinjam dan belum dikembalikan
    const [check] = await connection.query(
      "SELECT id_peminjaman FROM peminjaman WHERE id_buku = ? AND status = 'Dipinjam'",
      [id_buku]
    );
    if (check.length > 0) {
      connection.release();
      return res.status(400).json({ status: 'error', message: 'Buku sedang dipinjam oleh user lain' });
    }

    // 2. Ambil judul buku untuk tabel laporan_transaksi
    const [bukuRows] = await connection.query('SELECT judul_buku FROM buku WHERE id_buku = ?', [id_buku]);
    if (bukuRows.length === 0) {
      connection.release();
      return res.status(404).json({ status: 'error', message: 'Buku tidak ditemukan' });
    }
    const judul_buku = bukuRows[0].judul_buku;

    // 3. Generate ID Transaksi
    const id_transaksi = generateIdTransaksi();

    // Mulai database transaction
    await connection.beginTransaction();

    // 4. Insert ke laporan_transaksi
    const sqlLaporan = `
      INSERT INTO laporan_transaksi (
        id_transaksi, id_user, id_buku, judul_buku,
        tanggal_pinjam, tanggal_kembali, status
      ) VALUES (?, ?, ?, ?, ?, ?, ?)`;
    await connection.query(sqlLaporan, [
      id_transaksi,
      id_user,
      id_buku,
      judul_buku,
      tanggal_pinjam,
      calcTanggalKembali,
      pStatus.toLowerCase() === 'dipinjam' ? 'dipinjam' : 'dikembalikan'
    ]);

    // 5. Insert ke peminjaman
    const sqlPeminjaman = `
      INSERT INTO peminjaman (
        id_user, id_buku, id_transaksi, tanggal_pinjam, tanggal_kembali, durasi, status
      ) VALUES (?, ?, ?, ?, ?, ?, ?)`;
    const [peminjamanResult] = await connection.query(sqlPeminjaman, [
      id_user,
      id_buku,
      id_transaksi,
      tanggal_pinjam,
      calcTanggalKembali,
      durasi,
      pStatus
    ]);

    await connection.commit();
    connection.release();

    return res.status(200).json({
      status: 'success',
      message: 'Peminjaman berhasil dibuat',
      data: {
        id_peminjaman: peminjamanResult.insertId,
        id_transaksi,
        id_user,
        id_buku,
        judul_buku,
        tanggal_pinjam,
        tanggal_kembali: calcTanggalKembali,
        durasi,
        status: pStatus
      }
    });

  } catch (err) {
    await connection.rollback();
    connection.release();
    console.error('POST Peminjaman Error:', err);
    return res.status(500).json({ status: 'error', message: 'Gagal membuat peminjaman: ' + err.message });
  }
});

// =======================================================
// 3️⃣ PUT - Update data peminjaman (Khusus Admin)
// =======================================================
router.put('/:id', verifyAdmin, async (req, res) => {
  const { id } = req.params;
  const { status, tanggal_kembali } = req.body;

  try {
    // Ambil detail peminjaman
    const [peminjamanRows] = await db.query('SELECT * FROM peminjaman WHERE id_peminjaman = ?', [id]);
    if (peminjamanRows.length === 0) {
      return res.status(404).json({ status: 'error', message: 'Data peminjaman tidak ditemukan' });
    }

    const currentPeminjaman = peminjamanRows[0];
    const newStatus = status || currentPeminjaman.status;
    const newTanggalKembali = tanggal_kembali || currentPeminjaman.tanggal_kembali;

    const connection = await db.getConnection();
    await connection.beginTransaction();

    // 1. Update tabel peminjaman
    await connection.query(
      'UPDATE peminjaman SET status = ?, tanggal_kembali = ? WHERE id_peminjaman = ?',
      [newStatus, newTanggalKembali, id]
    );

    // 2. Update tabel laporan_transaksi
    await connection.query(
      'UPDATE laporan_transaksi SET status = ?, tanggal_kembali = ? WHERE id_transaksi = ?',
      [newStatus.toLowerCase(), newTanggalKembali, currentPeminjaman.id_transaksi]
    );

    await connection.commit();
    connection.release();

    return res.status(200).json({ status: 'success', message: 'Data peminjaman berhasil diperbarui' });
  } catch (err) {
    console.error('PUT Peminjaman Error:', err);
    return res.status(500).json({ status: 'error', message: 'Gagal memperbarui peminjaman: ' + err.message });
  }
});

// =======================================================
// 4️⃣ DELETE - Hapus data peminjaman (Khusus Admin)
// =======================================================
router.delete('/:id', verifyAdmin, async (req, res) => {
  const { id } = req.params;

  try {
    // Cek status peminjaman
    const [rows] = await db.query('SELECT id_transaksi, status FROM peminjaman WHERE id_peminjaman = ?', [id]);
    if (rows.length === 0) {
      return res.status(404).json({ status: 'error', message: 'Peminjaman tidak ditemukan' });
    }

    const peminjaman = rows[0];
    if (peminjaman.status === 'Dipinjam') {
      return res.status(400).json({ status: 'error', message: 'Tidak dapat menghapus peminjaman yang masih aktif (Dipinjam)' });
    }

    // Hapus dari laporan_transaksi, cascade akan otomatis menghapus di tabel peminjaman
    await db.query('DELETE FROM laporan_transaksi WHERE id_transaksi = ?', [peminjaman.id_transaksi]);

    return res.status(200).json({ status: 'success', message: 'Peminjaman berhasil dihapus' });
  } catch (err) {
    console.error('DELETE Peminjaman Error:', err);
    return res.status(500).json({ status: 'error', message: 'Gagal menghapus peminjaman: ' + err.message });
  }
});

module.exports = router;

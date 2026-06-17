const express = require('express');
const router = express.Router();
const db = require('../config/db');
const { verifyToken, verifyAdmin } = require('../middleware/auth');

// =======================================================
// 1️⃣ GET - Ambil data pengembalian
// =======================================================
router.get('/', verifyToken, async (req, res) => {
  const { id_pengembalian, id_peminjaman, id_user } = req.query;

  try {
    // 1. GET by ID pengembalian
    if (id_pengembalian) {
      const sql = `
        SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, 
               b.judul_buku, b.cover_url, u.nama as nama_user 
        FROM pengembalian pg 
        LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
        LEFT JOIN buku b ON p.id_buku = b.id_buku 
        LEFT JOIN user u ON pg.id_user = u.id_user 
        WHERE pg.id_pengembalian = ?`;
      const [rows] = await db.query(sql, [id_pengembalian]);

      if (rows.length > 0) {
        if (req.user.role !== 'admin' && req.user.id !== rows[0].id_user) {
          return res.status(403).json({ status: 'error', message: 'Akses ditolak' });
        }
        return res.status(200).json({ status: 'success', message: 'Data pengembalian ditemukan', data: rows[0] });
      } else {
        return res.status(404).json({ status: 'error', message: 'Pengembalian tidak ditemukan' });
      }
    }

    // 2. GET by ID peminjaman
    if (id_peminjaman) {
      const sql = `
        SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
               b.judul_buku, b.cover_url, u.nama as nama_user 
        FROM pengembalian pg 
        LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
        LEFT JOIN buku b ON p.id_buku = b.id_buku 
        LEFT JOIN user u ON pg.id_user = u.id_user 
        WHERE pg.id_peminjaman = ?`;
      const [rows] = await db.query(sql, [id_peminjaman]);

      if (rows.length > 0) {
        if (req.user.role !== 'admin' && req.user.id !== rows[0].id_user) {
          return res.status(403).json({ status: 'error', message: 'Akses ditolak' });
        }
        return res.status(200).json({ status: 'success', message: 'Data pengembalian ditemukan', data: rows[0] });
      } else {
        return res.status(404).json({ status: 'error', message: 'Pengembalian tidak ditemukan untuk peminjaman ini' });
      }
    }

    // 3. GET by ID user (Riwayat Pengembalian User)
    if (id_user) {
      if (req.user.role !== 'admin' && req.user.id !== parseInt(id_user)) {
        return res.status(403).json({ status: 'error', message: 'Akses ditolak' });
      }

      const sql = `
        SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
               b.judul_buku, b.cover_url, b.penerbit, b.tahun_terbit
        FROM pengembalian pg 
        LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
        LEFT JOIN buku b ON p.id_buku = b.id_buku 
        WHERE pg.id_user = ? 
        ORDER BY pg.tanggal_dikembalikan DESC`;
      const [rows] = await db.query(sql, [id_user]);
      return res.status(200).json({ status: 'success', message: 'Riwayat pengembalian user', data: rows });
    }

    // 4. GET semua pengembalian (Khusus Admin)
    if (req.user.role !== 'admin') {
      const sql = `
        SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
               b.judul_buku, b.cover_url, b.penerbit, b.tahun_terbit
        FROM pengembalian pg 
        LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
        LEFT JOIN buku b ON p.id_buku = b.id_buku 
        WHERE pg.id_user = ? 
        ORDER BY pg.tanggal_dikembalikan DESC`;
      const [rows] = await db.query(sql, [req.user.id]);
      return res.status(200).json({ status: 'success', message: 'Daftar pengembalian Anda', data: rows });
    }

    const sql = `
      SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
             b.judul_buku, b.cover_url, u.nama as nama_user 
      FROM pengembalian pg 
      LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
      LEFT JOIN buku b ON p.id_buku = b.id_buku 
      LEFT JOIN user u ON pg.id_user = u.id_user 
      ORDER BY pg.tanggal_dikembalikan DESC`;
    const [rows] = await db.query(sql);
    return res.status(200).json({ status: 'success', message: 'Daftar semua pengembalian', data: rows });

  } catch (err) {
    console.error('GET Pengembalian Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// =======================================================
// 2️⃣ POST - Kembalikan Buku (Tambah pengembalian baru)
// =======================================================
router.post('/', verifyToken, async (req, res) => {
  const { id_peminjaman } = req.body;
  const id_user = req.user.role === 'admin' ? req.body.id_user : req.user.id;
  const tanggal_dikembalikan = req.body.tanggal_dikembalikan || new Date().toISOString().slice(0, 10);

  if (!id_peminjaman) {
    return res.status(400).json({ status: 'error', message: 'ID peminjaman wajib diisi.' });
  }

  const connection = await db.getConnection();

  try {
    // 1. Cek apakah peminjaman ada, milik user bersangkutan, dan statusnya masih 'Dipinjam'
    const [peminjamanRows] = await connection.query(
      'SELECT * FROM peminjaman WHERE id_peminjaman = ? AND id_user = ?',
      [id_peminjaman, id_user]
    );

    if (peminjamanRows.length === 0) {
      connection.release();
      return res.status(404).json({ status: 'error', message: 'Peminjaman tidak ditemukan atau tidak sesuai dengan user' });
    }

    const peminjaman = peminjamanRows[0];
    if (peminjaman.status === 'Dikembalikan') {
      connection.release();
      return res.status(400).json({ status: 'error', message: 'Buku sudah dikembalikan sebelumnya' });
    }

    // Mulai database transaction
    await connection.beginTransaction();

    // 2. Insert ke pengembalian (id_transaksi disamakan dengan peminjaman)
    const sqlPengembalian = `
      INSERT INTO pengembalian (id_peminjaman, id_transaksi, id_user, tanggal_dikembalikan)
      VALUES (?, ?, ?, ?)`;
    const [pengembalianResult] = await connection.query(sqlPengembalian, [
      id_peminjaman,
      peminjaman.id_transaksi,
      id_user,
      tanggal_dikembalikan
    ]);

    // 3. Update status peminjaman
    await connection.query(
      "UPDATE peminjaman SET status = 'Dikembalikan', tanggal_kembali = ? WHERE id_peminjaman = ?",
      [tanggal_dikembalikan, id_peminjaman]
    );

    // 4. Update status laporan_transaksi
    await connection.query(
      "UPDATE laporan_transaksi SET status = 'dikembalikan', tanggal_dikembalikan = ? WHERE id_transaksi = ?",
      [tanggal_dikembalikan, peminjaman.id_transaksi]
    );

    await connection.commit();
    connection.release();

    // Ambil detail pengembalian baru
    const sqlSelect = `
      SELECT pg.*, p.id_transaksi as no_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
             b.judul_buku, b.cover_url, b.penerbit 
      FROM pengembalian pg 
      LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
      LEFT JOIN buku b ON p.id_buku = b.id_buku 
      WHERE pg.id_pengembalian = ?`;
    const [newReturnRows] = await db.query(sqlSelect, [pengembalianResult.insertId]);

    return res.status(200).json({
      status: 'success',
      message: 'Buku berhasil dikembalikan',
      data: newReturnRows[0]
    });

  } catch (err) {
    await connection.rollback();
    connection.release();
    console.error('POST Pengembalian Error:', err);
    return res.status(500).json({ status: 'error', message: 'Gagal memproses pengembalian: ' + err.message });
  }
});

// =======================================================
// 3️⃣ PUT - Update tanggal pengembalian (Khusus Admin)
// =======================================================
router.put('/:id', verifyAdmin, async (req, res) => {
  const { id } = req.params;
  const { tanggal_dikembalikan } = req.body;

  if (!tanggal_dikembalikan) {
    return res.status(400).json({ status: 'error', message: 'Tanggal pengembalian wajib diisi' });
  }

  const connection = await db.getConnection();
  await connection.beginTransaction();

  try {
    // Cek pengembalian
    const [rows] = await connection.query('SELECT * FROM pengembalian WHERE id_pengembalian = ?', [id]);
    if (rows.length === 0) {
      connection.release();
      return res.status(404).json({ status: 'error', message: 'Pengembalian tidak ditemukan' });
    }

    const pengembalian = rows[0];

    // 1. Update pengembalian
    await connection.query(
      'UPDATE pengembalian SET tanggal_dikembalikan = ? WHERE id_pengembalian = ?',
      [tanggal_dikembalikan, id]
    );

    // 2. Update peminjaman
    await connection.query(
      'UPDATE peminjaman SET tanggal_kembali = ? WHERE id_peminjaman = ?',
      [tanggal_dikembalikan, pengembalian.id_peminjaman]
    );

    // 3. Update laporan_transaksi
    await connection.query(
      'UPDATE laporan_transaksi SET tanggal_dikembalikan = ? WHERE id_transaksi = ?',
      [tanggal_dikembalikan, pengembalian.id_transaksi]
    );

    await connection.commit();
    connection.release();

    return res.status(200).json({ status: 'success', message: 'Data pengembalian berhasil diperbarui' });

  } catch (err) {
    await connection.rollback();
    connection.release();
    console.error('PUT Pengembalian Error:', err);
    return res.status(500).json({ status: 'error', message: 'Gagal memperbarui pengembalian: ' + err.message });
  }
});

// =======================================================
// 4️⃣ DELETE - Batal Pengembalian (Khusus Admin)
// =======================================================
router.delete('/:id', verifyAdmin, async (req, res) => {
  const { id } = req.params;

  const connection = await db.getConnection();
  await connection.beginTransaction();

  try {
    // Dapatkan detail pengembalian
    const [rows] = await connection.query('SELECT * FROM pengembalian WHERE id_pengembalian = ?', [id]);
    if (rows.length === 0) {
      connection.release();
      return res.status(404).json({ status: 'error', message: 'Pengembalian tidak ditemukan' });
    }

    const pengembalian = rows[0];

    // 1. Hapus dari tabel pengembalian
    await connection.query('DELETE FROM pengembalian WHERE id_pengembalian = ?', [id]);

    // 2. Revert status peminjaman menjadi 'Dipinjam'
    await connection.query(
      "UPDATE peminjaman SET status = 'Dipinjam', tanggal_kembali = DATE_ADD(tanggal_pinjam, INTERVAL durasi DAY) WHERE id_peminjaman = ?",
      [pengembalian.id_peminjaman]
    );

    // 3. Revert status laporan_transaksi menjadi 'dipinjam'
    await connection.query(
      "UPDATE laporan_transaksi SET status = 'dipinjam', tanggal_dikembalikan = NULL WHERE id_transaksi = ?",
      [pengembalian.id_transaksi]
    );

    await connection.commit();
    connection.release();

    return res.status(200).json({ status: 'success', message: 'Pengembalian berhasil dibatalkan (buku kembali berstatus Dipinjam)' });

  } catch (err) {
    await connection.rollback();
    connection.release();
    console.error('DELETE Pengembalian Error:', err);
    return res.status(500).json({ status: 'error', message: 'Gagal membatalkan pengembalian: ' + err.message });
  }
});

module.exports = router;

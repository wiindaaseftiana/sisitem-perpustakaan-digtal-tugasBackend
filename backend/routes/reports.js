const express = require('express');
const router = express.Router();
const db = require('../config/db');
const { verifyToken, verifyAdmin } = require('../middleware/auth');

// =======================================================
// 1️⃣ GET - Ambil semua laporan transaksi
// =======================================================
router.get('/', verifyToken, async (req, res) => {
  const { id_transaksi, id_user } = req.query;

  try {
    // 1. GET by ID Transaksi
    if (id_transaksi) {
      const sql = `
        SELECT lt.*, u.nama AS nama_user, b.judul_buku AS nama_buku, b.penerbit, b.cover_url
        FROM laporan_transaksi lt
        LEFT JOIN user u ON lt.id_user = u.id_user
        LEFT JOIN buku b ON lt.id_buku = b.id_buku
        WHERE lt.id_transaksi = ?`;
      const [rows] = await db.query(sql, [id_transaksi]);

      if (rows.length > 0) {
        if (req.user.role !== 'admin' && req.user.id !== rows[0].id_user) {
          return res.status(403).json({ status: 'error', message: 'Akses ditolak' });
        }
        return res.status(200).json({ status: 'success', message: 'Laporan transaksi ditemukan', data: rows[0] });
      } else {
        return res.status(404).json({ status: 'error', message: 'Laporan transaksi tidak ditemukan' });
      }
    }

    // 2. GET by ID User (Riwayat Transaksi Anggota)
    if (id_user) {
      if (req.user.role !== 'admin' && req.user.id !== parseInt(id_user)) {
        return res.status(403).json({ status: 'error', message: 'Akses ditolak' });
      }

      const sql = `
        SELECT lt.*, b.judul_buku, b.cover_url, b.penerbit 
        FROM laporan_transaksi lt
        LEFT JOIN buku b ON lt.id_buku = b.id_buku
        WHERE lt.id_user = ?
        ORDER BY lt.tanggal_pinjam DESC`;
      const [rows] = await db.query(sql, [id_user]);
      return res.status(200).json({ status: 'success', message: 'Riwayat laporan transaksi user', data: rows });
    }

    // 3. GET semua laporan transaksi (Khusus Admin)
    if (req.user.role !== 'admin') {
      // Jika bukan admin, hanya ambil milik sendiri
      const sql = `
        SELECT lt.*, b.judul_buku, b.cover_url, b.penerbit 
        FROM laporan_transaksi lt
        LEFT JOIN buku b ON lt.id_buku = b.id_buku
        WHERE lt.id_user = ?
        ORDER BY lt.tanggal_pinjam DESC`;
      const [rows] = await db.query(sql, [req.user.id]);
      return res.status(200).json({ status: 'success', message: 'Daftar transaksi Anda', data: rows });
    }

    const sql = `
      SELECT lt.*, u.nama AS nama_user, b.judul_buku, b.penerbit, b.cover_url
      FROM laporan_transaksi lt
      LEFT JOIN user u ON lt.id_user = u.id_user
      LEFT JOIN buku b ON lt.id_buku = b.id_buku
      ORDER BY lt.tanggal_pinjam DESC`;
    const [rows] = await db.query(sql);
    return res.status(200).json({ status: 'success', message: 'Daftar semua laporan transaksi', data: rows });

  } catch (err) {
    console.error('GET Reports Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// =======================================================
// 2️⃣ POST - Tambah laporan transaksi manual (Khusus Admin)
// =======================================================
router.post('/', verifyAdmin, async (req, res) => {
  const { id_transaksi, id_user, id_buku, tanggal_pinjam, tanggal_kembali, status, tanggal_dikembalikan } = req.body;

  if (!id_transaksi || !id_user || !id_buku || !tanggal_pinjam || !tanggal_kembali) {
    return res.status(400).json({
      status: 'error',
      message: 'Semua field wajib diisi: id_transaksi, id_user, id_buku, tanggal_pinjam, dan tanggal_kembali.'
    });
  }

  const connection = await db.getConnection();
  await connection.beginTransaction();

  try {
    // Ambil judul buku
    const [bukuRows] = await connection.query('SELECT judul_buku FROM buku WHERE id_buku = ?', [id_buku]);
    if (bukuRows.length === 0) {
      connection.release();
      return res.status(404).json({ status: 'error', message: 'Buku tidak ditemukan' });
    }
    const judul_buku = bukuRows[0].judul_buku;

    const sqlMaster = `
      INSERT INTO laporan_transaksi 
      (id_transaksi, id_user, id_buku, judul_buku, tanggal_pinjam, tanggal_kembali, tanggal_dikembalikan, status)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?)`;
    await connection.query(sqlMaster, [
      id_transaksi,
      id_user,
      id_buku,
      judul_buku,
      tanggal_pinjam,
      tanggal_kembali,
      tanggal_dikembalikan || null,
      status || 'dipinjam'
    ]);

    // Insert ke peminjaman juga agar sinkron
    const durasi = Math.round((new Date(tanggal_kembali) - new Date(tanggal_pinjam)) / (1000 * 60 * 60 * 24));
    const sqlChild = `
      INSERT INTO peminjaman (id_transaksi, id_user, id_buku, tanggal_pinjam, tanggal_kembali, status, durasi) 
      VALUES (?, ?, ?, ?, ?, ?, ?)`;
    await connection.query(sqlChild, [
      id_transaksi,
      id_user,
      id_buku,
      tanggal_pinjam,
      tanggal_kembali,
      status === 'dikembalikan' ? 'Dikembalikan' : 'Dipinjam',
      durasi || 7
    ]);

    await connection.commit();
    connection.release();

    return res.status(200).json({ status: 'success', message: 'Laporan transaksi berhasil ditambahkan.' });

  } catch (err) {
    await connection.rollback();
    connection.release();
    console.error('POST Report Error:', err);
    return res.status(500).json({ status: 'error', message: 'Gagal menambahkan laporan transaksi: ' + err.message });
  }
});

// =======================================================
// 3️⃣ PUT - Update status atau detail transaksi (Khusus Admin)
// =======================================================
router.put('/:id_transaksi', verifyAdmin, async (req, res) => {
  const { id_transaksi } = req.params;
  const { id_user, id_buku, judul_buku, tanggal_pinjam, tanggal_kembali, status, tanggal_dikembalikan } = req.body;

  const connection = await db.getConnection();
  await connection.beginTransaction();

  try {
    // Pastikan transaksi ada
    const [existing] = await connection.query('SELECT * FROM laporan_transaksi WHERE id_transaksi = ?', [id_transaksi]);
    if (existing.length === 0) {
      connection.release();
      return res.status(404).json({ status: 'error', message: 'Laporan transaksi tidak ditemukan' });
    }

    // Gunakan COALESCE atau check body untuk update fields
    const updatedUser = id_user || existing[0].id_user;
    const updatedBuku = id_buku || existing[0].id_buku;
    
    // Ambil judul buku terbaru jika id_buku diubah
    let updatedJudul = judul_buku || existing[0].judul_buku;
    if (id_buku && id_buku !== existing[0].id_buku) {
      const [bukuRows] = await connection.query('SELECT judul_buku FROM buku WHERE id_buku = ?', [id_buku]);
      if (bukuRows.length > 0) {
        updatedJudul = bukuRows[0].judul_buku;
      }
    }

    const updatedTglPinjam = tanggal_pinjam || existing[0].tanggal_pinjam;
    const updatedTglKembali = tanggal_kembali || existing[0].tanggal_kembali;
    const updatedTglDikembalikan = (tanggal_dikembalikan !== undefined) ? tanggal_dikembalikan : existing[0].tanggal_dikembalikan;
    const updatedStatus = status ? status.toLowerCase() : existing[0].status;

    // 1. Update laporan_transaksi
    const sqlReport = `
      UPDATE laporan_transaksi SET 
        id_user = ?, 
        id_buku = ?, 
        judul_buku = ?, 
        tanggal_pinjam = ?, 
        tanggal_kembali = ?, 
        tanggal_dikembalikan = ?, 
        status = ?
      WHERE id_transaksi = ?`;
    await connection.query(sqlReport, [
      updatedUser,
      updatedBuku,
      updatedJudul,
      updatedTglPinjam,
      updatedTglKembali,
      updatedTglDikembalikan || null,
      updatedStatus,
      id_transaksi
    ]);

    // 2. Update peminjaman table
    const mappedStatusChild = updatedStatus === 'dikembalikan' ? 'Dikembalikan' : 'Dipinjam';
    const durasi = Math.round((new Date(updatedTglKembali) - new Date(updatedTglPinjam)) / (1000 * 60 * 60 * 24));
    
    // Cek apakah data peminjaman ada
    const [peminjamanExist] = await connection.query('SELECT * FROM peminjaman WHERE id_transaksi = ?', [id_transaksi]);
    if (peminjamanExist.length > 0) {
      const sqlPeminjaman = `
        UPDATE peminjaman SET 
          id_user = ?, 
          id_buku = ?, 
          tanggal_pinjam = ?, 
          tanggal_kembali = ?, 
          status = ?,
          durasi = ?
        WHERE id_transaksi = ?`;
      await connection.query(sqlPeminjaman, [
        updatedUser,
        updatedBuku,
        updatedTglPinjam,
        updatedTglKembali,
        mappedStatusChild,
        durasi || 7,
        id_transaksi
      ]);
    } else {
      // Jika data peminjaman tidak sengaja terhapus, insert kembali
      const sqlPeminjamanInsert = `
        INSERT INTO peminjaman (id_transaksi, id_user, id_buku, tanggal_pinjam, tanggal_kembali, status, durasi) 
        VALUES (?, ?, ?, ?, ?, ?, ?)`;
      await connection.query(sqlPeminjamanInsert, [
        id_transaksi,
        updatedUser,
        updatedBuku,
        updatedTglPinjam,
        updatedTglKembali,
        mappedStatusChild,
        durasi || 7
      ]);
    }

    // 3. Jika status = dikembalikan, pastikan insert/update di tabel pengembalian
    if (updatedStatus === 'dikembalikan') {
      const [pengembalianExist] = await connection.query('SELECT * FROM pengembalian WHERE id_transaksi = ?', [id_transaksi]);
      
      // Ambil id_peminjaman terbaru
      const [pemRows] = await connection.query('SELECT id_peminjaman FROM peminjaman WHERE id_transaksi = ?', [id_transaksi]);
      const idPeminjaman = pemRows.length > 0 ? pemRows[0].id_peminjaman : null;

      if (pengembalianExist.length > 0) {
        await connection.query(
          'UPDATE pengembalian SET id_user = ?, tanggal_dikembalikan = ? WHERE id_transaksi = ?',
          [updatedUser, updatedTglDikembalikan || new Date().toISOString().split('T')[0], id_transaksi]
        );
      } else {
        await connection.query(
          'INSERT INTO pengembalian (id_peminjaman, id_transaksi, id_user, tanggal_dikembalikan) VALUES (?, ?, ?, ?)',
          [idPeminjaman, id_transaksi, updatedUser, updatedTglDikembalikan || new Date().toISOString().split('T')[0]]
        );
      }
    } else {
      // Jika status bukan dikembalikan, hapus dari tabel pengembalian jika ada
      await connection.query('DELETE FROM pengembalian WHERE id_transaksi = ?', [id_transaksi]);
    }

    await connection.commit();
    connection.release();

    return res.status(200).json({ status: 'success', message: 'Laporan transaksi berhasil diperbarui' });

  } catch (err) {
    await connection.rollback();
    connection.release();
    console.error('PUT Report Error:', err);
    return res.status(500).json({ status: 'error', message: 'Gagal memperbarui laporan transaksi: ' + err.message });
  }
});

// =======================================================
// 4️⃣ DELETE - Hapus laporan transaksi (Khusus Admin)
// =======================================================
router.delete('/:id_transaksi', verifyAdmin, async (req, res) => {
  const { id_transaksi } = req.params;

  try {
    const [rows] = await db.query('SELECT * FROM laporan_transaksi WHERE id_transaksi = ?', [id_transaksi]);
    if (rows.length === 0) {
      return res.status(404).json({ status: 'error', message: 'Laporan transaksi tidak ditemukan' });
    }

    // Delete dari laporan_transaksi. Cascade akan otomatis menghapus di peminjaman
    await db.query('DELETE FROM laporan_transaksi WHERE id_transaksi = ?', [id_transaksi]);
    return res.status(200).json({ status: 'success', message: 'Laporan transaksi berhasil dihapus' });

  } catch (err) {
    console.error('DELETE Report Error:', err);
    return res.status(500).json({ status: 'error', message: 'Gagal menghapus laporan transaksi: ' + err.message });
  }
});

module.exports = router;

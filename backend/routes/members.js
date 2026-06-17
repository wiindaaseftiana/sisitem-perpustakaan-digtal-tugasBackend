const express = require('express');
const router = express.Router();
const db = require('../config/db');
const { verifyToken, verifyAdmin } = require('../middleware/auth');

// =======================================================
// 1️⃣ GET - Ambil semua member (Khusus Admin)
// =======================================================
router.get('/', verifyAdmin, async (req, res) => {
  const { id_user } = req.query;

  try {
    const selectCols = 'id_user, nama, npm, username, alamat, ttl, no_hp, email';
    if (id_user) {
      const [rows] = await db.query(`SELECT ${selectCols} FROM user WHERE id_user = ?`, [id_user]);
      if (rows.length > 0) {
        return res.status(200).json({ status: 'success', message: 'Data user ditemukan', data: rows[0] });
      } else {
        return res.status(404).json({ status: 'error', message: 'User tidak ditemukan' });
      }
    } else {
      const [rows] = await db.query(`SELECT ${selectCols} FROM user`);
      return res.status(200).json({ status: 'success', message: 'Data semua user berhasil diambil', data: rows });
    }
  } catch (err) {
    console.error('GET Members Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// GET single member by ID (Authenticated user can get their own details, Admin can get any)
router.get('/:id', verifyToken, async (req, res) => {
  const { id } = req.params;

  if (req.user.role !== 'admin' && req.user.id !== parseInt(id)) {
    return res.status(403).json({ status: 'error', message: 'Akses ditolak: Anda tidak memiliki wewenang untuk akun ini' });
  }

  try {
    const selectCols = 'id_user, nama, npm, username, alamat, ttl, no_hp, email';
    const [rows] = await db.query(`SELECT ${selectCols} FROM user WHERE id_user = ?`, [id]);
    if (rows.length > 0) {
      return res.status(200).json({ status: 'success', message: 'Data user ditemukan', data: rows[0] });
    } else {
      return res.status(404).json({ status: 'error', message: 'User tidak ditemukan' });
    }
  } catch (err) {
    console.error('GET Member by ID Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// =======================================================
// 2️⃣ PUT - Update data member (Pemilik akun atau Admin)
// =======================================================
router.put('/:id', verifyToken, async (req, res) => {
  const { id } = req.params;
  const { nama, npm, username, password, alamat, ttl, no_hp, email } = req.body;

  if (req.user.role !== 'admin' && req.user.id !== parseInt(id)) {
    return res.status(403).json({ status: 'error', message: 'Akses ditolak: Anda tidak memiliki wewenang untuk akun ini' });
  }

  try {
    // Pastikan user ada
    const [existing] = await db.query('SELECT * FROM user WHERE id_user = ?', [id]);
    if (existing.length === 0) {
      return res.status(404).json({ status: 'error', message: 'User tidak ditemukan' });
    }

    // Update data (gunakan COALESCE jika data baru tidak diisi agar tetap menggunakan data lama)
    const sql = `UPDATE user SET 
                   nama = COALESCE(?, nama), 
                   npm = COALESCE(?, npm), 
                   username = COALESCE(?, username), 
                   password = COALESCE(?, password), 
                   alamat = COALESCE(?, alamat), 
                   ttl = COALESCE(?, ttl),
                   no_hp = COALESCE(?, no_hp),
                   email = COALESCE(?, email)
                 WHERE id_user = ?`;
    await db.query(sql, [nama, npm, username, password, alamat, ttl, no_hp, email, id]);

    return res.status(200).json({ status: 'success', message: 'Data user berhasil diperbarui' });
  } catch (err) {
    console.error('PUT Member Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// =======================================================
// 3️⃣ DELETE - Hapus member (Khusus Admin)
// =======================================================
router.delete('/:id', verifyAdmin, async (req, res) => {
  const { id } = req.params;

  try {
    const [existing] = await db.query('SELECT * FROM user WHERE id_user = ?', [id]);
    if (existing.length === 0) {
      return res.status(404).json({ status: 'error', message: 'User tidak ditemukan' });
    }

    await db.query('DELETE FROM user WHERE id_user = ?', [id]);
    return res.status(200).json({ status: 'success', message: 'User berhasil dihapus' });
  } catch (err) {
    console.error('DELETE Member Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

module.exports = router;

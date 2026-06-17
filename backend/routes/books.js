const express = require('express');
const router = express.Router();
const db = require('../config/db');
const { verifyToken, verifyAdmin } = require('../middleware/auth');
const fs = require('fs').promises;
const path = require('path');

// Helper to save base64 image
async function saveBase64Image(base64String, fileName) {
  try {
    const matches = base64String.match(/^data:([A-Za-z-+\/]+);base64,(.+)$/);
    if (!matches || matches.length !== 3) {
      throw new Error('Format base64 tidak valid');
    }

    const imageBuffer = Buffer.from(matches[2], 'base64');
    const ext = path.extname(fileName) || '.png';
    const uniqueName = Date.now() + '-' + Math.round(Math.random() * 1e9) + ext;
    const targetPath = path.join(__dirname, '../../assets', uniqueName);
    
    // Ensure assets directory exists
    await fs.mkdir(path.dirname(targetPath), { recursive: true });
    
    await fs.writeFile(targetPath, imageBuffer);
    return uniqueName;
  } catch (err) {
    console.error('Save Base64 Image Error:', err);
    throw err;
  }
}

// =======================================================
// 1️⃣ GET - Ambil semua buku atau buku tertentu berdasarkan ID
// =======================================================
router.get('/', async (req, res) => {
  const { id_buku } = req.query;

  try {
    if (id_buku) {
      const [rows] = await db.query('SELECT * FROM buku WHERE id_buku = ?', [id_buku]);
      if (rows.length > 0) {
        return res.status(200).json({ status: 'success', message: 'Data buku ditemukan', data: rows[0] });
      } else {
        return res.status(404).json({ status: 'error', message: 'Buku tidak ditemukan' });
      }
    } else {
      const [rows] = await db.query('SELECT * FROM buku ORDER BY id_buku DESC');
      return res.status(200).json({ status: 'success', message: 'Daftar semua buku', data: rows });
    }
  } catch (err) {
    console.error('GET Books Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// GET single book by URL param
router.get('/:id', async (req, res) => {
  const { id } = req.params;
  try {
    const [rows] = await db.query('SELECT * FROM buku WHERE id_buku = ?', [id]);
    if (rows.length > 0) {
      return res.status(200).json({ status: 'success', message: 'Data buku ditemukan', data: rows[0] });
    } else {
      return res.status(404).json({ status: 'error', message: 'Buku tidak ditemukan' });
    }
  } catch (err) {
    console.error('GET Book by ID Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// =======================================================
// 2️⃣ POST - Tambah data buku baru (Khusus Admin)
// =======================================================
router.post('/', verifyAdmin, async (req, res) => {
  const { judul_buku, kategori, deskripsi, halaman, penerbit, bahasa, tahun_terbit, cover_url, cover_base64, cover_name } = req.body;
  const id_admin = req.user.id; // Diambil dari JWT Token payload

  if (!judul_buku || !kategori || !deskripsi || !penerbit || !bahasa || !tahun_terbit) {
    return res.status(400).json({ status: 'error', message: 'Semua field wajib diisi.' });
  }

  try {
    let finalCoverUrl = cover_url || null;

    // Jika ada file cover dalam format base64, simpan ke disk
    if (cover_base64 && cover_name) {
      finalCoverUrl = await saveBase64Image(cover_base64, cover_name);
    }

    const sql = `INSERT INTO buku (judul_buku, kategori, deskripsi, halaman, penerbit, bahasa, tahun_terbit, cover_url, id_admin)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)`;
    const [result] = await db.query(sql, [judul_buku, kategori, deskripsi, halaman || null, penerbit, bahasa, tahun_terbit, finalCoverUrl, id_admin]);

    return res.status(200).json({
      status: 'success',
      message: 'Buku berhasil ditambahkan',
      data: { id_buku: result.insertId, cover_url: finalCoverUrl }
    });
  } catch (err) {
    console.error('POST Book Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// =======================================================
// 3️⃣ PUT - Update data buku berdasarkan ID (Khusus Admin)
// =======================================================
router.put('/:id', verifyAdmin, async (req, res) => {
  const { id } = req.params;
  const { judul_buku, kategori, deskripsi, halaman, penerbit, bahasa, tahun_terbit, cover_url, cover_base64, cover_name } = req.body;
  const id_admin = req.user.id;

  try {
    // Pastikan buku ada
    const [existing] = await db.query('SELECT * FROM buku WHERE id_buku = ?', [id]);
    if (existing.length === 0) {
      return res.status(404).json({ status: 'error', message: 'Buku tidak ditemukan' });
    }

    let finalCoverUrl = cover_url || existing[0].cover_url;

    // Jika ada file cover baru dalam format base64, simpan
    if (cover_base64 && cover_name) {
      finalCoverUrl = await saveBase64Image(cover_base64, cover_name);
    }

    const sql = `UPDATE buku SET 
                   judul_buku = COALESCE(?, judul_buku), 
                   kategori = COALESCE(?, kategori), 
                   deskripsi = COALESCE(?, deskripsi), 
                   halaman = COALESCE(?, halaman), 
                   penerbit = COALESCE(?, penerbit), 
                   bahasa = COALESCE(?, bahasa), 
                   tahun_terbit = COALESCE(?, tahun_terbit), 
                   cover_url = ?, 
                   id_admin = ?
                 WHERE id_buku = ?`;
    await db.query(sql, [judul_buku, kategori, deskripsi, halaman, penerbit, bahasa, tahun_terbit, finalCoverUrl, id_admin, id]);

    return res.status(200).json({ status: 'success', message: 'Data buku berhasil diperbarui', cover_url: finalCoverUrl });
  } catch (err) {
    console.error('PUT Book Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

// =======================================================
// 4️⃣ DELETE - Hapus data buku berdasarkan ID (Khusus Admin)
// =======================================================
router.delete('/:id', verifyAdmin, async (req, res) => {
  const { id } = req.params;

  try {
    // Pastikan buku ada
    const [existing] = await db.query('SELECT * FROM buku WHERE id_buku = ?', [id]);
    if (existing.length === 0) {
      return res.status(404).json({ status: 'error', message: 'Buku tidak ditemukan' });
    }

    await db.query('DELETE FROM buku WHERE id_buku = ?', [id]);
    return res.status(200).json({ status: 'success', message: 'Buku berhasil dihapus' });
  } catch (err) {
    console.error('DELETE Book Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan server: ' + err.message });
  }
});

module.exports = router;

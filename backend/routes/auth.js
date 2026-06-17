const express = require('express');
const router = express.Router();
const jwt = require('jsonwebtoken');
const db = require('../config/db');
require('dotenv').config();

// =======================================================
// 1️⃣ REGISTER USER (MEMBER BARU)
// =======================================================
router.post('/register', async (req, res) => {
  const { nama, npm, username, password, alamat, ttl, email, no_hp } = req.body;

  // Validasi input
  const requiredFields = ['nama', 'npm', 'username', 'password', 'alamat', 'ttl', 'email', 'no_hp'];
  for (const field of requiredFields) {
    if (!req.body[field] || req.body[field].toString().trim() === '') {
      return res.status(400).json({ status: 'error', message: `Field '${field}' wajib diisi.` });
    }
  }

  try {
    // Cek duplikasi username
    const [existingUser] = await db.query('SELECT id_user FROM user WHERE username = ?', [username]);
    if (existingUser.length > 0) {
      return res.status(409).json({ status: 'error', message: 'Username sudah digunakan. Silakan pilih username lain.' });
    }

    // Cek duplikasi npm
    const [existingNpm] = await db.query('SELECT id_user FROM user WHERE npm = ?', [npm]);
    if (existingNpm.length > 0) {
      return res.status(409).json({ status: 'error', message: 'NPM sudah terdaftar.' });
    }

    // Cek duplikasi email
    const [existingEmail] = await db.query('SELECT id_user FROM user WHERE email = ?', [email]);
    if (existingEmail.length > 0) {
      return res.status(409).json({ status: 'error', message: 'Alamat email sudah terdaftar.' });
    }

    // Insert user baru (sesuai database lama: plain text password)
    const sql = `INSERT INTO user (nama, npm, username, password, alamat, ttl, no_hp, email) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)`;
    const [result] = await db.query(sql, [nama, npm, username, password, alamat, ttl, no_hp, email]);

    return res.status(200).json({
      status: 'success',
      message: 'Registrasi berhasil! Anda dapat login sekarang.',
      data: {
        id_user: result.insertId,
        username,
        email
      }
    });

  } catch (err) {
    console.error('Registration Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan sistem: ' + err.message });
  }
});

// =======================================================
// 2️⃣ LOGIN (MEMBER DAN ADMIN)
// =======================================================
router.post('/login', async (req, res) => {
  const { username, password } = req.body;

  if (!username || !password) {
    return res.status(400).json({ status: 'error', message: 'Username dan password harus diisi' });
  }

  try {
    // 1. Cek di tabel admin terlebih dahulu
    const [adminRows] = await db.query('SELECT * FROM admin WHERE username = ?', [username]);
    if (adminRows.length > 0) {
      const admin = adminRows[0];
      // Verifikasi password plain text sesuai implementasi lama
      if (password === admin.password) {
        // Buat JWT Token
        const token = jwt.sign(
          { id: admin.id_admin, username: admin.username, role: 'admin', nama: admin.nama },
          process.env.JWT_SECRET,
          { expiresIn: '24h' }
        );

        return res.status(200).json({
          status: 'success',
          message: 'Login berhasil sebagai admin',
          token: token,
          data: {
            id_admin: admin.id_admin,
            nama: admin.nama,
            username: admin.username,
            role: 'admin'
          }
        });
      } else {
        return res.status(401).json({ status: 'error', message: 'Username atau password salah' });
      }
    }

    // 2. Jika bukan admin, cek di tabel user (member)
    const [userRows] = await db.query('SELECT * FROM user WHERE username = ?', [username]);
    if (userRows.length > 0) {
      const user = userRows[0];
      // Verifikasi password plain text
      if (password === user.password) {
        // Buat JWT Token
        const token = jwt.sign(
          { id: user.id_user, username: user.username, role: 'member', nama: user.nama },
          process.env.JWT_SECRET,
          { expiresIn: '24h' }
        );

        return res.status(200).json({
          status: 'success',
          message: 'Login berhasil sebagai member',
          token: token,
          data: {
            id_user: user.id_user,
            nama: user.nama,
            npm: user.npm,
            username: user.username,
            alamat: user.alamat,
            ttl: user.ttl,
            no_hp: user.no_hp,
            email: user.email,
            role: 'member'
          }
        });
      } else {
        return res.status(401).json({ status: 'error', message: 'Username atau password salah' });
      }
    }

    // 3. Username tidak ditemukan di kedua tabel
    return res.status(401).json({ status: 'error', message: 'Username tidak terdaftar' });

  } catch (err) {
    console.error('Login Error:', err);
    return res.status(500).json({ status: 'error', message: 'Terjadi kesalahan sistem: ' + err.message });
  }
});

module.exports = router;

const jwt = require('jsonwebtoken');
require('dotenv').config();

const verifyToken = (req, res, next) => {
  const authHeader = req.headers['authorization'];
  const token = authHeader && authHeader.split(' ')[1]; // Format: Bearer <token>

  if (!token) {
    return res.status(401).json({ status: 'error', message: 'Akses ditolak: Token tidak ditemukan' });
  }

  try {
    const verified = jwt.verify(token, process.env.JWT_SECRET);
    req.user = verified; // { id, username, role, nama }
    next();
  } catch (err) {
    return res.status(403).json({ status: 'error', message: 'Token tidak valid atau kedaluwarsa' });
  }
};

const verifyAdmin = (req, res, next) => {
  verifyToken(req, res, () => {
    if (req.user.role !== 'admin') {
      return res.status(403).json({ status: 'error', message: 'Akses ditolak: Hanya admin yang diizinkan' });
    }
    next();
  });
};

module.exports = { verifyToken, verifyAdmin };

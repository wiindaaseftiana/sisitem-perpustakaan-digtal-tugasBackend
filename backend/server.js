const express = require('express');
const cors = require('cors');
require('dotenv').config();

const app = express();
const PORT = process.env.PORT || 5000;

// Enable CORS
app.use(cors({
  origin: '*',
  methods: ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
  allowedHeaders: ['Content-Type', 'Authorization']
}));

// Body parser middleware
app.use(express.json({ limit: '50mb' }));
app.use(express.urlencoded({ limit: '50mb', extended: true }));

// Default welcome route
app.get('/', (req, res) => {
  res.json({
    status: 'success',
    message: 'Welcome to Sistem Perpustakaan Digital ExpressJS API',
    version: '1.0.0'
  });
});

// Load Route Modules
const authRoutes = require('./routes/auth');
const bookRoutes = require('./routes/books');
const memberRoutes = require('./routes/members');
const peminjamanRoutes = require('./routes/peminjaman');
const pengembalianRoutes = require('./routes/pengembalian');
const reportRoutes = require('./routes/reports');

// API Endpoint Mappings
app.use('/api/auth', authRoutes);
app.use('/api/books', bookRoutes);
app.use('/api/members', memberRoutes);
app.use('/api/peminjaman', peminjamanRoutes);
app.use('/api/pengembalian', pengembalianRoutes);
app.use('/api/reports', reportRoutes);

// Error Handling Middleware for uncaught routes
app.use((req, res, next) => {
  res.status(404).json({ status: 'error', message: 'API Endpoint not found' });
});

// Error Handling Middleware for server errors
app.use((err, req, res, next) => {
  console.error(err.stack);
  res.status(500).json({ status: 'error', message: 'Internal server error: ' + err.message });
});

// Start listening
app.listen(PORT, () => {
  console.log(`Server is running on port ${PORT}`);
  console.log(`API base URL: http://localhost:${PORT}/api`);
});

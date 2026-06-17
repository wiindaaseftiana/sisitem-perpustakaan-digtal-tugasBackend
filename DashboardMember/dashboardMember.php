<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Dashboard Anggota || Sistem Perpustakaan Digital</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes pulse-glow {
      0%, 100% { box-shadow: 0 0 5px rgba(74, 127, 167, 0.4); }
      50% { box-shadow: 0 0 20px rgba(74, 127, 167, 0.7); }
    }
    
    .fade-in {
      animation: fadeIn 0.6s ease-out forwards;
    }
    
    .hover-lift {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .hover-lift:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 30px rgba(10, 25, 49, 0.15);
    }
    
    .bg-gradient-premium {
      background: linear-gradient(135deg, #0A1931 0%, #1A3D63 50%, #4A7FA7 100%);
    }

    .bg-gradient-accent {
      background: linear-gradient(135deg, #4A7FA7 0%, #B3CFE5 100%);
    }
    
    .glass-effect {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(15px);
      border-bottom: 1px solid rgba(74, 127, 167, 0.2);
    }

    .card-premium {
      background: white;
      border: 1px solid rgba(74, 127, 167, 0.15);
      box-shadow: 0 4px 20px rgba(10, 25, 49, 0.05);
    }
  </style>
</head>
<body class="min-h-screen bg-[#F6FAFD] text-[#0A1931] flex flex-col font-sans">
  <script>
    // Validasi token login client-side
    const token = localStorage.getItem('token');
    const user = JSON.parse(localStorage.getItem('user'));
    
    if (!token || !user || user.role !== 'member') {
      alert('Akses ditolak: Silakan login.');
      window.location.href = '../login.html';
    }
  </script>

  <!-- Navbar -->
  <header class="glass-effect sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
      <div class="flex items-center space-x-4">
        <a href="#" class="flex items-center space-x-3">
          <img src="../assets/logo.png" alt="Logo" class="h-10 w-auto object-contain transition-transform duration-300 hover:scale-105" />
          <span class="text-xl font-bold text-[#1A3D63] hidden md:inline">Perpustakaan Digital</span>
        </a>
      </div>
      
      <!-- Nav Links -->
      <nav class="hidden md:flex items-center space-x-8 text-sm font-semibold">
        <a href="#" class="text-[#1A3D63] border-b-2 border-[#1A3D63] pb-1">Beranda</a>
        <a href="buku/daftarBuku.php" class="text-gray-600 hover:text-[#1A3D63] transition">Katalog Buku</a>
        <a href="riwayatTransaksi/riwayatTransaksi.php" class="text-gray-600 hover:text-[#1A3D63] transition">Riwayat Pinjam</a>
      </nav>

      <!-- Logout -->
      <div class="flex items-center space-x-4">
        <button id="logoutBtn" class="border-2 border-[#1A3D63] text-[#1A3D63] hover:bg-[#1A3D63] hover:text-white px-5 py-2 text-sm font-bold rounded-xl transition duration-300">
          <i class="fas fa-sign-out-alt mr-2"></i>Logout
        </button>
      </div>
    </div>
  </header>

  <!-- Main portal content -->
  <main class="flex-grow max-w-7xl w-full mx-auto px-6 py-8 space-y-8">
    
    <!-- Hero / Profile Banner -->
    <div class="bg-gradient-premium text-white rounded-3xl p-8 shadow-2xl flex flex-col lg:flex-row items-center justify-between gap-8 fade-in">
      <div class="space-y-4 text-center lg:text-left">
        <div class="inline-flex items-center space-x-2 bg-white/20 px-4 py-1.5 rounded-full backdrop-blur-md">
          <i class="fas fa-user-graduate text-sm text-[#B3CFE5]"></i>
          <span class="text-xs font-semibold uppercase tracking-wider text-[#B3CFE5]">Member Portal</span>
        </div>
        <h1 class="text-4xl font-extrabold tracking-tight">
          Selamat Datang, <span id="memberName" class="text-[#B3CFE5] capitalize">Member</span>!
        </h1>
        <p class="text-white/80 max-w-xl text-lg leading-relaxed">
          Temukan ribuan referensi, novel, dan jurnal ilmiah secara instan. Ajukan peminjaman buku favoritmu langsung dari dashboard ini.
        </p>
      </div>

      <!-- Member Profile Card -->
      <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 w-full max-w-md shadow-lg">
        <h3 class="font-bold text-lg border-b border-white/20 pb-3 mb-4 text-[#B3CFE5]">
          <i class="fas fa-id-card mr-2"></i>Kartu Anggota
        </h3>
        <div class="grid grid-cols-2 gap-y-3 text-sm">
          <div class="text-white/70">NPM</div>
          <div class="font-semibold text-right" id="profileNPM">-</div>

          <div class="text-white/70">Alamat</div>
          <div class="font-semibold text-right" id="profileAlamat">-</div>

          <div class="text-white/70">Tempat, Tgl Lahir</div>
          <div class="font-semibold text-right" id="profileTTL">-</div>

          <div class="text-white/70">Kontak</div>
          <div class="font-semibold text-right" id="profileKontak">-</div>
        </div>
      </div>
    </div>

    <!-- Active Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 fade-in" style="animation-delay: 0.1s;">
      <!-- Stat 1 -->
      <a href="riwayatTransaksi/riwayatTransaksi.php?status=dipinjam" class="block no-underline card-premium rounded-2xl p-6 hover-lift flex items-center justify-between">
        <div class="space-y-2">
          <p class="text-sm font-semibold text-gray-500 uppercase">Aktif Dipinjam</p>
          <h2 class="text-3xl font-extrabold text-[#0A1931]" id="countActivePinjam">0</h2>
          <p class="text-xs text-[#4A7FA7]">Buku belum dikembalikan</p>
        </div>
        <div class="w-12 h-12 bg-[#4A7FA7]/10 rounded-xl flex items-center justify-center text-[#4A7FA7]">
          <i class="fas fa-book-reader text-xl"></i>
        </div>
      </a>

      <!-- Stat 2 -->
      <a href="riwayatTransaksi/riwayatTransaksi.php?status=all" class="block no-underline card-premium rounded-2xl p-6 hover-lift flex items-center justify-between">
        <div class="space-y-2">
          <p class="text-sm font-semibold text-gray-500 uppercase">Total Peminjaman</p>
          <h2 class="text-3xl font-extrabold text-[#0A1931]" id="countTotalPinjam">0</h2>
          <p class="text-xs text-green-600">Riwayat transaksi Anda</p>
        </div>
        <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center text-green-600">
          <i class="fas fa-history text-xl"></i>
        </div>
      </a>

      <!-- Stat 3 -->
      <a href="riwayatTransaksi/riwayatTransaksi.php?status=dikembalikan" class="block no-underline card-premium rounded-2xl p-6 hover-lift flex items-center justify-between">
        <div class="space-y-2">
          <p class="text-sm font-semibold text-gray-500 uppercase">Selesai Dikembalikan</p>
          <h2 class="text-3xl font-extrabold text-[#0A1931]" id="countReturned">0</h2>
          <p class="text-xs text-blue-600">Peminjaman sukses</p>
        </div>
        <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-600">
          <i class="fas fa-check-circle text-xl"></i>
        </div>
      </a>

      <!-- Stat 4 -->
      <div class="card-premium rounded-2xl p-6 hover-lift flex items-center justify-between">
        <div class="space-y-2">
          <p class="text-sm font-semibold text-gray-500 uppercase">Status Anggota</p>
          <h2 class="text-2xl font-extrabold text-emerald-600">AKTIF</h2>
          <p class="text-xs text-emerald-600">Terdaftar di database</p>
        </div>
        <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center text-emerald-600">
          <i class="fas fa-check text-xl"></i>
        </div>
      </div>
    </div>

    <!-- Quick Navigation Icons -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 fade-in" style="animation-delay: 0.2s;">
      <a href="buku/daftarBuku.php" class="group card-premium rounded-2xl p-6 hover-lift border-l-4 border-[#4A7FA7] flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <div class="w-14 h-14 bg-[#4A7FA7] text-white rounded-2xl flex items-center justify-center text-2xl group-hover:scale-105 transition-transform duration-300">
            <i class="fas fa-search"></i>
          </div>
          <div>
            <h3 class="font-bold text-lg text-[#0A1931]">Jelajahi Katalog Buku</h3>
            <p class="text-sm text-gray-500">Cari buku favoritmu, filter berdasarkan kategori, dan sewa sekarang.</p>
          </div>
        </div>
        <i class="fas fa-chevron-right text-gray-400 group-hover:translate-x-1 transition-transform"></i>
      </a>

      <a href="riwayatTransaksi/riwayatTransaksi.php" class="group card-premium rounded-2xl p-6 hover-lift border-l-4 border-[#1A3D63] flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <div class="w-14 h-14 bg-[#1A3D63] text-white rounded-2xl flex items-center justify-center text-2xl group-hover:scale-105 transition-transform duration-300">
            <i class="fas fa-receipt"></i>
          </div>
          <div>
            <h3 class="font-bold text-lg text-[#0A1931]">Riwayat Peminjaman</h3>
            <p class="text-sm text-gray-500">Lihat tanggal batas kembali, status denda, dan daftar peminjaman.</p>
          </div>
        </div>
        <i class="fas fa-chevron-right text-gray-400 group-hover:translate-x-1 transition-transform"></i>
      </a>
    </div>

    <!-- Recommended Books Shelf -->
    <div class="space-y-6 fade-in" style="animation-delay: 0.3s;">
      <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-[#0A1931] flex items-center">
          <i class="fas fa-fire mr-3 text-amber-500"></i>Rekomendasi Buku Populer
        </h2>
        <a href="buku/daftarBuku.php" class="text-sm font-bold text-[#4A7FA7] hover:underline">Lihat Semua <i class="fas fa-arrow-right ml-1"></i></a>
      </div>

      <div id="rekomendasiGrid" class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <!-- Loader -->
        <p class="col-span-full text-center text-gray-500 py-8">Memuat rekomendasi buku...</p>
      </div>
    </div>

  </main>

  <!-- Footer -->
  <footer class="bg-[#0A1931] text-white/70 py-8 mt-12 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-sm">
      <p>&copy; 2025 Sistem Perpustakaan Digital. All rights reserved.</p>
      <div class="flex space-x-4 mt-4 md:mt-0">
        <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
        <span class="text-white/20">|</span>
        <a href="#" class="hover:text-white transition">Bantuan & Kontak</a>
      </div>
    </div>
  </footer>

  <script>
    // Display profile info
    if (user) {
      document.getElementById('memberName').textContent = user.nama || user.username;
      document.getElementById('profileNPM').textContent = user.npm || '-';
      document.getElementById('profileAlamat').textContent = user.alamat || '-';
      document.getElementById('profileTTL').textContent = user.ttl || '-';
      document.getElementById('profileKontak').textContent = (user.email ? user.email : '') + ' / ' + (user.no_hp ? user.no_hp : '-');
    }

    // Logout
    document.getElementById('logoutBtn').addEventListener('click', () => {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      window.location.href = '../login.html';
    });

    async function loadStatsAndRecommendations() {
      const headers = { 'Authorization': 'Bearer ' + token };

      try {
        // 1. Fetch transactions to calculate user's stats
        const resTrans = await fetch('http://localhost:5000/api/reports', { headers });
        const dataTrans = await resTrans.json();
        
        if (resTrans.ok && dataTrans.status === 'success') {
          const list = dataTrans.data;
          
          const activeCount = list.filter(item => item.status === 'dipinjam').length;
          const returnedCount = list.filter(item => item.status === 'dikembalikan').length;
          
          document.getElementById('countActivePinjam').textContent = activeCount;
          document.getElementById('countTotalPinjam').textContent = list.length;
          document.getElementById('countReturned').textContent = returnedCount;
        }

        // 2. Fetch books to show recommendations
        const resBooks = await fetch('http://localhost:5000/api/books', { headers });
        const dataBooks = await resBooks.json();
        const grid = document.getElementById('rekomendasiGrid');
        
        if (resBooks.ok && dataBooks.status === 'success') {
          const books = dataBooks.data.slice(0, 4); // Limit to top 4 recommendations
          
          if (books.length === 0) {
            grid.innerHTML = '<p class="col-span-full text-center text-gray-500">Belum ada koleksi buku yang tersedia.</p>';
            return;
          }

          grid.innerHTML = '';
          books.forEach(buku => {
            let coverPath = buku.cover_url;
            if (coverPath) {
              coverPath = '../assets/' + coverPath;
            } else {
              coverPath = 'https://placehold.co/150x220?text=No+Image';
            }

            const card = document.createElement('div');
            card.className = 'card-premium rounded-2xl p-4 hover-lift flex flex-col justify-between items-center text-center';
            card.innerHTML = `
              <div class="w-full">
                <img src="${coverPath}" alt="${buku.judul_buku}" class="w-full h-48 object-cover rounded-xl mb-4 border border-gray-100 shadow-md" onerror="this.src='https://placehold.co/150x220?text=No+Image'" />
                <h4 class="font-bold text-[#0A1931] line-clamp-1 mb-1 text-sm">${buku.judul_buku}</h4>
                <p class="text-xs text-gray-500 mb-4 capitalize"><i class="fas fa-tag mr-1 text-[#4A7FA7]"></i>${buku.kategori}</p>
              </div>
              <a href="buku/detailBuku.php?id=${buku.id_buku}" class="w-full bg-[#1A3D63] text-white py-2 rounded-xl text-xs font-semibold hover:bg-[#0A1931] transition">Detail Buku</a>
            `;
            grid.appendChild(card);
          });
        } else {
          grid.innerHTML = '<p class="col-span-full text-center text-red-500">Gagal mengambil data rekomendasi.</p>';
        }

      } catch (err) {
        console.error('Error stats & recommendations:', err);
      }
    }

    loadStatsAndRecommendations();
  </script>
</body>
</html>

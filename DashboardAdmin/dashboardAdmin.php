<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Dashboard Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideIn {
      from { transform: translateX(-20px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-5px); }
    }
    
    .fade-in {
      animation: fadeIn 0.6s ease-out;
    }
    
    .slide-in {
      animation: slideIn 0.5s ease-out;
    }
    
    .float {
      animation: float 3s ease-in-out infinite;
    }
    
    .hover-lift {
      transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(10, 25, 49, 0.15);
    }
    
    .card-gradient {
      background: linear-gradient(135deg, #4A7FA7 0%, #1A3D63 100%);
    }
    
    .card-gradient-2 {
      background: linear-gradient(135deg, #1A3D63 0%, #0A1931 100%);
    }
    
    .card-gradient-3 {
      background: linear-gradient(135deg, #0A1931 0%, #4A7FA7 100%);
    }
    
    .sidebar-gradient {
      background: linear-gradient(180deg, #F6FAFD 0%, #B3CFE5 50%, #0A1931 100%);
    }
    
    .glow {
      box-shadow: 0 0 20px rgba(74, 127, 167, 0.3);
    }
    
    .stat-card {
      position: relative;
      overflow: hidden;
    }
    
    .stat-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .stat-card:hover::before {
      opacity: 1;
    }
    
    .menu-item {
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
    }
    
    .menu-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }
    
    .menu-item:hover::before {
      left: 100%;
    }
    
    .welcome-banner {
      background: linear-gradient(135deg, #4A7FA7 0%, #1A3D63 50%, #0A1931 100%);
      position: relative;
      overflow: hidden;
    }
    
    .welcome-banner::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      animation: rotate 15s linear infinite;
    }
    
    @keyframes rotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body class="min-h-screen bg-[#F6FAFD] flex">
  <script>
    // Validasi token login client-side
    const token = localStorage.getItem('token');
    const user = JSON.parse(localStorage.getItem('user'));
    
    if (!token || !user || user.role !== 'admin') {
      alert('Akses ditolak: Anda harus login sebagai admin.');
      window.location.href = '../login.html';
    }
  </script>

  <!-- Sidebar -->
  <aside class="w-64 flex flex-col text-[#0A1931] sidebar-gradient shadow-2xl relative z-10">
    <div class="absolute inset-0 opacity-5 bg-[url('data:image/svg+xml,%3Csvg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%230A1931\" fill-opacity=\"0.4\" fill-rule=\"evenodd\"%3E%3Ccircle cx=\"3\" cy=\"3\" r=\"3\"/%3E%3Ccircle cx=\"13\" cy=\"13\" r=\"3\"/%3E%3C/g%3E%3C/svg%3E')]"></div>
    
    <!-- Logo -->
    <div class="flex flex-col items-center justify-center py-8 relative z-10">
      <div class="p-2">
        <img src="../assets/logo.png" alt="Logo" class="w-40 h-auto object-contain"/>
      </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="flex-1 px-6 py-8 space-y-3 text-sm font-medium relative z-10">
      <a href="#" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl bg-[#4A7FA7] text-white shadow-lg hover-lift glow">
        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
          <i class="fas fa-tachometer-alt"></i>
        </div>
        <span class="font-semibold">Dashboard Admin</span>
      </a>
      
      <a href="transaksi/transaksi.php" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl hover:bg-[#4A7FA7] hover:text-white transition-all duration-300 hover-lift border border-transparent hover:border-[#4A7FA7]">
        <div class="w-8 h-8 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center text-[#4A7FA7]">
          <i class="fas fa-exchange-alt"></i>
        </div>
        <span>Transaksi</span>
      </a>
      
      <a href="member/member.php" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl hover:bg-[#4A7FA7] hover:text-white transition-all duration-300 hover-lift border border-transparent hover:border-[#4A7FA7]">
        <div class="w-8 h-8 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center text-[#4A7FA7]">
          <i class="fas fa-users"></i>
        </div>
        <span>Anggota</span>
      </a>
      
      <a href="buku/daftarBuku.php" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl hover:bg-[#4A7FA7] hover:text-white transition-all duration-300 hover-lift border border-transparent hover:border-[#4A7FA7]">
        <div class="w-8 h-8 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center text-[#4A7FA7]">
          <i class="fas fa-book"></i>
        </div>
        <span>Koleksi Buku</span>
      </a>
    </nav>

    <!-- Logout -->
    <div class="px-6 py-6 border-t border-[#B3CFE5] relative z-10">
      <button id="logoutBtn" class="w-full bg-gradient-to-r from-[#D1CFC9] to-[#B3CFE5] hover:from-[#0A1931] hover:to-[#1A3D63] text-[#0A1931] hover:text-white py-3 rounded-xl shadow-lg transition-all duration-300 hover-lift flex items-center justify-center space-x-2 font-semibold">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </button>
    </div>
  </aside>

  <!-- Main content -->
  <main class="flex-1 p-8 overflow-auto">
    <!-- Header -->
    <div class="mb-8 fade-in">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
        <div>
          <h1 class="text-3xl font-bold text-[#0A1931] mb-2">
            Hai Admin
          </h1>
          <div class="flex items-center space-x-2 text-[#4A7FA7]">
            <i class="fas fa-calendar-alt"></i>
            <span class="text-lg font-medium" id="currentDate">-</span>
          </div>
        </div>
        <div class="mt-4 lg:mt-0">
          <div class="bg-white rounded-xl shadow-lg px-6 py-3 border-l-4 border-[#4A7FA7]">
            <p class="text-sm text-gray-600">Logged in as</p>
            <p class="font-semibold text-[#0A1931] capitalize" id="adminName">Admin</p>
          </div>
        </div>
      </div>

      <!-- Welcome Banner -->
      <div class="welcome-banner rounded-2xl p-6 text-white shadow-2xl relative overflow-hidden fade-in">
        <div class="relative z-10">
          <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
              <i class="fas fa-book-open text-2xl"></i>
            </div>
            <div>
              <h2 class="text-2xl font-bold mb-1">Selamat Datang di Sistem Perpustakaan Digital</h2>
              <p class="text-white/90">Kelola koleksi buku, anggota, dan transaksi dengan mudah dan efisien</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mb-8">
      <!-- Total Buku -->
      <a href="buku/daftarBuku.php" class="block no-underline stat-card card-gradient text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="font-semibold text-lg text-white/90">Total Buku</h3>
            <p class="text-4xl font-bold mt-2" id="countBooks">...</p>
            <div class="flex items-center space-x-1 mt-3">
              <i class="fas fa-book text-white/70"></i>
              <span class="text-sm text-white/70">Koleksi tersedia</span>
            </div>
          </div>
          <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
            <i class="fas fa-book text-2xl"></i>
          </div>
        </div>
      </a>

      <!-- Total Anggota -->
      <a href="member/member.php" class="block no-underline stat-card card-gradient-2 text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in" style="animation-delay: 0.1s;">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="font-semibold text-lg text-white/90">Total Anggota</h3>
            <p class="text-4xl font-bold mt-2" id="countMembers">...</p>
            <div class="flex items-center space-x-1 mt-3">
              <i class="fas fa-user text-white/70"></i>
              <span class="text-sm text-white/70">Anggota aktif</span>
            </div>
          </div>
          <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
            <i class="fas fa-users text-2xl"></i>
          </div>
        </div>
      </a>

      <!-- Total Transaksi -->
      <a href="transaksi/transaksi.php" class="block no-underline stat-card card-gradient-3 text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in" style="animation-delay: 0.2s;">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="font-semibold text-lg text-white/90">Total Transaksi</h3>
            <p class="text-4xl font-bold mt-2" id="countReports">...</p>
            <div class="flex items-center space-x-1 mt-3">
              <i class="fas fa-exchange-alt text-white/70"></i>
              <span class="text-sm text-white/70">Aktivitas terkini</span>
            </div>
          </div>
          <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
            <i class="fas fa-chart-line text-2xl"></i>
          </div>
        </div>
      </a>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-6xl fade-in" style="animation-delay: 0.3s;">
      <h3 class="text-xl font-bold text-[#0A1931] mb-6 flex items-center">
        <i class="fas fa-bolt text-[#4A7FA7] mr-3"></i>
        Quick Actions
      </h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="buku/daftarBuku.php" class="group p-4 border-2 border-[#B3CFE5] rounded-xl hover:border-[#4A7FA7] hover:bg-[#F6FAFD] transition-all duration-300 hover-lift">
          <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-[#4A7FA7] rounded-lg flex items-center justify-center text-white group-hover:scale-110 transition-transform">
              <i class="fas fa-plus"></i>
            </div>
            <div>
              <h4 class="font-semibold text-[#0A1931]">Tambah Buku</h4>
              <p class="text-sm text-gray-600">Tambah buku baru ke koleksi</p>
            </div>
          </div>
        </a>
        
        <a href="member/member.php" class="group p-4 border-2 border-[#B3CFE5] rounded-xl hover:border-[#4A7FA7] hover:bg-[#F6FAFD] transition-all duration-300 hover-lift">
          <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-[#1A3D63] rounded-lg flex items-center justify-center text-white group-hover:scale-110 transition-transform">
              <i class="fas fa-user-plus"></i>
            </div>
            <div>
              <h4 class="font-semibold text-[#0A1931]">Kelola Anggota</h4>
              <p class="text-sm text-gray-600">Kelola data anggota perpustakaan</p>
            </div>
          </div>
        </a>
        
        <a href="transaksi/transaksi.php" class="group p-4 border-2 border-[#B3CFE5] rounded-xl hover:border-[#4A7FA7] hover:bg-[#F6FAFD] transition-all duration-300 hover-lift">
          <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-[#0A1931] rounded-lg flex items-center justify-center text-white group-hover:scale-110 transition-transform">
              <i class="fas fa-history"></i>
            </div>
            <div>
              <h4 class="font-semibold text-[#0A1931]">Lihat Transaksi</h4>
              <p class="text-sm text-gray-600">Monitor aktivitas peminjaman</p>
            </div>
          </div>
        </a>
      </div>
    </div>
  </main>

  <script>
    // Set admin details
    if (user) {
      document.getElementById('adminName').textContent = user.nama || user.username;
    }

    // Date formatter
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('currentDate').textContent = new Date().toLocaleDateString('id-ID', options);

    // Logout logic
    document.getElementById('logoutBtn').addEventListener('click', () => {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      window.location.href = '../login.html';
    });

    // Fetch counts from Node REST API
    async function loadStats() {
      const headers = { 'Authorization': 'Bearer ' + token };

      try {
        // 1. Fetch books
        const resBooks = await fetch('http://localhost:5000/api/books', { headers });
        const dataBooks = await resBooks.json();
        if (resBooks.ok && dataBooks.status === 'success') {
          document.getElementById('countBooks').textContent = dataBooks.data.length;
        } else {
          document.getElementById('countBooks').textContent = '0';
        }

        // 2. Fetch members
        const resMembers = await fetch('http://localhost:5000/api/members', { headers });
        const dataMembers = await resMembers.json();
        if (resMembers.ok && dataMembers.status === 'success') {
          document.getElementById('countMembers').textContent = dataMembers.data.length;
        } else {
          document.getElementById('countMembers').textContent = '0';
        }

        // 3. Fetch transactions
        const resReports = await fetch('http://localhost:5000/api/reports', { headers });
        const dataReports = await resReports.json();
        if (resReports.ok && dataReports.status === 'success') {
          document.getElementById('countReports').textContent = dataReports.data.length;
        } else {
          document.getElementById('countReports').textContent = '0';
        }

      } catch (err) {
        console.error('Failed to fetch stats:', err);
        document.getElementById('countBooks').textContent = 'Error';
        document.getElementById('countMembers').textContent = 'Error';
        document.getElementById('countReports').textContent = 'Error';
      }
    }

    // Execute
    loadStats();
  </script>
</body>
</html>
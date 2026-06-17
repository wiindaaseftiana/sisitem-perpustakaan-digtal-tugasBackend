<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Daftar Member</title>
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
    
    .fade-in {
      animation: fadeIn 0.6s ease-out;
    }
    
    .slide-in {
      animation: slideIn 0.5s ease-out;
    }
    
    .hover-lift {
      transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(10, 25, 49, 0.15);
    }
    
    .sidebar-gradient {
      background: linear-gradient(180deg, #F6FAFD 0%, #B3CFE5 50%, #0A1931 100%);
    }
    
    .glow {
      box-shadow: 0 0 20px rgba(74, 127, 167, 0.3);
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
    
    .table-row-hover:hover {
      background: linear-gradient(135deg, #F6FAFD 0%, #E8F1F9 100%);
      transform: scale(1.01);
      transition: all 0.2s ease;
    }
    
    .stats-card {
      background: linear-gradient(135deg, #4A7FA7 0%, #1A3D63 100%);
      color: white;
      border-radius: 16px;
      position: relative;
      overflow: hidden;
    }
    
    .stats-card::before {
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
    
    .stats-card:hover::before {
      opacity: 1;
    }
    
    .search-box {
      background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
      border: 2px solid #B3CFE5;
      border-radius: 12px;
      transition: all 0.3s ease;
    }
    
    .search-box:focus-within {
      border-color: #4A7FA7;
      box-shadow: 0 0 0 3px rgba(74, 127, 167, 0.1);
    }
  </style>
</head>
<body class="min-h-screen bg-[#F6FAFD] flex">
  <script>
    const token = localStorage.getItem('token');
    const user = JSON.parse(localStorage.getItem('user'));
    
    if (!token || !user || user.role !== 'admin') {
      alert('Akses ditolak: Silakan login.');
      window.location.href = '../../login.html';
    }
  </script>

  <!-- Sidebar -->
  <aside class="w-64 flex flex-col text-[#0A1931] sidebar-gradient shadow-2xl relative z-10">
    <div class="absolute inset-0 opacity-5 bg-[url('data:image/svg+xml,%3Csvg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%230A1931\" fill-opacity=\"0.4\" fill-rule=\"evenodd\"%3E%3Ccircle cx=\"3\" cy=\"3\" r=\"3\"/%3E%3Ccircle cx=\"13\" cy=\"13\" r=\"3\"/%3E%3C/g%3E%3C/svg%3E')]"></div>
    
    <div class="flex flex-col items-center justify-center py-8 relative z-10">
      <div class="p-2">
        <img src="../../assets/logo.png" alt="Logo" class="w-40 h-auto object-contain"/>
      </div>
    </div>

    <nav class="flex-1 px-6 py-8 space-y-3 text-sm font-medium relative z-10">
      <a href="../dashboardAdmin.php" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl hover:bg-[#4A7FA7] hover:text-white transition-all duration-300 hover-lift border border-transparent hover:border-[#4A7FA7]">
        <div class="w-8 h-8 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center text-[#4A7FA7]">
          <i class="fas fa-tachometer-alt"></i>
        </div>
        <span>Dashboard Admin</span>
      </a>
      
      <a href="../transaksi/transaksi.php" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl hover:bg-[#4A7FA7] hover:text-white transition-all duration-300 hover-lift border border-transparent hover:border-[#4A7FA7]">
        <div class="w-8 h-8 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center text-[#4A7FA7]">
          <i class="fas fa-exchange-alt"></i>
        </div>
        <span>Transaksi</span>
      </a>
      
      <a href="#" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl bg-[#4A7FA7] text-white shadow-lg hover-lift glow">
        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
          <i class="fas fa-users"></i>
        </div>
        <span class="font-semibold">Anggota</span>
      </a>
      
      <a href="../buku/daftarBuku.php" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl hover:bg-[#4A7FA7] hover:text-white transition-all duration-300 hover-lift border border-transparent hover:border-[#4A7FA7]">
        <div class="w-8 h-8 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center text-[#4A7FA7]">
          <i class="fas fa-book"></i>
        </div>
        <span>Koleksi Buku</span>
      </a>
    </nav>

    <div class="px-6 py-6 border-t border-[#B3CFE5] relative z-10">
      <button id="logoutBtn" class="w-full bg-gradient-to-r from-[#D1CFC9] to-[#B3CFE5] hover:from-[#0A1931] hover:to-[#1A3D63] text-[#0A1931] hover:text-white py-3 rounded-xl shadow-lg transition-all duration-300 hover-lift flex items-center justify-center space-x-2 font-semibold">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </button>
    </div>
  </aside>

  <!-- Main content -->
  <main class="flex-1 p-8 overflow-auto">
    <div class="mb-8 fade-in">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
        <div>
          <h1 class="text-3xl font-bold text-[#0A1931] mb-2 flex items-center">
            <i class="fas fa-users text-[#4A7FA7] mr-4 bg-[#4A7FA7]/10 p-3 rounded-2xl"></i>
            Manajemen Anggota
          </h1>
          <p class="text-[#4A7FA7] text-lg">Kelola data anggota perpustakaan digital</p>
        </div>
        <div class="mt-4 lg:mt-0">
          <div class="bg-white rounded-xl shadow-lg px-6 py-3 border-l-4 border-[#4A7FA7]">
            <p class="text-sm text-gray-600">Total Anggota</p>
            <p class="font-semibold text-[#0A1931] text-xl" id="summaryTotal">0 Anggota</p>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="stats-card text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-semibold text-lg text-white/90">Total Member</h3>
              <p class="text-3xl font-bold mt-2" id="statTotalMembers">0</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
              <i class="fas fa-users text-xl"></i>
            </div>
          </div>
        </div>

        <div class="stats-card text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in" style="animation-delay: 0.1s;">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-semibold text-lg text-white/90">Aktif</h3>
              <p class="text-3xl font-bold mt-2" id="statActiveMembers">0</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
              <i class="fas fa-user-check text-xl"></i>
            </div>
          </div>
        </div>

        <div class="stats-card text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in" style="animation-delay: 0.2s;">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-semibold text-lg text-white/90">Terdaftar</h3>
              <p class="text-3xl font-bold mt-2" id="statRegistered">0</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
              <i class="fas fa-clipboard-list text-xl"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Search Section -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 fade-in" style="animation-delay: 0.3s;">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex-1">
          <form id="searchForm" class="w-full" onsubmit="event.preventDefault(); renderMembers();">
            <div class="search-box flex items-center px-4 py-3">
              <i class="fas fa-search text-[#4A7FA7] mr-3"></i>
              <input type="text" id="searchInput" 
                     class="flex-grow bg-transparent focus:outline-none text-[#0A1931] placeholder-gray-500" 
                     placeholder="Cari berdasarkan nama, NPM, username, email, atau no. HP..." />
              <button type="submit" 
                      class="ml-3 bg-[#4A7FA7] text-white px-6 py-2 rounded-lg hover:bg-[#1A3D63] transition-colors duration-200 flex items-center space-x-2">
                <i class="fas fa-search"></i>
                <span>Cari</span>
              </button>
            </div>
          </form>
        </div>
        <div class="flex items-center space-x-4">
          <div class="text-sm text-gray-600">
            Menampilkan <span class="font-semibold text-[#0A1931]" id="countDisplay">0</span> anggota
          </div>
        </div>
      </div>
    </div>

    <!-- Members Table Container -->
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden fade-in" style="animation-delay: 0.4s;">
      <div class="bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] px-6 py-4">
        <div class="flex items-center justify-between">
          <h2 class="text-xl font-bold text-white flex items-center">
            <i class="fas fa-list mr-3"></i>
            Daftar Anggota
          </h2>
          <div class="flex items-center space-x-2 text-white/80">
            <i class="fas fa-filter"></i>
            <span>Semua Anggota</span>
          </div>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50">
            <tr class="text-[#0A1931] font-semibold">
              <th class="py-4 px-4 text-left">ID</th>
              <th class="py-4 px-4 text-left">Nama Lengkap</th>
              <th class="py-4 px-4 text-left">NPM</th>
              <th class="py-4 px-4 text-left">Username</th>
              <th class="py-4 px-4 text-left">Email</th>
              <th class="py-4 px-4 text-left">No. HP</th>
              <th class="py-4 px-4 text-left">TTL</th>
              <th class="py-4 px-4 text-left">Alamat</th>
              <th class="py-4 px-4 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody id="membersTableBody" class="bg-white divide-y divide-gray-100">
            <tr>
              <td colspan="9" class="py-12 text-center text-blue-600 font-medium">Memuat data anggota...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script>
    // Logout logic
    document.getElementById('logoutBtn').addEventListener('click', () => {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      window.location.href = '../../login.html';
    });

    let allMembers = [];

    // Fetch members from Node API
    async function loadMembers() {
      const tbody = document.getElementById('membersTableBody');

      try {
        const response = await fetch('http://localhost:5000/api/members', {
          method: 'GET',
          headers: {
            'Authorization': 'Bearer ' + token
          }
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
          allMembers = result.data;
          
          // Update stats
          document.getElementById('summaryTotal').textContent = `${allMembers.length} Anggota`;
          document.getElementById('statTotalMembers').textContent = allMembers.length;
          document.getElementById('statActiveMembers').textContent = allMembers.length;
          document.getElementById('statRegistered').textContent = allMembers.length;

          renderMembers();
        } else {
          tbody.innerHTML = `<tr><td colspan="9" class="py-12 text-center text-red-600 font-semibold">Gagal memuat anggota: ${result.message}</td></tr>`;
        }
      } catch (err) {
        tbody.innerHTML = `<tr><td colspan="9" class="py-12 text-center text-red-600 font-semibold">Gagal terhubung ke server API.</td></tr>`;
        console.error('Fetch members error:', err);
      }
    }

    function renderMembers() {
      const tbody = document.getElementById('membersTableBody');
      const keyword = document.getElementById('searchInput').value.trim().toLowerCase();

      // Filter local list
      const filtered = allMembers.filter(m => {
        return (m.nama || '').toLowerCase().includes(keyword) ||
               (m.npm || '').toLowerCase().includes(keyword) ||
               (m.username || '').toLowerCase().includes(keyword) ||
               (m.email || '').toLowerCase().includes(keyword) ||
               (m.no_hp || '').toLowerCase().includes(keyword);
      });

      document.getElementById('countDisplay').textContent = filtered.length;

      if (filtered.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="9" class="py-12 text-center">
              <div class="flex flex-col items-center justify-center text-gray-500">
                <i class="fas fa-users text-4xl mb-4 text-gray-300"></i>
                <p class="text-lg font-semibold">Tidak ada data anggota</p>
                <p class="text-sm mt-1">${keyword ? 'Hasil pencarian tidak ditemukan' : 'Belum ada anggota terdaftar'}</p>
              </div>
            </td>
          </tr>`;
        return;
      }

      let rowsHtml = '';
      filtered.forEach(m => {
        rowsHtml += `
          <tr class="table-row-hover text-gray-700 hover:text-[#0A1931]">
            <td class="py-4 px-4 font-medium">
              <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center">
                  <i class="fas fa-hashtag text-[#4A7FA7] text-xs"></i>
                </div>
                <span>${m.id_user}</span>
              </div>
            </td>
            <td class="py-4 px-4">
              <div class="font-semibold text-[#0A1931]">${m.nama || '-'}</div>
            </td>
            <td class="py-4 px-4">
              <code class="bg-gray-100 px-2 py-1 rounded text-sm font-mono">${m.npm || '-'}</code>
            </td>
            <td class="py-4 px-4">
              <span class="bg-[#4A7FA7]/10 text-[#4A7FA7] px-3 py-1 rounded-full text-sm font-medium">
                @${m.username || '-'}
              </span>
            </td>
            <td class="py-4 px-4">
              <div class="max-w-xs truncate" title="${m.email || ''}">
                <i class="fas fa-envelope text-gray-400 mr-1"></i>${m.email || '-'}
              </div>
            </td>
            <td class="py-4 px-4">
              <i class="fas fa-phone text-gray-400 mr-1"></i>${m.no_hp || '-'}
            </td>
            <td class="py-4 px-4">${m.ttl || '-'}</td>
            <td class="py-4 px-4">
              <div class="max-w-xs truncate" title="${m.alamat || ''}">
                ${m.alamat || '-'}
              </div>
            </td>
            <td class="py-4 px-4 text-center">
              <button onclick="deleteMember(${m.id_user}, '${(m.nama || '').replace(/'/g, "\\'")}')" 
                      class="text-red-500 hover:text-red-700 transition-colors duration-200 p-2 rounded-lg hover:bg-red-50"
                      title="Hapus Anggota">
                <i class="fas fa-trash text-lg"></i>
              </button>
            </td>
          </tr>`;
      });

      tbody.innerHTML = rowsHtml;
    }

    async function deleteMember(id, name) {
      if (confirm(`Yakin ingin menghapus data member "${name}"?`)) {
        try {
          const response = await fetch(`http://localhost:5000/api/members/${id}`, {
            method: 'DELETE',
            headers: {
              'Authorization': 'Bearer ' + token
            }
          });

          const result = await response.json();

          if (response.ok && result.status === 'success') {
            alert('Member berhasil dihapus!');
            loadMembers();
          } else {
            alert('Gagal menghapus member: ' + result.message);
          }
        } catch (error) {
          alert('Gagal terhubung ke API server saat menghapus member.');
          console.error('Delete error:', error);
        }
      }
    }

    // Load members on page load
    loadMembers();
  </script>
</body>
</html>
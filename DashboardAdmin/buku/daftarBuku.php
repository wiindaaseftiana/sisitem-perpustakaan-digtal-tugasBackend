<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Daftar Buku</title>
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
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(10, 25, 49, 0.15);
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
    
    .book-card {
      background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
      border-radius: 16px;
      overflow: hidden;
      border: 1px solid #E2E8F0;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .book-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      border-color: #4A7FA7;
    }
    
    .book-image {
      height: 200px;
      background: linear-gradient(135deg, #B3CFE5 0%, #4A7FA7 100%);
      position: relative;
      overflow: hidden;
    }
    
    .book-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(0deg, rgba(10, 25, 49, 0.7) 0%, transparent 50%);
      opacity: 0;
      transition: opacity 0.3s ease;
      display: flex;
      align-items: flex-end;
      justify-content: center;
      padding: 1rem;
    }
    
    .book-card:hover .book-overlay {
      opacity: 1;
    }
    
    .category-badge {
      display: inline-flex;
      align-items: center;
      padding: 0.25rem 0.75rem;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .category-fiction {
      background: linear-gradient(135deg, #FEF3C7, #F59E0B);
      color: #92400E;
    }
    
    .category-science {
      background: linear-gradient(135deg, #D1FAE5, #10B981);
      color: #065F46;
    }
    
    .category-technology {
      background: linear-gradient(135deg, #DBEAFE, #3B82F6);
      color: #1E40AF;
    }
  </style>
</head>
<body class="min-h-screen bg-[#F6FAFD] flex">
  <script>
    const token = localStorage.getItem('token');
    const user = JSON.parse(localStorage.getItem('user'));
    
    if (!token || !user || user.role !== 'admin') {
      alert('Akses ditolak. Silakan login.');
      window.location.href = '../../login.html';
    }
  </script>

  <!-- Sidebar -->
  <aside class="w-64 flex flex-col text-[#0A1931] sidebar-gradient shadow-2xl relative z-10">
    <div class="absolute inset-0 opacity-5 bg-[url('data:image/svg+xml,%3Csvg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%230A1931\" fill-opacity=\"0.4\" fill-rule=\"evenodd\"%3E%3Ccircle cx=\"3\" cy=\"3\" r=\"3\"/%3E%3Ccircle cx=\"13\" cy=\"13\" r=\"3\"/%3E%3C/g%3E%3C/svg%3E')]"></div>
    
    <!-- Logo -->
    <div class="flex flex-col items-center justify-center py-8 relative z-10">
      <div class="p-2">
        <img src="../../assets/logo.png" alt="Logo" class="w-40 h-auto object-contain"/>
      </div>
    </div>

    <!-- Menu Navigasi -->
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
      
      <a href="../member/member.php" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl hover:bg-[#4A7FA7] hover:text-white transition-all duration-300 hover-lift border border-transparent hover:border-[#4A7FA7]">
        <div class="w-8 h-8 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center text-[#4A7FA7]">
          <i class="fas fa-users"></i>
        </div>
        <span>Anggota</span>
      </a>
      
      <a href="#" class="menu-item flex items-center space-x-4 px-4 py-3 rounded-xl bg-[#4A7FA7] text-white shadow-lg hover-lift glow">
        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
          <i class="fas fa-book"></i>
        </div>
        <span class="font-semibold">Koleksi Buku</span>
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

  <!-- Main Content -->
  <main class="flex-1 p-8 overflow-auto">
    <!-- Header -->
    <div class="mb-8 fade-in">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
        <div>
          <h1 class="text-3xl font-bold text-[#0A1931] mb-2 flex items-center">
            <i class="fas fa-book text-[#4A7FA7] mr-4 bg-[#4A7FA7]/10 p-3 rounded-2xl"></i>
            Koleksi Buku Digital
          </h1>
          <p class="text-[#4A7FA7] text-lg">Kelola dan eksplorasi koleksi buku perpustakaan digital</p>
        </div>
        <div class="mt-4 lg:mt-0">
          <div class="bg-white rounded-xl shadow-lg px-6 py-3 border-l-4 border-[#4A7FA7]">
            <p class="text-sm text-gray-600">Total Koleksi</p>
            <p class="font-semibold text-[#0A1931] text-xl" id="summaryTotal">0 Buku</p>
          </div>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="stats-card text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-semibold text-lg text-white/90">Total Buku</h3>
              <p class="text-3xl font-bold mt-2" id="statTotalBooks">0</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
              <i class="fas fa-book text-xl"></i>
            </div>
          </div>
        </div>

        <div class="stats-card text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in" style="animation-delay: 0.1s;">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-semibold text-lg text-white/90">Kategori</h3>
              <p class="text-3xl font-bold mt-2" id="statCategories">0</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
              <i class="fas fa-tags text-xl"></i>
            </div>
          </div>
        </div>

        <div class="stats-card text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in" style="animation-delay: 0.2s;">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-semibold text-lg text-white/90">Tersedia</h3>
              <p class="text-3xl font-bold mt-2" id="statAvailable">0</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
              <i class="fas fa-check-circle text-xl"></i>
            </div>
          </div>
        </div>

        <div class="stats-card text-white rounded-2xl p-6 shadow-2xl hover-lift fade-in" style="animation-delay: 0.3s;">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-semibold text-lg text-white/90">Baru</h3>
              <p class="text-3xl font-bold mt-2" id="statNew">0</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
              <i class="fas fa-star text-xl"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Search and Actions Section -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 fade-in" style="animation-delay: 0.4s;">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="flex-1">
          <form id="searchForm" class="w-full" onsubmit="event.preventDefault(); renderBooks();">
            <div class="search-box flex items-center px-4 py-3">
              <i class="fas fa-search text-[#4A7FA7] mr-3"></i>
              <input type="text" id="searchInput" 
                     class="flex-grow bg-transparent focus:outline-none text-[#0A1931] placeholder-gray-500" 
                     placeholder="Cari buku berdasarkan judul, kategori, atau deskripsi..." />
              <button type="submit" 
                      class="ml-3 bg-[#4A7FA7] text-white px-6 py-2 rounded-lg hover:bg-[#1A3D63] transition-colors duration-200 flex items-center space-x-2">
                <i class="fas fa-search"></i>
                <span>Cari</span>
              </button>
            </div>
          </form>
        </div>
        <div class="flex items-center space-x-4">
          <a href="tambahBuku.php" 
             class="bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] text-white px-6 py-3 rounded-lg hover:shadow-xl transition-all duration-300 hover-lift flex items-center space-x-2 font-semibold">
            <i class="fas fa-plus"></i>
            <span>Tambah Buku Baru</span>
          </a>
        </div>
      </div>
    </div>

    <!-- Books Grid Container -->
    <div id="booksContainer" class="fade-in" style="animation-delay: 0.5s;">
      <div class="text-center py-12 text-blue-600 font-medium">Memuat data buku...</div>
    </div>
  </main>

  <script>
    // Logout logic
    document.getElementById('logoutBtn').addEventListener('click', () => {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      window.location.href = '../../login.html';
    });

    let allBooks = [];

    // Load data from REST API
    async function loadBooks() {
      const container = document.getElementById('booksContainer');

      try {
        const response = await fetch('http://localhost:5000/api/books', {
          method: 'GET',
          headers: {
            'Authorization': 'Bearer ' + token
          }
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
          allBooks = result.data;
          updateStats(allBooks);
          renderBooks();
        } else {
          container.innerHTML = `<div class="bg-white rounded-2xl shadow-lg p-12 text-center text-red-600 font-semibold">Gagal memuat buku: ${result.message}</div>`;
        }
      } catch (err) {
        container.innerHTML = `<div class="bg-white rounded-2xl shadow-lg p-12 text-center text-red-600 font-semibold">Gagal terhubung ke API server. Pastikan server aktif.</div>`;
        console.error('Fetch books error:', err);
      }
    }

    function updateStats(books) {
      document.getElementById('summaryTotal').textContent = `${books.length} Buku`;
      document.getElementById('statTotalBooks').textContent = books.length;
      
      const categories = [...new Set(books.map(b => b.kategori.toLowerCase()))];
      document.getElementById('statCategories').textContent = categories.length;
      document.getElementById('statAvailable').textContent = books.length;
      document.getElementById('statNew').textContent = Math.min(12, books.length);
    }

    function renderBooks() {
      const container = document.getElementById('booksContainer');
      const keyword = document.getElementById('searchInput').value.trim().toLowerCase();

      // Filter books
      const filtered = allBooks.filter(book => {
        return book.judul_buku.toLowerCase().includes(keyword) || 
               book.kategori.toLowerCase().includes(keyword) || 
               (book.deskripsi && book.deskripsi.toLowerCase().includes(keyword));
      });

      if (filtered.length === 0) {
        container.innerHTML = `
          <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <div class="flex flex-col items-center justify-center text-gray-500">
              <i class="fas fa-book-open text-6xl mb-4 text-gray-300"></i>
              <p class="text-xl font-semibold mb-2">Tidak ada buku ditemukan</p>
              <p class="text-gray-600 mb-6">${keyword ? 'Hasil pencarian tidak cocok' : 'Belum ada buku dalam koleksi'}</p>
              <a href="tambahBuku.php" class="bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] text-white px-6 py-3 rounded-lg hover:shadow-xl transition-all duration-300 inline-flex items-center space-x-2">
                <i class="fas fa-plus"></i>
                <span>Tambah Buku Pertama</span>
              </a>
            </div>
          </div>`;
        return;
      }

      let gridHtml = '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">';
      
      filtered.forEach(book => {
        let categoryClass = 'category-technology';
        if (book.kategori.toLowerCase().includes('fiksi')) categoryClass = 'category-fiction';
        if (book.kategori.toLowerCase().includes('sains') || book.kategori.toLowerCase().includes('science')) categoryClass = 'category-science';

        let coverPath = book.cover_url;
        if (coverPath) {
          coverPath = '../../assets/' + coverPath;
        } else {
          coverPath = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjQjNDR0U1Ii8+CjxwYXRoIGQ9Ik03NSA1MEgxMjVWMTUwSDc1VjUwWiIgZmlsbD0iIzRBN0ZBNyIvPgo8cGF0aCBkPSJNNzUgNTBMMTI1IDEwMEw3NSAxNTBWNTBaIiBmaWxsPSIjMUZBRDZGIiBmaWxsLW9wYWNpdHk9IjAuNyIvPgo8L3N2Zz4K';
        }

        gridHtml += `
          <div class="book-card group hover-lift">
            <div class="book-image relative">
              <img src="${coverPath}" alt="coverBuku" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/150x220?text=No+Image'"/>
              <div class="book-overlay">
                <span class="category-badge ${categoryClass}">
                  ${book.kategori}
                </span>
              </div>
            </div>
            
            <div class="p-4">
              <h2 class="text-lg font-bold text-[#0A1931] mb-2 line-clamp-2 group-hover:text-[#4A7FA7] transition-colors">
                ${book.judul_buku}
              </h2>
              <div class="flex items-center justify-between text-sm text-gray-600 mb-3">
                <span class="font-mono bg-gray-100 px-2 py-1 rounded">ID: ${book.id_buku}</span>
                <span class="category-badge ${categoryClass} text-xs">
                  ${book.kategori}
                </span>
              </div>
              <p class="text-sm text-gray-600 line-clamp-2 mb-4">
                ${book.deskripsi || 'Tidak ada deskripsi.'}
              </p>
            </div>
            
            <div class="px-4 pb-4 flex justify-between items-center">
              <a href="updateBuku.php?idReview=${book.id_buku}" class="text-[#4A7FA7] hover:text-[#1A3D63] transition-colors duration-200 flex items-center space-x-2 group/edit">
                <i class="fas fa-edit group-hover/edit:scale-110 transition-transform"></i>
                <span class="font-medium">Edit</span>
              </a>
              <button onclick="confirmDelete(${book.id_buku}, '${book.judul_buku.replace(/'/g, "\\'")}')" class="text-red-500 hover:text-red-700 transition-colors duration-200 flex items-center space-x-2 group/delete">
                <i class="fas fa-trash-alt group-hover/delete:scale-110 transition-transform"></i>
                <span class="font-medium">Hapus</span>
              </button>
            </div>
          </div>`;
      });

      gridHtml += '</div>';
      container.innerHTML = gridHtml;
    }

    async function confirmDelete(id, title) {
      if (confirm(`Yakin ingin menghapus buku "${title}"?`)) {
        try {
          const response = await fetch(`http://localhost:5000/api/books/${id}`, {
            method: 'DELETE',
            headers: {
              'Authorization': 'Bearer ' + token
            }
          });

          const result = await response.json();

          if (response.ok && result.status === 'success') {
            alert('Buku berhasil dihapus!');
            loadBooks();
          } else {
            alert('Gagal menghapus buku: ' + result.message);
          }
        } catch (error) {
          alert('Gagal terhubung ke API server saat menghapus buku.');
        }
      }
    }

    // Load on start
    loadBooks();
  </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Katalog Buku || Sistem Perpustakaan Digital</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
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

    .text-gradient {
      background: linear-gradient(135deg, #1A3D63, #4A7FA7);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
  </style>
</head>
<body class="min-h-screen bg-[#F6FAFD] text-[#0A1931] flex flex-col font-sans">
  <script>
    const token = localStorage.getItem('token');
    const user = JSON.parse(localStorage.getItem('user'));
    
    if (!token || !user || user.role !== 'member') {
      alert('Akses ditolak: Silakan login.');
      window.location.href = '../../login.html';
    }
  </script>

  <!-- Navbar -->
  <header class="glass-effect sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
      <div class="flex items-center space-x-4">
        <a href="../dashboardMember.php" class="flex items-center space-x-3">
          <img src="../../assets/logo.png" alt="Logo" class="h-10 w-auto object-contain" />
          <span class="text-xl font-bold text-[#1A3D63] hidden md:inline">Perpustakaan Digital</span>
        </a>
      </div>
      
      <!-- Nav Links -->
      <nav class="hidden md:flex items-center space-x-8 text-sm font-semibold">
        <a href="../dashboardMember.php" class="text-gray-600 hover:text-[#1A3D63] transition">Beranda</a>
        <a href="#" class="text-[#1A3D63] border-b-2 border-[#1A3D63] pb-1">Katalog Buku</a>
        <a href="../riwayatTransaksi/riwayatTransaksi.php" class="text-gray-600 hover:text-[#1A3D63] transition">Riwayat Pinjam</a>
      </nav>

      <!-- Back button -->
      <div class="flex items-center space-x-4">
        <a href="../dashboardMember.php" class="border-2 border-[#1A3D63] text-[#1A3D63] hover:bg-[#1A3D63] hover:text-white px-5 py-2 text-sm font-bold rounded-xl transition duration-300">
          <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
      </div>
    </div>
  </header>

  <!-- Main Catalog Content -->
  <main class="flex-grow max-w-7xl w-full mx-auto px-6 py-8 space-y-8">
    
    <!-- Title Section -->
    <div class="text-center space-y-3 fade-in">
      <h1 class="text-4xl font-extrabold tracking-tight text-gradient">Katalog Buku Digital</h1>
      <p class="text-gray-500 max-w-xl mx-auto text-base">
        Jelajahi koleksi buku kami, saring berdasarkan genre/kategori, dan temukan bahan bacaan berikutnya.
      </p>
    </div>

    <!-- Filter and Search Bar -->
    <div class="card-premium rounded-2xl p-6 fade-in" style="animation-delay: 0.1s;">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Search Input -->
        <div class="md:col-span-2 relative">
          <input type="text" id="searchInput" oninput="filterBooks()" placeholder="Cari judul buku, penerbit, atau bahasa..." 
                 class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#4A7FA7] transition" />
          <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
            <i class="fas fa-search"></i>
          </div>
        </div>

        <!-- Category Dropdown -->
        <div class="relative">
          <select id="categoryFilter" onchange="filterBooks()" 
                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#4A7FA7] transition bg-white appearance-none cursor-pointer">
            <option value="">Semua Kategori</option>
          </select>
          <div class="absolute right-4 top-1/2 transform -translate-y-1/2 pointer-events-none text-gray-400">
            <i class="fas fa-chevron-down"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Catalog Grid -->
    <div class="space-y-4 fade-in" style="animation-delay: 0.2s;">
      <div class="flex justify-between items-center text-sm text-gray-500 px-2">
        <div>Menampilkan <span id="displayedCount" class="font-bold text-[#0A1931]">0</span> buku</div>
      </div>

      <div id="booksGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
        <!-- Loading State -->
        <div class="col-span-full text-center py-12">
          <p class="text-[#4A7FA7] font-semibold text-lg">Memuat katalog buku...</p>
        </div>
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
    let allBooks = [];

    async function fetchCatalog() {
      const grid = document.getElementById('booksGrid');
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
          populateCategories();
          renderBooks(allBooks);
        } else {
          grid.innerHTML = `<div class="col-span-full text-center text-red-500 py-12 font-medium">Gagal memuat buku: ${result.message}</div>`;
        }
      } catch (err) {
        console.error('Catalog fetch error:', err);
        grid.innerHTML = '<div class="col-span-full text-center text-red-500 py-12 font-medium">Gagal terhubung ke server API.</div>';
      }
    }

    function populateCategories() {
      const filter = document.getElementById('categoryFilter');
      const categories = [...new Set(allBooks.map(b => b.kategori).filter(Boolean))];
      categories.sort();
      categories.forEach(cat => {
        const opt = document.createElement('option');
        opt.value = cat;
        opt.textContent = cat;
        filter.appendChild(opt);
      });
    }

    function renderBooks(booksList) {
      const grid = document.getElementById('booksGrid');
      document.getElementById('displayedCount').textContent = booksList.length;

      if (booksList.length === 0) {
        grid.innerHTML = '<div class="col-span-full text-center text-gray-500 py-12">Tidak ada buku yang cocok dengan pencarian.</div>';
        return;
      }

      grid.innerHTML = '';
      booksList.forEach(buku => {
        let coverPath = buku.cover_url;
        if (coverPath) {
          coverPath = '../../assets/' + coverPath;
        } else {
          coverPath = 'https://placehold.co/150x220?text=No+Image';
        }

        const card = document.createElement('div');
        card.className = 'card-premium rounded-2xl p-4 hover-lift flex flex-col justify-between items-center text-center';
        card.innerHTML = `
          <div class="w-full">
            <div class="relative overflow-hidden rounded-xl mb-4 group shadow-md">
              <img src="${coverPath}" alt="${buku.judul_buku}" class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-105" onerror="this.src='https://placehold.co/150x220?text=No+Image'" />
            </div>
            <h4 class="font-bold text-[#0A1931] line-clamp-2 mb-1 text-sm text-left h-10">${buku.judul_buku}</h4>
            <p class="text-xs text-gray-500 mb-4 text-left capitalize"><i class="fas fa-tag mr-1 text-[#4A7FA7]"></i>${buku.kategori}</p>
          </div>
          <a href="detailBuku.php?id=${buku.id_buku}" class="w-full bg-[#1A3D63] text-white py-2.5 rounded-xl text-xs font-semibold hover:bg-[#0A1931] transition block text-center">Detail Buku</a>
        `;
        grid.appendChild(card);
      });
    }

    function filterBooks() {
      const search = document.getElementById('searchInput').value.toLowerCase();
      const category = document.getElementById('categoryFilter').value;

      const filtered = allBooks.filter(buku => {
        const matchesSearch = 
          (buku.judul_buku && buku.judul_buku.toLowerCase().includes(search)) ||
          (buku.penerbit && buku.penerbit.toLowerCase().includes(search)) ||
          (buku.bahasa && buku.bahasa.toLowerCase().includes(search));
        
        const matchesCategory = !category || buku.kategori === category;

        return matchesSearch && matchesCategory;
      });

      renderBooks(filtered);
    }

    // Startup
    fetchCatalog();
  </script>
</body>
</html>

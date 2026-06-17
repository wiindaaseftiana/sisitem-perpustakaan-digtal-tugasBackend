<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Detail Buku || Sistem Perpustakaan Digital</title>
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

    .btn-primary {
      background: linear-gradient(135deg, #4A7FA7 0%, #1A3D63 100%);
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(26, 61, 99, 0.3);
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
        <a href="daftarBuku.php" class="text-[#1A3D63] border-b-2 border-[#1A3D63] pb-1">Katalog Buku</a>
        <a href="../riwayatTransaksi/riwayatTransaksi.php" class="text-gray-600 hover:text-[#1A3D63] transition">Riwayat Pinjam</a>
      </nav>

      <!-- Back button -->
      <div class="flex items-center space-x-4">
        <a href="daftarBuku.php" class="border-2 border-[#1A3D63] text-[#1A3D63] hover:bg-[#1A3D63] hover:text-white px-5 py-2 text-sm font-bold rounded-xl transition duration-300">
          <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="flex-grow max-w-5xl w-full mx-auto px-6 py-8 space-y-8">
    
    <!-- Loading State -->
    <div id="loadingState" class="text-center py-12">
      <p class="text-[#4A7FA7] font-semibold text-lg">Memuat detail buku...</p>
    </div>

    <!-- Detail Container -->
    <div id="detailContainer" class="card-premium rounded-3xl overflow-hidden hidden fade-in">
      <!-- Colored accent banner -->
      <div class="bg-gradient-to-r from-[#1A3D63] to-[#4A7FA7] p-8 text-white">
        <div class="flex items-center space-x-4">
          <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-md">
            <i class="fas fa-book-open text-xl"></i>
          </div>
          <div>
            <h2 class="text-2xl font-bold" id="headerJudul">Informasi Buku</h2>
            <p class="text-white/80" id="headerSub">Spesifikasi lengkap & deskripsi</p>
          </div>
        </div>
      </div>

      <div class="p-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Cover -->
          <div class="md:col-span-1 flex flex-col items-center">
            <div class="sticky top-24">
              <img id="bookCover" alt="Cover Buku" 
                   class="w-56 h-80 object-cover rounded-2xl shadow-xl border-4 border-white mb-4" 
                   src="https://placehold.co/300x400/e2e8f0/4a7fa7?text=Cover+Buku"
                   onerror="this.src='https://placehold.co/150x220?text=No+Image'" />
            </div>
          </div>

          <!-- Metadata & Details -->
          <div class="md:col-span-2 space-y-6">
            <div>
              <h1 class="text-3xl font-extrabold text-[#0A1931] mb-2" id="bookTitle">-</h1>
              <div class="inline-flex items-center space-x-2 bg-[#B3CFE5]/30 text-[#1A3D63] px-4 py-1.5 rounded-full text-xs font-semibold">
                <i class="fas fa-tag"></i>
                <span id="bookCategory" class="capitalize">-</span>
              </div>
            </div>

            <!-- Specs Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="bg-[#F6FAFD] rounded-xl p-4 border border-[#B3CFE5]/20 flex items-center space-x-3">
                <div class="w-10 h-10 bg-[#4A7FA7]/10 text-[#4A7FA7] rounded-lg flex items-center justify-center text-lg">
                  <i class="fas fa-file-alt"></i>
                </div>
                <div>
                  <div class="text-xs text-gray-500">Halaman</div>
                  <div class="font-bold text-sm text-[#0A1931]" id="bookPages">-</div>
                </div>
              </div>

              <div class="bg-[#F6FAFD] rounded-xl p-4 border border-[#B3CFE5]/20 flex items-center space-x-3">
                <div class="w-10 h-10 bg-green-500/10 text-green-600 rounded-lg flex items-center justify-center text-lg">
                  <i class="fas fa-building"></i>
                </div>
                <div>
                  <div class="text-xs text-gray-500">Penerbit</div>
                  <div class="font-bold text-sm text-[#0A1931]" id="bookPublisher">-</div>
                </div>
              </div>

              <div class="bg-[#F6FAFD] rounded-xl p-4 border border-[#B3CFE5]/20 flex items-center space-x-3">
                <div class="w-10 h-10 bg-purple-500/10 text-purple-600 rounded-lg flex items-center justify-center text-lg">
                  <i class="fas fa-language"></i>
                </div>
                <div>
                  <div class="text-xs text-gray-500">Bahasa</div>
                  <div class="font-bold text-sm text-[#0A1931]" id="bookLanguage">-</div>
                </div>
              </div>

              <div class="bg-[#F6FAFD] rounded-xl p-4 border border-[#B3CFE5]/20 flex items-center space-x-3">
                <div class="w-10 h-10 bg-amber-500/10 text-amber-600 rounded-lg flex items-center justify-center text-lg">
                  <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                  <div class="text-xs text-gray-500">Tahun Terbit</div>
                  <div class="font-bold text-sm text-[#0A1931]" id="bookYear">-</div>
                </div>
              </div>
            </div>

            <!-- Description -->
            <div class="bg-[#F6FAFD] rounded-xl p-6 border border-[#B3CFE5]/20">
              <h3 class="font-bold text-[#0A1931] mb-3 flex items-center text-sm uppercase tracking-wider">
                <i class="fas fa-align-left mr-2 text-[#4A7FA7]"></i>Sinopsis / Deskripsi
              </h3>
              <p class="text-gray-600 text-sm leading-relaxed text-justify" id="bookDesc">-</p>
            </div>

            <!-- Action buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-gray-100">
              <a href="daftarBuku.php" class="flex-1 text-center border-2 border-[#1A3D63] text-[#1A3D63] hover:bg-[#1A3D63] hover:text-white py-3 rounded-xl font-bold transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Katalog
              </a>
              <a id="reservasiLink" href="#" class="flex-1 text-center btn-primary text-white py-3 rounded-xl font-bold transition duration-300">
                <i class="fas fa-bookmark mr-2"></i>Pinjam / Sewa Buku
              </a>
            </div>

          </div>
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
    const urlParams = new URLSearchParams(window.location.search);
    const bookId = urlParams.get('id');

    if (!bookId) {
      document.getElementById('loadingState').innerHTML = '<p class="text-red-500 font-bold">ID buku tidak ditemukan.</p>';
    } else {
      loadBookDetails(bookId);
    }

    async function loadBookDetails(id) {
      const container = document.getElementById('detailContainer');
      const loader = document.getElementById('loadingState');

      try {
        const response = await fetch(`http://localhost:5000/api/books/${id}`, {
          method: 'GET',
          headers: {
            'Authorization': 'Bearer ' + token
          }
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
          const buku = result.data;
          
          document.getElementById('headerJudul').textContent = buku.judul_buku;
          document.getElementById('headerSub').textContent = `Spesifikasi lengkap & deskripsi buku ${buku.judul_buku}`;
          document.getElementById('bookTitle').textContent = buku.judul_buku;
          document.getElementById('bookCategory').textContent = buku.kategori;
          document.getElementById('bookPages').textContent = buku.halaman ? `${buku.halaman} halaman` : 'Tidak tersedia';
          document.getElementById('bookPublisher').textContent = buku.penerbit || 'Tidak tersedia';
          document.getElementById('bookLanguage').textContent = buku.bahasa || 'Tidak tersedia';
          document.getElementById('bookYear').textContent = buku.tahun_terbit || 'Tidak tersedia';
          document.getElementById('bookDesc').innerHTML = (buku.deskripsi || 'Tidak ada deskripsi.').replace(/\n/g, '<br>');

          let coverPath = buku.cover_url;
          if (coverPath) {
            coverPath = '../../assets/' + coverPath;
          } else {
            coverPath = 'https://placehold.co/300x400/e2e8f0/4a7fa7?text=Cover+Buku';
          }
          document.getElementById('bookCover').src = coverPath;
          document.getElementById('reservasiLink').href = `reservasi.php?id=${buku.id_buku}`;

          loader.classList.add('hidden');
          container.classList.remove('hidden');
        } else {
          loader.innerHTML = `<p class="text-red-500 font-bold">Gagal mengambil detail buku: ${result.message}</p>`;
        }
      } catch (err) {
        console.error(err);
        loader.innerHTML = '<p class="text-red-500 font-bold">Gagal terhubung ke server API.</p>';
      }
    }
  </script>
</body>
</html>
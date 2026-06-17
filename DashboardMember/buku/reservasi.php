<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Pinjam Buku || Sistem Perpustakaan Digital</title>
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
        <button id="btnNavbarKembali" class="border-2 border-[#1A3D63] text-[#1A3D63] hover:bg-[#1A3D63] hover:text-white px-5 py-2 text-sm font-bold rounded-xl transition duration-300">
          <i class="fas fa-arrow-left mr-2"></i>Kembali
        </button>
      </div>
    </div>
  </header>

  <!-- Main Content Form -->
  <main class="flex-grow max-w-lg w-full mx-auto px-6 py-12">
    
    <div class="card-premium rounded-3xl overflow-hidden fade-in">
      <!-- Accent Banner -->
      <div class="bg-gradient-to-r from-[#1A3D63] to-[#4A7FA7] p-8 text-white text-center">
        <div class="inline-flex w-14 h-14 bg-white/20 rounded-full items-center justify-center mb-3">
          <i class="fas fa-calendar-check text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold">Formulir Peminjaman</h2>
        <p class="text-white/80 text-sm">Tentukan durasi masa pinjam buku Anda</p>
      </div>

      <!-- Form Body -->
      <form id="reservasiForm" class="p-8 space-y-6">
        
        <!-- Tanggal Pinjam -->
        <div class="space-y-2">
          <label for="tanggal_pinjam" class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Tanggal Pinjam</label>
          <div class="relative">
            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required 
                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#4A7FA7] transition bg-white" />
          </div>
        </div>

        <!-- Tanggal Kembali -->
        <div class="space-y-2">
          <label for="tanggal_kembali" class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Tanggal Kembali</label>
          <div class="relative">
            <input type="date" id="tanggal_kembali" name="tanggal_kembali" required 
                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#4A7FA7] transition bg-white" />
          </div>
        </div>

        <!-- Status (Read Only) -->
        <div class="space-y-2">
          <label for="status" class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Status Default</label>
          <input type="text" id="status" name="status" value="dipinjam" readonly 
                 class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 text-gray-400 capitalize cursor-not-allowed font-semibold" />
        </div>

        <!-- Action Buttons -->
        <div class="flex space-x-4 pt-4">
          <button type="button" id="btnFormKembali" class="flex-1 border-2 border-[#1A3D63] text-[#1A3D63] hover:bg-[#1A3D63] hover:text-white py-3.5 rounded-xl font-bold transition duration-300">
            Batal
          </button>
          <button type="submit" class="flex-1 btn-primary text-white py-3.5 rounded-xl font-bold transition duration-300">
            Konfirmasi Pinjam
          </button>
        </div>

      </form>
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
    const id_buku = parseInt(urlParams.get('id'));

    if (!id_buku || isNaN(id_buku)) {
      alert('ID buku tidak valid.');
      window.location.href = 'daftarBuku.php';
    }

    // Set today's date as min value for tanggal_pinjam
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_pinjam').min = today;
    document.getElementById('tanggal_pinjam').value = today;

    // Back handlers
    const goBack = () => { window.location.href = `detailBuku.php?id=${id_buku}`; };
    document.getElementById('btnNavbarKembali').addEventListener('click', goBack);
    document.getElementById('btnFormKembali').addEventListener('click', goBack);

    // Form submission
    document.getElementById('reservasiForm').addEventListener('submit', async (e) => {
      e.preventDefault();

      const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
      const tanggalKembali = document.getElementById('tanggal_kembali').value;
      const status = document.getElementById('status').value;

      if (!tanggalPinjam || !tanggalKembali) {
        alert('Kedua tanggal wajib diisi.');
        return;
      }

      const startDate = new Date(tanggalPinjam);
      const endDate = new Date(tanggalKembali);

      if (endDate < startDate) {
        alert('Tanggal kembali tidak boleh sebelum tanggal pinjam.');
        return;
      }

      const durasi = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));

      try {
        const response = await fetch('http://localhost:5000/api/peminjaman', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token
          },
          body: JSON.stringify({
            id_buku: id_buku,
            tanggal_pinjam: tanggalPinjam,
            tanggal_kembali: tanggalKembali,
            status: status,
            durasi: durasi
          })
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
          alert(`Berhasil meminjam buku. Durasi peminjaman: ${durasi} hari.`);
          window.location.href = '../riwayatTransaksi/riwayatTransaksi.php';
        } else {
          alert('Gagal meminjam buku: ' + result.message);
        }
      } catch (err) {
        console.error(err);
        alert('Gagal terhubung ke server API.');
      }
    });
  </script>
</body>
</html>

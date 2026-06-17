<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Riwayat Pinjam || Sistem Perpustakaan Digital</title>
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
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(10, 25, 49, 0.1);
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
        <a href="../buku/daftarBuku.php" class="text-gray-600 hover:text-[#1A3D63] transition">Katalog Buku</a>
        <a href="#" class="text-[#1A3D63] border-b-2 border-[#1A3D63] pb-1">Riwayat Pinjam</a>
      </nav>

      <!-- Back button -->
      <div class="flex items-center space-x-4">
        <a href="../dashboardMember.php" class="border-2 border-[#1A3D63] text-[#1A3D63] hover:bg-[#1A3D63] hover:text-white px-5 py-2 text-sm font-bold rounded-xl transition duration-300">
          <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
      </div>
    </div>
  </header>

  <!-- Main History Content -->
  <main class="flex-grow max-w-6xl w-full mx-auto px-6 py-8 space-y-8">
    
    <!-- Title Section -->
    <div class="text-center space-y-3 fade-in">
      <h1 class="text-4xl font-extrabold tracking-tight text-gradient">Riwayat Transaksi Peminjaman</h1>
      <p class="text-gray-500 max-w-xl mx-auto text-base">
        Pantau status buku yang sedang Anda sewa, tanggal pengembalian, dan riwayat yang telah selesai.
      </p>
    </div>

    <!-- Filter Buttons -->
    <div class="flex flex-wrap items-center justify-between gap-4 fade-in" style="animation-delay: 0.1s;">
      <div class="flex items-center space-x-2 bg-white p-1.5 rounded-xl border border-gray-200">
        <button onclick="filterStatus('all')" id="tab-all" class="px-4 py-2 text-xs font-bold rounded-lg transition bg-[#1A3D63] text-white">
          Semua
        </button>
        <button onclick="filterStatus('dipinjam')" id="tab-dipinjam" class="px-4 py-2 text-xs font-bold rounded-lg text-gray-500 hover:text-[#0A1931] transition">
          Sedang Dipinjam
        </button>
        <button onclick="filterStatus('dikembalikan')" id="tab-dikembalikan" class="px-4 py-2 text-xs font-bold rounded-lg text-gray-500 hover:text-[#0A1931] transition">
          Sudah Dikembalikan
        </button>
      </div>

      <div class="text-xs text-gray-500">
        Total: <span id="transCount" class="font-bold text-[#0A1931]">0</span> Transaksi
      </div>
    </div>

    <!-- History Card/Table Area -->
    <div class="card-premium rounded-3xl overflow-hidden fade-in" style="animation-delay: 0.2s;">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-[#0A1931] text-white text-xs uppercase tracking-wider">
              <th class="py-4 px-6 font-semibold">No</th>
              <th class="py-4 px-6 font-semibold">ID Transaksi</th>
              <th class="py-4 px-6 font-semibold">Buku</th>
              <th class="py-4 px-6 font-semibold">Tgl Pinjam</th>
              <th class="py-4 px-6 font-semibold">Batas Kembali</th>
              <th class="py-4 px-6 font-semibold">Tgl Dikembalikan</th>
              <th class="py-4 px-6 font-semibold text-center">Status</th>
            </tr>
          </thead>
          <tbody id="transactionBody" class="divide-y divide-gray-100 text-sm">
            <tr>
              <td colspan="7" class="text-center py-12 text-gray-500 font-medium">
                Memuat riwayat transaksi...
              </td>
            </tr>
          </tbody>
        </table>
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
    let allTransactions = [];
    let currentFilter = 'all';

    async function loadTransactions() {
      const tbody = document.getElementById('transactionBody');

      try {
        const response = await fetch('http://localhost:5000/api/reports', {
          method: 'GET',
          headers: {
            'Authorization': 'Bearer ' + token
          }
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
          allTransactions = result.data;
          renderTransactions(allTransactions);
        } else {
          tbody.innerHTML = `<tr><td colspan="7" class="text-center py-12 text-red-500 font-bold">Gagal memuat transaksi: ${result.message}</td></tr>`;
        }
      } catch (err) {
        console.error(err);
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-12 text-red-500 font-bold">Gagal terhubung ke server API.</td></tr>';
      }
    }

    function renderTransactions(list) {
      const tbody = document.getElementById('transactionBody');
      document.getElementById('transCount').textContent = list.length;

      if (list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center py-12 text-gray-400">Tidak ada riwayat transaksi peminjaman ditemukan.</td></tr>`;
        return;
      }

      tbody.innerHTML = '';
      list.forEach((row, index) => {
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-gray-50/50 transition duration-150';

        const formatDate = (dateStr) => {
          if (!dateStr) return '-';
          return dateStr.slice(0, 10);
        };

        let coverPath = row.cover_url;
        if (coverPath) {
          coverPath = '../../assets/' + coverPath;
        } else {
          coverPath = 'https://placehold.co/150x220?text=No+Image';
        }

        const isReturned = row.status === 'dikembalikan';
        const badgeClass = isReturned 
          ? 'bg-emerald-100 text-emerald-800 border-emerald-200' 
          : 'bg-amber-100 text-amber-800 border-amber-200';

        tr.innerHTML = `
          <td class="py-4 px-6 font-bold text-gray-400">${index + 1}</td>
          <td class="py-4 px-6 font-mono text-xs text-gray-500">${row.id_transaksi}</td>
          <td class="py-4 px-6">
            <div class="flex items-center space-x-3">
              <img src="${coverPath}" alt="Cover" class="w-8 h-12 object-cover rounded shadow-sm border border-gray-100" onerror="this.src='https://placehold.co/150x220?text=No+Image'" />
              <div>
                <span class="font-bold text-[#0A1931] line-clamp-1">${row.judul_buku}</span>
                <span class="text-xs text-gray-400 capitalize">${row.kategori || 'Buku'}</span>
              </div>
            </div>
          </td>
          <td class="py-4 px-6 font-medium">${formatDate(row.tanggal_pinjam)}</td>
          <td class="py-4 px-6 font-medium text-gray-600">${formatDate(row.tanggal_kembali)}</td>
          <td class="py-4 px-6 font-medium text-gray-600">${formatDate(row.tanggal_dikembalikan)}</td>
          <td class="py-4 px-6 text-center">
            <span class="px-3 py-1 rounded-full text-xs font-bold border ${badgeClass} uppercase">
              ${row.status || '-'}
            </span>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    function filterStatus(status) {
      currentFilter = status;
      
      // Update tab styles
      const tabs = ['all', 'dipinjam', 'dikembalikan'];
      tabs.forEach(t => {
        const btn = document.getElementById('tab-' + t);
        if (t === status) {
          btn.className = 'px-4 py-2 text-xs font-bold rounded-lg transition bg-[#1A3D63] text-white';
        } else {
          btn.className = 'px-4 py-2 text-xs font-bold rounded-lg text-gray-500 hover:text-[#0A1931] transition';
        }
      });

      // Filter data
      if (status === 'all') {
        renderTransactions(allTransactions);
      } else {
        const filtered = allTransactions.filter(item => item.status === status);
        renderTransactions(filtered);
      }
    }

    // Startup
    loadTransactions().then(() => {
      const urlParams = new URLSearchParams(window.location.search);
      const statusParam = urlParams.get('status');
      if (statusParam && ['all', 'dipinjam', 'dikembalikan'].includes(statusParam)) {
        filterStatus(statusParam);
      }
    });
  </script>
</body>
</html>

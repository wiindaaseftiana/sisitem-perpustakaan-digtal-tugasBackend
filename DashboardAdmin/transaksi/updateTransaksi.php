<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Data Transaksi || Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    
    .glow {
      box-shadow: 0 0 20px rgba(74, 127, 167, 0.3);
    }
    
    .form-card {
      background: linear-gradient(135deg, #F6FAFD 0%, #E8F1F9 100%);
      border-radius: 1.5rem;
      border: 1px solid #B3CFE5;
    }
    
    .form-header {
      background: linear-gradient(135deg, #4A7FA7 0%, #1A3D63 100%);
      color: white;
      border-radius: 1.5rem 1.5rem 0 0;
    }
    
    .form-input {
      border: 2px solid #B3CFE5;
      border-radius: 0.75rem;
      background: white;
      transition: all 0.3s ease;
    }
    
    .form-input:focus {
      border-color: #4A7FA7;
      box-shadow: 0 0 0 3px rgba(74, 127, 167, 0.1);
      transform: translateY(-1px);
    }
    
    .btn-primary-custom {
      background: linear-gradient(135deg, #4A7FA7 0%, #1A3D63 100%);
      border: none;
      border-radius: 0.75rem;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(74, 127, 167, 0.3);
      background: linear-gradient(135deg, #1A3D63 0%, #0A1931 100%);
    }
    
    .btn-secondary-custom {
      background: linear-gradient(135deg, #D1CFC9 0%, #B3CFE5 100%);
      border: 2px solid #4A7FA7;
      color: #0A1931;
      border-radius: 0.75rem;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .btn-secondary-custom:hover {
      background: linear-gradient(135deg, #B3CFE5 0%, #4A7FA7 100%);
      transform: translateY(-2px);
    }
    
    .status-badge {
      display: inline-flex;
      align-items: center;
      padding: 0.5rem 1rem;
      border-radius: 2rem;
      font-weight: 600;
      font-size: 0.875rem;
    }
    
    .status-dipinjam {
      background: linear-gradient(135deg, #FEF3C7, #F59E0B);
      color: #92400E;
    }
    
    .status-dikembalikan {
      background: linear-gradient(135deg, #D1FAE5, #10B981);
      color: #065F46;
    }

    .status-terlambat {
      background: linear-gradient(135deg, #FECACA, #EF4444);
      color: #991B1B;
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#F6FAFD] to-[#E8F1F9]">
  <script>
    const token = localStorage.getItem('token');
    const user = JSON.parse(localStorage.getItem('user'));
    
    if (!token || !user || user.role !== 'admin') {
      alert('Akses ditolak: Silakan login.');
      window.location.href = '../../login.html';
    }

    // Parse Transaction ID from query param
    const urlParams = new URLSearchParams(window.location.search);
    const idTransaksi = urlParams.get('idTransaksi');
    if (!idTransaksi) {
      alert('ID transaksi tidak ditemukan.');
      window.location.href = 'transaksi.php';
    }
  </script>

  <!-- Navigation -->
  <nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex items-center space-x-4">
          <img src="../../assets/logo.png" alt="Logo" class="h-10 w-auto">
        </div>
        
        <div class="flex items-center space-x-6">
          <a href="../dashboardAdmin.php" class="text-[#0A1931] hover:text-[#4A7FA7] transition-colors duration-200 font-medium flex items-center space-x-2">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
          </a>
          <a href="transaksi.php" class="bg-[#4A7FA7] text-white px-4 py-2 rounded-lg font-medium flex items-center space-x-2 hover:bg-[#1A3D63] transition-colors duration-200">
            <i class="fas fa-exchange-alt"></i>
            <span>Kembali ke Transaksi</span>
          </a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="text-center mb-8 fade-in">
      <div class="inline-flex items-center space-x-4 bg-white rounded-2xl px-6 py-4 shadow-lg mb-4">
        <div class="w-12 h-12 bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] rounded-xl flex items-center justify-center">
          <i class="fas fa-edit text-white text-xl"></i>
        </div>
        <div class="text-left">
          <h1 class="text-2xl font-bold text-[#0A1931]">Edit Data Transaksi</h1>
          <p class="text-[#4A7FA7]">Memperbarui informasi transaksi peminjaman buku</p>
        </div>
      </div>
      
      <!-- Transaction Info Cards -->
      <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 fade-in" style="animation-delay: 0.1s;">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
          <div class="flex flex-col items-center">
            <div class="w-10 h-10 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center mb-2">
              <i class="fas fa-hashtag text-[#4A7FA7]"></i>
            </div>
            <span class="text-sm text-gray-600">ID Transaksi</span>
            <span class="font-bold text-[#0A1931]" id="topIdTransaksi">-</span>
          </div>
          <div class="flex flex-col items-center">
            <div class="w-10 h-10 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center mb-2">
              <i class="fas fa-book text-[#4A7FA7]"></i>
            </div>
            <span class="text-sm text-gray-600">Judul Buku</span>
            <span class="font-bold text-[#0A1931] truncate max-w-xs" id="topJudulBuku">-</span>
          </div>
          <div class="flex flex-col items-center">
            <div class="w-10 h-10 bg-[#4A7FA7]/10 rounded-lg flex items-center justify-center mb-2">
              <i class="fas fa-info-circle text-[#4A7FA7]"></i>
            </div>
            <span class="text-sm text-gray-600">Status Saat Ini</span>
            <span id="topStatusBadge" class="status-badge">-</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Form Card -->
    <div class="form-card shadow-2xl overflow-hidden fade-in" style="animation-delay: 0.2s;">
      <!-- Form Header -->
      <div class="form-header px-8 py-6">
        <div class="flex items-center space-x-4">
          <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
            <i class="fas fa-exchange-alt text-white text-xl"></i>
          </div>
          <div>
            <h2 class="text-2xl font-bold">Form Edit Transaksi</h2>
            <p class="text-white/80">Perbarui data transaksi peminjaman buku</p>
          </div>
        </div>
      </div>

      <!-- Form Content -->
      <form id="editTransaksiForm" class="p-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Left Column -->
          <div class="space-y-6">
            <div class="hover-lift">
              <label for="id_user" class="block text-sm font-semibold text-[#0A1931] mb-2 flex items-center space-x-2">
                <i class="fas fa-user text-[#4A7FA7]"></i>
                <span>ID User</span>
              </label>
              <input type="number" name="id_user" id="id_user" 
                     class="form-input w-full px-4 py-3 focus:outline-none" 
                     required />
            </div>

            <div class="hover-lift">
              <label for="id_buku" class="block text-sm font-semibold text-[#0A1931] mb-2 flex items-center space-x-2">
                <i class="fas fa-barcode text-[#4A7FA7]"></i>
                <span>ID Buku</span>
              </label>
              <input type="number" name="id_buku" id="id_buku" 
                     class="form-input w-full px-4 py-3 focus:outline-none" 
                     required />
            </div>

            <div class="hover-lift">
              <label for="judul_buku" class="block text-sm font-semibold text-[#0A1931] mb-2 flex items-center space-x-2">
                <i class="fas fa-book-open text-[#4A7FA7]"></i>
                <span>Judul Buku</span>
              </label>
              <input type="text" name="judul_buku" id="judul_buku" 
                     class="form-input w-full px-4 py-3 focus:outline-none" 
                     required />
            </div>
          </div>

          <!-- Right Column -->
          <div class="space-y-6">
            <div class="hover-lift">
              <label for="tanggal_pinjam" class="block text-sm font-semibold text-[#0A1931] mb-2 flex items-center space-x-2">
                <i class="fas fa-calendar-plus text-[#4A7FA7]"></i>
                <span>Tanggal Pinjam</span>
              </label>
              <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" 
                     class="form-input w-full px-4 py-3 focus:outline-none" 
                     required />
            </div>

            <div class="hover-lift">
              <label for="tanggal_kembali" class="block text-sm font-semibold text-[#0A1931] mb-2 flex items-center space-x-2">
                <i class="fas fa-calendar-check text-[#4A7FA7]"></i>
                <span>Tanggal Kembali</span>
              </label>
              <input type="date" name="tanggal_kembali" id="tanggal_kembali" 
                     class="form-input w-full px-4 py-3 focus:outline-none" 
                     required />
            </div>

            <div class="hover-lift">
              <label for="tanggal_dikembalikan" class="block text-sm font-semibold text-[#0A1931] mb-2 flex items-center space-x-2">
                <i class="fas fa-calendar-minus text-[#4A7FA7]"></i>
                <span>Tanggal Dikembalikan</span>
              </label>
              <input type="date" name="tanggal_dikembalikan" id="tanggal_dikembalikan" 
                     class="form-input w-full px-4 py-3 focus:outline-none" />
            </div>

            <div class="hover-lift">
              <label for="status" class="block text-sm font-semibold text-[#0A1931] mb-2 flex items-center space-x-2">
                <i class="fas fa-tag text-[#4A7FA7]"></i>
                <span>Status</span>
              </label>
              <select name="status" id="status" class="form-input w-full px-4 py-3 focus:outline-none" required>
                <option value="dipinjam">Dipinjam</option>
                <option value="dikembalikan">Dikembalikan</option>
                <option value="terlambat">Terlambat</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6 mt-12 pt-8 border-t border-[#B3CFE5]">
          <button type="submit" 
                  class="btn-primary-custom px-8 py-3 text-white font-semibold flex items-center space-x-3 hover-lift">
            <i class="fas fa-save"></i>
            <span>Update Transaksi</span>
          </button>
          
          <a href="transaksi.php" 
             class="btn-secondary-custom px-8 py-3 font-semibold flex items-center space-x-3 hover-lift">
            <i class="fas fa-times"></i>
            <span>Batal</span>
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-gradient-to-r from-[#B3CFE5] to-[#4A7FA7] text-[#0A1931] mt-12 py-6 border-t-4 border-[#1A3D63]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center font-semibold">
      Created by <strong>Windas'r</strong> &copy; 2025
    </div>
  </footer>

  <script>
    // Format ISO Date to YYYY-MM-DD
    function toInputDate(isoStr) {
      if (!isoStr) return '';
      return isoStr.split('T')[0];
    }

    // Load data from REST API
    async function loadTransactionDetail() {
      try {
        const response = await fetch(`http://localhost:5000/api/reports?id_transaksi=${idTransaksi}`, {
          method: 'GET',
          headers: {
            'Authorization': 'Bearer ' + token
          }
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
          const trans = result.data;

          // Set top widgets
          document.getElementById('topIdTransaksi').textContent = trans.id_transaksi;
          document.getElementById('topJudulBuku').textContent = trans.judul_buku || '-';
          
          const badge = document.getElementById('topStatusBadge');
          badge.textContent = trans.status;
          badge.className = 'status-badge';
          const st = trans.status.toLowerCase();
          if (st === 'dikembalikan') badge.classList.add('status-dikembalikan');
          else if (st === 'terlambat') badge.classList.add('status-terlambat');
          else badge.classList.add('status-dipinjam');

          // Prepopulate inputs
          document.getElementById('id_user').value = trans.id_user;
          document.getElementById('id_buku').value = trans.id_buku;
          document.getElementById('judul_buku').value = trans.judul_buku || '';
          document.getElementById('tanggal_pinjam').value = toInputDate(trans.tanggal_pinjam);
          document.getElementById('tanggal_kembali').value = toInputDate(trans.tanggal_kembali);
          document.getElementById('tanggal_dikembalikan').value = toInputDate(trans.tanggal_dikembalikan);

          // Pre-select status dropdown
          const statusSelect = document.getElementById('status');
          for (let i = 0; i < statusSelect.options.length; i++) {
            if (statusSelect.options[i].value === st) {
              statusSelect.options[i].selected = true;
              break;
            }
          }
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat detail transaksi: ' + result.message
          }).then(() => {
            window.location.href = 'transaksi.php';
          });
        }
      } catch (err) {
        Swal.fire({
          icon: 'error',
          title: 'Error Server',
          text: 'Gagal terhubung ke REST API Server.'
        });
        console.error('Fetch transaction error:', err);
      }
    }

    // Handle submit
    document.getElementById('editTransaksiForm').addEventListener('submit', async (e) => {
      e.preventDefault();

      const id_user = parseInt(document.getElementById('id_user').value);
      const id_buku = parseInt(document.getElementById('id_buku').value);
      const judul_buku = document.getElementById('judul_buku').value.trim();
      const tanggal_pinjam = document.getElementById('tanggal_pinjam').value;
      const tanggal_kembali = document.getElementById('tanggal_kembali').value;
      const tanggal_dikembalikan = document.getElementById('tanggal_dikembalikan').value || null;
      const status = document.getElementById('status').value;

      Swal.fire({
        title: 'Menyimpan perubahan...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });

      try {
        const response = await fetch(`http://localhost:5000/api/reports/${idTransaksi}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token
          },
          body: JSON.stringify({
            id_user,
            id_buku,
            judul_buku,
            tanggal_pinjam,
            tanggal_kembali,
            tanggal_dikembalikan,
            status
          })
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data transaksi berhasil diupdate!',
            confirmButtonColor: '#4A7FA7'
          }).then(() => {
            window.location.href = 'transaksi.php';
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: result.message || 'Gagal memperbarui transaksi.'
          });
        }
      } catch (err) {
        Swal.fire({
          icon: 'error',
          title: 'Error Server',
          text: 'Gagal terhubung ke REST API Server.'
        });
        console.error('Update transaction submit error:', err);
      }
    });

    // Start fetching
    loadTransactionDetail();
  </script>
</body>
</html>
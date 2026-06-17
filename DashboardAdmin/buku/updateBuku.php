<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Data Buku || Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    @keyframes fadeInUp {
      from { 
        opacity: 0; 
        transform: translateY(30px); 
      }
      to { 
        opacity: 1; 
        transform: translateY(0); 
      }
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    @keyframes shimmer {
      0% { background-position: -1000px 0; }
      100% { background-position: 1000px 0; }
    }
    
    .animate-fade-in-up {
      animation: fadeInUp 0.8s ease-out;
    }
    
    .animate-float {
      animation: float 6s ease-in-out infinite;
    }
    
    .glass-effect {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.18);
    }
    
    .gradient-bg {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .premium-card {
      background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
      border-radius: 24px;
      box-shadow: 
        0 25px 50px -12px rgba(0, 0, 0, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.5);
    }
    
    .premium-header {
      background: linear-gradient(135deg, #4A7FA7 0%, #1A3D63 50%, #0A1931 100%);
      position: relative;
      overflow: hidden;
    }
    
    .premium-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
      animation: shimmer 3s infinite linear;
    }
    
    .form-input-group {
      position: relative;
      margin-bottom: 2rem;
    }
    
    .form-input {
      width: 100%;
      padding: 1rem 1rem 1rem 3.5rem;
      border: 2px solid #E2E8F0;
      border-radius: 16px;
      background: white;
      font-size: 1rem;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    .form-input:focus {
      outline: none;
      border-color: #4A7FA7;
      box-shadow: 
        0 0 0 4px rgba(74, 127, 167, 0.1),
        0 10px 15px -3px rgba(0, 0, 0, 0.1);
      transform: translateY(-2px);
    }
    
    .form-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #4A7FA7;
      z-index: 10;
      transition: all 0.3s ease;
    }
    
    .form-input:focus + .form-icon {
      color: #1A3D63;
      transform: translateY(-50%) scale(1.1);
    }
    
    .btn-premium {
      background: linear-gradient(135deg, #4A7FA7 0%, #1A3D63 100%);
      border: none;
      border-radius: 16px;
      padding: 1rem 2.5rem;
      color: white;
      font-weight: 600;
      font-size: 1.1rem;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 10px 20px rgba(74, 127, 167, 0.3);
      position: relative;
      overflow: hidden;
    }
    
    .btn-premium::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }
    
    .btn-premium:hover::before {
      left: 100%;
    }
    
    .btn-premium:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 40px rgba(74, 127, 167, 0.4);
      background: linear-gradient(135deg, #1A3D63 0%, #0A1931 100%);
    }
    
    .btn-outline-premium {
      border: 2px solid #4A7FA7;
      background: transparent;
      color: #4A7FA7;
      border-radius: 16px;
      padding: 1rem 2.5rem;
      font-weight: 600;
      font-size: 1.1rem;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .btn-outline-premium:hover {
      background: #4A7FA7;
      color: white;
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(74, 127, 167, 0.3);
    }
    
    .file-upload {
      border: 2px dashed #B3CFE5;
      border-radius: 16px;
      padding: 2rem;
      text-align: center;
      transition: all 0.3s ease;
      background: linear-gradient(135deg, #F6FAFD 0%, #E8F1F9 100%);
    }
    
    .file-upload:hover {
      border-color: #4A7FA7;
      background: linear-gradient(135deg, #E8F1F9 0%, #DBEAFE 100%);
    }
    
    .file-upload.dragover {
      border-color: #4A7FA7;
      background: linear-gradient(135deg, #DBEAFE 0%, #B3CFE5 100%);
    }
    
    .nav-blur {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .gradient-text {
      background: linear-gradient(135deg, #4A7FA7, #1A3D63);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .textarea-custom {
      min-height: 150px;
      resize: vertical;
      padding: 1rem;
      border: 2px solid #E2E8F0;
      border-radius: 16px;
      background: white;
      transition: all 0.3s ease;
    }
    
    .textarea-custom:focus {
      outline: none;
      border-color: #4A7FA7;
      box-shadow: 0 0 0 4px rgba(74, 127, 167, 0.1);
    }
    
    .current-cover {
      border: 3px solid #4A7FA7;
      border-radius: 16px;
      padding: 1rem;
      background: linear-gradient(135deg, #F6FAFD 0%, #E8F1F9 100%);
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#F6FAFD] via-[#E8F1F9] to-[#B3CFE5]">
  <script>
    const token = localStorage.getItem('token');
    const user = JSON.parse(localStorage.getItem('user'));
    
    if (!token || !user || user.role !== 'admin') {
      alert('Akses ditolak. Silakan login.');
      window.location.href = '../../login.html';
    }

    // Get idReview from URL params
    const urlParams = new URLSearchParams(window.location.search);
    const bookId = urlParams.get('idReview');
    if (!bookId) {
      alert('ID buku tidak ditentukan.');
      window.location.href = 'daftarBuku.php';
    }
  </script>

  <!-- Animated Background Elements -->
  <div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="absolute -top-40 -right-40 w-80 h-80 bg-[#4A7FA7] rounded-full opacity-10 animate-float"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-[#1A3D63] rounded-full opacity-10 animate-float" style="animation-delay: 2s;"></div>
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-[#0A1931] rounded-full opacity-5 animate-float" style="animation-delay: 4s;"></div>
  </div>

  <!-- Navigation -->
  <nav class="nav-blur sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-20">
        <div class="flex items-center space-x-4">
          <div class="glass-effect rounded-2xl p-3">
            <img src="../../assets/logo.png" alt="Logo" class="h-12 w-auto">
          </div>
        </div>
        
        <div class="flex items-center space-x-6">
          <a href="../dashboardAdmin.php" class="group flex items-center space-x-3 px-4 py-3 rounded-2xl text-[#0A1931] hover:bg-white/50 transition-all duration-300">
            <div class="w-10 h-10 bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] rounded-xl flex items-center justify-center">
              <i class="fas fa-tachometer-alt text-white text-sm"></i>
            </div>
            <span class="font-semibold">Dashboard</span>
          </a>
          <a href="daftarBuku.php" class="group flex items-center space-x-3 px-6 py-3 rounded-2xl bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] text-white hover:shadow-xl transition-all duration-300 transform hover:scale-105">
            <i class="fas fa-arrow-left"></i>
            <span class="font-semibold">Kembali ke Daftar Buku</span>
          </a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section -->
    <div class="text-center mb-12 animate-fade-in-up">
      <div class="inline-flex flex-col items-center space-y-6">
        <div class="glass-effect rounded-3xl px-8 py-6 shadow-2xl">
          <div class="flex items-center space-x-6">
            <div class="w-16 h-16 bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] rounded-2xl flex items-center justify-center shadow-lg">
              <i class="fas fa-edit text-white text-2xl"></i>
            </div>
            <div class="text-left">
              <h1 class="text-4xl font-bold text-[#0A1931] mb-2">Edit Data Buku</h1>
              <p class="text-lg text-[#4A7FA7] font-medium">Perbarui informasi buku dalam koleksi perpustakaan digital</p>
            </div>
          </div>
        </div>
        
        <!-- Book Info Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 w-full max-w-4xl">
          <div class="premium-card p-6 text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] rounded-2xl flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-hashtag text-white"></i>
            </div>
            <div class="text-sm text-gray-600 mb-1">ID Buku</div>
            <div class="font-bold text-[#0A1931] text-lg" id="topBookId">-</div>
          </div>
          
          <div class="premium-card p-6 text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] rounded-2xl flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-book text-white"></i>
            </div>
            <div class="text-sm text-gray-600 mb-1">Judul Buku</div>
            <div class="font-bold text-[#0A1931] text-sm truncate" id="topTitle">-</div>
          </div>
          
          <div class="premium-card p-6 text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] rounded-2xl flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-tag text-white"></i>
            </div>
            <div class="text-sm text-gray-600 mb-1">Kategori</div>
            <div class="font-bold text-[#0A1931] text-sm" id="topCategory">-</div>
          </div>
          
          <div class="premium-card p-6 text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-info-circle text-white"></i>
            </div>
            <div class="text-sm text-gray-600 mb-1">Detail Lengkap</div>
            <div class="font-bold text-purple-600 text-sm">Terintegrasi API</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Form Section -->
    <div class="premium-card shadow-2xl overflow-hidden animate-fade-in-up" style="animation-delay: 0.2s;">
      <!-- Form Header -->
      <div class="premium-header px-8 py-8 relative">
        <div class="flex items-center space-x-6 relative z-10">
          <div class="w-16 h-16 glass-effect rounded-2xl flex items-center justify-center">
            <i class="fas fa-book-open text-white text-2xl"></i>
          </div>
          <div>
            <h2 class="text-3xl font-bold text-white mb-2">Form Edit Buku</h2>
            <p class="text-white/80 text-lg">Perbarui informasi buku sesuai kebutuhan</p>
          </div>
        </div>
      </div>

      <!-- Form Content -->
      <form id="editBukuForm" class="p-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Left Column - Cover & Basic Info -->
          <div class="space-y-2">
            <h3 class="text-xl font-bold text-[#0A1931] mb-6 flex items-center space-x-3">
              <div class="w-8 h-8 bg-[#4A7FA7] rounded-lg flex items-center justify-center">
                <i class="fas fa-image text-white text-sm"></i>
              </div>
              <span>Cover & Informasi Dasar</span>
            </h3>
            
            <!-- Current Cover -->
            <div class="current-cover text-center mb-6">
              <label class="block text-sm font-semibold text-[#0A1931] mb-3">Cover Saat Ini</label>
              <img id="currentCoverImg" src="" 
                   alt="Cover Buku" 
                   class="w-48 h-64 object-cover rounded-lg mx-auto shadow-lg"
                   onerror="this.src='https://placehold.co/150x220?text=No+Image'"/>
              <p class="text-xs text-gray-600 mt-2">Cover buku saat ini</p>
            </div>

            <!-- File Upload -->
            <div class="file-upload group cursor-pointer mb-6" id="fileUploadArea">
              <input type="file" id="coverFileInput" 
                     class="hidden" accept=".jpg,.jpeg,.png">
              <div class="flex flex-col items-center justify-center space-y-4">
                <div class="w-16 h-16 bg-gradient-to-r from-[#4A7FA7] to-[#1A3D63] rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fas fa-sync-alt text-white text-2xl"></i>
                </div>
                <div>
                  <p class="font-semibold text-[#0A1931] mb-1">Update Cover Buku</p>
                  <p class="text-sm text-gray-600">Format: JPG, JPEG, PNG (Opsional)</p>
                </div>
                <div class="text-xs text-[#4A7FA7] font-medium">
                  <i class="fas fa-mouse-pointer mr-1"></i>
                  Klik atau drag file ke sini jika ingin mengganti
                </div>
              </div>
              <div id="imagePreview" class="mt-4 hidden">
                <img id="preview" class="w-32 h-32 object-cover rounded-lg mx-auto border-2 border-[#4A7FA7]">
                <p class="text-xs text-green-600 mt-2">Preview cover baru</p>
              </div>
            </div>

            <div class="form-input-group">
              <i class="fas fa-hashtag form-icon"></i>
              <input type="text" id="id_buku_display" 
                     class="form-input bg-gray-100 cursor-not-allowed" 
                     value="" 
                     readonly />
              <div class="text-xs text-gray-600 mt-1 ml-1">ID Buku tidak dapat diubah</div>
            </div>

            <div class="form-input-group">
              <i class="fas fa-tags form-icon"></i>
              <select name="kategori" id="kategori" class="form-input" required>
                <option value="" disabled>-- Pilih Kategori Buku --</option>
                <option value="Teknologi">Teknologi</option>
                <option value="Sains">Sains</option>
                <option value="Fiksi">Fiksi</option>
                <option value="Sejarah">Sejarah</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
          </div>

          <!-- Right Column - Book Details -->
          <div class="space-y-2">
            <h3 class="text-xl font-bold text-[#0A1931] mb-6 flex items-center space-x-3">
              <div class="w-8 h-8 bg-[#1A3D63] rounded-lg flex items-center justify-center">
                <i class="fas fa-info-circle text-white text-sm"></i>
              </div>
              <span>Detail Buku</span>
            </h3>
            
            <div class="form-input-group">
              <i class="fas fa-book form-icon"></i>
              <input type="text" name="judul" id="judul" 
                     class="form-input" 
                     placeholder="Masukkan Judul Buku Lengkap" 
                     required />
            </div>

            <!-- Grid untuk halaman, penerbit, bahasa, tahun_terbit -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="form-input-group">
                <i class="fas fa-file-alt form-icon"></i>
                <input type="number" name="halaman" id="halaman" 
                       class="form-input" 
                       placeholder="Jumlah Halaman" 
                       min="1" 
                       required />
              </div>

              <div class="form-input-group">
                <i class="fas fa-building form-icon"></i>
                <input type="text" name="penerbit" id="penerbit" 
                       class="form-input" 
                       placeholder="Nama Penerbit" 
                       required />
              </div>

              <div class="form-input-group">
                <i class="fas fa-language form-icon"></i>
                <select name="bahasa" id="bahasa" class="form-input" required>
                  <option value="" disabled>-- Pilih Bahasa --</option>
                  <option value="Indonesia">Indonesia</option>
                  <option value="Inggris">Inggris</option>
                  <option value="Arab">Arab</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
              </div>

              <div class="form-input-group">
                <i class="fas fa-calendar-alt form-icon"></i>
                <input type="number" name="tahun_terbit" id="tahun_terbit" 
                       class="form-input" 
                       placeholder="Tahun Terbit" 
                       min="1900" 
                       required />
              </div>
            </div>

            <div class="form-input-group">
              <label for="buku_deskripsi" class="block text-sm font-semibold text-[#0A1931] mb-3 flex items-center space-x-2">
                <i class="fas fa-align-left text-[#4A7FA7]"></i>
                <span>Deskripsi Buku</span>
              </label>
              <textarea name="buku_deskripsi" id="buku_deskripsi" 
                        class="textarea-custom w-full focus:outline-none" 
                        rows="6" 
                        placeholder="Tuliskan deskripsi lengkap tentang buku ini..." 
                        required></textarea>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-8 mt-16 pt-8 border-t border-gray-200">
          <button type="submit" 
                  class="btn-premium flex items-center space-x-3">
            <i class="fas fa-save"></i>
            <span>Simpan Perubahan</span>
          </button>
          
          <a href="daftarBuku.php" 
             class="btn-outline-premium flex items-center space-x-3">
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
    // File upload elements
    const fileUploadArea = document.getElementById('fileUploadArea');
    const fileInput = document.getElementById('coverFileInput');
    let base64ImageString = '';
    let uploadedFileName = '';

    fileUploadArea.addEventListener('click', () => fileInput.click());
    
    fileUploadArea.addEventListener('dragover', (e) => {
      e.preventDefault();
      fileUploadArea.classList.add('dragover');
    });
    
    fileUploadArea.addEventListener('dragleave', () => {
      fileUploadArea.classList.remove('dragover');
    });
    
    fileUploadArea.addEventListener('drop', (e) => {
      e.preventDefault();
      fileUploadArea.classList.remove('dragover');
      fileInput.files = e.dataTransfer.files;
      previewAndConvertImage(fileInput);
    });

    fileInput.addEventListener('change', () => {
      previewAndConvertImage(fileInput);
    });

    function previewAndConvertImage(input) {
      const preview = document.getElementById('preview');
      const previewContainer = document.getElementById('imagePreview');
      
      if (input.files && input.files[0]) {
        const file = input.files[0];
        uploadedFileName = file.name;

        const ext = file.name.split('.').pop().toLowerCase();
        if (!['jpg', 'jpeg', 'png'].includes(ext)) {
          Swal.fire({
            icon: 'error',
            title: 'File tidak valid',
            text: 'Hanya file gambar JPG, JPEG, atau PNG yang diperbolehkan.'
          });
          input.value = '';
          return;
        }

        const reader = new FileReader();
        
        reader.onload = function(e) {
          preview.src = e.target.result;
          base64ImageString = e.target.result;
          previewContainer.classList.remove('hidden');
        }
        
        reader.readAsDataURL(file);
      }
    }

    // Load current book data from API
    async function loadBookData() {
      try {
        const response = await fetch(`http://localhost:5000/api/books/${bookId}`, {
          method: 'GET',
          headers: {
            'Authorization': 'Bearer ' + token
          }
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
          const book = result.data;
          
          // Set top cards
          document.getElementById('topBookId').textContent = '#' + book.id_buku;
          document.getElementById('topTitle').textContent = book.judul_buku;
          document.getElementById('topCategory').textContent = book.kategori;

          // Set form inputs
          document.getElementById('id_buku_display').value = book.id_buku;
          document.getElementById('judul').value = book.judul_buku;
          document.getElementById('halaman').value = book.halaman || '';
          document.getElementById('penerbit').value = book.penerbit || '';
          document.getElementById('tahun_terbit').value = book.tahun_terbit || '';
          document.getElementById('buku_deskripsi').value = book.deskripsi || '';

          // Set category dropdown
          const categorySelect = document.getElementById('kategori');
          // check if category option exists, if not add it dynamically
          let categoryExists = false;
          for (let i = 0; i < categorySelect.options.length; i++) {
            if (categorySelect.options[i].value.toLowerCase() === book.kategori.toLowerCase()) {
              categorySelect.options[i].selected = true;
              categoryExists = true;
              break;
            }
          }
          if (!categoryExists && book.kategori) {
            const opt = document.createElement('option');
            opt.value = book.kategori;
            opt.textContent = book.kategori;
            opt.selected = true;
            categorySelect.appendChild(opt);
          }

          // Set language dropdown
          const bahasaSelect = document.getElementById('bahasa');
          let languageExists = false;
          for (let i = 0; i < bahasaSelect.options.length; i++) {
            if (bahasaSelect.options[i].value.toLowerCase() === (book.bahasa || '').toLowerCase()) {
              bahasaSelect.options[i].selected = true;
              languageExists = true;
              break;
            }
          }
          if (!languageExists && book.bahasa) {
            const opt = document.createElement('option');
            opt.value = book.bahasa;
            opt.textContent = book.bahasa;
            opt.selected = true;
            bahasaSelect.appendChild(opt);
          }

          // Set cover image
          if (book.cover_url) {
            document.getElementById('currentCoverImg').src = '../../assets/' + book.cover_url;
          }
          
          updateCharCount();
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Gagal memuat detail buku: ' + result.message
          }).then(() => {
            window.location.href = 'daftarBuku.php';
          });
        }
      } catch (err) {
        Swal.fire({
          icon: 'error',
          title: 'Error Server',
          text: 'Gagal terhubung ke REST API Server.'
        });
        console.error('Fetch book error:', err);
      }
    }

    // Character counter for description
    const textarea = document.getElementById('buku_deskripsi');
    const charCount = document.createElement('div');
    charCount.className = 'text-xs text-gray-600 mt-1 text-right';
    textarea.parentNode.appendChild(charCount);

    function updateCharCount() {
      const length = textarea.value.length;
      charCount.textContent = `${length} karakter`;
    }
    textarea.addEventListener('input', updateCharCount);

    // Form submit to REST API
    document.getElementById('editBukuForm').addEventListener('submit', async (e) => {
      e.preventDefault();

      const judul = document.getElementById('judul').value.trim();
      const kategori = document.getElementById('kategori').value;
      const halaman = parseInt(document.getElementById('halaman').value);
      const penerbit = document.getElementById('penerbit').value.trim();
      const bahasa = document.getElementById('bahasa').value;
      const tahun_terbit = parseInt(document.getElementById('tahun_terbit').value);
      const deskripsi = document.getElementById('buku_deskripsi').value.trim();

      Swal.fire({
        title: 'Menyimpan perubahan...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });

      const bodyPayload = {
        judul_buku: judul,
        kategori: kategori,
        deskripsi: deskripsi,
        halaman: halaman,
        penerbit: penerbit,
        bahasa: bahasa,
        tahun_terbit: tahun_terbit
      };

      if (base64ImageString && uploadedFileName) {
        bodyPayload.cover_base64 = base64ImageString;
        bodyPayload.cover_name = uploadedFileName;
      }

      try {
        const response = await fetch(`http://localhost:5000/api/books/${bookId}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token
          },
          body: JSON.stringify(bodyPayload)
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data buku berhasil diupdate!',
            confirmButtonColor: '#4A7FA7'
          }).then(() => {
            window.location.href = 'daftarBuku.php';
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: result.message || 'Gagal memperbarui buku.'
          });
        }
      } catch (err) {
        Swal.fire({
          icon: 'error',
          title: 'Error Server',
          text: 'Gagal terhubung ke REST API Server.'
        });
        console.error('Update book submission error:', err);
      }
    });

    // Start loading data
    loadBookData();
  </script>
</body>
</html>
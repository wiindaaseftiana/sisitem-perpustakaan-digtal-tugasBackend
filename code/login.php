<?php
session_start();
if (isset($_SESSION['username'])) {
  // Jika sudah login, langsung arahkan ke dashboard
  if ($_SESSION['role'] === 'admin') {
    header("Location: DashboardAdmin/dashboardAdmin.php");
    exit();
  } else {
    header("Location: DashboardMember/dashboardMember.php");
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Sistem Perpustakaan Digital</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    
    body {
      font-family: 'Inter', sans-serif;
    }
    
    .gradient-bg {
      background: linear-gradient(135deg, #F6FAFD 0%, #B3CFE5 50%, #4A7FA7 100%);
      min-height: 100vh;
    }
    
    .header-gradient {
      background: linear-gradient(135deg, #B3CFE5 0%, #1A3D63 100%);
      box-shadow: 0 4px 20px rgba(10, 25, 49, 0.15);
    }
    
    .card-gradient {
      background: linear-gradient(135deg, #FFFFFF 0%, #F6FAFD 100%);
      backdrop-filter: blur(10px);
    }
    
    .btn-gradient {
      background: linear-gradient(135deg, #1A3D63 0%, #0A1931 100%);
      transition: all 0.3s ease;
    }
    
    .btn-gradient:hover {
      background: linear-gradient(135deg, #0A1931 0%, #1A3D63 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(10, 25, 49, 0.3);
    }
    
    .floating-animation {
      animation: floating 3s ease-in-out infinite;
    }
    
    @keyframes floating {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    .pulse-animation {
      animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.9; }
    }
    
    .glass-effect {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .input-focus {
      transition: all 0.3s ease;
    }
    
    .input-focus:focus {
      border-color: #4A7FA7;
      box-shadow: 0 0 0 3px rgba(74, 127, 167, 0.2);
      transform: translateY(-2px);
    }
  </style>
</head>
<body class="gradient-bg min-h-screen flex flex-col">
  <!-- Header -->
  <header class="header-gradient shadow-xl">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
      <div class="flex items-center space-x-4">
        <!-- Logo tanpa animasi dan border -->
        <div class="flex items-center">
          <img src="assets/logo.png" alt="Logo" class="w-36 h-12 object-contain" />
        </div>
        <span class="text-2xl font-bold text-white tracking-tight"></span>
      </div>
      <nav class="flex space-x-3">
        <a href="index.php" class="glass-effect px-6 py-2.5 text-sm rounded-xl text-white hover:bg-white/20 transition-all duration-300 font-medium">
          <i class="fas fa-home mr-2"></i>Beranda
        </a>
        <a href="register.php" class="bg-white text-blue-900 px-6 py-2.5 text-sm rounded-xl font-semibold hover:bg-blue-100 transition-all duration-300 shadow-lg">
          <i class="fas fa-user-plus mr-2"></i>Daftar
        </a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main class="flex-grow flex items-center justify-center px-6 py-12">
    <div class="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <!-- Left Side - Illustration & Text -->
      <div class="text-center lg:text-left space-y-8">
        <div class="floating-animation">
          <div class="bg-white/20 backdrop-blur-sm rounded-3xl p-8 shadow-2xl border border-white/30">
            <div class="w-32 h-32 mx-auto lg:mx-0 bg-gradient-to-br from-blue-600 to-blue-900 rounded-full flex items-center justify-center shadow-2xl">
              <i class="fas fa-book-open text-white text-5xl"></i>
            </div>
            <h2 class="text-4xl font-black text-white mt-6 leading-tight">
              Selamat Datang di<br>
              <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-white">
                Perpustakaan Digital
              </span>
            </h2>
            <p class="text-blue-100 text-lg mt-4 font-medium leading-relaxed">
              Jelajahi dunia pengetahuan dengan akses mudah ke ribuan koleksi buku digital berkualitas.
            </p>
          </div>
        </div>
        
        <!-- Features -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div class="glass-effect rounded-2xl p-4 text-center">
            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-book text-white text-lg"></i>
            </div>
            <p class="text-white font-semibold text-sm">Koleksi Lengkap</p>
          </div>
          <div class="glass-effect rounded-2xl p-4 text-center">
            <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-search text-white text-lg"></i>
            </div>
            <p class="text-white font-semibold text-sm">Pencarian Cepat</p>
          </div>
          <div class="glass-effect rounded-2xl p-4 text-center">
            <div class="w-12 h-12 bg-blue-700 rounded-full flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-mobile-alt text-white text-lg"></i>
            </div>
            <p class="text-white font-semibold text-sm">Akses Mobile</p>
          </div>
        </div>
      </div>

      <!-- Right Side - Login Form -->
      <div class="card-gradient rounded-3xl shadow-2xl border border-white/20 p-8 transform transition-all duration-300">
        <div class="text-center mb-8">
          <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-900 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
            <i class="fas fa-user-lock text-white text-2xl"></i>
          </div>
          <h1 class="text-4xl font-black text-gray-800 mt-4">Masuk</h1>
          <p class="text-gray-600 mt-2 font-medium">Akses akun perpustakaan digital Anda</p>
        </div>

        <!-- Error Messages -->
        <?php if (isset($_GET['error'])): ?>
          <?php if ($_GET['error'] === 'nouser'): ?>
            <div class="bg-red-50 border-l-4 border-red-500 rounded-xl p-4 mb-6 shadow-sm">
              <div class="flex items-center">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                  <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <div>
                  <h3 class="font-bold text-red-800">Akun tidak ditemukan</h3>
                  <p class="text-red-600 text-sm">Periksa username atau daftar akun baru</p>
                </div>
              </div>
            </div>
          <?php elseif ($_GET['error'] === 'wrongpass'): ?>
            <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-xl p-4 mb-6 shadow-sm">
              <div class="flex items-center">
                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                  <i class="fas fa-key text-yellow-600"></i>
                </div>
                <div>
                  <h3 class="font-bold text-yellow-800">Password salah</h3>
                  <p class="text-yellow-600 text-sm">Silakan coba lagi dengan password yang benar</p>
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endif; ?>

        <!-- Login Form -->
        <form id="loginForm" class="space-y-6" method="POST" action="loginProses.php">
          <div class="space-y-3">
            <label for="username" class="block text-sm font-semibold text-gray-700">
              <i class="fas fa-user-circle mr-2 text-blue-600"></i>Username
            </label>
            <div class="relative">
              <input id="username" name="username" type="text" placeholder="Masukkan username Anda" required
                class="input-focus w-full border-2 border-gray-200 rounded-2xl px-6 py-4 text-gray-800 placeholder-gray-400 focus:outline-none bg-white/80" />
              <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                <i class="fas fa-user text-blue-500"></i>
              </div>
            </div>
          </div>
          
          <div class="space-y-3">
            <label for="password" class="block text-sm font-semibold text-gray-700">
              <i class="fas fa-lock mr-2 text-blue-600"></i>Password
            </label>
            <div class="relative">
              <input id="password" name="password" type="password" placeholder="Masukkan kata sandi Anda" required
                class="input-focus w-full border-2 border-gray-200 rounded-2xl px-6 py-4 text-gray-800 placeholder-gray-400 focus:outline-none bg-white/80" />
              <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                <i class="fas fa-eye-slash text-blue-500"></i>
              </div>
            </div>
          </div>
          
          <button type="submit" class="btn-gradient w-full text-white py-4 rounded-2xl font-bold text-lg transition-all duration-300 shadow-lg">
            <i class="fas fa-sign-in-alt mr-2"></i>Masuk ke Akun
          </button>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-200 text-center">
          <p class="text-gray-600 font-medium">
            Belum memiliki akun? 
            <a href="register.php" class="text-blue-600 font-bold hover:text-blue-800 transition-all duration-300 inline-flex items-center">
              Daftar di sini
              <i class="fas fa-arrow-right ml-2"></i>
            </a>
          </p>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gradient-to-r from-blue-900 to-blue-800 text-white mt-16">
    <div class="max-w-7xl mx-auto px-6 py-12">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
        <!-- Logo & Description -->
        <div class="text-center md:text-left">
          <div class="flex items-center justify-center md:justify-start space-x-3 mb-4">
            <div class="p-2">
            </div>
            <span class="text-xl font-bold"></span>
          </div>
          <p class="text-blue-200 text-sm leading-relaxed">
            Platform modern untuk mengelola dan mengakses koleksi buku digital dengan pengalaman terbaik.
          </p>
        </div>
        
        <!-- Social Media -->
        <div class="flex justify-center space-x-4">
          <a href="#" class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-white hover:bg-white/20 transition-all duration-300">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-white hover:bg-white/20 transition-all duration-300">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="#" class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-white hover:bg-white/20 transition-all duration-300">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-white hover:bg-white/20 transition-all duration-300">
            <i class="fab fa-linkedin-in"></i>
          </a>
        </div>
        
        <!-- Contact Info -->
        <div class="text-center md:text-right">
          <h3 class="font-bold text-lg mb-4">Kontak Kami</h3>
          <div class="space-y-2 text-blue-200 text-sm">
            <p><i class="fas fa-envelope mr-2"></i>info@perpusdigital.com</p>
            <p><i class="fas fa-phone mr-2"></i>+62 21 1234 5678</p>
            <p><i class="fas fa-map-marker-alt mr-2"></i>Jakarta, Indonesia</p>
          </div>
        </div>
      </div>
      
      <!-- Copyright -->
      <div class="border-t border-blue-700 mt-8 pt-8 text-center">
        <p class="text-blue-300 text-sm">
          © 2024 EduVerse. All rights reserved.
        </p>
      </div>
    </div>
  </footer>
</body>
</html>
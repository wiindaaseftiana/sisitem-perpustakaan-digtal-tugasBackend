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

include 'koneksi.php';

if (isset($_POST['register'])) {
  $nama = $conn->real_escape_string($_POST['name']);
  $npm = $conn->real_escape_string($_POST['npm']);
  $username = $conn->real_escape_string($_POST['username']);
  $password = $conn->real_escape_string($_POST['password']); // langsung disimpan tanpa hash
  $alamat = $conn->real_escape_string($_POST['address']);
  $ttl = $conn->real_escape_string($_POST['birthplace_dob']);

  // cek username sudah ada atau belum
  $cek = $conn->query("SELECT * FROM user WHERE username='$username'");
  if ($cek->num_rows > 0) {
    echo "<script>
            alert('Username sudah terdaftar!');
            window.location.href = 'register.php';
          </script>";
    exit();
  }

  $sql = "INSERT INTO user (nama, npm, username, password, alamat, ttl)
          VALUES ('$nama', '$npm', '$username', '$password', '$alamat', '$ttl')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Registrasi berhasil! Silakan login.');
            window.location.href = 'login.php';
          </script>";
    exit();
  } else {
    echo "<script>
            alert('Registrasi gagal: " . addslashes($conn->error) . "');
            window.location.href = 'register.php';
          </script>";
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrasi - Sistem Perpustakaan Digital</title>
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
    
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }
    
    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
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
        <a href="login.php" class="bg-white text-blue-900 px-6 py-2.5 text-sm rounded-xl font-semibold hover:bg-blue-100 transition-all duration-300 shadow-lg">
          <i class="fas fa-sign-in-alt mr-2"></i>Login
        </a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main class="flex-grow flex items-center justify-center px-6 py-12">
    <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <!-- Left Side - Illustration & Text -->
      <div class="text-center lg:text-left space-y-8">
        <div class="floating-animation">
          <div class="bg-white/20 backdrop-blur-sm rounded-3xl p-8 shadow-2xl border border-white/30">
            <div class="w-32 h-32 mx-auto lg:mx-0 bg-gradient-to-br from-blue-600 to-blue-900 rounded-full flex items-center justify-center shadow-2xl">
              <i class="fas fa-user-plus text-white text-5xl"></i>
            </div>
            <h2 class="text-4xl font-black text-white mt-6 leading-tight">
              Bergabung dengan<br>
              <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-white">
                Komunitas Pembaca
              </span>
            </h2>
            <p class="text-blue-100 text-lg mt-4 font-medium leading-relaxed">
              Daftarkan diri Anda sekarang dan nikmati akses ke ribuan koleksi buku digital berkualitas tinggi.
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
              <i class="fas fa-clock text-white text-lg"></i>
            </div>
            <p class="text-white font-semibold text-sm">Akses 24/7</p>
          </div>
          <div class="glass-effect rounded-2xl p-4 text-center">
            <div class="w-12 h-12 bg-blue-700 rounded-full flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-download text-white text-lg"></i>
            </div>
            <p class="text-white font-semibold text-sm">Download Gratis</p>
          </div>
        </div>
      </div>

      <!-- Right Side - Registration Form -->
      <div class="card-gradient rounded-3xl shadow-2xl border border-white/20 p-8 transform transition-all duration-300">
        <div class="text-center mb-8">
          <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-900 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
            <i class="fas fa-user-edit text-white text-2xl"></i>
          </div>
          <h1 class="text-4xl font-black text-gray-800 mt-4">Daftar Akun</h1>
          <p class="text-gray-600 mt-2 font-medium">Isi data diri Anda untuk bergabung</p>
        </div>

        <!-- Registration Form -->
        <form id="registrationForm" class="space-y-6" method="POST" action="">
          <div class="form-grid">
            <div class="space-y-3">
              <label for="name" class="block text-sm font-semibold text-gray-700">
                <i class="fas fa-user mr-2 text-blue-600"></i>Nama Lengkap
              </label>
              <div class="relative">
                <input id="name" name="name" type="text" placeholder="Nama lengkap" required
                  class="input-focus w-full border-2 border-gray-200 rounded-2xl px-6 py-4 text-gray-800 placeholder-gray-400 focus:outline-none bg-white/80" />
                <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                  <i class="fas fa-id-card text-blue-500"></i>
                </div>
              </div>
            </div>

            <div class="space-y-3">
              <label for="npm" class="block text-sm font-semibold text-gray-700">
                <i class="fas fa-id-card mr-2 text-blue-600"></i>NPM
              </label>
              <div class="relative">
                <input id="npm" name="npm" type="text" placeholder="Masukkan NPM" required
                  class="input-focus w-full border-2 border-gray-200 rounded-2xl px-6 py-4 text-gray-800 placeholder-gray-400 focus:outline-none bg-white/80" />
                <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                  <i class="fas fa-hashtag text-blue-500"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="space-y-3">
            <label for="username" class="block text-sm font-semibold text-gray-700">
              <i class="fas fa-at mr-2 text-blue-600"></i>Username
            </label>
            <div class="relative">
              <input id="username" name="username" type="text" placeholder="Buat username unik" required
                class="input-focus w-full border-2 border-gray-200 rounded-2xl px-6 py-4 text-gray-800 placeholder-gray-400 focus:outline-none bg-white/80" />
              <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                <i class="fas fa-user-check text-blue-500"></i>
              </div>
            </div>
          </div>

          <div class="space-y-3">
            <label for="password" class="block text-sm font-semibold text-gray-700">
              <i class="fas fa-lock mr-2 text-blue-600"></i>Password
            </label>
            <div class="relative">
              <input id="password" name="password" type="password" placeholder="Buat kata sandi yang kuat" required
                class="input-focus w-full border-2 border-gray-200 rounded-2xl px-6 py-4 text-gray-800 placeholder-gray-400 focus:outline-none bg-white/80" />
              <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                <i class="fas fa-eye-slash text-blue-500"></i>
              </div>
            </div>
          </div>

          <div class="space-y-3">
            <label for="address" class="block text-sm font-semibold text-gray-700">
              <i class="fas fa-map-marker-alt mr-2 text-blue-600"></i>Alamat
            </label>
            <div class="relative">
              <input id="address" name="address" type="text" placeholder="Masukkan alamat lengkap" required
                class="input-focus w-full border-2 border-gray-200 rounded-2xl px-6 py-4 text-gray-800 placeholder-gray-400 focus:outline-none bg-white/80" />
              <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                <i class="fas fa-home text-blue-500"></i>
              </div>
            </div>
          </div>

          <div class="space-y-3">
            <label for="birthplace_dob" class="block text-sm font-semibold text-gray-700">
              <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>Tempat, Tanggal Lahir
            </label>
            <div class="relative">
              <input id="birthplace_dob" name="birthplace_dob" type="text" placeholder="Contoh: Jakarta, 2000-01-01" required
                class="input-focus w-full border-2 border-gray-200 rounded-2xl px-6 py-4 text-gray-800 placeholder-gray-400 focus:outline-none bg-white/80" />
              <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                <i class="fas fa-birthday-cake text-blue-500"></i>
              </div>
            </div>
          </div>
          
          <button type="submit" name="register" class="btn-gradient w-full text-white py-4 rounded-2xl font-bold text-lg transition-all duration-300 shadow-lg">
            <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
          </button>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-200 text-center">
          <p class="text-gray-600 font-medium">
            Sudah memiliki akun? 
            <a href="login.php" class="text-blue-600 font-bold hover:text-blue-800 transition-all duration-300 inline-flex items-center">
              Login di sini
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
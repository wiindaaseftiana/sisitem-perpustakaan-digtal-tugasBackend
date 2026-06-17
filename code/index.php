<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sistem Perpustakaan Digital</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .hover-zoom:hover {
      transform: scale(1.05);
      transition: transform 0.3s ease;
    }

    .fade-in {
      animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .button-hover {
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .button-hover::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .button-hover:hover::before {
      left: 100%;
    }

    .button-hover:hover {
      background-color: #102A43;
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(30, 64, 175, 0.3);
    }

    .header-gradient {
      background: linear-gradient(135deg, #B3CFE5 0%, #1E40AF 100%);
      backdrop-filter: blur(10px);
    }

    .hero-gradient {
      background: linear-gradient(135deg, #F6F9FC 0%, #DBEAFE 50%, #B3CFE5 100%);
      position: relative;
      overflow: hidden;
    }

    .footer-gradient {
      background: linear-gradient(135deg, #DBEAFE 0%, #1E40AF 100%);
    }

    .card-gradient {
      background: linear-gradient(135deg, #DBEAFE 0%, #F6F9FC 100%);
      position: relative;
    }

    .card-gradient::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #1E40AF, #B3CFE5);
      border-radius: 8px 8px 0 0;
    }

    .floating {
      animation: floating 3s ease-in-out infinite;
    }

    @keyframes floating {
      0% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-15px) rotate(1deg); }
      100% { transform: translateY(0px) rotate(0deg); }
    }

    .stats-card {
      background: linear-gradient(135deg, #1E40AF 0%, #102A43 100%);
      color: white;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(30, 64, 175, 0.3);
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
      animation: rotate 10s linear infinite;
    }

    @keyframes rotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .feature-card {
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border-left: 4px solid #1E40AF;
      position: relative;
      overflow: hidden;
    }

    .feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(30, 64, 175, 0.05), transparent);
      transition: left 0.6s;
    }

    .feature-card:hover::before {
      left: 100%;
    }

    .feature-card:hover {
      transform: translateX(8px) translateY(-5px);
      box-shadow: 0 20px 40px rgba(30, 64, 175, 0.15);
      border-left-color: #B3CFE5;
    }

    .pulse {
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }

    .slide-in-left {
      animation: slideInLeft 1s ease-out;
    }

    @keyframes slideInLeft {
      from { transform: translateX(-50px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    .slide-in-right {
      animation: slideInRight 1s ease-out;
    }

    @keyframes slideInRight {
      from { transform: translateX(50px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    .typewriter {
      overflow: hidden;
      border-right: 3px solid #1E40AF;
      white-space: nowrap;
      animation: typing 3.5s steps(40, end), blink-caret 0.75s step-end infinite;
    }

    @keyframes typing {
      from { width: 0 }
      to { width: 100% }
    }

    @keyframes blink-caret {
      from, to { border-color: transparent }
      50% { border-color: #1E40AF }
    }

    .glow {
      box-shadow: 0 0 20px rgba(30, 64, 175, 0.3);
    }

    .hover-lift {
      transition: all 0.3s ease;
    }

    .hover-lift:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .floating-shapes {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 1;
    }

    .floating-shape {
      position: absolute;
      background: rgba(179, 207, 229, 0.1);
      border-radius: 50%;
      animation: floatShape 20s infinite linear;
    }

    @keyframes floatShape {
      0% { transform: translateY(0) rotate(0deg); }
      100% { transform: translateY(-1000px) rotate(360deg); }
    }

    .dashboard-mockup {
      background: linear-gradient(145deg, #ffffff, #f8fafc);
      border-radius: 20px;
      box-shadow: 
        0 20px 40px rgba(30, 64, 175, 0.15),
        0 0 0 1px rgba(30, 64, 175, 0.05);
      position: relative;
      overflow: hidden;
    }

    .dashboard-mockup::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #1E40AF, #B3CFE5, #1E40AF);
    }

    .icon-float {
      animation: iconFloat 3s ease-in-out infinite;
    }

    @keyframes iconFloat {
      0%, 100% { transform: translateY(0) scale(1); }
      50% { transform: translateY(-10px) scale(1.1); }
    }

    .text-glow {
      text-shadow: 0 0 20px rgba(30, 64, 175, 0.3);
    }

    .gradient-text {
      background: linear-gradient(135deg, #1E40AF, #B3CFE5);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
  </style>
</head>
<body class="bg-[#F6F9FC] text-[#102A43]">

   <!-- Header -->
  <header class="header-gradient shadow-2xl sticky top-0 z-50 fade-in">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center space-x-4">
        <img src="assets/logo.png" alt="Logo Perpustakaan Digital" class="h-12 object-contain hover-lift transition-all duration-300" />
      </div>
      <div class="space-x-4">
        <a href="login.php" class="px-6 py-3 rounded-xl bg-white text-[#1E40AF] font-semibold shadow-lg button-hover glow">
          <i class="fas fa-sign-in-alt mr-2"></i>Login
        </a>
        <a href="register.php" class="px-6 py-3 rounded-xl bg-[#1E40AF] text-white font-semibold shadow-lg button-hover glow">
          <i class="fas fa-user-plus mr-2"></i>Daftar
        </a>
      </div>
    </div>
  </header>

  <!-- Hero Section Fullscreen -->
  <section class="hero-gradient fade-in min-h-screen w-full flex items-center relative overflow-hidden">
    <!-- Floating Shapes Background -->
    <div class="floating-shapes">
      <div class="floating-shape w-20 h-20 top-10 left-10" style="animation-delay: 0s;"></div>
      <div class="floating-shape w-32 h-32 top-20 right-20" style="animation-delay: 2s;"></div>
      <div class="floating-shape w-16 h-16 bottom-20 left-20" style="animation-delay: 4s;"></div>
      <div class="floating-shape w-24 h-24 bottom-10 right-10" style="animation-delay: 6s;"></div>
      <div class="floating-shape w-28 h-28 top-1/2 left-1/3" style="animation-delay: 8s;"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-6 py-12 md:py-20 flex flex-col-reverse md:flex-row items-center gap-12 w-full relative z-10">
      <!-- Text -->
      <div class="flex-1 text-center md:text-left slide-in-left">
        <h1 class="text-5xl md:text-7xl font-bold text-[#102A43] mb-6 leading-tight">
          Temukan Buku Favorit<br />Secara <span class="gradient-text typewriter">Digital</span>
        </h1>
        <p class="text-xl md:text-2xl text-[#1E40AF] mb-6 leading-relaxed">
          <i class="fas fa-bolt text-yellow-500 mr-2 icon-float"></i>
          Sistem Perpustakaan Digital memudahkan Anda untuk mencari, meminjam, dan membaca buku secara online dengan cepat dan efisien.
        </p>
        <p class="text-lg md:text-xl text-[#1A3D63] mb-8 leading-relaxed">
          <i class="fas fa-globe text-[#1E40AF] mr-2 icon-float" style="animation-delay: 1s;"></i>
          Jelajahi koleksi buku kami, akses riwayat peminjaman, dan nikmati pengalaman membaca yang modern di mana saja, kapan saja.
        </p>
        <div class="flex flex-col sm:flex-row gap-5 justify-center md:justify-start">
          <a href="login.php" class="group px-8 py-4 rounded-xl bg-[#1E40AF] text-white font-semibold shadow-2xl button-hover glow flex items-center justify-center">
            <i class="fas fa-search mr-3 group-hover:scale-110 transition-transform"></i>
            Jelajahi Koleksi
          </a>
          <a href="#" class="group px-8 py-4 rounded-xl bg-white text-[#1E40AF] border-2 border-[#1E40AF] font-semibold shadow-xl button-hover flex items-center justify-center">
            <i class="fas fa-play-circle mr-3 group-hover:scale-110 transition-transform"></i>
            Lihat Demo
          </a>
        </div>
      </div>
      
      <!-- Dashboard Mockup -->
      <div class="flex-1 slide-in-right">
        <div class="relative">
          <div class="dashboard-mockup w-full max-w-[550px] mx-auto p-6 floating">
            <!-- Window Controls -->
            <div class="flex items-center mb-6">
              <div class="flex space-x-2">
                <div class="w-3 h-3 rounded-full bg-red-500 hover:scale-110 transition-transform cursor-pointer"></div>
                <div class="w-3 h-3 rounded-full bg-yellow-500 hover:scale-110 transition-transform cursor-pointer"></div>
                <div class="w-3 h-3 rounded-full bg-green-500 hover:scale-110 transition-transform cursor-pointer"></div>
              </div>
              <div class="flex-1 text-center">
                <span class="text-sm font-semibold text-[#1E40AF]">Dashboard Perpustakaan</span>
              </div>
            </div>
            
            <!-- Stats Grid -->
            <div class="grid grid-cols-3 gap-4 mb-6">
              <div class="bg-gradient-to-br from-[#DBEAFE] to-[#B3CFE5] rounded-xl p-4 text-center hover-lift transition-all duration-300">
                <i class="fas fa-book text-[#1E40AF] text-2xl mb-2 icon-float"></i>
                <p class="text-sm font-semibold text-[#102A43]">Koleksi</p>
                <p class="text-xs text-[#1E40AF] mt-1">10K+ Buku</p>
              </div>
              <div class="bg-gradient-to-br from-[#DBEAFE] to-[#B3CFE5] rounded-xl p-4 text-center hover-lift transition-all duration-300">
                <i class="fas fa-users text-[#1E40AF] text-2xl mb-2 icon-float" style="animation-delay: 0.5s;"></i>
                <p class="text-sm font-semibold text-[#102A43]">Pengguna</p>
                <p class="text-xs text-[#1E40AF] mt-1">5K+ Aktif</p>
              </div>
              <div class="bg-gradient-to-br from-[#DBEAFE] to-[#B3CFE5] rounded-xl p-4 text-center hover-lift transition-all duration-300">
                <i class="fas fa-chart-bar text-[#1E40AF] text-2xl mb-2 icon-float" style="animation-delay: 1s;"></i>
                <p class="text-sm font-semibold text-[#102A43]">Statistik</p>
                <p class="text-xs text-[#1E40AF] mt-1">Real-time</p>
              </div>
            </div>
            
            <!-- Popular Books -->
            <div class="bg-gradient-to-r from-[#F6F9FC] to-[#DBEAFE] rounded-xl p-5">
              <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-gradient-to-r from-[#1E40AF] to-[#B3CFE5] rounded-full flex items-center justify-center text-white mr-4 pulse">
                  <i class="fas fa-book-open"></i>
                </div>
                <div>
                  <p class="font-bold text-[#102A43] text-lg">Buku Terpopuler</p>
                  <p class="text-sm text-[#1E40AF]">5.000+ pembaca bulan ini</p>
                </div>
              </div>
              <div class="flex space-x-2">
                <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                  <div class="h-full bg-gradient-to-r from-[#1E40AF] to-[#B3CFE5] w-3/4"></div>
                </div>
                <span class="text-xs text-[#1E40AF] font-semibold">75%</span>
              </div>
            </div>
          </div>
          
          <!-- Floating Elements -->
          <div class="absolute -bottom-8 -left-8 w-28 h-28 bg-gradient-to-r from-[#1E40AF] to-[#B3CFE5] rounded-3xl -z-10 opacity-20 floating" style="animation-delay: 1s;"></div>
          <div class="absolute -top-8 -right-8 w-36 h-36 bg-gradient-to-r from-[#B3CFE5] to-[#1E40AF] rounded-3xl -z-10 opacity-30 floating" style="animation-delay: 2s;"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Statistik -->
  <section class="py-20 bg-white fade-in">
    <div class="max-w-7xl mx-auto px-6">
      <h2 class="text-5xl md:text-6xl font-bold text-center text-[#102A43] mb-6">
        Dalam <span class="gradient-text">Angka</span>
      </h2>
      <p class="text-center text-xl text-[#1E40AF] mb-16 max-w-3xl mx-auto leading-relaxed">
        <i class="fas fa-chart-line mr-2"></i>
        Lihat bagaimana perpustakaan digital kami berkembang dan melayani komunitas pembaca dengan inovasi terdepan
      </p>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="stats-card p-8 text-center hover-lift">
          <div class="text-5xl mb-4 relative z-10">
            <i class="fas fa-book icon-float"></i>
          </div>
          <h3 class="text-4xl font-bold mb-3 relative z-10">10,000+</h3>
          <p class="text-[#DBEAFE] font-medium relative z-10">Judul Buku</p>
        </div>
        <div class="stats-card p-8 text-center hover-lift">
          <div class="text-5xl mb-4 relative z-10">
            <i class="fas fa-users icon-float" style="animation-delay: 0.5s;"></i>
          </div>
          <h3 class="text-4xl font-bold mb-3 relative z-10">5,000+</h3>
          <p class="text-[#DBEAFE] font-medium relative z-10">Pengguna Aktif</p>
        </div>
        <div class="stats-card p-8 text-center hover-lift">
          <div class="text-5xl mb-4 relative z-10">
            <i class="fas fa-download icon-float" style="animation-delay: 1s;"></i>
          </div>
          <h3 class="text-4xl font-bold mb-3 relative z-10">50,000+</h3>
          <p class="text-[#DBEAFE] font-medium relative z-10">Unduhan Bulanan</p>
        </div>
        <div class="stats-card p-8 text-center hover-lift">
          <div class="text-5xl mb-4 relative z-10">
            <i class="fas fa-star icon-float" style="animation-delay: 1.5s;"></i>
          </div>
          <h3 class="text-4xl font-bold mb-3 relative z-10">4.8/5</h3>
          <p class="text-[#DBEAFE] font-medium relative z-10">Rating Pengguna</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Layanan Kami -->
  <section class="py-20 bg-gradient-to-b from-[#F6F9FC] to-[#DBEAFE] fade-in">
    <div class="max-w-7xl mx-auto px-6 py-16 w-full">
      <h2 class="text-5xl md:text-6xl font-bold text-center text-[#102A43] mb-6">
        Layanan <span class="gradient-text">Kami</span>
      </h2>
      <p class="text-center text-xl text-[#1E40AF] mb-20 max-w-3xl mx-auto leading-relaxed">
        <i class="fas fa-rocket mr-2"></i>
        Nikmati berbagai fitur canggih yang dirancang untuk meningkatkan pengalaman membaca digital Anda
      </p>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Card 1 -->
        <div class="card-gradient rounded-3xl shadow-2xl p-10 text-center hover:shadow-3xl transition-all duration-500 feature-card">
          <div class="text-6xl text-[#1E40AF] mb-6">
            <i class="fas fa-cogs icon-float"></i>
          </div>
          <h3 class="text-3xl font-bold text-[#102A43] mb-4">Fitur Admin</h3>
          <p class="text-gray-700 mb-8 text-lg leading-relaxed">Dashboard khusus untuk admin agar dapat mengelola pengguna, buku, serta laporan dengan mudah dan efisien.</p>
          <a href="#" class="inline-block px-8 py-4 rounded-xl bg-[#1E40AF] text-white font-semibold button-hover glow">
            Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>

        <!-- Card 2 -->
        <div class="card-gradient rounded-3xl shadow-2xl p-10 text-center hover:shadow-3xl transition-all duration-500 feature-card">
          <div class="text-6xl text-[#1E40AF] mb-6">
            <i class="fas fa-globe icon-float" style="animation-delay: 0.5s;"></i>
          </div>
          <h3 class="text-3xl font-bold text-[#102A43] mb-4">Akses Mudah</h3>
          <p class="text-gray-700 mb-8 text-lg leading-relaxed">Dapat diakses 24/7 dari berbagai perangkat tanpa hambatan. Belajar dan membaca kapan saja, di mana saja.</p>
          <a href="#" class="inline-block px-8 py-4 rounded-xl bg-[#1E40AF] text-white font-semibold button-hover glow">
            Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>

        <!-- Card 3 -->
        <div class="card-gradient rounded-3xl shadow-2xl p-10 text-center hover:shadow-3xl transition-all duration-500 feature-card">
          <div class="text-6xl text-[#1E40AF] mb-6">
            <i class="fas fa-book-open icon-float" style="animation-delay: 1s;"></i>
          </div>
          <h3 class="text-3xl font-bold text-[#102A43] mb-4">Koleksi Buku</h3>
          <p class="text-gray-700 mb-8 text-lg leading-relaxed">Koleksi buku digital lengkap dari berbagai kategori dan genre. Temukan buku yang kamu suka dengan cepat.</p>
          <a href="#" class="inline-block px-8 py-4 rounded-xl bg-[#1E40AF] text-white font-semibold button-hover glow">
            Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- Testimoni -->
  <section class="py-20 bg-white fade-in">
    <div class="max-w-7xl mx-auto px-6">
      <h2 class="text-5xl md:text-6xl font-bold text-center text-[#102A43] mb-6">
        Apa Kata <span class="gradient-text">Pengguna?</span>
      </h2>
      <p class="text-center text-xl text-[#1E40AF] mb-16 max-w-3xl mx-auto leading-relaxed">
        <i class="fas fa-comments mr-2"></i>
        Dengarkan pengalaman langsung dari pengguna setia perpustakaan digital kami
      </p>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-gradient-to-br from-[#F6F9FC] to-[#DBEAFE] rounded-3xl p-8 shadow-xl hover-lift transition-all duration-300">
          <div class="flex items-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-[#1E40AF] to-[#B3CFE5] rounded-full flex items-center justify-center text-white mr-5 pulse">
              <i class="fas fa-user-graduate text-xl"></i>
            </div>
            <div>
              <h4 class="font-bold text-2xl text-[#102A43]">Ahmad Rizki</h4>
              <p class="text-lg text-[#1E40AF] font-semibold">Dosen Universitas</p>
            </div>
          </div>
          <p class="text-gray-700 text-lg leading-relaxed italic">"Perpustakaan digital ini sangat membantu penelitian saya. Koleksi jurnal dan buku akademiknya lengkap dan mudah diakses. Fitur pencarian yang canggih membuat saya bisa menemukan referensi dengan cepat."</p>
        </div>
        <div class="bg-gradient-to-br from-[#F6F9FC] to-[#DBEAFE] rounded-3xl p-8 shadow-xl hover-lift transition-all duration-300">
          <div class="flex items-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-[#1E40AF] to-[#B3CFE5] rounded-full flex items-center justify-center text-white mr-5 pulse" style="animation-delay: 0.5s;">
              <i class="fas fa-user text-xl"></i>
            </div>
            <div>
              <h4 class="font-bold text-2xl text-[#102A43]">Sari Dewi</h4>
              <p class="text-lg text-[#1E40AF] font-semibold">Mahasiswa</p>
            </div>
          </div>
          <p class="text-gray-700 text-lg leading-relaxed italic">"Saya bisa mengakses buku pelajaran kapan saja. Fitur bookmark dan catatan digital sangat membantu proses belajar. Interface yang user-friendly membuat pengalaman membaca menjadi menyenangkan."</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-20 bg-gradient-to-r from-[#1E40AF] via-[#3B82F6] to-[#102A43] text-white fade-in relative overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    <div class="max-w-5xl mx-auto text-center px-6 relative z-10">
      <h2 class="text-4xl md:text-5xl font-bold mb-8 text-glow">Siap Memulai Perjalanan Membaca Digital?</h2>
      <p class="text-2xl mb-10 text-[#DBEAFE] leading-relaxed">Bergabunglah dengan ribuan pembaca lainnya dan nikmati kemudahan akses perpustakaan digital yang revolusioner</p>
      <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
        <a href="register.php" class="group px-10 py-5 rounded-2xl bg-white text-[#1E40AF] font-bold text-lg shadow-2xl button-hover glow flex items-center">
          <i class="fas fa-rocket mr-3 group-hover:scale-110 transition-transform"></i>
          Daftar Sekarang
        </a>
        <a href="#" class="group px-10 py-5 rounded-2xl bg-transparent border-2 border-white text-white font-bold text-lg button-hover flex items-center">
          <i class="fas fa-play-circle mr-3 group-hover:scale-110 transition-transform"></i>
          Pelajari Lebih Lanjut
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer-gradient py-16 fade-in">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
        <div>
          <h3 class="text-2xl font-bold text-white mb-6">Perpustakaan Digital</h3>
          <p class="text-[#DBEAFE] text-lg leading-relaxed">Membawa literasi ke era digital dengan akses mudah dan koleksi lengkap untuk semua kalangan.</p>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white mb-6">Tautan Cepat</h3>
          <ul class="space-y-3">
            <li><a href="#" class="text-[#DBEAFE] hover:text-white transition-all duration-300 text-lg flex items-center"><i class="fas fa-home mr-2"></i> Beranda</a></li>
            <li><a href="#" class="text-[#DBEAFE] hover:text-white transition-all duration-300 text-lg flex items-center"><i class="fas fa-info-circle mr-2"></i> Tentang Kami</a></li>
            <li><a href="#" class="text-[#DBEAFE] hover:text-white transition-all duration-300 text-lg flex items-center"><i class="fas fa-book mr-2"></i> Koleksi Buku</a></li>
            <li><a href="#" class="text-[#DBEAFE] hover:text-white transition-all duration-300 text-lg flex items-center"><i class="fas fa-envelope mr-2"></i> Kontak</a></li>
          </ul>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white mb-6">Layanan</h3>
          <ul class="space-y-3">
            <li><a href="#" class="text-[#DBEAFE] hover:text-white transition-all duration-300 text-lg flex items-center"><i class="fas fa-book-reader mr-2"></i> Peminjaman Buku</a></li>
            <li><a href="#" class="text-[#DBEAFE] hover:text-white transition-all duration-300 text-lg flex items-center"><i class="fas fa-file-pdf mr-2"></i> E-Book</a></li>
            <li><a href="#" class="text-[#DBEAFE] hover:text-white transition-all duration-300 text-lg flex items-center"><i class="fas fa-headphones mr-2"></i> Audiobook</a></li>
            <li><a href="#" class="text-[#DBEAFE] hover:text-white transition-all duration-300 text-lg flex items-center"><i class="fas fa-star mr-2"></i> Rekomendasi</a></li>
          </ul>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white mb-6">Kontak</h3>
          <ul class="space-y-4">
            <li class="flex items-center text-[#DBEAFE] text-lg"><i class="fas fa-map-marker-alt mr-3 text-xl"></i> Jakarta, Indonesia</li>
            <li class="flex items-center text-[#DBEAFE] text-lg"><i class="fas fa-phone mr-3 text-xl"></i> +62 21 1234 5678</li>
            <li class="flex items-center text-[#DBEAFE] text-lg"><i class="fas fa-envelope mr-3 text-xl"></i> info@perpustakaandigital.id</li>
          </ul>
        </div>
      </div>
      <div class="pt-8 border-t border-[#DBEAFE] flex flex-col md:flex-row justify-between items-center">
        <div class="mb-6 md:mb-0 text-[#DBEAFE] text-lg">© 2025 EduVerse. Semua Hak Dilindungi.</div>
        <div class="flex space-x-5">
          <a href="#" class="w-12 h-12 rounded-full bg-[#1E40AF] flex items-center justify-center hover:bg-white hover:text-[#1E40AF] transition-all duration-300 shadow-lg hover-lift">
            <i class="fab fa-facebook-f text-lg"></i>
          </a>
          <a href="#" class="w-12 h-12 rounded-full bg-[#1E40AF] flex items-center justify-center hover:bg-white hover:text-[#1E40AF] transition-all duration-300 shadow-lg hover-lift">
            <i class="fab fa-twitter text-lg"></i>
          </a>
          <a href="#" class="w-12 h-12 rounded-full bg-[#1E40AF] flex items-center justify-center hover:bg-white hover:text-[#1E40AF] transition-all duration-300 shadow-lg hover-lift">
            <i class="fab fa-instagram text-lg"></i>
          </a>
          <a href="#" class="w-12 h-12 rounded-full bg-[#1E40AF] flex items-center justify-center hover:bg-white hover:text-[#1E40AF] transition-all duration-300 shadow-lg hover-lift">
            <i class="fab fa-linkedin-in text-lg"></i>
          </a>
        </div>
      </div>
    </div>
  </footer>

</body>
</html>
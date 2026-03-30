<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Perpustakaan Cakrawala Ilmu</title>

   <script src="https://cdn.tailwindcss.com"></script>
   <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
   <link rel="icon" href="{{ asset('img/logo.png') }}">

   <style>
      html {
         scroll-behavior: smooth;
      }

      body {
         background: radial-gradient(circle at top, #ecfeff, #f8fbff);
         font-family: 'Inter', sans-serif;
      }

      .float {
         animation: float 4s ease-in-out infinite;
      }

      @keyframes float {
         0% {
            transform: translateY(0);
         }

         50% {
            transform: translateY(-14px);
         }

         100% {
            transform: translateY(0);
         }
      }

      ::-webkit-scrollbar {
         width: 0px;
         background: transparent;
      }

      body {
         scrollbar-width: none;
         -ms-overflow-style: none;
      }

      .nav-link {
         position: relative;
         padding-bottom: 6px;
         transition: 0.4s;
      }

      .nav-link::after {
         content: "";
         position: absolute;
         left: 0;
         bottom: 0;
         width: 0%;
         height: 2px;
         background: #0f9d8a;
         transition: 0.4s;
      }

      .nav-link.active::after {
         width: 100%;
      }

      .glass {
         background: rgba(255, 255, 255, 0.7);
         backdrop-filter: blur(14px);
         border: 1px solid rgba(255, 255, 255, 0.4);
      }

      .card-hover {
         transition: 0.4s;
      }

      .card-hover:hover {
         transform: translateY(-12px) scale(1.03);
      }

      @keyframes bounce-in {
         0% {
            transform: scale(0.8);
            opacity: 0;
         }
         50% {
            transform: scale(1.05);
         }
         100% {
            transform: scale(1);
            opacity: 1;
         }
      }

      .animate-bounce-in {
         animation: bounce-in 0.3s ease-out;
      }

      /* Scroll Progress Bar */
      .scroll-progress {
         position: fixed;
         top: 0;
         left: 0;
         width: 0%;
         height: 3px;
         background: linear-gradient(90deg, #0f9d8a, #14b8a6);
         z-index: 9999;
         transition: width 0.1s ease;
      }

      /* Sticky Header */
      .navbar-sticky {
         position: fixed;
         top: 0;
         left: 50%;
         transform: translateX(-50%);
         transition: all 0.3s ease;
      }

      .navbar-scrolled {
         top: 8px;
         box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      }

      /* Mobile Menu */
      .mobile-menu {
         transform: translateX(100%);
         transition: transform 0.3s ease;
      }

      .mobile-menu.active {
         transform: translateX(0);
      }

      /* Search Bar Animation */
      .search-expanded {
         width: 300px;
      }

      @media (max-width: 768px) {
         .search-expanded {
            width: 200px;
         }
      }
   </style>
</head>

<body class="antialiased text-slate-800">

   <!-- SCROLL PROGRESS BAR -->
   <div class="scroll-progress" id="scrollProgress"></div>

   <!-- NAVBAR -->
   <nav class="navbar-sticky top-4 w-[95%] max-w-7xl 
  glass rounded-2xl shadow-xl z-50" id="navbar">
      <div class="px-6 py-4 relative flex items-center justify-between">

         <!-- LOGO -->
         <div class="flex items-center gap-3">
            <img src="img/logo.png" class="w-[48px] h-[48px] rounded-xl shadow">
            <span class="text-lg font-extrabold tracking-wide text-[#0f9d8a]">
               Cakrawala Ilmu
            </span>
         </div>

         <!-- DESKTOP MENU (CENTER) -->
         <ul class="hidden lg:flex items-center gap-10 
            text-sm font-medium text-slate-600
            absolute left-1/2 -translate-x-1/2">
            <li><a href="#home" class="nav-link active">Home</a></li>
            <li><a href="#about" class="nav-link">About</a></li>
            <li><a href="#library" class="nav-link">Library</a></li>
         </ul>

         <!-- RIGHT SIDE -->
         <div class="flex items-center gap-3">
            <!-- Sign In & Sign Up Buttons (Desktop) -->
            <div class="hidden md:flex items-center gap-3">
               <a href="{{ route('login') }}" id="signInBtn">
                  <button class="flex items-center gap-2
                  bg-[#0f9d8a] text-white border-2 border-[#0f9d8a]
                  px-5 py-2 rounded-full
                  text-sm font-semibold
                  shadow-lg
                  w-[120px] justify-center
                  transition-all duration-200 ease-in-out">
                     <i class="ri-login-box-line"></i> Sign In
                  </button>
               </a>
               <a href="{{ route('register') }}" id="signUpBtn">
                  <button class="flex items-center gap-2
                  border-2 border-[#0f9d8a] text-[#0f9d8a] bg-white
                  px-5 py-2 rounded-full
                  text-sm font-semibold shadow-lg
                  w-[120px] justify-center
                  transition-all duration-200 ease-in-out">
                     <i class="ri-user-add-line"></i> Sign Up
                  </button>
               </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button onclick="toggleMobileMenu()" class="md:hidden p-2 hover:bg-gray-100 rounded-xl transition">
               <i class="ri-menu-line text-2xl text-gray-700"></i>
            </button>
         </div>
      </div>
   </nav>

   <!-- MOBILE MENU -->
   <div class="mobile-menu fixed top-0 right-0 w-[280px] h-full bg-white shadow-2xl z-[60] md:hidden" id="mobileMenu">
      <div class="p-6">
         <div class="flex items-center justify-between mb-8">
            <h3 class="text-xl font-bold text-[#0f9d8a]">Menu</h3>
            <button onclick="toggleMobileMenu()" class="p-2 hover:bg-gray-100 rounded-xl transition">
               <i class="ri-close-line text-2xl text-gray-700"></i>
            </button>
         </div>

         <!-- Mobile Search -->
         <div class="mb-6">
            <div class="relative">
               <input type="text" placeholder="Cari buku..."
                  class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0f9d8a]">
               <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
         </div>

         <!-- Mobile Nav Links -->
         <ul class="space-y-2 mb-6">
            <li><a href="#home" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl hover:bg-gray-50 font-medium text-gray-700">Home</a></li>
            <li><a href="#about" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl hover:bg-gray-50 font-medium text-gray-700">About</a></li>
            <li><a href="#library" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl hover:bg-gray-50 font-medium text-gray-700">Library</a></li>
         </ul>

         <!-- Mobile Buttons -->
         <div class="space-y-3">
            <a href="{{ route('login') }}" class="block">
               <button class="w-full flex items-center justify-center gap-2 bg-[#0f9d8a] text-white px-5 py-3 rounded-xl font-semibold">
                  <i class="ri-login-box-line"></i> Sign In
               </button>
            </a>
            <a href="{{ route('register') }}" class="block">
               <button class="w-full flex items-center justify-center gap-2 border-2 border-[#0f9d8a] text-[#0f9d8a] px-5 py-3 rounded-xl font-semibold">
                  <i class="ri-user-add-line"></i> Sign Up
               </button>
            </a>
         </div>

         <!-- Mobile Stats -->
         <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="grid grid-cols-3 gap-4 text-center text-xs">
               <div>
                  <div class="text-2xl font-bold text-[#0f9d8a]">1000+</div>
                  <div class="text-gray-600">Buku</div>
               </div>
               <div>
                  <div class="text-2xl font-bold text-[#0f9d8a]">500+</div>
                  <div class="text-gray-600">Member</div>
               </div>
               <div>
                  <div class="text-2xl font-bold text-[#0f9d8a]">2000+</div>
                  <div class="text-gray-600">Peminjaman</div>
               </div>
            </div>
         </div>
      </div>
   </div>

   <!-- Mobile Menu Overlay -->
   <div class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-[55]" id="mobileOverlay" onclick="toggleMobileMenu()"></div>

   <!-- HOME -->
   <section id="home" class="h-screen pt-32 flex items-center
  bg-gradient-to-br from-[#ecfeff] via-[#f0fdfa] to-white">

      <div class="max-w-7xl mx-auto px-6
  grid md:grid-cols-2 gap-14 items-center">

         <div class="space-y-7">
            <h1 class="text-5xl xl:text-5xl font-extrabold leading-tight">
               Platform Digital <br>
               <span class="text-[#0f9d8a]">
                  Perpustakaan Modern
               </span>
            </h1>

            <p class="text-slate-600 text-lg max-w-md">
               Kelola buku, anggota, dan peminjaman dalam satu sistem
               terpadu yang cepat, modern, dan profesional.
            </p>

            <a href="#library">
               <button class="mt-4 px-8 py-3 rounded-xl
               bg-[#0f9d8a] hover:bg-[#0c7f70]
               text-white font-semibold shadow-lg
               hover:shadow-2xl hover:scale-105 transition">
                  Mulai Sekarang →
               </button>
            </a>
         </div>

         <div class="flex justify-center">
            <img src="img/hero.png" class="w-[320px] md:w-[490px] float
            drop-shadow-[0_40px_60px_rgba(15,157,138,0.35)]">
         </div>
      </div>
   </section>

   <!-- ABOUT -->
   <section id="about" class="min-h-screen pt-24 flex items-center">

      <div class="max-w-6xl mx-auto px-6 w-full">
         <h1 class="text-5xl font-extrabold text-center mb-14">
            Tentang <span class="text-[#0f9d8a]">Produk</span>
         </h1>

         <div class="glass rounded-3xl shadow-2xl
  p-14 grid md:grid-cols-3 gap-10 items-center">

            <div class="flex justify-center">
               <img src="img/logo.png" class="w-48 drop-shadow-xl">
            </div>

            <div class="md:col-span-2 space-y-6 text-gray-600 text-lg">
               <p>
                  <strong>Cakrawala Ilmu</strong> adalah platform
                  perpustakaan digital berbasis web yang dirancang
                  dengan pendekatan modern layaknya produk startup.
               </p>

               <p>
                  Sistem ini membantu institusi pendidikan
                  mengelola data buku, anggota, serta proses
                  peminjaman secara cepat, aman, dan profesional.
               </p>
            </div>
         </div>
      </div>
   </section>

   <!-- LIBRARY -->
   <section id="library" class="pt-24 pb-20">
      <div class="text-center mb-12 mt-8">
         <h1 class="text-5xl font-extrabold">
            Koleksi <span class="text-[#0f9d8a]">Favorit</span>
         </h1>
         <p class="text-gray-600 mt-4 max-w-xl mx-auto text-lg">
            Buku favorit pilihan dengan kualitas konten terbaik.
         </p>
      </div>

      <div class="max-w-6xl mx-auto px-6
  grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

         <!-- CARD 1 -->
         <div class="group relative bg-white rounded-xl 
      shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden flex flex-col">

            <div class="absolute top-2 left-2 z-10 
        bg-yellow-400 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-md">
               Rekomendasi
            </div>

            <div class="absolute top-2 right-2 z-10 
        bg-white/90 backdrop-blur-sm p-1.5 rounded-full shadow-md cursor-pointer hover:scale-110 hover:bg-red-50 transition">
               <i class="ri-heart-line text-red-500 text-sm"></i>
            </div>

            <div class="h-[160px] bg-gradient-to-br from-emerald-50 to-cyan-50 
        flex items-center justify-center p-4">
               <img src="img/bumi manusia.jpg" class="h-[130px] object-contain drop-shadow-2xl 
        group-hover:scale-110 transition-transform duration-300">
            </div>

            <div class="p-3.5 flex-1 flex flex-col justify-between bg-white">

               <div class="space-y-1.5">
                  <h3 class="font-bold text-sm text-slate-800 line-clamp-1">
                     Bumi Manusia
                  </h3>
                  <p class="text-xs text-slate-500 line-clamp-1">
                     Pramoedya Ananta Toer
                  </p>

                  <div class="flex justify-center gap-0.5 text-yellow-400 text-sm">
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                  </div>

                  <p class="text-[10px] text-slate-400 text-center">
                     535 Halaman
                  </p>
               </div>

               <button onclick="showLoginAlert()" class="mt-3 w-full py-2 rounded-lg font-semibold text-xs text-white
               bg-[#0f9d8a] hover:bg-[#0c7f70]
               transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5">
                  Lihat Detail
               </button>
            </div>
         </div>

         <!-- CARD 2 -->
         <div class="group relative bg-white rounded-xl 
         shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden flex flex-col">

            <div class="absolute top-2 left-2 z-10 
            bg-yellow-400 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-md">
               Rekomendasi
            </div>

            <div class="absolute top-2 right-2 z-10 
            bg-white/90 backdrop-blur-sm p-1.5 rounded-full shadow-md cursor-pointer hover:scale-110 hover:bg-red-50 transition">
               <i class="ri-heart-line text-red-500 text-sm"></i>
            </div>

            <div class="h-[160px] bg-gradient-to-br from-emerald-50 to-cyan-50 
            flex items-center justify-center p-4">
               <img src="img/laut bercerita.jpg" class="h-[130px] object-contain drop-shadow-2xl 
            group-hover:scale-110 transition-transform duration-300">
            </div>

            <div class="p-3.5 flex-1 flex flex-col justify-between bg-white">

               <div class="space-y-1.5">
                  <h3 class="font-bold text-sm text-slate-800 line-clamp-1">
                     Laut Bercerita
                  </h3>
                  <p class="text-xs text-slate-500 line-clamp-1">
                     Leila S. Chudori
                  </p>

                  <div class="flex justify-center gap-0.5 text-yellow-400 text-sm">
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                  </div>

                  <p class="text-[10px] text-slate-400 text-center">
                     394 Halaman
                  </p>
               </div>

               <button onclick="showLoginAlert()" class="mt-3 w-full py-2 rounded-lg font-semibold text-xs text-white
                bg-[#0f9d8a] hover:bg-[#0c7f70]
                transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5">
                  Lihat Detail
               </button>

            </div>
         </div>

         <!-- CARD 3 -->
         <div class="group relative bg-white rounded-xl 
         shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden flex flex-col">

            <div class="absolute top-2 left-2 z-10 
            bg-yellow-400 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-md">
               Rekomendasi
            </div>

            <div class="absolute top-2 right-2 z-10 
            bg-white/90 backdrop-blur-sm p-1.5 rounded-full shadow-md cursor-pointer hover:scale-110 hover:bg-red-50 transition">
               <i class="ri-heart-line text-red-500 text-sm"></i>
            </div>

            <div class="h-[160px] bg-gradient-to-br from-emerald-50 to-cyan-50 
            flex items-center justify-center p-4">
               <img src="img/laut bercerita.jpg" class="h-[130px] object-contain drop-shadow-2xl 
            group-hover:scale-110 transition-transform duration-300">
            </div>

            <div class="p-3.5 flex-1 flex flex-col justify-between bg-white">

               <div class="space-y-1.5">
                  <h3 class="font-bold text-sm text-slate-800 line-clamp-1">
                     Laut Bercerita
                  </h3>
                  <p class="text-xs text-slate-500 line-clamp-1">
                     Leila S. Chudori
                  </p>

                  <div class="flex justify-center gap-0.5 text-yellow-400 text-sm">
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                  </div>

                  <p class="text-[10px] text-slate-400 text-center">
                     394 Halaman
                  </p>
               </div>

               <button onclick="showLoginAlert()" class="mt-3 w-full py-2 rounded-lg font-semibold text-xs text-white
               bg-[#0f9d8a] hover:bg-[#0c7f70]
               transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5">
                  Lihat Detail
               </button>

            </div>
         </div>

         <!-- CARD 4 -->
         <div class="group relative bg-white rounded-xl 
         shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden flex flex-col">

            <div class="absolute top-2 left-2 z-10 
            bg-yellow-400 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-md">
               Rekomendasi
            </div>

            <div class="absolute top-2 right-2 z-10 
            bg-white/90 backdrop-blur-sm p-1.5 rounded-full shadow-md cursor-pointer hover:scale-110 hover:bg-red-50 transition">
               <i class="ri-heart-line text-red-500 text-sm"></i>
            </div>

            <div class="h-[160px] bg-gradient-to-br from-emerald-50 to-cyan-50 
            flex items-center justify-center p-4">
               <img src="img/laut bercerita.jpg" class="h-[130px] object-contain drop-shadow-2xl 
            group-hover:scale-110 transition-transform duration-300">
            </div>

            <div class="p-3.5 flex-1 flex flex-col justify-between bg-white">

               <div class="space-y-1.5">
                  <h3 class="font-bold text-sm text-slate-800 line-clamp-1">
                     Laut Bercerita
                  </h3>
                  <p class="text-xs text-slate-500 line-clamp-1">
                     Leila S. Chudori
                  </p>

                  <div class="flex justify-center gap-0.5 text-yellow-400 text-sm">
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                     <i class="ri-star-fill"></i>
                  </div>

                  <p class="text-[10px] text-slate-400 text-center">
                     394 Halaman
                  </p>
               </div>

               <button onclick="showLoginAlert()" class="mt-3 w-full py-2 rounded-lg font-semibold text-xs text-white
               bg-[#0f9d8a] hover:bg-[#0c7f70]
               transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5">
                  Lihat Detail
               </button>

            </div>
         </div>

      </div>
   </section>

   <!-- MODAL -->
   <div id="modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden
flex items-center justify-center z-50">

      <div class="bg-white/90 backdrop-blur-xl 
rounded-3xl max-w-lg w-full mx-4 p-8 relative shadow-2xl">

         <button onclick="closeModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
            <i class="ri-close-line text-2xl"></i>
         </button>

         <div class="flex gap-6">
            <img id="modalImage" class="w-32 h-44 object-cover rounded-xl shadow-xl">

            <div>
               <h2 id="modalTitle" class="text-2xl font-bold"></h2>
               <p id="modalAuthor" class="text-sm text-gray-500"></p>
               <p id="modalDesc" class="text-gray-600 mt-4 text-sm leading-relaxed"></p>
            </div>
         </div>

         <button onclick="closeModal()" class="mt-6 w-full bg-slate-100 py-2.5 rounded-xl
         font-semibold hover:bg-slate-200 transition">
            Tutup
         </button>
      </div>
   </div>

   <!-- SCRIPT NAV -->
   <script>
      // Active Nav Link
      const links = document.querySelectorAll(".nav-link");
      window.addEventListener("scroll", () => {
         let fromTop = window.scrollY + 150;
         links.forEach(link => {
            let section = document.querySelector(link.getAttribute("href"));
            if (section.offsetTop <= fromTop &&
               section.offsetTop + section.offsetHeight > fromTop) {
               link.classList.add("active");
            } else {
               link.classList.remove("active");
            }
         });
      });

      // Scroll Progress Bar
      window.addEventListener('scroll', () => {
         const scrollProgress = document.getElementById('scrollProgress');
         const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
         const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
         const scrollPercentage = (scrollTop / scrollHeight) * 100;
         
         // Jika sudah scroll 90% atau lebih, set ke 100%
         if (scrollPercentage >= 90) {
            scrollProgress.style.width = '100%';
         } else {
            scrollProgress.style.width = scrollPercentage + '%';
         }
      });

      // Sticky Navbar with Shadow
      const navbar = document.getElementById('navbar');
      window.addEventListener('scroll', () => {
         if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
         } else {
            navbar.classList.remove('navbar-scrolled');
         }
      });

      // Toggle Search Bar
      function toggleSearch() {
         const searchInput = document.getElementById('searchInput');
         if (searchInput.classList.contains('w-0')) {
            searchInput.classList.remove('w-0', 'opacity-0');
            searchInput.classList.add('search-expanded', 'opacity-100');
            searchInput.focus();
         } else {
            searchInput.classList.add('w-0', 'opacity-0');
            searchInput.classList.remove('search-expanded', 'opacity-100');
         }
      }

      // Mobile Menu Toggle
      function toggleMobileMenu() {
         const mobileMenu = document.getElementById('mobileMenu');
         const mobileOverlay = document.getElementById('mobileOverlay');
         
         mobileMenu.classList.toggle('active');
         
         if (mobileMenu.classList.contains('active')) {
            mobileOverlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
         } else {
            mobileOverlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
         }
      }

      // Counter Animation
      const counters = document.querySelectorAll('.counter');
      let counterAnimated = false;

      const animateCounters = () => {
         counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const duration = 2000; // 2 seconds
            const increment = target / (duration / 16); // 60fps
            let current = 0;

            const updateCounter = () => {
               current += increment;
               if (current < target) {
                  counter.textContent = Math.floor(current);
                  requestAnimationFrame(updateCounter);
               } else {
                  counter.textContent = target;
               }
            };

            updateCounter();
         });
      };

      // Trigger counter animation when navbar is visible
      window.addEventListener('scroll', () => {
         if (!counterAnimated && window.scrollY < 500) {
            animateCounters();
            counterAnimated = true;
         }
      });

      // Animate on page load
      window.addEventListener('load', () => {
         setTimeout(animateCounters, 500);
         counterAnimated = true;
      });

      // Button hover effect - Fast and Responsive
      const signInBtn = document.getElementById('signInBtn');
      const signUpBtn = document.getElementById('signUpBtn');
      const signInButton = signInBtn.querySelector('button');
      const signUpButton = signUpBtn.querySelector('button');

      // Fungsi untuk mengubah style dengan cepat
      function setGreenStyle(button) {
         button.style.backgroundColor = '#0f9d8a';
         button.style.color = 'white';
         button.style.borderColor = '#0f9d8a';
         button.style.transform = 'scale(1.05)';
      }

      function setWhiteStyle(button) {
         button.style.backgroundColor = 'white';
         button.style.color = '#0f9d8a';
         button.style.borderColor = '#0f9d8a';
         button.style.transform = 'scale(1)';
      }

      // Sign In hover: Sign In jadi hijau, Sign Up jadi putih
      signInBtn.addEventListener('mouseenter', () => {
         setGreenStyle(signInButton);
         setWhiteStyle(signUpButton);
      });

      signInBtn.addEventListener('mouseleave', () => {
         setGreenStyle(signInButton); // Tetap hijau (default)
         setWhiteStyle(signUpButton); // Tetap putih (default)
      });

      // Sign Up hover: Sign Up jadi hijau, Sign In jadi putih
      signUpBtn.addEventListener('mouseenter', () => {
         setGreenStyle(signUpButton);
         setWhiteStyle(signInButton);
      });

      signUpBtn.addEventListener('mouseleave', () => {
         setWhiteStyle(signUpButton); // Kembali putih (default)
         setGreenStyle(signInButton); // Kembali hijau (default)
      });
   </script>

   <!-- SCRIPT MODAL -->
   <script>
      const modal = document.getElementById('modal');
      const modalTitle = document.getElementById('modalTitle');
      const modalAuthor = document.getElementById('modalAuthor');
      const modalDesc = document.getElementById('modalDesc');
      const modalImage = document.getElementById('modalImage');

      function openModal(title, author, desc, image) {
         modalTitle.innerText = title;
         modalAuthor.innerText = author;
         modalDesc.innerText = desc;
         modalImage.src = image;
         modal.classList.remove('hidden');
      }
      function closeModal() {
         modal.classList.add('hidden');
      }

      // Function to show login alert
      function showLoginAlert() {
         const alertModal = document.createElement('div');
         alertModal.className = 'fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50';
         alertModal.innerHTML = `
            <div class="bg-white rounded-3xl max-w-md w-full mx-4 p-8 text-center shadow-2xl animate-bounce-in">
               <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <i class="ri-lock-line text-4xl text-red-500"></i>
               </div>
               <h2 class="text-2xl font-bold text-gray-800 mb-3">Login Required</h2>
               <p class="text-gray-600 mb-6">Anda harus login terlebih dahulu untuk membaca buku ini.</p>
               <div class="flex gap-3">
                  <button onclick="this.closest('.fixed').remove()" 
                     class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-xl font-semibold transition">
                     Batal
                  </button>
                  <a href="{{ route('login') }}" class="flex-1">
                     <button class="w-full bg-[#0f9d8a] hover:bg-[#0c7f70] text-white py-3 rounded-xl font-semibold transition">
                        Login Sekarang
                     </button>
                  </a>
               </div>
            </div>
         `;
         document.body.appendChild(alertModal);
      }
   </script>

</body>

</html>

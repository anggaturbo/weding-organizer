<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zule Rias</title>
  @vite('resources/css/app.css')
  <style>
    html { scroll-behavior: smooth; }
  </style>
</head>
<body class="font-sans bg-gray-50 text-gray-800">

  <!-- Navbar -->
  <header class="bg-white/90 backdrop-blur shadow fixed w-full top-0 left-0 z-50">
    <div class="container mx-auto flex items-center justify-between px-4 py-3">
      <div class="text-2xl font-bold text-orange-500 tracking-wide">ZULE<span class="text-gray-800">RIAS</span></div>
      <button id="menu-btn" class="md:hidden block focus:outline-none">
        <svg class="w-7 h-7 text-gray-800" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round"
                d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
      <nav class="hidden md:flex space-x-8 font-medium">
        <a href="#tentang" class="hover:text-orange-500 transition">Tentang Kami</a>
        <a href="#layanan" class="hover:text-orange-500 transition">Layanan</a>
        <a href="#paket" class="hover:text-orange-500 transition">Paket</a>
        <a href="#testimonial" class="hover:text-orange-500 transition">Testimonial</a>
        <a href="#galeri" class="hover:text-orange-500 transition">Galeri</a>
        <a href="#kontak" class="hover:text-orange-500 transition">Kontak</a>
      </nav>
    </div>
    <div id="mobile-menu" class="hidden md:hidden bg-white shadow">
      <nav class="flex flex-col space-y-3 px-4 py-4 font-medium">
        <a href="#tentang" class="hover:text-orange-500">Tentang Kami</a>
        <a href="#layanan" class="hover:text-orange-500">Layanan</a>
        <a href="#paket" class="hover:text-orange-500">Paket</a>
        <a href="#testimonial" class="hover:text-orange-500">Testimonial</a>
        <a href="#galeri" class="hover:text-orange-500">Galeri</a>
        <a href="#kontak" class="hover:text-orange-500">Kontak</a>
      </nav>
    </div>
  </header>
  <!-- Script toggle menu -->
<script>
  const menuBtn = document.getElementById("menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");
  const menuLinks = mobileMenu.querySelectorAll("a"); // ambil semua link di mobile menu

  // Toggle buka/tutup menu
  menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
  });

  // Kalau klik salah satu link, menu otomatis ditutup
  menuLinks.forEach(link => {
    link.addEventListener("click", () => {
      mobileMenu.classList.add("hidden");
    });
  });
</script>

<!-- HERO SECTION -->
<section class="h-screen flex items-center bg-white relative overflow-hidden">
  <style>
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-12px); }
    }
    @keyframes bounceSlow {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }
  </style>

  <div class="container mx-auto px-6 md:px-12 flex flex-col md:flex-row items-center justify-between gap-12">

    <!-- Image (mobile: urutan 1, desktop: urutan 2) -->
    <div class="md:w-1/2 flex justify-center relative order-1 md:order-2">
      <!-- Lingkaran background dekorasi -->
      <div class="absolute w-80 h-80 bg-pink-400/20 rounded-full blur-3xl animate-pulse"></div>
      <div class="absolute w-60 h-60 bg-pink-200/40 rounded-full blur-2xl animate-[bounceSlow_6s_ease-in-out_infinite]"></div>

      <!-- Foto utama -->
      <img src="{{ asset('ASET/2.jpeg') }}" alt="Wedding Organizer"
           class="relative w-80 md:w-[450px] rounded-2xl shadow-2xl animate-[float_4s_ease-in-out_infinite]">
    </div>

    <!-- Text (mobile: urutan 2, desktop: urutan 1) -->
    <div class="md:w-1/2 text-center md:text-left order-2 md:order-1">
      <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-6 animate-[fadeInDown_1s_ease-in-out]">
        Wujudkan Hari Spesial Anda dengan <span class="text-orange-500">Zule Rias</span>
      </h1>
      <p class="text-lg md:text-xl text-gray-700 mb-8 animate-[fadeInUp_1.2s_ease-in-out]">
        Jasa Rias dan Wedding Organizer Profesional untuk menciptakan momen tak terlupakan dalam hidup Anda.
      </p>
      <a href="#layanan"
         class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-full font-semibold shadow-lg transition transform hover:scale-105">
        Jelajahi Layanan
      </a>
    </div>

  </div>
</section>

<!-- Tentang Kami -->
<section id="tentang" class="py-20 bg-white">
  <div class="container mx-auto px-6 md:px-12">
    
    <!-- Judul -->
    <h2 class="text-3xl md:text-4xl font-bold text-center text-orange-600 mb-16">
      Tentang Kami
    </h2>

    <!-- Item 1 -->
    <div class="flex flex-col md:flex-row items-center gap-10 mb-16">
      <div class="md:w-1/2">
        <img src="/ASET/1.jpeg" alt="Tentang Kami 1" 
             class="rounded-2xl shadow-xl w-full object-cover hover:scale-105 transition transform duration-500">
      </div>
      <div class="md:w-1/2 text-gray-700 text-lg leading-relaxed">
        <h3 class="text-2xl font-semibold text-orange-500 mb-4">Rias Pengantin</h3>
        <p>
          Zule Rias menghadirkan layanan rias pengantin profesional dengan sentuhan elegan
          dan modern. Kami percaya bahwa setiap momen pernikahan harus tampil sempurna
          dan berkesan.
        </p>
      </div>
    </div>

    <!-- Item 2 (dibalik) -->
    <div class="flex flex-col md:flex-row-reverse items-center gap-10 mb-16">
      <div class="md:w-1/2">
        <img src="/ASET/2.jpeg" alt="Tentang Kami 2" 
             class="rounded-2xl shadow-xl w-full object-cover hover:scale-105 transition transform duration-500">
      </div>
      <div class="md:w-1/2 text-gray-700 text-lg leading-relaxed">
        <h3 class="text-2xl font-semibold text-orange-500 mb-4">Wedding Organizer</h3>
        <p>
          Dengan pengalaman luas, tim kami siap membantu mengatur acara pernikahan
          dari awal hingga akhir. Kami hadir untuk memastikan semua berjalan lancar
          tanpa ada detail yang terlewat.
        </p>
      </div>
    </div>

    <!-- Item 3 -->
    <div class="flex flex-col md:flex-row items-center gap-10">
      <div class="md:w-1/2">
        <img src="/ASET/paket p.jpeg" alt="Tentang Kami 3" 
             class="rounded-2xl shadow-xl w-full object-cover hover:scale-105 transition transform duration-500">
      </div>
      <div class="md:w-1/2 text-gray-700 text-lg leading-relaxed">
        <h3 class="text-2xl font-semibold text-orange-500 mb-4">Dekorasi & Konsep</h3>
        <p>
          Tidak hanya rias, kami juga menyediakan layanan dekorasi dengan konsep
          yang disesuaikan dengan keinginan Anda. Setiap detail kami tata untuk
          menciptakan suasana romantis dan indah.
        </p>
      </div>
    </div>

  </div>
</section>

  <!-- Layanan -->
<section id="layanan" class="py-20 bg-white">
  <div class="container mx-auto px-6">

    <!-- Judul -->
    <div class="text-center mb-16">
      <h2 class="text-4xl font-extrabold text-orange-600 mb-4">Layanan Kami</h2>
      <div class="w-24 h-1 bg-orange-400 mx-auto rounded-full"></div>
      <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
        Kami hadir untuk membuat setiap momen Anda lebih berkesan dengan layanan terbaik
        dari tim profesional kami.
      </p>
    </div>

    <!-- Grid Layanan -->
    <div class="grid md:grid-cols-3 gap-10">

      <!-- Item 1 -->
      <div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transform hover:-translate-y-3 transition duration-500 overflow-hidden">
        <div class="relative group">
          <img src="/ASET/layanan1.jpeg" alt="Rias Pengantin" class="h-56 w-full object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-black bg-opacity-30 opacity-0 group-hover:opacity-100 transition"></div>
        </div>
        <div class="p-6 text-center">
          <h3 class="text-2xl font-semibold text-pink-500 mb-3">Rias Pengantin</h3>
          <p class="text-gray-600">
            Paket make-up & hijab styling lengkap agar Anda tampil memesona di hari bahagia.
          </p>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transform hover:-translate-y-3 transition duration-500 overflow-hidden">
        <div class="relative group">
          <img src="/ASET/layanan2.jpeg" alt="Rias Wisuda" class="h-56 w-full object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-black bg-opacity-30 opacity-0 group-hover:opacity-100 transition"></div>
        </div>
        <div class="p-6 text-center">
          <h3 class="text-2xl font-semibold text-pink-500 mb-3">Rias Wisuda</h3>
          <p class="text-gray-600">
            Make-up simple & elegan untuk tampil percaya diri di hari kelulusan Anda.
          </p>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transform hover:-translate-y-3 transition duration-500 overflow-hidden">
        <div class="relative group">
          <img src="/ASET/layanan3.jpeg" alt="Photoshoot" class="h-56 w-full object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-black bg-opacity-30 opacity-0 group-hover:opacity-100 transition"></div>
        </div>
        <div class="p-6 text-center">
          <h3 class="text-2xl font-semibold text-pink-500 mb-3">Photoshoot</h3>
          <p class="text-gray-600">
            Make-up profesional untuk sesi foto indoor maupun outdoor yang berkesan.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

 <!-- Paket -->
<section id="paket" class="py-20 bg-gray-50 relative overflow-hidden">
  <div class="container mx-auto px-6 text-center">

    <!-- Judul -->
    <h2 class="text-3xl font-bold mb-12 text-orange-600">Pilihan Paket Pernikahan</h2>

    <!-- Grid Paket -->
    <div class="grid md:grid-cols-3 gap-8">

      <!-- Paket Silver -->
      <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 hover:scale-105 duration-300">
        <img src="/ASET/paket1.jpeg" class="h-48 w-full object-cover rounded-xl mb-6">
        <h3 class="font-semibold text-2xl mb-3 text-gray-800">Paket Silver</h3>
        <ul class="text-left text-gray-600 mb-4 space-y-2">
          <li>✅ Rias pengantin sederhana</li>
          <li>✅ Hijab styling basic</li>
          <li>✅ Dekorasi mini pelaminan</li>
          <li>✅ Dokumentasi foto standar</li>
        </ul>
        <p class="text-orange-600 font-bold text-2xl mb-4">Rp 8.000.000</p>
        <a href="#kontak" class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">Pesan Sekarang</a>
      </div>

      <!-- Paket Gold (highlighted) -->
      <div class="bg-gradient-to-b from-orange-50 to-white border-2 border-orange-400 p-8 rounded-2xl shadow-2xl transform scale-105 hover:scale-110 transition duration-300 relative">
        <span class="absolute top-0 right-0 bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">Favorit</span>
        <img src="/ASET/paket2.jpeg" class="h-48 w-full object-cover rounded-xl mb-6">
        <h3 class="font-semibold text-2xl mb-3 text-gray-800">Paket Gold</h3>
        <ul class="text-left text-gray-600 mb-4 space-y-2">
          <li>✅ Rias pengantin premium</li>
          <li>✅ Hijab styling modern</li>
          <li>✅ Dekorasi pelaminan full</li>
          <li>✅ Dokumentasi foto & video</li>
          <li>✅ MC & Wedding Organizer</li>
        </ul>
        <p class="text-orange-600 font-bold text-2xl mb-4">Rp 15.000.000</p>
        <a href="#kontak" class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">Pesan Sekarang</a>
      </div>

      <!-- Paket Platinum -->
      <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 hover:scale-105 duration-300">
        <img src="/ASET/paket3.jpeg" class="h-48 w-full object-cover rounded-xl mb-6">
        <h3 class="font-semibold text-2xl mb-3 text-gray-800">Paket Platinum</h3>
        <ul class="text-left text-gray-600 mb-4 space-y-2">
          <li>✅ Rias pengantin eksklusif</li>
          <li>✅ Hijab styling internasional</li>
          <li>✅ Dekorasi full venue</li>
          <li>✅ Dokumentasi cinematic</li>
          <li>✅ Entertainment & Wedding Planner</li>
        </ul>
        <p class="text-orange-600 font-bold text-2xl mb-4">Rp 25.000.000</p>
        <a href="#kontak" class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">Pesan Sekarang</a>
      </div>

    </div>
  </div>
</section>

<!-- Testimonial -->
<section id="testimonial" class="py-20 bg-white">
  <div class="container mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold text-orange-500 mb-12">TESTIMONI KLIEN</h2>

    <!-- Swiper -->
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">

        <!-- Item 1 -->
        <div class="swiper-slide">
          <div class="border border-orange-300 rounded-xl p-6 bg-white h-full flex flex-col items-center shadow-md hover:shadow-xl transition">
            <img src="/ASET/testi1.jpeg" alt="Rina & Ardi" class="w-20 h-20 rounded-full mb-4 object-cover border-2 border-orange-400">
            <h3 class="text-lg font-bold text-orange-500">Rina & Ardi</h3>
            <p class="text-sm text-gray-800 mb-2">Pasangan Pengantin</p>
            <p class="text-gray-600 text-sm italic">
              “Terima kasih tim Wedding Organizer, dekorasi & make-up sangat indah. Semua berjalan lancar, benar-benar hari terbaik dalam hidup kami.”
            </p>
          </div>
        </div>

        <!-- Item 2 -->
        <div class="swiper-slide">
          <div class="border border-orange-300 rounded-xl p-6 bg-white h-full flex flex-col items-center shadow-md hover:shadow-xl transition">
            <img src="/ASET/testi2.jpeg" alt="Keluarga Andini" class="w-20 h-20 rounded-full mb-4 object-cover border-2 border-orange-400">
            <h3 class="text-lg font-bold text-orange-500">Nana & Andini</h3>
            <p class="text-sm text-gray-800 mb-2">Orang Tua Mempelai</p>
            <p class="text-gray-600 text-sm italic">
              “Acara pernikahan anak kami sangat berkesan, penuh kehangatan dan tertata rapi.
              Kami tidak perlu khawatir karena semua diatur dengan baik.”
            </p>
          </div>
        </div>

        <!-- Item 3 -->
        <div class="swiper-slide">
          <div class="border border-orange-300 rounded-xl p-6 bg-white h-full flex flex-col items-center shadow-md hover:shadow-xl transition">
            <img src="/ASET/testi3.jpeg" alt="Dewi & Raka" class="w-20 h-20 rounded-full mb-4 object-cover border-2 border-orange-400">
            <h3 class="text-lg font-bold text-orange-500">Dewi & Raka</h3>
            <p class="text-sm text-gray-800 mb-2">Pengantin</p>
            <p class="text-gray-600 text-sm italic">
              “Kami puas dengan pelayanan, dari dekorasi, dokumentasi, hingga catering.
              Semua detail diperhatikan dengan penuh cinta.”
            </p>
          </div>
        </div>

        <!-- Item 4 -->
        <div class="swiper-slide">
          <div class="border border-orange-300 rounded-xl p-6 bg-white h-full flex flex-col items-center shadow-md hover:shadow-xl transition">
            <img src="/ASET/testi4.jpeg" alt="Sarah" class="w-20 h-20 rounded-full mb-4 object-cover border-2 border-orange-400">
            <h3 class="text-lg font-bold text-orange-500">Dika & Sarah</h3>
            <p class="text-sm text-gray-800 mb-2">Vendor Dekorasi</p>
            <p class="text-gray-600 text-sm italic">
              “Bekerja sama dengan tim WO ini sangat menyenangkan,
              mereka profesional dan penuh ide kreatif untuk membuat acara istimewa.”
            </p>
          </div>
        </div>

      </div>

      <!-- Pagination -->
      <div class="swiper-pagination mt-6"></div>
    </div>
  </div>
</section>

<!-- Tambahkan SwiperJS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script>
  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    breakpoints: {
      768: { slidesPerView: 2 },
      1024: { slidesPerView: 3 }
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },
  });
</script>

<!-- Galeri -->
<section id="galeri" class="py-20 bg-gradient-to-b from-white via-orange-50 to-white">
  <div class="container mx-auto px-6 text-center">
    
    <!-- Judul -->
    <h2 class="text-4xl font-bold mb-12 text-orange-600 tracking-wide">Galeri Kami</h2>

    <!-- Slider / Carousel -->
    <div class="relative w-full max-w-5xl mx-auto mb-12">
      <div class="overflow-hidden rounded-2xl shadow-xl border border-orange-100">
        <img src="/ASET/galeri1.jpeg" id="galeri-slider" 
             class="w-full h-80 md:h-[450px] object-cover transition-all duration-700 ease-in-out">
      </div>
      <!-- Tombol -->
      <button onclick="prevGaleri()" 
              class="absolute left-3 top-1/2 -translate-y-1/2 bg-orange-500 hover:bg-orange-600 text-white rounded-full shadow-lg p-3 transition">
        &#10094;
      </button>
      <button onclick="nextGaleri()" 
              class="absolute right-3 top-1/2 -translate-y-1/2 bg-orange-500 hover:bg-orange-600 text-white rounded-full shadow-lg p-3 transition">
        &#10095;
      </button>
    </div>
  </div>
</section>

<script>
  // Tambahkan daftar foto yang mau dipakai untuk slider
  const galeriImages = [
    "/ASET/galeri8.jpeg",
    "/ASET/galeri7.jpeg",
    "/ASET/galeri5.jpeg",
    "/ASET/galeri4.jpeg",
  ];

  let galeriIndex = 0;
  const galeriSlider = document.getElementById("galeri-slider");

  function showGaleri(index) {
    galeriSlider.src = galeriImages[index];
  }

  function prevGaleri() {
    galeriIndex = (galeriIndex - 1 + galeriImages.length) % galeriImages.length;
    showGaleri(galeriIndex);
  }

  function nextGaleri() {
    galeriIndex = (galeriIndex + 1) % galeriImages.length;
    showGaleri(galeriIndex);
  }
</script>


    <!-- Grid Foto -->
   <!-- Grid Foto -->
<div class="grid md:grid-cols-3 gap-6">
  <img src="/ASET/galeri1.jpeg" class="w-full h-64 object-cover rounded-2xl shadow-lg hover:scale-105 hover:shadow-2xl transition duration-500">
  <img src="/ASET/galeri9.jpeg" class="w-full h-64 object-cover rounded-2xl shadow-lg hover:scale-105 hover:shadow-2xl transition duration-500">
  <img src="/ASET/galeri3.jpeg" class="w-full h-64 object-cover rounded-2xl shadow-lg hover:scale-105 hover:shadow-2xl transition duration-500">
  <img src="/ASET/galeri4.jpeg" class="w-full h-64 object-cover rounded-2xl shadow-lg hover:scale-105 hover:shadow-2xl transition duration-500">
  <img src="/ASET/galeri5.jpeg" class="w-full h-64 object-cover rounded-2xl shadow-lg hover:scale-105 hover:shadow-2xl transition duration-500">
  <img src="/ASET/galeri6.jpeg" class="w-full h-64 object-cover rounded-2xl shadow-lg hover:scale-105 hover:shadow-2xl transition duration-500">
  <img src="/ASET/galeri7.jpeg" class="w-full h-64 object-cover rounded-2xl shadow-lg hover:scale-105 hover:shadow-2xl transition duration-500">
  <img src="/ASET/galeri8.jpeg" class="w-full h-64 object-cover rounded-2xl shadow-lg hover:scale-105 hover:shadow-2xl transition duration-500">
  <img src="/ASET/galeri10.jpeg" class="w-full h-64 object-cover rounded-2xl shadow-lg hover:scale-105 hover:shadow-2xl transition duration-500">
</div>

  </div>
</section>


<!-- Kontak / Pemesanan -->
<section id="kontak" class="py-20 bg-gray-50">
  <div class="container mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-12 text-orange-600">Form Pemesanan</h2>

    <div class="grid md:grid-cols-2 gap-12">
      
      <!-- Info -->
      <div>
        <h3 class="font-bold mb-4 text-gray-800">Hubungi Kami</h3>
        <p class="text-gray-600 mb-2"><strong>Alamat Kantor:</strong> Jl. Mawar No. 123, Jakarta</p>
        <p class="text-gray-600 mb-2"><strong>Telp/WA:</strong> 0812-3456-7890</p>
        <p class="text-gray-600 mb-6"><strong>Email:</strong> zulerias@example.com</p>
        <p class="text-gray-700">Silakan isi form di samping untuk melakukan pemesanan atau konsultasi.  
        Tim kami akan segera menghubungi Anda.</p>
      </div>

      <!-- Form Pemesanan -->
      <form class="bg-white p-6 rounded-2xl shadow space-y-4">
        <input type="text" placeholder="Nama Lengkap" required 
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">

        <input type="email" placeholder="Email" required 
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">

        <input type="tel" placeholder="Nomor HP / WA" required 
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">

        <!-- Alamat Pemesan -->
        <textarea placeholder="Alamat Lengkap (untuk pemesanan)" rows="3" required
                  class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"></textarea>

        <!-- Pilihan Paket -->
        <select required 
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">
          <option value="">Pilih Paket</option>
          <option value="Silver">Paket Silver</option>
          <option value="Gold">Paket Gold</option>
          <option value="Platinum">Paket Platinum</option>
        </select>

        <!-- Tanggal Acara -->
        <input type="date" id="tanggal_acara" required 
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">

        <textarea placeholder="Pesan Tambahan" rows="4" 
                  class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"></textarea>

        <button type="submit" 
                class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
          Kirim Pesanan
        </button>
      </form>
    </div>
  </div>
</section>

<!-- Script -->
<script>
  // Tanggal otomatis default hari ini
  document.addEventListener("DOMContentLoaded", function() {
    const today = new Date().toISOString().split("T")[0];
    document.getElementById("tanggal_acara").value = today;
  });
</script>
<!-- Footer -->
<footer class="bg-orange-500 text-white py-10">
  <div class="container mx-auto px-6 grid md:grid-cols-4 gap-8">
    
    <!-- Social Media -->
    <div>
      <h3 class="font-bold mb-4 text-black">Social Media</h3>
      <div class="grid grid-cols-4 gap-4 text-2xl">
        <a href="#" class="hover:text-black"><i class="fab fa-facebook"></i></a>
        <a href="#" class="hover:text-black"><i class="fab fa-instagram"></i></a>
        <a href="#" class="hover:text-black"><i class="fab fa-tiktok"></i></a>
        <a href="#" class="hover:text-black"><i class="fab fa-telegram"></i></a>
        <a href="#" class="hover:text-black"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="hover:text-black"><i class="fab fa-youtube"></i></a>
        <a href="#" class="hover:text-black"><i class="fab fa-twitter"></i></a>
        <a href="#" class="hover:text-black"><i class="fab fa-linkedin"></i></a>
      </div>
    </div>

    <!-- Kontak Kami -->
    <div>
      <h3 class="font-bold mb-4 text-black">Kontak Kami</h3>
      <p>(022) 8888 1999</p>
      <p>+62 857-7031-6968</p>
      <p>zulerias@example.com</p>
    </div>

    <!-- Menu -->
    <div>
      <h3 class="font-bold mb-4 text-black">Menu</h3>
      <ul class="space-y-2">
        <li><a href="#home" class="hover:text-black">Beranda</a></li>
        <li><a href="#tentang" class="hover:text-black">Tentang</a></li>
        <li><a href="#berita" class="hover:text-black">Berita</a></li>
        <li><a href="#galeri" class="hover:text-black">Galeri</a></li>
        <li><a href="#kontak" class="hover:text-black">Kontak</a></li>
      </ul>
    </div>

    <!-- Alamat -->
    <div>
      <h3 class="font-bold mb-4 text-black">Alamat</h3>
      <p><span class="font-semibold">Main Office:</span><br>Jl. Mawar No. 123, Jakarta</p>
      <p class="mt-2"><span class="font-semibold">Cabang Bandung:</span><br>Jl. Melati No. 45</p>
      <p class="mt-2"><span class="font-semibold">Cabang Surabaya:</span><br>Jl. Anggrek No. 67</p>
      <p class="mt-2"><span class="font-semibold">Cabang Singapura:</span><br>456 Alexandra Rd #04-02</p>
    </div>

  </div>

  <!-- Copyright -->
  <div class="text-center mt-10 border-t border-white/40 pt-4">
    <p>© 2025 Zule Rias. All rights reserved.</p>
  </div>
</footer>

<!-- Tambahkan FontAwesome di <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

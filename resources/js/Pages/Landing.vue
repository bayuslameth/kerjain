<template>
  <div class="min-h-screen bg-white">
    <!-- Navbar -->
    <nav class="border-b border-black px-8 py-6 flex items-center justify-between">
      <div class="text-2xl font-bold">
        KERJA<span class="text-blue">//</span>IN
      </div>
      <div class="flex gap-8 items-center">
        <Link href="#" class="text-black hover:underline hover:decoration-red">Jelajahi</Link>
        <Link href="#" class="text-black hover:underline hover:decoration-red">Cara Kerja</Link>
        <Link href="#" class="text-black hover:underline hover:decoration-red">Tentang</Link>
      </div>
      <div class="flex gap-4">
        <Link href="/login" class="border border-black px-6 py-2 text-black hover:bg-black hover:text-white">
          Masuk
        </Link>
        <Link href="/register" class="bg-blue text-white px-6 py-2 hover:bg-black">
          Daftar
        </Link>
      </div>
    </nav>

    <!-- Hero Section -->
    <div class="flex min-h-[calc(100vh-100px)]">
      <!-- Left side -->
      <div class="w-3/5 flex flex-col justify-center px-8 py-12">
        <h1 class="text-7xl font-bold leading-tight mb-6">
          Temukan Freelancer<br />
          <span class="relative">
            Terbaik
            <div class="absolute bottom-0 left-0 w-full h-1 bg-red"></div>
          </span>
          <br />
          Untuk Proyekmu.
        </h1>
        <p class="text-gray-600 text-lg mb-8 max-w-xl">
          KerjaIn menghubungkan client dengan fotografer, desainer, dan developer terbaik dalam satu platform.
        </p>
        <div class="flex gap-4">
          <Link href="#" class="bg-blue text-white px-8 py-4 font-bold hover:bg-black">
            Mulai Sekarang
          </Link>
          <Link href="#" class="border border-black px-8 py-4 text-black font-bold hover:bg-black hover:text-white">
            Lihat Layanan
          </Link>
        </div>
      </div>

      <!-- Right side - Geometric Composition -->
      <div class="w-2/5 flex flex-col justify-center items-center pr-8 py-12 relative">
        <div class="bg-blue w-full h-96 flex flex-col justify-between p-6 relative">
          <div class="text-white font-bold text-lg">#1 Marketplace Jasa</div>
          <div class="absolute bottom-0 left-0 transform -translate-x-10 -translate-y-10 w-20 h-20 bg-red"></div>
        </div>
      </div>
    </div>

    <!-- Stats Bar -->
    <div class="bg-black text-white py-12">
      <div class="max-w-7xl mx-auto px-8 flex justify-between items-center divide-x divide-gray-500">
        <div class="flex-1 text-center">
          <div class="text-3xl font-bold text-blue">2,400+</div>
          <div class="text-gray-400 text-sm">Freelancer</div>
        </div>
        <div class="flex-1 text-center">
          <div class="text-3xl font-bold text-blue">8,900+</div>
          <div class="text-gray-400 text-sm">Project Selesai</div>
        </div>
        <div class="flex-1 text-center">
          <div class="text-3xl font-bold text-blue">4.9★</div>
          <div class="text-gray-400 text-sm">Rating</div>
        </div>
        <div class="flex-1 text-center">
          <div class="text-3xl font-bold text-blue">120+</div>
          <div class="text-gray-400 text-sm">Kategori</div>
        </div>
      </div>
    </div>

    <!-- Services Section -->
    <div class="max-w-7xl mx-auto px-8 py-16">
      <div class="flex items-center gap-4 mb-2">
        <h2 class="text-4xl font-bold text-black">Layanan Populer</h2>
        <div class="w-3 h-3 bg-red"></div>
      </div>
      <p class="text-gray-600 mb-12">Temukan jasa yang kamu butuhkan</p>

      <div class="grid grid-cols-3 gap-8">
        <!-- Card 1 -->
        <div class="border border-black bg-white">
          <div class="h-1 bg-blue"></div>
          <div class="p-6">
            <div class="text-blue text-xs font-bold mb-3 border border-blue inline-block px-2 py-1">DESAIN</div>
            <h3 class="text-xl font-bold mb-2">Desain Logo</h3>
            <p class="text-gray-600 text-sm mb-4">oleh Creative Studio</p>
            <p class="text-blue font-bold text-lg mb-6">Rp 500.000</p>
            <button class="border border-black text-black w-full py-3 font-bold hover:bg-black hover:text-white">
              Pesan
            </button>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="border border-black bg-white">
          <div class="h-1 bg-red"></div>
          <div class="p-6">
            <div class="text-blue text-xs font-bold mb-3 border border-blue inline-block px-2 py-1">FOTOGRAFI</div>
            <h3 class="text-xl font-bold mb-2">Fotografi Produk</h3>
            <p class="text-gray-600 text-sm mb-4">oleh Photo Pro</p>
            <p class="text-blue font-bold text-lg mb-6">Rp 1.500.000</p>
            <button class="border border-black text-black w-full py-3 font-bold hover:bg-black hover:text-white">
              Pesan
            </button>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="border border-black bg-white">
          <div class="h-1 bg-black"></div>
          <div class="p-6">
            <div class="text-blue text-xs font-bold mb-3 border border-blue inline-block px-2 py-1">DEVELOPMENT</div>
            <h3 class="text-xl font-bold mb-2">Pengembangan Web</h3>
            <p class="text-gray-600 text-sm mb-4">oleh Dev Team</p>
            <p class="text-blue font-bold text-lg mb-6">Rp 5.000.000</p>
            <button class="border border-black text-black w-full py-3 font-bold hover:bg-black hover:text-white">
              Pesan
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- How It Works Section -->
    <div class="bg-black text-white py-16">
      <div class="max-w-7xl mx-auto px-8">
        <h2 class="text-4xl font-bold text-white mb-16">Cara Kerja</h2>
        <div class="relative flex justify-between items-start">
          <!-- Connecting line -->
          <div class="absolute top-12 left-0 right-0 h-px bg-blue"></div>

          <!-- Step 1 -->
          <div class="flex-1 relative z-10">
            <div class="text-red text-6xl font-bold mb-4">01</div>
            <h3 class="text-xl font-bold text-white mb-2">Cari Layanan</h3>
            <p class="text-gray-400">Temukan freelancer atau layanan yang sesuai dengan kebutuhan proyek Anda.</p>
          </div>

          <!-- Step 2 -->
          <div class="flex-1 relative z-10">
            <div class="text-red text-6xl font-bold mb-4">02</div>
            <h3 class="text-xl font-bold text-white mb-2">Booking Freelancer</h3>
            <p class="text-gray-400">Lakukan booking dan sepakati detail project dengan freelancer pilihan Anda.</p>
          </div>

          <!-- Step 3 -->
          <div class="flex-1 relative z-10">
            <div class="text-red text-6xl font-bold mb-4">03</div>
            <h3 class="text-xl font-bold text-white mb-2">Terima Hasil Kerja</h3>
            <p class="text-gray-400">Terima hasil kerja berkualitas tinggi dari freelancer berpengalaman.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA Banner -->
    <div class="bg-blue text-white py-16">
      <div class="max-w-7xl mx-auto px-8 flex justify-between items-center">
        <div>
          <h2 class="text-4xl font-bold mb-4">Siap memulai<br />proyek impianmu?</h2>
        </div>
        <div class="flex gap-4">
          <Link href="/register" class="bg-white text-black px-8 py-4 font-bold hover:bg-gray-200">
            Daftar Sekarang
          </Link>
          <button class="border-2 border-white text-white px-8 py-4 font-bold hover:bg-white hover:text-blue">
            Pelajari Lebih
          </button>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black text-white border-t border-gray-700">
      <div class="max-w-7xl mx-auto px-8 py-12">
        <div class="flex justify-between items-center mb-8">
          <div class="text-2xl font-bold">
            KERJA<span class="text-blue">//</span>IN
          </div>
          <div class="flex gap-8">
            <Link href="#" class="text-gray-400 hover:text-white">Tentang</Link>
            <Link href="#" class="text-gray-400 hover:text-white">Layanan</Link>
            <Link href="#" class="text-gray-400 hover:text-white">Kontak</Link>
            <Link href="#" class="text-gray-400 hover:text-white">Blog</Link>
          </div>
          <div class="flex gap-4">
            <a href="#" class="text-gray-400 hover:text-white">F</a>
            <a href="#" class="text-gray-400 hover:text-white">T</a>
            <a href="#" class="text-gray-400 hover:text-white">I</a>
          </div>
        </div>
        <div class="border-t border-gray-700 pt-8">
          <p class="text-gray-500 text-sm">© 2026 KerjaIn. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>

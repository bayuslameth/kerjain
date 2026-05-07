<template>
  <div class="flex min-h-screen">
    <!-- Left Panel - White Background with Form -->
    <div class="w-1/2 bg-white flex flex-col justify-center items-center px-12 py-12">
      <div class="w-full max-w-md">
        <h2 class="text-2xl font-bold text-black mb-2">Buat Akun Baru</h2>
        <p class="text-gray-600 text-sm mb-8">
          Sudah punya akun? <Link href="/login" class="text-blue font-bold">Masuk</Link>
        </p>

        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Role Selector -->
          <div class="flex gap-4">
            <button
              type="button"
              @click="form.role = 'client'"
              :class="[
                'flex-1 py-3 font-bold transition',
                form.role === 'client'
                  ? 'bg-blue text-white'
                  : 'bg-white border border-black text-black'
              ]"
            >
              Saya Client
            </button>
            <button
              type="button"
              @click="form.role = 'freelancer'"
              :class="[
                'flex-1 py-3 font-bold transition',
                form.role === 'freelancer'
                  ? 'bg-blue text-white'
                  : 'bg-white border border-black text-black'
              ]"
            >
              Saya Freelancer
            </button>
          </div>

          <!-- Nama Lengkap -->
          <div>
            <label class="block text-black font-bold mb-2">Nama Lengkap</label>
            <input
              v-model="form.name"
              type="text"
              placeholder="Nama Anda"
              class="w-full border border-black px-4 py-3 text-base focus:outline-none focus:ring-1 focus:ring-blue bg-white"
            />
          </div>

          <!-- Email -->
          <div>
            <label class="block text-black font-bold mb-2">Email</label>
            <input
              v-model="form.email"
              type="email"
              placeholder="nama@email.com"
              class="w-full border border-black px-4 py-3 text-base focus:outline-none focus:ring-1 focus:ring-blue bg-white"
            />
          </div>

          <!-- Password -->
          <div>
            <label class="block text-black font-bold mb-2">Password</label>
            <input
              v-model="form.password"
              type="password"
              placeholder="••••••••"
              class="w-full border border-black px-4 py-3 text-base focus:outline-none focus:ring-1 focus:ring-blue bg-white"
            />
          </div>

          <!-- Confirm Password -->
          <div>
            <label class="block text-black font-bold mb-2">Konfirmasi Password</label>
            <input
              v-model="form.password_confirmation"
              type="password"
              placeholder="••••••••"
              class="w-full border border-black px-4 py-3 text-base focus:outline-none focus:ring-1 focus:ring-blue bg-white"
            />
          </div>

          <!-- Terms Checkbox -->
          <div class="flex items-start">
            <input type="checkbox" id="terms" class="w-4 h-4 accent-blue mt-1" required />
            <label for="terms" class="ml-3 text-black text-sm">
              Saya setuju dengan <span class="font-bold">Syarat & Ketentuan</span>
            </label>
          </div>

          <!-- Register Button -->
          <button
            type="submit"
            class="w-full bg-blue text-white py-4 font-bold text-base hover:bg-black transition"
          >
            Buat Akun
          </button>
        </form>

        <!-- Divider -->
        <div class="flex items-center my-8">
          <div class="flex-1 border-t border-gray-300"></div>
          <span class="px-4 text-gray-500 text-sm">atau daftar dengan</span>
          <div class="flex-1 border-t border-gray-300"></div>
        </div>

        <!-- Google OAuth Button -->
        <!-- TODO: implement Google OAuth -->
        <button
          class="w-full bg-white border border-black px-4 py-3 flex items-center justify-center gap-3 hover:bg-gray-50 transition"
        >
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none" />
            <text x="50%" y="50%" text-anchor="middle" dy="0.3em" font-weight="bold" font-size="6" fill="currentColor">
              G
            </text>
          </svg>
          <span class="text-black font-bold">Lanjutkan dengan Google</span>
        </button>
      </div>
    </div>

    <!-- Right Panel - Blue Background -->
    <div class="w-1/2 bg-blue flex flex-col justify-center items-start px-12 py-12 relative">
      <h1 class="text-5xl font-bold text-white leading-tight">
        Bergabung<br />
        Bersama<br />
        2,400+<br />
        Freelancer.
      </h1>
      <p class="text-white opacity-70 mt-6">
        Temukan peluang kerja terbaik atau temukan talent terbaik untuk project Anda.
      </p>

      <!-- Decorative elements -->
      <div class="absolute bottom-8 right-8">
        <div class="absolute w-40 h-40 bg-red"></div>
        <div class="absolute bottom-32 right-40 w-20 h-20 bg-black"></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = ref({
  role: 'client',
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});

const handleSubmit = () => {
  // Form submission logic will be implemented later
  console.log('Registration form submitted:', form.value);
};
</script>

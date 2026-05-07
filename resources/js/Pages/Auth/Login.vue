<template>
  <div class="flex min-h-screen">
    <!-- Left Panel - Black Background -->
    <div class="w-1/2 bg-black flex flex-col justify-center items-start px-12 py-12 relative">
      <h1 class="text-6xl font-bold text-white leading-tight mb-6">
        Selamat<br />
        Datang<br />
        Kembali.
      </h1>
      <p class="text-gray-400">Platform freelancer terbaik di Indonesia.</p>

      <!-- Decorative elements -->
      <div class="absolute bottom-8 left-8">
        <div class="absolute w-32 h-32 bg-red"></div>
        <div class="absolute bottom-16 left-32 w-16 h-16 bg-blue"></div>
      </div>
    </div>

    <!-- Right Panel - White Background with Form -->
    <div class="w-1/2 bg-white flex flex-col justify-center items-center px-12 py-12">
      <div class="w-full max-w-md">
        <h2 class="text-2xl font-bold text-black mb-2">Masuk ke KerjaIn</h2>
        <p class="text-gray-600 text-sm mb-8">
          Belum punya akun? <Link href="/register" class="text-blue font-bold">Daftar di sini</Link>
        </p>

        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Email Field -->
          <div>
            <label class="block text-black font-bold mb-2">Email</label>
            <input
              v-model="form.email"
              type="email"
              placeholder="nama@email.com"
              class="w-full border border-black px-4 py-3 text-base focus:outline-none focus:ring-1 focus:ring-blue bg-white"
            />
          </div>

          <!-- Password Field -->
          <div>
            <div class="flex justify-between items-center mb-2">
              <label class="block text-black font-bold">Password</label>
              <Link href="#" class="text-red text-sm font-bold">Lupa password?</Link>
            </div>
            <input
              v-model="form.password"
              type="password"
              placeholder="••••••••"
              class="w-full border border-black px-4 py-3 text-base focus:outline-none focus:ring-1 focus:ring-blue bg-white"
            />
          </div>

          <!-- Remember Me Checkbox -->
          <div class="flex items-center">
            <input type="checkbox" id="remember" class="w-4 h-4 accent-blue" />
            <label for="remember" class="ml-2 text-black text-sm">Ingat saya</label>
          </div>

          <!-- Login Button -->
          <button
            type="submit"
            class="w-full bg-blue text-white py-4 font-bold text-base hover:bg-black transition"
          >
            Masuk
          </button>
        </form>

        <!-- Divider -->
        <div class="flex items-center my-8">
          <div class="flex-1 border-t border-gray-300"></div>
          <span class="px-4 text-gray-500 text-sm">atau masuk dengan</span>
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
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = ref({
  email: '',
  password: '',
});

const handleSubmit = () => {
  // Form submission logic will be implemented later
  console.log('Form submitted:', form.value);
};
</script>

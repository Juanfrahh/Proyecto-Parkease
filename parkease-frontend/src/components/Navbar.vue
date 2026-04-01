<template>
  <nav class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 sticky top-0 z-50 shadow-sm">
    <div class="px-6 py-3 flex justify-between items-center">

      <!-- Logo -->
      <RouterLink to="/" class="flex items-center gap-3 flex-shrink-0">
        <img src="../assets/logo.png" alt="Parkease" class="h-10 w-auto" />
      </RouterLink>

      <!-- Links PC -->
      <div class="hidden md:flex gap-6 items-center">
        <RouterLink to="/"
          class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition font-medium text-sm">
          Home
        </RouterLink>
        <RouterLink to="/premium"
          class="text-gray-600 dark:text-gray-300 hover:text-yellow-500 dark:hover:text-yellow-400 transition font-medium text-sm">
          ⭐ Premium
        </RouterLink>
        <RouterLink to="/profile"
          class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition font-medium text-sm">
          Perfil
        </RouterLink>
        <RouterLink v-if="authStore.isAdmin" to="/admin"
          class="text-gray-600 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 transition font-medium text-sm">
          🛠️ Admin
        </RouterLink>
      </div>

      <!-- Derecha PC -->
      <div class="hidden md:flex items-center gap-3">
        <!-- Toggle tema -->
        <button @click="themeStore.toggle"
          class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition text-lg">
          {{ themeStore.isDark ? '☀️' : '🌙' }}
        </button>

        <template v-if="!authStore.isLoggedIn">
          <RouterLink to="/login"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-500 transition">
            Iniciar sesión
          </RouterLink>
          <RouterLink to="/register"
            class="border border-blue-600 text-blue-600 dark:text-blue-400 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-600 hover:text-white transition">
            Registrarse
          </RouterLink>
        </template>

        <template v-else>
          <div class="flex items-center gap-2 bg-gray-100 dark:bg-gray-800 px-3 py-2 rounded-lg">
            <div class="w-7 h-7 rounded-full bg-blue-600 flex items-center justify-center text-xs font-bold text-white">
              {{ authStore.user?.name?.charAt(0).toUpperCase() }}
            </div>
            <span class="text-sm text-gray-700 dark:text-gray-200 font-medium">{{ authStore.user?.name }}</span>
            <span v-if="authStore.isPremium" class="text-yellow-500 text-xs">⭐</span>
          </div>
          <button @click="authStore.logout"
            class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-500 transition">
            Salir
          </button>
        </template>
      </div>

      <!-- Botones móvil -->
      <div class="flex md:hidden items-center gap-2">
        <button @click="themeStore.toggle"
          class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 text-lg">
          {{ themeStore.isDark ? '☀️' : '🌙' }}
        </button>
        <button @click="menuOpen = !menuOpen"
          class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
          <span class="text-xl">{{ menuOpen ? '✕' : '☰' }}</span>
        </button>
      </div>
    </div>

    <!-- Menú móvil desplegable -->
    <Transition name="menu">
      <div v-if="menuOpen" class="md:hidden border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 px-6 py-4 flex flex-col gap-3">

        <!-- Usuario logueado -->
        <div v-if="authStore.isLoggedIn"
          class="flex items-center gap-3 bg-gray-50 dark:bg-gray-800 rounded-xl p-3 mb-2">
          <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
            {{ authStore.user?.name?.charAt(0).toUpperCase() }}
          </div>
          <div>
            <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ authStore.user?.name }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">{{ authStore.user?.email }}</p>
          </div>
          <span v-if="authStore.isPremium" class="ml-auto text-yellow-500">⭐</span>
        </div>

        <!-- Links -->
        <RouterLink to="/" @click="menuOpen = false"
          class="flex items-center gap-3 text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 font-medium py-2 border-b border-gray-100 dark:border-gray-800">
          🏠 Home
        </RouterLink>
        <RouterLink to="/premium" @click="menuOpen = false"
          class="flex items-center gap-3 text-gray-700 dark:text-gray-300 hover:text-yellow-500 font-medium py-2 border-b border-gray-100 dark:border-gray-800">
          ⭐ Premium
        </RouterLink>
        <RouterLink to="/profile" @click="menuOpen = false"
          class="flex items-center gap-3 text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 font-medium py-2 border-b border-gray-100 dark:border-gray-800">
          👤 Perfil
        </RouterLink>
        <RouterLink v-if="authStore.isAdmin" to="/admin" @click="menuOpen = false"
          class="flex items-center gap-3 text-gray-700 dark:text-gray-300 hover:text-purple-600 font-medium py-2 border-b border-gray-100 dark:border-gray-800">
          🛠️ Admin
        </RouterLink>

        <!-- Auth -->
        <div v-if="!authStore.isLoggedIn" class="flex flex-col gap-2 mt-2">
          <RouterLink to="/login" @click="menuOpen = false"
            class="w-full text-center bg-blue-600 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-500 transition">
            Iniciar sesión
          </RouterLink>
          <RouterLink to="/register" @click="menuOpen = false"
            class="w-full text-center border border-blue-600 text-blue-600 py-2.5 rounded-xl font-semibold hover:bg-blue-600 hover:text-white transition">
            Registrarse
          </RouterLink>
        </div>

        <button v-else @click="authStore.logout; menuOpen = false"
          class="w-full bg-red-500 text-white py-2.5 rounded-xl font-semibold hover:bg-red-400 transition mt-2">
          Cerrar sesión
        </button>
      </div>
    </Transition>
  </nav>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useThemeStore } from '../stores/theme'

const authStore = useAuthStore()
const themeStore = useThemeStore()
const menuOpen = ref(false)
</script>

<style scoped>
.menu-enter-active, .menu-leave-active { transition: all 0.25s ease; }
.menu-enter-from, .menu-leave-to { opacity: 0; transform: translateY(-10px); }
</style>
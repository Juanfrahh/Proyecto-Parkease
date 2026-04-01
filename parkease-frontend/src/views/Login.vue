<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-950 flex items-center justify-center p-4">
    <div class="w-full max-w-md">

      <!-- Logo y título -->
      <div class="text-center mb-8">
        <img src="../assets/logo.png" alt="Parkease" class="h-16 w-auto mx-auto mb-4" />
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Bienvenido de nuevo</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2">Inicia sesión para gestionar tus reservas</p>
      </div>

      <!-- Card -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-8">

        <!-- Email -->
        <div class="mb-4">
          <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
            Correo electrónico
          </label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">📧</span>
            <input v-model="form.email" type="email" placeholder="tu@correo.com"
              class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white placeholder-gray-400 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition" />
          </div>
        </div>

        <!-- Contraseña -->
        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
            Contraseña
          </label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔒</span>
            <input v-model="form.password" :type="showPassword ? 'text' : 'password'" placeholder="••••••••"
              class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white placeholder-gray-400 rounded-xl pl-10 pr-12 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition" />
            <button @click="showPassword = !showPassword"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
              {{ showPassword ? '🙈' : '👁️' }}
            </button>
          </div>
        </div>

        <!-- Error -->
        <div v-if="error" class="mb-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-xl px-4 py-3 flex items-center gap-2">
          <span>❌</span>
          <p class="text-red-600 dark:text-red-400 text-sm">{{ error }}</p>
        </div>

        <!-- Botón -->
        <button @click="login" :disabled="loading"
          class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-500 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
          <span v-if="loading" class="animate-spin">⏳</span>
          <span>{{ loading ? 'Iniciando sesión...' : 'Iniciar sesión' }}</span>
        </button>

        <!-- Divider -->
        <div class="flex items-center gap-3 my-6">
          <div class="flex-1 h-px bg-gray-200 dark:bg-gray-700"></div>
          <span class="text-gray-400 text-sm">o</span>
          <div class="flex-1 h-px bg-gray-200 dark:bg-gray-700"></div>
        </div>

        <!-- Registro -->
        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
          ¿No tienes cuenta?
          <RouterLink to="/register" class="text-blue-600 dark:text-blue-400 font-semibold hover:underline ml-1">
            Regístrate gratis
          </RouterLink>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const form = ref({ email: '', password: '' })
const error = ref('')
const loading = ref(false)
const showPassword = ref(false)
const router = useRouter()
const authStore = useAuthStore()

const login = async () => {
  if (!form.value.email || !form.value.password) {
    error.value = 'Por favor completa todos los campos.'
    return
  }
  loading.value = true
  error.value = ''
  const ok = await authStore.login(form.value.email, form.value.password)
  loading.value = false
  if (ok) router.push('/')
  else error.value = 'Credenciales incorrectas. Inténtalo de nuevo.'
}
</script>
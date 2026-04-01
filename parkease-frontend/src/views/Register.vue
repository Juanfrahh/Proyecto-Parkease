<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-950 flex items-center justify-center p-4">
    <div class="w-full max-w-md">

      <!-- Logo y título -->
      <div class="text-center mb-8">
        <img src="../assets/logo.png" alt="Parkease" class="h-16 w-auto mx-auto mb-4" />
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Crea tu cuenta</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2">Únete a Parkease y encuentra tu plaza fácilmente</p>
      </div>

      <!-- Card -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-8">

        <!-- Nombre -->
        <div class="mb-4">
          <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Nombre completo</label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">👤</span>
            <input v-model="form.name" type="text" placeholder="Tu nombre"
              class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white placeholder-gray-400 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition" />
          </div>
        </div>

        <!-- Email -->
        <div class="mb-4">
          <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Correo electrónico</label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">📧</span>
            <input v-model="form.email" type="email" placeholder="tu@correo.com"
              class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white placeholder-gray-400 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition" />
          </div>
        </div>

        <!-- Contraseña -->
        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Contraseña</label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔒</span>
            <input v-model="form.password" :type="showPassword ? 'text' : 'password'" placeholder="Mínimo 6 caracteres"
              class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white placeholder-gray-400 rounded-xl pl-10 pr-12 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition" />
            <button @click="showPassword = !showPassword"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
              {{ showPassword ? '🙈' : '👁️' }}
            </button>
          </div>
          <!-- Indicador de fuerza -->
          <div class="mt-2 flex gap-1">
            <div v-for="i in 3" :key="i"
              :class="['h-1 flex-1 rounded-full transition-all', passwordStrength >= i ? strengthColor : 'bg-gray-200 dark:bg-gray-700']">
            </div>
          </div>
          <p class="text-xs mt-1" :class="strengthTextColor">{{ strengthText }}</p>
        </div>

        <!-- Error -->
        <div v-if="error" class="mb-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-xl px-4 py-3 flex items-center gap-2">
          <span>❌</span>
          <p class="text-red-600 dark:text-red-400 text-sm">{{ error }}</p>
        </div>

        <!-- Éxito -->
        <div v-if="success" class="mb-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-xl px-4 py-3 flex items-center gap-2">
          <span>✅</span>
          <p class="text-green-600 dark:text-green-400 text-sm">Cuenta creada. Redirigiendo...</p>
        </div>

        <!-- Botón -->
        <button @click="register" :disabled="loading"
          class="w-full bg-green-500 text-white py-3 rounded-xl font-semibold hover:bg-green-400 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
          <span v-if="loading" class="animate-spin">⏳</span>
          <span>{{ loading ? 'Creando cuenta...' : 'Crear cuenta gratis' }}</span>
        </button>

        <!-- Divider -->
        <div class="flex items-center gap-3 my-6">
          <div class="flex-1 h-px bg-gray-200 dark:bg-gray-700"></div>
          <span class="text-gray-400 text-sm">o</span>
          <div class="flex-1 h-px bg-gray-200 dark:bg-gray-700"></div>
        </div>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
          ¿Ya tienes cuenta?
          <RouterLink to="/login" class="text-blue-600 dark:text-blue-400 font-semibold hover:underline ml-1">
            Inicia sesión
          </RouterLink>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const form = ref({ name: '', email: '', password: '' })
const error = ref('')
const success = ref(false)
const loading = ref(false)
const showPassword = ref(false)
const router = useRouter()
const authStore = useAuthStore()

const passwordStrength = computed(() => {
  const p = form.value.password
  if (p.length === 0) return 0
  if (p.length < 6) return 1
  if (p.length < 10) return 2
  return 3
})

const strengthColor = computed(() => {
  if (passwordStrength.value === 1) return 'bg-red-500'
  if (passwordStrength.value === 2) return 'bg-yellow-500'
  return 'bg-green-500'
})

const strengthTextColor = computed(() => {
  if (passwordStrength.value === 1) return 'text-red-500'
  if (passwordStrength.value === 2) return 'text-yellow-500'
  return 'text-green-500'
})

const strengthText = computed(() => {
  if (passwordStrength.value === 0) return ''
  if (passwordStrength.value === 1) return 'Contraseña débil'
  if (passwordStrength.value === 2) return 'Contraseña media'
  return 'Contraseña fuerte'
})

const register = async () => {
  if (!form.value.name || !form.value.email || !form.value.password) {
    error.value = 'Por favor completa todos los campos.'
    return
  }
  if (form.value.password.length < 6) {
    error.value = 'La contraseña debe tener al menos 6 caracteres.'
    return
  }
  loading.value = true
  error.value = ''
  const ok = await authStore.register(form.value)
  loading.value = false
  if (ok) {
    success.value = true
    setTimeout(() => router.push('/'), 1500)
  } else {
    error.value = 'Error al registrarse. El correo ya puede estar en uso.'
  }
}
</script>
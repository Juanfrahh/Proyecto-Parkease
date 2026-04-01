<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-950 p-6">
    <div class="max-w-2xl mx-auto flex flex-col gap-6">

      <!-- Header -->
      <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-1">👤 Mi Perfil</h1>
        <p class="text-gray-500 dark:text-gray-400">Gestiona tu cuenta y tus reservas.</p>
      </div>

      <!-- Card usuario -->
      <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
        <div class="flex items-center gap-5">
          <!-- Avatar -->
          <div class="relative flex-shrink-0">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
              {{ authStore.user?.name?.charAt(0).toUpperCase() }}
            </div>
            <div v-if="authStore.isPremium"
              class="absolute -bottom-1 -right-1 bg-yellow-500 rounded-full w-7 h-7 flex items-center justify-center text-sm shadow-md">
              ⭐
            </div>
          </div>

          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ authStore.user?.name }}</h2>
              <span v-if="authStore.isPremium"
                class="bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 border border-yellow-300 dark:border-yellow-700 text-xs px-2 py-0.5 rounded-full font-semibold">
                ⭐ Premium
              </span>
              <span v-else
                class="bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                Básico
              </span>
            </div>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1 truncate">{{ authStore.user?.email }}</p>
          </div>

          <button @click="authStore.logout"
            class="bg-red-500 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-red-400 transition active:scale-95 flex-shrink-0">
            Salir
          </button>
        </div>
      </div>

      <!-- Próxima reserva -->
      <div v-if="nextReservation"
        class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-2xl p-5 shadow-sm">
        <p class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wide mb-3">📅 Próxima reserva</p>
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white text-xl flex-shrink-0">
            🅿️
          </div>
          <div class="flex-1">
            <p class="font-bold text-gray-900 dark:text-white">{{ nextReservation.parking?.name || 'Parking' }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400">
              {{ nextReservation.date }} · {{ nextReservation.start_time }} - {{ nextReservation.end_time }}
            </p>
          </div>
          <span class="text-sm font-bold text-blue-600 dark:text-blue-400">
            {{ nextReservation.total_price > 0 ? nextReservation.total_price + '€' : 'Gratis' }}
          </span>
        </div>
      </div>

      <!-- Stats -->
      <div class="grid grid-cols-3 gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 text-center shadow-sm">
          <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ reservations.length }}</p>
          <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">Total reservas</p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 text-center shadow-sm">
          <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ punctualCount }}</p>
          <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">Puntuales</p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 text-center shadow-sm">
          <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ recurringCount }}</p>
          <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">Recurrentes</p>
        </div>
      </div>

      <!-- Editar perfil -->
      <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-lg font-bold text-gray-900 dark:text-white">✏️ Editar perfil</h2>
          <button @click="editMode = !editMode"
            class="text-sm text-blue-600 dark:text-blue-400 font-semibold hover:underline">
            {{ editMode ? 'Cancelar' : 'Editar' }}
          </button>
        </div>

        <div class="flex flex-col gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Nombre</label>
            <input v-model="editForm.name" :disabled="!editMode" type="text"
              :class="editMode ? 'bg-gray-50 dark:bg-gray-700 border-blue-400 focus:ring-2 focus:ring-blue-500/20' : 'bg-transparent border-transparent cursor-default'"
              class="w-full border rounded-xl px-4 py-2.5 text-gray-900 dark:text-white text-sm focus:outline-none transition" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Correo electrónico</label>
            <input v-model="editForm.email" :disabled="!editMode" type="email"
              :class="editMode ? 'bg-gray-50 dark:bg-gray-700 border-blue-400 focus:ring-2 focus:ring-blue-500/20' : 'bg-transparent border-transparent cursor-default'"
              class="w-full border rounded-xl px-4 py-2.5 text-gray-900 dark:text-white text-sm focus:outline-none transition" />
          </div>

          <button v-if="editMode" @click="saveProfile" :disabled="savingProfile"
            class="bg-blue-600 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-500 transition active:scale-95 disabled:opacity-50 flex items-center justify-center gap-2">
            <span v-if="savingProfile" class="animate-spin">⏳</span>
            {{ savingProfile ? 'Guardando...' : 'Guardar cambios' }}
          </button>
        </div>
      </div>

      <!-- Cambiar contraseña -->
      <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-lg font-bold text-gray-900 dark:text-white">🔒 Cambiar contraseña</h2>
          <button @click="passwordMode = !passwordMode"
            class="text-sm text-blue-600 dark:text-blue-400 font-semibold hover:underline">
            {{ passwordMode ? 'Cancelar' : 'Cambiar' }}
          </button>
        </div>

        <div v-if="passwordMode" class="flex flex-col gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Contraseña actual</label>
            <input v-model="passwordForm.current" type="password" placeholder="••••••••"
              class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-gray-900 dark:text-white text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Nueva contraseña</label>
            <input v-model="passwordForm.new" type="password" placeholder="Mínimo 6 caracteres"
              class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-gray-900 dark:text-white text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Confirmar contraseña</label>
            <input v-model="passwordForm.confirm" type="password" placeholder="Repite la contraseña"
              class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-gray-900 dark:text-white text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition" />
          </div>
          <p v-if="passwordError" class="text-red-500 text-xs">{{ passwordError }}</p>
          <button @click="changePassword" :disabled="savingPassword"
            class="bg-blue-600 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-500 transition active:scale-95 disabled:opacity-50 flex items-center justify-center gap-2">
            <span v-if="savingPassword" class="animate-spin">⏳</span>
            {{ savingPassword ? 'Guardando...' : 'Cambiar contraseña' }}
          </button>
        </div>

        <p v-else class="text-sm text-gray-400 dark:text-gray-500">Haz clic en "Cambiar" para actualizar tu contraseña.</p>
      </div>

      <!-- Historial -->
      <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">📋 Historial de reservas</h2>

        <div v-if="loading" class="text-center py-8 text-gray-400 animate-pulse">
          Cargando reservas...
        </div>

        <div v-else-if="reservations.length === 0" class="text-center py-8">
          <p class="text-4xl mb-3">🅿️</p>
          <p class="text-gray-500 dark:text-gray-400 font-medium">No tienes reservas aún</p>
          <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Ve al mapa y reserva tu primera plaza</p>
          <RouterLink to="/"
            class="inline-block mt-4 bg-blue-600 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-blue-500 transition">
            Buscar parking
          </RouterLink>
        </div>

        <div v-else class="flex flex-col gap-3">
          <div v-for="r in reservations" :key="r.id"
            class="border border-gray-100 dark:border-gray-700 rounded-xl p-4 flex justify-between items-center hover:border-blue-300 dark:hover:border-blue-700 transition group">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-lg flex-shrink-0">
                🅿️
              </div>
              <div>
                <p class="font-semibold text-gray-800 dark:text-gray-200 text-sm">
                  {{ r.parking?.name || 'Parking' }}
                </p>
                <p class="text-gray-500 dark:text-gray-400 text-xs">
                  {{ r.date || 'Recurrente' }} · {{ r.start_time }} - {{ r.end_time }}
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span :class="r.type === 'recurring'
                ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400'
                : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400'"
                class="text-xs px-2 py-1 rounded-full font-medium hidden sm:block">
                {{ r.type === 'recurring' ? '🔄 Recurrente' : '📅 Puntual' }}
              </span>
              <span class="text-sm font-bold text-gray-700 dark:text-gray-300">
                {{ r.total_price > 0 ? r.total_price + '€' : 'Gratis' }}
              </span>
              <button @click="cancelReservation(r.id)"
                class="text-red-400 hover:text-red-600 text-xs opacity-0 group-hover:opacity-100 transition font-semibold">
                Cancelar
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Zona peligrosa -->
      <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-2xl p-5">
        <h3 class="font-bold text-red-700 dark:text-red-400 mb-1">⚠️ Zona peligrosa</h3>
        <p class="text-sm text-red-500 dark:text-red-500 mb-4">Esta acción es irreversible. Se eliminarán todos tus datos y reservas.</p>
        <button @click="confirmDelete = true"
          class="bg-red-500 hover:bg-red-400 text-white px-5 py-2.5 rounded-xl font-semibold transition active:scale-95 text-sm">
          Eliminar cuenta
        </button>
      </div>

      <!-- Modal confirmar eliminar -->
      <Transition name="fade">
        <div v-if="confirmDelete"
          class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
          @click.self="confirmDelete = false">
          <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-sm shadow-2xl">
            <p class="text-2xl text-center mb-3">⚠️</p>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white text-center mb-2">¿Eliminar cuenta?</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm text-center mb-6">Esta acción no se puede deshacer. Perderás todas tus reservas y datos.</p>
            <div class="flex gap-3">
              <button @click="confirmDelete = false"
                class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2.5 rounded-xl font-semibold hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                Cancelar
              </button>
              <button @click="deleteAccount"
                class="flex-1 bg-red-500 text-white py-2.5 rounded-xl font-semibold hover:bg-red-400 transition">
                Eliminar
              </button>
            </div>
          </div>
        </div>
      </Transition>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useNotificationsStore } from '../stores/notifications'
import api from '../api/axios'

const authStore = useAuthStore()
const notifStore = useNotificationsStore()
const router = useRouter()

const reservations = ref([])
const loading = ref(true)
const editMode = ref(false)
const passwordMode = ref(false)
const savingProfile = ref(false)
const savingPassword = ref(false)
const confirmDelete = ref(false)
const passwordError = ref('')

const editForm = ref({
  name: authStore.user?.name || '',
  email: authStore.user?.email || '',
})

const passwordForm = ref({
  current: '',
  new: '',
  confirm: '',
})

const punctualCount = computed(() => reservations.value.filter(r => r.type === 'punctual').length)
const recurringCount = computed(() => reservations.value.filter(r => r.type === 'recurring').length)
const nextReservation = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  return reservations.value.find(r => r.date >= today) || null
})

onMounted(async () => {
  try {
    const res = await api.get('/reservations')
    reservations.value = res.data
  } catch {
    reservations.value = []
  } finally {
    loading.value = false
  }
})

const saveProfile = async () => {
  savingProfile.value = true
  try {
    const res = await api.put('/profile', editForm.value)
    authStore.user = res.data
    localStorage.setItem('user', JSON.stringify(res.data))
    editMode.value = false
    notifStore.add('✅ Perfil actualizado correctamente', 'success')
  } catch {
    notifStore.add('❌ Error al actualizar el perfil', 'error')
  } finally {
    savingProfile.value = false
  }
}

const changePassword = async () => {
  passwordError.value = ''
  if (passwordForm.value.new !== passwordForm.value.confirm) {
    passwordError.value = 'Las contraseñas no coinciden'
    return
  }
  if (passwordForm.value.new.length < 6) {
    passwordError.value = 'La contraseña debe tener al menos 6 caracteres'
    return
  }
  savingPassword.value = true
  try {
    await api.put('/profile/password', passwordForm.value)
    passwordMode.value = false
    passwordForm.value = { current: '', new: '', confirm: '' }
    notifStore.add('✅ Contraseña actualizada correctamente', 'success')
  } catch {
    notifStore.add('❌ Error al cambiar la contraseña', 'error')
  } finally {
    savingPassword.value = false
  }
}

const cancelReservation = async (id) => {
  try {
    await api.delete(`/reservations/${id}`)
    reservations.value = reservations.value.filter(r => r.id !== id)
    notifStore.add('Reserva cancelada correctamente', 'warning')
  } catch {
    notifStore.add('❌ Error al cancelar la reserva', 'error')
  }
}

const deleteAccount = async () => {
  try {
    await api.delete('/profile')
    authStore.logout()
    router.push('/')
    notifStore.add('Cuenta eliminada correctamente', 'warning')
  } catch {
    notifStore.add('❌ Error al eliminar la cuenta', 'error')
  }
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
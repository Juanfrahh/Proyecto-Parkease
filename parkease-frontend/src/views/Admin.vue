<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-950 p-6">
    <div class="max-w-6xl mx-auto flex flex-col gap-6">

      <!-- Header -->
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-1">🛠️ Panel de Admin</h1>
          <p class="text-gray-500 dark:text-gray-400">Gestiona toda la plataforma Parkease.</p>
        </div>
        <div class="flex gap-2">
          <button v-for="tab in tabs" :key="tab.id"
            @click="activeTab = tab.id"
            :class="activeTab === tab.id
              ? 'bg-blue-600 text-white'
              : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700'"
            class="px-4 py-2 rounded-xl text-sm font-semibold transition hover:shadow-sm">
            {{ tab.label }}
          </button>
        </div>
      </div>

      <!-- Stats -->
      <div v-if="activeTab === 'stats'" class="flex flex-col gap-6">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 text-center shadow-sm">
            <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ stats.total_users }}</p>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">👤 Usuarios</p>
          </div>
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 text-center shadow-sm">
            <p class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ stats.premium_users }}</p>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">⭐ Premium</p>
          </div>
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 text-center shadow-sm">
            <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ stats.available_spots }}</p>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">🟢 Plazas libres</p>
          </div>
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 text-center shadow-sm">
            <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">{{ stats.revenue }}€</p>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">💰 Ingresos</p>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 text-center shadow-sm">
            <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ stats.total_parkings }}</p>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">🅿️ Parkings</p>
          </div>
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 text-center shadow-sm">
            <p class="text-3xl font-bold text-gray-600 dark:text-gray-400">{{ stats.total_spots }}</p>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">📊 Total plazas</p>
          </div>
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 text-center shadow-sm">
            <p class="text-3xl font-bold text-orange-600 dark:text-orange-400">{{ stats.total_reservations }}</p>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">📋 Reservas</p>
          </div>
        </div>
      </div>

      <!-- Usuarios -->
      <div v-if="activeTab === 'users'" class="flex flex-col gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm overflow-hidden">
          <div class="p-4 border-b border-gray-100 dark:border-gray-700">
            <h2 class="font-bold text-gray-900 dark:text-white">👤 Usuarios ({{ users.length }})</h2>
          </div>
          <div class="divide-y divide-gray-100 dark:divide-gray-700">
            <div v-for="user in users" :key="user.id"
              class="p-4 flex items-center justify-between gap-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold flex-shrink-0">
                  {{ user.name?.charAt(0).toUpperCase() }}
                </div>
                <div>
                  <p class="font-semibold text-gray-800 dark:text-gray-200 text-sm">{{ user.name }}</p>
                  <p class="text-gray-500 dark:text-gray-400 text-xs">{{ user.email }}</p>
                </div>
              </div>
              <div class="flex items-center gap-2">
                <span v-if="user.is_admin"
                  class="bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 text-xs px-2 py-0.5 rounded-full font-medium">
                  Admin
                </span>
                <span v-if="user.is_premium"
                  class="bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 text-xs px-2 py-0.5 rounded-full font-medium">
                  ⭐ Premium
                </span>
                <button @click="togglePremium(user)"
                  :class="user.is_premium ? 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300' : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400'"
                  class="text-xs px-3 py-1.5 rounded-lg font-semibold transition hover:opacity-80">
                  {{ user.is_premium ? 'Quitar Premium' : 'Dar Premium' }}
                </button>
                <button @click="deleteUser(user)"
                  class="bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-xs px-3 py-1.5 rounded-lg font-semibold transition hover:opacity-80">
                  Eliminar
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Parkings -->
      <div v-if="activeTab === 'parkings'" class="flex flex-col gap-4">

        <!-- Formulario nuevo parking -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
          <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-gray-900 dark:text-white">➕ Nuevo parking</h2>
            <button @click="showParkingForm = !showParkingForm"
              class="text-sm text-blue-600 dark:text-blue-400 font-semibold hover:underline">
              {{ showParkingForm ? 'Cerrar' : 'Añadir' }}
            </button>
          </div>

          <div v-if="showParkingForm" class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
              <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block uppercase">Nombre</label>
              <input v-model="newParking.name" type="text" placeholder="Nombre del parking"
                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div class="col-span-2">
              <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block uppercase">Dirección</label>
              <input v-model="newParking.address" type="text" placeholder="Dirección completa"
                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div>
              <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block uppercase">Latitud</label>
              <input v-model="newParking.lat" type="number" step="0.0001" placeholder="40.4168"
                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div>
              <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block uppercase">Longitud</label>
              <input v-model="newParking.lng" type="number" step="0.0001" placeholder="-3.7038"
                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div>
              <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block uppercase">Total plazas</label>
              <input v-model="newParking.total_spots" type="number" placeholder="20"
                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div>
              <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block uppercase">Tarifa reserva</label>
              <input v-model="newParking.reservation_fee" type="number" step="0.01" placeholder="0.50"
                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div class="flex items-center gap-3">
              <input v-model="newParking.is_blue_zone" type="checkbox" id="blueZone" class="accent-blue-600 w-4 h-4" />
              <label for="blueZone" class="text-sm text-gray-700 dark:text-gray-300 font-medium">Zona azul</label>
            </div>
            <div v-if="newParking.is_blue_zone">
              <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block uppercase">Precio/hora</label>
              <input v-model="newParking.price_per_hour" type="number" step="0.01" placeholder="1.80"
                class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div class="col-span-2">
              <button @click="createParking"
                class="w-full bg-blue-600 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-500 transition active:scale-95">
                ✅ Crear parking
              </button>
            </div>
          </div>
        </div>

        <!-- Lista parkings -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm overflow-hidden">
          <div class="p-4 border-b border-gray-100 dark:border-gray-700">
            <h2 class="font-bold text-gray-900 dark:text-white">🅿️ Parkings ({{ adminParkings.length }})</h2>
          </div>
          <div class="divide-y divide-gray-100 dark:divide-gray-700">
            <div v-for="parking in adminParkings" :key="parking.id"
              class="p-4 flex items-center justify-between gap-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-white flex-shrink-0"
                  :class="parking.is_blue_zone ? 'bg-blue-600' : 'bg-gray-600'">
                  P{{ parking.id }}
                </div>
                <div>
                  <p class="font-semibold text-gray-800 dark:text-gray-200 text-sm">{{ parking.name }}</p>
                  <p class="text-gray-500 dark:text-gray-400 text-xs">{{ parking.address }}</p>
                </div>
              </div>
              <div class="flex items-center gap-2">
                <span v-if="parking.is_blue_zone"
                  class="bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-xs px-2 py-0.5 rounded-full">
                  Zona azul
                </span>
                <span class="text-xs text-gray-500 dark:text-gray-400">
                  {{ parking.available_spots }}/{{ parking.total_spots }} libres
                </span>
                <button @click="deleteParking(parking)"
                  class="bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-xs px-3 py-1.5 rounded-lg font-semibold transition hover:opacity-80">
                  Eliminar
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Reservas -->
      <div v-if="activeTab === 'reservations'" class="flex flex-col gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm overflow-hidden">
          <div class="p-4 border-b border-gray-100 dark:border-gray-700">
            <h2 class="font-bold text-gray-900 dark:text-white">📋 Reservas ({{ adminReservations.length }})</h2>
          </div>
          <div class="divide-y divide-gray-100 dark:divide-gray-700">
            <div v-for="r in adminReservations" :key="r.id"
              class="p-4 flex items-center justify-between gap-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-lg flex-shrink-0">
                  🅿️
                </div>
                <div>
                  <p class="font-semibold text-gray-800 dark:text-gray-200 text-sm">
                    {{ r.parking?.name || 'Parking' }} — {{ r.user?.name || 'Usuario' }}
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
                  class="text-xs px-2 py-1 rounded-full font-medium">
                  {{ r.type === 'recurring' ? '🔄' : '📅' }}
                </span>
                <span class="text-sm font-bold text-gray-700 dark:text-gray-300">
                  {{ r.total_price > 0 ? r.total_price + '€' : 'Gratis' }}
                </span>
                <button @click="deleteReservation(r)"
                  class="bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-xs px-3 py-1.5 rounded-lg font-semibold transition hover:opacity-80">
                  Eliminar
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../api/axios'
import { useNotificationsStore } from '../stores/notifications'

const notifStore = useNotificationsStore()
const activeTab = ref('stats')
const showParkingForm = ref(false)

const tabs = [
  { id: 'stats', label: '📊 Stats' },
  { id: 'users', label: '👤 Usuarios' },
  { id: 'parkings', label: '🅿️ Parkings' },
  { id: 'reservations', label: '📋 Reservas' },
]

const stats = ref({
  total_users: 0, premium_users: 0,
  total_parkings: 0, total_reservations: 0,
  total_spots: 0, available_spots: 0, revenue: 0
})
const users = ref([])
const adminParkings = ref([])
const adminReservations = ref([])

const newParking = ref({
  name: '', address: '', lat: '', lng: '',
  total_spots: 10, reservation_fee: 0.50,
  is_blue_zone: false, price_per_hour: null
})

onMounted(async () => {
  await loadAll()
})

const loadAll = async () => {
  try {
    const [statsRes, usersRes, parkRes, resRes] = await Promise.all([
      api.get('/admin/stats'),
      api.get('/admin/users'),
      api.get('/admin/parkings'),
      api.get('/admin/reservations'),
    ])
    stats.value = statsRes.data
    users.value = usersRes.data
    adminParkings.value = parkRes.data
    adminReservations.value = resRes.data
  } catch {
    notifStore.add('❌ Error cargando datos de admin', 'error')
  }
}

const togglePremium = async (user) => {
  try {
    const res = await api.patch(`/admin/users/${user.id}/toggle-premium`)
    user.is_premium = res.data.is_premium
    notifStore.add(`✅ Premium ${res.data.is_premium ? 'activado' : 'desactivado'} para ${user.name}`, 'success')
    await loadAll()
  } catch {
    notifStore.add('❌ Error al cambiar premium', 'error')
  }
}

const deleteUser = async (user) => {
  if (!confirm(`¿Eliminar usuario ${user.name}?`)) return
  try {
    await api.delete(`/admin/users/${user.id}`)
    users.value = users.value.filter(u => u.id !== user.id)
    notifStore.add('✅ Usuario eliminado', 'success')
    await loadAll()
  } catch {
    notifStore.add('❌ Error al eliminar usuario', 'error')
  }
}

const createParking = async () => {
  try {
    await api.post('/admin/parkings', newParking.value)
    notifStore.add('✅ Parking creado correctamente', 'success')
    showParkingForm.value = false
    newParking.value = { name: '', address: '', lat: '', lng: '', total_spots: 10, reservation_fee: 0.50, is_blue_zone: false, price_per_hour: null }
    await loadAll()
  } catch {
    notifStore.add('❌ Error al crear el parking', 'error')
  }
}

const deleteParking = async (parking) => {
  if (!confirm(`¿Eliminar parking ${parking.name}?`)) return
  try {
    await api.delete(`/admin/parkings/${parking.id}`)
    notifStore.add('✅ Parking eliminado', 'success')
    await loadAll()
  } catch {
    notifStore.add('❌ Error al eliminar el parking', 'error')
  }
}

const deleteReservation = async (r) => {
  if (!confirm('¿Eliminar esta reserva?')) return
  try {
    await api.delete(`/admin/reservations/${r.id}`)
    adminReservations.value = adminReservations.value.filter(res => res.id !== r.id)
    notifStore.add('✅ Reserva eliminada', 'success')
    await loadAll()
  } catch {
    notifStore.add('❌ Error al eliminar la reserva', 'error')
  }
}
</script>
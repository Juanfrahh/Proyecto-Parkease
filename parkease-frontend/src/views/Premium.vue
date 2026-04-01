<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-950 p-6">
    <div class="max-w-3xl mx-auto flex flex-col gap-6">

      <!-- Header -->
      <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-1">⭐ Plan Premium</h1>
        <p class="text-gray-500 dark:text-gray-400">Accede a reservas recurrentes y beneficios exclusivos.</p>
      </div>

      <!-- Vista PREMIUM ACTIVO -->
      <div v-if="authStore.isPremium" class="flex flex-col gap-6">

        <!-- Tarjeta premium -->
        <div class="relative overflow-hidden rounded-2xl p-6 shadow-lg"
          style="background: linear-gradient(135deg, #f59e0b, #d97706, #92400e);">
          <!-- Brillo -->
          <div class="absolute top-0 left-0 w-full h-full opacity-20"
            style="background: linear-gradient(45deg, transparent 30%, white 50%, transparent 70%);"></div>

          <div class="relative z-10 flex justify-between items-start">
            <div>
              <div class="flex items-center gap-2 mb-1">
                <span class="text-white text-2xl">⭐</span>
                <span class="text-yellow-100 font-bold text-lg tracking-wide">PREMIUM</span>
              </div>
              <p class="text-yellow-100 text-sm">{{ authStore.user?.name }}</p>
              <p class="text-yellow-200 text-xs mt-1">{{ authStore.user?.email }}</p>
            </div>
            <div class="text-right">
              <div class="bg-yellow-600/40 backdrop-blur-sm rounded-xl px-3 py-1.5 mb-2">
                <p class="text-yellow-100 text-xs">Próxima renovación</p>
                <p class="text-white font-bold text-sm">{{ renewalDate }}</p>
              </div>
              <div class="bg-yellow-600/40 backdrop-blur-sm rounded-xl px-3 py-1.5">
                <p class="text-yellow-100 text-xs">Miembro desde</p>
                <p class="text-white font-bold text-sm">{{ memberSince }}</p>
              </div>
            </div>
          </div>

          <div class="relative z-10 mt-6 flex items-center gap-2">
            <div class="bg-yellow-600/40 backdrop-blur-sm rounded-full px-3 py-1 flex items-center gap-1">
              <span class="text-yellow-200 text-xs">✅ Activo</span>
            </div>
            <div class="bg-yellow-600/40 backdrop-blur-sm rounded-full px-3 py-1">
              <span class="text-yellow-200 text-xs">4,99€/mes</span>
            </div>
          </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4">
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-4 text-center shadow-sm">
            <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ stats.totalReservations }}</p>
            <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">Reservas realizadas</p>
          </div>
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-4 text-center shadow-sm">
            <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ stats.moneySaved }}€</p>
            <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">Ahorro estimado</p>
          </div>
          <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-4 text-center shadow-sm">
            <div class="flex items-center justify-center gap-1">
              <p class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">⭐</p>
            </div>
            <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">Miembro Premium</p>
          </div>
        </div>

        <!-- Gráfica de uso -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
          <h3 class="font-bold text-gray-900 dark:text-white mb-6">📊 Uso del parking este mes</h3>
          <div class="flex items-end gap-2 h-32">
            <div v-for="(day, index) in chartData" :key="index" class="flex-1 flex flex-col items-center gap-1">
              <div class="w-full rounded-t-lg transition-all duration-500"
                :style="{ height: day.height + 'px', backgroundColor: day.color }">
              </div>
              <span class="text-xs text-gray-400 dark:text-gray-500">{{ day.label }}</span>
            </div>
          </div>
          <div class="flex items-center gap-4 mt-4 justify-center">
            <span class="flex items-center gap-1 text-xs text-gray-500">
              <span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Reservas
            </span>
            <span class="flex items-center gap-1 text-xs text-gray-500">
              <span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span> Completadas
            </span>
          </div>
        </div>

        <!-- Beneficios activos -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
          <h3 class="font-bold text-gray-900 dark:text-white mb-4">✅ Tus beneficios activos</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div v-for="benefit in benefits" :key="benefit.text"
              class="flex items-center gap-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl p-3">
              <span class="text-green-500 text-xl flex-shrink-0">{{ benefit.icon }}</span>
              <span class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ benefit.text }}</span>
            </div>
          </div>
        </div>

        <!-- Reservas recurrentes -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
          <h3 class="font-bold text-gray-900 dark:text-white mb-4">🔄 Nueva reserva recurrente</h3>
          <ReservationForm :parkings="parkings" @saved="handleSaved" />
        </div>

        <!-- Cancelar -->
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-2xl p-5 flex justify-between items-center">
          <div>
            <p class="font-semibold text-red-700 dark:text-red-400">Cancelar suscripción</p>
            <p class="text-sm text-red-500 dark:text-red-500">Perderás todos los beneficios Premium</p>
          </div>
          <button @click="cancelPremium"
            class="bg-red-500 hover:bg-red-400 text-white px-5 py-2.5 rounded-xl font-semibold transition-all active:scale-95">
            Cancelar
          </button>
        </div>
      </div>

      <!-- Vista SIN PREMIUM -->
      <div v-else class="flex flex-col gap-6">

        <!-- Card activar -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
          <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-4">
              <div class="w-14 h-14 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center text-2xl">🔒</div>
              <div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Sin suscripción</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">4,99€/mes · Cancela cuando quieras</p>
              </div>
            </div>
            <button @click="showPayment = !showPayment"
              class="bg-yellow-500 hover:bg-yellow-400 text-white px-5 py-2.5 rounded-xl font-semibold transition-all active:scale-95 shadow-sm">
              {{ showPayment ? 'Cerrar' : '⭐ Activar Premium' }}
            </button>
          </div>

          <!-- Stripe -->
          <div v-if="showPayment" class="border-t border-gray-100 dark:border-gray-700 pt-6">
            <StripePayment @success="onPaymentSuccess" @error="onPaymentError" />
          </div>
        </div>

        <!-- Beneficios bloqueados -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
          <h3 class="font-bold text-gray-900 dark:text-white mb-4">🔒 ¿Qué incluye Premium?</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div v-for="benefit in benefits" :key="benefit.text"
              class="flex items-center gap-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl p-3 opacity-60">
              <span class="text-gray-400 text-xl flex-shrink-0">{{ benefit.icon }}</span>
              <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ benefit.text }}</span>
            </div>
          </div>
        </div>

        <!-- Banner -->
        <div class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl p-6 text-center shadow-lg">
          <p class="text-3xl mb-2">⭐</p>
          <h3 class="text-white font-bold text-xl mb-1">Únete a Premium hoy</h3>
          <p class="text-yellow-100 text-sm mb-4">Solo 4,99€/mes · Sin permanencia · Cancela cuando quieras</p>
          <button @click="showPayment = true"
            class="bg-white text-yellow-600 px-8 py-3 rounded-xl font-bold hover:bg-yellow-50 transition active:scale-95">
            Empezar ahora
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useNotificationsStore } from '../stores/notifications'
import api from '../api/axios'
import ReservationForm from '../components/ReservationForm.vue'
import StripePayment from '../components/StripePayment.vue'

const authStore = useAuthStore()
const notifStore = useNotificationsStore()
const parkings = ref([])
const showPayment = ref(false)
const reservations = ref([])

const benefits = [
  { icon: '🔄', text: 'Reservas recurrentes semanales' },
  { icon: '🔔', text: 'Notificaciones en tiempo real' },
  { icon: '📋', text: 'Historial completo de reservas' },
  { icon: '🅿️', text: 'Prioridad en zona azul' },
  { icon: '💰', text: 'Descuentos exclusivos' },
  { icon: '🎯', text: 'Soporte prioritario 24/7' },
]

const renewalDate = computed(() => {
  const d = new Date()
  d.setMonth(d.getMonth() + 1)
  return d.toLocaleDateString('es-ES', { day: 'numeric', month: 'long', year: 'numeric' })
})

const memberSince = computed(() => {
  return new Date().toLocaleDateString('es-ES', { month: 'long', year: 'numeric' })
})

const stats = computed(() => ({
  totalReservations: reservations.value.length,
  moneySaved: (reservations.value.length * 2.5).toFixed(2),
}))

const chartData = computed(() => {
  const days = ['L', 'M', 'X', 'J', 'V', 'S', 'D']
  return days.map((label, i) => ({
    label,
    height: Math.floor(Math.random() * 80) + 20,
    color: i < 5 ? '#3b82f6' : '#22c55e',
  }))
})

onMounted(async () => {
  try {
    const [parkRes, resRes] = await Promise.all([
      api.get('/parkings'),
      api.get('/reservations').catch(() => ({ data: [] }))
    ])
    parkings.value = parkRes.data
    reservations.value = resRes.data
  } catch {
    parkings.value = []
  }
})

const onPaymentSuccess = async () => {
  showPayment.value = false
  try {
    const res = await api.get('/me')
    authStore.user = res.data
    localStorage.setItem('user', JSON.stringify(res.data))
    notifStore.add('⭐ ¡Bienvenido a Premium! Ya tienes acceso a todas las funciones.', 'success')
  } catch {
    notifStore.add('⭐ Pago completado. Recarga la página.', 'success')
  }
}

const onPaymentError = (message) => {
  notifStore.add('❌ Error en el pago: ' + message, 'error')
}

const cancelPremium = async () => {
  try {
    await api.post('/payment/cancel-premium')
    const res = await api.get('/me')
    authStore.user = res.data
    localStorage.setItem('user', JSON.stringify(res.data))
    notifStore.add('Suscripción cancelada correctamente', 'warning')
  } catch {
    notifStore.add('❌ Error al cancelar la suscripción', 'error')
  }
}

const handleSaved = async (reservation) => {
  try {
    await api.post('/reservations', { ...reservation, type: 'recurring' })
    notifStore.add('✅ Reserva recurrente guardada correctamente', 'success')
  } catch {
    notifStore.add('❌ Error al guardar la reserva', 'error')
  }
}
</script>
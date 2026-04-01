<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-950 transition-colors duration-300 overflow-x-hidden">
    <Navbar />
    <NotificationToast />
    <RouterView />
    <CookieBanner />
  </div>
</template>

<script setup>
import Navbar from './components/Navbar.vue'
import NotificationToast from './components/NotificationToast.vue'
import CookieBanner from './components/CookieBanner.vue'
import { useThemeStore } from './stores/theme'
import { useAuthStore } from './stores/auth'
import { useNotificationsStore } from './stores/notifications'
import echo from './plugins/echo'

const themeStore = useThemeStore()
const authStore = useAuthStore()
const notifStore = useNotificationsStore()

const subscribeToParking = (parkingId) => {
  echo.channel(`parking.${parkingId}`)
    .listen('ParkingSpotUpdated', (data) => {
      const status = data.is_occupied ? 'ocupada 🔴' : 'libre 🟢'
      notifStore.add(
        `Plaza ${data.spot_number} del parking #${data.parking_id} ahora está ${status}`,
        data.is_occupied ? 'warning' : 'success'
      )
    })
}

const subscribeParkings = async () => {
  try {
    const { default: api } = await import('./api/axios')
    const res = await api.get('/parkings')
    res.data.forEach(p => subscribeToParking(p.id))
  } catch {}
}

subscribeParkings()
</script>
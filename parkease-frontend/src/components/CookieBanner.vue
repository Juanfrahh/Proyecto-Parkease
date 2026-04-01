<template>
  <Transition name="slide-up">
    <div v-if="showBanner"
      class="fixed bottom-0 left-0 right-0 z-50 p-4 md:p-6">
      <div class="max-w-4xl mx-auto bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-2xl p-5 flex flex-col md:flex-row gap-4 items-start md:items-center">

        <!-- Icono y texto -->
        <div class="flex items-start gap-3 flex-1">
          <span class="text-2xl flex-shrink-0">🍪</span>
          <div>
            <p class="font-bold text-gray-900 dark:text-white text-sm mb-1">Usamos cookies</p>
            <p class="text-gray-500 dark:text-gray-400 text-xs leading-relaxed">
              Usamos cookies propias y de terceros para mejorar tu experiencia, analizar el tráfico y personalizar el contenido.
              También solicitamos tu ubicación para mostrarte los parkings más cercanos.
              Puedes aceptar todas las cookies o configurarlas según tus preferencias.
              <button @click="showDetails = !showDetails" class="text-blue-500 hover:underline ml-1">
                {{ showDetails ? 'Ver menos' : 'Más información' }}
              </button>
            </p>

            <!-- Detalles expandibles -->
            <Transition name="fade">
              <div v-if="showDetails" class="mt-3 space-y-2">
                <div v-for="cookie in cookieTypes" :key="cookie.id"
                  class="flex items-start gap-3 bg-gray-50 dark:bg-gray-800 rounded-xl p-3">
                  <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ cookie.name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ cookie.description }}</p>
                  </div>
                  <div class="flex-shrink-0">
                    <span v-if="cookie.required"
                      class="text-xs bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400 px-2 py-0.5 rounded-full">
                      Necesaria
                    </span>
                    <button v-else
                      @click="cookie.accepted = !cookie.accepted"
                      :class="cookie.accepted ? 'bg-blue-600' : 'bg-gray-300 dark:bg-gray-600'"
                      class="relative w-10 h-5 rounded-full transition-colors duration-200 flex-shrink-0">
                      <span :class="cookie.accepted ? 'translate-x-5' : 'translate-x-1'"
                        class="absolute top-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform duration-200 block">
                      </span>
                    </button>
                  </div>
                </div>
              </div>
            </Transition>
          </div>
        </div>

        <!-- Botones -->
        <div class="flex flex-col sm:flex-row gap-2 flex-shrink-0 w-full md:w-auto">
          <button @click="rejectAll"
            class="px-4 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
            Rechazar
          </button>
          <button v-if="showDetails" @click="saveCustom"
            class="px-4 py-2.5 rounded-xl text-sm font-semibold border border-blue-600 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition">
            Guardar preferencias
          </button>
          <button @click="acceptAll"
            class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-blue-600 text-white hover:bg-blue-500 transition">
            Aceptar todas
          </button>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const showBanner = ref(false)
const showDetails = ref(false)

const cookieTypes = ref([
  {
    id: 'necessary',
    name: '🔒 Cookies necesarias',
    description: 'Imprescindibles para el funcionamiento de la web. Incluyen autenticación y sesión.',
    required: true,
    accepted: true
  },
  {
    id: 'location',
    name: '📍 Geolocalización',
    description: 'Usamos tu ubicación para mostrarte los parkings más cercanos a ti.',
    required: false,
    accepted: true
  },
  {
    id: 'analytics',
    name: '📊 Cookies analíticas',
    description: 'Nos ayudan a entender cómo usas la aplicación para mejorarla.',
    required: false,
    accepted: true
  },
  {
    id: 'preferences',
    name: '⚙️ Cookies de preferencias',
    description: 'Recuerdan tus preferencias como el tema claro/oscuro.',
    required: false,
    accepted: true
  }
])

onMounted(() => {
  const consent = localStorage.getItem('cookie_consent')
  if (!consent) {
    setTimeout(() => showBanner.value = true, 800)
  }
})

const acceptAll = () => {
  localStorage.setItem('cookie_consent', JSON.stringify({
    necessary: true,
    location: true,
    analytics: true,
    preferences: true,
    date: new Date().toISOString()
  }))
  showBanner.value = false
  requestLocation()
}

const rejectAll = () => {
  localStorage.setItem('cookie_consent', JSON.stringify({
    necessary: true,
    location: false,
    analytics: false,
    preferences: false,
    date: new Date().toISOString()
  }))
  showBanner.value = false
}

const saveCustom = () => {
  const consent = {}
  cookieTypes.value.forEach(c => { consent[c.id] = c.accepted })
  consent.date = new Date().toISOString()
  localStorage.setItem('cookie_consent', JSON.stringify(consent))
  showBanner.value = false
  if (consent.location) requestLocation()
}

const requestLocation = () => {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        localStorage.setItem('user_location', JSON.stringify({
          lat: pos.coords.latitude,
          lng: pos.coords.longitude
        }))
      },
      () => {} // Si rechaza, no pasa nada
    )
  }
}
</script>

<style scoped>
.slide-up-enter-active, .slide-up-leave-active { transition: transform 0.4s ease; }
.slide-up-enter-from, .slide-up-leave-to { transform: translateY(100%); }
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
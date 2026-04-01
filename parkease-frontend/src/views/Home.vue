<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-950">

    <!-- Header -->
    <div class="max-w-7xl mx-auto px-6 pt-8 pb-4">
      <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-1">🅿️ Encuentra tu parking</h1>
      <p class="text-gray-500 dark:text-gray-400 mb-6">Reserva tu plaza en segundos, sin complicaciones.</p>

      <!-- Buscador -->
      <div class="relative mb-6">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg">🔍</span>
        <input v-model="search" @keyup.enter="searchLocation"
          placeholder="Buscar ciudad, calle, centro comercial..."
          class="w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white placeholder-gray-400 rounded-xl pl-11 pr-32 py-3 focus:outline-none focus:border-blue-500 transition shadow-sm" />
        <button @click="searchLocation"
          class="absolute right-2 top-1/2 -translate-y-1/2 bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm font-semibold hover:bg-blue-500 transition">
          Buscar
        </button>
      </div>

      <!-- Stats -->
      <div class="grid grid-cols-3 gap-4 mb-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 text-center shadow-sm">
          <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ parkings.length }}</p>
          <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">🅿️ Parkings</p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 text-center shadow-sm">
          <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ totalFreeSpots }}</p>
          <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">🟢 Plazas libres</p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 text-center shadow-sm">
          <p class="text-3xl font-bold text-red-600 dark:text-red-400">{{ totalOccupiedSpots }}</p>
          <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">🔴 Plazas ocupadas</p>
        </div>
      </div>

      <!-- Leyenda -->
      <div class="flex items-center gap-5 mb-2 flex-wrap">
        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Leyenda:</span>
        <span class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
          <span class="w-8 h-2 bg-green-500 border border-gray-800 inline-block rounded-sm"></span> Libre (normal)
        </span>
        <span class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
          <span class="w-8 h-2 bg-green-500 border border-blue-500 inline-block rounded-sm"></span> Libre (zona azul)
        </span>
        <span class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
          <span class="w-8 h-2 bg-yellow-400 border border-gray-800 inline-block rounded-sm"></span> Reservado
        </span>
        <span class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
          <span class="w-8 h-2 bg-red-500 border border-gray-800 inline-block rounded-sm"></span> Ocupado
        </span>
      </div>

      <!-- Aviso zoom -->
      <p class="text-xs text-gray-400 dark:text-gray-500 mb-4">
        🔍 Acerca el mapa a una calle para ver las plazas disponibles
      </p>
    </div>

    <!-- Mapa + Panel -->
    <div class="max-w-7xl mx-auto px-6 pb-8 flex gap-4">
      <div class="flex-1 min-w-0">
        <div id="map" class="w-full h-[600px] rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm z-0"></div>
        <p v-if="loadingStreets" class="text-xs text-gray-400 mt-2 text-center animate-pulse">
          🗺️ Cargando datos de parkings...
        </p>
      </div>

      <!-- Panel PC -->
      <div class="hidden lg:flex w-80 flex-col bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm overflow-hidden">
        <div v-if="!selectedParking" class="flex flex-col items-center justify-center h-full p-8 text-center gap-4">
          <div class="w-20 h-20 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-4xl">🅿️</div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white">Información del parking</h3>
          <p class="text-gray-400 dark:text-gray-500 text-sm">Acerca el mapa y haz clic en una plaza para ver la información y reservar.</p>
        </div>

        <div v-else class="flex flex-col h-full overflow-y-auto">
          <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex justify-between items-start">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                P{{ selectedParking.id }}
              </div>
              <div>
                <h2 class="font-bold text-gray-900 dark:text-white text-base leading-tight">{{ selectedParking.name }}</h2>
                <span v-if="selectedParking.is_blue_zone"
                  class="text-xs bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 px-2 py-0.5 rounded-full font-medium">🔵 Zona Azul</span>
                <span v-else
                  class="text-xs bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 px-2 py-0.5 rounded-full font-medium">✅ Gratuito</span>
              </div>
            </div>
            <button @click="selectedParking = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-xl">✕</button>
          </div>

          <div class="p-5 flex flex-col gap-4 flex-1">
            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-3 flex justify-between items-center gap-2">
              <div>
                <p class="text-xs text-gray-400 mb-0.5">Dirección</p>
                <p class="text-sm text-gray-700 dark:text-gray-200 font-medium">{{ selectedParking.address }}</p>
              </div>
              <button @click="copyAddress" class="text-blue-500 hover:text-blue-600 text-lg flex-shrink-0">
                {{ copied ? '✅' : '📋' }}
              </button>
            </div>

            <div v-if="selectedParking.is_blue_zone" class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-3 flex justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-300">Precio/hora</span>
              <span class="font-bold text-blue-600 dark:text-blue-400">{{ selectedParking.price_per_hour }}€/h</span>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-3 flex justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-300">Tarifa reserva</span>
              <span class="font-bold text-gray-700 dark:text-gray-200">{{ selectedParking.reservation_fee }}€</span>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center">
              <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-2">
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ freeSpots }}</p>
                <p class="text-xs text-gray-500">Libres</p>
              </div>
              <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-xl p-2">
                <p class="text-xl font-bold text-yellow-600 dark:text-yellow-400">{{ reservedSpots }}</p>
                <p class="text-xs text-gray-500">Reservadas</p>
              </div>
              <div class="bg-red-50 dark:bg-red-900/20 rounded-xl p-2">
                <p class="text-xl font-bold text-red-600 dark:text-red-400">{{ occupiedSpots }}</p>
                <p class="text-xs text-gray-500">Ocupadas</p>
              </div>
            </div>

            <div>
              <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Selecciona una plaza</p>
              <div class="grid grid-cols-4 gap-1.5">
                <button v-for="spot in selectedSpots" :key="spot.id"
                  @click="selectSpot(spot)" :disabled="spot.is_occupied"
                  :class="[
                    'py-2 rounded-lg text-xs font-bold border-2 transition-all',
                    spot.id === selectedSpotId ? 'border-blue-500 bg-blue-500 text-white scale-110 shadow-md' :
                    spot.is_occupied ? 'bg-red-100 dark:bg-red-900/30 border-red-300 text-red-400 cursor-not-allowed' :
                    'bg-green-100 dark:bg-green-900/30 border-green-300 text-green-700 hover:scale-105'
                  ]">
                  {{ spot.spot_number }}
                </button>
              </div>
            </div>

            <div v-if="selectedSpotId" class="border-t border-gray-100 dark:border-gray-700 pt-4 flex flex-col gap-3">
              <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Detalles reserva</p>
              <div>
                <label class="text-xs text-gray-500 mb-1 block">Fecha</label>
                <input type="date" v-model="reservationForm.date"
                  class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
              </div>
              <div v-if="selectedParking.is_blue_zone" class="flex gap-2">
                <div class="flex-1">
                  <label class="text-xs text-gray-500 mb-1 block">Inicio</label>
                  <input type="time" v-model="reservationForm.start_time"
                    class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
                </div>
                <div class="flex-1">
                  <label class="text-xs text-gray-500 mb-1 block">Fin</label>
                  <input type="time" v-model="reservationForm.end_time"
                    class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-blue-500" />
                </div>
              </div>
              <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-3 flex justify-between">
                <span class="text-sm text-gray-600 dark:text-gray-300">Total</span>
                <span class="text-lg font-bold text-blue-600 dark:text-blue-400">{{ totalPrice }}€</span>
              </div>
              <button @click="makeReservation"
                class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-500 active:scale-95 transition-all">
                ✅ Confirmar reserva
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal móvil -->
    <Transition name="slide-up">
      <div v-if="selectedParking && showMobileModal"
        class="lg:hidden fixed inset-0 z-50 flex items-end bg-black/40"
        @click.self="showMobileModal = false">
        <div class="w-full bg-white dark:bg-gray-800 rounded-t-3xl shadow-2xl max-h-[80vh] overflow-y-auto p-5">
          <div class="flex justify-between items-start mb-4">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-lg">
                P{{ selectedParking.id }}
              </div>
              <div>
                <h2 class="font-bold text-gray-900 dark:text-white">{{ selectedParking.name }}</h2>
                <span v-if="selectedParking.is_blue_zone" class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full">🔵 Zona Azul</span>
                <span v-else class="text-xs bg-green-100 text-green-600 px-2 py-0.5 rounded-full">✅ Gratuito</span>
              </div>
            </div>
            <button @click="showMobileModal = false" class="text-gray-400 text-2xl">✕</button>
          </div>
          <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-3 flex justify-between mb-4">
            <p class="text-sm text-gray-700 dark:text-gray-200">{{ selectedParking.address }}</p>
            <button @click="copyAddress" class="text-blue-500 text-lg">{{ copied ? '✅' : '📋' }}</button>
          </div>
          <div class="grid grid-cols-3 gap-2 text-center mb-4">
            <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-2">
              <p class="text-xl font-bold text-green-600">{{ freeSpots }}</p>
              <p class="text-xs text-gray-500">Libres</p>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-xl p-2">
              <p class="text-xl font-bold text-yellow-600">{{ reservedSpots }}</p>
              <p class="text-xs text-gray-500">Reservadas</p>
            </div>
            <div class="bg-red-50 dark:bg-red-900/20 rounded-xl p-2">
              <p class="text-xl font-bold text-red-600">{{ occupiedSpots }}</p>
              <p class="text-xs text-gray-500">Ocupadas</p>
            </div>
          </div>
          <div class="grid grid-cols-5 gap-2 mb-4">
            <button v-for="spot in selectedSpots" :key="spot.id"
              @click="selectSpot(spot)" :disabled="spot.is_occupied"
              :class="[
                'py-2 rounded-lg text-xs font-bold border-2 transition-all',
                spot.id === selectedSpotId ? 'border-blue-500 bg-blue-500 text-white' :
                spot.is_occupied ? 'bg-red-100 border-red-300 text-red-400 cursor-not-allowed' :
                'bg-green-100 border-green-300 text-green-700'
              ]">
              {{ spot.spot_number }}
            </button>
          </div>
          <button v-if="selectedSpotId" @click="makeReservation"
            class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-500 transition">
            ✅ Confirmar reserva
          </button>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import api from '../api/axios'
import * as turf from '@turf/turf'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

const SHOW_MIN_ZOOM = 17
const SPOT_LENGTH_METERS = 5.5  // largo de una plaza (metros)
const SPOT_OFFSET_METERS = 3.5  // separación de la calle

const search = ref('')
const parkings = ref([])
const selectedParking = ref(null)
const selectedSpots = ref([])
const selectedSpotId = ref(null)
const showMobileModal = ref(false)
const copied = ref(false)
const loadingStreets = ref(false)
const mapInstance = ref(null)
const allLayers = ref([])
let refreshInterval = null
let isDrawing = false

const reservationForm = ref({
  date: new Date().toISOString().split('T')[0],
  start_time: '09:00',
  end_time: '11:00'
})

const totalFreeSpots = computed(() =>
  parkings.value.reduce((acc, p) => acc + (p.available_spots || 0), 0)
)
const totalOccupiedSpots = computed(() =>
  parkings.value.reduce((acc, p) => acc + ((p.total_spots - p.available_spots) || 0), 0)
)
const freeSpots = computed(() => selectedSpots.value.filter(s => !s.is_occupied).length)
const reservedSpots = computed(() => 0)
const occupiedSpots = computed(() => selectedSpots.value.filter(s => s.is_occupied).length)

const totalPrice = computed(() => {
  if (!selectedParking.value) return 0
  if (selectedParking.value.is_blue_zone) {
    const start = reservationForm.value.start_time?.split(':').map(Number)
    const end = reservationForm.value.end_time?.split(':').map(Number)
    if (!start || !end) return selectedParking.value.reservation_fee
    const hours = ((end[0] * 60 + end[1]) - (start[0] * 60 + start[1])) / 60
    return Math.max(0, (hours * selectedParking.value.price_per_hour + parseFloat(selectedParking.value.reservation_fee))).toFixed(2)
  }
  return selectedParking.value.reservation_fee
})

// Convertir metros a grados aproximados
const metersToLat = (m) => m / 111320
const metersToLng = (m, lat) => m / (111320 * Math.cos(lat * Math.PI / 180))

const searchLocation = async () => {
  if (!search.value.trim()) return
  try {
    const res = await fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(search.value)}&format=json&limit=1`)
    const data = await res.json()
    if (data.length > 0) {
      mapInstance.value.setView([parseFloat(data[0].lat), parseFloat(data[0].lon)], 18)
    } else {
      alert('No se encontró la ubicación.')
    }
  } catch {
    alert('Error al buscar.')
  }
}

const clearAllLayers = () => {
  allLayers.value.forEach(l => {
    try { mapInstance.value.removeLayer(l) } catch {}
  })
  allLayers.value = []
}

const drawParkingLanes = async () => {
  if (!mapInstance.value || isDrawing) return
  const zoom = mapInstance.value.getZoom()

  clearAllLayers()

  // Si zoom bajo, no dibujamos nada
  if (zoom < SHOW_MIN_ZOOM) return

  isDrawing = true
  loadingStreets.value = true

  const bounds = mapInstance.value.getBounds()
  const bbox = `${bounds.getSouth()},${bounds.getWest()},${bounds.getNorth()},${bounds.getEast()}`

  try {
    // Consulta Overpass: calles con parking:lane definido
    const query = `
      [out:json][timeout:10];
      (
        way["parking:lane:left"~"parallel|diagonal|perpendicular"](${bbox});
        way["parking:lane:right"~"parallel|diagonal|perpendicular"](${bbox});
        way["parking:lane:both"~"parallel|diagonal|perpendicular"](${bbox});
      );
      out geom;
    `

    const res = await fetch(`https://overpass-api.de/api/interpreter?data=${encodeURIComponent(query)}`)
    const data = await res.json()

    if (!data.elements || data.elements.length === 0) {
      // Si Overpass no devuelve datos con parking:lane, buscar calles genéricas
      // y usar nuestros parkings de la BD como referencia
      await drawFromDatabase()
      return
    }

    for (const way of data.elements) {
      if (!way.geometry || way.geometry.length < 2) continue

      const hasLeft = way.tags?.['parking:lane:left'] || way.tags?.['parking:lane:both']
      const hasRight = way.tags?.['parking:lane:right'] || way.tags?.['parking:lane:both']
      const isBlueZone = way.tags?.['parking:lane:left:fee'] === 'yes' ||
                         way.tags?.['parking:lane:right:fee'] === 'yes' ||
                         way.tags?.['parking:condition:left'] === 'ticket' ||
                         way.tags?.['parking:condition:right'] === 'ticket'

      const borderColor = isBlueZone ? '#3b82f6' : '#1f2937'

      // Encontrar parking más cercano de nuestra BD para saber ocupación
      const midIndex = Math.floor(way.geometry.length / 2)
      const midPoint = [way.geometry[midIndex].lat, way.geometry[midIndex].lon]
      const nearestParking = findNearestParking(midPoint)
      const ratio = nearestParking
        ? (nearestParking.total_spots - nearestParking.available_spots) / nearestParking.total_spots
        : 0

      if (hasLeft) drawLaneAlongWay(way, 'left', borderColor, ratio, nearestParking)
      if (hasRight) drawLaneAlongWay(way, 'right', borderColor, ratio, nearestParking)
    }

  } catch (err) {
    console.error('Overpass error:', err)
    await drawFromDatabase()
  } finally {
    loadingStreets.value = false
    isDrawing = false
  }
}

// Dibujar carril de parking a lo largo de una calle
const drawLaneAlongWay = (way, side, borderColor, ratio, parking) => {
  const offsetMeters = side === 'left' ? -SPOT_OFFSET_METERS : SPOT_OFFSET_METERS
  const spotsCount = parking ? parking.total_spots : 10

  // Construir línea offset paralela a la calle
  const coords = way.geometry.map(n => [n.lon, n.lat])
  const line = turf.lineString(coords)
  const offsetKm = offsetMeters / 1000

  try {
    const offsetLine = turf.lineOffset(line, offsetKm, { units: 'kilometers' })
    const offsetCoords = offsetLine.geometry.coordinates

    // Calcular largo total de la calle
    const lengthKm = turf.length(line, { units: 'kilometers' })
    const lengthM = lengthKm * 1000
    const spotLengthM = Math.min(SPOT_LENGTH_METERS, lengthM / spotsCount)

    // Dibujar cada plaza como un segmento de la línea offset
    for (let i = 0; i < spotsCount; i++) {
      const startFrac = i / spotsCount
      const endFrac = (i + 0.85) / spotsCount // 0.85 deja hueco entre plazas

      if (startFrac >= 1 || endFrac > 1) break

      const startDist = startFrac * lengthKm
      const endDist = endFrac * lengthKm

      const segment = turf.lineSliceAlong(offsetLine, startDist, endDist, { units: 'kilometers' })
      const segCoords = segment.geometry.coordinates.map(c => [c[1], c[0]])

      // Color según estado
      const spotColor = ratio >= 1 ? '#ef4444' : ratio >= 0.7 ? '#f59e0b' : '#22c55e'

      // Línea de la plaza
      const spotLine = L.polyline(segCoords, {
        color: spotColor,
        weight: 5,
        opacity: 0.9,
        lineCap: 'butt',
      }).addTo(mapInstance.value)
        .on('click', () => parking && selectParking(parking))
      allLayers.value.push(spotLine)

      // Borde exterior (línea más gruesa detrás)
      const borderLine = L.polyline(segCoords, {
        color: borderColor,
        weight: 7,
        opacity: 0.6,
        lineCap: 'butt',
      }).addTo(mapInstance.value)
        .on('click', () => parking && selectParking(parking))

      // Mover borde detrás del color
      borderLine.bringToBack()
      allLayers.value.push(borderLine)
    }
  } catch (err) {
    console.error('Error dibujando lane:', err)
  }
}

// Fallback: usar posiciones de nuestra BD cuando Overpass no tiene parking:lane
const drawFromDatabase = async () => {
  for (const parking of parkings.value) {
    try {
      const delta = 0.0004
      const bbox = `${parking.lat - delta},${parking.lng - delta},${parking.lat + delta},${parking.lng + delta}`
      const query = `[out:json][timeout:5];way["highway"~"residential|tertiary|secondary|service|living_street"](${bbox});out geom;`
      const res = await fetch(`https://overpass-api.de/api/interpreter?data=${encodeURIComponent(query)}`)
      const data = await res.json()

      if (!data.elements?.length) continue

      // Calle más cercana
      const parkingPoint = turf.point([parking.lng, parking.lat])
      let closestWay = null
      let minDist = Infinity

      for (const way of data.elements) {
        if (!way.geometry || way.geometry.length < 2) continue
        const coords = way.geometry.map(n => [n.lon, n.lat])
        try {
          const line = turf.lineString(coords)
          const nearest = turf.nearestPointOnLine(line, parkingPoint)
          if (nearest.properties.dist < minDist) {
            minDist = nearest.properties.dist
            closestWay = way
          }
        } catch {}
      }

      if (!closestWay) continue

      const spotsRes = await api.get(`/parkings/${parking.id}/spots`)
      const spots = spotsRes.data
      const borderColor = parking.is_blue_zone ? '#3b82f6' : '#1f2937'
      const ratio = (parking.total_spots - parking.available_spots) / parking.total_spots

      drawLaneAlongWayWithSpots(closestWay, spots, borderColor, ratio, parking)
    } catch (err) {
      console.error('Error fallback parking', parking.id, err)
    }
  }
  loadingStreets.value = false
  isDrawing = false
}

// Dibujar plazas individuales con estado real de cada plaza
const drawLaneAlongWayWithSpots = (way, spots, borderColor, ratio, parking) => {
  const coords = way.geometry.map(n => [n.lon, n.lat])
  const line = turf.lineString(coords)
  const lengthKm = turf.length(line, { units: 'kilometers' })

  try {
    const offsetLine = turf.lineOffset(line, SPOT_OFFSET_METERS / 1000, { units: 'kilometers' })

    spots.forEach((spot, i) => {
      const startFrac = i / spots.length
      const endFrac = (i + 0.85) / spots.length
      if (startFrac >= 1) return

      const startDist = startFrac * lengthKm
      const endDist = Math.min(endFrac * lengthKm, lengthKm)

      try {
        const segment = turf.lineSliceAlong(offsetLine, startDist, endDist, { units: 'kilometers' })
        const segCoords = segment.geometry.coordinates.map(c => [c[1], c[0]])

        const spotColor = spot.is_occupied ? '#ef4444' : '#22c55e'

        const borderLine = L.polyline(segCoords, {
          color: borderColor, weight: 7, opacity: 0.5, lineCap: 'butt'
        }).addTo(mapInstance.value).on('click', () => selectParking(parking))
        borderLine.bringToBack()
        allLayers.value.push(borderLine)

        const spotLine = L.polyline(segCoords, {
          color: spotColor, weight: 5, opacity: 0.95, lineCap: 'butt'
        }).addTo(mapInstance.value).on('click', () => selectParking(parking))
        allLayers.value.push(spotLine)
      } catch {}
    })
  } catch (err) {
    console.error('Error drawLaneWithSpots:', err)
  }
}

const findNearestParking = (point) => {
  if (!parkings.value.length) return null
  let nearest = null
  let minDist = Infinity
  for (const p of parkings.value) {
    const d = Math.sqrt(Math.pow(p.lat - point[0], 2) + Math.pow(p.lng - point[1], 2))
    if (d < minDist) { minDist = d; nearest = p }
  }
  return nearest
}

const copyAddress = async () => {
  await navigator.clipboard.writeText(selectedParking.value.address)
  copied.value = true
  setTimeout(() => copied.value = false, 2000)
}

const loadParkings = async () => {
  const res = await api.get('/parkings')
  parkings.value = res.data
  drawSimpleMarkers()
}

const drawSimpleMarkers = () => {
  clearAllLayers()
  parkings.value.forEach(parking => {
    const ratio = (parking.total_spots - parking.available_spots) / parking.total_spots
    const fillColor = ratio >= 0.9 ? '#ef4444' : ratio >= 0.5 ? '#f59e0b' : '#22c55e'
    const borderColor = parking.is_blue_zone ? '#3b82f6' : '#1f2937'
    const isUnderground = parking.is_underground

    const icon = L.divIcon({
      className: '',
      html: isUnderground ? `
        <div style="
          width: 48px; height: 48px;
          background: ${fillColor};
          border: 3px solid ${borderColor};
          border-radius: 50%;
          display: flex; align-items: center; justify-content: center;
          cursor: pointer;
          box-shadow: 0 3px 10px rgba(0,0,0,0.5);
          font-size: 11px; font-weight: 900;
          color: white; text-shadow: 0 1px 2px rgba(0,0,0,0.8);
          flex-direction: column; gap: 1px;
        ">
          <span style="font-size:8px;">🏗️</span>
          <span>P${parking.id}</span>
        </div>
      ` : `
        <div style="
          width: 44px; height: 28px;
          background: ${fillColor};
          border: 2.5px solid ${borderColor};
          border-radius: 5px;
          display: flex; align-items: center; justify-content: center;
          cursor: pointer;
          box-shadow: 0 2px 6px rgba(0,0,0,0.35);
          font-size: 11px; font-weight: 800;
          color: white; text-shadow: 0 1px 2px rgba(0,0,0,0.6);
        ">P${parking.id}</div>
      `,
      iconSize: isUnderground ? [48, 48] : [44, 28],
      iconAnchor: isUnderground ? [24, 24] : [22, 14],
    })

    const marker = L.marker([parking.lat, parking.lng], { icon })
      .addTo(mapInstance.value)
      .on('click', () => {
        if (isUnderground) {
          // Navegar a vista 3D
          window.location.href = `/parking3d/${parking.id}`
        } else {
          selectParking(parking)
        }
      })
    allLayers.value.push(marker)
  })
}

const selectParking = async (parking) => {
  selectedParking.value = parking
  selectedSpotId.value = null
  showMobileModal.value = true
  const res = await api.get(`/parkings/${parking.id}/spots`)
  selectedSpots.value = res.data
}

const selectSpot = (spot) => {
  if (!spot.is_occupied) selectedSpotId.value = spot.id
}

const makeReservation = async () => {
  try {
    await api.post('/reservations', {
      parking_id: selectedParking.value.id,
      parking_spot_id: selectedSpotId.value,
      type: 'punctual',
      date: reservationForm.value.date,
      start_time: reservationForm.value.start_time,
      end_time: reservationForm.value.end_time,
      total_price: totalPrice.value
    })
    alert('✅ Reserva confirmada correctamente')
    selectedSpotId.value = null
    showMobileModal.value = false
    await loadParkings()
    await drawParkingLanes()
  } catch {
    alert('❌ Inicia sesión para reservar una plaza.')
  }
}

onMounted(async () => {
  // Intentar usar ubicación guardada
  const savedLocation = localStorage.getItem('user_location')
  const consent = JSON.parse(localStorage.getItem('cookie_consent') || '{}')

  let initialLat = 40.4168
  let initialLng = -3.7038
  let initialZoom = 15

  if (savedLocation) {
    const loc = JSON.parse(savedLocation)
    initialLat = loc.lat
    initialLng = loc.lng
    initialZoom = 16
  } else if (consent.location && navigator.geolocation) {
    // Pedir ubicación en tiempo real
    navigator.geolocation.getCurrentPosition((pos) => {
      mapInstance.value?.setView([pos.coords.latitude, pos.coords.longitude], 16)
      localStorage.setItem('user_location', JSON.stringify({
        lat: pos.coords.latitude,
        lng: pos.coords.longitude
      }))
    })
  }

  mapInstance.value = L.map('map').setView([initialLat, initialLng], initialZoom)
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap', maxZoom: 19
  }).addTo(mapInstance.value)

  await loadParkings()
  refreshInterval = setInterval(loadParkings, 30000)
})

onUnmounted(() => {
  if (refreshInterval) clearInterval(refreshInterval)
})
</script>

<style scoped>
.slide-up-enter-active, .slide-up-leave-active { transition: transform 0.3s ease; }
.slide-up-enter-from, .slide-up-leave-to { transform: translateY(100%); }
</style>
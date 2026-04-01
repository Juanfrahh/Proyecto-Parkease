<template>
  <div class="min-h-screen bg-gray-950 flex flex-col">

    <!-- Header -->
    <div class="bg-gray-900 border-b border-gray-800 px-6 py-4 flex justify-between items-center flex-wrap gap-3">
      <div class="flex items-center gap-4">
        <RouterLink to="/" class="text-gray-400 hover:text-white transition text-sm">← Volver</RouterLink>
        <div>
          <h1 class="text-xl font-bold text-white">{{ parking?.name || 'Parking 3D' }}</h1>
          <p class="text-gray-400 text-sm">{{ parking?.address }}</p>
        </div>
      </div>

      <!-- Selector de planta -->
      <div class="flex items-center gap-3">
        <span class="text-gray-400 text-sm font-medium">Planta:</span>
        <div class="flex gap-2">
          <button v-for="f in floorList" :key="f.value"
            @click="selectFloor(f.value)"
            :class="currentFloor === f.value ? 'bg-blue-600 text-white shadow-lg' : 'bg-gray-800 text-gray-300 hover:bg-gray-700'"
            class="px-4 py-2 rounded-lg text-sm font-semibold transition">
            {{ f.label }}
          </button>
        </div>
      </div>

      <!-- Stats -->
      <div class="flex items-center gap-4">
        <div class="flex items-center gap-2 text-sm">
          <span class="w-3 h-3 rounded-full bg-cyan-400 inline-block"></span>
          <span class="text-gray-300">{{ freeSpots }} libres</span>
        </div>
        <div class="flex items-center gap-2 text-sm">
          <span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span>
          <span class="text-gray-300">{{ occupiedSpots }} ocupadas</span>
        </div>
      </div>
    </div>

    <!-- Canvas 3D + Panel -->
    <div class="flex-1 flex relative overflow-hidden">
      <div ref="canvasContainer" class="flex-1 relative">
        <canvas ref="canvas" class="w-full h-full block"></canvas>

        <!-- Tooltip -->
        <div v-if="hoveredSpot && !selectedSpot"
          class="absolute pointer-events-none bg-gray-900/95 border border-gray-600 rounded-xl px-4 py-3 shadow-2xl z-10"
          :style="{ left: tooltipX + 'px', top: tooltipY + 'px', transform: 'translate(15px, -50%)' }">
          <p class="text-white font-bold text-sm">{{ hoveredSpot.spot_number }}</p>
          <p :class="hoveredSpot.is_occupied ? 'text-red-400' : 'text-cyan-400'" class="text-xs font-medium mt-1">
            {{ hoveredSpot.is_occupied ? '🔴 Ocupada' : '🟢 Libre' }}
          </p>
          <p v-if="!hoveredSpot.is_occupied" class="text-blue-400 text-xs mt-1">Clic para ver info</p>
        </div>

        <!-- Controles -->
        <div class="absolute bottom-4 left-4 bg-gray-900/80 backdrop-blur-sm border border-gray-700 rounded-xl p-3 text-xs text-gray-400 space-y-1">
          <p>🖱️ Arrastrar → rotar</p>
          <p>⚙️ Scroll → zoom</p>
          <p>👆 Clic en coche → info</p>
        </div>

        <!-- Leyenda -->
        <div class="absolute bottom-4 right-4 bg-gray-900/80 backdrop-blur-sm border border-gray-700 rounded-xl p-3 text-xs space-y-2">
          <div class="flex items-center gap-2">
            <div class="w-8 h-3 rounded" style="background:#00e5ff; opacity:0.8;"></div>
            <span class="text-gray-300">Libre</span>
          </div>
          <div class="flex items-center gap-2">
            <div class="w-8 h-3 rounded" style="background:#ff3333; opacity:0.8;"></div>
            <span class="text-gray-300">Ocupada</span>
          </div>
        </div>
      </div>

      <!-- Panel info/reserva -->
      <Transition name="slide-right">
        <div v-if="selectedSpot" class="hidden lg:flex w-80 flex-col bg-gray-900 border-l border-gray-800 p-5 gap-4 overflow-y-auto">
          <div class="flex justify-between items-center">
            <h2 class="font-bold text-white text-lg">{{ selectedSpot.spot_number }}</h2>
            <button @click="selectedSpot = null" class="text-gray-400 hover:text-white text-xl">✕</button>
          </div>

          <!-- Estado -->
          <div :class="selectedSpot.is_occupied ? 'bg-red-900/30 border-red-700' : 'bg-cyan-900/30 border-cyan-700'"
            class="border rounded-xl p-4 text-center">
            <p class="text-3xl mb-1">{{ selectedSpot.is_occupied ? '🔴' : '🟢' }}</p>
            <p :class="selectedSpot.is_occupied ? 'text-red-400' : 'text-cyan-400'" class="font-bold text-lg">
              {{ selectedSpot.is_occupied ? 'Ocupada' : 'Libre' }}
            </p>
          </div>

          <!-- Info -->
          <div class="bg-gray-800 rounded-xl p-4 space-y-3">
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
              <span class="text-xs text-gray-400">🅿️ Parking</span>
              <span class="text-white text-sm font-medium">{{ parking?.name }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
              <span class="text-xs text-gray-400">🏗️ Planta</span>
              <span class="text-white text-sm font-medium">P-{{ currentFloor + 1 }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
              <span class="text-xs text-gray-400">🔢 Plaza</span>
              <span class="text-white text-sm font-medium">{{ selectedSpot.spot_number }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
              <span class="text-xs text-gray-400">📍 Dirección</span>
              <span class="text-white text-xs font-medium text-right max-w-36">{{ parking?.address }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
              <span class="text-xs text-gray-400">🟢 Libres</span>
              <span class="text-cyan-400 text-sm font-bold">{{ freeSpots }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
              <span class="text-xs text-gray-400">🔴 Ocupadas</span>
              <span class="text-red-400 text-sm font-bold">{{ occupiedSpots }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-xs text-gray-400">💰 Tarifa</span>
              <span class="text-yellow-400 text-sm font-bold">{{ parking?.reservation_fee || 0.50 }}€</span>
            </div>
          </div>

          <!-- Formulario reserva si libre -->
          <div v-if="!selectedSpot.is_occupied" class="flex flex-col gap-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Reservar esta plaza</p>
            <div>
              <label class="text-xs text-gray-400 mb-1 block">Fecha</label>
              <input type="date" v-model="reservationForm.date"
                class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div class="flex gap-2">
              <div class="flex-1">
                <label class="text-xs text-gray-400 mb-1 block">Inicio</label>
                <input type="time" v-model="reservationForm.start_time"
                  class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500" />
              </div>
              <div class="flex-1">
                <label class="text-xs text-gray-400 mb-1 block">Fin</label>
                <input type="time" v-model="reservationForm.end_time"
                  class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500" />
              </div>
            </div>
            <div class="bg-blue-900/30 border border-blue-700 rounded-xl p-3 flex justify-between">
              <span class="text-sm text-gray-300">Total</span>
              <span class="font-bold text-blue-400">{{ parking?.reservation_fee || 0.50 }}€</span>
            </div>
            <button @click="makeReservation"
              class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-500 active:scale-95 transition-all">
              ✅ Confirmar reserva
            </button>
          </div>

          <!-- Ocupada -->
          <div v-else class="bg-red-900/20 border border-red-800 rounded-xl p-4 text-center">
            <p class="text-red-400 text-sm font-medium">Plaza ocupada actualmente</p>
            <p class="text-gray-500 text-xs mt-1">Selecciona otra plaza libre</p>
          </div>
        </div>
      </Transition>
    </div>
    <!-- Modal móvil -->
    <Transition name="slide-up">
    <div v-if="selectedSpot"
        class="lg:hidden fixed inset-0 z-50 flex items-end bg-black/60"
        @click.self="selectedSpot = null">
        <div class="w-full bg-gray-900 rounded-t-3xl shadow-2xl max-h-[85vh] overflow-y-auto p-5">

        <!-- Handle -->
        <div class="w-12 h-1 bg-gray-600 rounded-full mx-auto mb-4"></div>

        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-white text-lg">{{ selectedSpot.spot_number }}</h2>
            <button @click="selectedSpot = null" class="text-gray-400 text-2xl">✕</button>
        </div>

        <!-- Estado -->
        <div :class="selectedSpot.is_occupied ? 'bg-red-900/30 border-red-700' : 'bg-cyan-900/30 border-cyan-700'"
            class="border rounded-xl p-4 text-center mb-4">
            <p class="text-3xl mb-1">{{ selectedSpot.is_occupied ? '🔴' : '🟢' }}</p>
            <p :class="selectedSpot.is_occupied ? 'text-red-400' : 'text-cyan-400'" class="font-bold text-lg">
            {{ selectedSpot.is_occupied ? 'Ocupada' : 'Libre' }}
            </p>
        </div>

        <!-- Info -->
        <div class="bg-gray-800 rounded-xl p-4 space-y-3 mb-4">
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
            <span class="text-xs text-gray-400">🅿️ Parking</span>
            <span class="text-white text-sm font-medium">{{ parking?.name }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
            <span class="text-xs text-gray-400">🏗️ Planta</span>
            <span class="text-white text-sm font-medium">P-{{ currentFloor + 1 }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
            <span class="text-xs text-gray-400">🔢 Plaza</span>
            <span class="text-white text-sm font-medium">{{ selectedSpot.spot_number }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
            <span class="text-xs text-gray-400">📍 Dirección</span>
            <span class="text-white text-xs font-medium">{{ parking?.address }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
            <span class="text-xs text-gray-400">🟢 Libres</span>
            <span class="text-cyan-400 text-sm font-bold">{{ freeSpots }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-700 pb-2">
            <span class="text-xs text-gray-400">🔴 Ocupadas</span>
            <span class="text-red-400 text-sm font-bold">{{ occupiedSpots }}</span>
            </div>
            <div class="flex justify-between items-center">
            <span class="text-xs text-gray-400">💰 Tarifa</span>
            <span class="text-yellow-400 text-sm font-bold">{{ parking?.reservation_fee || 0.50 }}€</span>
            </div>
        </div>

        <!-- Reserva si libre -->
        <div v-if="!selectedSpot.is_occupied" class="flex flex-col gap-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Reservar esta plaza</p>
            <div>
            <label class="text-xs text-gray-400 mb-1 block">Fecha</label>
            <input type="date" v-model="reservationForm.date"
                class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div class="flex gap-2">
            <div class="flex-1">
                <label class="text-xs text-gray-400 mb-1 block">Inicio</label>
                <input type="time" v-model="reservationForm.start_time"
                class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500" />
            </div>
            <div class="flex-1">
                <label class="text-xs text-gray-400 mb-1 block">Fin</label>
                <input type="time" v-model="reservationForm.end_time"
                class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500" />
            </div>
            </div>
            <div class="bg-blue-900/30 border border-blue-700 rounded-xl p-3 flex justify-between">
            <span class="text-sm text-gray-300">Total</span>
            <span class="font-bold text-blue-400">{{ parking?.reservation_fee || 0.50 }}€</span>
            </div>
            <button @click="makeReservation"
            class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-500 active:scale-95 transition-all mb-2">
            ✅ Confirmar reserva
            </button>
        </div>

        <!-- Ocupada -->
        <div v-else class="bg-red-900/20 border border-red-800 rounded-xl p-4 text-center">
            <p class="text-red-400 text-sm font-medium">Plaza ocupada actualmente</p>
            <p class="text-gray-500 text-xs mt-1">Selecciona otra plaza libre</p>
        </div>

        </div>
    </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import * as THREE from 'three'
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js'
import api from '../api/axios'
import { useNotificationsStore } from '../stores/notifications'

const route = useRoute()
const notifStore = useNotificationsStore()

const canvas = ref(null)
const canvasContainer = ref(null)
const parking = ref(null)
const allSpots = ref([])
const currentFloor = ref(0)
const selectedSpot = ref(null)
const hoveredSpot = ref(null)
const tooltipX = ref(0)
const tooltipY = ref(0)

const reservationForm = ref({
  date: new Date().toISOString().split('T')[0],
  start_time: '09:00',
  end_time: '11:00'
})

let renderer, scene, camera, controls, animId
let spotMeshes = []
let carMeshes = []
let mouseDownPos = { x: 0, y: 0 }

const raycaster = new THREE.Raycaster()
const mouse = new THREE.Vector2()
const clock = new THREE.Clock()

const COLS = 6
const SPOT_W = 2.6
const SPOT_D = 5.0
const GAP_W = 0.15
const LANE_W = 5.0

// ── Computed ──────────────────────────────────────────────

const floorList = computed(() => {
  const floors = parking.value?.floors || 2
  return Array.from({ length: floors }, (_, i) => ({ value: i, label: `P-${i + 1}` }))
})

const floorSpots = computed(() => {
  const total = allSpots.value.length
  const floors = parking.value?.floors || 2
  const perFloor = Math.ceil(total / floors)
  return allSpots.value.slice(currentFloor.value * perFloor, (currentFloor.value + 1) * perFloor)
})

const freeSpots = computed(() => floorSpots.value.filter(s => !s.is_occupied).length)
const occupiedSpots = computed(() => floorSpots.value.filter(s => s.is_occupied).length)

// ── Helpers ───────────────────────────────────────────────

const addLine = (from, to, color) => {
  const points = [new THREE.Vector3(...from), new THREE.Vector3(...to)]
  const geom = new THREE.BufferGeometry().setFromPoints(points)
  const mat = new THREE.LineBasicMaterial({ color })
  const line = new THREE.Line(geom, mat)
  line.userData.removable = true
  scene.add(line)
}

const addColumn = (x, z) => {
  const mat = new THREE.MeshLambertMaterial({ color: 0x64748b })
  const col = new THREE.Mesh(new THREE.BoxGeometry(0.45, 3.5, 0.45), mat)
  col.position.set(x, 1.75, z)
  col.castShadow = true
  col.userData.removable = true
  scene.add(col)
  const base = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.18, 0.75), mat)
  base.position.set(x, 0.09, z)
  base.userData.removable = true
  scene.add(base)
}

const addArrow = (x, z) => {
  const arrow = new THREE.Mesh(
    new THREE.ConeGeometry(0.28, 0.7, 4),
    new THREE.MeshBasicMaterial({ color: 0xfbbf24, transparent: true, opacity: 0.8 })
  )
  arrow.rotation.z = -Math.PI / 2
  arrow.position.set(x, 0.02, z)
  arrow.userData.removable = true
  scene.add(arrow)
}

const addCarHologram = (spot, x, z, facingSouth) => {
  const isFree = !spot.is_occupied
  const color = isFree ? 0x00e5ff : 0xff3333
  const emissive = isFree ? 0x005566 : 0x661111
  const opacity = isFree ? 0.5 : 0.75

  const group = new THREE.Group()
  group.userData.removable = true
  group.userData.isHologram = true

  // Cuerpo
  const body = new THREE.Mesh(
    new THREE.BoxGeometry(1.7, 0.5, 3.4),
    new THREE.MeshLambertMaterial({ color, emissive, transparent: true, opacity })
  )
  body.position.y = 0.4
  group.add(body)

  // Cabina
  const cabin = new THREE.Mesh(
    new THREE.BoxGeometry(1.3, 0.42, 1.9),
    new THREE.MeshLambertMaterial({ color, emissive, transparent: true, opacity: opacity * 0.75 })
  )
  cabin.position.set(0, 0.83, 0)
  group.add(cabin)

  // Ruedas
  const wheelMat = new THREE.MeshLambertMaterial({ color: 0x222222, transparent: true, opacity: 0.9 })
  ;[[-0.8, 0.18, -1.2], [0.8, 0.18, -1.2], [-0.8, 0.18, 1.2], [0.8, 0.18, 1.2]].forEach(([wx, wy, wz]) => {
    const wheel = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.28, 0.22, 10), wheelMat)
    wheel.rotation.z = Math.PI / 2
    wheel.position.set(wx, wy, wz)
    group.add(wheel)
  })

  // Wireframe
  const wire = new THREE.Mesh(
    new THREE.BoxGeometry(1.75, 0.55, 3.45),
    new THREE.MeshBasicMaterial({ color, wireframe: true, transparent: true, opacity: 0.25 })
  )
  wire.position.y = 0.4
  group.add(wire)

  // Glow suelo
  const glow = new THREE.Mesh(
    new THREE.PlaneGeometry(2.0, 3.6),
    new THREE.MeshBasicMaterial({ color, transparent: true, opacity: 0.12, side: THREE.DoubleSide })
  )
  glow.rotation.x = -Math.PI / 2
  glow.position.y = 0.01
  group.add(glow)

  group.position.set(x, 0, z)
  group.rotation.y = facingSouth ? Math.PI : 0
  scene.add(group)
  carMeshes.push(group)
}

// ── Build Floor ───────────────────────────────────────────

const buildFloor = () => {
  const toRemove = []
  scene.traverse(obj => { if (obj.userData.removable) toRemove.push(obj) })
  toRemove.forEach(obj => scene.remove(obj))
  spotMeshes = []
  carMeshes = []

  const spots = floorSpots.value
  const totalW = COLS * (SPOT_W + GAP_W) + 4
  const halfW = totalW / 2
  const northZ = -(LANE_W / 2 + SPOT_D / 2 + 0.2)
  const southZ = (LANE_W / 2 + SPOT_D / 2 + 0.2)
  const totalD = Math.abs(northZ) + southZ + SPOT_D + 2

  // Suelo
  const floor = new THREE.Mesh(
    new THREE.PlaneGeometry(totalW, totalD),
    new THREE.MeshLambertMaterial({ color: 0x1a2035 })
  )
  floor.rotation.x = -Math.PI / 2
  floor.receiveShadow = true
  floor.userData.removable = true
  scene.add(floor)

  // Carril discontinuo
  for (let x = -halfW + 1; x < halfW - 1; x += 2.5) {
    addLine([x, 0.01, 0], [x + 1.5, 0.01, 0], 0xfbbf24)
  }

  // Flechas
  for (let x = -8; x <= 8; x += 6) addArrow(x, 0)

  // Columnas detrás de las plazas
  const colBackN = northZ - SPOT_D / 2 - 0.5
  const colBackS = southZ + SPOT_D / 2 + 0.5
  for (let i = 0; i <= COLS; i += 2) {
    const cx = -halfW + 1 + i * (SPOT_W + GAP_W)
    addColumn(cx, colBackN)
    addColumn(cx, colBackS)
  }

  // Plazas norte
  spots.slice(0, COLS).forEach((spot, col) => {
    const x = -halfW + 1 + col * (SPOT_W + GAP_W) + SPOT_W / 2
    drawSpot(spot, x, northZ, false)
  })

  // Plazas sur
  spots.slice(COLS, COLS * 2).forEach((spot, col) => {
    const x = -halfW + 1 + col * (SPOT_W + GAP_W) + SPOT_W / 2
    drawSpot(spot, x, southZ, true)
  })

  // Señal de planta
  const sign = new THREE.Mesh(
    new THREE.BoxGeometry(3, 1, 0.1),
    new THREE.MeshLambertMaterial({ color: 0x1d4ed8 })
  )
  sign.position.set(0, 2.5, colBackN - 0.1)
  sign.userData.removable = true
  scene.add(sign)
}

const drawSpot = (spot, x, z, facingSouth) => {
  const isFree = !spot.is_occupied

  // Suelo pintado
  const paint = new THREE.Mesh(
    new THREE.PlaneGeometry(SPOT_W - 0.1, SPOT_D - 0.1),
    new THREE.MeshLambertMaterial({ color: isFree ? 0x0d3349 : 0x3d0d0d })
  )
  paint.rotation.x = -Math.PI / 2
  paint.position.set(x, 0.005, z)
  paint.userData.removable = true
  scene.add(paint)

  // Bordes
  const hw = SPOT_W / 2
  const hd = SPOT_D / 2
  const lc = isFree ? 0xffffff : 0xff4444
  addLine([x - hw, 0.01, z - hd], [x + hw, 0.01, z - hd], lc)
  addLine([x + hw, 0.01, z - hd], [x + hw, 0.01, z + hd], lc)
  addLine([x + hw, 0.01, z + hd], [x - hw, 0.01, z + hd], lc)
  addLine([x - hw, 0.01, z + hd], [x - hw, 0.01, z - hd], lc)

  // Holograma
  addCarHologram(spot, x, z, facingSouth)

  // Hit mesh invisible para raycast
  const hitMesh = new THREE.Mesh(
    new THREE.BoxGeometry(SPOT_W + 0.3, 1.5, SPOT_D + 0.3),
    new THREE.MeshBasicMaterial({ visible: false, side: THREE.DoubleSide })
  )
  hitMesh.position.set(x, 0.75, z)
  hitMesh.userData = { spot, removable: true }
  scene.add(hitMesh)
  spotMeshes.push(hitMesh)
}

// ── Three.js Init ─────────────────────────────────────────

const initThree = () => {
  const container = canvasContainer.value
  const w = container.clientWidth
  const h = container.clientHeight

  renderer = new THREE.WebGLRenderer({ canvas: canvas.value, antialias: true })
  renderer.setSize(w, h)
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
  renderer.shadowMap.enabled = true

  scene = new THREE.Scene()
  scene.background = new THREE.Color(0x0a0f1e)

  camera = new THREE.PerspectiveCamera(50, w / h, 0.1, 500)
  camera.position.set(0, 22, 22)
  camera.lookAt(0, 0, 0)

  controls = new OrbitControls(camera, renderer.domElement)
  controls.enableDamping = true
  controls.dampingFactor = 0.08
  controls.maxPolarAngle = Math.PI / 2.1
  controls.minDistance = 8
  controls.maxDistance = 55

  scene.add(new THREE.AmbientLight(0xffffff, 0.5))
  const dir = new THREE.DirectionalLight(0xffffff, 0.8)
  dir.position.set(15, 25, 15)
  dir.castShadow = true
  scene.add(dir)
  scene.add(new THREE.HemisphereLight(0x1a3a6e, 0x0a0f1e, 0.5))

  buildFloor()
  animate()

  window.addEventListener('resize', onResize)
  canvas.value.addEventListener('mousemove', onMouseMove)
  canvas.value.addEventListener('pointerdown', onPointerDown)
  canvas.value.addEventListener('pointerup', onPointerUp)
}

// ── Events ────────────────────────────────────────────────

const onMouseMove = (e) => {
  const rect = canvas.value.getBoundingClientRect()
  mouse.x = ((e.clientX - rect.left) / rect.width) * 2 - 1
  mouse.y = -((e.clientY - rect.top) / rect.height) * 2 + 1
  tooltipX.value = e.clientX - rect.left
  tooltipY.value = e.clientY - rect.top

  raycaster.setFromCamera(mouse, camera)
  const hits = raycaster.intersectObjects(spotMeshes)
  if (hits.length > 0 && hits[0].object.userData.spot) {
    hoveredSpot.value = hits[0].object.userData.spot
    canvas.value.style.cursor = 'pointer'
  } else {
    hoveredSpot.value = null
    canvas.value.style.cursor = 'default'
  }
}

const onPointerDown = (e) => {
  mouseDownPos = { x: e.clientX, y: e.clientY }
}

const onPointerUp = (e) => {
  const dx = Math.abs(e.clientX - mouseDownPos.x)
  const dy = Math.abs(e.clientY - mouseDownPos.y)
  if (dx > 5 || dy > 5) return // fue drag, ignorar

  raycaster.setFromCamera(mouse, camera)
  const hits = raycaster.intersectObjects(spotMeshes)
  if (hits.length > 0 && hits[0].object.userData.spot) {
    selectedSpot.value = hits[0].object.userData.spot
    hoveredSpot.value = null
  }
}

const selectFloor = (floor) => {
  currentFloor.value = floor
  selectedSpot.value = null
  buildFloor()
}

const makeReservation = async () => {
  try {
    await api.post('/reservations', {
      parking_id: parking.value.id,
      parking_spot_id: selectedSpot.value.id,
      type: 'punctual',
      date: reservationForm.value.date,
      start_time: reservationForm.value.start_time,
      end_time: reservationForm.value.end_time,
      total_price: parking.value.reservation_fee || 0.50
    })
    notifStore.add('✅ Plaza reservada correctamente', 'success')
    selectedSpot.value = null
    const res = await api.get(`/parkings/${parking.value.id}/spots`)
    allSpots.value = res.data
    buildFloor()
  } catch {
    notifStore.add('❌ Inicia sesión para reservar', 'error')
  }
}

// ── Animate ───────────────────────────────────────────────

const animate = () => {
  animId = requestAnimationFrame(animate)
  controls.update()
  const t = clock.getElapsedTime()
  carMeshes.forEach((car, i) => {
    car.position.y = Math.sin(t * 1.5 + i * 0.8) * 0.06
  })
  renderer.render(scene, camera)
}

const onResize = () => {
  if (!canvasContainer.value || !renderer) return
  const w = canvasContainer.value.clientWidth
  const h = canvasContainer.value.clientHeight
  camera.aspect = w / h
  camera.updateProjectionMatrix()
  renderer.setSize(w, h)
}

watch(currentFloor, buildFloor)

onMounted(async () => {
  try {
    const [parkRes, spotsRes] = await Promise.all([
      api.get(`/parkings/${route.params.id}`),
      api.get(`/parkings/${route.params.id}/spots`)
    ])
    parking.value = parkRes.data
    allSpots.value = spotsRes.data
    await new Promise(r => setTimeout(r, 80))
    initThree()
  } catch (e) {
    console.error(e)
    notifStore.add('❌ Error cargando el parking', 'error')
  }
})

onUnmounted(() => {
  cancelAnimationFrame(animId)
  window.removeEventListener('resize', onResize)
  if (canvas.value) {
    canvas.value.removeEventListener('mousemove', onMouseMove)
    canvas.value.removeEventListener('pointerdown', onPointerDown)
    canvas.value.removeEventListener('pointerup', onPointerUp)
  }
  if (renderer) renderer.dispose()
})
</script>

<style scoped>
.slide-right-enter-active, .slide-right-leave-active { transition: transform 0.3s ease; }
.slide-right-enter-from, .slide-right-leave-to { transform: translateX(100%); }
</style>
<template>
  <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 flex flex-col gap-4 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300">
    <div class="flex justify-between items-start">
      <div>
        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ parking.name }}</h3>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">📍 {{ parking.address }}</p>
      </div>
      <span class="bg-blue-50 dark:bg-blue-600/20 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-600/30 text-sm px-3 py-1 rounded-full font-semibold whitespace-nowrap">
        {{ parking.price_per_hour }}€/h
      </span>
    </div>

    <div class="flex items-center gap-2">
      <div class="flex-1 bg-gray-100 dark:bg-gray-700 rounded-full h-2">
        <div class="h-2 rounded-full transition-all" :class="occupancyColor" :style="{ width: occupancyPercent + '%' }"></div>
      </div>
      <span class="text-sm font-semibold" :class="spotColor">
        {{ parking.available_spots }} plazas
      </span>
    </div>

    <button
      @click="$emit('reserve', parking)"
      class="w-full bg-blue-600 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-500 active:scale-95 transition-all duration-200">
      Reservar plaza
    </button>
  </div>

  <RouterLink :to="`/parking3d/${parking.id}`"
    class="w-full text-center bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 rounded-xl font-semibold hover:bg-gray-200 dark:hover:bg-gray-600 transition text-sm">
    🏗️ Ver en 3D
  </RouterLink>

</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({ parking: Object })
defineEmits(['reserve'])

const occupancyPercent = computed(() =>
  Math.round((props.parking.available_spots / props.parking.total_spots) * 100)
)
const occupancyColor = computed(() => {
  if (occupancyPercent.value > 50) return 'bg-green-500'
  if (occupancyPercent.value > 20) return 'bg-yellow-500'
  return 'bg-red-500'
})
const spotColor = computed(() => {
  if (props.parking.available_spots > 10) return 'text-green-600 dark:text-green-400'
  if (props.parking.available_spots > 3) return 'text-yellow-600 dark:text-yellow-400'
  return 'text-red-600 dark:text-red-400'
})
</script>
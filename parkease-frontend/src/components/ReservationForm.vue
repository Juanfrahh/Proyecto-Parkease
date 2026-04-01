<template>
  <div class="bg-white rounded-2xl shadow-md p-6 flex flex-col gap-4">
    <h2 class="text-xl font-bold text-gray-800">Nueva Reserva Recurrente</h2>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Parking</label>
      <select v-model="form.parking_id" class="w-full border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <option disabled value="">Selecciona un parking</option>
        <option v-for="p in parkings" :key="p.id" :value="p.id">{{ p.name }}</option>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Días de la semana</label>
      <div class="flex flex-wrap gap-2">
        <label v-for="day in days" :key="day.value" class="flex items-center gap-1 text-sm cursor-pointer">
          <input type="checkbox" :value="day.value" v-model="form.days" class="accent-blue-600" />
          {{ day.label }}
        </label>
      </div>
    </div>

    <div class="flex gap-4">
      <div class="flex-1">
        <label class="block text-sm font-medium text-gray-700 mb-1">Hora inicio</label>
        <input type="time" v-model="form.start_time" class="w-full border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" />
      </div>
      <div class="flex-1">
        <label class="block text-sm font-medium text-gray-700 mb-1">Hora fin</label>
        <input type="time" v-model="form.end_time" class="w-full border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" />
      </div>
    </div>

    <p v-if="message" :class="success ? 'text-green-600' : 'text-red-500'" class="text-sm font-medium">
      {{ message }}
    </p>

    <button @click="submit" class="bg-green-500 text-white py-2 rounded-xl font-semibold hover:bg-green-600 transition">
      Guardar Reserva
    </button>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps({ parkings: Array })
const emit = defineEmits(['saved'])

const days = [
  { label: 'Lun', value: 'monday' },
  { label: 'Mar', value: 'tuesday' },
  { label: 'Mié', value: 'wednesday' },
  { label: 'Jue', value: 'thursday' },
  { label: 'Vie', value: 'friday' },
  { label: 'Sáb', value: 'saturday' },
  { label: 'Dom', value: 'sunday' },
]

const form = ref({ parking_id: '', days: [], start_time: '', end_time: '' })
const message = ref('')
const success = ref(false)

const submit = () => {
  if (!form.value.parking_id || !form.value.days.length || !form.value.start_time || !form.value.end_time) {
    message.value = '⚠️ Por favor completa todos los campos.'
    success.value = false
    return
  }
  emit('saved', { ...form.value })
  message.value = '✅ Reserva guardada correctamente.'
  success.value = true
  form.value = { parking_id: '', days: [], start_time: '', end_time: '' }
}
</script>
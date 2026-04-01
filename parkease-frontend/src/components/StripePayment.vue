<template>
  <div class="flex flex-col gap-4">
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-xl p-4">
      <div class="flex justify-between items-center mb-1">
        <span class="font-semibold text-gray-800 dark:text-gray-200">Plan Premium</span>
        <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">4,99€/mes</span>
      </div>
      <p class="text-xs text-gray-500 dark:text-gray-400">Cancela cuando quieras. Sin permanencia.</p>
    </div>

    <!-- Formulario tarjeta -->
    <div>
      <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
        Datos de la tarjeta
      </label>
      <div id="card-element" class="border border-gray-200 dark:border-gray-600 rounded-xl px-4 py-4 min-h-[50px]"></div>
      <p v-if="cardError" class="text-red-500 text-xs mt-2">{{ cardError }}</p>
    </div>

    <!-- Info test -->
    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-xl p-3">
      <p class="text-xs text-yellow-700 dark:text-yellow-400 font-medium">🧪 Modo test — usa esta tarjeta:</p>
      <p class="text-xs text-yellow-600 dark:text-yellow-500 mt-1 font-mono">4242 4242 4242 4242 · 12/34 · 123</p>
    </div>

    <button @click="pay" :disabled="loading || !stripeReady"
      class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-500 active:scale-95 transition-all disabled:opacity-50 flex items-center justify-center gap-2">
      <span v-if="loading" class="animate-spin">⏳</span>
      <span>{{ loading ? 'Procesando pago...' : 'Pagar 4,99€' }}</span>
    </button>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { loadStripe } from '@stripe/stripe-js'
import api from '../api/axios'

const emit = defineEmits(['success', 'error'])

const stripe = ref(null)
const cardElement = ref(null)
const cardError = ref('')
const loading = ref(false)
const stripeReady = ref(false)

onMounted(async () => {
  try {
    stripe.value = await loadStripe(import.meta.env.VITE_STRIPE_KEY)
    const elements = stripe.value.elements()

    const isDark = document.documentElement.classList.contains('dark')

    cardElement.value = elements.create('card', {
      hidePostalCode: true,
      style: {
        base: {
          fontSize: '16px',
          fontFamily: 'Inter, system-ui, sans-serif',
          color: isDark ? '#f1f5f9' : '#1f2937',
          '::placeholder': {
            color: isDark ? '#9ca3af' : '#6b7280'
          },
          iconColor: isDark ? '#60a5fa' : '#3b82f6',
        },
        invalid: {
          color: '#ef4444',
          iconColor: '#ef4444',
        }
      }
    })

    cardElement.value.mount('#card-element')
    stripeReady.value = true

    cardElement.value.on('change', (e) => {
      cardError.value = e.error ? e.error.message : ''
    })
  } catch (err) {
    console.error('Error cargando Stripe:', err)
  }
})

const pay = async () => {
  if (!stripe.value || !cardElement.value) return
  loading.value = true
  cardError.value = ''

  try {
    const { data } = await api.post('/payment/intent')

    const { paymentIntent, error } = await stripe.value.confirmCardPayment(
      data.client_secret,
      { payment_method: { card: cardElement.value } }
    )

    if (error) {
      cardError.value = error.message
      emit('error', error.message)
      return
    }

    if (paymentIntent.status === 'succeeded') {
      await api.post('/payment/confirm-premium', {
        payment_intent_id: paymentIntent.id
      })
      emit('success')
    }
  } catch (err) {
    cardError.value = 'Error al procesar el pago. Inténtalo de nuevo.'
    emit('error', err.message)
  } finally {
    loading.value = false
  }
}
</script>
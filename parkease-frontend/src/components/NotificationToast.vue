<template>
  <div class="fixed top-20 right-4 z-50 flex flex-col gap-2 w-80">
    <TransitionGroup name="toast">
      <div v-for="n in notifStore.notifications" :key="n.id"
        :class="[
          'flex items-start gap-3 p-4 rounded-xl shadow-lg border text-sm font-medium cursor-pointer',
          n.type === 'success' ? 'bg-green-50 dark:bg-green-900/30 border-green-200 dark:border-green-700 text-green-800 dark:text-green-300' :
          n.type === 'warning' ? 'bg-yellow-50 dark:bg-yellow-900/30 border-yellow-200 dark:border-yellow-700 text-yellow-800 dark:text-yellow-300' :
          n.type === 'error' ? 'bg-red-50 dark:bg-red-900/30 border-red-200 dark:border-red-700 text-red-800 dark:text-red-300' :
          'bg-blue-50 dark:bg-blue-900/30 border-blue-200 dark:border-blue-700 text-blue-800 dark:text-blue-300'
        ]"
        @click="notifStore.remove(n.id)">
        <span class="text-lg flex-shrink-0">
          {{ n.type === 'success' ? '✅' : n.type === 'warning' ? '⚠️' : n.type === 'error' ? '❌' : 'ℹ️' }}
        </span>
        <span>{{ n.message }}</span>
      </div>
    </TransitionGroup>
  </div>
</template>

<script setup>
import { useNotificationsStore } from '../stores/notifications'
const notifStore = useNotificationsStore()
</script>

<style scoped>
.toast-enter-active, .toast-leave-active { transition: all 0.3s ease; }
.toast-enter-from { opacity: 0; transform: translateX(100%); }
.toast-leave-to { opacity: 0; transform: translateX(100%); }
</style>
import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useNotificationsStore = defineStore('notifications', () => {
  const notifications = ref([])

  const add = (message, type = 'info') => {
    const id = Date.now()
    notifications.value.unshift({ id, message, type })
    setTimeout(() => remove(id), 5000)
  }

  const remove = (id) => {
    notifications.value = notifications.value.filter(n => n.id !== id)
  }

  return { notifications, add, remove }
})
import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../api/axios'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(JSON.parse(localStorage.getItem('user')) || null)
  const token = ref(localStorage.getItem('token') || null)
  const isLoggedIn = computed(() => !!token.value)
  const isPremium = computed(() => user.value?.is_premium || false)
  const isAdmin = computed(() => user.value?.is_admin || false)

  const register = async (data) => {
    try {
      const res = await api.post('/register', data)
      user.value = res.data.user
      token.value = res.data.token
      localStorage.setItem('user', JSON.stringify(res.data.user))
      localStorage.setItem('token', res.data.token)
      return true
    } catch {
      return false
    }
  }

  const login = async (email, password) => {
    try {
      const res = await api.post('/login', { email, password })
      user.value = res.data.user
      token.value = res.data.token
      localStorage.setItem('user', JSON.stringify(res.data.user))
      localStorage.setItem('token', res.data.token)
      return true
    } catch {
      return false
    }
  }

  const logout = async () => {
    try {
      await api.post('/logout')
    } finally {
      user.value = null
      token.value = null
      localStorage.removeItem('user')
      localStorage.removeItem('token')
    }
  }

  const togglePremium = async () => {
    try {
      const res = await api.post('/toggle-premium')
      user.value = res.data
      localStorage.setItem('user', JSON.stringify(res.data))
      return true
    } catch {
      return false
    }
  }

  return { user, token, isLoggedIn, isPremium, isAdmin, register, login, logout, togglePremium }
})
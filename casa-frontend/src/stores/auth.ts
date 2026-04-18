import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authApi } from '@/api/auth'
import type { Customer } from '@/types'

export const useAuthStore = defineStore('auth', () => {
  const customer = ref<Customer | null>(null)
  const token = ref<string | null>(localStorage.getItem('auth_token'))

  const isAuthenticated = computed(() => !!token.value && !!customer.value)

  function setToken(t: string) {
    token.value = t
    localStorage.setItem('auth_token', t)
  }

  function clearAuth() {
    customer.value = null
    token.value = null
    localStorage.removeItem('auth_token')
  }

  async function fetchMe() {
    if (!token.value) return
    try {
      customer.value = await authApi.me()
    } catch {
      clearAuth()
    }
  }

  async function login(email: string, password: string) {
    const res = await authApi.login({ email, password })
    setToken(res.token)
    customer.value = res.user
    return res
  }

  async function register(data: { first_name: string; last_name: string; email: string; password: string; password_confirmation: string }) {
    const res = await authApi.register(data)
    setToken(res.token)
    customer.value = res.user
    return res
  }

  async function logout() {
    try {
      await authApi.logout()
    } finally {
      clearAuth()
    }
  }

  return { customer, token, isAuthenticated, fetchMe, login, register, logout, clearAuth }
})

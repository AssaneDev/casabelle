import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { adminApi } from '@/api/admin'

export const useAdminAuthStore = defineStore('adminAuth', () => {
  const token = ref<string | null>(localStorage.getItem('admin_token'))
  const user = ref<{ id: number; name: string; email: string } | null>(null)

  const isAuthenticated = computed(() => !!token.value && !!user.value)

  async function login(email: string, password: string) {
    const res = await adminApi.login(email, password)
    token.value = res.token
    user.value = res.user
    localStorage.setItem('admin_token', res.token)
  }

  async function fetchMe() {
    if (!token.value) return
    try {
      user.value = await adminApi.me()
    } catch {
      logout()
    }
  }

  function logout() {
    token.value = null
    user.value = null
    localStorage.removeItem('admin_token')
  }

  return { token, user, isAuthenticated, login, fetchMe, logout }
})

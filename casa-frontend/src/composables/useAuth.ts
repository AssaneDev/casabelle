import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'
import { useToast } from './useToast'

export function useAuth() {
  const auth = useAuthStore()
  const router = useRouter()
  const toast = useToast()

  async function login(email: string, password: string) {
    await auth.login(email, password)
    const redirect = router.currentRoute.value.query.redirect as string
    router.push(redirect || { name: 'account' })
  }

  async function logout() {
    await auth.logout()
    router.push({ name: 'home' })
    toast.success('Déconnecté avec succès.')
  }

  return { auth, login, logout }
}

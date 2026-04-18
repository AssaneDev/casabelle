import { useWishlistStore } from '@/stores/wishlist'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'
import { useToast } from './useToast'

export function useWishlist() {
  const wishlist = useWishlistStore()
  const auth = useAuthStore()
  const router = useRouter()
  const toast = useToast()

  async function toggleWishlist(productId: number) {
    if (!auth.isAuthenticated) {
      router.push({ name: 'login' })
      return false
    }
    try {
      const inWishlist = await wishlist.toggle(productId)
      toast.success(inWishlist ? 'Ajouté à la liste de souhaits.' : 'Retiré de la liste de souhaits.')
      return inWishlist
    } catch {
      toast.error('Erreur lors de la mise à jour.')
      return false
    }
  }

  return { wishlist, toggleWishlist }
}

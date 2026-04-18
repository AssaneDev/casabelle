import { useCartStore } from '@/stores/cart'
import { useToast } from './useToast'

export function useCart() {
  const cart = useCartStore()
  const toast = useToast()

  async function addToCart(productId: number, variantId?: number | null, quantity = 1) {
    try {
      await cart.addItem(productId, variantId, quantity)
      toast.success('Produit ajouté au panier.')
    } catch (e: any) {
      toast.error(e?.response?.data?.message || 'Impossible d\'ajouter au panier.')
    }
  }

  return { cart, addToCart }
}

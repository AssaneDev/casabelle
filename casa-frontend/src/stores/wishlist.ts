import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { wishlistApi } from '@/api/wishlist'

export const useWishlistStore = defineStore('wishlist', () => {
  const items = ref<{ id: number; product: { id: number } }[]>([])

  const productIds = computed(() => items.value.map(i => i.product.id))
  const isInWishlist = (productId: number) => productIds.value.includes(productId)

  async function fetch() {
    try {
      const res = await wishlistApi.getList()
      items.value = res.data
    } catch {
      items.value = []
    }
  }

  async function toggle(productId: number) {
    const res = await wishlistApi.toggle(productId)
    if (res.in_wishlist) {
      if (!isInWishlist(productId)) {
        items.value.push({ id: Date.now(), product: { id: productId } } as any)
      }
    } else {
      items.value = items.value.filter(i => i.product.id !== productId)
    }
    return res.in_wishlist as boolean
  }

  return { items, productIds, isInWishlist, fetch, toggle }
})

import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { cartApi } from '@/api/cart'
import { nanoid } from 'nanoid'
import type { Cart } from '@/types'

export const useCartStore = defineStore('cart', () => {
  const cart = ref<Cart | null>(null)
  const isOpen = ref(false)
  const isLoading = ref(false)

  const uuid = computed(() => {
    let id = localStorage.getItem('cart_uuid')
    if (!id) {
      id = nanoid()
      localStorage.setItem('cart_uuid', id)
    }
    return id
  })

  const itemsCount = computed(() => cart.value?.items_count ?? 0)
  const total = computed(() => cart.value?.total ?? 0)
  const subtotal = computed(() => cart.value?.subtotal ?? 0)

  async function init() {
    try {
      const res = await cartApi.create(uuid.value)
      cart.value = res
    } catch (e) {
      console.error('Cart init error', e)
    }
  }

  async function addItem(productId: number, variantId?: number | null, quantity = 1) {
    isLoading.value = true
    try {
      cart.value = await cartApi.addItem(uuid.value, { product_id: productId, variant_id: variantId ?? undefined, quantity })
      isOpen.value = true
    } finally {
      isLoading.value = false
    }
  }

  async function updateItem(itemId: number, quantity: number) {
    isLoading.value = true
    try {
      cart.value = await cartApi.updateItem(uuid.value, itemId, { quantity })
    } finally {
      isLoading.value = false
    }
  }

  async function removeItem(itemId: number) {
    isLoading.value = true
    try {
      cart.value = await cartApi.removeItem(uuid.value, itemId)
    } finally {
      isLoading.value = false
    }
  }

  async function applyCoupon(code: string) {
    cart.value = await cartApi.applyCoupon(uuid.value, code)
  }

  async function removeCoupon() {
    cart.value = await cartApi.removeCoupon(uuid.value)
  }

  return {
    cart, isOpen, isLoading, uuid, itemsCount, total, subtotal,
    init, addItem, updateItem, removeItem, applyCoupon, removeCoupon,
  }
})

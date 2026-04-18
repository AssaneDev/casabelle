<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterView } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'
import { useWishlistStore } from '@/stores/wishlist'

const auth = useAuthStore()
const cart = useCartStore()
const wishlist = useWishlistStore()

onMounted(async () => {
  await cart.init()
  if (auth.token) {
    await auth.fetchMe()
    if (auth.isAuthenticated) {
      await wishlist.fetch()
    }
  }
})
</script>

<template>
  <RouterView />
</template>

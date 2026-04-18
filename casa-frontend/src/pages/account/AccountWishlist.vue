<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import ProductCard from '@/components/product/ProductCard.vue'
import { useWishlistStore } from '@/stores/wishlist'

const wishlist = useWishlistStore()
onMounted(() => wishlist.fetch())
</script>

<template>
  <div>
    <h2 class="font-heading text-2xl mb-6">Liste de Souhaits</h2>
    <div v-if="wishlist.items.length" class="grid grid-cols-2 md:grid-cols-3 gap-4">
      <ProductCard v-for="item in wishlist.items" :key="item.id" :product="(item as any).product" />
    </div>
    <div v-else class="py-16 text-center">
      <p class="font-heading text-xl text-gray-300 mb-4">Aucun produit sauvegardé</p>
      <RouterLink :to="{ name: 'catalogue' }" class="btn-primary">Explorer le catalogue</RouterLink>
    </div>
  </div>
</template>

<script setup lang="ts">
import ProductCard from './ProductCard.vue'
import BaseSkeleton from '@/components/ui/BaseSkeleton.vue'
import type { Product } from '@/types'

defineProps<{ products: Product[]; loading?: boolean; columns?: number }>()
</script>

<template>
  <div :class="['grid gap-4 md:gap-6', columns === 2 ? 'grid-cols-2' : 'grid-cols-2 md:grid-cols-3 lg:grid-cols-4']">
    <template v-if="loading">
      <div v-for="i in 8" :key="i" class="card">
        <BaseSkeleton height="320px" />
        <div class="p-4 space-y-2">
          <BaseSkeleton height="12px" width="60%" />
          <BaseSkeleton height="14px" />
          <BaseSkeleton height="16px" width="40%" />
        </div>
      </div>
    </template>
    <template v-else>
      <ProductCard v-for="product in products" :key="product.id" :product="product" />
    </template>
  </div>
  <div v-if="!loading && products.length === 0" class="py-20 text-center">
    <p class="font-heading text-2xl text-gray-300">Aucun produit trouvé</p>
  </div>
</template>

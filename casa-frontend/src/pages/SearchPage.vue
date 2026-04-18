<script setup lang="ts">
import { ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import ProductGrid from '@/components/product/ProductGrid.vue'
import BasePagination from '@/components/ui/BasePagination.vue'
import { searchApi } from '@/api/search'
import type { Product } from '@/types'

const route = useRoute()
const products = ref<Product[]>([])
const loading = ref(false)
const meta = ref({ current_page: 1, last_page: 1, total: 0, query: '' })

async function load() {
  const q = route.query.q as string
  if (!q) return
  loading.value = true
  try {
    const res = await searchApi.search({ q, page: Number(route.query.page) || 1 })
    products.value = res.data
    meta.value = res.meta
  } finally {
    loading.value = false
  }
}

watch(() => route.query, load, { immediate: true })
</script>

<template>
  <div class="max-w-7xl mx-auto px-4 py-10">
    <div class="mb-8">
      <h1 class="section-title">Résultats de recherche</h1>
      <p v-if="route.query.q" class="font-body text-sm text-gray-500 mt-2">
        {{ meta.total }} résultat(s) pour "<strong>{{ route.query.q }}</strong>"
      </p>
    </div>
    <ProductGrid :products="products" :loading="loading" />
    <BasePagination :current-page="meta.current_page" :last-page="meta.last_page" @change="() => {}" />
  </div>
</template>

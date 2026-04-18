<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import ProductGrid from '@/components/product/ProductGrid.vue'
import BasePagination from '@/components/ui/BasePagination.vue'
import { useFilters } from '@/composables/useFilters'
import { categoriesApi } from '@/api/categories'

const route = useRoute()
const { filters, applyFilters, resetFilters } = useFilters()
const category = ref<any>(null)
const products = ref<any[]>([])
const loading = ref(true)
const meta = ref({ current_page: 1, last_page: 1, total: 0 })

async function load() {
  loading.value = true
  try {
    const res = await categoriesApi.getBySlug(route.params.slug as string, { ...filters })
    category.value = res.category
    products.value = res.data
    meta.value = res.meta
  } finally {
    loading.value = false
  }
}

watch(() => [route.params.slug, route.query], load, { immediate: true })
</script>

<template>
  <div class="max-w-7xl mx-auto px-4 py-10">
    <div class="mb-8">
      <h1 class="section-title">{{ category?.name || 'Catégorie' }}</h1>
      <p v-if="category?.description" class="font-body text-sm text-gray-500 mt-2">{{ category.description }}</p>
    </div>
    <ProductGrid :products="products" :loading="loading" />
    <BasePagination :current-page="meta.current_page" :last-page="meta.last_page" @change="(p) => { filters.page = p; applyFilters() }" />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import ProductGrid from '@/components/product/ProductGrid.vue'
import BasePagination from '@/components/ui/BasePagination.vue'
import { useFilters } from '@/composables/useFilters'
import { productsApi } from '@/api/products'
import type { Product } from '@/types'

const route = useRoute()
const { filters, applyFilters, resetFilters } = useFilters()
const products = ref<Product[]>([])
const loading = ref(true)
const meta = ref({ current_page: 1, last_page: 1, total: 0 })

async function loadProducts() {
  loading.value = true
  try {
    const res = await productsApi.getList({ ...filters })
    products.value = res.data
    meta.value = res.meta
  } finally {
    loading.value = false
  }
}

watch(() => route.query, loadProducts, { immediate: true })

function changePage(page: number) {
  filters.page = page
  applyFilters()
}
</script>

<template>
  <div class="max-w-7xl mx-auto px-4 py-10">
    <div class="mb-8">
      <p class="section-subtitle mb-2">Boutique</p>
      <h1 class="section-title">Catalogue</h1>
      <p class="font-body text-sm text-gray-500 mt-2">{{ meta.total }} produits</p>
    </div>

    <div class="flex flex-col md:flex-row gap-8">
      <!-- Filters sidebar -->
      <aside class="w-full md:w-56 shrink-0 space-y-6">
        <div>
          <p class="font-body text-xs tracking-widest uppercase text-gray-500 mb-3">Prix</p>
          <div class="flex gap-2">
            <input v-model="filters.min_price" type="number" placeholder="Min" class="input-base text-sm py-2" />
            <input v-model="filters.max_price" type="number" placeholder="Max" class="input-base text-sm py-2" />
          </div>
        </div>
        <div>
          <label class="flex items-center gap-2 cursor-pointer">
            <input v-model="filters.in_stock" type="checkbox" class="w-4 h-4" />
            <span class="font-body text-sm">En stock uniquement</span>
          </label>
        </div>
        <div>
          <p class="font-body text-xs tracking-widest uppercase text-gray-500 mb-3">Trier</p>
          <select v-model="filters.sort" class="input-base text-sm py-2">
            <option value="newest">Nouveautés</option>
            <option value="price_asc">Prix croissant</option>
            <option value="price_desc">Prix décroissant</option>
          </select>
        </div>
        <button class="btn-primary w-full text-xs py-2" @click="applyFilters">Appliquer</button>
        <button class="btn-ghost w-full text-xs" @click="resetFilters">Réinitialiser</button>
      </aside>

      <!-- Products -->
      <div class="flex-1">
        <ProductGrid :products="products" :loading="loading" />
        <BasePagination :current-page="meta.current_page" :last-page="meta.last_page" :total="meta.total" @change="changePage" />
      </div>
    </div>
  </div>
</template>

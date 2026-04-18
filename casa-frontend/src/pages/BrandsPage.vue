<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { categoriesApi } from '@/api/categories'

const brands = ref<any[]>([])

onMounted(async () => {
  const res = await fetch('/api/v1/brands').then(r => r.json())
  brands.value = res
})
</script>

<template>
  <div class="max-w-7xl mx-auto px-4 py-10">
    <p class="section-subtitle mb-2">Découvrir</p>
    <h1 class="section-title mb-10">Nos Marques</h1>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <RouterLink
        v-for="brand in brands"
        :key="brand.id"
        :to="{ name: 'brand', params: { slug: brand.slug } }"
        class="card p-8 text-center hover:shadow-md hover:border-accent transition-all duration-200 group"
      >
        <img v-if="brand.logo_url" :src="brand.logo_url" :alt="brand.name" class="w-24 h-16 object-contain mx-auto mb-4" />
        <div v-else class="w-24 h-16 mx-auto mb-4 flex items-center justify-center text-2xl font-heading text-accent">{{ brand.name[0] }}</div>
        <h2 class="font-body font-medium text-sm group-hover:text-accent transition-colors">{{ brand.name }}</h2>
        <p v-if="brand.description" class="font-body text-xs text-gray-400 mt-1 line-clamp-2">{{ brand.description }}</p>
      </RouterLink>
    </div>
  </div>
</template>

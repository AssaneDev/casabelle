<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import ProductGrid from '@/components/product/ProductGrid.vue'
import { productsApi } from '@/api/products'
import { contentApi } from '@/api/content'
import type { Product, Banner } from '@/types'

const featuredProducts = ref<Product[]>([])
const newProducts = ref<Product[]>([])
const banners = ref<Banner[]>([])
const loading = ref(true)

onMounted(async () => {
  const [featuredRes, newRes, bannersRes] = await Promise.all([
    productsApi.getList({ is_featured: true as any, per_page: 8 } as any),
    productsApi.getList({ is_new: true as any, per_page: 4 } as any),
    contentApi.getBanners('hero'),
  ])
  featuredProducts.value = featuredRes.data
  newProducts.value = newRes.data
  banners.value = bannersRes
  loading.value = false
})
</script>

<template>
  <div>
    <!-- Hero Banner -->
    <section class="relative h-[70vh] bg-brand-black overflow-hidden">
      <img
        v-if="banners[0]"
        :src="banners[0].image_url ?? undefined"
        :alt="banners[0].title"
        class="absolute inset-0 w-full h-full object-cover opacity-60"
      />
      <div class="relative z-10 h-full flex flex-col items-center justify-center text-center text-white px-4">
        <p class="font-body text-xs tracking-[0.3em] uppercase text-accent mb-4">Nouveautés Printemps</p>
        <h1 class="font-heading text-5xl md:text-7xl font-light tracking-wide mb-6">
          {{ banners[0]?.title || 'La Beauté Française' }}
        </h1>
        <p class="font-body text-base text-gray-300 max-w-md mb-8">{{ banners[0]?.subtitle || 'Découvrez notre sélection de soins et maquillage premium.' }}</p>
        <RouterLink :to="{ name: 'catalogue' }" class="btn-primary">Découvrir</RouterLink>
      </div>
    </section>

    <!-- Categories Quick Links -->
    <section class="max-w-7xl mx-auto px-4 py-16">
      <p class="section-subtitle text-center mb-2">Explorer</p>
      <h2 class="section-title text-center mb-10">Nos Catégories</h2>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <RouterLink
          v-for="cat in [
            { name: 'Visage', slug: 'soin-du-visage', icon: '✦' },
            { name: 'Maquillage', slug: 'maquillage', icon: '✧' },
            { name: 'Corps', slug: 'corps-bain', icon: '◈' },
            { name: 'Cheveux', slug: 'cheveux', icon: '◇' },
            { name: 'Parfums', slug: 'parfums', icon: '◉' },
            { name: 'Solaire', slug: 'solaire', icon: '◎' },
          ]"
          :key="cat.slug"
          :to="{ name: 'category', params: { slug: cat.slug } }"
          class="flex flex-col items-center gap-3 p-6 card hover:border-accent hover:shadow-md transition-all duration-200 group"
        >
          <span class="text-2xl text-accent">{{ cat.icon }}</span>
          <span class="font-body text-sm tracking-wide group-hover:text-accent transition-colors">{{ cat.name }}</span>
        </RouterLink>
      </div>
    </section>

    <!-- Featured Products -->
    <section class="max-w-7xl mx-auto px-4 pb-16">
      <p class="section-subtitle text-center mb-2">Sélection</p>
      <h2 class="section-title text-center mb-10">Produits Vedettes</h2>
      <ProductGrid :products="featuredProducts" :loading="loading" />
      <div class="text-center mt-10">
        <RouterLink :to="{ name: 'catalogue' }" class="btn-secondary">Voir tout le catalogue</RouterLink>
      </div>
    </section>

    <!-- Scroll & Shop Banner -->
    <section class="bg-brand-black text-white py-20 px-4 text-center">
      <p class="font-body text-xs tracking-[0.3em] uppercase text-accent mb-4">Nouveauté</p>
      <h2 class="font-heading text-4xl md:text-5xl font-light mb-6">Scroll & Shop</h2>
      <p class="font-body text-gray-400 max-w-md mx-auto mb-8">Découvrez nos produits en action. Swipez, aimez, achetez.</p>
      <RouterLink :to="{ name: 'scrollshop' }" class="btn-primary">Explorer maintenant</RouterLink>
    </section>

    <!-- New Arrivals -->
    <section v-if="newProducts.length" class="max-w-7xl mx-auto px-4 py-16">
      <p class="section-subtitle text-center mb-2">Dernières arrivées</p>
      <h2 class="section-title text-center mb-10">Nouveautés</h2>
      <ProductGrid :products="newProducts" :columns="2" />
    </section>
  </div>
</template>

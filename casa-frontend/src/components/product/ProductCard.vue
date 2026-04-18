<script setup lang="ts">
import { RouterLink } from 'vue-router'
import { useCart } from '@/composables/useCart'
import { useWishlist } from '@/composables/useWishlist'
import { useWishlistStore } from '@/stores/wishlist'
import { formatPrice } from '@/utils/format'
import type { Product } from '@/types'

const props = defineProps<{ product: Product }>()
const { addToCart } = useCart()
const { toggleWishlist } = useWishlist()
const wishlistStore = useWishlistStore()
</script>

<template>
  <article class="group relative card hover:shadow-md transition-shadow duration-300">
    <RouterLink :to="{ name: 'product', params: { slug: product.slug } }" class="block">
      <div class="relative overflow-hidden aspect-[3/4] bg-gray-50">
        <img
          v-if="product.primary_image"
          :src="product.primary_image.url"
          :alt="product.primary_image.alt || product.name"
          class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
          loading="lazy"
        />
        <div v-else class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-300 text-4xl">◻</div>

        <div class="absolute top-3 left-3 flex flex-col gap-1">
          <span v-if="product.is_new" class="badge-new">Nouveau</span>
          <span v-if="product.is_on_sale" class="badge-sale">-{{ product.discount_percentage }}%</span>
        </div>

        <button
          class="absolute top-3 right-3 w-8 h-8 flex items-center justify-center bg-white/90 hover:bg-white transition-colors"
          :class="wishlistStore.isInWishlist(product.id) ? 'text-red-500' : 'text-gray-400'"
          @click.prevent="toggleWishlist(product.id)"
          aria-label="Ajouter à la liste de souhaits"
        >
          ♥
        </button>
      </div>
    </RouterLink>

    <div class="p-4">
      <p v-if="product.brand" class="font-body text-xs tracking-widest uppercase text-gray-400 mb-1">{{ product.brand.name }}</p>
      <RouterLink :to="{ name: 'product', params: { slug: product.slug } }">
        <h3 class="font-body text-sm text-brand-black line-clamp-2 hover:text-accent transition-colors">{{ product.name }}</h3>
      </RouterLink>

      <div class="flex items-center gap-2 mt-2">
        <span :class="product.is_on_sale ? 'price-sale' : 'price'">{{ formatPrice(product.price) }}</span>
        <span v-if="product.compare_price" class="price-compare text-xs">{{ formatPrice(product.compare_price) }}</span>
      </div>

      <div v-if="product.rating_average && product.review_count" class="flex items-center gap-1 mt-1">
        <span class="text-accent text-xs">★</span>
        <span class="font-body text-xs text-gray-500">{{ product.rating_average }} ({{ product.review_count }})</span>
      </div>

      <button
        v-if="product.is_in_stock"
        class="mt-3 w-full btn-primary text-xs py-2"
        @click="addToCart(product.id)"
      >
        Ajouter
      </button>
      <p v-else class="mt-3 text-xs font-body text-gray-400 text-center">Rupture de stock</p>
    </div>
  </article>
</template>

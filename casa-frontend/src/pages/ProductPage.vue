<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import ProductGrid from '@/components/product/ProductGrid.vue'
import StarRating from '@/components/ui/StarRating.vue'
import { useCart } from '@/composables/useCart'
import { useWishlist } from '@/composables/useWishlist'
import { useWishlistStore } from '@/stores/wishlist'
import { productsApi } from '@/api/products'
import { formatPrice } from '@/utils/format'
import type { Product } from '@/types'

const route = useRoute()
const { addToCart } = useCart()
const { toggleWishlist } = useWishlist()
const wishlistStore = useWishlistStore()

const product = ref<any>(null)
const related = ref<Product[]>([])
const selectedVariantId = ref<number | null>(null)
const quantity = ref(1)
const activeImage = ref<string | null>(null)
const loading = ref(true)

onMounted(() => load())
watch(() => route.params.slug, () => load())

async function load() {
  loading.value = true
  product.value = null
  try {
    product.value = await productsApi.getBySlug(route.params.slug as string)
    activeImage.value = product.value.images?.[0]?.url ?? null
    const relatedRes = await productsApi.getRelated(product.value.id)
    related.value = relatedRes
  } finally {
    loading.value = false
  }
}

async function handleAddToCart() {
  if (!product.value) return
  await addToCart(product.value.id, selectedVariantId.value, quantity.value)
}
</script>

<template>
  <div class="max-w-7xl mx-auto px-4 py-10">
    <div v-if="loading" class="h-96 flex items-center justify-center">
      <div class="animate-spin w-8 h-8 border-2 border-accent border-t-transparent rounded-full"></div>
    </div>

    <div v-else-if="product">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16">
        <!-- Images -->
        <div class="space-y-4">
          <div class="aspect-square overflow-hidden bg-gray-50">
            <img :src="activeImage || product.images?.[0]?.url" :alt="product.name" class="w-full h-full object-cover" />
          </div>
          <div v-if="product.images?.length > 1" class="flex gap-2 overflow-x-auto scrollbar-hide">
            <button
              v-for="img in product.images"
              :key="img.id"
              class="w-16 h-16 shrink-0 overflow-hidden border-2 transition-colors"
              :class="activeImage === img.url ? 'border-brand-black' : 'border-transparent'"
              @click="activeImage = img.url"
            >
              <img :src="img.url" :alt="img.alt" class="w-full h-full object-cover" />
            </button>
          </div>
        </div>

        <!-- Info -->
        <div class="space-y-5">
          <div>
            <p v-if="product.brand" class="font-body text-xs tracking-widest uppercase text-gray-400 mb-2">{{ product.brand.name }}</p>
            <h1 class="font-heading text-3xl font-light">{{ product.name }}</h1>
          </div>

          <div class="flex items-center gap-3">
            <span :class="product.is_on_sale ? 'price-sale text-xl' : 'price text-xl'">{{ formatPrice(product.price) }}</span>
            <span v-if="product.compare_price" class="price-compare">{{ formatPrice(product.compare_price) }}</span>
            <span v-if="product.is_on_sale" class="badge-sale">-{{ product.discount_percentage }}%</span>
          </div>

          <div v-if="product.reviews?.length || product.rating_average" class="flex items-center gap-2">
            <StarRating :rating="Math.round(product.rating_average || 0)" size="sm" @select="() => {}" />
            <span class="font-body text-sm text-gray-500">({{ product.review_count }} avis)</span>
          </div>

          <p v-if="product.short_description" class="font-body text-sm text-gray-600 leading-relaxed">{{ product.short_description }}</p>

          <!-- Variants -->
          <div v-if="product.variants?.length" class="space-y-3">
            <div v-for="(group, attr) in groupedVariants(product.variants)" :key="String(attr)">
              <p class="font-body text-xs tracking-widest uppercase text-gray-500 mb-2">{{ attr }}</p>
              <div class="flex flex-wrap gap-2">
                <button
                  v-for="v in group"
                  :key="v.id"
                  :class="['border px-3 py-1.5 font-body text-sm transition-colors', selectedVariantId === v.id ? 'border-brand-black bg-brand-black text-white' : 'border-gray-200 hover:border-brand-black']"
                  @click="selectedVariantId = v.id"
                >
                  {{ v.attribute_values.map((av: any) => av.value).join(' / ') }}
                </button>
              </div>
            </div>
          </div>

          <!-- Qty + Add to cart -->
          <div class="flex gap-3 items-center">
            <div class="flex border border-gray-200">
              <button class="px-3 py-2 hover:bg-gray-50 transition-colors" @click="quantity = Math.max(1, quantity - 1)">−</button>
              <span class="px-4 py-2 font-body text-sm border-x border-gray-200 min-w-[3rem] text-center">{{ quantity }}</span>
              <button class="px-3 py-2 hover:bg-gray-50 transition-colors" @click="quantity++">+</button>
            </div>
            <button
              class="btn-primary flex-1"
              :disabled="!product.is_in_stock"
              @click="handleAddToCart"
            >
              {{ product.is_in_stock ? 'Ajouter au panier' : 'Rupture de stock' }}
            </button>
            <button
              class="border border-gray-200 px-4 py-3 hover:border-accent hover:text-accent transition-colors"
              :class="wishlistStore.isInWishlist(product.id) ? 'text-red-500 border-red-200' : ''"
              @click="toggleWishlist(product.id)"
            >♥</button>
          </div>
        </div>
      </div>

      <!-- Description -->
      <div v-if="product.description" class="mt-16 border-t border-gray-100 pt-10">
        <h2 class="font-heading text-2xl mb-6">Description</h2>
        <div class="font-body text-sm text-gray-600 leading-relaxed prose max-w-none" v-html="product.description"></div>
      </div>

      <!-- Reviews -->
      <div v-if="product.reviews?.length" class="mt-16 border-t border-gray-100 pt-10">
        <h2 class="font-heading text-2xl mb-6">Avis clients ({{ product.review_count }})</h2>
        <div class="space-y-6">
          <div v-for="review in product.reviews" :key="review.id" class="border-b border-gray-100 pb-6 last:border-0">
            <div class="flex items-center gap-3 mb-2">
              <StarRating :rating="review.rating" size="sm" @select="() => {}" />
              <span class="font-body text-sm font-medium">{{ review.customer_name }}</span>
            </div>
            <p v-if="review.title" class="font-body text-sm font-medium mb-1">{{ review.title }}</p>
            <p class="font-body text-sm text-gray-600">{{ review.content }}</p>
          </div>
        </div>
      </div>

      <!-- Related -->
      <div v-if="related.length" class="mt-16 border-t border-gray-100 pt-10">
        <h2 class="font-heading text-2xl mb-8">Produits similaires</h2>
        <ProductGrid :products="related" />
      </div>
    </div>
  </div>
</template>

<script lang="ts">
function groupedVariants(variants: any[]) {
  const groups: Record<string, any[]> = {}
  for (const v of variants) {
    for (const av of v.attribute_values) {
      if (!groups[av.attribute]) groups[av.attribute] = []
      if (!groups[av.attribute].find((x: any) => x.id === v.id)) {
        groups[av.attribute].push(v)
      }
    }
  }
  return groups
}
</script>

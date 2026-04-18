<script setup lang="ts">
import { useCartStore } from '@/stores/cart'
import { formatPrice } from '@/utils/format'
import type { CartItem } from '@/types'

const props = defineProps<{ item: CartItem }>()
const cart = useCartStore()
</script>

<template>
  <div class="flex gap-4 py-4 border-b border-gray-100 last:border-0">
    <img
      v-if="item.product?.primary_image"
      :src="item.product.primary_image.url"
      :alt="item.product.primary_image.alt ?? undefined"
      class="w-20 h-24 object-cover bg-gray-50 shrink-0"
    />
    <div v-else class="w-20 h-24 bg-gray-100 shrink-0" />

    <div class="flex-1 min-w-0">
      <p class="font-body text-sm text-brand-black line-clamp-2">{{ item.product?.name }}</p>
      <p v-if="item.variant" class="font-body text-xs text-gray-400 mt-0.5">
        {{ item.variant.attribute_values?.map((av: any) => av.value).join(' · ') }}
      </p>
      <p class="font-body font-medium text-sm mt-2">{{ formatPrice(item.unit_price) }}</p>

      <div class="flex items-center gap-2 mt-3">
        <button
          class="w-7 h-7 border border-gray-200 flex items-center justify-center hover:border-brand-black transition-colors text-sm"
          @click="cart.updateItem(item.id, item.quantity - 1)"
        >−</button>
        <span class="font-body text-sm w-8 text-center">{{ item.quantity }}</span>
        <button
          class="w-7 h-7 border border-gray-200 flex items-center justify-center hover:border-brand-black transition-colors text-sm"
          @click="cart.updateItem(item.id, item.quantity + 1)"
        >+</button>
        <button
          class="ml-2 font-body text-xs text-gray-400 hover:text-red-500 transition-colors"
          @click="cart.removeItem(item.id)"
        >Retirer</button>
      </div>
    </div>

    <p class="font-body font-medium text-sm shrink-0">{{ formatPrice(item.total_price) }}</p>
  </div>
</template>

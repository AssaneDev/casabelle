<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { ordersApi } from '@/api/orders'
import { formatPrice, formatDate } from '@/utils/format'

const route = useRoute()
const order = ref<any>(null)
const loading = ref(true)

onMounted(async () => {
  order.value = await ordersApi.getByReference(route.params.reference as string)
  loading.value = false
})
</script>

<template>
  <div>
    <div v-if="loading" class="space-y-4">
      <div v-for="i in 3" :key="i" class="h-16 bg-gray-100 animate-pulse" />
    </div>
    <div v-else-if="order">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h2 class="font-heading text-2xl">{{ order.reference }}</h2>
          <p class="font-body text-sm text-gray-400">{{ formatDate(order.created_at) }}</p>
        </div>
        <span class="badge bg-gray-100 text-gray-700">{{ order.status }}</span>
      </div>

      <div class="space-y-6">
        <div class="card p-4">
          <h3 class="font-body font-medium text-sm mb-3">Articles</h3>
          <div v-for="item in order.items" :key="item.id" class="flex items-center gap-3 py-2 border-b border-gray-50 last:border-0">
            <img v-if="item.product_image" :src="item.product_image" class="w-12 h-12 object-cover" />
            <div class="flex-1">
              <p class="font-body text-sm">{{ item.product_name }}</p>
              <p class="font-body text-xs text-gray-400">Qté: {{ item.quantity }}</p>
            </div>
            <p class="font-body text-sm">{{ formatPrice(item.total_price) }}</p>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="card p-4">
            <h3 class="font-body font-medium text-sm mb-3">Adresse de livraison</h3>
            <p class="font-body text-sm text-gray-600">{{ order.shipping_address?.first_name }} {{ order.shipping_address?.last_name }}</p>
            <p class="font-body text-sm text-gray-600">{{ order.shipping_address?.address_line_1 }}</p>
            <p class="font-body text-sm text-gray-600">{{ order.shipping_address?.city }}, {{ order.shipping_address?.country }}</p>
          </div>
          <div class="card p-4">
            <h3 class="font-body font-medium text-sm mb-3">Résumé</h3>
            <div class="space-y-1">
              <div class="flex justify-between font-body text-sm">
                <span>Sous-total</span><span>{{ formatPrice(order.subtotal) }}</span>
              </div>
              <div v-if="order.discount_amount" class="flex justify-between font-body text-sm text-green-600">
                <span>Réduction</span><span>−{{ formatPrice(order.discount_amount) }}</span>
              </div>
              <div class="flex justify-between font-body text-sm">
                <span>Livraison</span><span>{{ formatPrice(order.shipping_cost) }}</span>
              </div>
              <div class="flex justify-between font-body font-medium border-t border-gray-100 pt-1">
                <span>Total</span><span>{{ formatPrice(order.total) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

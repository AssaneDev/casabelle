<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { ordersApi } from '@/api/orders'
import { formatPrice, formatDate } from '@/utils/format'

const orders = ref<any[]>([])
const loading = ref(true)

onMounted(async () => {
  const res = await ordersApi.getList()
  orders.value = res.data
  loading.value = false
})

const statusLabel: Record<string, string> = {
  pending: 'En attente', confirmed: 'Confirmée', processing: 'En préparation',
  shipped: 'Expédiée', delivered: 'Livrée', cancelled: 'Annulée',
}
const statusColor: Record<string, string> = {
  pending: 'text-yellow-600', confirmed: 'text-blue-600', processing: 'text-blue-600',
  shipped: 'text-purple-600', delivered: 'text-green-600', cancelled: 'text-red-600',
}
</script>

<template>
  <div>
    <h2 class="font-heading text-2xl mb-6">Mes Commandes</h2>
    <div v-if="loading" class="space-y-4">
      <div v-for="i in 3" :key="i" class="h-20 bg-gray-100 animate-pulse" />
    </div>
    <div v-else-if="orders.length" class="space-y-4">
      <RouterLink
        v-for="order in orders"
        :key="order.id"
        :to="{ name: 'account-order-detail', params: { reference: order.reference } }"
        class="flex items-center justify-between p-4 card hover:shadow-md transition-shadow"
      >
        <div>
          <p class="font-body font-medium text-sm">{{ order.reference }}</p>
          <p class="font-body text-xs text-gray-400">{{ formatDate(order.created_at) }} · {{ order.items?.length }} article(s)</p>
        </div>
        <div class="text-right">
          <p :class="['font-body text-sm font-medium', statusColor[order.status] || 'text-gray-600']">{{ statusLabel[order.status] || order.status }}</p>
          <p class="font-body text-sm text-brand-black">{{ formatPrice(order.total) }}</p>
        </div>
      </RouterLink>
    </div>
    <div v-else class="py-16 text-center">
      <p class="font-heading text-2xl text-gray-300 mb-4">Aucune commande</p>
      <RouterLink :to="{ name: 'catalogue' }" class="btn-primary">Commencer mes achats</RouterLink>
    </div>
  </div>
</template>

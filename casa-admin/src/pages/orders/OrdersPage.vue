<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { RouterLink } from 'vue-router'
import { adminApi } from '@/api/admin'
import Badge from '@/components/ui/Badge.vue'
import Pagination from '@/components/ui/Pagination.vue'
import { formatPrice, formatDateTime, orderStatusLabel, orderStatusVariant, paymentStatusLabel, paymentStatusVariant } from '@/utils/format'

const orders = ref<any[]>([])
const meta = ref<any>(null)
const loading = ref(true)
const search = ref('')
const statusFilter = ref('')
const page = ref(1)

async function load() {
  loading.value = true
  try {
    const res = await adminApi.orders({ search: search.value || undefined, status: statusFilter.value || undefined, page: page.value })
    orders.value = res.data
    meta.value = res.meta
  } finally { loading.value = false }
}

onMounted(load)
watch([search, statusFilter], () => { page.value = 1; load() })
</script>

<template>
  <div class="space-y-6">
    <div>
      <h2 class="font-heading text-2xl font-light">Commandes</h2>
      <p class="font-body text-sm text-gray-400">Suivi et gestion des commandes</p>
    </div>

    <div class="card p-4 flex gap-4 flex-wrap">
      <input v-model="search" type="text" placeholder="Référence..." class="input-base max-w-xs" />
      <select v-model="statusFilter" class="input-base max-w-xs">
        <option value="">Tous les statuts</option>
        <option v-for="(label, key) in orderStatusLabel" :key="key" :value="key">{{ label }}</option>
      </select>
    </div>

    <div class="card overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Référence</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Client</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Statut</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Paiement</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Total</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Date</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading"><td colspan="7" class="px-4 py-12 text-center font-body text-sm text-gray-400">Chargement...</td></tr>
            <tr v-else-if="!orders.length"><td colspan="7" class="px-4 py-12 text-center font-body text-sm text-gray-400">Aucune commande</td></tr>
            <tr v-for="o in orders" :key="o.id" class="border-b border-gray-50 hover:bg-gray-50/50">
              <td class="px-4 py-3 font-body text-sm font-medium font-mono">{{ o.reference }}</td>
              <td class="px-4 py-3 font-body text-sm text-gray-600">{{ o.customer?.email ?? '—' }}</td>
              <td class="px-4 py-3"><Badge :variant="(orderStatusVariant[o.status] as any)">{{ orderStatusLabel[o.status] ?? o.status }}</Badge></td>
              <td class="px-4 py-3"><Badge :variant="(paymentStatusVariant[o.payment_status] as any)">{{ paymentStatusLabel[o.payment_status] ?? o.payment_status }}</Badge></td>
              <td class="px-4 py-3 font-body text-sm font-medium">{{ formatPrice(o.total) }}</td>
              <td class="px-4 py-3 font-body text-xs text-gray-500">{{ formatDateTime(o.created_at) }}</td>
              <td class="px-4 py-3">
                <RouterLink :to="`/commandes/${o.id}`" class="btn-ghost text-xs px-2 py-1 border border-gray-200">Voir</RouterLink>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <Pagination v-if="meta" :meta="meta" @page="p => { page = p; load() }" />
    </div>
  </div>
</template>

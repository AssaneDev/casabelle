<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { RouterLink } from 'vue-router'
import { adminApi } from '@/api/admin'
import Badge from '@/components/ui/Badge.vue'
import Pagination from '@/components/ui/Pagination.vue'
import { formatDate } from '@/utils/format'

const customers = ref<any[]>([])
const meta = ref<any>(null)
const loading = ref(true)
const search = ref('')
const page = ref(1)

async function load() {
  loading.value = true
  try {
    const res = await adminApi.customers({ search: search.value || undefined, page: page.value })
    customers.value = res.data
    meta.value = res.meta
  } finally { loading.value = false }
}

onMounted(load)
watch([search], () => { page.value = 1; load() })
</script>

<template>
  <div class="space-y-6">
    <div>
      <h2 class="font-heading text-2xl font-light">Clients</h2>
      <p class="font-body text-sm text-gray-400">Base clients de la boutique</p>
    </div>

    <div class="card p-4">
      <input v-model="search" type="text" placeholder="Rechercher par nom ou email..." class="input-base max-w-sm" />
    </div>

    <div class="card overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Client</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Email</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Téléphone</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Commandes</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Points</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Statut</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Inscrit le</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading"><td colspan="8" class="px-4 py-12 text-center font-body text-sm text-gray-400">Chargement...</td></tr>
            <tr v-else-if="!customers.length"><td colspan="8" class="px-4 py-12 text-center font-body text-sm text-gray-400">Aucun client</td></tr>
            <tr v-for="c in customers" :key="c.id" class="border-b border-gray-50 hover:bg-gray-50/50">
              <td class="px-4 py-3 font-body text-sm font-medium">{{ c.first_name }} {{ c.last_name }}</td>
              <td class="px-4 py-3 font-body text-sm text-gray-600">{{ c.email }}</td>
              <td class="px-4 py-3 font-body text-sm text-gray-500">{{ c.phone ?? '—' }}</td>
              <td class="px-4 py-3 font-body text-sm text-center">{{ c.orders_count ?? 0 }}</td>
              <td class="px-4 py-3 font-body text-sm text-center">{{ c.loyalty_points }}</td>
              <td class="px-4 py-3"><Badge :variant="c.is_active ? 'success' : 'default'">{{ c.is_active ? 'Actif' : 'Inactif' }}</Badge></td>
              <td class="px-4 py-3 font-body text-xs text-gray-500">{{ formatDate(c.created_at) }}</td>
              <td class="px-4 py-3">
                <RouterLink :to="`/clients/${c.id}`" class="btn-ghost text-xs px-2 py-1 border border-gray-200">Voir</RouterLink>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <Pagination v-if="meta" :meta="meta" @page="p => { page = p; load() }" />
    </div>
  </div>
</template>

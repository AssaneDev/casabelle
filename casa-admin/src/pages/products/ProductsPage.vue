<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { RouterLink } from 'vue-router'
import { adminApi } from '@/api/admin'
import Badge from '@/components/ui/Badge.vue'
import Pagination from '@/components/ui/Pagination.vue'
import { formatPrice } from '@/utils/format'

const products = ref<any[]>([])
const meta = ref<any>(null)
const loading = ref(true)
const search = ref('')
const page = ref(1)
const deleting = ref<number | null>(null)

async function load() {
  loading.value = true
  try {
    const res = await adminApi.products({ search: search.value || undefined, page: page.value })
    products.value = res.data
    meta.value = res.meta
  } finally {
    loading.value = false }
}

onMounted(load)
watch([search], () => { page.value = 1; load() })

async function deleteProduct(id: number, name: string) {
  if (!confirm(`Supprimer "${name}" ?`)) return
  deleting.value = id
  try {
    await adminApi.deleteProduct(id)
    await load()
  } finally {
    deleting.value = null
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="font-heading text-2xl font-light">Produits</h2>
        <p class="font-body text-sm text-gray-400">Gérez votre catalogue</p>
      </div>
      <RouterLink to="/produits/nouveau" class="btn-primary">+ Nouveau produit</RouterLink>
    </div>

    <!-- Filters -->
    <div class="card p-4 flex gap-4">
      <input v-model="search" type="text" placeholder="Rechercher par nom ou SKU..." class="input-base max-w-sm" />
    </div>

    <!-- Table -->
    <div class="card overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400 w-16">Image</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Produit</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Catégorie</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Prix</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Stock</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Statut</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widest uppercase text-gray-400">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="7" class="px-4 py-12 text-center font-body text-sm text-gray-400">Chargement...</td>
            </tr>
            <tr v-else-if="!products.length">
              <td colspan="7" class="px-4 py-12 text-center font-body text-sm text-gray-400">Aucun produit trouvé</td>
            </tr>
            <tr v-for="p in products" :key="p.id" class="border-b border-gray-50 hover:bg-gray-50/50">
              <td class="px-4 py-3">
                <img v-if="p.images?.[0]?.url" :src="p.images[0].url" class="w-10 h-12 object-cover bg-gray-100" />
                <div v-else class="w-10 h-12 bg-gray-100 flex items-center justify-center text-gray-300 text-xs">◻</div>
              </td>
              <td class="px-4 py-3">
                <p class="font-body text-sm font-medium text-brand-black">{{ p.name }}</p>
                <p class="font-body text-xs text-gray-400">{{ p.sku }}</p>
              </td>
              <td class="px-4 py-3 font-body text-sm text-gray-600">{{ p.category?.name ?? '—' }}</td>
              <td class="px-4 py-3">
                <p class="font-body text-sm font-medium">{{ formatPrice(p.price) }}</p>
                <p v-if="p.compare_price" class="font-body text-xs text-gray-400 line-through">{{ formatPrice(p.compare_price) }}</p>
              </td>
              <td class="px-4 py-3">
                <Badge :variant="p.stock_quantity === 0 ? 'danger' : p.stock_quantity <= (p.low_stock_threshold ?? 5) ? 'warning' : 'success'">
                  {{ p.stock_quantity }}
                </Badge>
              </td>
              <td class="px-4 py-3">
                <Badge :variant="p.is_active ? 'success' : 'default'">{{ p.is_active ? 'Actif' : 'Inactif' }}</Badge>
              </td>
              <td class="px-4 py-3">
                <div class="flex items-center gap-2">
                  <RouterLink :to="`/produits/${p.id}/modifier`" class="btn-ghost text-xs px-2 py-1 border border-gray-200">Modifier</RouterLink>
                  <button
                    class="btn-ghost text-xs px-2 py-1 border border-red-200 text-red-500 hover:bg-red-50"
                    :disabled="deleting === p.id"
                    @click="deleteProduct(p.id, p.name)"
                  >Supprimer</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <Pagination v-if="meta" :meta="meta" @page="p => { page = p; load() }" />
    </div>
  </div>
</template>

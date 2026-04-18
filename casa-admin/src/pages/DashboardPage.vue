<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { adminApi } from '@/api/admin'
import StatCard from '@/components/ui/StatCard.vue'
import Badge from '@/components/ui/Badge.vue'
import { formatPrice, formatDateTime, orderStatusLabel, orderStatusVariant } from '@/utils/format'

const stats = ref<any>(null)
const loading = ref(true)

onMounted(async () => {
  try { stats.value = await adminApi.stats() } finally { loading.value = false }
})
</script>

<template>
  <div class="space-y-8">
    <div>
      <h2 class="font-heading text-2xl text-brand-black font-light mb-1">Tableau de bord</h2>
      <p class="font-body text-sm text-gray-400">Vue d'ensemble de votre boutique</p>
    </div>

    <div v-if="loading" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="i in 4" :key="i" class="card p-6 animate-pulse">
        <div class="h-3 bg-gray-100 rounded w-24 mb-3"></div>
        <div class="h-8 bg-gray-100 rounded w-32"></div>
      </div>
    </div>

    <template v-else-if="stats">
      <!-- Stats -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <StatCard label="CA du jour" :value="formatPrice(stats.revenue.today)" color="accent" />
        <StatCard label="CA du mois" :value="formatPrice(stats.revenue.month)" :sub="`Total: ${formatPrice(stats.revenue.total)}`" />
        <StatCard label="Commandes en attente" :value="stats.orders.pending" :color="stats.orders.pending > 0 ? 'danger' : 'success'" />
        <StatCard label="Nouveaux clients" :value="stats.customers.new_this_month" sub="Ce mois" />
      </div>

      <!-- Revenue chart (simple bars) -->
      <div class="card p-6">
        <h3 class="font-heading text-lg font-light mb-6">CA — 7 derniers jours</h3>
        <div v-if="stats.revenue_chart.length" class="flex items-end gap-2 h-40">
          <div
            v-for="day in stats.revenue_chart"
            :key="day.date"
            class="flex-1 flex flex-col items-center gap-1"
          >
            <span class="font-body text-xs text-gray-400">{{ formatPrice(day.revenue) }}</span>
            <div
              class="w-full bg-accent/80 hover:bg-accent transition-colors"
              :style="{ height: Math.max(4, (day.revenue / Math.max(...stats.revenue_chart.map((d: any) => d.revenue))) * 120) + 'px' }"
            ></div>
            <span class="font-body text-xs text-gray-400">{{ new Date(day.date).toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit' }) }}</span>
          </div>
        </div>
        <p v-else class="font-body text-sm text-gray-400 py-8 text-center">Aucune donnée disponible</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top products -->
        <div class="card p-6">
          <h3 class="font-heading text-lg font-light mb-4">Top produits vendus</h3>
          <div v-if="stats.top_products.length" class="space-y-3">
            <div v-for="p in stats.top_products" :key="p.product_name" class="flex items-center justify-between">
              <span class="font-body text-sm truncate flex-1 mr-4">{{ p.product_name }}</span>
              <span class="font-body text-sm text-gray-400 shrink-0">{{ p.total_sold }} vendus</span>
            </div>
          </div>
          <p v-else class="font-body text-sm text-gray-400 text-center py-4">Aucune vente</p>
        </div>

        <!-- Orders by status -->
        <div class="card p-6">
          <h3 class="font-heading text-lg font-light mb-4">Commandes par statut</h3>
          <div class="space-y-3">
            <div v-for="(count, status) in stats.orders.by_status" :key="status" class="flex items-center justify-between">
              <Badge :variant="(orderStatusVariant[status] as any)">{{ orderStatusLabel[status] ?? status }}</Badge>
              <span class="font-body text-sm font-medium">{{ count }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Low stock warning -->
      <div v-if="stats.products.low_stock > 0" class="card p-4 border-l-4 border-red-400 bg-red-50">
        <p class="font-body text-sm text-red-700">
          ⚠ <strong>{{ stats.products.low_stock }} produit(s)</strong> en stock faible.
          <RouterLink to="/produits" class="underline ml-1">Voir les produits →</RouterLink>
        </p>
      </div>
    </template>
  </div>
</template>

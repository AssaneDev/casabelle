<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { loyaltyApi } from '@/api/loyalty'
import { formatDate } from '@/utils/format'

const auth = useAuthStore()
const transactions = ref<any[]>([])
const loading = ref(true)

onMounted(async () => {
  const res = await loyaltyApi.getHistory()
  transactions.value = res.data
  loading.value = false
})
</script>

<template>
  <div>
    <h2 class="font-heading text-2xl mb-2">Programme Fidélité</h2>
    <div class="bg-brand-black text-white p-6 mb-8">
      <p class="font-body text-xs tracking-widest uppercase text-accent mb-2">Solde de points</p>
      <p class="font-heading text-5xl">{{ auth.customer?.loyalty_points ?? 0 }}</p>
      <p class="font-body text-sm text-gray-400 mt-2">1 point = 0,10 € de réduction</p>
    </div>

    <h3 class="font-heading text-xl mb-4">Historique des transactions</h3>
    <div v-if="loading" class="space-y-2">
      <div v-for="i in 5" :key="i" class="h-12 bg-gray-100 animate-pulse" />
    </div>
    <div v-else-if="transactions.length" class="space-y-2">
      <div v-for="t in transactions" :key="t.id" class="flex items-center justify-between p-3 border-b border-gray-100">
        <div>
          <p class="font-body text-sm">{{ t.description }}</p>
          <p class="font-body text-xs text-gray-400">{{ formatDate(t.created_at) }}</p>
        </div>
        <span :class="['font-body font-medium text-sm', t.type === 'credit' ? 'text-green-600' : 'text-red-500']">
          {{ t.type === 'credit' ? '+' : '−' }}{{ t.points }} pts
        </span>
      </div>
    </div>
    <p v-else class="font-body text-sm text-gray-400">Aucune transaction.</p>
  </div>
</template>

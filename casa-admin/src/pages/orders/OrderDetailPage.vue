<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { adminApi } from '@/api/admin'
import Badge from '@/components/ui/Badge.vue'
import { formatPrice, formatDateTime, orderStatusLabel, orderStatusVariant, paymentStatusLabel, paymentStatusVariant } from '@/utils/format'

const route = useRoute()
const router = useRouter()
const order = ref<any>(null)
const loading = ref(true)
const showStatusModal = ref(false)
const updatingStatus = ref(false)
const statusForm = ref({ status: '', tracking_number: '', carrier: '', comment: '' })

onMounted(async () => {
  try { order.value = await adminApi.order(Number(route.params.id)) } finally { loading.value = false }
})

async function updateStatus() {
  updatingStatus.value = true
  try {
    order.value = await adminApi.updateOrderStatus(order.value.id, statusForm.value)
    showStatusModal.value = false
  } finally { updatingStatus.value = false }
}

function openStatusModal() {
  statusForm.value = { status: order.value.status, tracking_number: order.value.tracking_number ?? '', carrier: order.value.carrier ?? '', comment: '' }
  showStatusModal.value = true
}
</script>

<template>
  <div class="max-w-4xl space-y-6">
    <div class="flex items-center gap-4">
      <RouterLink to="/commandes" class="font-body text-sm text-gray-400 hover:text-brand-black">← Retour</RouterLink>
      <h2 class="font-heading text-2xl font-light flex-1">Commande {{ order?.reference }}</h2>
      <button v-if="order" @click="openStatusModal" class="btn-primary">Changer le statut</button>
    </div>

    <div v-if="loading" class="card p-8 text-center font-body text-sm text-gray-400">Chargement...</div>

    <template v-else-if="order">
      <!-- Header info -->
      <div class="grid grid-cols-3 gap-4">
        <div class="card p-4">
          <p class="font-body text-xs text-gray-400 mb-1">Statut commande</p>
          <Badge :variant="(orderStatusVariant[order.status] as any)">{{ orderStatusLabel[order.status] }}</Badge>
        </div>
        <div class="card p-4">
          <p class="font-body text-xs text-gray-400 mb-1">Statut paiement</p>
          <Badge :variant="(paymentStatusVariant[order.payment_status] as any)">{{ paymentStatusLabel[order.payment_status] }}</Badge>
        </div>
        <div class="card p-4">
          <p class="font-body text-xs text-gray-400 mb-1">Date</p>
          <p class="font-body text-sm">{{ formatDateTime(order.created_at) }}</p>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-6">
        <!-- Client -->
        <div class="card p-6">
          <h3 class="font-heading text-lg font-light mb-4">Client</h3>
          <p class="font-body text-sm font-medium">{{ order.customer?.first_name }} {{ order.customer?.last_name }}</p>
          <p class="font-body text-sm text-gray-500">{{ order.customer?.email }}</p>
          <p v-if="order.customer?.phone" class="font-body text-sm text-gray-500">{{ order.customer.phone }}</p>
        </div>

        <!-- Expédition -->
        <div class="card p-6">
          <h3 class="font-heading text-lg font-light mb-4">Expédition</h3>
          <div v-if="order.tracking_number" class="space-y-1">
            <p class="font-body text-xs text-gray-400">Transporteur</p>
            <p class="font-body text-sm">{{ order.carrier ?? '—' }}</p>
            <p class="font-body text-xs text-gray-400 mt-2">Numéro de suivi</p>
            <p class="font-body text-sm font-mono">{{ order.tracking_number }}</p>
          </div>
          <p v-else class="font-body text-sm text-gray-400">Pas encore expédiée</p>
        </div>
      </div>

      <!-- Items -->
      <div class="card overflow-hidden">
        <div class="p-4 border-b border-gray-100">
          <h3 class="font-heading text-lg font-light">Articles</h3>
        </div>
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Produit</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">SKU</th>
              <th class="px-4 py-3 text-center font-body text-xs tracking-widests uppercase text-gray-400">Qté</th>
              <th class="px-4 py-3 text-right font-body text-xs tracking-widests uppercase text-gray-400">Prix unit.</th>
              <th class="px-4 py-3 text-right font-body text-xs tracking-widests uppercase text-gray-400">Total</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in order.items" :key="item.id" class="border-b border-gray-50">
              <td class="px-4 py-3 font-body text-sm">{{ item.product_name }}</td>
              <td class="px-4 py-3 font-body text-xs text-gray-400 font-mono">{{ item.product_sku }}</td>
              <td class="px-4 py-3 font-body text-sm text-center">{{ item.quantity }}</td>
              <td class="px-4 py-3 font-body text-sm text-right">{{ formatPrice(item.unit_price) }}</td>
              <td class="px-4 py-3 font-body text-sm font-medium text-right">{{ formatPrice(item.total_price) }}</td>
            </tr>
          </tbody>
        </table>
        <div class="p-4 border-t border-gray-100 space-y-1 text-right">
          <p class="font-body text-sm text-gray-500">Sous-total : <span class="text-brand-black">{{ formatPrice(order.subtotal) }}</span></p>
          <p v-if="order.discount_amount" class="font-body text-sm text-green-600">Réduction : -{{ formatPrice(order.discount_amount) }}</p>
          <p class="font-body text-sm text-gray-500">Livraison : <span class="text-brand-black">{{ formatPrice(order.shipping_cost) }}</span></p>
          <p class="font-body text-base font-medium">Total : {{ formatPrice(order.total) }}</p>
        </div>
      </div>

      <!-- Historique statuts -->
      <div v-if="order.status_history?.length" class="card p-6">
        <h3 class="font-heading text-lg font-light mb-4">Historique</h3>
        <div class="space-y-3">
          <div v-for="h in order.status_history" :key="h.id" class="flex items-start gap-3">
            <div class="w-2 h-2 rounded-full bg-accent mt-1.5 shrink-0"></div>
            <div>
              <Badge :variant="(orderStatusVariant[h.status] as any)">{{ orderStatusLabel[h.status] }}</Badge>
              <p v-if="h.comment" class="font-body text-xs text-gray-500 mt-0.5">{{ h.comment }}</p>
              <p class="font-body text-xs text-gray-400">{{ formatDateTime(h.created_at) }}</p>
            </div>
          </div>
        </div>
      </div>
    </template>

    <!-- Status modal -->
    <div v-if="showStatusModal" class="fixed inset-0 z-50 flex items-center justify-center bg-brand-black/60 backdrop-blur-sm p-4">
      <div class="bg-white w-full max-w-md p-6 space-y-4">
        <h3 class="font-heading text-xl">Changer le statut</h3>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Nouveau statut</label>
          <select v-model="statusForm.status" class="input-base">
            <option v-for="(label, key) in orderStatusLabel" :key="key" :value="key">{{ label }}</option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Transporteur</label>
            <input v-model="statusForm.carrier" type="text" class="input-base" />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">N° suivi</label>
            <input v-model="statusForm.tracking_number" type="text" class="input-base" />
          </div>
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Commentaire</label>
          <textarea v-model="statusForm.comment" class="input-base" rows="2"></textarea>
        </div>
        <div class="flex gap-3 pt-2">
          <button class="btn-primary flex-1" :disabled="updatingStatus" @click="updateStatus">
            {{ updatingStatus ? 'Mise à jour...' : 'Confirmer' }}
          </button>
          <button class="btn-secondary" @click="showStatusModal = false">Annuler</button>
        </div>
      </div>
    </div>
  </div>
</template>

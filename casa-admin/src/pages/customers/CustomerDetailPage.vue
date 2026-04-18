<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { adminApi } from '@/api/admin'
import Badge from '@/components/ui/Badge.vue'
import { formatPrice, formatDate, orderStatusLabel, orderStatusVariant } from '@/utils/format'

const route = useRoute()
const customer = ref<any>(null)
const loading = ref(true)
const saving = ref(false)
const editMode = ref(false)
const form = ref({ first_name: '', last_name: '', email: '', phone: '', is_active: true, loyalty_points: 0 })

onMounted(async () => {
  try {
    customer.value = await adminApi.customer(Number(route.params.id))
    Object.assign(form.value, {
      first_name: customer.value.first_name, last_name: customer.value.last_name,
      email: customer.value.email, phone: customer.value.phone ?? '',
      is_active: customer.value.is_active, loyalty_points: customer.value.loyalty_points,
    })
  } finally { loading.value = false }
})

async function save() {
  saving.value = true
  try {
    customer.value = await adminApi.updateCustomer(customer.value.id, form.value)
    editMode.value = false
  } finally { saving.value = false }
}
</script>

<template>
  <div class="max-w-4xl space-y-6">
    <div class="flex items-center gap-4">
      <RouterLink to="/clients" class="font-body text-sm text-gray-400 hover:text-brand-black">← Retour</RouterLink>
      <h2 class="font-heading text-2xl font-light flex-1">
        {{ customer ? customer.first_name + ' ' + customer.last_name : '...' }}
      </h2>
      <button v-if="!editMode" @click="editMode = true" class="btn-secondary">Modifier</button>
    </div>

    <div v-if="loading" class="card p-8 text-center font-body text-sm text-gray-400">Chargement...</div>

    <template v-else-if="customer">
      <!-- Infos -->
      <div class="card p-6">
        <h3 class="font-heading text-lg font-light border-b border-gray-100 pb-3 mb-4">Informations</h3>
        <template v-if="editMode">
          <div class="grid grid-cols-2 gap-4 mb-4">
            <div><label class="block font-body text-xs text-gray-400 mb-1">Prénom</label><input v-model="form.first_name" class="input-base" /></div>
            <div><label class="block font-body text-xs text-gray-400 mb-1">Nom</label><input v-model="form.last_name" class="input-base" /></div>
            <div><label class="block font-body text-xs text-gray-400 mb-1">Email</label><input v-model="form.email" type="email" class="input-base" /></div>
            <div><label class="block font-body text-xs text-gray-400 mb-1">Téléphone</label><input v-model="form.phone" class="input-base" /></div>
            <div><label class="block font-body text-xs text-gray-400 mb-1">Points fidélité</label><input v-model="form.loyalty_points" type="number" class="input-base" /></div>
            <div class="flex items-end pb-2"><label class="flex items-center gap-2 cursor-pointer"><input v-model="form.is_active" type="checkbox" class="w-4 h-4" /><span class="font-body text-sm">Compte actif</span></label></div>
          </div>
          <div class="flex gap-3">
            <button class="btn-primary" :disabled="saving" @click="save">{{ saving ? 'Enregistrement...' : 'Enregistrer' }}</button>
            <button class="btn-secondary" @click="editMode = false">Annuler</button>
          </div>
        </template>
        <template v-else>
          <div class="grid grid-cols-2 gap-4">
            <div><p class="font-body text-xs text-gray-400">Email</p><p class="font-body text-sm">{{ customer.email }}</p></div>
            <div><p class="font-body text-xs text-gray-400">Téléphone</p><p class="font-body text-sm">{{ customer.phone ?? '—' }}</p></div>
            <div><p class="font-body text-xs text-gray-400">Points fidélité</p><p class="font-body text-sm font-medium text-accent">{{ customer.loyalty_points }}</p></div>
            <div><p class="font-body text-xs text-gray-400">Statut</p><Badge :variant="customer.is_active ? 'success' : 'default'">{{ customer.is_active ? 'Actif' : 'Inactif' }}</Badge></div>
            <div><p class="font-body text-xs text-gray-400">Inscrit le</p><p class="font-body text-sm">{{ formatDate(customer.created_at) }}</p></div>
            <div><p class="font-body text-xs text-gray-400">Dernière connexion</p><p class="font-body text-sm">{{ customer.last_login_at ? formatDate(customer.last_login_at) : '—' }}</p></div>
          </div>
        </template>
      </div>

      <!-- Dernières commandes -->
      <div class="card overflow-hidden">
        <div class="p-4 border-b border-gray-100"><h3 class="font-heading text-lg font-light">Dernières commandes</h3></div>
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
              <th class="px-4 py-2 text-left font-body text-xs text-gray-400">Référence</th>
              <th class="px-4 py-2 text-left font-body text-xs text-gray-400">Statut</th>
              <th class="px-4 py-2 text-right font-body text-xs text-gray-400">Total</th>
              <th class="px-4 py-2 text-left font-body text-xs text-gray-400">Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="!customer.orders?.length"><td colspan="4" class="px-4 py-8 text-center font-body text-sm text-gray-400">Aucune commande</td></tr>
            <tr v-for="o in customer.orders" :key="o.id" class="border-b border-gray-50">
              <td class="px-4 py-2 font-body text-sm font-mono">{{ o.reference }}</td>
              <td class="px-4 py-2"><Badge :variant="(orderStatusVariant[o.status] as any)">{{ orderStatusLabel[o.status] }}</Badge></td>
              <td class="px-4 py-2 font-body text-sm text-right">{{ formatPrice(o.total) }}</td>
              <td class="px-4 py-2 font-body text-xs text-gray-500">{{ formatDate(o.created_at) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </template>
  </div>
</template>

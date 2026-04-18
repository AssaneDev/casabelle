<script setup lang="ts">
import { ref, onMounted } from 'vue'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseModal from '@/components/ui/BaseModal.vue'
import { addressesApi } from '@/api/addresses'
import { useToast } from '@/composables/useToast'
import type { CustomerAddress } from '@/types'

const addresses = ref<CustomerAddress[]>([])
const showModal = ref(false)
const loading = ref(false)
const toast = useToast()
const form = ref<Partial<CustomerAddress>>({ country: 'FR', is_default: false })

onMounted(async () => {
  addresses.value = await addressesApi.getList()
})

async function save() {
  loading.value = true
  try {
    const created = await addressesApi.create(form.value)
    addresses.value.unshift(created)
    showModal.value = false
    toast.success('Adresse ajoutée.')
  } catch {
    toast.error('Erreur lors de la sauvegarde.')
  } finally {
    loading.value = false
  }
}

async function remove(id: number) {
  await addressesApi.remove(id)
  addresses.value = addresses.value.filter(a => a.id !== id)
  toast.success('Adresse supprimée.')
}
</script>

<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h2 class="font-heading text-2xl">Mes Adresses</h2>
      <BaseButton size="sm" @click="showModal = true">+ Ajouter</BaseButton>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div v-for="address in addresses" :key="address.id" class="card p-4 relative">
        <span v-if="address.is_default" class="badge-accent absolute top-3 right-3">Par défaut</span>
        <p class="font-body font-medium text-sm">{{ address.first_name }} {{ address.last_name }}</p>
        <p class="font-body text-sm text-gray-600">{{ address.address_line_1 }}</p>
        <p class="font-body text-sm text-gray-600">{{ address.city }}, {{ address.country }}</p>
        <p class="font-body text-sm text-gray-600">{{ address.phone }}</p>
        <button class="mt-3 font-body text-xs text-red-500 hover:underline" @click="remove(address.id!)">Supprimer</button>
      </div>
    </div>

    <div v-if="!addresses.length" class="py-16 text-center">
      <p class="font-heading text-xl text-gray-300">Aucune adresse enregistrée</p>
    </div>

    <BaseModal :open="showModal" title="Nouvelle adresse" @close="showModal = false">
      <form class="space-y-3" @submit.prevent="save">
        <div class="grid grid-cols-2 gap-3">
          <BaseInput v-model="form.first_name as string" label="Prénom" />
          <BaseInput v-model="form.last_name as string" label="Nom" />
        </div>
        <BaseInput v-model="form.phone as string" label="Téléphone" />
        <BaseInput v-model="form.address_line_1 as string" label="Adresse" />
        <BaseInput v-model="form.city as string" label="Ville" />
        <BaseInput v-model="form.country as string" label="Pays (code)" placeholder="MA" />
        <label class="flex items-center gap-2 cursor-pointer">
          <input v-model="form.is_default" type="checkbox" class="w-4 h-4" />
          <span class="font-body text-sm">Adresse par défaut</span>
        </label>
        <BaseButton type="submit" :loading="loading" class="w-full">Sauvegarder</BaseButton>
      </form>
    </BaseModal>
  </div>
</template>

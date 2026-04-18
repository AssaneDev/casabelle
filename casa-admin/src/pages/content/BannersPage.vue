<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { adminApi } from '@/api/admin'
import Badge from '@/components/ui/Badge.vue'
import { formatDate } from '@/utils/format'

const banners = ref<any[]>([])
const loading = ref(true)
const saving = ref(false)
const deleting = ref<number | null>(null)
const showModal = ref(false)
const editingId = ref<number | null>(null)
const error = ref('')

const form = ref({
  title: '', subtitle: '', image_url: '', link_url: '',
  placement: 'hero', position: 0, is_active: true,
  starts_at: '', ends_at: '',
})

async function load() {
  loading.value = true
  try {
    banners.value = await adminApi.banners()
  } finally { loading.value = false }
}

onMounted(load)

function openCreate() {
  editingId.value = null
  form.value = { title: '', subtitle: '', image_url: '', link_url: '', placement: 'hero', position: 0, is_active: true, starts_at: '', ends_at: '' }
  error.value = ''
  showModal.value = true
}

function openEdit(b: any) {
  editingId.value = b.id
  form.value = {
    title: b.title, subtitle: b.subtitle ?? '', image_url: b.image_url ?? '',
    link_url: b.link_url ?? '', placement: b.placement ?? 'hero',
    position: b.position, is_active: b.is_active,
    starts_at: b.starts_at ? b.starts_at.slice(0, 16) : '',
    ends_at: b.ends_at ? b.ends_at.slice(0, 16) : '',
  }
  error.value = ''
  showModal.value = true
}

async function handleSubmit() {
  saving.value = true
  error.value = ''
  try {
    const data = {
      ...form.value,
      starts_at: form.value.starts_at || null,
      ends_at: form.value.ends_at || null,
    }
    if (editingId.value) {
      await adminApi.updateBanner(editingId.value, data)
    } else {
      await adminApi.createBanner(data)
    }
    showModal.value = false
    await load()
  } catch (e: any) {
    error.value = e?.response?.data?.message ?? 'Une erreur est survenue.'
  } finally { saving.value = false }
}

async function deleteBanner(id: number, title: string) {
  if (!confirm(`Supprimer le banner "${title}" ?`)) return
  deleting.value = id
  try { await adminApi.deleteBanner(id); await load() } finally { deleting.value = null }
}

const placementLabel: Record<string, string> = {
  hero: 'Hero', secondary: 'Secondaire', popup: 'Popup',
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="font-heading text-2xl font-light">Banners</h2>
        <p class="font-body text-sm text-gray-400">Visuels promotionnels du site</p>
      </div>
      <button class="btn-primary" @click="openCreate">+ Nouveau banner</button>
    </div>

    <div class="card overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Titre</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Placement</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Position</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Statut</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Période</th>
              <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading"><td colspan="6" class="px-4 py-12 text-center font-body text-sm text-gray-400">Chargement...</td></tr>
            <tr v-else-if="!banners.length"><td colspan="6" class="px-4 py-12 text-center font-body text-sm text-gray-400">Aucun banner</td></tr>
            <tr v-for="b in banners" :key="b.id" class="border-b border-gray-50 hover:bg-gray-50/50">
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <div v-if="b.image_url" class="w-12 h-8 bg-gray-100 rounded overflow-hidden shrink-0">
                    <img :src="b.image_url" class="w-full h-full object-cover" />
                  </div>
                  <div v-else class="w-12 h-8 bg-gray-100 rounded shrink-0 flex items-center justify-center">
                    <span class="text-gray-300 text-xs">IMG</span>
                  </div>
                  <div>
                    <p class="font-body text-sm font-medium">{{ b.title }}</p>
                    <p v-if="b.subtitle" class="font-body text-xs text-gray-400">{{ b.subtitle }}</p>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3"><Badge variant="info">{{ placementLabel[b.placement] ?? b.placement }}</Badge></td>
              <td class="px-4 py-3 font-body text-sm text-center">{{ b.position }}</td>
              <td class="px-4 py-3"><Badge :variant="b.is_active ? 'success' : 'default'">{{ b.is_active ? 'Actif' : 'Inactif' }}</Badge></td>
              <td class="px-4 py-3 font-body text-xs text-gray-500">
                <span v-if="b.starts_at || b.ends_at">
                  {{ b.starts_at ? formatDate(b.starts_at) : '∞' }} → {{ b.ends_at ? formatDate(b.ends_at) : '∞' }}
                </span>
                <span v-else class="text-gray-300">Permanent</span>
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2">
                  <button class="btn-ghost text-xs px-2 py-1 border border-gray-200" @click="openEdit(b)">Modifier</button>
                  <button class="btn-ghost text-xs px-2 py-1 border border-red-200 text-red-500 hover:bg-red-50" :disabled="deleting === b.id" @click="deleteBanner(b.id, b.title)">✕</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-brand-black/60 backdrop-blur-sm p-4">
      <div class="bg-white w-full max-w-lg p-6 space-y-4 max-h-[90vh] overflow-y-auto">
        <h3 class="font-heading text-xl">{{ editingId ? 'Modifier le banner' : 'Nouveau banner' }}</h3>

        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Titre *</label>
          <input v-model="form.title" type="text" class="input-base" required />
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Sous-titre</label>
          <input v-model="form.subtitle" type="text" class="input-base" />
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">URL de l'image</label>
          <input v-model="form.image_url" type="url" class="input-base font-mono text-xs" placeholder="https://..." />
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">URL du lien</label>
          <input v-model="form.link_url" type="url" class="input-base font-mono text-xs" placeholder="https://..." />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Placement</label>
            <select v-model="form.placement" class="input-base">
              <option value="hero">Hero</option>
              <option value="secondary">Secondaire</option>
              <option value="popup">Popup</option>
            </select>
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Position</label>
            <input v-model="form.position" type="number" min="0" class="input-base" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Début</label>
            <input v-model="form.starts_at" type="datetime-local" class="input-base" />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Fin</label>
            <input v-model="form.ends_at" type="datetime-local" class="input-base" />
          </div>
        </div>
        <label class="flex items-center gap-2 cursor-pointer">
          <input v-model="form.is_active" type="checkbox" class="w-4 h-4 accent-brand-black" />
          <span class="font-body text-sm">Banner actif</span>
        </label>

        <p v-if="error" class="font-body text-sm text-red-600 bg-red-50 p-3 rounded">{{ error }}</p>

        <div class="flex gap-3 pt-2">
          <button class="btn-primary flex-1" :disabled="saving" @click="handleSubmit">
            {{ saving ? 'Enregistrement...' : 'Enregistrer' }}
          </button>
          <button class="btn-secondary" @click="showModal = false">Annuler</button>
        </div>
      </div>
    </div>
  </div>
</template>

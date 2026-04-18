<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { adminApi } from '@/api/admin'
import Badge from '@/components/ui/Badge.vue'
import { formatDate } from '@/utils/format'

const pages = ref<any[]>([])
const loading = ref(true)
const saving = ref(false)
const deleting = ref<number | null>(null)
const showModal = ref(false)
const editingId = ref<number | null>(null)
const error = ref('')

const form = ref({
  title: '', slug: '', content: '', meta_title: '', meta_description: '', is_active: true,
})

function slugify(str: string) {
  return str.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')
}

function onTitleInput() {
  if (!editingId.value) form.value.slug = slugify(form.value.title)
}

async function load() {
  loading.value = true
  try {
    pages.value = await adminApi.cmsPages()
  } finally { loading.value = false }
}

onMounted(load)

function openCreate() {
  editingId.value = null
  form.value = { title: '', slug: '', content: '', meta_title: '', meta_description: '', is_active: true }
  error.value = ''
  showModal.value = true
}

function openEdit(p: any) {
  editingId.value = p.id
  form.value = {
    title: p.title, slug: p.slug, content: p.content ?? '',
    meta_title: p.meta_title ?? '', meta_description: p.meta_description ?? '',
    is_active: p.is_active,
  }
  error.value = ''
  showModal.value = true
}

async function handleSubmit() {
  saving.value = true
  error.value = ''
  try {
    if (editingId.value) {
      await adminApi.updateCmsPage(editingId.value, form.value)
    } else {
      await adminApi.createCmsPage(form.value)
    }
    showModal.value = false
    await load()
  } catch (e: any) {
    error.value = e?.response?.data?.message ?? 'Une erreur est survenue.'
  } finally { saving.value = false }
}

async function deletePage(id: number, title: string) {
  if (!confirm(`Supprimer la page "${title}" ?`)) return
  deleting.value = id
  try { await adminApi.deleteCmsPage(id); await load() } finally { deleting.value = null }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="font-heading text-2xl font-light">Pages CMS</h2>
        <p class="font-body text-sm text-gray-400">Pages statiques du site (À propos, CGV, Mentions légales…)</p>
      </div>
      <button class="btn-primary" @click="openCreate">+ Nouvelle page</button>
    </div>

    <div class="card overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Titre</th>
            <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Slug</th>
            <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Statut</th>
            <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Modifié le</th>
            <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading"><td colspan="5" class="px-4 py-12 text-center font-body text-sm text-gray-400">Chargement...</td></tr>
          <tr v-else-if="!pages.length"><td colspan="5" class="px-4 py-12 text-center font-body text-sm text-gray-400">Aucune page</td></tr>
          <tr v-for="p in pages" :key="p.id" class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 font-body text-sm font-medium">{{ p.title }}</td>
            <td class="px-4 py-3 font-body text-xs font-mono text-gray-500">/{{ p.slug }}</td>
            <td class="px-4 py-3"><Badge :variant="p.is_active ? 'success' : 'default'">{{ p.is_active ? 'Publié' : 'Masqué' }}</Badge></td>
            <td class="px-4 py-3 font-body text-xs text-gray-500">{{ formatDate(p.updated_at) }}</td>
            <td class="px-4 py-3">
              <div class="flex gap-2">
                <button class="btn-ghost text-xs px-2 py-1 border border-gray-200" @click="openEdit(p)">Modifier</button>
                <button class="btn-ghost text-xs px-2 py-1 border border-red-200 text-red-500 hover:bg-red-50" :disabled="deleting === p.id" @click="deletePage(p.id, p.title)">✕</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-brand-black/60 backdrop-blur-sm p-4">
      <div class="bg-white w-full max-w-2xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
        <h3 class="font-heading text-xl">{{ editingId ? 'Modifier la page' : 'Nouvelle page' }}</h3>

        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Titre *</label>
          <input v-model="form.title" @input="onTitleInput" type="text" class="input-base" required />
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Slug *</label>
          <div class="flex items-center border border-gray-200 rounded focus-within:border-brand-black">
            <span class="px-3 font-body text-sm text-gray-400 border-r border-gray-200 bg-gray-50 h-10 flex items-center">/</span>
            <input v-model="form.slug" type="text" class="flex-1 px-3 h-10 font-body text-sm font-mono outline-none bg-white" required />
          </div>
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Contenu</label>
          <textarea v-model="form.content" class="input-base font-body text-sm" rows="10" placeholder="Contenu HTML ou texte brut..."></textarea>
        </div>
        <div class="border-t border-gray-100 pt-4 space-y-3">
          <p class="font-body text-xs tracking-widests uppercase text-gray-400">SEO</p>
          <div>
            <label class="block font-body text-xs text-gray-400 mb-1">Meta titre</label>
            <input v-model="form.meta_title" type="text" class="input-base" />
          </div>
          <div>
            <label class="block font-body text-xs text-gray-400 mb-1">Meta description</label>
            <textarea v-model="form.meta_description" class="input-base" rows="2"></textarea>
          </div>
        </div>
        <label class="flex items-center gap-2 cursor-pointer">
          <input v-model="form.is_active" type="checkbox" class="w-4 h-4 accent-brand-black" />
          <span class="font-body text-sm">Page publiée</span>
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

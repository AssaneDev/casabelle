<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { adminApi } from '@/api/admin'
import Badge from '@/components/ui/Badge.vue'

const faqs = ref<any[]>([])
const loading = ref(true)
const saving = ref(false)
const deleting = ref<number | null>(null)
const showModal = ref(false)
const editingId = ref<number | null>(null)
const error = ref('')

const form = ref({
  question: '', answer: '', category: '', position: 0, is_active: true,
})

async function load() {
  loading.value = true
  try {
    faqs.value = await adminApi.faqs()
  } finally { loading.value = false }
}

onMounted(load)

function openCreate() {
  editingId.value = null
  form.value = { question: '', answer: '', category: '', position: 0, is_active: true }
  error.value = ''
  showModal.value = true
}

function openEdit(f: any) {
  editingId.value = f.id
  form.value = {
    question: f.question, answer: f.answer, category: f.category ?? '',
    position: f.position, is_active: f.is_active,
  }
  error.value = ''
  showModal.value = true
}

async function handleSubmit() {
  saving.value = true
  error.value = ''
  try {
    if (editingId.value) {
      await adminApi.updateFaq(editingId.value, form.value)
    } else {
      await adminApi.createFaq(form.value)
    }
    showModal.value = false
    await load()
  } catch (e: any) {
    error.value = e?.response?.data?.message ?? 'Une erreur est survenue.'
  } finally { saving.value = false }
}

async function deleteFaq(id: number, question: string) {
  if (!confirm(`Supprimer cette FAQ ?`)) return
  deleting.value = id
  try { await adminApi.deleteFaq(id); await load() } finally { deleting.value = null }
}

// Group FAQs by category for display
const categories = ref<string[]>([])
function getCategories() {
  const cats = new Set(faqs.value.map(f => f.category ?? '').filter(Boolean))
  return ['', ...Array.from(cats)]
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="font-heading text-2xl font-light">FAQ</h2>
        <p class="font-body text-sm text-gray-400">Questions fréquemment posées</p>
      </div>
      <button class="btn-primary" @click="openCreate">+ Nouvelle question</button>
    </div>

    <div class="card overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Question</th>
            <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Catégorie</th>
            <th class="px-4 py-3 text-center font-body text-xs tracking-widests uppercase text-gray-400">Position</th>
            <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Statut</th>
            <th class="px-4 py-3 text-left font-body text-xs tracking-widests uppercase text-gray-400">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading"><td colspan="5" class="px-4 py-12 text-center font-body text-sm text-gray-400">Chargement...</td></tr>
          <tr v-else-if="!faqs.length"><td colspan="5" class="px-4 py-12 text-center font-body text-sm text-gray-400">Aucune FAQ</td></tr>
          <tr v-for="f in faqs" :key="f.id" class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3">
              <p class="font-body text-sm font-medium">{{ f.question }}</p>
              <p class="font-body text-xs text-gray-400 mt-0.5 line-clamp-1">{{ f.answer }}</p>
            </td>
            <td class="px-4 py-3">
              <span v-if="f.category" class="font-body text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded">{{ f.category }}</span>
              <span v-else class="text-gray-300 font-body text-xs">—</span>
            </td>
            <td class="px-4 py-3 font-body text-sm text-center">{{ f.position }}</td>
            <td class="px-4 py-3"><Badge :variant="f.is_active ? 'success' : 'default'">{{ f.is_active ? 'Actif' : 'Masqué' }}</Badge></td>
            <td class="px-4 py-3">
              <div class="flex gap-2">
                <button class="btn-ghost text-xs px-2 py-1 border border-gray-200" @click="openEdit(f)">Modifier</button>
                <button class="btn-ghost text-xs px-2 py-1 border border-red-200 text-red-500 hover:bg-red-50" :disabled="deleting === f.id" @click="deleteFaq(f.id, f.question)">✕</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-brand-black/60 backdrop-blur-sm p-4">
      <div class="bg-white w-full max-w-lg p-6 space-y-4 max-h-[90vh] overflow-y-auto">
        <h3 class="font-heading text-xl">{{ editingId ? 'Modifier la FAQ' : 'Nouvelle FAQ' }}</h3>

        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Question *</label>
          <input v-model="form.question" type="text" class="input-base" required />
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Réponse *</label>
          <textarea v-model="form.answer" class="input-base" rows="5" required></textarea>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Catégorie</label>
            <input v-model="form.category" type="text" class="input-base" placeholder="ex: Livraison, Retours…" />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Position</label>
            <input v-model="form.position" type="number" min="0" class="input-base" />
          </div>
        </div>
        <label class="flex items-center gap-2 cursor-pointer">
          <input v-model="form.is_active" type="checkbox" class="w-4 h-4 accent-brand-black" />
          <span class="font-body text-sm">FAQ active</span>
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

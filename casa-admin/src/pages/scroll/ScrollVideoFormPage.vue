<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { adminApi } from '@/api/admin'

const route = useRoute()
const router = useRouter()
const isEdit = computed(() => !!route.params.id)
const loading = ref(false)
const saving = ref(false)
const error = ref('')
const allProducts = ref<any[]>([])

const form = ref({
  cloudflare_video_id: '', title: '', description: '', is_active: true, position: 0,
  published_at: '',
})

const taggedProducts = ref<{ product_id: number; x_position: number; y_position: number }[]>([])

onMounted(async () => {
  loading.value = true
  try {
    const prodRes = await fetch('/api/v1/products?per_page=100').then(r => r.json())
    allProducts.value = prodRes.data ?? []

    if (isEdit.value) {
      const video = await adminApi.scrollVideo(Number(route.params.id))
      Object.assign(form.value, {
        cloudflare_video_id: video.cloudflare_video_id, title: video.title,
        description: video.description ?? '', is_active: video.is_active,
        position: video.position, published_at: video.published_at ?? '',
      })
      taggedProducts.value = (video.tagged_products ?? video.video_products ?? []).map((p: any) => ({
        product_id: p.product_id, x_position: p.x_position, y_position: p.y_position,
      }))
    }
  } finally { loading.value = false }
})

function addProduct() {
  taggedProducts.value.push({ product_id: 0, x_position: 50, y_position: 50 })
}
function removeProduct(i: number) {
  taggedProducts.value.splice(i, 1)
}

async function handleSubmit() {
  saving.value = true
  error.value = ''
  try {
    const data = { ...form.value, published_at: form.value.published_at || null }
    let videoId: number
    if (isEdit.value) {
      await adminApi.updateScrollVideo(Number(route.params.id), data)
      videoId = Number(route.params.id)
    } else {
      const v = await adminApi.createScrollVideo(data)
      videoId = v.id
    }
    // Sync tagged products
    await adminApi.syncVideoProducts(videoId, taggedProducts.value.filter(p => p.product_id))
    router.push('/scroll-shop')
  } catch (e: any) {
    error.value = e?.response?.data?.message ?? 'Une erreur est survenue.'
  } finally { saving.value = false }
}
</script>

<template>
  <div class="max-w-3xl space-y-6">
    <div class="flex items-center gap-4">
      <RouterLink to="/scroll-shop" class="font-body text-sm text-gray-400 hover:text-brand-black">← Retour</RouterLink>
      <h2 class="font-heading text-2xl font-light">{{ isEdit ? 'Modifier la vidéo' : 'Nouvelle vidéo' }}</h2>
    </div>

    <div v-if="loading" class="card p-8 text-center font-body text-sm text-gray-400">Chargement...</div>

    <form v-else @submit.prevent="handleSubmit" class="space-y-6">
      <div class="card p-6 space-y-4">
        <h3 class="font-heading text-lg font-light border-b border-gray-100 pb-3">Vidéo Cloudflare Stream</h3>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Cloudflare Video ID *</label>
          <input v-model="form.cloudflare_video_id" type="text" class="input-base font-mono" placeholder="ex: ea95132c15732412d22c1476fa83f27a" required />
          <p class="font-body text-xs text-gray-400 mt-1">Récupérable dans votre dashboard Cloudflare Stream</p>
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Titre *</label>
          <input v-model="form.title" type="text" class="input-base" required />
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Description</label>
          <textarea v-model="form.description" class="input-base" rows="3"></textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Position</label>
            <input v-model="form.position" type="number" min="0" class="input-base" />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Date de publication</label>
            <input v-model="form.published_at" type="datetime-local" class="input-base" />
          </div>
        </div>
        <label class="flex items-center gap-2 cursor-pointer">
          <input v-model="form.is_active" type="checkbox" class="w-4 h-4 accent-brand-black" />
          <span class="font-body text-sm">Vidéo active</span>
        </label>
      </div>

      <!-- Produits tagués -->
      <div class="card p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
          <h3 class="font-heading text-lg font-light">Produits tagués</h3>
          <button type="button" class="btn-secondary text-xs px-3 py-1.5" @click="addProduct">+ Ajouter</button>
        </div>
        <div v-if="!taggedProducts.length" class="font-body text-sm text-gray-400 text-center py-4">
          Aucun produit tagué sur cette vidéo
        </div>
        <div v-for="(p, i) in taggedProducts" :key="i" class="grid grid-cols-4 gap-3 items-end border-b border-gray-50 pb-4">
          <div class="col-span-2">
            <label class="block font-body text-xs text-gray-400 mb-1">Produit</label>
            <select v-model="p.product_id" class="input-base">
              <option :value="0">Choisir un produit...</option>
              <option v-for="prod in allProducts" :key="prod.id" :value="prod.id">{{ prod.name }}</option>
            </select>
          </div>
          <div>
            <label class="block font-body text-xs text-gray-400 mb-1">Position X (%)</label>
            <input v-model="p.x_position" type="number" min="0" max="100" class="input-base" />
          </div>
          <div class="flex gap-2 items-end">
            <div class="flex-1">
              <label class="block font-body text-xs text-gray-400 mb-1">Position Y (%)</label>
              <input v-model="p.y_position" type="number" min="0" max="100" class="input-base" />
            </div>
            <button type="button" @click="removeProduct(i)" class="btn-ghost text-red-400 hover:text-red-600 pb-2 text-lg">✕</button>
          </div>
        </div>
      </div>

      <p v-if="error" class="font-body text-sm text-red-600 card p-3 bg-red-50 border-red-200">{{ error }}</p>

      <div class="flex gap-3">
        <button type="submit" class="btn-primary px-8" :disabled="saving">
          {{ saving ? 'Enregistrement...' : 'Enregistrer' }}
        </button>
        <RouterLink to="/scroll-shop" class="btn-secondary px-8">Annuler</RouterLink>
      </div>
    </form>
  </div>
</template>

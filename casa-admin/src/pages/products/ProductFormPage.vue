<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { adminApi } from '@/api/admin'

const route = useRoute()
const router = useRouter()
const isEdit = computed(() => !!route.params.id)
const loading = ref(false)
const saving = ref(false)
const uploadingImage = ref(false)
const error = ref('')

const form = ref({
  name: '', slug: '', sku: '', category_id: '', brand_id: '',
  description: '', short_description: '',
  price: '', compare_price: '', cost_price: '', stock_quantity: '0', low_stock_threshold: '5', weight: '',
  is_active: true, is_featured: false, is_new: false,
  meta_title: '', meta_description: '',
})

const product = ref<any>(null)
const categories = ref<any[]>([])
const brands = ref<any[]>([])

function slugify(str: string) {
  return str.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')
}

onMounted(async () => {
  loading.value = true
  try {
    const [catsRes, brandsRes] = await Promise.all([
      fetch('/api/v1/categories').then(r => r.json()),
      fetch('/api/v1/brands').then(r => r.json()),
    ])
    categories.value = catsRes.data ?? catsRes
    brands.value = brandsRes.data ?? brandsRes

    if (isEdit.value) {
      product.value = await adminApi.product(Number(route.params.id))
      Object.assign(form.value, {
        name: product.value.name, slug: product.value.slug, sku: product.value.sku,
        category_id: product.value.category_id, brand_id: product.value.brand_id ?? '',
        description: product.value.description ?? '', short_description: product.value.short_description ?? '',
        price: product.value.price, compare_price: product.value.compare_price ?? '',
        cost_price: product.value.cost_price ?? '', stock_quantity: product.value.stock_quantity,
        low_stock_threshold: product.value.low_stock_threshold ?? '5', weight: product.value.weight ?? '',
        is_active: product.value.is_active, is_featured: product.value.is_featured, is_new: product.value.is_new,
        meta_title: product.value.meta_title ?? '', meta_description: product.value.meta_description ?? '',
      })
    }
  } finally {
    loading.value = false
  }
})

async function handleSubmit() {
  saving.value = true
  error.value = ''
  try {
    const data = { ...form.value, brand_id: form.value.brand_id || null, compare_price: form.value.compare_price || null }
    if (isEdit.value) {
      await adminApi.updateProduct(Number(route.params.id), data)
    } else {
      const p = await adminApi.createProduct(data)
      router.push(`/produits/${p.id}/modifier`)
      return
    }
    await router.push('/produits')
  } catch (e: any) {
    error.value = e?.response?.data?.message ?? 'Une erreur est survenue.'
  } finally {
    saving.value = false
  }
}

async function handleImageUpload(e: Event) {
  const file = (e.target as HTMLInputElement).files?.[0]
  if (!file || !isEdit.value) return
  uploadingImage.value = true
  try {
    await adminApi.uploadProductImage(Number(route.params.id), file, !product.value?.images?.length)
    product.value = await adminApi.product(Number(route.params.id))
  } finally {
    uploadingImage.value = false
  }
}

async function deleteImage(imageId: number) {
  if (!confirm('Supprimer cette image ?')) return
  await adminApi.deleteProductImage(Number(route.params.id), imageId)
  product.value = await adminApi.product(Number(route.params.id))
}
</script>

<template>
  <div class="max-w-4xl space-y-6">
    <div class="flex items-center gap-4">
      <RouterLink to="/produits" class="font-body text-sm text-gray-400 hover:text-brand-black">← Retour</RouterLink>
      <h2 class="font-heading text-2xl font-light">{{ isEdit ? 'Modifier le produit' : 'Nouveau produit' }}</h2>
    </div>

    <div v-if="loading" class="card p-8 text-center font-body text-sm text-gray-400">Chargement...</div>

    <form v-else @submit.prevent="handleSubmit" class="space-y-6">
      <!-- Informations principales -->
      <div class="card p-6 space-y-4">
        <h3 class="font-heading text-lg font-light border-b border-gray-100 pb-3">Informations</h3>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block font-body text-xs tracking-widest uppercase text-gray-400 mb-1">Nom *</label>
            <input v-model="form.name" @input="form.slug = slugify(form.name)" type="text" class="input-base" required />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widest uppercase text-gray-400 mb-1">Slug *</label>
            <input v-model="form.slug" type="text" class="input-base" required />
          </div>
        </div>
        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block font-body text-xs tracking-widest uppercase text-gray-400 mb-1">SKU *</label>
            <input v-model="form.sku" type="text" class="input-base" required />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widest uppercase text-gray-400 mb-1">Catégorie *</label>
            <select v-model="form.category_id" class="input-base" required>
              <option value="">Choisir...</option>
              <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Marque</label>
            <select v-model="form.brand_id" class="input-base">
              <option value="">Aucune</option>
              <option v-for="b in brands" :key="b.id" :value="b.id">{{ b.name }}</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Description courte</label>
          <textarea v-model="form.short_description" class="input-base" rows="2"></textarea>
        </div>
        <div>
          <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Description complète</label>
          <textarea v-model="form.description" class="input-base" rows="5"></textarea>
        </div>
      </div>

      <!-- Prix & Stock -->
      <div class="card p-6 space-y-4">
        <h3 class="font-heading text-lg font-light border-b border-gray-100 pb-3">Prix & Stock</h3>
        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Prix (€) *</label>
            <input v-model="form.price" type="number" step="0.01" min="0" class="input-base" required />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Prix barré</label>
            <input v-model="form.compare_price" type="number" step="0.01" min="0" class="input-base" />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Prix de revient</label>
            <input v-model="form.cost_price" type="number" step="0.01" min="0" class="input-base" />
          </div>
        </div>
        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Stock *</label>
            <input v-model="form.stock_quantity" type="number" min="0" class="input-base" required />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Seuil alerte</label>
            <input v-model="form.low_stock_threshold" type="number" min="0" class="input-base" />
          </div>
          <div>
            <label class="block font-body text-xs tracking-widests uppercase text-gray-400 mb-1">Poids (g)</label>
            <input v-model="form.weight" type="number" min="0" class="input-base" />
          </div>
        </div>
      </div>

      <!-- Images (edit only) -->
      <div v-if="isEdit" class="card p-6 space-y-4">
        <h3 class="font-heading text-lg font-light border-b border-gray-100 pb-3">Images</h3>
        <div class="flex gap-3 flex-wrap">
          <div v-for="img in product?.images" :key="img.id" class="relative group">
            <img :src="img.url" class="w-24 h-28 object-cover bg-gray-100" />
            <div v-if="img.is_primary" class="absolute top-1 left-1 bg-accent text-brand-black text-xs px-1 font-body">★</div>
            <button
              type="button"
              class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center"
              @click="deleteImage(img.id)"
            >✕</button>
          </div>
          <label class="w-24 h-28 border-2 border-dashed border-gray-200 hover:border-accent transition-colors flex items-center justify-center cursor-pointer text-gray-400 hover:text-accent text-2xl">
            <span v-if="uploadingImage" class="text-xs">...</span>
            <span v-else>+</span>
            <input type="file" accept="image/*" class="hidden" @change="handleImageUpload" />
          </label>
        </div>
      </div>

      <!-- Statut -->
      <div class="card p-6">
        <h3 class="font-heading text-lg font-light border-b border-gray-100 pb-3 mb-4">Statut</h3>
        <div class="flex gap-8">
          <label class="flex items-center gap-2 cursor-pointer">
            <input v-model="form.is_active" type="checkbox" class="w-4 h-4 accent-brand-black" />
            <span class="font-body text-sm">Actif</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input v-model="form.is_featured" type="checkbox" class="w-4 h-4 accent-brand-black" />
            <span class="font-body text-sm">Mis en avant</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input v-model="form.is_new" type="checkbox" class="w-4 h-4 accent-brand-black" />
            <span class="font-body text-sm">Nouveau</span>
          </label>
        </div>
      </div>

      <p v-if="error" class="font-body text-sm text-red-600 card p-3 bg-red-50 border-red-200">{{ error }}</p>

      <div class="flex gap-3">
        <button type="submit" class="btn-primary px-8" :disabled="saving">
          {{ saving ? 'Enregistrement...' : 'Enregistrer' }}
        </button>
        <RouterLink to="/produits" class="btn-secondary px-8">Annuler</RouterLink>
      </div>
    </form>
  </div>
</template>

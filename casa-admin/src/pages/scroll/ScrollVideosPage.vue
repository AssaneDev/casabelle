<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { adminApi } from '@/api/admin'
import Badge from '@/components/ui/Badge.vue'
import Pagination from '@/components/ui/Pagination.vue'
import { formatDate } from '@/utils/format'

const videos = ref<any[]>([])
const meta = ref<any>(null)
const loading = ref(true)
const page = ref(1)
const deleting = ref<number | null>(null)

async function load() {
  loading.value = true
  try {
    const res = await adminApi.scrollVideos({ page: page.value })
    videos.value = res.data
    meta.value = res.meta
  } finally { loading.value = false }
}

onMounted(load)

async function deleteVideo(id: number, title: string) {
  if (!confirm(`Supprimer "${title}" ?`)) return
  deleting.value = id
  try { await adminApi.deleteScrollVideo(id); await load() } finally { deleting.value = null }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="font-heading text-2xl font-light">Scroll & Shop</h2>
        <p class="font-body text-sm text-gray-400">Vidéos verticales avec produits tagués</p>
      </div>
      <RouterLink to="/scroll-shop/nouveau" class="btn-primary">+ Nouvelle vidéo</RouterLink>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div v-if="loading" v-for="i in 6" :key="i" class="card p-4 animate-pulse h-48"></div>
      <template v-else-if="videos.length">
        <div v-for="v in videos" :key="v.id" class="card overflow-hidden flex flex-col">
          <!-- Cloudflare video embed preview -->
          <div class="bg-brand-black aspect-video flex items-center justify-center relative">
            <span class="text-white/30 font-heading text-4xl">▷</span>
            <span class="absolute bottom-2 left-2 font-body text-white/60 text-xs font-mono">{{ v.cloudflare_video_id }}</span>
            <Badge :variant="v.is_active ? 'success' : 'default'" class="absolute top-2 right-2">{{ v.is_active ? 'Active' : 'Inactive' }}</Badge>
          </div>
          <div class="p-4 flex-1 flex flex-col">
            <p class="font-heading text-base font-light">{{ v.title }}</p>
            <p class="font-body text-xs text-gray-400 mt-1 flex-1">{{ v.description ?? '—' }}</p>
            <div class="flex items-center gap-4 mt-3 pt-3 border-t border-gray-100">
              <span class="font-body text-xs text-gray-400">{{ v.views_count }} vues · {{ v.likes_count }} likes</span>
              <span class="font-body text-xs text-gray-400">{{ v.tagged_products_count ?? v.video_products?.length ?? 0 }} produits</span>
            </div>
            <div class="flex gap-2 mt-3">
              <RouterLink :to="`/scroll-shop/${v.id}/modifier`" class="btn-ghost text-xs px-2 py-1 border border-gray-200 flex-1 text-center">Modifier</RouterLink>
              <button
                class="btn-ghost text-xs px-2 py-1 border border-red-200 text-red-500 hover:bg-red-50"
                :disabled="deleting === v.id"
                @click="deleteVideo(v.id, v.title)"
              >✕</button>
            </div>
          </div>
        </div>
      </template>
      <div v-else class="col-span-3 card p-12 text-center font-body text-sm text-gray-400">Aucune vidéo</div>
    </div>

    <Pagination v-if="meta && meta.last_page > 1" :meta="meta" @page="p => { page = p; load() }" />
  </div>
</template>

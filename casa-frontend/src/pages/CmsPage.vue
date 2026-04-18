<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { contentApi } from '@/api/content'

const route = useRoute()
const page = ref<any>(null)
const loading = ref(true)

async function load() {
  loading.value = true
  try {
    page.value = await contentApi.getPage(route.params.slug as string)
  } finally {
    loading.value = false
  }
}

watch(() => route.params.slug, load, { immediate: true })
</script>

<template>
  <div class="max-w-3xl mx-auto px-4 py-16">
    <div v-if="loading" class="space-y-4">
      <div class="h-10 bg-gray-100 animate-pulse w-1/2" />
      <div class="h-4 bg-gray-100 animate-pulse" />
      <div class="h-4 bg-gray-100 animate-pulse w-3/4" />
    </div>
    <div v-else-if="page">
      <h1 class="font-heading text-4xl mb-8">{{ page.title }}</h1>
      <div class="font-body text-sm text-gray-600 leading-relaxed prose max-w-none" v-html="page.content"></div>
    </div>
    <div v-else class="text-center py-20">
      <p class="font-heading text-2xl text-gray-300">Page introuvable</p>
    </div>
  </div>
</template>

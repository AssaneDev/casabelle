<script setup lang="ts">
defineProps<{ meta: { current_page: number; last_page: number; total: number; per_page: number } }>()
const emit = defineEmits<{ page: [n: number] }>()
</script>

<template>
  <div class="flex items-center justify-between py-4 px-2">
    <p class="font-body text-sm text-gray-500">{{ meta.total }} résultats</p>
    <div class="flex items-center gap-1">
      <button
        class="btn-ghost text-xs px-2 py-1 disabled:opacity-30"
        :disabled="meta.current_page === 1"
        @click="emit('page', meta.current_page - 1)"
      >←</button>
      <span class="font-body text-sm px-3">{{ meta.current_page }} / {{ meta.last_page }}</span>
      <button
        class="btn-ghost text-xs px-2 py-1 disabled:opacity-30"
        :disabled="meta.current_page === meta.last_page"
        @click="emit('page', meta.current_page + 1)"
      >→</button>
    </div>
  </div>
</template>

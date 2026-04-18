<script setup lang="ts">
const props = defineProps<{ currentPage: number; lastPage: number; total?: number }>()
const emit = defineEmits<{ change: [page: number] }>()

function pages(): (number | '...')[] {
  const range: (number | '...')[] = []
  const delta = 2
  for (let i = Math.max(2, props.currentPage - delta); i <= Math.min(props.lastPage - 1, props.currentPage + delta); i++) {
    range.push(i)
  }
  if (range.length && (range[0] as number) > 2) range.unshift('...')
  if (range.length && (range[range.length - 1] as number) < props.lastPage - 1) range.push('...')
  return [1, ...range, props.lastPage].filter((v, i, a) => props.lastPage > 1 || v === 1)
}
</script>

<template>
  <div v-if="lastPage > 1" class="flex items-center justify-center gap-2 py-8">
    <button
      class="px-3 py-2 text-sm font-body border border-gray-200 hover:border-brand-black transition-colors disabled:opacity-40"
      :disabled="currentPage === 1"
      @click="emit('change', currentPage - 1)"
    >←</button>
    <template v-for="page in pages()" :key="page">
      <span v-if="page === '...'" class="px-2 text-gray-400">…</span>
      <button
        v-else
        :class="['px-3 py-2 text-sm font-body border transition-colors', page === currentPage ? 'bg-brand-black text-white border-brand-black' : 'border-gray-200 hover:border-brand-black']"
        @click="emit('change', page as number)"
      >{{ page }}</button>
    </template>
    <button
      class="px-3 py-2 text-sm font-body border border-gray-200 hover:border-brand-black transition-colors disabled:opacity-40"
      :disabled="currentPage === lastPage"
      @click="emit('change', currentPage + 1)"
    >→</button>
  </div>
</template>

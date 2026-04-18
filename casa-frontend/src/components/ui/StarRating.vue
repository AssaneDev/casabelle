<script setup lang="ts">
defineProps<{ rating: number; max?: number; size?: 'sm' | 'md' }>()
defineEmits<{ select: [rating: number] }>()
</script>

<template>
  <div class="flex gap-0.5">
    <button
      v-for="i in (max || 5)"
      :key="i"
      type="button"
      :class="['transition-colors', size === 'sm' ? 'text-sm' : 'text-lg', i <= rating ? 'text-accent' : 'text-gray-300']"
      @click="$emit('select', i)"
    >★</button>
  </div>
</template>

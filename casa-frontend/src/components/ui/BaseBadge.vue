<script setup lang="ts">
defineProps<{
  variant?: 'new' | 'sale' | 'accent' | 'default'
  text: string
}>()
</script>

<template>
  <span :class="[
    variant === 'new' ? 'badge-new' : variant === 'sale' ? 'badge-sale' : variant === 'accent' ? 'badge-accent' : 'badge bg-gray-100 text-gray-700',
  ]">
    {{ text }}
  </span>
</template>

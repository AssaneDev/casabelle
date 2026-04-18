<script setup lang="ts">
defineProps<{ label: string; value: string | number; sub?: string; color?: 'default' | 'accent' | 'danger' | 'success' }>()
</script>

<template>
  <div class="card p-6">
    <p class="font-body text-xs tracking-widest uppercase text-gray-400 mb-1">{{ label }}</p>
    <p :class="['font-heading text-3xl font-light mt-1', {
      'text-accent': color === 'accent',
      'text-red-600': color === 'danger',
      'text-green-600': color === 'success',
      'text-brand-black': !color || color === 'default',
    }]">
      {{ value }}
    </p>
    <p v-if="sub" class="font-body text-xs text-gray-400 mt-1">{{ sub }}</p>
  </div>
</template>

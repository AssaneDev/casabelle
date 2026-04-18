<script setup lang="ts">
defineProps<{ variant?: 'default' | 'success' | 'warning' | 'danger' | 'info' | 'accent' }>()
</script>
<template>
  <span :class="['badge', {
    'bg-gray-100 text-gray-600': !$props.variant || $props.variant === 'default',
    'bg-green-100 text-green-700': $props.variant === 'success',
    'bg-yellow-100 text-yellow-700': $props.variant === 'warning',
    'bg-red-100 text-red-700': $props.variant === 'danger',
    'bg-blue-100 text-blue-700': $props.variant === 'info',
    'bg-amber-100 text-amber-800': $props.variant === 'accent',
  }]">
    <slot />
  </span>
</template>

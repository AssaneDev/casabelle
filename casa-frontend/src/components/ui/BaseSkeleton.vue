<script setup lang="ts">
defineProps<{ class?: string; height?: string; width?: string; rounded?: boolean }>()
</script>

<template>
  <div
    :class="['skeleton', rounded ? 'rounded-full' : '', $props.class ?? '']"
    :style="{ height: height || '1rem', width: width || '100%' }"
  />
</template>

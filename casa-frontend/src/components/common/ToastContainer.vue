<script setup lang="ts">
import { useUiStore } from '@/stores/ui'
const ui = useUiStore()
</script>

<template>
  <Teleport to="body">
    <div class="fixed top-4 right-4 z-[100] flex flex-col gap-2 max-w-sm w-full pointer-events-none">
      <TransitionGroup name="toast">
        <div
          v-for="toast in ui.toasts"
          :key="toast.id"
          class="pointer-events-auto flex items-start gap-3 p-4 shadow-lg border"
          :class="{
            'bg-white border-green-200 text-green-800': toast.type === 'success',
            'bg-white border-red-200 text-red-800': toast.type === 'error',
            'bg-white border-blue-200 text-blue-800': toast.type === 'info',
            'bg-white border-yellow-200 text-yellow-800': toast.type === 'warning',
          }"
        >
          <span class="text-lg leading-none mt-0.5">
            {{ toast.type === 'success' ? '✓' : toast.type === 'error' ? '✕' : toast.type === 'warning' ? '⚠' : 'ℹ' }}
          </span>
          <p class="font-body text-sm flex-1">{{ toast.message }}</p>
          <button class="ml-2 opacity-60 hover:opacity-100" @click="ui.removeToast(toast.id)">✕</button>
        </div>
      </TransitionGroup>
    </div>
  </Teleport>
</template>

<style scoped>
.toast-enter-active { transition: all 0.3s ease; }
.toast-leave-active { transition: all 0.2s ease; }
.toast-enter-from { opacity: 0; transform: translateX(100%); }
.toast-leave-to { opacity: 0; transform: translateX(100%); }
</style>

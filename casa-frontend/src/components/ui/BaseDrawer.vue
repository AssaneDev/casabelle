<script setup lang="ts">
defineProps<{ open: boolean; title?: string; side?: 'left' | 'right' }>()
const emit = defineEmits<{ close: [] }>()
</script>

<template>
  <Teleport to="body">
    <Transition name="drawer-overlay">
      <div v-if="open" class="fixed inset-0 z-50">
        <div class="absolute inset-0 bg-brand-black/50" @click="emit('close')" />
        <Transition :name="side === 'left' ? 'drawer-left' : 'drawer-right'">
          <div
            v-if="open"
            :class="[
              'absolute top-0 h-full w-full max-w-md bg-white flex flex-col',
              side === 'left' ? 'left-0' : 'right-0',
            ]"
          >
            <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
              <h2 v-if="title" class="font-heading text-xl">{{ title }}</h2>
              <button class="ml-auto hover:text-accent transition-colors p-1" @click="emit('close')">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
              </button>
            </div>
            <div class="flex-1 overflow-y-auto"><slot /></div>
            <div v-if="$slots.footer" class="shrink-0 border-t border-gray-100 p-5"><slot name="footer" /></div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
.drawer-overlay-enter-active, .drawer-overlay-leave-active { transition: opacity 0.3s ease; }
.drawer-overlay-enter-from, .drawer-overlay-leave-to { opacity: 0; }
.drawer-right-enter-active, .drawer-right-leave-active { transition: transform 0.3s ease; }
.drawer-right-enter-from, .drawer-right-leave-to { transform: translateX(100%); }
.drawer-left-enter-active, .drawer-left-leave-active { transition: transform 0.3s ease; }
.drawer-left-enter-from, .drawer-left-leave-to { transform: translateX(-100%); }
</style>

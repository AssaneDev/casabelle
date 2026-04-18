<script setup lang="ts">
import { RouterLink } from 'vue-router'
import ToastContainer from '@/components/common/ToastContainer.vue'
</script>

<template>
  <div class="min-h-screen flex flex-col bg-off-white">
    <header class="p-6 text-center border-b border-gray-100">
      <RouterLink :to="{ name: 'home' }" class="font-heading text-2xl tracking-widest text-brand-black">
        CASA HOME
      </RouterLink>
    </header>
    <main class="flex-1 flex items-center justify-center p-4">
      <div class="w-full max-w-md">
        <RouterView />
      </div>
    </main>
    <ToastContainer />
  </div>
</template>

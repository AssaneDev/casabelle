<script setup lang="ts">
import { RouterLink } from 'vue-router'
import ToastContainer from '@/components/common/ToastContainer.vue'
</script>

<template>
  <div class="min-h-screen bg-off-white">
    <header class="bg-white border-b border-gray-100 px-4 py-4">
      <div class="max-w-5xl mx-auto flex items-center justify-between">
        <RouterLink :to="{ name: 'home' }" class="font-heading text-xl tracking-widest text-brand-black">
          CASA HOME
        </RouterLink>
        <div class="flex items-center gap-2 font-body text-xs text-gray-400 tracking-widest uppercase">
          <span class="text-brand-black">Paiement</span>
          <span>•</span>
          <span>Sécurisé</span>
          <span class="ml-2">🔒</span>
        </div>
      </div>
    </header>
    <main class="max-w-5xl mx-auto px-4 py-10">
      <RouterView />
    </main>
    <ToastContainer />
  </div>
</template>

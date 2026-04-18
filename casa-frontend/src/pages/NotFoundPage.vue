<script setup lang="ts">
import { RouterLink } from 'vue-router'
</script>

<template>
  <div class="min-h-screen flex flex-col items-center justify-center text-center px-4">
    <p class="font-heading text-8xl text-gray-100 mb-4">404</p>
    <h1 class="font-heading text-3xl mb-4">Page introuvable</h1>
    <p class="font-body text-gray-500 mb-8">La page que vous cherchez n'existe pas.</p>
    <RouterLink :to="{ name: 'home' }" class="btn-primary">Retour à l'accueil</RouterLink>
  </div>
</template>

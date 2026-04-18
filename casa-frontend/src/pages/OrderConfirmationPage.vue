<script setup lang="ts">
import { RouterLink, useRoute } from 'vue-router'
const route = useRoute()
</script>

<template>
  <div class="max-w-2xl mx-auto px-4 py-20 text-center">
    <div class="text-accent text-6xl mb-6">✓</div>
    <h1 class="font-heading text-4xl mb-4">Commande confirmée</h1>
    <p class="font-body text-gray-500 mb-2">Votre commande <strong>{{ route.query.ref }}</strong> a bien été reçue.</p>
    <p class="font-body text-sm text-gray-400 mb-10">Vous recevrez un email de confirmation sous peu.</p>
    <div class="flex justify-center gap-4">
      <RouterLink :to="{ name: 'account-orders' }" class="btn-primary">Mes commandes</RouterLink>
      <RouterLink :to="{ name: 'home' }" class="btn-secondary">Accueil</RouterLink>
    </div>
  </div>
</template>

<script setup lang="ts">
import { RouterLink, RouterView } from 'vue-router'
import { useAuth } from '@/composables/useAuth'

const { auth, logout } = useAuth()

const navItems = [
  { name: 'account-orders', label: 'Commandes' },
  { name: 'account-addresses', label: 'Adresses' },
  { name: 'account-wishlist', label: 'Liste de souhaits' },
  { name: 'account-loyalty', label: 'Fidélité' },
  { name: 'account-profile', label: 'Profil' },
]
</script>

<template>
  <div class="max-w-7xl mx-auto px-4 py-10">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
      <aside class="space-y-1">
        <div class="mb-6">
          <p class="font-heading text-xl">{{ auth.customer?.first_name }} {{ auth.customer?.last_name }}</p>
          <p class="font-body text-sm text-gray-400">{{ auth.customer?.email }}</p>
          <p v-if="auth.customer?.loyalty_points" class="font-body text-xs text-accent mt-1">{{ auth.customer.loyalty_points }} points fidélité</p>
        </div>
        <nav class="space-y-1">
          <RouterLink
            v-for="item in navItems"
            :key="item.name"
            :to="{ name: item.name }"
            class="block font-body text-sm py-2 px-3 transition-colors hover:bg-gray-50"
            active-class="bg-brand-black text-white"
          >
            {{ item.label }}
          </RouterLink>
          <button class="block w-full text-left font-body text-sm py-2 px-3 text-red-500 hover:bg-red-50 transition-colors" @click="logout">
            Déconnexion
          </button>
        </nav>
      </aside>
      <div class="md:col-span-3">
        <RouterView />
      </div>
    </div>
  </div>
</template>

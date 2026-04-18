<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'

const auth = useAuthStore()
const cart = useCartStore()
const router = useRouter()
const searchQuery = ref('')
const menuOpen = ref(false)

function search() {
  if (searchQuery.value.trim()) {
    router.push({ name: 'search', query: { q: searchQuery.value.trim() } })
    searchQuery.value = ''
  }
}
</script>

<template>
  <header class="sticky top-0 z-40 bg-off-white/95 backdrop-blur-sm border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex items-center h-16 gap-4">
        <!-- Logo -->
        <RouterLink :to="{ name: 'home' }" class="font-heading text-xl tracking-widest text-brand-black shrink-0">
          CASA HOME
        </RouterLink>

        <!-- Nav desktop -->
        <nav class="hidden md:flex items-center gap-6 ml-8">
          <RouterLink class="font-body text-sm tracking-wide hover:text-accent transition-colors" :to="{ name: 'catalogue' }">Catalogue</RouterLink>
          <RouterLink class="font-body text-sm tracking-wide hover:text-accent transition-colors" :to="{ name: 'brands' }">Marques</RouterLink>
          <RouterLink class="font-body text-sm tracking-wide hover:text-accent transition-colors" :to="{ name: 'scrollshop' }">Scroll & Shop</RouterLink>
        </nav>

        <!-- Search -->
        <form class="hidden md:flex flex-1 max-w-sm ml-auto" @submit.prevent="search">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Rechercher..."
            class="input-base text-sm py-2"
          />
        </form>

        <!-- Actions -->
        <div class="flex items-center gap-3 ml-auto md:ml-4">
          <RouterLink v-if="auth.isAuthenticated" :to="{ name: 'account-wishlist' }" class="btn-ghost p-2 hidden md:flex">♥</RouterLink>
          <RouterLink v-if="auth.isAuthenticated" :to="{ name: 'account' }" class="btn-ghost p-2 hidden md:flex">
            <span class="text-xs tracking-wide">{{ auth.customer?.first_name }}</span>
          </RouterLink>
          <RouterLink v-else :to="{ name: 'login' }" class="btn-ghost p-2 hidden md:flex text-xs tracking-widest uppercase">Connexion</RouterLink>

          <!-- Cart -->
          <button class="relative btn-ghost p-2" @click="cart.isOpen = true">
            <span class="text-lg">🛍</span>
            <span
              v-if="cart.itemsCount > 0"
              class="absolute -top-1 -right-1 w-4 h-4 bg-accent text-brand-black text-xs font-body font-medium rounded-full flex items-center justify-center"
            >{{ cart.itemsCount }}</span>
          </button>

          <!-- Mobile menu -->
          <button class="md:hidden btn-ghost p-2" @click="menuOpen = !menuOpen">☰</button>
        </div>
      </div>

      <!-- Mobile menu -->
      <Transition name="slide-down">
        <div v-if="menuOpen" class="md:hidden border-t border-gray-100 py-4 space-y-3">
          <RouterLink class="block font-body text-sm py-2" :to="{ name: 'catalogue' }" @click="menuOpen = false">Catalogue</RouterLink>
          <RouterLink class="block font-body text-sm py-2" :to="{ name: 'brands' }" @click="menuOpen = false">Marques</RouterLink>
          <RouterLink class="block font-body text-sm py-2" :to="{ name: 'scrollshop' }" @click="menuOpen = false">Scroll & Shop</RouterLink>
          <RouterLink class="block font-body text-sm py-2" :to="{ name: auth.isAuthenticated ? 'account' : 'login' }" @click="menuOpen = false">{{ auth.isAuthenticated ? 'Mon compte' : 'Connexion' }}</RouterLink>
          <form @submit.prevent="search">
            <input v-model="searchQuery" type="text" placeholder="Rechercher..." class="input-base text-sm" />
          </form>
        </div>
      </Transition>
    </div>
  </header>
</template>

<style scoped>
.slide-down-enter-active, .slide-down-leave-active { transition: all 0.2s ease; }
.slide-down-enter-from, .slide-down-leave-to { opacity: 0; transform: translateY(-10px); }
</style>

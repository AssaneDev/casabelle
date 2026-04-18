<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink, RouterView, useRoute, useRouter } from 'vue-router'
import { useAdminAuthStore } from '@/stores/auth'
import { adminApi } from '@/api/admin'

const auth = useAdminAuthStore()
const router = useRouter()
const route = useRoute()
const sidebarOpen = ref(true)

const nav = [
  { name: 'Dashboard', to: '/', icon: '◈' },
  { name: 'Produits', to: '/produits', icon: '◻', children: [
    { name: 'Liste', to: '/produits' },
    { name: 'Nouveau produit', to: '/produits/nouveau' },
  ]},
  { name: 'Commandes', to: '/commandes', icon: '◇' },
  { name: 'Clients', to: '/clients', icon: '◉' },
  { name: 'Scroll & Shop', to: '/scroll-shop', icon: '▷' },
  { name: 'Bannières', to: '/contenu/bannieres', icon: '◫' },
  { name: 'Pages CMS', to: '/contenu/pages', icon: '◪' },
  { name: 'FAQ', to: '/contenu/faq', icon: '?' },
]

async function handleLogout() {
  try { await adminApi.logout() } catch {}
  auth.logout()
  router.push({ name: 'login' })
}

function isActive(path: string) {
  if (path === '/') return route.path === '/'
  return route.path.startsWith(path)
}
</script>

<template>
  <div class="min-h-screen flex bg-gray-50">
    <!-- Sidebar -->
    <aside
      :class="['fixed inset-y-0 left-0 z-40 flex flex-col bg-brand-black text-white transition-all duration-300', sidebarOpen ? 'w-60' : 'w-16']"
    >
      <!-- Logo -->
      <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10">
        <span class="font-heading text-lg tracking-widest shrink-0">CA</span>
        <span v-if="sidebarOpen" class="font-heading text-sm tracking-widest whitespace-nowrap overflow-hidden">CASA ADMIN</span>
      </div>

      <!-- Nav -->
      <nav class="flex-1 py-4 overflow-y-auto overflow-x-hidden">
        <RouterLink
          v-for="item in nav"
          :key="item.to"
          :to="item.to"
          :class="[
            'flex items-center gap-3 px-4 py-2.5 font-body text-sm transition-colors',
            isActive(item.to) ? 'bg-accent text-brand-black' : 'text-white/70 hover:text-white hover:bg-white/5'
          ]"
        >
          <span class="text-base shrink-0 w-5 text-center">{{ item.icon }}</span>
          <span v-if="sidebarOpen" class="whitespace-nowrap overflow-hidden">{{ item.name }}</span>
        </RouterLink>
      </nav>

      <!-- User -->
      <div class="border-t border-white/10 p-4">
        <div v-if="sidebarOpen" class="mb-3">
          <p class="font-body text-xs text-white/50">Connecté en tant que</p>
          <p class="font-body text-sm text-white truncate">{{ auth.user?.email }}</p>
        </div>
        <button @click="handleLogout" :class="['flex items-center gap-2 font-body text-xs text-white/60 hover:text-red-400 transition-colors', !sidebarOpen && 'justify-center w-full']">
          <span>⎋</span>
          <span v-if="sidebarOpen">Déconnexion</span>
        </button>
      </div>
    </aside>

    <!-- Main content -->
    <div :class="['flex-1 flex flex-col transition-all duration-300', sidebarOpen ? 'ml-60' : 'ml-16']">
      <!-- Top bar -->
      <header class="sticky top-0 z-30 bg-white border-b border-gray-100 px-6 py-3 flex items-center gap-4">
        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-400 hover:text-brand-black transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h1 class="font-heading text-lg text-brand-black flex-1">{{ route.meta.title ?? 'Dashboard' }}</h1>
        <a href="http://localhost:5173" target="_blank" class="font-body text-xs text-gray-400 hover:text-accent transition-colors">
          Voir la boutique →
        </a>
      </header>

      <!-- Page -->
      <main class="flex-1 p-6">
        <RouterView />
      </main>
    </div>
  </div>
</template>

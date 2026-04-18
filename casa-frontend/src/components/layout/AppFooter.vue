<script setup lang="ts">
import { RouterLink } from 'vue-router'
import { ref } from 'vue'
import { newsletterApi } from '@/api/newsletter'
import { useToast } from '@/composables/useToast'

const email = ref('')
const toast = useToast()

async function subscribe() {
  if (!email.value) return
  try {
    await newsletterApi.subscribe(email.value)
    toast.success('Inscription réussie !')
    email.value = ''
  } catch {
    toast.error('Erreur lors de l\'inscription.')
  }
}
</script>

<template>
  <footer class="bg-brand-black text-white mt-20">
    <div class="max-w-7xl mx-auto px-4 py-16">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
        <div>
          <p class="font-heading text-2xl tracking-widest mb-4">CASA HOME</p>
          <p class="font-body text-sm text-gray-400 leading-relaxed">Votre destination beauté premium en France.</p>
        </div>
        <div>
          <p class="font-body text-xs tracking-widest uppercase text-gray-400 mb-4">Navigation</p>
          <ul class="space-y-2">
            <li><RouterLink class="font-body text-sm text-gray-300 hover:text-accent transition-colors" :to="{ name: 'catalogue' }">Catalogue</RouterLink></li>
            <li><RouterLink class="font-body text-sm text-gray-300 hover:text-accent transition-colors" :to="{ name: 'brands' }">Marques</RouterLink></li>
            <li><RouterLink class="font-body text-sm text-gray-300 hover:text-accent transition-colors" :to="{ name: 'scrollshop' }">Scroll & Shop</RouterLink></li>
            <li><RouterLink class="font-body text-sm text-gray-300 hover:text-accent transition-colors" :to="{ name: 'faq' }">FAQ</RouterLink></li>
          </ul>
        </div>
        <div>
          <p class="font-body text-xs tracking-widest uppercase text-gray-400 mb-4">Informations</p>
          <ul class="space-y-2">
            <li><RouterLink class="font-body text-sm text-gray-300 hover:text-accent transition-colors" :to="{ name: 'cms-page', params: { slug: 'a-propos' } }">À propos</RouterLink></li>
            <li><RouterLink class="font-body text-sm text-gray-300 hover:text-accent transition-colors" :to="{ name: 'cms-page', params: { slug: 'livraison' } }">Livraison</RouterLink></li>
            <li><RouterLink class="font-body text-sm text-gray-300 hover:text-accent transition-colors" :to="{ name: 'cms-page', params: { slug: 'retours' } }">Retours</RouterLink></li>
            <li><RouterLink class="font-body text-sm text-gray-300 hover:text-accent transition-colors" :to="{ name: 'cms-page', params: { slug: 'confidentialite' } }">Confidentialité</RouterLink></li>
          </ul>
        </div>
        <div>
          <p class="font-body text-xs tracking-widest uppercase text-gray-400 mb-4">Newsletter</p>
          <p class="font-body text-sm text-gray-400 mb-3">Recevez nos offres exclusives.</p>
          <form class="flex flex-col gap-2" @submit.prevent="subscribe">
            <input v-model="email" type="email" placeholder="votre@email.com" class="input-base text-sm bg-white/10 border-white/20 text-white placeholder-gray-500" />
            <button type="submit" class="btn-secondary border-white text-white hover:bg-white hover:text-brand-black text-xs">S'abonner</button>
          </form>
        </div>
      </div>

      <div class="border-t border-white/10 mt-10 pt-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <p class="font-body text-xs text-gray-500">© {{ new Date().getFullYear() }} The Casa Home. Tous droits réservés.</p>
        <div class="flex gap-4">
          <span class="font-body text-xs text-gray-500">Paiement sécurisé</span>
          <span class="text-gray-500">💳 🔒</span>
        </div>
      </div>
    </div>
  </footer>
</template>

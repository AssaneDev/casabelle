<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAdminAuthStore } from '@/stores/auth'

const auth = useAdminAuthStore()
const router = useRouter()
const email = ref('admin@thecasahome.ma')
const password = ref('')
const loading = ref(false)
const error = ref('')

async function handleLogin() {
  error.value = ''
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    router.push({ name: 'dashboard' })
  } catch (e: any) {
    error.value = e?.response?.data?.message || 'Identifiants invalides.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="min-h-screen bg-brand-black flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
      <div class="text-center mb-10">
        <h1 class="font-heading text-4xl text-white tracking-widest mb-2">CASA HOME</h1>
        <p class="font-body text-sm text-white/50 tracking-widest uppercase">Administration</p>
      </div>

      <button type="button" class="w-full mb-3 py-2 font-body text-xs text-white/40 hover:text-white/70 border border-white/10 hover:border-white/30 transition-colors" @click="email = 'admin@thecasahome.ma'; password = 'Admin@2024!'">
        ⚡ Remplir les identifiants admin
      </button>

      <form @submit.prevent="handleLogin" class="bg-white p-8 space-y-5">
        <div>
          <label class="block font-body text-xs tracking-widest uppercase text-gray-500 mb-1.5">Email</label>
          <input v-model="email" type="email" class="input-base" required />
        </div>
        <div>
          <label class="block font-body text-xs tracking-widest uppercase text-gray-500 mb-1.5">Mot de passe</label>
          <input v-model="password" type="password" class="input-base" placeholder="••••••••" required />
        </div>
        <p v-if="error" class="font-body text-sm text-red-600">{{ error }}</p>
        <button type="submit" class="btn-primary w-full py-3" :disabled="loading">
          {{ loading ? 'Connexion...' : 'Se connecter' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import { useAuth } from '@/composables/useAuth'
import { useToast } from '@/composables/useToast'

const { login } = useAuth()
const toast = useToast()
const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')

async function handleSubmit() {
  error.value = ''
  loading.value = true
  try {
    await login(email.value, password.value)
  } catch (e: any) {
    error.value = e?.response?.data?.errors?.email?.[0] || 'Identifiants incorrects.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div>
    <h1 class="font-heading text-3xl text-center mb-8">Connexion</h1>
    <form class="space-y-4" @submit.prevent="handleSubmit">
      <BaseInput v-model="email" label="Email" type="email" placeholder="votre@email.com" :error="error" />
      <BaseInput v-model="password" label="Mot de passe" type="password" placeholder="••••••••" />
      <div class="text-right">
        <RouterLink :to="{ name: 'forgot-password' }" class="font-body text-xs text-gray-500 hover:text-accent transition-colors">
          Mot de passe oublié ?
        </RouterLink>
      </div>
      <BaseButton type="submit" :loading="loading" class="w-full">Se connecter</BaseButton>
    </form>
    <p class="font-body text-sm text-center text-gray-500 mt-6">
      Pas encore de compte ?
      <RouterLink :to="{ name: 'register' }" class="text-brand-black hover:text-accent transition-colors underline">S'inscrire</RouterLink>
    </p>
  </div>
</template>

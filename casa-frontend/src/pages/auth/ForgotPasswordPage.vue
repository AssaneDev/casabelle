<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import { authApi } from '@/api/auth'
import { useToast } from '@/composables/useToast'

const toast = useToast()
const email = ref('')
const loading = ref(false)
const sent = ref(false)

async function handleSubmit() {
  loading.value = true
  try {
    await authApi.forgotPassword(email.value)
    sent.value = true
  } catch {
    toast.error('Erreur lors de l\'envoi.')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div>
    <h1 class="font-heading text-3xl text-center mb-4">Mot de passe oublié</h1>
    <div v-if="sent" class="text-center py-8">
      <p class="font-body text-sm text-gray-600 mb-4">Si cet email existe, un lien de réinitialisation vous a été envoyé.</p>
      <RouterLink :to="{ name: 'login' }" class="btn-primary">Retour à la connexion</RouterLink>
    </div>
    <form v-else class="space-y-4" @submit.prevent="handleSubmit">
      <p class="font-body text-sm text-gray-500 text-center mb-4">Entrez votre email pour recevoir un lien de réinitialisation.</p>
      <BaseInput v-model="email" label="Email" type="email" placeholder="votre@email.com" />
      <BaseButton type="submit" :loading="loading" class="w-full">Envoyer le lien</BaseButton>
    </form>
    <p class="font-body text-sm text-center text-gray-500 mt-6">
      <RouterLink :to="{ name: 'login' }" class="hover:text-accent transition-colors underline">Retour à la connexion</RouterLink>
    </p>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import { authApi } from '@/api/auth'
import { useToast } from '@/composables/useToast'

const route = useRoute()
const router = useRouter()
const toast = useToast()
const form = ref({ token: route.query.token as string || '', email: route.query.email as string || '', password: '', password_confirmation: '' })
const loading = ref(false)

async function handleSubmit() {
  loading.value = true
  try {
    await authApi.resetPassword(form.value)
    toast.success('Mot de passe réinitialisé avec succès.')
    router.push({ name: 'login' })
  } catch (e: any) {
    toast.error(e?.response?.data?.errors?.email?.[0] || 'Lien invalide ou expiré.')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div>
    <h1 class="font-heading text-3xl text-center mb-8">Nouveau mot de passe</h1>
    <form class="space-y-4" @submit.prevent="handleSubmit">
      <BaseInput v-model="form.email" label="Email" type="email" :disabled="!!form.email" />
      <BaseInput v-model="form.password" label="Nouveau mot de passe" type="password" />
      <BaseInput v-model="form.password_confirmation" label="Confirmer" type="password" />
      <BaseButton type="submit" :loading="loading" class="w-full">Réinitialiser</BaseButton>
    </form>
  </div>
</template>

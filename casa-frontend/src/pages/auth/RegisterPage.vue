<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'
import { useToast } from '@/composables/useToast'

const auth = useAuthStore()
const router = useRouter()
const toast = useToast()
const form = ref({ first_name: '', last_name: '', email: '', password: '', password_confirmation: '' })
const loading = ref(false)
const errors = ref<Record<string, string>>({})

async function handleSubmit() {
  errors.value = {}
  loading.value = true
  try {
    await auth.register(form.value)
    router.push({ name: 'account' })
  } catch (e: any) {
    const errs = e?.response?.data?.errors || {}
    Object.keys(errs).forEach(k => { errors.value[k] = errs[k][0] })
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div>
    <h1 class="font-heading text-3xl text-center mb-8">Créer un compte</h1>
    <form class="space-y-4" @submit.prevent="handleSubmit">
      <div class="grid grid-cols-2 gap-4">
        <BaseInput v-model="form.first_name" label="Prénom" :error="errors.first_name" />
        <BaseInput v-model="form.last_name" label="Nom" :error="errors.last_name" />
      </div>
      <BaseInput v-model="form.email" label="Email" type="email" :error="errors.email" />
      <BaseInput v-model="form.password" label="Mot de passe" type="password" :error="errors.password" />
      <BaseInput v-model="form.password_confirmation" label="Confirmer le mot de passe" type="password" />
      <BaseButton type="submit" :loading="loading" class="w-full">Créer mon compte</BaseButton>
    </form>
    <p class="font-body text-sm text-center text-gray-500 mt-6">
      Déjà un compte ?
      <RouterLink :to="{ name: 'login' }" class="text-brand-black hover:text-accent transition-colors underline">Se connecter</RouterLink>
    </p>
  </div>
</template>

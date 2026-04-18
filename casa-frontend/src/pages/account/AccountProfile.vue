<script setup lang="ts">
import { ref } from 'vue'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import { useAuthStore } from '@/stores/auth'
import { authApi } from '@/api/auth'
import { useToast } from '@/composables/useToast'

const auth = useAuthStore()
const toast = useToast()

const profileForm = ref({
  first_name: auth.customer?.first_name || '',
  last_name: auth.customer?.last_name || '',
  phone: auth.customer?.phone || '',
})
const passwordForm = ref({ current_password: '', password: '', password_confirmation: '' })
const profileLoading = ref(false)
const passwordLoading = ref(false)

async function updateProfile() {
  profileLoading.value = true
  try {
    const updated = await authApi.updateProfile(profileForm.value)
    auth.customer = updated
    toast.success('Profil mis à jour.')
  } catch {
    toast.error('Erreur lors de la mise à jour.')
  } finally {
    profileLoading.value = false
  }
}

async function changePassword() {
  passwordLoading.value = true
  try {
    await authApi.changePassword(passwordForm.value)
    toast.success('Mot de passe modifié.')
    passwordForm.value = { current_password: '', password: '', password_confirmation: '' }
  } catch (e: any) {
    toast.error(e?.response?.data?.errors?.current_password?.[0] || 'Erreur.')
  } finally {
    passwordLoading.value = false
  }
}
</script>

<template>
  <div class="space-y-10">
    <div>
      <h2 class="font-heading text-2xl mb-6">Mon Profil</h2>
      <form class="space-y-4 max-w-md" @submit.prevent="updateProfile">
        <div class="grid grid-cols-2 gap-4">
          <BaseInput v-model="profileForm.first_name" label="Prénom" />
          <BaseInput v-model="profileForm.last_name" label="Nom" />
        </div>
        <BaseInput v-model="profileForm.phone" label="Téléphone" type="tel" />
        <BaseButton type="submit" :loading="profileLoading">Sauvegarder</BaseButton>
      </form>
    </div>

    <div class="border-t border-gray-100 pt-10">
      <h2 class="font-heading text-2xl mb-6">Changer le mot de passe</h2>
      <form class="space-y-4 max-w-md" @submit.prevent="changePassword">
        <BaseInput v-model="passwordForm.current_password" label="Mot de passe actuel" type="password" />
        <BaseInput v-model="passwordForm.password" label="Nouveau mot de passe" type="password" />
        <BaseInput v-model="passwordForm.password_confirmation" label="Confirmer" type="password" />
        <BaseButton type="submit" :loading="passwordLoading">Modifier</BaseButton>
      </form>
    </div>
  </div>
</template>

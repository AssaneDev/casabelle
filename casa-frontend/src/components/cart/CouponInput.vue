<script setup lang="ts">
import { ref } from 'vue'
import { useCartStore } from '@/stores/cart'
import { useToast } from '@/composables/useToast'

const cart = useCartStore()
const toast = useToast()
const code = ref('')
const loading = ref(false)

async function apply() {
  if (!code.value.trim()) return
  loading.value = true
  try {
    await cart.applyCoupon(code.value.trim())
    toast.success('Code promo appliqué !')
    code.value = ''
  } catch (e: any) {
    toast.error(e?.response?.data?.message || 'Code invalide.')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div>
    <div v-if="cart.cart?.coupon" class="flex items-center justify-between p-3 bg-green-50 border border-green-200">
      <div>
        <p class="font-body text-sm text-green-800">{{ cart.cart.coupon.code }}</p>
        <p class="font-body text-xs text-green-600">{{ cart.cart.coupon.description }}</p>
      </div>
      <button class="font-body text-xs text-red-500 hover:underline" @click="cart.removeCoupon()">Retirer</button>
    </div>
    <div v-else class="flex gap-2">
      <input
        v-model="code"
        type="text"
        placeholder="Code promo"
        class="input-base flex-1"
        @keyup.enter="apply"
      />
      <button class="btn-secondary px-4 py-2 text-xs" :disabled="loading" @click="apply">Appliquer</button>
    </div>
  </div>
</template>

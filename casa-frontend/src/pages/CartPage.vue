<script setup lang="ts">
import { RouterLink } from 'vue-router'
import CartItemComponent from '@/components/cart/CartItem.vue'
import CouponInput from '@/components/cart/CouponInput.vue'
import { useCartStore } from '@/stores/cart'
import { formatPrice } from '@/utils/format'

const cart = useCartStore()
</script>

<template>
  <div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="section-title mb-8">Mon Panier</h1>

    <div v-if="cart.cart?.items?.length" class="grid grid-cols-1 lg:grid-cols-3 gap-10">
      <div class="lg:col-span-2">
        <CartItemComponent v-for="item in cart.cart.items" :key="item.id" :item="item" />
      </div>

      <div class="space-y-4">
        <div class="card p-6 space-y-4">
          <h2 class="font-heading text-xl">Récapitulatif</h2>
          <CouponInput />
          <div class="space-y-2 border-t border-gray-100 pt-4">
            <div class="flex justify-between font-body text-sm">
              <span>Sous-total</span><span>{{ formatPrice(cart.subtotal) }}</span>
            </div>
            <div v-if="cart.cart.discount" class="flex justify-between font-body text-sm text-green-600">
              <span>Réduction</span><span>−{{ formatPrice(cart.cart.discount) }}</span>
            </div>
            <div class="flex justify-between font-body font-medium border-t border-gray-100 pt-2">
              <span>Total</span><span>{{ formatPrice(cart.total) }}</span>
            </div>
          </div>
          <RouterLink class="btn-primary w-full text-center" :to="{ name: 'checkout' }">Commander</RouterLink>
        </div>
      </div>
    </div>

    <div v-else class="py-20 text-center">
      <p class="font-heading text-3xl text-gray-300 mb-6">Votre panier est vide</p>
      <RouterLink class="btn-primary" :to="{ name: 'catalogue' }">Continuer les achats</RouterLink>
    </div>
  </div>
</template>

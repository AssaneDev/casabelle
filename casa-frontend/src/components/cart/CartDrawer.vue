<script setup lang="ts">
import { RouterLink } from 'vue-router'
import BaseDrawer from '@/components/ui/BaseDrawer.vue'
import CartItemComponent from './CartItem.vue'
import CouponInput from './CouponInput.vue'
import { useCartStore } from '@/stores/cart'
import { formatPrice } from '@/utils/format'

const cart = useCartStore()
</script>

<template>
  <BaseDrawer :open="cart.isOpen" title="Mon Panier" side="right" @close="cart.isOpen = false">
    <div class="p-5">
      <div v-if="cart.cart?.items?.length">
        <CartItemComponent v-for="item in cart.cart.items" :key="item.id" :item="item" />
      </div>
      <div v-else class="py-16 text-center">
        <p class="font-heading text-2xl text-gray-300 mb-4">Panier vide</p>
        <p class="font-body text-sm text-gray-400 mb-6">Ajoutez des produits pour commencer.</p>
        <RouterLink class="btn-primary" :to="{ name: 'catalogue' }" @click="cart.isOpen = false">
          Voir le catalogue
        </RouterLink>
      </div>

      <div v-if="cart.cart?.items?.length" class="mt-6 space-y-3">
        <CouponInput />
        <div class="border-t border-gray-100 pt-4 space-y-2">
          <div class="flex justify-between font-body text-sm">
            <span>Sous-total</span><span>{{ formatPrice(cart.subtotal) }}</span>
          </div>
          <div v-if="cart.cart.discount" class="flex justify-between font-body text-sm text-green-600">
            <span>Réduction</span><span>−{{ formatPrice(cart.cart.discount) }}</span>
          </div>
          <div class="flex justify-between font-body font-medium text-base border-t border-gray-100 pt-2">
            <span>Total</span><span>{{ formatPrice(cart.total) }}</span>
          </div>
        </div>
      </div>
    </div>

    <template v-if="cart.cart?.items?.length" #footer>
      <RouterLink class="btn-primary w-full text-center" :to="{ name: 'checkout' }" @click="cart.isOpen = false">
        Commander
      </RouterLink>
    </template>
  </BaseDrawer>
</template>

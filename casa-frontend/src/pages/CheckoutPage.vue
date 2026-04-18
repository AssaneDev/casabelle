<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import { useCartStore } from '@/stores/cart'
import { useAuthStore } from '@/stores/auth'
import { cartApi } from '@/api/cart'
import { formatPrice } from '@/utils/format'

const router = useRouter()
const cart = useCartStore()
const auth = useAuthStore()
const loading = ref(false)
const shippingRates = ref<any[]>([])
const selectedRateId = ref<number | null>(null)
const step = ref<'address' | 'payment'>('address')

const form = ref({
  email: auth.customer?.email || '',
  shipping_address: {
    first_name: auth.customer?.first_name || '',
    last_name: auth.customer?.last_name || '',
    phone: auth.customer?.phone || '',
    address_line_1: '',
    city: '',
    country: 'FR',
  },
  same_as_shipping: true,
  payment_method: 'cod' as 'stripe' | 'paypal' | 'cod',
  notes: '',
})

const selectedRate = computed(() => shippingRates.value.find(r => r.id === selectedRateId.value))
const orderTotal = computed(() => cart.total + (selectedRate.value?.price ?? 0))

onMounted(async () => {
  if (cart.itemsCount === 0) {
    router.push({ name: 'cart' })
    return
  }
  const res = await fetch(`/api/v1/shipping/rates?country=${form.value.shipping_address.country}&order_total=${cart.total}`).then(r => r.json())
  shippingRates.value = res.rates
  if (res.rates.length) selectedRateId.value = res.rates[0].id
})

async function submit() {
  if (!selectedRateId.value) return
  loading.value = true
  try {
    const res = await cartApi.checkout({ ...form.value, cart_uuid: cart.uuid, shipping_rate_id: selectedRateId.value })
    router.push({ name: 'order-confirmation', query: { ref: res.order_reference } })
  } catch (e: any) {
    console.error(e)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Form -->
    <div class="lg:col-span-2 space-y-8">
      <div class="card p-6">
        <h2 class="font-heading text-xl mb-6">Adresse de livraison</h2>
        <div class="space-y-4">
          <BaseInput v-model="form.email" label="Email" type="email" />
          <div class="grid grid-cols-2 gap-4">
            <BaseInput v-model="form.shipping_address.first_name" label="Prénom" />
            <BaseInput v-model="form.shipping_address.last_name" label="Nom" />
          </div>
          <BaseInput v-model="form.shipping_address.phone" label="Téléphone" />
          <BaseInput v-model="form.shipping_address.address_line_1" label="Adresse" />
          <div class="grid grid-cols-2 gap-4">
            <BaseInput v-model="form.shipping_address.city" label="Ville" />
            <BaseInput v-model="form.shipping_address.country" label="Pays" />
          </div>
        </div>
      </div>

      <div class="card p-6">
        <h2 class="font-heading text-xl mb-4">Mode de livraison</h2>
        <div class="space-y-3">
          <label
            v-for="rate in shippingRates"
            :key="rate.id"
            class="flex items-center justify-between p-4 border cursor-pointer transition-colors"
            :class="selectedRateId === rate.id ? 'border-brand-black' : 'border-gray-200'"
          >
            <div class="flex items-center gap-3">
              <input v-model="selectedRateId" :value="rate.id" type="radio" />
              <div>
                <p class="font-body text-sm font-medium">{{ rate.name }}</p>
                <p class="font-body text-xs text-gray-400">{{ rate.estimated_days }} jours ouvrés</p>
              </div>
            </div>
            <span class="font-body font-medium text-sm">{{ rate.price === 0 ? 'Gratuit' : formatPrice(rate.price) }}</span>
          </label>
        </div>
      </div>

      <div class="card p-6">
        <h2 class="font-heading text-xl mb-4">Mode de paiement</h2>
        <div class="space-y-3">
          <label v-for="method in [{ id: 'cod', label: 'Paiement à la livraison' }, { id: 'stripe', label: 'Carte bancaire (Stripe)' }]" :key="method.id"
            class="flex items-center gap-3 p-4 border cursor-pointer transition-colors"
            :class="form.payment_method === method.id ? 'border-brand-black' : 'border-gray-200'"
          >
            <input v-model="form.payment_method" :value="method.id" type="radio" />
            <span class="font-body text-sm">{{ method.label }}</span>
          </label>
        </div>
      </div>
    </div>

    <!-- Summary -->
    <div>
      <div class="card p-6 sticky top-24">
        <h2 class="font-heading text-xl mb-4">Récapitulatif</h2>
        <div class="space-y-3">
          <div v-for="item in cart.cart?.items" :key="item.id" class="flex items-center gap-3">
            <img v-if="item.product?.primary_image" :src="item.product.primary_image.url" class="w-12 h-12 object-cover" />
            <div class="flex-1">
              <p class="font-body text-xs line-clamp-1">{{ item.product?.name }}</p>
              <p class="font-body text-xs text-gray-400">Qté: {{ item.quantity }}</p>
            </div>
            <p class="font-body text-xs">{{ formatPrice(item.total_price) }}</p>
          </div>
        </div>
        <div class="border-t border-gray-100 mt-4 pt-4 space-y-2">
          <div class="flex justify-between font-body text-sm">
            <span>Sous-total</span><span>{{ formatPrice(cart.subtotal) }}</span>
          </div>
          <div v-if="selectedRate" class="flex justify-between font-body text-sm">
            <span>Livraison</span><span>{{ selectedRate.price === 0 ? 'Gratuit' : formatPrice(selectedRate.price) }}</span>
          </div>
          <div class="flex justify-between font-body font-medium border-t border-gray-100 pt-2">
            <span>Total</span><span>{{ formatPrice(orderTotal) }}</span>
          </div>
        </div>
        <BaseButton class="w-full mt-6" :loading="loading" @click="submit">
          Confirmer la commande
        </BaseButton>
      </div>
    </div>
  </div>
</template>

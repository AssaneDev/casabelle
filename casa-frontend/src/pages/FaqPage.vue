<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { contentApi } from '@/api/content'

const faqs = ref<any[]>([])
const open = ref<number | null>(null)

onMounted(async () => {
  faqs.value = await contentApi.getFaqs()
})
</script>

<template>
  <div class="max-w-3xl mx-auto px-4 py-16">
    <p class="section-subtitle text-center mb-2">Aide</p>
    <h1 class="section-title text-center mb-10">Questions fréquentes</h1>
    <div class="space-y-3">
      <div v-for="faq in faqs" :key="faq.id" class="card overflow-hidden">
        <button
          class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors"
          @click="open = open === faq.id ? null : faq.id"
        >
          <span class="font-body text-sm font-medium pr-4">{{ faq.question }}</span>
          <span class="text-gray-400 transition-transform text-sm shrink-0" :class="open === faq.id ? 'rotate-180' : ''">▼</span>
        </button>
        <Transition name="accordion">
          <div v-if="open === faq.id" class="px-5 pb-5">
            <p class="font-body text-sm text-gray-600 leading-relaxed">{{ faq.answer }}</p>
          </div>
        </Transition>
      </div>
    </div>
  </div>
</template>

<style scoped>
.accordion-enter-active, .accordion-leave-active { transition: all 0.2s ease; max-height: 200px; overflow: hidden; }
.accordion-enter-from, .accordion-leave-to { max-height: 0; opacity: 0; }
</style>

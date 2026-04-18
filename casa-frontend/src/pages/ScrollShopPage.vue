<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { useScrollShop } from '@/composables/useScrollShop'
import { useScrollShopStore } from '@/stores/scrollshop'
import { formatPrice } from '@/utils/format'

const { store, container } = useScrollShop()
const liked = ref<Record<number, boolean>>({})

async function handleLike(videoId: number) {
  const sessionId = localStorage.getItem('cart_uuid') ?? undefined
  const isLiked = await store.likeVideo(videoId, sessionId)
  liked.value[videoId] = isLiked
}

function goToSlide(index: number) {
  const slides = container.value?.children
  if (slides?.[index]) {
    slides[index].scrollIntoView({ behavior: 'smooth' })
  }
}
</script>

<template>
  <div class="fixed inset-0 bg-brand-black">
    <!-- Back button -->
    <RouterLink :to="{ name: 'home' }" class="absolute top-4 left-4 z-20 text-white/80 hover:text-white font-body text-sm tracking-wide flex items-center gap-2">
      ← Retour
    </RouterLink>

    <!-- Feed container -->
    <div
      ref="container"
      class="w-full h-full overflow-y-scroll snap-y-mandatory scrollbar-hide"
    >
      <div
        v-for="(video, index) in store.videos"
        :key="video.id"
        class="w-full h-full snap-start relative flex items-end"
      >
        <!-- Video background -->
        <div class="absolute inset-0">
          <iframe
            v-if="index === store.currentIndex"
            :src="`https://iframe.videodelivery.net/${video.cloudflare_video_id}?autoplay=true&loop=true&muted=true`"
            class="w-full h-full object-cover"
            allow="accelerometer; autoplay; loop; muted"
          />
          <img
            v-else
            :src="video.thumbnail_url ?? undefined"
            class="w-full h-full object-cover"
          />
          <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-black/20" />
        </div>

        <!-- Content overlay -->
        <div class="relative z-10 p-6 pb-20 w-full">
          <div class="flex items-end justify-between">
            <div class="flex-1 mr-4">
              <h3 class="font-heading text-white text-xl mb-2">{{ video.title }}</h3>
              <p class="font-body text-white/70 text-sm line-clamp-2">{{ video.description }}</p>

              <!-- Products -->
              <div v-if="video.products?.length" class="flex gap-3 mt-4 overflow-x-auto scrollbar-hide">
                <RouterLink
                  v-for="product in video.products"
                  :key="product.id"
                  :to="{ name: 'product', params: { slug: product.slug } }"
                  class="shrink-0 bg-white/10 backdrop-blur-sm border border-white/20 p-3 hover:bg-white/20 transition-colors"
                >
                  <img v-if="product.primary_image" :src="product.primary_image.url" class="w-16 h-16 object-cover mb-2" />
                  <p class="font-body text-white text-xs line-clamp-1 w-20">{{ product.name }}</p>
                  <p class="font-body text-accent text-xs font-medium">{{ formatPrice(product.price) }}</p>
                </RouterLink>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col items-center gap-5">
              <button
                class="flex flex-col items-center gap-1"
                @click="handleLike(video.id)"
              >
                <span :class="['text-2xl transition-colors', liked[video.id] ? 'text-red-500' : 'text-white']">♥</span>
                <span class="font-body text-white text-xs">{{ video.likes_count }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading indicator -->
      <div v-if="store.isLoading" class="w-full h-20 snap-start flex items-center justify-center">
        <div class="animate-spin w-6 h-6 border-2 border-accent border-t-transparent rounded-full"></div>
      </div>
    </div>
  </div>
</template>

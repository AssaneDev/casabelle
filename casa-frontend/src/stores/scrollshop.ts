import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { scrollshopApi } from '@/api/scrollshop'
import type { ScrollVideo } from '@/types'

export const useScrollShopStore = defineStore('scrollshop', () => {
  const videos = ref<ScrollVideo[]>([])
  const cursor = ref<number | null>(null)
  const hasMore = ref(true)
  const isLoading = ref(false)
  const currentIndex = ref(0)

  const currentVideo = computed(() => videos.value[currentIndex.value] ?? null)

  async function loadFeed() {
    if (isLoading.value || !hasMore.value) return
    isLoading.value = true
    try {
      const res = await scrollshopApi.getFeed({ cursor: cursor.value ?? undefined, limit: 10 })
      videos.value.push(...res.data)
      cursor.value = res.next_cursor
      hasMore.value = res.has_more
    } finally {
      isLoading.value = false
    }
  }

  async function likeVideo(id: number, sessionId?: string) {
    const res = await scrollshopApi.likeVideo(id, sessionId)
    const video = videos.value.find(v => v.id === id)
    if (video) {
      video.likes_count = res.likes_count
    }
    return res.liked as boolean
  }

  function setCurrentIndex(index: number) {
    currentIndex.value = index
    if (index >= videos.value.length - 3 && hasMore.value) {
      loadFeed()
    }
  }

  return { videos, cursor, hasMore, isLoading, currentIndex, currentVideo, loadFeed, likeVideo, setCurrentIndex }
})

import { ref, onMounted, onUnmounted } from 'vue'
import { useScrollShopStore } from '@/stores/scrollshop'

export function useScrollShop() {
  const store = useScrollShopStore()
  const container = ref<HTMLElement | null>(null)

  function handleScroll() {
    if (!container.value) return
    const children = container.value.children
    const containerRect = container.value.getBoundingClientRect()
    for (let i = 0; i < children.length; i++) {
      const childRect = children[i].getBoundingClientRect()
      const center = containerRect.top + containerRect.height / 2
      if (childRect.top <= center && childRect.bottom >= center) {
        store.setCurrentIndex(i)
        break
      }
    }
  }

  onMounted(async () => {
    if (store.videos.length === 0) await store.loadFeed()
    container.value?.addEventListener('scroll', handleScroll, { passive: true })
  })

  onUnmounted(() => {
    container.value?.removeEventListener('scroll', handleScroll)
  })

  return { store, container }
}

import { ref, onMounted, onUnmounted } from 'vue'

export function useInfiniteScroll(callback: () => void, threshold = 300) {
  const sentinel = ref<HTMLElement | null>(null)
  let observer: IntersectionObserver | null = null

  onMounted(() => {
    if (!sentinel.value) return
    observer = new IntersectionObserver(
      (entries) => {
        if (entries[0].isIntersecting) callback()
      },
      { rootMargin: `${threshold}px` }
    )
    observer.observe(sentinel.value)
  })

  onUnmounted(() => observer?.disconnect())

  return { sentinel }
}

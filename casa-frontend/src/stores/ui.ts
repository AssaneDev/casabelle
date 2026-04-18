import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Toast } from '@/types'

export const useUiStore = defineStore('ui', () => {
  const toasts = ref<Toast[]>([])
  const isMenuOpen = ref(false)

  function addToast(toast: Omit<Toast, 'id'>) {
    const id = Date.now().toString()
    toasts.value.push({ ...toast, id })
    setTimeout(() => removeToast(id), toast.duration ?? 4000)
  }

  function removeToast(id: string) {
    toasts.value = toasts.value.filter(t => t.id !== id)
  }

  function toast(message: string, type: Toast['type'] = 'success') {
    addToast({ message, type })
  }

  return { toasts, isMenuOpen, toast, addToast, removeToast }
})

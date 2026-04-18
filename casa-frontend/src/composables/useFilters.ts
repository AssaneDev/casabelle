import { reactive, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import type { FilterState } from '@/types'

export function useFilters() {
  const route = useRoute()
  const router = useRouter()

  const filters = reactive<FilterState>({
    min_price: route.query.min_price ? Number(route.query.min_price) : undefined,
    max_price: route.query.max_price ? Number(route.query.max_price) : undefined,
    in_stock: route.query.in_stock === 'true',
    sort: (route.query.sort as string) || 'newest',
    page: route.query.page ? Number(route.query.page) : 1,
  })

  function applyFilters() {
    const query: Record<string, string> = {}
    if (filters.min_price) query.min_price = String(filters.min_price)
    if (filters.max_price) query.max_price = String(filters.max_price)
    if (filters.in_stock) query.in_stock = 'true'
    if (filters.sort && filters.sort !== 'newest') query.sort = filters.sort
    if (filters.page && filters.page > 1) query.page = String(filters.page)
    router.push({ query })
  }

  function resetFilters() {
    filters.min_price = undefined
    filters.max_price = undefined
    filters.in_stock = false
    filters.sort = 'newest'
    filters.page = 1
    router.push({ query: {} })
  }

  return { filters, applyFilters, resetFilters }
}

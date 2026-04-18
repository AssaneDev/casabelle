import api from './index'
import type { PaginatedResponse, Product } from '@/types'

export const searchApi = {
  search: (params: { q: string; min_price?: number; max_price?: number; in_stock?: boolean; page?: number }) =>
    api.get('/search', { params }).then(r => r.data as PaginatedResponse<Product> & { suggestions: string[]; meta: { query: string } }),
}

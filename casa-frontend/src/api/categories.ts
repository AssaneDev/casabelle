import api from './index'
import type { Category, PaginatedResponse, Product } from '@/types'

export const categoriesApi = {
  getTree: () =>
    api.get('/categories').then(r => r.data as Category[]),

  getBySlug: (slug: string, params?: Record<string, unknown>) =>
    api.get(`/categories/${slug}/products`, { params }).then(r => r.data),
}

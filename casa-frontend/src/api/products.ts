import api from './index'
import type { PaginatedResponse, Product, Review } from '@/types'

export const productsApi = {
  getList: (params?: Record<string, unknown>) =>
    api.get('/products', { params }).then(r => r.data as PaginatedResponse<Product>),

  getBySlug: (slug: string) =>
    api.get(`/products/${slug}`).then(r => r.data),

  getRelated: (id: number) =>
    api.get(`/products/${id}/related`).then(r => r.data as Product[]),

  getReviews: (id: number, params?: Record<string, unknown>) =>
    api.get(`/products/${id}/reviews`, { params }).then(r => r.data as PaginatedResponse<Review>),

  submitReview: (productId: number, data: { rating: number; title?: string; content?: string }) =>
    api.post(`/products/${productId}/reviews`, data).then(r => r.data),
}

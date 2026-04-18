import api from './index'
import type { Review } from '@/types'

export const reviewsApi = {
  getForProduct: (productId: number, page = 1) =>
    api.get(`/products/${productId}/reviews`, { params: { page } }).then(r => r.data),
  submit: (productId: number, data: { rating: number; title?: string; content?: string }) =>
    api.post(`/products/${productId}/reviews`, data).then(r => r.data),
}

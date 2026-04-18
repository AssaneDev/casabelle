import api from './index'
import type { Cart } from '@/types'

export const cartApi = {
  create: (uuid?: string) =>
    api.post('/cart', uuid ? { uuid } : {}).then(r => r.data as Cart),

  get: (uuid: string) =>
    api.get(`/cart/${uuid}`).then(r => r.data as Cart),

  addItem: (uuid: string, data: { product_id: number; variant_id?: number; quantity: number }) =>
    api.post(`/cart/${uuid}/items`, data).then(r => r.data as Cart),

  updateItem: (uuid: string, itemId: number, data: { quantity: number }) =>
    api.put(`/cart/${uuid}/items/${itemId}`, data).then(r => r.data as Cart),

  removeItem: (uuid: string, itemId: number) =>
    api.delete(`/cart/${uuid}/items/${itemId}`).then(r => r.data as Cart),

  applyCoupon: (uuid: string, code: string) =>
    api.post(`/cart/${uuid}/coupon`, { code }).then(r => r.data as Cart),

  removeCoupon: (uuid: string) =>
    api.delete(`/cart/${uuid}/coupon`).then(r => r.data as Cart),

  checkout: (data: Record<string, any>) =>
    api.post('/checkout', data).then(r => r.data),
}

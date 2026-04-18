import api from './index'
import type { Order, PaginatedResponse } from '@/types'

export const ordersApi = {
  getList: (params?: Record<string, unknown>) =>
    api.get('/orders', { params }).then(r => r.data),

  getByReference: (reference: string) =>
    api.get(`/orders/${reference}`).then(r => r.data),

  cancel: (reference: string) =>
    api.post(`/orders/${reference}/cancel`).then(r => r.data),

  createReturn: (reference: string, data: { reason: string; items: unknown[] }) =>
    api.post(`/orders/${reference}/return`, data).then(r => r.data),
}

import api from './index'
import type { CustomerAddress } from '@/types'

export const addressesApi = {
  getList: () => api.get('/addresses').then(r => r.data as CustomerAddress[]),
  create: (data: Partial<CustomerAddress>) => api.post('/addresses', data).then(r => r.data as CustomerAddress),
  update: (id: number, data: Partial<CustomerAddress>) => api.put(`/addresses/${id}`, data).then(r => r.data as CustomerAddress),
  remove: (id: number) => api.delete(`/addresses/${id}`).then(r => r.data),
}

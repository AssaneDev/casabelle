import api from './index'
import type { ShippingRate } from '@/types'

export const shippingApi = {
  getRates: (params: { country: string; order_total?: number }) =>
    api.get('/shipping/rates', { params }).then(r => r.data as { rates: ShippingRate[] }),
}

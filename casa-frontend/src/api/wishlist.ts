import api from './index'

export const wishlistApi = {
  getList: () => api.get('/wishlist').then(r => r.data),
  toggle: (productId: number) => api.post(`/wishlist/${productId}`).then(r => r.data),
  remove: (productId: number) => api.delete(`/wishlist/${productId}`).then(r => r.data),
}

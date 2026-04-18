import api from './index'

export const loyaltyApi = {
  getHistory: (page = 1) => api.get('/loyalty', { params: { page } }).then(r => r.data),
}

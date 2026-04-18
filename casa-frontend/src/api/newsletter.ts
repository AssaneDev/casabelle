import api from './index'

export const newsletterApi = {
  subscribe: (email: string) => api.post('/newsletter/subscribe', { email }).then(r => r.data),
  unsubscribe: (email: string) => api.post('/newsletter/unsubscribe', { email }).then(r => r.data),
}

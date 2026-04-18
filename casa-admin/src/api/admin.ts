import api from './index'

export const adminApi = {
  // Auth
  login: (email: string, password: string) =>
    api.post('/admin/login', { email, password }).then(r => r.data),
  logout: () => api.post('/admin/logout').then(r => r.data),
  me: () => api.get('/admin/me').then(r => r.data),

  // Stats
  stats: () => api.get('/admin/stats').then(r => r.data),

  // Products
  products: (params?: Record<string, any>) =>
    api.get('/admin/products', { params }).then(r => r.data),
  product: (id: number) => api.get(`/admin/products/${id}`).then(r => r.data),
  createProduct: (data: any) => api.post('/admin/products', data).then(r => r.data),
  updateProduct: (id: number, data: any) => api.put(`/admin/products/${id}`, data).then(r => r.data),
  deleteProduct: (id: number) => api.delete(`/admin/products/${id}`),
  uploadProductImage: (id: number, file: File, isPrimary = false) => {
    const form = new FormData()
    form.append('image', file)
    form.append('is_primary', isPrimary ? '1' : '0')
    return api.post(`/admin/products/${id}/images`, form, {
      headers: { 'Content-Type': 'multipart/form-data' },
    }).then(r => r.data)
  },
  deleteProductImage: (productId: number, imageId: number) =>
    api.delete(`/admin/products/${productId}/images/${imageId}`),

  // Orders
  orders: (params?: Record<string, any>) =>
    api.get('/admin/orders', { params }).then(r => r.data),
  order: (id: number) => api.get(`/admin/orders/${id}`).then(r => r.data),
  updateOrderStatus: (id: number, data: any) =>
    api.patch(`/admin/orders/${id}/status`, data).then(r => r.data),

  // Customers
  customers: (params?: Record<string, any>) =>
    api.get('/admin/customers', { params }).then(r => r.data),
  customer: (id: number) => api.get(`/admin/customers/${id}`).then(r => r.data),
  updateCustomer: (id: number, data: any) =>
    api.put(`/admin/customers/${id}`, data).then(r => r.data),

  // Scroll videos
  scrollVideos: (params?: Record<string, any>) =>
    api.get('/admin/scroll-videos', { params }).then(r => r.data),
  scrollVideo: (id: number) => api.get(`/admin/scroll-videos/${id}`).then(r => r.data),
  createScrollVideo: (data: any) => api.post('/admin/scroll-videos', data).then(r => r.data),
  updateScrollVideo: (id: number, data: any) =>
    api.put(`/admin/scroll-videos/${id}`, data).then(r => r.data),
  deleteScrollVideo: (id: number) => api.delete(`/admin/scroll-videos/${id}`),
  syncVideoProducts: (id: number, products: any[]) =>
    api.post(`/admin/scroll-videos/${id}/products`, { products }).then(r => r.data),

  // Content
  banners: () => api.get('/admin/banners').then(r => r.data),
  createBanner: (data: any) => api.post('/admin/banners', data).then(r => r.data),
  updateBanner: (id: number, data: any) => api.put(`/admin/banners/${id}`, data).then(r => r.data),
  deleteBanner: (id: number) => api.delete(`/admin/banners/${id}`),

  cmsPages: () => api.get('/admin/cms-pages').then(r => r.data),
  createCmsPage: (data: any) => api.post('/admin/cms-pages', data).then(r => r.data),
  updateCmsPage: (id: number, data: any) => api.put(`/admin/cms-pages/${id}`, data).then(r => r.data),
  deleteCmsPage: (id: number) => api.delete(`/admin/cms-pages/${id}`),

  faqs: () => api.get('/admin/faqs').then(r => r.data),
  createFaq: (data: any) => api.post('/admin/faqs', data).then(r => r.data),
  updateFaq: (id: number, data: any) => api.put(`/admin/faqs/${id}`, data).then(r => r.data),
  deleteFaq: (id: number) => api.delete(`/admin/faqs/${id}`),
}

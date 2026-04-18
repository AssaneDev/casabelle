import api from './index'
import type { Customer } from '@/types'

export const authApi = {
  login: (data: { email: string; password: string }) =>
    api.post('/auth/login', data).then(r => r.data as { token: string; user: Customer }),

  register: (data: Record<string, unknown>) =>
    api.post('/auth/register', data).then(r => r.data as { token: string; user: Customer }),

  logout: () => api.post('/auth/logout').then(r => r.data),

  me: () => api.get('/auth/me').then(r => r.data as Customer),

  updateProfile: (data: Record<string, unknown>) =>
    api.put('/auth/profile', data).then(r => r.data as Customer),

  changePassword: (data: { current_password: string; password: string; password_confirmation: string }) =>
    api.put('/auth/change-password', data).then(r => r.data),

  forgotPassword: (email: string) =>
    api.post('/auth/forgot-password', { email }).then(r => r.data),

  resetPassword: (data: { token: string; email: string; password: string; password_confirmation: string }) =>
    api.post('/auth/reset-password', data).then(r => r.data),
}

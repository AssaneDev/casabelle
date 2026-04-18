import api from './index'
import type { Banner, Faq } from '@/types'

export const contentApi = {
  getBanners: (placement?: string) =>
    api.get('/banners', placement ? { params: { placement } } : {}).then(r => r.data as Banner[]),

  getPage: (slug: string) =>
    api.get(`/pages/${slug}`).then(r => r.data),

  getFaqs: (category?: string) =>
    api.get('/faqs', category ? { params: { category } } : {}).then(r => r.data as Faq[]),
}

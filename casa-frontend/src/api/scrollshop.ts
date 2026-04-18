import api from './index'
import type { ScrollVideo } from '@/types'

export const scrollshopApi = {
  getFeed: (params?: { cursor?: number; limit?: number }) =>
    api.get('/scroll-shop/feed', { params }).then(r => r.data as { data: ScrollVideo[]; next_cursor: number | null; has_more: boolean }),

  likeVideo: (id: number, sessionId?: string) =>
    api.post(`/scroll-shop/${id}/like`, { session_id: sessionId }).then(r => r.data as { liked: boolean; likes_count: number }),
}

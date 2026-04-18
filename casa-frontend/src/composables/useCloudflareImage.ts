const BASE_URL = import.meta.env.VITE_CF_IMAGES_URL || ''

export function useCloudflareImage() {
  function cfImage(id: string, variant = 'public'): string {
    if (!BASE_URL || !id) return id
    return `${BASE_URL}/${id}/${variant}`
  }

  function cfStreamThumbnail(videoId: string): string {
    return `https://videodelivery.net/${videoId}/thumbnails/thumbnail.jpg`
  }

  return { cfImage, cfStreamThumbnail }
}

export interface ProductImage {
  id: number
  url: string
  alt: string | null
  is_primary: boolean
  position: number
}

export interface Product {
  id: number
  name: string
  slug: string
  price: number
  compare_price: number | null
  is_on_sale: boolean
  discount_percentage: number | null
  stock_quantity: number
  is_in_stock: boolean
  is_new: boolean
  is_featured: boolean
  primary_image: ProductImage | null
  rating_average: number
  review_count: number
  category: { id: number; name: string; slug: string } | null
  brand: { id: number; name: string; slug: string; logo_url?: string | null } | null
  tags?: string[]
  // Detail fields
  description?: string
  short_description?: string
  sku?: string
  weight?: number
  variants?: ProductVariant[]
  images?: ProductImage[]
  reviews?: Review[]
  meta_title?: string
  meta_description?: string
}

export interface ProductVariant {
  id: number
  sku: string
  price: number | null
  effective_price: number
  stock_quantity: number
  is_in_stock: boolean
  attribute_values: { attribute: string; value: string; color_code?: string | null }[]
}

export interface Category {
  id: number
  name: string
  slug: string
  description: string | null
  image_url: string | null
  children?: Category[]
}

export interface Brand {
  id: number
  name: string
  slug: string
  logo_url: string | null
  description: string | null
}

export interface Review {
  id: number
  rating: number
  title: string | null
  content: string | null
  customer_name: string
  created_at: string
}

export interface CartCoupon {
  code: string
  type: 'percentage' | 'fixed'
  value: number
  description: string
}

export interface CartItem {
  id: number
  product: { id: number; name: string; slug: string; primary_image: ProductImage | null } | null
  variant: { id: number; sku: string; attribute_values: { attribute: string; value: string }[] } | null
  quantity: number
  unit_price: number
  total_price: number
}

export interface Cart {
  uuid: string
  items: CartItem[]
  coupon: CartCoupon | null
  subtotal: number
  discount: number
  total: number
  items_count: number
}

export interface Customer {
  id: number
  first_name: string
  last_name: string
  email: string
  phone: string | null
  avatar_url?: string | null
  loyalty_points: number
  newsletter_opt_in: boolean
  is_active: boolean
  last_login_at?: string | null
  created_at: string
}

export interface CustomerAddress {
  id?: number
  label?: string | null
  first_name: string
  last_name: string
  phone: string
  address_line_1: string
  address_line_2?: string | null
  city: string
  state?: string | null
  postal_code?: string | null
  country: string
  is_default?: boolean
}

export interface Order {
  id: number
  reference: string
  status: string
  items: OrderItem[]
  subtotal: number
  discount_amount: number
  shipping_cost: number
  tax_amount: number
  total: number
  currency: string
  shipping_address: Record<string, string>
  billing_address: Record<string, string>
  notes?: string | null
  paid_at?: string | null
  shipped_at?: string | null
  delivered_at?: string | null
  created_at: string
  status_history?: OrderStatusHistory[]
  payment?: { method: string; status: string; paid_at?: string | null }
}

export interface OrderItem {
  id: number
  product_name: string
  product_sku?: string
  quantity: number
  unit_price: number
  total_price: number
  product_image?: string | null
  product_slug?: string
}

export interface OrderStatusHistory {
  status: string
  note: string | null
  created_at: string
}

export interface ScrollVideo {
  id: number
  cloudflare_video_id: string
  title: string
  description: string | null
  likes_count: number
  views_count: number
  thumbnail_url: string | null
  published_at?: string
  products?: {
    id: number
    name: string
    slug: string
    price: number
    primary_image: ProductImage | null
  }[]
}

export interface ShippingRate {
  id: number
  name: string
  price: number
  estimated_days: number
  is_free: boolean
}

export interface Banner {
  id: number
  title: string
  subtitle: string | null
  image_url: string | null
  link_url: string | null
  placement: string
}

export interface Faq {
  id: number
  question: string
  answer: string
  category: string | null
}

export interface PaginatedResponse<T> {
  data: T[]
  meta: {
    current_page: number
    last_page: number
    per_page: number
    total: number
  }
}

export interface Toast {
  id: string
  type: 'success' | 'error' | 'info' | 'warning'
  message: string
  duration?: number
}

export interface FilterState {
  category_slug?: string
  brand_slug?: string
  min_price?: number
  max_price?: number
  in_stock?: boolean
  is_new?: boolean
  sort?: string
  page?: number
}

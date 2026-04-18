import { createRouter, createWebHistory } from 'vue-router'
import { useAdminAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: () => import('@/pages/LoginPage.vue'),
      meta: { guestOnly: true },
    },
    {
      path: '/',
      component: () => import('@/layouts/AdminLayout.vue'),
      meta: { requiresAuth: true },
      children: [
        { path: '', name: 'dashboard', component: () => import('@/pages/DashboardPage.vue') },
        { path: 'produits', name: 'products', component: () => import('@/pages/products/ProductsPage.vue') },
        { path: 'produits/nouveau', name: 'products-create', component: () => import('@/pages/products/ProductFormPage.vue') },
        { path: 'produits/:id/modifier', name: 'products-edit', component: () => import('@/pages/products/ProductFormPage.vue') },
        { path: 'commandes', name: 'orders', component: () => import('@/pages/orders/OrdersPage.vue') },
        { path: 'commandes/:id', name: 'orders-detail', component: () => import('@/pages/orders/OrderDetailPage.vue') },
        { path: 'clients', name: 'customers', component: () => import('@/pages/customers/CustomersPage.vue') },
        { path: 'clients/:id', name: 'customers-detail', component: () => import('@/pages/customers/CustomerDetailPage.vue') },
        { path: 'scroll-shop', name: 'scroll-videos', component: () => import('@/pages/scroll/ScrollVideosPage.vue') },
        { path: 'scroll-shop/nouveau', name: 'scroll-videos-create', component: () => import('@/pages/scroll/ScrollVideoFormPage.vue') },
        { path: 'scroll-shop/:id/modifier', name: 'scroll-videos-edit', component: () => import('@/pages/scroll/ScrollVideoFormPage.vue') },
        { path: 'contenu/bannieres', name: 'banners', component: () => import('@/pages/content/BannersPage.vue') },
        { path: 'contenu/pages', name: 'cms-pages', component: () => import('@/pages/content/CmsPagesPage.vue') },
        { path: 'contenu/faq', name: 'faqs', component: () => import('@/pages/content/FaqsPage.vue') },
      ],
    },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAdminAuthStore()
  if (!auth.user && auth.token) await auth.fetchMe()
  if (to.meta.requiresAuth && !auth.isAuthenticated) return { name: 'login' }
  if (to.meta.guestOnly && auth.isAuthenticated) return { name: 'dashboard' }
})

export default router

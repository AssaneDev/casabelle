import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) return savedPosition
    if (to.hash) return { el: to.hash, behavior: 'smooth' }
    return { top: 0 }
  },
  routes: [
    {
      path: '/',
      component: () => import('@/layouts/DefaultLayout.vue'),
      children: [
        { path: '', name: 'home', component: () => import('@/pages/HomePage.vue') },
        { path: 'catalogue', name: 'catalogue', component: () => import('@/pages/CataloguePage.vue') },
        { path: 'categories/:slug', name: 'category', component: () => import('@/pages/CategoryPage.vue') },
        { path: 'marques', name: 'brands', component: () => import('@/pages/BrandsPage.vue') },
        { path: 'marques/:slug', name: 'brand', component: () => import('@/pages/BrandPage.vue') },
        { path: 'produits/:slug', name: 'product', component: () => import('@/pages/ProductPage.vue') },
        { path: 'panier', name: 'cart', component: () => import('@/pages/CartPage.vue') },
        { path: 'recherche', name: 'search', component: () => import('@/pages/SearchPage.vue') },
        { path: 'scroll-shop', name: 'scrollshop', component: () => import('@/pages/ScrollShopPage.vue') },
        { path: 'pages/:slug', name: 'cms-page', component: () => import('@/pages/CmsPage.vue') },
        { path: 'faq', name: 'faq', component: () => import('@/pages/FaqPage.vue') },
        {
          path: 'mon-compte',
          component: () => import('@/pages/account/AccountLayout.vue'),
          meta: { requiresAuth: true },
          children: [
            { path: '', name: 'account', redirect: { name: 'account-orders' } },
            { path: 'commandes', name: 'account-orders', component: () => import('@/pages/account/AccountOrders.vue') },
            { path: 'commandes/:reference', name: 'account-order-detail', component: () => import('@/pages/account/AccountOrderDetail.vue') },
            { path: 'adresses', name: 'account-addresses', component: () => import('@/pages/account/AccountAddresses.vue') },
            { path: 'liste-de-souhaits', name: 'account-wishlist', component: () => import('@/pages/account/AccountWishlist.vue') },
            { path: 'fidelite', name: 'account-loyalty', component: () => import('@/pages/account/AccountLoyalty.vue') },
            { path: 'profil', name: 'account-profile', component: () => import('@/pages/account/AccountProfile.vue') },
          ],
        },
        { path: 'commande-confirmee', name: 'order-confirmation', component: () => import('@/pages/OrderConfirmationPage.vue') },
      ],
    },
    {
      path: '/auth',
      component: () => import('@/layouts/AuthLayout.vue'),
      meta: { guestOnly: true },
      children: [
        { path: 'connexion', name: 'login', component: () => import('@/pages/auth/LoginPage.vue') },
        { path: 'inscription', name: 'register', component: () => import('@/pages/auth/RegisterPage.vue') },
        { path: 'mot-de-passe-oublie', name: 'forgot-password', component: () => import('@/pages/auth/ForgotPasswordPage.vue') },
        { path: 'reinitialiser-mot-de-passe', name: 'reset-password', component: () => import('@/pages/auth/ResetPasswordPage.vue') },
      ],
    },
    {
      path: '/commander',
      component: () => import('@/layouts/CheckoutLayout.vue'),
      children: [
        { path: '', name: 'checkout', component: () => import('@/pages/CheckoutPage.vue') },
      ],
    },
    { path: '/:pathMatch(.*)*', name: 'not-found', component: () => import('@/pages/NotFoundPage.vue') },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (!auth.customer && auth.token) {
    await auth.fetchMe()
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }

  if (to.meta.guestOnly && auth.isAuthenticated) {
    return { name: 'account' }
  }
})

export default router

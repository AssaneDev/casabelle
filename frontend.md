# TheCasaHome — Frontend Vue.js (E-commerce Beauté)

## Contexte du projet
Tu es un développeur senior Vue.js / frontend expert UI. Tu dois construire le frontend complet d'un e-commerce de produits de beauté "TheCasaHome", inspiré visuellement de curlymood.fr. Architecture découplée : ce frontend consomme l'API Laravel REST du backend. Il deviendra une PWA en fin de projet.

## Design System — Charte graphique OBLIGATOIRE
Design épuré luxe : palette NOIR & BLANC avec accents très ponctuels.

### Couleurs
```css
:root {
  --color-black: #0D0D0D;
  --color-white: #FAFAFA;
  --color-gray-100: #F5F5F5;
  --color-gray-200: #E8E8E8;
  --color-gray-400: #ACACAC;
  --color-gray-600: #6B6B6B;
  --color-gray-800: #2D2D2D;
  --color-accent: #C8A96E;    /* or/doré pour les CTA premium */
  --color-accent-dark: #9E7E4A;
  --color-error: #D94040;
  --color-success: #2E7D5E;
}
```

### Typographie
- Display / headings : `Cormorant Garamond` (serif élégant, Google Fonts)
- Body / UI : `DM Sans` (sans-serif moderne, Google Fonts)
- Code / prix : `DM Mono` (monospace pour les prix, classe)

### Espacements
Base 4px. Variables : `--space-1: 4px` jusqu'à `--space-16: 64px`

### Composants de base
- Boutons : variant `primary` (fond noir, texte blanc), `secondary` (contour noir), `ghost` (texte seul), `accent` (fond doré)
- Inputs : fond blanc, border 1px #E8E8E8, focus border noir, label flottant animé
- Cards : sans shadow par défaut, hover effect léger (translateY -2px + shadow subtile)
- Badges : pill shape, très petits

## Stack technique
- Vue 3 (Composition API + `<script setup>`)
- Vite (bundler)
- Vue Router 4 (navigation)
- Pinia (state management)
- VueUse (composables utilitaires)
- Axios (HTTP client avec intercepteurs)
- Swiper.js (carousels)
- Video.js ou HLS.js (player vidéo Scroll & Shop)
- @vueuse/motion (animations au scroll)
- vue-lazyload ou native Intersection Observer (lazy images)
- vite-plugin-pwa (manifest + Service Worker)
- Tailwind CSS (utility classes) configuré avec la charte ci-dessus
- Headless UI ou Radix Vue (composants accessibles : modal, drawer, dropdown)
- VeeValidate + Zod (validation formulaires)
- vue-star-rating (avis produits)
- nanoid (UUID panier guest)

## Architecture des dossiers
src/
api/               # modules axios (products, cart, auth, orders, scrollshop...)
assets/            # fonts, icons SVG, images statiques
components/
ui/              # design system : Button, Input, Badge, Card, Modal, Drawer, Loader...
layout/          # Header, Footer, MobileNav, Breadcrumb
product/         # ProductCard, ProductGrid, ProductQuickView, ProductGallery, VariantSelector, ReviewCard, ReviewForm
cart/            # CartDrawer, CartItem, CartSummary, CouponInput
scroll/          # ScrollFeed, VideoPlayer, ProductTag, VideoCard
checkout/        # CheckoutSteps, AddressForm, ShippingSelector, PaymentForm, OrderSummary
account/         # AccountSidebar, OrderRow, AddressCard, WishlistItem
marketing/       # PromoBanner, CountdownTimer, NewsletterForm, LoyaltyBadge
search/          # SearchBar, SearchResults, FilterPanel, ActiveFilters, SortDropdown
common/          # Pagination, Skeleton, EmptyState, Toast, Breadcrumb
composables/       # useCart, useAuth, useWishlist, useScrollShop, useFilters, useToast, useCloudflareImage
layouts/           # DefaultLayout, CheckoutLayout, AuthLayout, BlankLayout
pages/             # 1 composant par route
router/            # index.js avec guards auth
stores/            # auth.js, cart.js, wishlist.js, ui.js, scrollshop.js
utils/             # formatPrice, formatDate, truncate, slugify, buildImageUrl
styles/            # global.css, variables.css, typography.css
pwa/               # manifest.json, sw.js config

## Pages à créer (routes)

### Pages publiques
- `/` — **HomePage** : Hero animé, catégories en grid, produits vedettes, section Scroll & Shop aperçu (3 vidéos), bandeau promo, newsletter
- `/catalogue` — **CataloguePage** : grid produits avec sidebar filtres (catégorie, marque, prix, attributs, note), tri, pagination
- `/catalogue/:categorySlug` — **CategoryPage** : comme catalogue mais préfiltrée, header catégorie avec image
- `/produit/:slug` — **ProductPage** : galerie images (principale + miniatures), sélecteur variantes, prix barré/promo, ajouter au panier, onglets (description/ingrédients/avis), produits similaires, section avis avec filtres
- `/marques` — **BrandsPage** : liste marques avec logo
- `/marques/:slug` — **BrandPage** : produits d'une marque
- `/recherche?q=` — **SearchPage** : résultats avec suggestions, filtres, no-results state
- `/scroll` — **ScrollShopPage** : flux full-screen vertical TikTok-style (voir spec détaillée ci-dessous)
- `/panier` — **CartPage** : liste items, coupon, résumé, CTA checkout
- `/auth/connexion` — **LoginPage**
- `/auth/inscription` — **RegisterPage**
- `/auth/mot-de-passe-oublie` — **ForgotPasswordPage**
- `/auth/reinitialiser/:token` — **ResetPasswordPage**
- `/pages/:slug` — **CmsPage** : rendu HTML Markdown de l'API
- `/faq` — **FaqPage** : accordéon

### Pages checkout (layout minimal sans header/footer complet)
- `/checkout` — **CheckoutPage** : stepper 3 étapes : Adresse → Livraison → Paiement
- `/checkout/confirmation/:reference` — **OrderConfirmationPage** : recap commande + confetti animation

### Pages compte (auth requise)
- `/compte` — **AccountDashboardPage** : infos résumées, dernières commandes
- `/compte/commandes` — **AccountOrdersPage** : liste commandes
- `/compte/commandes/:reference` — **AccountOrderDetailPage** : détail + suivi + retour
- `/compte/adresses` — **AccountAddressesPage**
- `/compte/favoris` — **AccountWishlistPage**
- `/compte/fidelite` — **AccountLoyaltyPage** : historique points
- `/compte/profil` — **AccountProfilePage** : modifier infos, changer mdp

## Composants détaillés — Spécifications

### Header (sticky, transparent → opaque au scroll)
- Logo `TheCasaHome` en Cormorant Garamond
- Navigation desktop : Catalogue | Marques | Scroll & Shop | Notre Histoire
- Barre de recherche avec autocomplete (debounce 300ms, min 2 chars)
- Icônes : Search, Wishlist (badge count), Cart (badge count), Account
- Mobile : hamburger → drawer latéral (Headless UI)
- Bandeau promotionnel au-dessus (ticker défilant)

### ProductCard
- Image lazy-load (ratio 4:3), hover → deuxième image (swap)
- Badge conditionnel : NOUVEAU / PROMO / RUPTURE
- Hover : bouton "Ajouter au panier" slide up, icône wishlist
- Prix : si compare_price → prix barré + prix promo en rouge
- Note étoiles condensée (ex: ★ 4.8 · 42 avis)
- Quick view au clic (modal) sur desktop

### ProductPage
- Galerie : image principale grande + thumbnails scrollables (desktop), swiper mobile
- Images Cloudflare : utiliser les variantes d'URL (thumbnail, product, zoom)
- Sticky sidebar sur desktop (prix + CTA reste visible)
- VariantSelector : boutons attributs (taille/couleur), affiche stock ("Plus que 3")
- Quantité sélecteur + "Ajouter au panier" avec animation succès
- Wishlist icône toggle
- Onglets : Description | Ingrédients | Avis (count) | Comment utiliser
- Section avis : note globale avec barres de distribution, liste avis avec pagination, formulaire soumettre avis (auth requise + commande vérifiée)
- "Livraison offerte dès X€" indicator
- Schema.org JSON-LD (Product, AggregateRating)

### CartDrawer (slide-in depuis la droite)
- Liste items avec image, nom, variante, prix, quantité +/-, supprimer
- Champ coupon avec feedback visuel
- Récapitulatif : sous-total, réduction, livraison ("calculée au checkout"), total
- Points fidélité gagnables (si connecté)
- CTA : "Continuer mes achats" + "Commander → "
- Upsell : "Ajoutez encore X€ pour la livraison gratuite" (barre de progression)

### 🎬 ScrollShop — Spécifications complètes
C'est la feature différenciante. Page full-viewport, flux vertical de vidéos Cloudflare Stream.

**Layout :**
- Viewport : 100vh, overflow hidden
- Vidéo : plein écran (object-fit: cover), autoplay muted, loop
- Navigation : scroll vertical (wheel/touch swipe) → transition snap entre vidéos
- Cursor pagination : charge les 5 vidéos suivantes au passage de la vidéo n-2

**Overlays sur la vidéo :**
- Bas gauche : titre + description courte (dégradé sombre)
- Bas droite : actions verticales (Like avec compteur animé, Share, Voir produits)
- Quand "Voir produits" cliqué → slide-up panel avec les produits tagués (image, nom, prix, "Ajouter au panier" direct)
- Tags produits sur vidéo : points pulsants aux coordonnées x/y stockées en DB, clic → mini-popover produit
- Bouton mute/unmute (coin haut gauche)
- Indicateur de progression de la vidéo (barre fine en haut)

**Comportement mobile :**
- Swipe up/down natif (touch events)
- Tap centre : pause/play
- Double-tap droit : like (animation cœur qui monte)

**Performance :**
- Preload vidéo suivante en arrière-plan
- Ne garder en mémoire que 3 vidéos max (destroy les autres VideoPlayer)
- Intersection Observer pour démarrer/arrêter les vidéos

### CheckoutPage (stepper)
**Étape 1 - Adresse**
- Si connecté : liste adresses sauvegardées + "Nouvelle adresse"
- Si invité : formulaire complet avec option "Créer un compte"
- Adresse facturation = livraison par défaut, toggle pour différencier

**Étape 2 - Livraison**
- Affiche les options de livraison calculées (depuis API avec pays + poids)
- Radio buttons avec logo transporteur, délai, prix
- Option point relais si disponible

**Étape 3 - Paiement**
- Stripe Elements (Card Element) intégré
- Option PayPal (redirect)
- Récapitulatif commande en sidebar
- Checkbox CGV
- Bouton "Payer X€" avec état loading/succès/erreur

### Stores Pinia

**authStore**
- State : user, token, isAuthenticated
- Actions : login, register, logout, fetchProfile, updateProfile
- Persistance : token dans localStorage

**cartStore**
- State : cart (uuid, items, totals, coupon), isLoading, isDrawerOpen
- Actions : fetchCart, addItem, updateItem, removeItem, applyCoupon, removeCoupon, mergeAfterLogin
- UUID panier créé avec nanoid, stocké localStorage
- Computed : itemCount, subtotal, discount, total, freeShippingProgress

**wishlistStore**
- State : items (productIds)
- Actions : toggle, fetchWishlist (si auth), syncAfterLogin

**scrollShopStore**
- State : videos[], currentIndex, isLoading, hasMore, cursor
- Actions : fetchNextBatch, likeVideo, setCurrentIndex

**uiStore**
- State : toast[], isCartOpen, isSearchOpen, isMobileMenuOpen
- Actions : addToast, removeToast, openCart, closeCart

## Composables

### useCart
Encapsule cartStore + appels API. Expose : addToCart(productId, variantId, qty), showCartDrawer(), cartCount.

### useCloudflareImage
```js
// Génère l'URL de variante Cloudflare Images
function cfImage(imageId, variant = 'product') {
  return `${CLOUDFLARE_DELIVERY_URL}/${imageId}/${variant}`
}
// Variants à configurer côté CF : thumbnail(150x150), product(600x600), zoom(1200x1200)
```

### useInfiniteScroll
Intersection Observer sur le dernier élément pour charger la page suivante.

### useScrollShop
Gestion du feed vidéo : wheel events, touch events, keyboard arrows, transition entre vidéos.

### useFilters (CataloguePage)
Synchronise les filtres avec l'URL (query params) pour partageabilité et retour arrière navigateur.

## Configuration API (src/api/)
Axios instance avec :
- baseURL depuis env (`VITE_API_URL`)
- intercepteur request : injecte Bearer token si présent
- intercepteur response : gère 401 (logout + redirect login), 422 (validation errors), 500 (toast erreur générique)
- Retry automatique sur 503 (maintenance mode)

Modules API :
- `products.js` : getList(params), getBySlug(slug), getRelated(id), getReviews(id, params), submitReview(data)
- `categories.js` : getTree(), getBySlug(slug, params)
- `cart.js` : get(uuid), addItem(uuid, data), updateItem(uuid, itemId, data), removeItem(uuid, itemId), applyCoupon(uuid, code), removeCoupon(uuid)
- `checkout.js` : createOrder(data), createPaymentIntent(orderId), confirmPayment(orderId, data)
- `auth.js` : login, register, logout, me, updateProfile, forgotPassword, resetPassword
- `orders.js` : getList(params), getByReference(ref), cancel(id), createReturn(id, data)
- `scrollshop.js` : getFeed(cursor), likeVideo(id)
- `wishlist.js` : get(), toggle(productId, variantId)
- `search.js` : search(query, params)
- `content.js` : getBanners(position), getPage(slug), getFaqs()

## PWA Configuration (vite-plugin-pwa)
- `name`: "TheCasaHome"
- `short_name`: "CasaHome"
- `theme_color`: "#0D0D0D"
- `background_color`: "#FAFAFA"
- `display`: "standalone"
- `icons` : 192x192, 512x512, maskable
- Service Worker : stratégie `NetworkFirst` pour l'API, `CacheFirst` pour les assets Cloudflare
- Offline page : affichage élégant si aucun cache disponible
- Install prompt : banner discret "Installer l'app" (ne pas utiliser le prompt natif brut)
- Push notifications : infrastructure prête (subscribe/unsubscribe)

## SEO
- `vue-router` meta tags (title, description) par route
- Composable `useSeo(title, description, image)` qui update les balises dynamiquement
- `<link rel="canonical">` sur toutes les pages
- Structured Data JSON-LD sur ProductPage et HomePage
- Sitemap généré par le backend Laravel (route /sitemap.xml)
- Open Graph et Twitter Card tags

## Accessibilité
- Focus visible sur tous les éléments interactifs
- ARIA labels sur les icônes sans texte
- Navigation clavier dans le CartDrawer, les modals, les dropdowns
- Contraste WCAG AA minimum sur tous les textes
- `prefers-reduced-motion` respecté (désactiver animations Scroll & Shop)

## Animations & micro-interactions
- Header : fond transparent → blanc avec `backdrop-filter: blur` au scroll (IntersectionObserver)
- ProductCard : hover translateY(-2px) + box-shadow
- CartDrawer : slide-in depuis droite (CSS transform transition 300ms)
- Ajout au panier : animation "pulse" sur icône panier + toast succès
- Scroll & Shop : transition entre vidéos (opacity + scale) 400ms ease
- Like vidéo : animation cœur flottant vers le haut (keyframes)
- Checkout stepper : progress bar animée
- Page transitions : `<Transition>` fade entre routes (100ms)
- Skeleton loading : placeholders animés pendant les fetches (shimmer effect)

## Variables d'environnement (.env)
VITE_API_URL=http://localhost:8000/api/v1
VITE_CLOUDFLARE_DELIVERY_URL=https://imagedelivery.net/ACCOUNT_HASH
VITE_STRIPE_PUBLISHABLE_KEY=pk_test_...
VITE_PAYPAL_CLIENT_ID=...
VITE_GTM_ID=GTM-XXXXX
VITE_APP_URL=https://thecasahome.fr
## Instructions de génération

1. Commence par le **design system** : crée tous les composants `ui/` (Button, Input, Badge, Modal, Drawer, Skeleton, Toast, Loader) avec les props complètes
2. Génère les **layouts** (DefaultLayout avec Header + Footer, CheckoutLayout, AuthLayout)
3. Génère les **stores Pinia** complets
4. Génère les **modules API**
5. Génère les **composables**
6. Génère les **pages** dans cet ordre : HomePage → CataloguePage → ProductPage → CartPage → CheckoutPage → OrderConfirmation → Pages compte → ScrollShopPage → Pages auth
7. Configure la **PWA** en dernier
8. Génère le **README** avec instructions d'installation et de déploiement

**Règles de code :**
- Toujours `<script setup lang="ts">` avec TypeScript strict
- Props définies avec `defineProps<{}>()` typées
- Émits définis avec `defineEmits<{}>()` typées
- Pas de `any`, pas d'`@ts-ignore`
- Commentaires JSDoc sur les composables et fonctions utilitaires
- Nommage : PascalCase composants, camelCase fonctions, kebab-case CSS classes
- Tailwind : pas de classes utilitaires dans le JS, uniquement dans le template
- Images Cloudflare : toujours passer par `useCloudflareImage`, jamais d'URL brute

Génère du code complet, pas de placeholder `// TODO` non résolu. Chaque composant doit être fonctionnel et connecté à l'API.
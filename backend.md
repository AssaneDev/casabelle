# TheCasaHome — Backend Laravel API (E-commerce Beauté)

## Contexte du projet
Tu es un développeur senior Laravel. Tu dois construire le backend complet d'un e-commerce de produits de beauté appelé "TheCasaHome", inspiré de curlymood.fr (prestashop). Architecture découplée : ce backend est une API REST pure consommée par un frontend Vue.js séparé. Il inclut aussi un système unique "Scroll & Shop" (flux vertical de vidéos TikTok-style avec achat intégré).

## Stack technique
- Laravel 11
- MySQL 8
- Laravel Sanctum (authentification SPA/token)
- Laravel Queues avec Redis (jobs asynchrones)
- Cloudflare Images API (upload et serving des médias)
- Stripe + PayPal (paiements)
- Mailgun (emails transactionnels)
- Filament v3 (panel administration)
- Spatie Laravel-permission (rôles & permissions)
- Laravel Scout + Meilisearch (recherche full-text)
- Laravel Telescope (debug, staging uniquement)
- Laravel Horizon (monitoring queues)
- PHPUnit + Pest (tests)

## Architecture des dossiers
Respecte une architecture modulaire Domain-Driven :
app/
Modules/
Catalog/        (produits, catégories, variantes, attributs)
Orders/         (panier, commandes, retours)
Payments/       (stripe, paypal, webhooks)
Customers/      (comptes, adresses, wishlist, fidélité)
Marketing/      (promotions, codes promo, newsletter)
Content/        (pages CMS, bannières, avis)
ScrollShop/     (vidéos, tags produit sur vidéos)
Shipping/       (transporteurs, calcul frais de port)
Admin/          (Filament resources)
Http/
Controllers/Api/v1/
Middleware/
Requests/
Resources/
Services/
Jobs/
Events/
Listeners/
Notifications/
database/
migrations/
seeders/
factories/
routes/
api.php
admin.php
tests/
Feature/
Unit/
## Base de données — Tables à créer (migrations complètes)

### Module Catalog
- `categories` : id, parent_id(nullable), name, slug, description, image_path(cloudflare), meta_title, meta_description, is_active, position, timestamps
- `brands` : id, name, slug, logo_path, description, is_active, timestamps
- `products` : id, category_id(FK), brand_id(FK nullable), name, slug, description, short_description, sku, barcode(EAN13), price, compare_price(nullable, prix barré), cost_price, tax_rate(default 20%), stock_quantity, low_stock_threshold, is_active, is_featured, is_new, meta_title, meta_description, weight, timestamps
- `product_attributes` : id, name (ex: "Contenance", "Couleur"), type(select/color/size)
- `product_attribute_values` : id, attribute_id, value, color_hex(nullable)
- `product_variants` : id, product_id, sku, price(nullable override), stock_quantity, is_active
- `product_variant_attribute_values` : id, variant_id, attribute_value_id
- `product_images` : id, product_id, variant_id(nullable), cloudflare_image_id, url, alt, position, is_primary
- `product_tags` : id, name, slug
- `product_tag_pivot` : product_id, tag_id
- `product_reviews` : id, product_id, customer_id, order_id, rating(1-5), title, body, is_approved, helpful_count, timestamps

### Module ScrollShop
- `scroll_videos` : id, cloudflare_video_id, cloudflare_thumbnail_id, title, description, is_active, position, views_count, likes_count, created_by(admin_user_id), published_at, timestamps
- `scroll_video_products` : id, video_id, product_id, variant_id(nullable), x_position(float 0-100), y_position(float 0-100) — coordonnées du tag sur la vidéo
- `scroll_video_likes` : id, video_id, customer_id, ip_address, timestamps

### Module Customers
- `customers` : id, first_name, last_name, email(unique), phone, password, email_verified_at, birth_date, gender(m/f/other nullable), newsletter_opt_in, loyalty_points, is_active, last_login_at, timestamps
- `customer_addresses` : id, customer_id, type(billing/shipping), first_name, last_name, company(nullable), address_line1, address_line2, city, zip_code, country_code(ISO), phone, is_default, timestamps
- `wishlists` : id, customer_id, product_id, variant_id(nullable), timestamps

### Module Orders
- `carts` : id, uuid, customer_id(nullable), session_id(nullable), coupon_id(nullable), timestamps
- `cart_items` : id, cart_id, product_id, variant_id(nullable), quantity, unit_price, timestamps
- `orders` : id, reference(unique,ex:TCH-2024-00001), customer_id, billing_address_id, shipping_address_id, status(pending/confirmed/processing/shipped/delivered/cancelled/refunded), payment_status(pending/paid/failed/refunded), payment_method(stripe/paypal), payment_intent_id(nullable), subtotal, discount_amount, shipping_cost, tax_amount, total, notes(nullable), tracking_number(nullable), carrier(nullable), shipped_at(nullable), delivered_at(nullable), timestamps
- `order_items` : id, order_id, product_id, variant_id(nullable), product_name, product_sku, variant_label(nullable), quantity, unit_price, tax_rate, total_price, timestamps
- `order_status_history` : id, order_id, status, comment(nullable), created_by(nullable), timestamps
- `returns` : id, order_id, reason, status(requested/approved/received/refunded), refund_amount(nullable), timestamps
- `return_items` : id, return_id, order_item_id, quantity, reason

### Module Payments
- `payments` : id, order_id, provider(stripe/paypal), provider_transaction_id, amount, currency(EUR), status(pending/completed/failed/refunded), metadata(json), timestamps
- `refunds` : id, payment_id, amount, reason, provider_refund_id, timestamps

### Module Marketing
- `coupons` : id, code(unique), type(percentage/fixed/free_shipping), value, min_order_amount(nullable), max_uses(nullable), uses_count, customer_id(nullable, pour coupon nominatif), starts_at, expires_at, is_active, timestamps
- `coupon_products` : coupon_id, product_id (restriction par produit)
- `promotions` : id, name, type(flash_sale/buy_x_get_y/bundle), conditions(json), rewards(json), is_active, starts_at, expires_at, timestamps
- `newsletter_subscribers` : id, email, first_name, status(subscribed/unsubscribed), token, subscribed_at, timestamps
- `loyalty_transactions` : id, customer_id, order_id(nullable), points, type(earn/spend/expire/admin), description, timestamps

### Module Content
- `cms_pages` : id, title, slug, content(longtext), meta_title, meta_description, is_active, timestamps
- `banners` : id, title, subtitle, cta_text, cta_url, image_cloudflare_id, position(hero/secondary/popup), is_active, starts_at, expires_at, timestamps
- `faqs` : id, question, answer, category, position, is_active, timestamps

### Module Shipping
- `shipping_zones` : id, name, countries(json array of ISO codes)
- `shipping_rates` : id, zone_id, name, carrier, min_weight, max_weight, min_price, price, is_free_above(nullable), estimated_days

## API REST — Routes à implémenter (routes/api.php)

### Publiques (sans auth)
GET    /api/v1/products                    # liste avec filtres, tri, pagination
GET    /api/v1/products/{slug}             # détail produit avec variantes, images, avis
GET    /api/v1/products/{id}/related       # produits similaires
GET    /api/v1/categories                  # arbre catégories
GET    /api/v1/categories/{slug}/products  # produits d'une catégorie
GET    /api/v1/brands                      # liste marques
GET    /api/v1/brands/{slug}/products      # produits d'une marque
GET    /api/v1/search?q=                   # recherche full-text Scout/Meilisearch
GET    /api/v1/banners                     # bannières actives par position
GET    /api/v1/scroll-videos               # flux paginated (cursor pagination)
GET    /api/v1/scroll-videos/{id}          # détail vidéo + produits tagués
POST   /api/v1/scroll-videos/{id}/like    # like anonyme (par IP si non connecté)
GET    /api/v1/cms-pages/{slug}            # page CMS
GET    /api/v1/faqs                        # FAQ
GET    /api/v1/shipping/rates              # calcul frais de port (body: country, weight, total)
POST   /api/v1/cart                        # créer/récupérer cart (uuid en session)
GET    /api/v1/cart/{uuid}                 # contenu panier
POST   /api/v1/cart/{uuid}/items          # ajouter item
PUT    /api/v1/cart/{uuid}/items/{id}     # modifier quantité
DELETE /api/v1/cart/{uuid}/items/{id}     # supprimer item
POST   /api/v1/cart/{uuid}/coupon         # appliquer coupon
DELETE /api/v1/cart/{uuid}/coupon         # retirer coupon
POST   /api/v1/auth/register
POST   /api/v1/auth/login
POST   /api/v1/auth/forgot-password
POST   /api/v1/auth/reset-password
POST   /api/v1/newsletter/subscribe
### Authentifiées (Sanctum)
POST   /api/v1/auth/logout
GET    /api/v1/auth/me
PUT    /api/v1/auth/profile
PUT    /api/v1/auth/change-password
GET    /api/v1/addresses
POST   /api/v1/addresses
PUT    /api/v1/addresses/{id}
DELETE /api/v1/addresses/{id}
GET    /api/v1/wishlist
POST   /api/v1/wishlist
DELETE /api/v1/wishlist/{id}
POST   /api/v1/checkout                    # valider commande depuis cart
POST   /api/v1/checkout/payment-intent    # Stripe PaymentIntent
POST   /api/v1/checkout/confirm           # confirmer après 3DS
GET    /api/v1/orders
GET    /api/v1/orders/{reference}
POST   /api/v1/orders/{id}/cancel
POST   /api/v1/orders/{id}/return
GET    /api/v1/reviews/mine
POST   /api/v1/reviews                     # soumettre avis (nécessite order_id)
GET    /api/v1/loyalty/history
POST   /api/v1/scroll-videos/{id}/like   # like authentifié

### Webhooks (sans auth Sanctum, signature vérifiée)
POST   /api/webhooks/stripe
POST   /api/webhooks/paypal
## Services à implémenter

### CartService
- `getOrCreateCart(uuid, customerId)` : récupère ou crée le panier
- `addItem(cart, productId, variantId, quantity)` : ajoute avec vérification stock
- `updateItem(cartItem, quantity)` : modifie quantité
- `removeItem(cartItem)`
- `applyCoupon(cart, code)` : valide et applique coupon (type, valeur, conditions)
- `calculateTotals(cart)` : sous-total, remise, TVA, frais port, total
- `mergeGuestCart(guestUuid, customerId)` : fusionne panier invité après login

### CheckoutService
- `createOrderFromCart(cart, addressData, shippingRateId)` : crée la commande, déduit stock
- `createStripePaymentIntent(order)` : retourne client_secret
- `confirmPayment(order, paymentIntentId)` : confirme paiement, change statut
- `handleStripeWebhook(payload, signature)` : traite events Stripe

### ProductSearchService (Scout)
- `search(query, filters)` : recherche avec facettes (catégorie, marque, prix min/max, attributs, note)

### CloudflareMediaService
- `uploadImage(file, folder)` : upload vers Cloudflare Images, retourne image_id + url
- `uploadVideo(file)` : upload vers Cloudflare Stream
- `deleteImage(cloudflareImageId)`
- `getVideoStatus(videoId)` : vérifie l'encodage Cloudflare Stream
- `generateVariantUrl(imageId, variant)` : URL de variante (thumbnail, product, zoom)

### LoyaltyService
- `earnPoints(order)` : calcule et attribue points (1 point par euro)
- `spendPoints(cart, points)` : applique remise via points
- `getBalance(customer)`

### NotificationService
Notifications Laravel pour : confirmation commande, expédition, retour accepté, compte créé, réinitialisation mot de passe, stock faible (admin), nouvelle commande (admin)

## Jobs asynchrones
- `ProcessOrderConfirmation` : email + SMS confirmation + mise à jour loyalty
- `SendShippingNotification` : email suivi colis
- `UpdateProductStock` : synchronise stock après commande
- `CleanExpiredCarts` : purge carts inactifs > 30 jours (scheduled daily)
- `GenerateMonthlyReport` : rapport ventes mensuel (scheduled monthly)
- `IndexProductsToSearch` : réindexation Meilisearch (on-demand)
- `ProcessVideoEncoding` : poll Cloudflare Stream pour vérifier encodage

## API Resources (transformers)
Crée des Resource classes complètes pour :
- `ProductResource` / `ProductCollection` (avec images, variantes, avis condensés)
- `ProductVariantResource`
- `CategoryResource` (avec enfants imbriqués si `include=children`)
- `CartResource` (avec items, totaux, coupon)
- `OrderResource` / `OrderCollection`
- `CustomerResource`
- `ScrollVideoResource` (avec produits tagués + coordonnées)
- `ReviewResource`

## Panel Admin Filament v3
Génère les Resources Filament pour :
- `ProductResource` : liste, création, édition (avec repeater pour variantes, images uploadables vers Cloudflare)
- `CategoryResource` : liste arbre (parent/enfants)
- `OrderResource` : liste avec filtres statut, actions (changer statut, ajouter tracking, remboursement)
- `CustomerResource` : liste, détail avec historique commandes
- `CouponResource` : CRUD complet
- `ScrollVideoResource` : upload vidéo, tag produits sur vidéo (champ JSON coordonnées)
- `BannerResource`
- `ReviewResource` : modération (approuver/rejeter)

Widgets dashboard Filament :
- Chiffre d'affaires jour/semaine/mois (StatsOverviewWidget)
- Nouvelles commandes (TableWidget)
- Stock faible (TableWidget)
- Top produits vendus (ChartWidget)

## Sécurité & Performances
- Rate limiting sur les routes auth (5/min), API (60/min)
- Validation stricte sur tous les FormRequest
- Politique CORS configurée pour le domaine Vue.js uniquement
- Eager loading systématique pour éviter N+1 (vérifier avec Telescope)
- Cache Redis sur : liste catégories (1h), produits populaires (30min), bannières (1h)
- Invalidation cache sur save/update des models concernés (Observer)
- Index MySQL sur : products.slug, products.category_id, orders.customer_id, orders.status, orders.reference
- Logs Cloudwatch ou Papertrail en production

## Tests
Génère des tests Feature pour :
- `AuthTest` : register, login, logout, forgot-password
- `ProductTest` : liste, filtres, détail, recherche
- `CartTest` : add, update, remove, apply coupon, calculate totals
- `CheckoutTest` : create order, stripe payment intent, webhook confirmation
- `OrderTest` : list, detail, cancel, return
- `ScrollShopTest` : flux vidéos, like, produits tagués

## Configuration .env à documenter
Documente toutes les variables d'environnement nécessaires :
APP_*, DB_*, REDIS_*, STRIPE_KEY, STRIPE_SECRET, STRIPE_WEBHOOK_SECRET, PAYPAL_CLIENT_ID, PAYPAL_SECRET, CLOUDFLARE_ACCOUNT_ID, CLOUDFLARE_API_TOKEN, CLOUDFLARE_IMAGES_DELIVERY_URL, CLOUDFLARE_STREAM_TOKEN, MAILGUN_DOMAIN, MAILGUN_SECRET, MEILISEARCH_HOST, MEILISEARCH_KEY, FRONTEND_URL (CORS)

## Instructions d'exécution
1. Génère d'abord toutes les migrations dans l'ordre (respect FK)
2. Génère les Models avec fillable, casts, relations, scopes
3. Génère les Controllers API avec injection de FormRequest + Resource
4. Génère les Services
5. Génère les Jobs
6. Génère les Resources Filament
7. Génère les tests
8. Génère le README avec les instructions d'installation complètes

Priorité absolue : le code doit être propre, typé PHP 8.2, commenté, et respecter les conventions Laravel. Pas de code mort, pas de TODO non résolu.
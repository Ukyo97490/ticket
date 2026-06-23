# Ticketly — Billetterie virtuelle

Site de vente de billets virtuels pour événements, construit avec **Laravel 13**, **Tailwind CSS v4** et **Stripe**.

---

## Stack technique

| Couche | Technologie |
|--------|-------------|
| Backend | PHP 8.3 · Laravel 13.8 |
| Frontend | Tailwind CSS v4 · Vite |
| Base de données | MySQL (via WAMP) |
| Paiement | Stripe Checkout |

---

## Architecture

```
app/
├── Http/Controllers/
│   ├── EventController.php      # Liste et détail des événements
│   ├── CheckoutController.php   # Création session Stripe, success, cancel
│   ├── TicketController.php     # Affichage d'un billet par code
│   └── WebhookController.php    # Endpoint webhook Stripe
├── Models/
│   ├── Event.php                # Événement (titre, date, prix, places)
│   ├── Order.php                # Commande (statut, Stripe session, fulfillment)
│   └── Ticket.php               # Billet avec code unique
database/
├── migrations/
│   ├── ...create_events_table   # events : slug, date, price_cents, seats
│   ├── ...create_orders_table   # orders : stripe_session_id, status
│   └── ...create_tickets_table  # tickets : code unique
├── seeders/
│   └── EventSeeder.php          # 4 événements de démo
resources/views/
├── layouts/app.blade.php        # Layout principal avec header/footer
├── events/
│   ├── index.blade.php          # Grille des événements
│   └── show.blade.php           # Page détail + bloc achat
├── checkout/
│   ├── success.blade.php        # Confirmation + liste des billets
│   └── cancel.blade.php         # Page d'annulation
└── tickets/
    └── show.blade.php           # Billet individuel avec code
```

---

## Flux de paiement

```
1. Utilisateur → choisit un événement + quantité
2. POST /checkout/{event} → création d'une Stripe Checkout Session
3. Redirection vers Stripe (page hébergée par Stripe)
4. Stripe → redirection vers /checkout/success?session_id=XXX
5. La page success vérifie le paiement, génère les billets, affiche les codes
6. Webhook /webhook/stripe (fallback fiable si l'utilisateur ferme la fenêtre)
```

---

## Installation

### 1. Prérequis

- PHP 8.3+ (WAMP)
- Composer
- Node.js / npm
- MySQL
- Compte Stripe (clés de test)

### 2. Cloner et installer

```bash
composer install
npm install
npm run build
```

### 3. Base de données

Créer la base MySQL `ticket`, puis :

```bash
php artisan migrate
php artisan db:seed
```

### 4. Configuration Stripe

Récupérez vos clés dans le Dashboard Stripe (dashboard.stripe.com/test/apikeys) et renseignez le fichier `.env` :

```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

Pour les webhooks en local, utilisez la Stripe CLI :

```bash
stripe listen --forward-to http://localhost/ticket/public/webhook/stripe
```

### 5. Lancer le serveur

```bash
# Via artisan
php artisan serve

# Ou directement via WAMP
# http://localhost/ticket/public
```

---

## Routes

| Méthode | URL | Description |
|---------|-----|-------------|
| `GET` | `/` | Liste des événements |
| `GET` | `/events/{slug}` | Détail d'un événement |
| `POST` | `/checkout/{event}` | Crée une session Stripe Checkout |
| `GET` | `/checkout/success` | Page de confirmation post-paiement |
| `GET` | `/checkout/cancel/{slug}` | Page d'annulation |
| `GET` | `/tickets/{code}` | Affichage d'un billet |
| `POST` | `/webhook/stripe` | Webhook Stripe (CSRF exempt) |

---

## Modèles de données

### `events`
| Colonne | Type | Description |
|---------|------|-------------|
| `title` | string | Nom de l'événement |
| `slug` | string (unique) | URL-friendly identifier |
| `description` | text | Description longue |
| `venue` | string | Lieu |
| `date` | datetime | Date et heure |
| `price_cents` | int | Prix en centimes (ex: 2500 = 25,00 €) |
| `total_seats` | int | Capacité totale |
| `available_seats` | int | Places restantes |
| `is_active` | boolean | Événement visible ou non |

### `orders`
| Colonne | Type | Description |
|---------|------|-------------|
| `event_id` | FK | Événement concerné |
| `customer_name` | string | Nom (récupéré de Stripe) |
| `customer_email` | string | Email (récupéré de Stripe) |
| `quantity` | int | Nombre de billets |
| `total_cents` | int | Montant total en centimes |
| `stripe_session_id` | string | ID de la Checkout Session Stripe |
| `stripe_payment_intent_id` | string | ID du PaymentIntent Stripe |
| `status` | enum | `pending` / `paid` / `cancelled` |

### `tickets`
| Colonne | Type | Description |
|---------|------|-------------|
| `order_id` | FK | Commande parente |
| `event_id` | FK | Événement |
| `code` | string (unique) | Code billet alphanumérique (12 chars) |

---

## Carte de crédit de test Stripe

| Champ | Valeur |
|-------|--------|
| Numéro | `4242 4242 4242 4242` |
| Date | N'importe quelle date future |
| CVC | N'importe quel 3 chiffres |

---

## Checklist de ce qui a été fait

- [x] Modèles `Event`, `Order`, `Ticket` avec relations Eloquent
- [x] Migrations MySQL (events, orders, tickets)
- [x] Seeder avec 4 événements de démo (images Unsplash)
- [x] Intégration Stripe Checkout (redirect vers page hébergée Stripe)
- [x] Génération automatique de billets avec code unique post-paiement
- [x] Webhook Stripe pour fiabiliser la confirmation de paiement
- [x] Design minimal Tailwind v4 (palette zinc, responsive)
- [x] Pages : liste événements, détail, success, cancel, billet individuel
- [x] Décrémentation des places disponibles à la confirmation du paiement
- [x] Gestion des événements complets (sold out)
- [x] CSRF exempt sur le webhook Stripe
- [x] `Schema::defaultStringLength(191)` pour compatibilité MySQL < 8

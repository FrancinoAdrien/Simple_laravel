# 📦 Gestion de Caisse — Documentation API

> Backend Laravel 12 · Sanctum · MySQL  
> Prêt à consommer par un chatbot ou tout client HTTP externe.

---

## Table des matières

1. [Structure des dossiers](#structure-des-dossiers)
2. [Architecture](#architecture)
3. [Installation & démarrage](#installation--démarrage)
4. [Authentification](#authentification)
5. [Endpoints — Produits](#endpoints--produits)
6. [Endpoints — Ventes](#endpoints--ventes)
7. [Endpoints — IA / Chatbot](#endpoints--ia--chatbot)
8. [Codes d'erreur](#codes-derreur)

---

## Structure des dossiers

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── AuthController.php       # Login / Logout / Me
│   │       ├── ProductController.php    # CRUD Produits
│   │       ├── SaleController.php       # Ventes
│   │       └── AiController.php        # Rapports IA
│   ├── Requests/
│   │   ├── Product/
│   │   │   ├── StoreProductRequest.php
│   │   │   └── UpdateProductRequest.php
│   │   └── Sale/
│   │       └── StoreSaleRequest.php
│   └── Resources/
│       ├── ProductResource.php
│       └── SaleResource.php
├── Models/
│   ├── Product.php
│   └── Sale.php
└── Services/
    ├── ProductService.php               # Logique métier produits
    ├── SaleService.php                  # Logique métier ventes (tx DB)
    └── AiReportService.php              # Agrégations pour IA

database/
├── migrations/
│   ├── ..._create_products_table.php
│   └── ..._create_sales_table.php
└── seeders/
    ├── UserSeeder.php
    ├── ProductSeeder.php
    ├── SaleSeeder.php
    └── DatabaseSeeder.php

routes/
└── api.php
```

---

## Architecture

### Principes appliqués (SOLID)

| Principe | Application |
|----------|-------------|
| **S** — Single Responsibility | Chaque classe a un rôle unique : Controller → orchestration, Service → logique métier, FormRequest → validation |
| **O** — Open/Closed | Services injectés par interface (extensibles sans modifier les controllers) |
| **L** — Liskov | Les Resources étendent `JsonResource` sans en altérer le contrat |
| **I** — Interface Segregation | Form Requests séparés par action (Store ≠ Update) |
| **D** — Dependency Inversion | Controllers dépendent de Services injectés via le constructeur |

### Flux d'une requête

```
Client HTTP
    │
    ▼
routes/api.php  (middleware auth:sanctum)
    │
    ▼
FormRequest      (validation automatique → 422 si invalide)
    │
    ▼
Controller       (léger : reçoit, délègue, retourne)
    │
    ▼
Service          (logique métier, transactions DB)
    │
    ▼
Model / DB
    │
    ▼
JsonResource     (transformation JSON contrôlée)
    │
    ▼
Réponse JSON
```

---

## Installation & démarrage

```bash
# 1. Dépendances
composer install

# 2. Variables d'environnement
cp .env.example .env
php artisan key:generate

# 3. Base de données (éditer .env : DB_DATABASE, DB_USERNAME, DB_PASSWORD)
php artisan migrate:fresh --seed

# 4. Lancer le serveur
php artisan serve --port=8001
```

Le seeder affichera dans le terminal :
```
Email    : admin@caisse.local
Password : password
Token    : 1|xxxxxxxxxxxxxxxxxx   ← utilisez ce token directement
```

---

## Authentification

Toutes les routes (sauf `/api/login`) sont protégées par **Laravel Sanctum**.

Ajoutez ce header à chaque requête :
```
Authorization: Bearer {votre_token}
Accept: application/json
```

---

### `POST /api/login`

Obtenir un token d'accès.

**Corps de la requête :**
```json
{
  "email": "admin@caisse.local",
  "password": "password"
}
```

**Réponse 200 :**
```json
{
  "token": "1|abc123...",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Administrateur Caisse",
    "email": "admin@caisse.local"
  }
}
```

---

### `POST /api/logout`

Révoquer le token courant.

**Réponse 200 :**
```json
{ "message": "Déconnexion réussie." }
```

---

### `GET /api/me`

Informations de l'utilisateur authentifié.

**Réponse 200 :**
```json
{ "id": 1, "name": "Administrateur Caisse", "email": "admin@caisse.local" }
```

---

## Endpoints — Produits

### `GET /api/products`

Liste paginée des produits (20 par page).

**Réponse 200 :**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Coca Cola 33cl",
      "price": 500.0,
      "stock_quantity": 150,
      "created_at": "2026-06-04T10:00:00+00:00",
      "updated_at": "2026-06-04T10:00:00+00:00"
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
  "meta": { "current_page": 1, "last_page": 1, "per_page": 20, "total": 20 }
}
```

---

### `GET /api/products/{id}`

Détail d'un produit.

**Réponse 200 :**
```json
{
  "data": {
    "id": 1,
    "name": "Coca Cola 33cl",
    "price": 500.0,
    "stock_quantity": 150,
    "created_at": "2026-06-04T10:00:00+00:00",
    "updated_at": "2026-06-04T10:00:00+00:00"
  }
}
```

**Réponse 404 :**
```json
{ "message": "No query results for model [App\\Models\\Product] 99" }
```

---

### `POST /api/products`

Créer un produit.

**Corps :**
```json
{
  "name": "Pepsi 33cl",
  "price": 450,
  "stock_quantity": 100
}
```

**Réponse 201 :**
```json
{
  "data": {
    "id": 21,
    "name": "Pepsi 33cl",
    "price": 450.0,
    "stock_quantity": 100,
    "created_at": "2026-06-04T14:00:00+00:00",
    "updated_at": "2026-06-04T14:00:00+00:00"
  }
}
```

**Réponse 422 (validation) :**
```json
{
  "message": "Le nom du produit est obligatoire.",
  "errors": {
    "name": ["Le nom du produit est obligatoire."]
  }
}
```

---

### `PUT /api/products/{id}`

Mettre à jour un produit (champs partiels acceptés).

**Corps :**
```json
{ "price": 500, "stock_quantity": 200 }
```

**Réponse 200 :** même format que GET /api/products/{id}

---

### `DELETE /api/products/{id}`

Supprimer un produit.

**Réponse 200 :**
```json
{ "message": "Produit supprimé avec succès." }
```

---

## Endpoints — Ventes

### `GET /api/sales`

Historique des ventes paginé (plus récentes en premier).

**Réponse 200 :**
```json
{
  "data": [
    {
      "id": 1,
      "product": {
        "id": 1,
        "name": "Coca Cola 33cl",
        "price": 500.0,
        "stock_quantity": 148
      },
      "product_id": 1,
      "quantity": 2,
      "unit_price": 500.0,
      "total_price": 1000.0,
      "sold_at": "2026-06-04T13:45:00+00:00",
      "created_at": "2026-06-04T13:45:00+00:00"
    }
  ],
  "links": { ... },
  "meta": { ... }
}
```

---

### `POST /api/sales`

Enregistrer une vente. Le stock est décrémenté automatiquement (transaction atomique).

**Corps :**
```json
{
  "product_id": 1,
  "quantity": 3
}
```

**Réponse 201 :**
```json
{
  "data": {
    "id": 51,
    "product": { "id": 1, "name": "Coca Cola 33cl", "price": 500.0, "stock_quantity": 147 },
    "product_id": 1,
    "quantity": 3,
    "unit_price": 500.0,
    "total_price": 1500.0,
    "sold_at": "2026-06-04T14:05:00+00:00",
    "created_at": "2026-06-04T14:05:00+00:00"
  }
}
```

**Réponse 422 (stock insuffisant) :**
```json
{
  "message": "Stock insuffisant. Disponible : 2, demandé : 5.",
  "errors": {
    "quantity": ["Stock insuffisant. Disponible : 2, demandé : 5."]
  }
}
```

---

## Endpoints — IA / Chatbot

> Ces endpoints sont conçus pour être consommés directement par un chatbot.  
> Paramètres optionnels disponibles en query string.

---

### `GET /api/ai/sales/today`

Statistiques de ventes du jour courant.

**Réponse 200 :**
```json
{
  "sales_count": 15,
  "total_amount": 250000.0
}
```

---

### `GET /api/ai/sales/month`

Statistiques de ventes du mois courant.

**Réponse 200 :**
```json
{
  "sales_count": 320,
  "total_amount": 8500000.0
}
```

---

### `GET /api/ai/top-products`

Produits les plus vendus par quantité totale.

**Paramètre optionnel :** `?limit=5` (défaut : 10)

**Réponse 200 :**
```json
[
  { "name": "Coca Cola 33cl", "quantity_sold": 120 },
  { "name": "Eau Minérale 1.5L", "quantity_sold": 95 },
  { "name": "Pain de Mie 500g", "quantity_sold": 60 }
]
```

---

### `GET /api/ai/low-stock`

Produits dont le stock est inférieur ou égal au seuil.

**Paramètre optionnel :** `?threshold=10` (défaut : 5)

**Réponse 200 :**
```json
[
  { "name": "Sardines en boîte", "stock": 0 },
  { "name": "Sprite 33cl", "stock": 2 },
  { "name": "Eau Minérale 50cl", "stock": 3 }
]
```

---

## Codes d'erreur

| Code | Signification |
|------|---------------|
| 200  | Succès |
| 201  | Ressource créée |
| 401  | Non authentifié (token manquant ou invalide) |
| 404  | Ressource introuvable |
| 422  | Erreur de validation |
| 500  | Erreur serveur |

---

## Exemples cURL

```bash
# 1. Login
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@caisse.local","password":"password"}'

# 2. Lister les produits
curl http://localhost:8000/api/products \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Accept: application/json"

# 3. Créer une vente
curl -X POST http://localhost:8000/api/sales \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"product_id":1,"quantity":2}'

# 4. Rapport IA — aujourd'hui
curl http://localhost:8000/api/ai/sales/today \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Accept: application/json"

# 5. Top 5 produits
curl "http://localhost:8000/api/ai/top-products?limit=5" \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Accept: application/json"

# 6. Stock bas (seuil 10)
curl "http://localhost:8000/api/ai/low-stock?threshold=10" \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Accept: application/json"
```

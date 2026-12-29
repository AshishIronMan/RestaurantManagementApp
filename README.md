
Restaurant Management System
A multi-tenant restaurant management system for small independent restaurants — menu management today, ordering and billing on the roadmap. Built with Laravel, Inertia, Vue 3, and TypeScript.

Status: in active development. Menu categories and items are built; orders, kitchen screen, and payments are next.
Why this exists

Small independent restaurants often still run on paper order sheets and spreadsheets, while enterprise POS systems are priced and built for chains. This project aims at the gap in between: one system where a restaurant manages its menu, takes orders, and tracks sales — simple enough for a small team, structured properly enough to grow.

Features

Built

Menu category management — create, edit, delete, activate/deactivate, sort order
Menu item management — price, availability, taxable flag, category assignment
Live search with pagination on menu pages
Role and permission structure (users, roles, permissions with pivot tables)
Reusable Vue components: modal, search input, form inputs, message/toast
TypeScript interfaces for Inertia page props, including paginated responses
In progress

Multi-tenancy: a restaurants table with restaurant_id on every restaurant-owned table, so many restaurants can run on one system with fully separated data
Roadmap

Tables, orders, and order items (with price/name snapshots so past bills never change when the menu does)
Kitchen screen and order status flow (pending → preparing → ready → served → paid)
Payments, including split bills
Dashboard and sales analytics
Modifiers ("extra cheese +$2"), reservations, customers, shifts
Tech stack

Layer
Technology
Backend
Laravel (PHP), Eloquent ORM
Frontend
Vue 3 + Inertia.js + TypeScript
Database
PostgreSQL
Styling
Tailwind CSS
Dev environment
Docker via Laravel Sail
Cache / queue
Redis
Search
Meilisearch
Mail (dev)
Mailpit
Inertia is used instead of a separate API because this is one product, not a public API: Laravel controllers return Vue pages with props directly, which removes a duplicated API layer, token auth, and parallel routing while keeping a single-page feel.

Architecture

Multi-tenancy

One shared database, with restaurant_id on every table that holds restaurant data, filtered automatically by Eloquent global scopes. This is the standard SaaS approach for small customers: one migration updates every restaurant, hosting stays cheap, and a single large client can be moved to its own database later if a contract ever demands it. The user's restaurant_id (set at login) determines which restaurant's data every query returns — users never choose or type it.

Menu items carry restaurant_id directly, even though it could be reached through their category. That deliberate denormalization keeps the tenancy scope and common queries simple and join-free.

Entity relationships

erDiagram
    RESTAURANTS ||--o{ USERS : "has staff"
    RESTAURANTS ||--o{ MENU_CATEGORIES : "has"
    RESTAURANTS ||--o{ MENU_ITEMS : "has"
    RESTAURANTS ||--o{ TABLES : "has"
    RESTAURANTS ||--o{ ORDERS : "has"
    MENU_CATEGORIES ||--o{ MENU_ITEMS : "groups"
    TABLES ||--o{ ORDERS : "seats"
    USERS ||--o{ ORDERS : "takes"
    ORDERS ||--|{ ORDER_ITEMS : "contains"
    MENU_ITEMS ||--o{ ORDER_ITEMS : "ordered as"
    ORDERS ||--o{ PAYMENTS : "paid by"
    USERS }o--o{ ROLES : "role_user"
    ROLES }o--o{ PERMISSIONS : "permission_role"
Design rules behind the schema:

Every restaurant-owned table carries restaurant_id — no exceptions, so the global scope works everywhere with no special cases.
Order history is snapshotted, never joined live. order_items stores its own copy of item_name and unit_price at order time. Raising a menu price tomorrow must not change yesterday's bill.
Nullable foreign keys mean something. orders.table_id is nullable because takeout orders have no table — not because nulls were allowed by default.
Slugs are unique per restaurant (unique(['restaurant_id', 'slug'])), so two restaurants can both have a "burger".
Getting started

Requirements: Docker Desktop.

cd restaurant-app
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
Then open http://localhost — menu pages live at /menu/categories and /menu/items.

Useful commands:

./vendor/bin/sail artisan migrate   # run migrations
./vendor/bin/sail ps                # container status
./vendor/bin/sail down              # stop everything (do this at end of day)
Project structure

app/
  Http/Controllers/     # Inertia controllers (menu categories, items, ...)
  Models/               # Eloquent models, scopes, relationships
database/
  migrations/           # schema, including restaurants / multi-tenancy
resources/js/
  Pages/                # Inertia pages (Menu/Categories, Menu/Items, ...)
  Components/           # reusable UI: Modal, SearchInput, Message, inputs
  Composables/          # shared logic, e.g. useMessage toast state
  Layouts/              # AppLayout
Author

Built by Ashish Pandey — junior Laravel/Vue developer, and a working restaurant server, which is where the product ideas come from.


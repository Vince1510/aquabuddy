# AquaBuddy

[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-%5E13.17-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-%5E3.4-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-%5E3.4-8BC0D0?logo=alpinedotjs&logoColor=white)](https://alpinejs.dev/)

**Quick Links:**
[Repository](https://github.com/Vince1510/aquabuddy) ·
[GitHub Projects Board](https://github.com/users/ddnator/projects/5) ·
[Live Server](http://145.24.237.244/)

AquaBuddy is a standalone Laravel web application for simulated ocean-conservation fundraising. Supporters can make simulated one-time or recurring monthly donations, unlock marine animals in an animated personal or team ocean, join or create goal-driven communities, publish community updates, print donation receipts, and review pending communities through an admin panel. All payments, bottle-interception metrics, and seeded entities use simulated/synthetic data.

---

## Table of Contents

- [Core Features & Roles](#core-features--roles)
- [Architecture & Tech Stack](#architecture--tech-stack)
- [Database Schema & ERD](#database-schema--erd)
- [Local Installation Guide](#local-installation-guide)
- [Production / VPS Deployment Guide](#production--vps-deployment-guide)
- [Edge Cases, Validation & Security](#edge-cases-validation--security)
- [Development & Git Workflow](#development--git-workflow)

---

## Core Features & Roles

Access is controlled via `users.role` (`tinyInteger`, default `0`) and Laravel's `auth` middleware rather than Laravel Policy classes.

| Role / State | Condition in Code | Capabilities |
| :--- | :--- | :--- |
| **Guest** | Unauthenticated | Browse `/` landing page, `/community` & `/community/search` (reviewed communities only), `/community/{id}`, `/community/{id}/ocean`, `/community/{id}/posts`, `/community/{id}/posts/{postId}`, `/ocean` (empty prompt), and submit **one-time** simulated donations via `/donate` or `/community/{id}/donate`. |
| **Supporter** | Authenticated, `role === 0` | All guest capabilities plus: **monthly** simulated donations, unlocking animals into personal `/profile` & `/ocean`, viewing `/account/history`, printing single receipts (`/receipt/{id}`) and yearly overviews (`/account/overview/{year?}`), cancelling monthly subscriptions (`/account/subscription`), creating communities (`/community/create`, queued for review), joining/leaving reviewed communities, copying referral links (`/community/{id}/referredBy?user={id}`), creating/deleting posts on communities they founded, and reading database `/notifications`. |
| **Admin** | Authenticated, `role > 0` (`1` via seeder) | All supporter capabilities plus: `/admin` dashboard listing all communities (reviewed and pending), viewing unreviewed communities on `/community/{id}`, approving (`GET /admin/{id}/review`), banning (`GET /admin/{id}/ban`), and deleting (`GET /admin/{id}/delete`) communities, and receiving `CommunityNeedsApproval` database notifications. |

### Implemented Feature Breakdown

- **Landing & Static Pages (`routes/web.php`)**
  - `/` (`welcome.blade.php`): Overview, sample progress card, FAQ, and CTAs to `/donate`, `/ocean`, and `/community`.
  - `/about` and `/contact`: Currently empty `<x-app-layout>` shells.
  - `/components`: Internal UI component showcase (`components.blade.php`).
- **Simulated Donations & Impact Preview (`DonateController`, `donate.blade.php`, `donate-success.blade.php`)**
  - Supports standalone donations (`/donate`) or community-attributed donations (`/community/{id}/donate`).
  - Live JS preview converts donation euros into estimated plastic impact using `1 EUR = 640 bottles` and `1 bottle = 0.02 kg`.
  - Inside a DB transaction, `DonateController@store` creates a `Donation` record, awards **at most one** `Animal` (the highest `value <= amount`, ordered by `value DESC, id ASC`), attaches it via `animal_donation`, and increments `communities.progress` if a `community` ID is provided.
- **Animated Ocean & Profile Aquarium (`OceanController`, `AnimalsController`, `ocean.js`)**
  - `/ocean`: Shows the authenticated user's unlocked animals swimming on an HTML/CSS canvas (`ocean.js` using `requestAnimationFrame`, respecting `prefers-reduced-motion` and `document.hidden`). Guests see an empty ocean with a donate CTA.
  - `/community/{id}/ocean` and embedded view in `community-show.blade.php`: Renders all animals unlocked through donations linked to that community.
  - `/profile` (`AnimalsController@index` -> `account.blade.php`): Displays user welcome banner, joined communities list, embedded personal ocean, and an animal inventory table showing species, quantity, value, and `value * quantity * 640` bottles intercepted.
- **Communities, Referrals & Posts (`CommunityController`, `PostController`, `community-show.js`)**
  - `/community` & `/community/search`: Lists `is_reviewed = true` communities with filtering by `name`, `goal-min`, `goal-max`, `members-min`, and `members-max`.
  - `/community/create` & `POST /community/store`: Authenticated users submit a community (`name`, `description`, `funding_purpose`, `goal`, optional `max_members`, required banner `image`, optional `profile_image`). Stored with `is_reviewed = false`, founder attached as first member, and all admins (`role > 0`) notified via `CommunityNeedsApproval`.
  - `/community/join` & `/community/leave`: Authenticated users can join or leave reviewed communities.
  - Referral links: `community-show.js` copies `${currentPage}/referredBy?user=${userId}` to clipboard; `CommunityController@show` verifies the referrer belongs to the community and displays a "Referred by {name}" modal to non-members.
  - Community posts (`/community/{id}/posts*`): Community founders (`$community->user_id === Auth::id()`) can publish and delete text posts.
- **Account, Receipts & Subscriptions (`ProfileController`, `HistoryController`, `ReceiptController`, `SubscriptionController`, `NotificationController`)**
  - `/account`: Breeze profile edit (name, email, password, account deletion).
  - `/account/history`: Lists user donations ordered newest-first, total donated, bottle counts, and links to receipts and yearly overview.
  - `/receipt/{id}`: Print-ready A4 receipt (`window.print()`) with client-side JS fields for first name, last name, and address (not persisted to the database).
  - `/account/overview/{year?}`: Filterable calendar-year donation table with print/PDF button.
  - `/account/subscription`: Lists the user's `monthly = true` donations with calculated next debit date (`created_at + 1 month`), status badge (`Active`, `Paused`, or `Stopped`), and a two-step cancellation flow (`/account/subscription/{donation}/cancel`). No pause or amount-editing functionality exists yet.
  - `/notifications`: Paginated list of database notifications (`CommunityNeedsApproval`, `CommunityApproved`) with unread counter in `layouts/navigation.blade.php` via `AppServiceProvider` view composer.

---

## Architecture & Tech Stack

### Backend & Tooling (`composer.json`)

| Package | Version Constraint | Role |
| :--- | :--- | :--- |
| `php` | `^8.3` | Runtime |
| `laravel/framework` | `^13.17` | MVC framework, Eloquent ORM, Blade, validation, notifications |
| `laravel/tinker` | `^3.0` | REPL for debugging and inspection |
| `laravel/breeze` (dev) | `^2.4` | Authentication & profile scaffolding |
| `laravel/boost` (dev) | `^2.10` | AI development guidelines & tooling |
| `laravel/pint` (dev) | `^1.27` | PHP code style fixer |
| `laravel/pail` (dev) | `^1.2.5` | Log tailing |
| `phpunit/phpunit` (dev) | `^12.5.12` | Feature & unit test runner |

### Frontend (`package.json`, `vite.config.js`, `tailwind.config.js`)

| Package | Version Constraint | Role |
| :--- | :--- | :--- |
| `tailwindcss` | `^3.4.19` | Utility styling with custom `brand.*` palette in `tailwind.config.js` |
| `@tailwindcss/forms` | `^0.5.2` | Form element resets |
| `alpinejs` | `^3.4.2` | Interactive UI state (modals, mobile nav, slide-out sidebar) |
| `vite` | `^8.0.0` | Asset bundler (`app.css`, `app.js`, `ocean.js`, `community-show.js`) |
| `laravel-vite-plugin` | `^3.1` | Laravel Vite integration |

*(Note: `@tailwindcss/vite` `^4.3.5` is listed in `package.json`, while `vite.config.js` and `resources/css/app.css` actively use Tailwind v3 via PostCSS.)*

### Folder & Pattern Conventions

- **Routing:** `bootstrap/app.php` registers `routes/web.php`, `routes/console.php`, and the `/up` health check; Breeze auth routes live in `routes/auth.php`.
- **Controllers:** Flat controllers under `app/Http/Controllers/` (plus `Auth/`). Validation and authorization checks are performed inline in controller actions (only `ProfileUpdateRequest` and `LoginRequest` use FormRequest classes; no `app/Policies/` directory exists).
- **Models:** Standard Eloquent models in `app/Models/` (`User`, `Community`, `CommunityUser`, `Donation`, `Animal`, `Post`).
- **Views & Components:** Blade templates in `resources/views/` using `layouts/app.blade.php`, `layouts/navigation.blade.php`, `layouts/sidebar.blade.php`, and reusable class/anonymous components under `app/View/Components/` and `resources/views/components/`.

---

## Database Schema & ERD

> **Discrepancies corrected vs. earlier project notes:**
> - Pivot tables are named `community_user` and `animal_donation` (not `community_users` or `donation_animals`).
> - Community ownership uses `communities.user_id` (not `founder`).
> - `users.email` is `string` (unique) and timestamps are `timestamp` columns.
> - `communities.image` and `communities.profile_image` are `string` paths on the `public` storage disk, and `animals.image` was migrated from `binary` to `string` (public asset path).
> - `posts` and `notifications` tables are implemented and actively used.

```mermaid
erDiagram
    USERS ||--o{ COMMUNITIES : "founds"
    USERS ||--o{ COMMUNITY_USER : "joins"
    COMMUNITIES ||--o{ COMMUNITY_USER : "has_member"
    USERS ||--o{ DONATIONS : "makes"
    COMMUNITIES ||--o{ DONATIONS : "receives"
    DONATIONS ||--o{ ANIMAL_DONATION : "awards"
    ANIMALS ||--o{ ANIMAL_DONATION : "awarded_in"
    COMMUNITIES ||--o{ POSTS : "contains"
    USERS ||--o{ POSTS : "authors"

    USERS {
        bigint id PK
        tinyint role "0=user, >0=admin"
        varchar name
        varchar email UK
        timestamp email_verified_at "nullable"
        varchar password
        varchar remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    COMMUNITIES {
        bigint id PK
        bigint user_id FK "founder"
        varchar name
        text description
        text funding_purpose "nullable"
        bigint goal
        bigint progress
        integer max_members "nullable"
        varchar image "nullable, public disk"
        varchar profile_image "nullable, public disk"
        boolean is_reviewed "DB default true; set false on store"
        timestamp created_at
        timestamp updated_at
    }

    COMMUNITY_USER {
        bigint community_id FK "cascade on community delete"
        bigint user_id FK
    }

    DONATIONS {
        bigint id PK
        bigint user_id FK "nullable for guests"
        bigint community_id FK "nullable, cascade on community delete"
        float amount "10,2"
        boolean monthly "default false"
        varchar subscription_status "default active"
        timestamp created_at
        timestamp updated_at
    }

    ANIMALS {
        bigint id PK
        varchar name
        bigint value
        varchar image "asset path"
        timestamp created_at
        timestamp updated_at
    }

    ANIMAL_DONATION {
        bigint animal_id "unconstrained FK"
        bigint donation_id "unconstrained FK"
    }

    POSTS {
        bigint id PK
        bigint community_id FK "cascade on community delete"
        bigint user_id FK
        varchar title
        text content
        timestamp created_at
        timestamp updated_at
    }

    NOTIFICATIONS {
        uuid id PK
        varchar type
        varchar notifiable_type
        bigint notifiable_id
        text data
        timestamp read_at "nullable"
        timestamp created_at
        timestamp updated_at
    }
```

### Key Table & Relationship Notes

- **`communities` -> `community_user`, `posts`, `donations`:** Foreign keys on `community_id` have `ON DELETE CASCADE` (added in `2026_12_16_094848_add_cascade_deletes_to_community_foreign_keys.php`), allowing admin deletion of communities with active members, posts, and donations.
- **`animal_donation`:** Pivot table has no database-level foreign key constraints in its migration; Eloquent manages the `belongsToMany` relationship between `Donation` and `Animal`.
- **Laravel system tables:** Standard migrations also create `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, and `failed_jobs` (`.env.example` configures `SESSION_DRIVER=database`, `CACHE_STORE=database`, and `QUEUE_CONNECTION=database`).

---

## Local Installation Guide

### Prerequisites

- PHP `>= 8.3` (with `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` or `imagick` for image uploads)
- Composer
- Node.js & npm

### Step-by-Step Setup

1. **Clone the repository:**

   ```bash
   git clone https://github.com/Vince1510/aquabuddy.git
   cd aquabuddy
   ```

2. **Install PHP and Node dependencies:**

   ```bash
   composer install
   npm install
   ```

3. **Configure environment:**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   `.env.example` defaults to SQLite (`DB_CONNECTION=sqlite`) and database-backed sessions, cache, and queues. Create the SQLite database file if it does not exist:

   ```bash
   touch database/database.sqlite
   ```

   *(If using MySQL/MariaDB instead of SQLite, uncomment and set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.)*

4. **Run migrations and seeders:**

   ```bash
   php artisan migrate --seed
   ```

   `DatabaseSeeder` creates:
   - Standard test user: `test@example.com` (password: `password`)
   - Admin user (`AdminUserSeeder`): `admin@admin.com` / `Aqu@Adm1n!` (`role = 1`)
   - 31 marine animals (`AnimalsSeeder`) ranging from `€1` (`Sardine`) to `€50` (`Golden fish`)

   *(Optional: `php artisan db:seed --class=CommunitySeeder` adds 9 random sample communities owned by `user_id = 1`, though without uploaded banner images.)*

5. **Create the public storage symlink (required for community images):**

   ```bash
   php artisan storage:link
   ```

6. **Build frontend assets and start local dev servers:**

   ```bash
   npm run build
   # Or for live development with hot reload:
   npm run dev
   php artisan serve
   ```

7. **Run the test suite:**

   ```bash
   php artisan test
   ```

---

## Production / VPS Deployment Guide

Hosted at `http://145.24.237.244/` from the `main` branch.

### Deployment Steps on the VPS

1. **Navigate to the project directory and pull `main`:**

   ```bash
   cd /var/www/aquabuddy
   git fetch origin main
   git checkout main
   git pull origin main
   ```

2. **Install production dependencies & build assets:**

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

3. **Run database migrations (and ensure `AnimalsSeeder` / `AdminUserSeeder` have been run on initial setup):**

   ```bash
   php artisan migrate --force
   # Initial setup only:
   # php artisan db:seed --class=AnimalsSeeder --force
   # php artisan db:seed --class=AdminUserSeeder --force
   ```

4. **Ensure storage symlink and directory permissions:**

   ```bash
   php artisan storage:link
   sudo chown -R www-data:www-data storage bootstrap/cache
   sudo chmod -R 775 storage bootstrap/cache
   ```

   *(If using SQLite in production, ensure the web server user also has write permissions on `database/` and `database/database.sqlite`.)*

5. **Refresh Laravel caches:**

   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

6. **Web server root & `.env` checks:**
   - Point Nginx / Apache `DocumentRoot` to `/var/www/aquabuddy/public` (never the repository root).
   - Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=http://145.24.237.244` in `.env` so generated asset/storage URLs resolve correctly.
   - Change the seeded admin password (`admin@admin.com`) immediately on any public instance.

---

## Edge Cases, Validation & Security

### Validation & Business Rules Observed in Code

- **Donations (`DonateController`):**
  - Backend rules: `amount` (`required|numeric|min:0|decimal:0,2`), `duration` (`required`), `community` (`nullable|integer|exists:communities,id`).
  - Frontend `<input type="number" min="1" max="10000">` and JS clamp values between `0` and `10000`, while backend allows `0` and has no upper bound. Donations below `€1` match no `Animal` (`Sardine` starts at `value = 1`), leaving `animal_id` unattached.
  - Guest donations are always forced to one-time (`$donation->monthly = $userId !== null && $validated['duration'] === 'monthly'`).
  - `DonateController` does not check `communities.is_reviewed = true`; donations can technically target an unreviewed community by ID.
- **Communities (`CommunityController`):**
  - `store` rules: `name` (`required|string|max:18`), `description` (`required|string`), `funding_purpose` (`required|string`), `goal` (`required|numeric|min:0`), `max_members` (`nullable|numeric|min:0`), `image` (`required|image|mimes:jpeg,png,jpg,gif,svg|max:2048`), `profile_image` (`nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048`).
  - **Duplicate memberships:** `join()` checks `CommunityUser` existence and `is_reviewed = true`, preventing duplicate rows, **but never enforces `max_members`**.
  - **Community search:** `search()` filters `name`, `goal-min`, `goal-max`, `members-min`, `members-max` (via `HAVING COUNT(*)`), and `is_reviewed = true`. Note: passing a `founder` query parameter runs `where('founder', ...)` against a non-existent column (`communities` uses `user_id`), causing a SQL error if used.
- **Subscriptions (`SubscriptionController`):**
  - Only the owning user can view or cancel a `monthly = true` donation (`abort_unless($donation->user_id === Auth::id() && $donation->monthly, 404)`).
  - Visiting `/account/subscription/{donation}/cancel` on an already-cancelled subscription returns `404`.
  - No recurring payment scheduler/cron exists; "Upcoming payment" is purely calculated as `created_at->copy()->addMonth()` when `subscription_status === 'active'`.
- **Receipts & Overviews (`ReceiptController`):**
  - `/receipt/{id}` aborts with `404` unless authenticated and `$donation->user_id === Auth::id()`. Name and address fields on the receipt page are client-side only for PDF printing.
  - `/account/overview/{year?}` lacks `auth` middleware (guests see an empty selector).
- **Posts (`PostController`):**
  - Validation: `title` (`required|max:100`), `content` (`required`). Only the community founder (`$community->user_id === Auth::id()`) is allowed to create/delete posts.
  - **Known quirks in `PostController`:** `store()` returns `null` (empty 200) if called by a non-founder; `destroy()` redirects to `route('community.posts', $post->community->user_id)` instead of the community ID; `post-card.blade.php` checks `$post->user->id === Auth::id()` for showing the delete button while `destroy()` checks `$post->community->user_id === Auth::id()`.
- **Admin & Navigation Security:**
  - `/admin/*` routes use `auth` middleware and controller-level `if (auth()->check() && auth()->user()->role === 0) return redirect()->route('home');`.
  - Admin actions (`approve`, `ban`, `delete`) are currently `GET` routes without CSRF protection or `POST`/`DELETE` method enforcement.
  - Mobile navigation (`layouts/navigation.blade.php`) renders the `Admin` link to all users, though clicking it redirects non-admins back to `home`.
- **User Account Deletion (`ProfileController@destroy`):**
  - Requires `current_password`. However, foreign keys on `communities.user_id`, `posts.user_id`, `donations.user_id`, and `community_user.user_id` do not define `ON DELETE CASCADE` or `SET NULL`, so deleting a user who owns records will fail with a foreign key constraint error.
- **Linux Case-Sensitivity Note:**
  - `resources/views/community.blade.php` references `asset('filtericon.svg')`, while the file in `public/` is `FilterIcon.svg` (will 404 on case-sensitive Linux servers).
- **Duplicate Route Include:**
  - `routes/web.php` calls `require __DIR__.'/auth.php';` twice (lines 60 and 73).

---

## Development & Git Workflow

- **Branching Model:**
  - `main`: Production branch deployed to the VPS.
  - `develop`: Integration branch for completed stories.
  - `feature/*` and `fix/*`: Short-lived branches (e.g., `feature/story-[ID]`, `fix/...`) merged into `develop` via Pull Requests, then promoted to `main`.
- **Project Tracking:**
  - Stories, priorities, and sprint status are tracked on the [GitHub Projects board](https://github.com/users/ddnator/projects/5).
- **Code Quality Checks Before PR:**

  ```bash
  ./vendor/bin/pint --test
  php artisan test
  npm run build
  ```

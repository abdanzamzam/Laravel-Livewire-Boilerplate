<p align="center">
    <div align="center" style="width:64px;height:64px;border-radius:16px;background:linear-gradient(135deg,#14b8a6,#0f766e);display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:bold;color:white;margin:0 auto 16px;">Q</div>
</p>

<h1 align="center">Laravel + Livewire 4 Boilerplate</h1>

<p align="center">
    <strong>Production-ready Laravel boilerplate with Livewire 4, Tailwind v4, Reverb, Horizon, Spatie Permission, dark mode, and Docker.</strong>
</p>

<p align="center">
    <a href="#-features">Features</a> •
    <a href="#-quick-start">Quick Start</a> •
    <a href="#-tech-stack">Tech Stack</a> •
    <a href="#-project-structure">Structure</a> •
    <a href="#-makefile-commands">Commands</a> •
    <a href="#-deployment">Deployment</a>
</p>

---

## ✨ Features

| Feature | Status |
|---|---|
| **Laravel 13** — Latest framework version | ✅ |
| **Livewire 4** — Reactive components without JavaScript | ✅ |
| **Tailwind CSS v4** — Modern utility-first CSS with custom design tokens | ✅ |
| **Authentication** — Breeze scaffold with login / register / password reset / email verification | ✅ |
| **Role-based Access** — Spatie Permission (Super Admin, Admin, User roles + granular permissions) | ✅ |
| **Dark Mode** — Toggle with localStorage persistence | ✅ |
| **PostgreSQL** — Production-grade database (config ready) | ✅ |
| **Redis** — Cache, session, and queue driver | ✅ |
| **Horizon** — Queue monitoring dashboard | ✅ |
| **Reverb WebSocket** — Real-time event broadcasting | ✅ |
| **Mailpit** — Local email testing (SMTP + web UI) | ✅ |
| **Design System** — Custom theme tokens, buttons, cards, inputs, badges, glassmorphism | ✅ |
| **Docker** — Full containerized development (app, nginx, postgres, redis, reverb, worker, scheduler, mailpit, adminer) | ✅ |
| **Makefile** — 20+ commands for common tasks | ✅ |
| **Laravel Pint** — Code style enforcement | ✅ |
| **Laravel IDE Helper** — Better autocomplete | ✅ |
| **Laravel Debugbar** — Development debugging | ✅ |
| **Pest PHP** — Testing framework | ✅ |

## 🚀 Quick Start

### Prerequisites

- Docker & Docker Compose
- Git

### Installation

```bash
# Clone
git clone https://github.com/abdanzamzam/Laravel-Livewire-Boilerplate.git
cd Laravel-Livewire-Boilerplate

# Install everything
make install

# Start development
make dev
```

That's it! Visit:
- **App:** http://localhost
- **Mailpit:** http://localhost:8025
- **Adminer:** http://localhost:8080
- **Horizon:** http://localhost/horizon

### Default Accounts

| Role | Email | Password |
|---|---|---|
| Super Admin | admin@example.com | password |
| User | user@example.com | password |

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Framework** | Laravel 13 |
| **PHP** | 8.4 |
| **Frontend** | Livewire 4 + Alpine.js |
| **CSS** | Tailwind CSS v4 |
| **Database** | PostgreSQL 16 |
| **Cache / Queue** | Redis 7 |
| **WebSocket** | Laravel Reverb |
| **Queue Monitor** | Laravel Horizon |
| **Auth** | Laravel Breeze |
| **Roles / Permissions** | Spatie Permission |
| **Email Dev** | Mailpit |
| **Containers** | Docker Compose |

## 📁 Project Structure

```
app/
├── Actions/              # Single-action classes
├── Enums/                # PHP enums
├── Http/
│   └── Controllers/      # Traditional controllers (auth)
├── Livewire/
│   ├── Auth/             # Auth pages
│   ├── Components/       # Shared Livewire components
│   ├── Dashboard/        # Dashboard components
│   └── Profile/          # Profile management
├── Models/               # Eloquent models
├── Providers/            # Service providers
└── Services/             # Business logic layer

config/
├── app.php
├── horizon.php           # Horizon queue config
├── permission.php        # Spatie Permission config
└── reverb.php            # WebSocket config

database/
├── migrations/
└── seeders/
    └── DatabaseSeeder.php  # Roles, permissions, demo users

docker/
├── php/                  # PHP-FPM Dockerfile
├── nginx/                # Nginx config
└── node/                 # Node entrypoint

resources/
├── css/
│   └── app.css           # Tailwind v4 + Design System
├── js/
│   └── app.js            # Alpine.js
└── views/
    ├── auth/             # Login, register, password pages
    ├── layouts/          # App, guest, navigation
    ├── components/       # Blade components
    └── livewire/         # Livewire views

routes/
├── web.php               # Web routes
├── auth.php              # Auth routes
└── console.php           # Artisan commands

docker-compose.yml        # All services
Makefile                  # Common commands
```

## 📋 Makefile Commands

| Command | Description |
|---|---|
| `make install` | Full project installation from scratch |
| `make dev` | Start all development containers |
| `make down` | Stop all containers |
| `make build` | Build frontend assets |
| `make dev-assets` | Vite hot-reload |
| `make migrate` | Run database migrations |
| `make seed` | Run database seeders |
| `make test` | Run tests |
| `make pint` | Run Laravel Pint (code style) |
| `make tinker` | Open Laravel tinker |
| `make horizon` | Open Horizon dashboard URL |
| `make queue` | Run queue worker manually |
| `make artisan cmd="..."` | Run any artisan command |
| `make composer cmd="..."` | Run any composer command |
| `make npm cmd="..."` | Run any npm command |
| `make clean` | Stop containers, remove volumes, delete vendor/node_modules |

## 🐳 Docker Services

| Service | Port | Description |
|---|---|---|
| `nginx` | 80 | Web server |
| `app` | 9000 | PHP-FPM |
| `node` | 5173 | Vite dev server |
| `postgres` | 5432 | Database |
| `redis` | 6379 | Cache / Queue |
| `reverb` | 8080 | WebSocket server |
| `worker` | — | Queue worker |
| `scheduler` | — | Scheduled tasks |
| `horizon` | — | Queue dashboard |
| `mailpit` | 1025 / 8025 | Email (SMTP + UI) |
| `adminer` | 8080 | Database manager |

## 🚢 Deployment

### Production Checklist

1. Update `.env` with production values
2. Set `APP_ENV=production`, `APP_DEBUG=false`
3. Configure PostgreSQL credentials
4. Set Redis password
5. Configure Reverb for production (SSL, proper host)
6. Run `php artisan optimize`
7. Run `php artisan horizon` (supervisor managed)
8. Set up Cloudflare Tunnel or deploy to VPS

```bash
make prod-up
```

### Queue Worker (Production)

In production, run Horizon via Supervisor to keep it alive:

```ini
[program:horizon]
process_name=%(program_name)s
command=php /var/www/artisan horizon
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/www/storage/logs/horizon.log
```

## 🎨 Design System

The boilerplate includes a custom design system with Tailwind v4 CSS variables:

- **Primary colors:** teal (`#14b8a6` → `#134e48`)
- **Surface / text / border tokens** for consistent theming
- **Components:** `.btn`, `.card`, `.input`, `.badge`, `.glass`, `.skeleton`
- **Dark mode:** automatic via `.dark` class + localStorage
- **Animations:** `page-enter` for transitions, `skeleton` shimmer

## 🤝 Contributing

1. Fork & clone
2. Create a feature branch
3. Run `make pint` before committing
4. Submit a PR

## 📄 License

MIT — free to use, modify, and distribute.

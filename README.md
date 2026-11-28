# Gym Power

> A premium Persian RTL fitness platform built with Laravel 9 for online training, protected video content, membership management, and member progress tracking.

---

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-9.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 9">
  <img src="https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.0+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS 3">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white" alt="Alpine.js 3">
  <img src="https://img.shields.io/badge/MySQL/MariaDB-005C84?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL/MariaDB">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License">
</p>

---

## 🎬 MVP Video Demonstration

Watch the complete platform walkthrough:

[![Watch Gym Power Demo](docs/thumbnails/mvp-preview.jpg)](docs/videos/mvp.mp4)

**Video Demo:** `docs/videos/mvp.mp4` (3.6 MB, MP4/H.264)

> **Note for GitHub:** To enable native video playback on GitHub, upload `docs/videos/mvp.mp4` as a user attachment in the repository's Releases or Issues, then replace the link above with the GitHub attachment URL.

---

## 🖥️ Platform Overview

<p align="center">
  <img src="docs/screenshots/hero-section.jpg"
       alt="Gym Power Hero Section - Dark cinematic fitness platform landing page"
       width="100%">
  <br>
  <em>Hero Section — Dark cinematic landing page introducing the fitness platform</em>
</p>

<p align="center">
  <img src="docs/screenshots/main-page.jpg"
       alt="Gym Power Main Page - Featured training packages and video catalog"
       width="48%">
  <img src="docs/screenshots/main-page-2.jpg"
       alt="Gym Power Main Page Details - Package categories and featured content"
       width="48%">
  <br>
  <em>Main Page — Featured packages and video catalog</em>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <em>Main Page Details — Package categories and featured training content</em>
</p>

---

## 📚 Training & Course Experience

<p align="center">
  <img src="docs/screenshots/study-course.jpg"
       alt="Gym Power Study Course - Member learning workspace with protected video content"
       width="48%">
  <img src="docs/screenshots/video-section.jpg"
       alt="Gym Power Video Section - Available training videos browsing interface"
       width="48%">
  <br>
  <em>Study Course — Member learning workspace with progress tracking</em>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <em>Video Section — Browse available training videos</em>
</p>

<p align="center">
  <img src="docs/screenshots/video-section.jpg"
       alt="Gym Power Video Playback - Protected video player with resume and progress"
       width="100%">
  <br>
  <em>Video Playback — Protected streaming with byte-range support, resume position, and progress tracking</em>
</p>

---

## 👤 Member Dashboard

<p align="center">
  <img src="docs/screenshots/user-dashboard.jpg"
       alt="Gym Power User Dashboard - Active programs, continue watching, body weight history"
       width="48%">
  <img src="docs/screenshots/user-dashboard-2.jpg"
       alt="Gym Power User Dashboard Details - Orders, accessible content, profile management"
       width="48%">
  <br>
  <em>Dashboard Overview — Active programs, continue watching, progress summary</em>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <em>Dashboard Details — Orders, accessible content, profile & athlete info</em>
</p>

---

## 💼 Business Value

Gym Power delivers a complete digital fitness platform for the Persian-speaking market:

| Capability | Business Impact |
|------------|-----------------|
| **Online Fitness Training** | Sell and deliver structured training programs digitally |
| **Membership & Subscription Management** | Recurring revenue through packages and access control |
| **Training Packages** | Bundle videos into purchasable programs with tiered access |
| **Protected Video Content** | Secure streaming prevents unauthorized downloads and sharing |
| **Member Dashboards** | Personalized experience increases engagement and retention |
| **Training Progress Tracking** | Progress visualization drives member accountability and results |
| **Digital Fitness Services** | Scale coaching without physical facility constraints |
| **Administrative Management** | Full control over users, content, orders, and access grants |

---

## ✨ Key Features

### Public Experience
- **Persian RTL Interface** — Native right-to-left design for Iranian users
- **Cinematic Dark Theme** — Premium visual identity with ambient effects
- **Package & Video Catalog** — Browse featured training programs and free content
- **Legal Pages** — Terms, Privacy, Contact, About built-in

### Member Experience
- **Purchased Package Access** — Instant unlock after payment or admin grant
- **Learning Workspace** — Dedicated interface per package with curriculum
- **Protected Video Playback** — Signed URLs, byte-range seeking, resume position
- **Watch Progress & Completion** — Per-video tracking with visual indicators
- **Body Weight History** — Log and visualize weight trends over time
- **Profile & Athlete Info** — Manage personal and training details
- **Order History** — View past purchases and accessible content

### Administration
- **User Management** — Roles, access, and member oversight
- **Package & Video CRUD** — Full content lifecycle management
- **Manual Access Grants** — Override access for promotions, support, or partnerships
- **Order & Subscription Oversight** — Revenue and access monitoring
- **Public Content Management** — Edit legal and marketing pages
- **Published Content Control** — Visibility toggles for packages and videos

### Technical Highlights
- **Private Media Protection** — Videos never exposed via permanent public URLs
- **Signed Stream URLs** — Time-limited, authenticated access per request
- **HTTP Byte-Range Support** — Seeking and bandwidth-efficient streaming
- **Jalali/Persian Date Handling** — Native calendar support via `morilog/jalali`
- **Reduced Motion Support** — Accessibility-compliant animations
- **Responsive Design** — Mobile, tablet, and desktop optimized

---

## 🛠️ Technology Stack

| Layer | Technology | Version |
|-------|------------|---------|
| **Backend Framework** | Laravel | 9.x |
| **Language** | PHP | 8.0+ |
| **Frontend Rendering** | Blade Templates | — |
| **Styling** | Tailwind CSS | 3.x |
| **UI Components** | DaisyUI, Flowbite | 4.x, 2.x |
| **Interactivity** | Alpine.js | 3.x |
| **Motion/Animation** | Motion (Framer Motion) | 12.x |
| **Asset Pipeline** | Laravel Mix / Webpack | 6.x |
| **Database** | MySQL / MariaDB | 5.7+ / 10.3+ |
| **Authentication** | Laravel Sanctum | 2.x |
| **Date Localization** | morilog/jalali | Latest |
| **CORS** | fruitcake/laravel-cors | 2.x |
| **HTTP Client** | GuzzleHTTP | 7.x |

---

## 🏗️ Application Architecture

```
app/
├── Http/
│   ├── Controllers/        # Request handling (Public, Member, Admin)
│   ├── Middleware/         # Access control, locale, RTL
│   └── Requests/           # Form validation
├── Models/                 # Eloquent models (User, Package, Video, Order, etc.)
├── Services/               # Business logic (Access, Media, Progress, Jalali)
├── Helpers/                # Global helper functions
└── Policies/               # Authorization policies

resources/
├── css/                    # Tailwind + custom styles
├── js/                     # Alpine.js + Motion components
└── views/
    ├── gym/                # Public website (home, packages, videos, legal)
    ├── member/             # Member dashboard, workspace, playback
    ├── admin/              # Administration panels
    └── components/         # Reusable Blade components

routes/
├── web.php                 # Server-rendered routes
└── api.php                 # API endpoints (if applicable)

database/
├── migrations/             # Schema definitions
├── factories/              # Test data factories
└── seeders/                # Development/production seeders

tests/
├── Feature/                # Integration tests
└── Unit/                   # Unit tests
```

### Access Control Model
Package and video access is resolved through canonical service classes supporting:
- Valid package purchases
- Active subscriptions
- Administrator-issued package grants
- Standalone video purchases
- Administrator-issued video grants
- Public/free content rules

Private media is served through authenticated routes with signed URLs — never through permanent public links.

---

## ⚙️ Installation & Local Setup

### Requirements
- **PHP** 8.0 or newer
- **Composer** 2.x
- **MySQL** 5.7+ or **MariaDB** 10.3+
- **Node.js** 16+ and **npm**
- Local web server (Valet, Herd, Sail, or custom Nginx/Apache)

### Quick Start

```bash
# Clone the repository
git clone https://github.com/Arkeisa/Gym.git
cd Gym

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Generate application key
php artisan key:generate

# Configure environment
cp .env.example .env
# Edit .env with your database credentials

# Run migrations
php artisan migrate

# Build production assets
npm run production
```

### Web Server Configuration
Point your web server document root to the `public/` directory:

```nginx
# Nginx example
root /path/to/Gym/public;
index index.php;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### Development Workflow

```bash
# Development asset build with watch
npm run watch

# Or with polling (for VM/WSL)
npm run watch-poll

# Run tests
php artisan test

# Run specific test filter
php artisan test --filter=PackageAccessTest
```

---

## 🧪 Testing

```bash
# Full test suite
php artisan test

# Focused development testing
php artisan test --filter=<TestName>

# With coverage (requires Xdebug/PCOV)
php artisan test --coverage
```

---

## 📦 Production Checklist

Before deploying to production:

- [ ] Use a production-ready web server (Nginx + PHP-FPM recommended)
- [ ] Document root points to `public/`
- [ ] `APP_DEBUG=false` and `APP_ENV=production`
- [ ] Secure database, mail, cache, session, and queue configuration
- [ ] Run `php artisan migrate --force`
- [ ] Build assets with `npm run production`
- [ ] Cache config and routes: `php artisan config:cache && php artisan route:cache`
- [ ] Configure writable permissions for `storage/` and `bootstrap/cache/`
- [ ] Keep private media outside the public web root
- [ ] Use multiple PHP-FPM workers for concurrency
- [ ] Configure automated database and media backups
- [ ] Review all legal and contact content
- [ ] Enable HTTPS with valid TLS certificate

---

## 🔒 Security Notes

- **Never commit** credentials, secrets, private keys, database dumps, or local `.env` files
- Private media paths are never exposed — access is always authenticated and signed
- Do not replace signed media URLs with permanent public links
- Administrator routes are protected by authorization policies
- Administrator-managed public content is validated and sanitized
- Rotate any credential that has ever been committed to repository history

---

## 🤖 Artificial Intelligence

This application does not depend on AI services, AI APIs, machine-learning models, or AI-powered runtime features. All platform behavior is implemented through conventional application logic and explicitly defined business rules.

---

## 📄 Documentation Policy

Repository documentation contains only durable project information. Temporary verification reports, local notes, tool-generated summaries, credentials, and machine-specific files remain outside version control.

---

## 📊 Project Status

**Active Development** — Features, data structures, and deployment requirements may evolve as the platform is prepared for production use.

---

## 👨‍💻 Developer Information

**Arkeisa** — Full-stack Laravel Developer

- **GitHub:** [@Arkeisa](https://github.com/Arkeisa)
- **Upwork:** Available for freelance Laravel projects
- **Specialization:** Persian RTL platforms, protected media streaming, membership systems, e-commerce

---

<p align="center">
  <strong>Built with Laravel • Styled with Tailwind • Designed for Persian Fitness Market</strong>
</p>
# Gym Power

> A Persian, RTL-first fitness platform built with Laravel 9 for managing training packages, protected workout videos, member progress, and administrative access.

---

## Overview

**Gym Power** is a full-stack fitness platform designed for Persian-speaking users. It combines a cinematic dark interface with a structured training experience for members, trainers, and administrators.

The platform supports public package discovery, protected video playback, member dashboards, training progress, body-weight history, manual access grants, and administrative content management.

## Key Features

- Persian RTL user interface
- Public fitness package and video catalog
- Protected package-only and standalone video access
- Secure private media streaming with byte-range support
- Member dashboard with active programs and continue-watching state
- Video watch progress, resume position, and completion tracking
- Body-weight history and progress visualization
- Manual package and video access grants by administrators
- Package purchases, orders, and access control
- Member profile and athlete information
- Public Terms, Privacy, Contact, and About pages
- Responsive design for mobile, tablet, and desktop
- Reduced-motion support for accessibility
- Dark cinematic visual system with restrained ambient effects

## Technology Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 9 |
| Language | PHP 8+ |
| Frontend | Blade |
| Styling | Tailwind CSS 3 |
| Interaction | Alpine.js |
| Motion | Motion |
| Asset Pipeline | Laravel Mix / Webpack |
| Database | MySQL or MariaDB |
| Authentication | Laravel authentication stack |
| Date Support | Jalali / Persian date handling |

## Application Areas

### Public Website

The public website introduces the platform, displays featured packages and videos, and provides access to legal and contact pages.

### Member Experience

Members can:

- View packages they have purchased or received through manual access
- Open a dedicated learning workspace for each accessible package
- Watch protected videos
- Resume playback from their latest saved position
- Track completed videos and package progress
- Review body-weight history
- Update profile and training information
- Review orders and accessible content

### Administration

Administrators can manage:

- Users and member access
- Packages and videos
- Manual package and video grants
- Public page content
- Orders and subscriptions
- Published content and visibility
- User-related records and access state

## Access Model

Package and video access is resolved through the application's canonical access services.

Supported access paths include:

- Valid package purchases
- Active subscriptions where applicable
- Active administrator-issued package grants
- Valid standalone video access
- Administrator-issued standalone video grants
- Public or free content according to platform rules

Private videos are not exposed through permanent public file URLs.

## Protected Video Playback

The media layer supports:

- Authenticated access checks
- Temporary signed stream URLs
- HTTP byte-range responses
- Video seeking
- Resume-position persistence
- Watch-progress tracking
- Completion state
- Private cache directives

For production environments, the web server should be configured to serve the Laravel application from the `public/` directory. High-traffic deployments should delegate large protected media transfers to an appropriate web-server or object-storage mechanism after Laravel authorizes access.

## Project Structure

```text
app/
├── Http/
├── Models/
├── Services/
└── ...

resources/
├── css/
├── js/
└── views/
    ├── gym/
    ├── member/
    ├── admin/
    └── components/

routes/
├── web.php
└── api.php

database/
├── migrations/
├── factories/
└── seeders/

tests/
├── Feature/
└── Unit/
```

## Local Setup

### Requirements

- PHP 8 or newer
- Composer
- MySQL 5.7+ or MariaDB 10.3+
- Node.js and npm
- A local web server configured for Laravel

### Installation

```bash
git clone <repository-url>
cd Gym

composer install
npm install

php artisan key:generate
php artisan migrate
npm run production
```

Prepare the local Laravel configuration outside version control before running migrations or application commands.

The web-server document root must point to:

```text
public/
```

## Frontend Build

Development build:

```bash
npm run development
```

Production build:

```bash
npm run production
```

## Testing

Run focused tests while developing:

```bash
php artisan test --filter=<TestName>
```

Run the complete test suite when preparing a release:

```bash
php artisan test
```

## Production Checklist

Before deployment:

- Use a production-ready web server
- Point the document root to `public/`
- Disable debug output
- Configure application, database, mail, cache, session, and queue services securely
- Apply database migrations
- Build production frontend assets
- Cache Laravel configuration and routes when supported
- Configure writable permissions for Laravel runtime directories
- Keep private media outside the public web root
- Use multiple PHP workers for concurrent requests
- Configure regular database and media backups
- Review legal and contact content before launch

## Security Notes

- Never commit credentials, secrets, private keys, database dumps, or local configuration files
- Do not expose private media paths
- Do not replace signed media access with permanent public links
- Keep administrator routes protected by authorization
- Validate and sanitize administrator-managed public content
- Rotate any credential that has ever been committed to repository history

## Artificial Intelligence

This application does not depend on AI services, AI APIs, machine-learning models, or AI-powered runtime features. Platform behavior is implemented through conventional application logic and explicitly defined business rules.

## Documentation Policy

Repository documentation should contain only durable project information. Temporary verification reports, local notes, tool-generated summaries, credentials, and machine-specific files should remain outside version control.

## Status

The project is under active development. Features, data structures, and deployment requirements may evolve as the platform is prepared for production use.

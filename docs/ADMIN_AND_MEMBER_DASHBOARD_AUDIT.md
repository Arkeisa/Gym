# Admin & Member Dashboard Audit

## System Overview

| Item | Value |
|------|-------|
| Laravel Version | 9.x |
| PHP Version | ^8.0 |
| Locale | `fa` |
| Regional | `fa_IR` |
| Timezone | `Asia/Tehran` |
| RTL | All pages render `<html lang="fa" dir="rtl">` |

## Authentication

- **Session-based** with `web` middleware for browser access.
- **Laravel Sanctum** for API token authentication.

### Login Redirect

`DashboardRedirectService` maps the authenticated user's role to the appropriate route:

| Role | Redirect Route |
|------|---------------|
| super-admin | `/admin/dashboard` |
| admin | `/admin/dashboard` |
| member | `/member/dashboard` |

## Middleware

### Admin Middleware

Allows only:

- `super-admin`
- `admin`

The following roles have been **removed** from admin access:

- `tenant-owner` → migrated to `admin`
- `coach` → migrated to `member`
- `content-manager` → migrated to `member`
- `support` → migrated to `member`

### Final Role Set

| Role | Access |
|------|--------|
| `super-admin` | Full system access |
| `admin` | Admin dashboard & management |
| `member` | Member dashboard & content |

## Route Prefixes

| Section | Prefix | Route Name Prefix |
|---------|--------|-------------------|
| Admin | `/admin` | `admin.` |
| Member | `/member` | `member.` |

### Route Examples

```
GET /admin/dashboard        → admin.dashboard
GET /admin/users            → admin.users.index
GET /member/dashboard       → member.dashboard
GET /member/videos          → member.videos.index
```

## Layouts

| Layout | Path |
|--------|------|
| Admin | `gym/layouts/admin.blade.php` |
| Member | `layouts/member.blade.php` |
| Public | `gym/layouts/app.blade.php` |

## RTL Support

- All pages render with `<html lang="fa" dir="rtl">`.
- CSS and UI components follow RTL layout conventions.
- Persian text is used throughout admin and member dashboards.

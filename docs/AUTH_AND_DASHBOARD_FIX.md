# Auth and Dashboard Fix

Date: 2026-07-25

## Root Causes

### 1. AdminDashboardController `is_published` SQL Error
The dashboard queried `videos.is_published` but this column does not exist. The videos table uses `publication_status` (values: `draft`, `published`, `unpublished`).

**Fix:** Replaced `DB::table('videos')->where('is_published', true)` with `Video::published()->count()` which uses the model's `scopePublished()`.

### 2. Member 404 After Login
Two issues:
- The `/dashboard` route required `verified` middleware, but no email verification route exists → 404
- The `profile.completed` middleware redirected to `profile.edit`, which was in the same middleware group → redirect loop

**Fix:**
- Moved `/dashboard` and `/profile` routes to a lighter `auth`-only middleware group
- Heavy middleware (`profile.completed`, `account.active`) now only protects premium content (checkout, video player, orders)
- `EnsureProfileCompleted` middleware now skips redirect if already on `profile.edit`

### 3. Login Redirect Used Non-Existent Route
`AuthController` redirected members to `route('gym.dashboard')` which doesn't exist. The actual route is `dashboard`.

**Fix:** Created `DashboardRedirectService` that maps role slugs to route names and validates routes exist before redirecting.

## Files Modified

| File | Change |
|------|--------|
| `app/Http/Controllers/Admin/AdminDashboardController.php` | Use `Video::published()` instead of `is_published` |
| `app/Http/Controllers/AuthController.php` | Use `DashboardRedirectService` for post-login redirect |
| `app/Http/Middleware/EnsureProfileCompleted.php` | Skip redirect on profile.edit route to prevent loops |
| `app/Http/Middleware/RedirectIfAuthenticated.php` | Use `DashboardRedirectService` |
| `routes/gym.php` | Split into two middleware groups: auth-only and auth+profile+active |
| `routes/web.php` | Fixed `/dash` redirect to use `route('dashboard')` |

## Files Created

| File | Purpose |
|------|---------|
| `app/Services/DashboardRedirectService.php` | Centralized role-based redirect logic |

## Role Source of Truth

- **Table:** `roles` (id, name, slug)
- **Pivot:** `user_role` (user_id, role_id)
- `users.role` column: **DROPPED** by migration 100014

### Existing Roles

| ID | Name | Slug |
|----|------|------|
| 1 | Super Administrator | super-admin |
| 2 | Administrator | admin |
| 3 | Tenant Owner | tenant-owner |
| 4 | Coach | coach |
| 5 | Content Manager | content-manager |
| 6 | Support | support |
| 7 | Member | member |

### Video Publication Status

| Column | Type | Values |
|--------|------|--------|
| `publication_status` | varchar | `draft`, `published`, `unpublished` |
| `processing_status` | varchar | `pending`, `processing`, `completed`, `failed` |

## Dashboard Mapping

| Role | Dashboard Route | URL |
|------|----------------|-----|
| super-admin | `admin.dashboard` | `/admin` |
| admin | `admin.dashboard` | `/admin` |
| tenant-owner | `admin.dashboard` | `/admin` |
| coach | `admin.dashboard` | `/admin` |
| content-manager | `admin.dashboard` | `/admin` |
| support | `admin.dashboard` | `/admin` |
| member | `dashboard` | `/dashboard` |

## How to Make a User Admin

```bash
php artisan user:make-admin user@example.com
```

Or assign specific roles:
```php
$user->assignRole('admin');
$user->assignRole('super-admin');
```

## Role Changes

Role changes take effect **immediately** — no relogin required. The `DashboardRedirectService` checks role slugs on every redirect, and middleware checks the `roles` relationship on every request.

## Middleware Behavior

| Middleware | Registered As | Purpose |
|-----------|--------------|---------|
| `admin` | `AdminMiddleware` | Requires auth + admin/tenant-owner/super-admin role |
| `profile.completed` | `EnsureProfileCompleted` | Redirects to profile edit if profile incomplete (skips if already on profile page) |
| `account.active` | `EnsureAccountActive` | Logs out blocked users, redirects to login |
| `guest` | `RedirectIfAuthenticated` | Redirects authenticated users to their dashboard |

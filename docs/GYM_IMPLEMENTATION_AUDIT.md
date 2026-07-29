# Gym VIP Platform — Implementation Audit

## Repository Analysis

### Environment
- **Laravel Version:** 9.x
- **PHP Version:** ^8.0
- **Frontend Build:** Laravel Mix + Tailwind CSS + Alpine.js
- **Auth:** Session-based (web) + Sanctum token-based (API)
- **Database:** MySQL (test20)
- **Timezone:** Asia/Tehran
- **Locale:** en
- **Date System:** Jalali (morilog/jalali)

### Existing Database Tables
| Table | Status | Notes |
|-------|--------|-------|
| users | KEEP + EXTEND | Add status, email_verified_at, blocked_at columns |
| password_resets | KEEP | Standard |
| failed_jobs | KEEP | Standard |
| personal_access_tokens | KEEP | Sanctum tokens |
| food | DEPRECATE | Legacy e-commerce products |
| orders | KEEP + EXTEND | Adapt for package purchases |
| order_items | KEEP + EXTEND | Adapt for package snapshots |
| carts | DEPRECATE | Not needed for gym platform |
| galleries | DEPRECATE | Replace with gallery table for gym |
| discounts | KEEP + EXTEND | Add fixed amount, per-user limits |
| notifications | KEEP | Standard Laravel |
| doctors | DEPRECATE | Legacy unrelated table |
| c_o_f_e_s | DEPRECATE | Legacy unrelated table |

### Existing Models
| Model | Status | Notes |
|-------|--------|-------|
| User | EXTEND | Add relationships, status checks, role checks |
| Cart | DEPRECATE | Not needed |
| Discount | KEEP + EXTEND | Add type field, per-user limits |
| Food | DEPRECATE | Legacy products |
| Gallery | DEPRECATE | Will be replaced |
| Order | KEEP + EXTEND | Adapt for gym |
| OrderItem | KEEP + EXTEND | Adapt for snapshots |

### Existing Controllers — Will Decompose
- AuthController (web) → KEEP for login/register
- AdminController → DECOMPOSE into many admin controllers
- HomeController → REPLACE with gym HomeController
- PageController → REPLACE with gym PageController
- DiscountController (web) → KEEP + EXTEND
- CartController (web) → DEPRECATE
- AdminNotificationController → KEEP + EXTEND

### Existing API Controllers — Will Keep + Add
All existing API V1 controllers will be kept for backward compatibility.
New gym-specific endpoints added alongside.

### Existing Tests — 75 passing
- AuthTest (12 tests) → KEEP
- CartTest (11 tests) → KEEP (legacy compatibility)
- OrderTest (13 tests) → KEEP + EXTEND
- ProductTest (12 tests) → KEEP (legacy)
- AdminTest (14 tests) → KEEP + EXTEND
- NotificationTest (10 tests) → KEEP + EXTEND
- HealthTest (2 tests) → KEEP

### Middleware
| Alias | Class | Status |
|-------|-------|--------|
| admin | AdminMiddleware | KEEP + EXTEND to support granular roles |
| auth | Authenticate | KEEP |
| guest | RedirectIfAuthenticated | KEEP |

### Existing Frontend
- Layout: `layouts/app.blade.php` — skeleton, needs complete rebuild
- Auth views: login, register, forgot-password, reset-password — KEEP + rebrand
- Admin views: full CRUD dashboard — KEEP + rebrand for gym
- All page stubs: skeleton only — REBUILD for gym

### Existing CSS/JS
- `resources/css/app.css` — 847 lines, extend with gym theme
- `resources/js/app.js` — entry point
- `resources/js/cart.js` — KEEP for reference, deprecate cart functionality
- `resources/js/homepage.js` — KEEP carousel logic
- `resources/js/admin-search.js` — KEEP
- `resources/js/notifications.js` — KEEP
- `tailwind.config.js` — EXTEND with gym theme
- `webpack.mix.js` — EXTEND with new entry points

## Migration Risks
1. Must not break existing e-commerce routes during transition
2. Existing `orders` table has legacy data — additive migrations only
3. `food` table has no foreign keys to other tables — safe to deprecate
4. `users.role` is a simple string — extend carefully

## Security Risks
1. No CSRF on API routes (correct — Sanctum handles it)
2. APP_KEY exposed in .env — regenerate for production
3. No rate limiting on web routes (only API)
4. Sanctum tokens never expire by default
5. CORS allows all origins — lock down for production

## Implementation Order
1. ✅ Repository audit (this document)
2. Database migrations (all new tables)
3. Models + relationships
4. Services layer
5. Middleware + Policies
6. Form Requests
7. Events + Listeners + Jobs
8. Web Routes + Controllers
9. Blade Views (Public → Member → Admin)
10. API Routes + Controllers + Resources
11. CSS + JS
12. Seeders + Factories
13. Tests
14. Documentation
15. Final verification

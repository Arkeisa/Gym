# Removed Frontend Files

This document records all files that were removed during the conversion from a full-stack Laravel application to an API-only backend.

## Summary

| Category                    | Files Removed |
|-----------------------------|---------------|
| Blade templates (resources/views/) | 30  |
| JavaScript (resources/js/)  | 6             |
| CSS (resources/css/)        | 1             |
| Compiled assets (public/js/) | 10           |
| Compiled CSS (public/css/)  | 2             |
| Fonts (public/fonts/)       | 4             |
| Product images (public/food_img/) | 10    |
| Gallery images (public/images/) | 8         |
| Build config files          | 4             |
| Old controllers             | 7             |
| Config files                | 1             |
| Test files                  | 4             |
| Reference docs              | 2             |
| **Total**                   | **89**        |

---

## Blade Templates (resources/views/)

### Admin Panel

| File | Description |
|------|-------------|
| `resources/views/admin/add_food.blade.php` | Add new product form |
| `resources/views/admin/discount_list.blade.php` | Discount codes listing |
| `resources/views/admin/edit_discount.blade.php` | Edit discount form |
| `resources/views/admin/edit_user.blade.php` | Edit user form |
| `resources/views/admin/gallery.blade.php` | Gallery management |
| `resources/views/admin/header.blade.php` | Admin header partial |
| `resources/views/admin/order.blade.php` | Order detail view |
| `resources/views/admin/show_food.blade.php` | Product detail view |
| `resources/views/admin/sidebar.blade.php` | Admin sidebar partial |
| `resources/views/admin/update_food.blade.php` | Edit product form |
| `resources/views/admin/user_info.blade.php` | User info panel |
| `resources/views/admin/user_list.blade.php` | User listing |
| `resources/views/admin/user_order.blade.php` | User order history |

### Authentication Views

| File | Description |
|------|-------------|
| `resources/views/auth/forgot-password.blade.php` | Forgot password form |
| `resources/views/auth/login.blade.php` | Login form |
| `resources/views/auth/register.blade.php` | Registration form |
| `resources/views/auth/reset-password.blade.php` | Reset password form |

### Frontend Pages

| File | Description |
|------|-------------|
| `resources/views/cart.blade.php` | Shopping cart page |
| `resources/views/pages/aboutus.blade.php` | About us page |
| `resources/views/pages/categories.blade.php` | Categories listing |
| `resources/views/pages/category.blade.php` | Single category page |
| `resources/views/pages/contact.blade.php` | Contact page |
| `resources/views/pages/dashboardpage.blade.php` | User dashboard |
| `resources/views/pages/laws.blade.php` | Legal/policy page |
| `resources/views/pages/payment.blade.php` | Payment page |
| `resources/views/pages/products.blade.php` | Products listing |
| `resources/views/pages/terms.blade.php` | Terms of service |

### Layout and Components

| File | Description |
|------|-------------|
| `resources/views/layouts/app.blade.php` | Main application layout |
| `resources/views/components/auth-header.blade.php` | Auth header component |
| `resources/views/components/validation-errors.blade.php` | Validation error component |
| `resources/views/welcome.blade.php` | Welcome/home page |

---

## JavaScript (resources/js/)

| File | Description |
|------|-------------|
| `resources/js/app.js` | Main application entry point |
| `resources/js/bootstrap.js` | Laravel Echo/Pusher bootstrap |
| `resources/js/cart.js` | Shopping cart logic |
| `resources/js/homepage.js` | Homepage interactivity |
| `resources/js/admin-search.js` | Admin panel search functionality |
| `resources/js/notifications.js` | Real-time notifications |

---

## CSS (resources/css/)

| File | Description |
|------|-------------|
| `resources/css/app.css` | Main stylesheet (Tailwind CSS) |

---

## Compiled Assets (public/)

### JavaScript

| File | Description |
|------|-------------|
| `public/js/app.js` | Compiled application JS |
| `public/js/app.js.map` | Source map |
| `public/js/app.js.LICENSE.txt` | License notices |
| `public/js/948.js` | Code-split chunk |
| `public/js/cart.js` | Compiled cart JS |
| `public/js/cart.js.map` | Source map |
| `public/js/cart.js.LICENSE.txt` | License notices |
| `public/js/homepage.js` | Compiled homepage JS |
| `public/js/homepage.js.map` | Source map |
| `public/js/admin-search.js` | Compiled admin search JS |
| `public/js/admin-search.js.map` | Source map |

### CSS

| File | Description |
|------|-------------|
| `public/css/app.css` | Compiled Tailwind CSS |
| `public/css/app.css.map` | Source map |

### Fonts

| File | Description |
|------|-------------|
| `public/fonts/HAKAZA.TTF` | Custom font |
| `public/fonts/Nabi.ttf` | Custom font |
| `public/fonts/W_parvaz.TTF` | Custom Persian font |
| `public/fonts/arvahonafedah.ttf` | Custom font |

### Other

| File | Description |
|------|-------------|
| `public/mix-manifest.json` | Laravel Mix manifest |
| `public/images/thumb-fallback.png` | Fallback thumbnail image |

---

## Product Images (public/food_img/)

These are the original product images that were stored in the public directory. Note: the `storage/` directory images (if any) are preserved separately.

| File |
|------|
| `public/food_img/1784022903.jpg` |
| `public/food_img/1784109706.png` |
| `public/food_img/1784109799.png` |
| `public/food_img/1784316351.jpg` |
| `public/food_img/1784316398.jpg` |
| `public/food_img/1784316426.jpg` |
| `public/food_img/1784316467.jpg` |
| `public/food_img/1784316683.jpg` |
| `public/food_img/1784317229.jpg` |
| `public/food_img/1784384044.jpg` |

> **Note:** Product images in `public/food_img/` are uploaded data. If the database still references these paths, they will need to be re-seeded or migrated to a cloud storage solution.

---

## Gallery Images (public/images/gallery/)

| File |
|------|
| `public/images/gallery/1784101407.png` |
| `public/images/gallery/1784106548.png` |
| `public/images/gallery/1784106695.png` |
| `public/images/gallery/1784106748.png` |
| `public/images/gallery/1784115791_6a57724fef4df.jpg` |
| `public/images/gallery/1784117329_6a577851a9c74.jpg` |
| `public/images/gallery/1784317509_6a5a8645a1854.jpg` |

---

## Build Configuration Files

| File | Description |
|------|-------------|
| `webpack.mix.js` | Laravel Mix build configuration |
| `tailwind.config.js` | Tailwind CSS configuration |
| `postcss.config.js` | PostCSS configuration |
| `package.json` | Node.js dependencies |
| `package-lock.json` | Node.js lock file |

---

## Old Controllers (app/Http/Controllers/)

These were the original full-stack controllers that handled web routes, session-based auth, and Blade rendering. They have been replaced by the API controllers under `app/Http/Controllers/Api/V1/`.

| File | Replaced By |
|------|-------------|
| `app/Http/Controllers/AdminController.php` | `app/Http/Controllers/Api/V1/Admin/` (ProductController, OrderController, UserController, DiscountController, GalleryController, NotificationController) |
| `app/Http/Controllers/AdminNotificationController.php` | `app/Http/Controllers/Api/V1/Admin/NotificationController.php` |
| `app/Http/Controllers/AuthController.php` | `app/Http/Controllers/Api/V1/AuthController.php` |
| `app/Http/Controllers/CartController.php` | `app/Http/Controllers/Api/V1/CartController.php` |
| `app/Http/Controllers/DiscountController.php` | `app/Http/Controllers/Api/V1/DiscountController.php` |
| `app/Http/Controllers/HomeController.php` | Removed (homepage is now a frontend responsibility) |
| `app/Http/Controllers/PageController.php` | Removed (all page rendering moved to frontend) |

---

## Configuration Files

| File | Description |
|------|-------------|
| `config/view.php` | View configuration (not needed for API-only mode, but its absence may cause issues with some artisan commands) |

---

## Test Files

The following feature tests were removed as they tested the original full-stack functionality:

| File | Description |
|------|-------------|
| `tests/Feature/AdminDashboardTest.php` | Admin dashboard rendering tests |
| `tests/Feature/AdminNotificationTest.php` | Admin notification tests |
| `tests/Feature/ExampleTest.php` | Default Laravel example test |
| `tests/Feature/ImprovementsTest.php` | Custom improvement tests |

New API-focused test files have been added in their place (see `tests/Feature/`).

---

## Reference Documents

| File | Description |
|------|-------------|
| `api-references.txt` | Original API reference notes |
| `api-references-app.txt` | Application-specific API reference |

---

## What Was Preserved

The following were NOT removed and remain intact:

- `app/Http/Controllers/Api/` - All new API controllers
- `app/Http/Resources/` - API resource transformers
- `app/Http/Requests/` - Form request classes (if any)
- `app/Models/` - All Eloquent models
- `app/Helpers/helpers.php` - Helper functions
- `app/Notifications/` - Notification classes
- `config/` - Configuration files (except `view.php`)
- `database/migrations/` - All database migrations
- `database/seeders/` - Database seeders
- `routes/api.php` - API route definitions
- `public/food_img/` directory structure (for new uploads)
- `public/images/gallery/` directory structure (for new uploads)
- `public/storage/` - Storage symlink
- `storage/` - Application storage (logs, cache, etc.)

# Backend Architecture

## Overview

This document describes the architecture of the Tatilat Supermarket API backend, a Laravel 9 application converted from a full-stack web app to an API-only service using Sanctum token authentication.

## Directory Structure

```
├── app/
│   ├── Console/                    # Artisan commands
│   ├── Exceptions/                 # Exception handlers
│   ├── Helpers/
│   │   └── helpers.php             # Global helper functions (persianNumber)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php      # Base controller
│   │   │   └── Api/
│   │   │       └── V1/
│   │   │           ├── AuthController.php
│   │   │           ├── CartController.php
│   │   │           ├── CategoryController.php
│   │   │           ├── DiscountController.php
│   │   │           ├── HealthController.php
│   │   │           ├── OrderController.php
│   │   │           ├── ProductController.php
│   │   │           └── Admin/
│   │   │               ├── DiscountController.php
│   │   │               ├── GalleryController.php
│   │   │               ├── NotificationController.php
│   │   │               ├── OrderController.php
│   │   │               ├── ProductController.php
│   │   │               └── UserController.php
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php # Admin role guard
│   │   │   └── ...                 # Default Laravel middleware
│   │   ├── Requests/               # Form request classes
│   │   └── Resources/              # API resource transformers
│   │       ├── CartResource.php
│   │       ├── DiscountResource.php
│   │       ├── GalleryResource.php
│   │       ├── NotificationResource.php
│   │       ├── OrderItemResource.php
│   │       ├── OrderResource.php
│   │       ├── ProductResource.php
│   │       └── UserResource.php
│   ├── Models/
│   │   ├── Cart.php
│   │   ├── Discount.php
│   │   ├── Food.php
│   │   ├── Gallery.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   └── User.php
│   ├── Notifications/
│   │   ├── NewOrderNotification.php
│   │   └── OrderConfirmedNotification.php
│   └── Providers/
│       ├── AppServiceProvider.php
│       ├── AuthServiceProvider.php
│       ├── BroadcastServiceProvider.php
│       ├── EventServiceProvider.php
│       └── RouteServiceProvider.php
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── cors.php
│   ├── database.php
│   ├── sanota.php
│   └── ...
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── food_img/                   # Product images (uploaded)
│   ├── images/gallery/             # Gallery images (uploaded)
│   ├── storage/                    # Symlink to storage/app/public
│   └── index.php
├── routes/
│   ├── api.php                     # All API routes
│   ├── web.php                     # Minimal (root JSON response only)
│   ├── channels.php
│   └── console.php
├── storage/
│   ├── app/
│   ├── framework/
│   └── logs/
├── tests/
│   ├── Feature/
│   │   ├── AdminTest.php
│   │   ├── AuthTest.php
│   │   ├── CartTest.php
│   │   ├── HealthTest.php
│   │   ├── NotificationTest.php
│   │   ├── OrderTest.php
│   │   └── ProductTest.php
│   └── Unit/
├── .env
├── artisan
├── composer.json
└── phpunit.xml
```

## Models and Relationships

### User

| Column    | Type    | Notes                          |
|-----------|---------|--------------------------------|
| id        | bigint  | Primary key                    |
| name      | string  | First name                     |
| lastname  | string  | Last name                      |
| email     | string  | Unique, used for login         |
| phone     | string  | Contact number                 |
| password  | string  | Hashed                         |
| role      | string  | `user` (default) or `admin`    |
| created_at | timestamp |                             |

**Relationships:**
- `orders()` -> `hasMany(Order::class)`

**Methods:**
- `isAdmin(): bool` - Checks if user has admin role

**Traits:** `HasApiTokens`, `HasFactory`, `Notifiable`

---

### Food (Products)

| Column    | Type    | Notes                     |
|-----------|---------|---------------------------|
| id        | bigint  | Primary key               |
| title     | string  | Product name              |
| details   | text    | Product description       |
| price     | string  | Price (stored as string)  |
| image     | string  | Path to image in `food_img/` |
| category  | string  | Category slug             |
| created_at | timestamp |                        |

**Table:** `food`

---

### Cart

| Column    | Type    | Notes                         |
|-----------|---------|-------------------------------|
| id        | bigint  | Primary key                   |
| userid    | bigint  | FK -> users.id (cascade delete) |
| title     | string  | Product title (denormalized)  |
| details   | text    | Product details (nullable)    |
| price     | string  | Price at time of add          |
| image     | string  | Image path (denormalized)     |
| quantity  | int     | Default: 1                    |
| created_at | timestamp |                           |

**Relationships:**
- `food()` -> `belongsTo(Food::class, 'title', 'title')` (linked by title)

---

### Order

| Column         | Type    | Notes                              |
|----------------|---------|-------------------------------------|
| id             | bigint  | Primary key                         |
| user_id        | bigint  | FK -> users.id                      |
| name           | string  | Customer full name                  |
| email          | string  | Customer email                      |
| phone          | string  | Customer phone                      |
| address        | text    | Delivery address                    |
| status         | string  | Default: `pending`                  |
| subtotal       | decimal | Sum of item prices before discount  |
| discount_amount | decimal | Total discount applied             |
| delivery_cost  | decimal | Delivery fee (default: 0)           |
| final_total    | decimal | subtotal - discount + delivery      |
| discount_code  | string  | Applied discount code (nullable)    |
| created_at     | timestamp |                                 |

**Relationships:**
- `user()` -> `belongsTo(User::class)`
- `items()` -> `hasMany(OrderItem::class)`

**Constants:**
- `STATUSES`: `['pending', 'preparing', 'delivering', 'canceled', 'delivered']`
- `VALID_TRANSITIONS`: State machine defining allowed status changes
- `TERMINAL_STATUSES`: `['canceled', 'delivered']`

---

### OrderItem

| Column               | Type    | Notes                     |
|-----------------------|---------|---------------------------|
| id                    | bigint  | Primary key               |
| order_id              | bigint  | FK -> orders.id (cascade) |
| title                 | string  | Product title             |
| quantity              | int     |                           |
| price                 | string  | Price after discount      |
| original_price        | string  | Price before discount     |
| discount_percentage   | int     | Discount % applied        |
| image                 | string  | Product image path        |
| created_at            | timestamp |                        |

**Relationships:**
- `order()` -> `belongsTo(Order::class)`

---

### Discount

| Column            | Type    | Notes                          |
|-------------------|---------|--------------------------------|
| id                | bigint  | Primary key                    |
| code              | string  | Unique, max 50 chars           |
| description       | text    | Nullable                       |
| percentage        | decimal(5,2) | Discount percentage     |
| start_date        | date    | Activation date                |
| end_date          | date    | Expiration date                |
| is_active         | boolean | Default: true                  |
| min_order_amount  | decimal(10,2) | Minimum order total     |
| max_uses          | int     | Max redemption count (nullable) |
| used_count        | int     | Current redemption count       |
| created_at        | timestamp |                          |

**Methods:**
- `isValid(): bool` - Active, within date range, usage limit not reached
- `canBeUsed(): bool` - Alias for `isValid()`
- `isExpired(): bool` - End date has passed
- `isUpcoming(): bool` - Start date is in the future
- `statusLabel(): string` - Human-readable status
- `statusColor(): string` - Color for status display

**Scopes:**
- `scopeValid($query)` - Filters to currently valid discounts

---

### Gallery

| Column         | Type   | Notes                          |
|----------------|--------|--------------------------------|
| id             | bigint | Primary key                    |
| details        | string | Description text               |
| image          | string | Path in `images/gallery/`      |
| title          | string | Optional title                 |
| subtitle       | string | Optional subtitle              |
| gradient       | string | CSS gradient for overlay       |
| link           | string | Custom link URL                |
| category_slug  | string | Auto-links to `/category/{slug}` |
| created_at     | timestamp |                          |

**Computed:**
- `getFrontendLinkAttribute()` - Returns `/category/{slug}`, custom link, or `/products`

## Entity Relationship Diagram

```
User ──1:N──> Order ──1:N──> OrderItem
User ──1:N──> Cart
Food (standalone)
Cart ──(by title)──> Food
Discount (standalone)
Gallery (standalone)
```

## Authentication Flow

### Token-Based Auth (Sanctum)

```
1. User sends POST /api/v1/auth/login with email + password
2. Laravel validates credentials via Auth::attempt()
3. User::createToken('auth-token') generates a Sanctum personal access token
4. Token returned as plainTextToken in response
5. Subsequent requests include: Authorization: Bearer {token}
6. 'auth:sanctum' middleware validates the token against personal_access_tokens table
7. $request->user() returns the authenticated User model
8. Logout deletes the current token: $request->user()->currentAccessToken()->delete()
```

### Registration Flow

```
1. User sends POST /api/v1/auth/register with name, lastname, email, phone, password
2. Password is hashed via Hash::make()
3. Role is set to 'user' by default
4. User created, token generated, and both returned in response
```

### Password Reset

```
1. User sends POST /api/v1/auth/forgot-password with email
2. Password::sendResetLink() uses the 'log' mailer (configurable)
3. Reset link is sent if email exists in database
```

## Authorization

### AdminMiddleware

Registered in `Kernel.php` as `'admin'` middleware alias.

```php
// app/Http/Middleware/AdminMiddleware.php
public function handle(Request $request, Closure $next)
{
    if (Auth::check() && Auth::user()->role === 'admin') {
        return $next($request);
    }
    // Returns redirect (should be JSON 403 for API)
}
```

**Applied to:** All `/api/v1/admin/*` routes via `Route::middleware('admin')`.

**Role assignment:** Users are assigned `role: 'user'` on registration. Admin role must be assigned via database or admin user management endpoint.

### Ownership Checks

Several controllers verify resource ownership:
- **Orders:** Users can only view/cancel their own orders (`order.user_id === user.id`)
- **Cart:** Cart items are scoped to the authenticated user (`cart.userid === user.id`)
- **Users:** Admins cannot demote or delete the last admin user

## API Versioning

All endpoints are prefixed with `/api/v1/` to support future API versioning.

```
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    // v1 endpoints
});
```

New API versions would be added as `v2`, `v3`, etc. under `app/Http/Controllers/Api/V2/`.

## Order Flow with State Machine

### Status Lifecycle

```
                    +-----------+
                    |  pending  |
                    +-----+-----+
                          |
              +-----------+-----------+
              |                       |
        preparing                canceled (terminal)
              |
      +-------+-------+
      |               |
 delivering        canceled (terminal)
      |
 delivered (terminal)
```

### State Transition Rules

```php
const VALID_TRANSITIONS = [
    'pending'    => ['preparing', 'canceled'],
    'preparing'  => ['delivering', 'canceled'],
    'delivering' => ['delivered', 'canceled'],
    'canceled'   => [],
    'delivered'  => [],
];
```

### Order Placement Flow

```
1. User sends POST /api/v1/orders with address + optional discount_code
2. Cart items fetched for the user
3. Cart validation: return 422 if empty
4. Discount validation (if code provided):
   a. Code exists? -> 404
   b. Is active? -> 422
   c. Within date range? -> 422
   d. Usage limit not reached? -> 422
   e. Minimum order amount met? -> 422
5. DB transaction begins:
   a. Calculate subtotal from cart items
   b. Apply discount percentage per line item
   c. Calculate final_total = subtotal - discount_amount + delivery_cost
   d. Create Order record
   e. Create OrderItem records for each cart item
   f. Increment discount used_count
   g. Clear user's cart
6. Transaction committed
7. NewOrderNotification sent to all admin users
8. Order with items returned in response
```

### User Cancellation Flow

```
1. User sends POST /api/v1/orders/{id}/cancel
2. Order ownership verified (user_id matches)
3. Status check: must be 'pending' or 'preparing'
4. Time check: must be within 5 minutes of creation
5. Status updated to 'canceled'
```

### Admin Status Update Flow

```
1. Admin sends PATCH /api/v1/admin/orders/{id}/status
2. Order found
3. Transition validation via $order->canTransitionTo($newStatus)
4. Status updated
5. Updated order with items and user returned
```

## Discount Validation

The `DiscountController::validateCode()` method performs a multi-step validation:

1. **Existence** - Code exists in `discounts` table
2. **Active status** - `is_active` is true
3. **Start date** - Current date >= `start_date`
4. **End date** - Current date <= `end_date`
5. **Usage limit** - `used_count < max_uses` (if max_uses is set)
6. **Minimum order** - Order subtotal >= `min_order_amount` (if set)

On successful order placement, `used_count` is incremented atomically.

## File Management

### Product Images

- **Upload path:** `public/food_img/`
- **Naming:** `{timestamp}_{original_filename}`
- **Allowed types:** jpeg, png, jpg, gif, webp
- **Max size:** 2MB
- **Old file deletion:** On update or delete, the previous image file is removed from disk

### Gallery Images

- **Upload path:** `public/images/gallery/`
- **Naming:** `{timestamp}_{original_filename}`
- **Allowed types:** jpeg, png, jpg, gif, webp
- **Max size:** 2MB
- **Old file deletion:** On delete, the image file is removed from disk

### Storage Symlink

Run `php artisan storage:link` to create `public/storage -> storage/app/public`.

## Error Handling

All API responses use a consistent JSON format:

```php
// Success
response()->json([
    'success' => true,
    'message' => 'Operation completed.',
    'data' => $result,
], 200);

// Error
response()->json([
    'success' => false,
    'message' => 'Error description.',
], 4xx);
```

### HTTP Status Codes Used

| Code | Usage                                           |
|------|-------------------------------------------------|
| 200  | Successful operations                           |
| 201  | Resource created (register, add to cart, create) |
| 401  | Invalid credentials, unauthenticated             |
| 403  | Unauthorized (not your resource)                |
| 404  | Resource not found                              |
| 422  | Validation error, business rule violation        |
| 500  | Server error (order placement failure)           |

### Validation Errors

Laravel's built-in validation returns:

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password must be at least 6 characters."]
    }
}
```

## CORS Configuration

Located at `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_methods' => ['*'],
'allowed_origins' => ['*'],
'allowed_headers' => ['*'],
'supports_credentials' => false,
```

**Current state:** Allows all origins (development mode). Restrict `allowed_origins` to specific frontend domains before production deployment.

### Production CORS Example

```php
'allowed_origins' => [
    'https://your-frontend.com',
    'https://admin.your-frontend.com',
],
'supports_credentials' => true,  // If using cookies for Sanctum SPA auth
```

## Rate Limiting

| Middleware                          | Limit                   | Applied To                   |
|-------------------------------------|-------------------------|------------------------------|
| `throttle:5,1`                     | 5 requests/minute       | register, login, forgot-password |
| `throttle:api` (default)           | 60 requests/minute      | All API routes               |

Rate limiting is configured in `RouteServiceProvider.php`:

```php
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
});
```

## Notifications

### NewOrderNotification

- **Type:** Database notification
- **Recipients:** All users with `role: 'admin'`
- **Triggered:** When any user places a new order
- **Data:**
  ```php
  [
      'order_id' => $order->id,
      'order_number' => $order->id,
      'customer_name' => $order->name,
      'title' => 'سفارش جدید ثبت شد',
      'message' => 'سفارش شماره {persian_id} توسط {customer} ثبت شده...',
      'status' => $order->status,
      'total' => $order->final_total,
      'items_count' => $order->items_count,
  ]
  ```

### Admin Notification Management

- `GET /api/v1/admin/notifications/unread-count` - Count of unread notifications
- `GET /api/v1/admin/notifications/unseen-order-ids` - Order IDs from unread notifications
- `POST /api/v1/admin/notifications/order/{id}/mark-reviewed` - Mark notification as read

## Database Migrations

16 migration files covering:

| Migration | Description |
|-----------|-------------|
| `create_users_table` | Users with role, name, lastname, email, phone |
| `create_password_resets_table` | Password reset tokens |
| `create_failed_jobs_table` | Failed job tracking |
| `create_personal_access_tokens_table` | Sanctum tokens |
| `create_food_table` | Products |
| `create_orders_table` | Orders (original single-item format) |
| `create_carts_table` | Shopping cart items |
| `create_galleries_table` | Gallery/banner items |
| `create_discounts_table` | Discount codes |
| `add_original_price_to_orders_table` | Order price columns |
| `add_promo_fields_to_galleries_table` | Gallery title, subtitle, gradient |
| `add_category_id_to_galleries_table` | Gallery category_slug, link |
| `create_order_items_table_and_restructure_orders` | Order items + restructure orders |
| `create_notifications_table` | Laravel notifications table |
| `create_c_o_f_e_s_table` | Legacy table (unused by API) |
| `create_doctors_table` | Legacy table (unused by API) |

## Helper Functions

### `persianNumber(int $number): string`

Converts digits to Persian/Arabic numerals. Used in notification messages.

```php
persianNumber(123); // Returns "۱۲۳"
```

## Service Providers

| Provider | Purpose |
|----------|---------|
| `AppServiceProvider` | Application bootstrapping |
| `AuthServiceProvider` | Auth/policy registration |
| `BroadcastServiceProvider` | WebSocket broadcasting (disabled) |
| `EventServiceProvider` | Event/listener registration |
| `RouteServiceProvider` | Route loading, rate limiting, API prefix |

# Tatilat Supermarket API Documentation

## Overview

Tatilat Supermarket API is a RESTful backend service for the Tatilat Supermarket e-commerce platform. It provides product browsing, cart management, order placement, discount handling, and full admin management capabilities.

## Tech Stack

- **Framework:** Laravel 9
- **Language:** PHP 8.0+
- **Authentication:** Laravel Sanctum (token-based)
- **Database:** MySQL
- **CORS:** fruitcake/laravel-cors
- **Date Handling:** morilog/jalali (Jalali calendar support)

## Installation

```bash
# Clone the repository
git clone <repository-url>

# Install PHP dependencies
composer install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env, then run migrations
php artisan migrate

# Create storage symlink for file access
php artisan storage:link

# Start the development server
php artisan serve
```

The API will be available at `http://localhost:8000/api`.

## Authentication

Authentication uses **Laravel Sanctum** token-based authentication.

### Obtaining a Token

Authenticate via `POST /api/v1/auth/login` or register via `POST /api/v1/auth/register`. Both responses include a `token` field.

### Using the Token

Include the token in the `Authorization` header for all authenticated requests:

```
Authorization: Bearer {your_token_here}
```

### Token Lifecycle

- Tokens are created on login/register
- `POST /api/v1/auth/logout` revokes the current token
- Tokens persist until explicitly revoked

## Response Format

All API responses follow a consistent JSON structure:

### Success Response

```json
{
    "success": true,
    "message": "Operation completed successfully.",
    "data": { ... }
}
```

### Error Response

```json
{
    "success": false,
    "message": "Error description."
}
```

### Validation Error Response

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "field": ["Error message for this field."]
    }
}
```

### Paginated Response

```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [ ... ],
        "first_page_url": "...",
        "from": 1,
        "last_page": 5,
        "last_page_url": "...",
        "next_page_url": "...",
        "path": "...",
        "per_page": 15,
        "prev_page_url": null,
        "to": 15,
        "total": 73
    }
}
```

## Rate Limiting

Public authentication endpoints (`register`, `login`, `forgot-password`) are rate-limited to **5 requests per minute** per IP.

General API rate limit: **60 requests per minute** per authenticated user.

---

## Endpoints

### Public Endpoints

#### Health Check

```
GET /api/health
```

**Response (200):**

```json
{
    "success": true,
    "message": "API is running.",
    "data": {
        "service": "supermarket-api",
        "status": "healthy"
    }
}
```

---

#### Register

```
POST /api/v1/auth/register
```

Rate limited: 5 requests/minute.

**Request Body (JSON or form-data):**

| Field                | Type   | Required | Rules                        |
|----------------------|--------|----------|------------------------------|
| `name`               | string | Yes      | Required, max 255            |
| `lastname`           | string | Yes      | Required, max 255            |
| `email`              | string | Yes      | Required, valid email, unique |
| `phone`              | string | Yes      | Required, max 255            |
| `password`           | string | Yes      | Required, min 6, confirmed   |
| `password_confirmation` | string | Yes  | Must match password          |

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Ahmad",
    "lastname": "Mohammadi",
    "email": "ahmad@example.com",
    "phone": "09121234567",
    "password": "secret123",
    "password_confirmation": "secret123"
  }'
```

**Response (201):**

```json
{
    "success": true,
    "message": "Registration successful.",
    "data": {
        "token": "1|abc123...",
        "user": {
            "id": 1,
            "name": "Ahmad",
            "lastname": "Mohammadi",
            "email": "ahmad@example.com",
            "phone": "09121234567",
            "role": "user",
            "created_at": "2026-07-15T12:00:00.000000Z"
        }
    }
}
```

---

#### Login

```
POST /api/v1/auth/login
```

Rate limited: 5 requests/minute.

**Request Body:**

| Field      | Type   | Required |
|------------|--------|----------|
| `email`    | string | Yes      |
| `password` | string | Yes      |

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email": "ahmad@example.com", "password": "secret123"}'
```

**Response (200):**

```json
{
    "success": true,
    "message": "Login successful.",
    "data": {
        "token": "2|def456...",
        "user": {
            "id": 1,
            "name": "Ahmad",
            "lastname": "Mohammadi",
            "email": "ahmad@example.com",
            "phone": "09121234567",
            "role": "user",
            "created_at": "2026-07-15T12:00:00.000000Z"
        }
    }
}
```

**Error Response (401):**

```json
{
    "success": false,
    "message": "Invalid credentials."
}
```

---

#### Forgot Password

```
POST /api/v1/auth/forgot-password
```

Rate limited: 5 requests/minute.

**Request Body:**

| Field   | Type   | Required |
|---------|--------|----------|
| `email` | string | Yes      |

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/forgot-password \
  -H "Content-Type: application/json" \
  -d '{"email": "ahmad@example.com"}'
```

**Response (200):**

```json
{
    "success": true,
    "message": "Password reset link sent to your email."
}
```

---

### Authenticated User Endpoints

All endpoints below require the `Authorization: Bearer {token}` header.

---

#### Logout

```
POST /api/v1/auth/logout
```

Revokes the current access token.

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/logout \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "message": "Logged out successfully."
}
```

---

#### Get Current User

```
GET /api/v1/auth/me
```

**Example curl:**

```bash
curl http://localhost:8000/api/v1/auth/me \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Ahmad",
        "lastname": "Mohammadi",
        "email": "ahmad@example.com",
        "phone": "09121234567",
        "role": "user",
        "created_at": "2026-07-15T12:00:00.000000Z"
    }
}
```

---

#### Update Profile

```
PUT /api/v1/auth/profile
```

**Request Body (all fields optional):**

| Field      | Type   | Required |
|------------|--------|----------|
| `name`     | string | No       |
| `lastname` | string | No       |
| `email`    | string | No       |
| `phone`    | string | No       |

**Example curl:**

```bash
curl -X PUT http://localhost:8000/api/v1/auth/profile \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{"name": "Ahmad", "phone": "09351234567"}'
```

**Response (200):**

```json
{
    "success": true,
    "message": "Profile updated successfully.",
    "data": {
        "id": 1,
        "name": "Ahmad",
        "lastname": "Mohammadi",
        "email": "ahmad@example.com",
        "phone": "09351234567",
        "role": "user",
        "created_at": "2026-07-15T12:00:00.000000Z"
    }
}
```

---

#### Change Password

```
PUT /api/v1/auth/password
```

**Request Body:**

| Field               | Type   | Required |
|---------------------|--------|----------|
| `current_password`  | string | Yes      |
| `password`          | string | Yes (min 6) |
| `password_confirmation` | string | Yes  |

**Example curl:**

```bash
curl -X PUT http://localhost:8000/api/v1/auth/password \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{
    "current_password": "secret123",
    "password": "newsecret456",
    "password_confirmation": "newsecret456"
  }'
```

**Response (200):**

```json
{
    "success": true,
    "message": "Password changed successfully."
}
```

**Error Response (422):**

```json
{
    "success": false,
    "message": "Current password is incorrect."
}
```

---

#### List Products

```
GET /api/v1/products
```

**Query Parameters:**

| Parameter      | Type   | Default      | Description                                     |
|----------------|--------|--------------|-------------------------------------------------|
| `search`       | string | null         | Search by title or details                       |
| `category`     | string | null         | Filter by category slug                          |
| `sort_by`      | string | `created_at` | Sort field: `title`, `price`, `created_at`, `category` |
| `sort_direction` | string | `desc`     | Sort direction: `asc` or `desc`                  |
| `per_page`     | int    | 15           | Results per page                                 |

**Example curl:**

```bash
curl "http://localhost:8000/api/v1/products?search=whey&category=supplements&sort_by=price&sort_direction=asc&per_page=10" \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "title": "Whey Protein Isolate",
                "details": "Premium whey protein isolate, 2.27kg",
                "price": "890000",
                "category": "supplements",
                "image": "http://localhost:8000/storage/food_img/product1.jpg",
                "created_at": "2026-07-15T12:00:00.000000Z"
            }
        ],
        "per_page": 10,
        "total": 25
    }
}
```

---

#### Get Single Product

```
GET /api/v1/products/{id}
```

**Example curl:**

```bash
curl http://localhost:8000/api/v1/products/1 \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Whey Protein Isolate",
        "details": "Premium whey protein isolate, 2.27kg",
        "price": "890000",
        "category": "supplements",
        "image": "http://localhost:8000/storage/food_img/product1.jpg",
        "created_at": "2026-07-15T12:00:00.000000Z"
    }
}
```

**Error Response (404):**

```json
{
    "success": false,
    "message": "Product not found."
}
```

---

#### List Categories

```
GET /api/v1/categories
```

**Example curl:**

```bash
curl http://localhost:8000/api/v1/categories \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "data": [
        {
            "icon": "bx bx-dumbbell",
            "name": "Supplements",
            "slug": "supplements",
            "description": "Whey protein, creatine, BCAAs, and more"
        },
        {
            "icon": "bx bx-food",
            "name": "Healthy Food",
            "slug": "healthy-food",
            "description": "Meal prep, protein bars, and healthy snacks"
        },
        {
            "icon": "bx bx-capsule",
            "name": "Vitamins",
            "slug": "vitamins",
            "description": "Multivitamins, fish oil, and essential nutrients"
        },
        {
            "icon": "bx bx-run",
            "name": "Accessories",
            "slug": "accessories",
            "description": "Shakers, gloves, belts, and gym gear"
        },
        {
            "icon": "bx bx-heart",
            "name": "Pre-Workout",
            "slug": "pre-workout",
            "description": "Energy boosters and performance formulas"
        },
        {
            "icon": "bx bx-spa",
            "name": "Recovery",
            "slug": "recovery",
            "description": "BCAAs, glutamine, and post-workout recovery"
        }
    ]
}
```

---

#### Get Cart

```
GET /api/v1/cart
```

**Example curl:**

```bash
curl http://localhost:8000/api/v1/cart \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "userid": 1,
            "title": "Whey Protein Isolate",
            "details": "Premium whey protein isolate, 2.27kg",
            "price": "890000",
            "image": "food_img/product1.jpg",
            "quantity": 2,
            "food_id": 1,
            "food": { "id": 1, "title": "Whey Protein Isolate", "..." : "..." }
        }
    ]
}
```

---

#### Add to Cart

```
POST /api/v1/cart/add/{foodId}
```

If the product already exists in the cart, the quantity is incremented by 1.

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/cart/add/1 \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (201):**

```json
{
    "success": true,
    "message": "Item added to cart.",
    "data": {
        "id": 1,
        "userid": 1,
        "title": "Whey Protein Isolate",
        "details": "Premium whey protein isolate, 2.27kg",
        "price": "890000",
        "image": "food_img/product1.jpg",
        "quantity": 1
    }
}
```

**Response (200) - existing item:**

```json
{
    "success": true,
    "message": "Cart item quantity updated.",
    "data": { "..." : "..." }
}
```

---

#### Update Cart Item Quantity

```
PUT /api/v1/cart/{id}
```

**Request Body:**

| Field      | Type | Required |
|------------|------|----------|
| `quantity` | int  | Yes (min: 1) |

**Example curl:**

```bash
curl -X PUT http://localhost:8000/api/v1/cart/1 \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{"quantity": 3}'
```

**Response (200):**

```json
{
    "success": true,
    "message": "Cart item updated.",
    "data": { "..." : "..." }
}
```

---

#### Remove Cart Item

```
DELETE /api/v1/cart/{id}
```

If the item quantity is greater than 1, it decrements by 1. If quantity is 1, the item is deleted.

**Example curl:**

```bash
curl -X DELETE http://localhost:8000/api/v1/cart/1 \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "message": "Cart item quantity decreased."
}
```

or

```json
{
    "success": true,
    "message": "Item removed from cart."
}
```

---

#### Clear Cart

```
DELETE /api/v1/cart
```

Removes all items from the authenticated user's cart.

**Example curl:**

```bash
curl -X DELETE http://localhost:8000/api/v1/cart \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "message": "Cart cleared successfully."
}
```

---

#### List Orders

```
GET /api/v1/orders
```

**Query Parameters:**

| Parameter  | Type | Default | Description          |
|------------|------|---------|----------------------|
| `per_page` | int  | 15      | Results per page     |

**Example curl:**

```bash
curl "http://localhost:8000/api/v1/orders?per_page=10" \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):** Paginated order list with `items` relation loaded.

---

#### Get Single Order

```
GET /api/v1/orders/{id}
```

Returns 403 if the order belongs to another user.

**Example curl:**

```bash
curl http://localhost:8000/api/v1/orders/1 \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "data": {
        "id": 1,
        "user_id": 1,
        "name": "Ahmad Mohammadi",
        "email": "ahmad@example.com",
        "phone": "09121234567",
        "address": "Tehran, Valiasr St, No 123",
        "status": "pending",
        "subtotal": 1780000,
        "discount_amount": 178000,
        "delivery_cost": 0,
        "final_total": 1602000,
        "discount_code": "SUMMER10",
        "items": [
            {
                "id": 1,
                "title": "Whey Protein Isolate",
                "quantity": 2,
                "price": "801000",
                "original_price": "890000",
                "discount_percentage": 10,
                "image": "food_img/product1.jpg",
                "line_total": 1602000
            }
        ],
        "created_at": "2026-07-15T12:00:00.000000Z"
    }
}
```

---

#### Place Order

```
POST /api/v1/orders
```

Creates an order from the user's current cart. The cart is cleared after successful order placement. Admin users receive a database notification for new orders.

**Request Body:**

| Field           | Type   | Required | Description                  |
|-----------------|--------|----------|------------------------------|
| `address`       | string | Yes      | Delivery address (min 10 chars) |
| `discount_code` | string | No       | Valid discount code           |

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/orders \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{
    "address": "Tehran, Valiasr St, No 123, Apt 5",
    "discount_code": "SUMMER10"
  }'
```

**Response (201):**

```json
{
    "success": true,
    "message": "Order placed successfully.",
    "data": {
        "id": 1,
        "user_id": 1,
        "name": "Ahmad Mohammadi",
        "status": "pending",
        "subtotal": 1780000,
        "discount_amount": 178000,
        "delivery_cost": 0,
        "final_total": 1602000,
        "discount_code": "SUMMER10",
        "items": [ "..." ],
        "created_at": "2026-07-15T12:00:00.000000Z"
    }
}
```

**Error Responses:**

- `422` - Cart is empty
- `404` - Discount code not found
- `422` - Discount code is inactive, expired, or usage limit reached
- `422` - Minimum order amount not met

---

#### Cancel Order

```
POST /api/v1/orders/{id}/cancel
```

Orders can only be canceled if:
- The order belongs to the authenticated user
- The order status is `pending` or `preparing`
- The order was created within the last 5 minutes

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/orders/1/cancel \
  -H "Authorization: Bearer 1|abc123..."
```

**Response (200):**

```json
{
    "success": true,
    "message": "Order canceled successfully.",
    "data": { "..." : "..." }
}
```

**Error Responses:**

- `403` - Unauthorized (not your order)
- `422` - Order cannot be canceled (wrong status or window expired)

---

#### Validate Discount Code

```
POST /api/v1/discounts/validate
```

**Request Body:**

| Field      | Type   | Required |
|------------|--------|----------|
| `code`     | string | Yes      |
| `subtotal` | number | Yes      |

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/discounts/validate \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{"code": "SUMMER10", "subtotal": 500000}'
```

**Response (200):**

```json
{
    "success": true,
    "message": "Discount code is valid.",
    "data": {
        "code": "SUMMER10",
        "percentage": 10.00,
        "description": "Summer sale - 10% off"
    }
}
```

**Error Responses:**

- `404` - Discount code not found
- `422` - Inactive, expired, usage limit reached, or minimum amount not met

---

### Admin Endpoints

All admin endpoints require `Authorization: Bearer {token}` and the authenticated user must have `role: admin`.

---

#### List Products (Admin)

```
GET /api/v1/admin/products
```

**Query Parameters:**

| Parameter  | Type | Default | Description      |
|------------|------|---------|------------------|
| `per_page` | int  | 15      | Results per page |

---

#### Create Product

```
POST /api/v1/admin/products
```

Content-Type: `multipart/form-data`

| Field       | Type   | Required | Rules                                  |
|-------------|--------|----------|----------------------------------------|
| `title`     | string | Yes      | Max 255                                |
| `details`   | string | No       |                                        |
| `price`     | number | Yes      | Min 0                                  |
| `category`  | string | No       |                                        |
| `image`     | file   | Yes      | Image, jpeg/png/jpg/gif/webp, max 2MB |

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/admin/products \
  -H "Authorization: Bearer {admin_token}" \
  -F "title=Creatine Monohydrate" \
  -F "details=500g pure creatine" \
  -F "price=350000" \
  -F "category=supplements" \
  -F "image=@/path/to/product.jpg"
```

**Response (201):**

```json
{
    "success": true,
    "message": "Product created successfully.",
    "data": {
        "id": 2,
        "title": "Creatine Monohydrate",
        "details": "500g pure creatine",
        "price": "350000",
        "category": "supplements",
        "image": "http://localhost:8000/storage/food_img/1721052000_product.jpg",
        "created_at": "2026-07-15T12:00:00.000000Z"
    }
}
```

---

#### Update Product

```
PUT /api/v1/admin/products/{id}
```

Content-Type: `multipart/form-data`

All fields optional. Image is replaced if a new one is uploaded (old file is deleted from disk).

**Example curl:**

```bash
curl -X PUT http://localhost:8000/api/v1/admin/products/2 \
  -H "Authorization: Bearer {admin_token}" \
  -F "title=Creatine Monohydrate 1kg" \
  -F "price=550000"
```

---

#### Delete Product

```
DELETE /api/v1/admin/products/{id}
```

Deletes the product and its image file from disk.

**Example curl:**

```bash
curl -X DELETE http://localhost:8000/api/v1/admin/products/2 \
  -H "Authorization: Bearer {admin_token}"
```

---

#### List Orders (Admin)

```
GET /api/v1/admin/orders
```

**Query Parameters:**

| Parameter  | Type   | Default | Description                                  |
|------------|--------|---------|----------------------------------------------|
| `status`   | string | null    | Filter by status: `pending`, `preparing`, `delivering`, `canceled`, `delivered` |
| `per_page` | int    | 15      | Results per page                             |

**Example curl:**

```bash
curl "http://localhost:8000/api/v1/admin/orders?status=pending&per_page=20" \
  -H "Authorization: Bearer {admin_token}"
```

---

#### Get Single Order (Admin)

```
GET /api/v1/admin/orders/{id}
```

Returns order with `items` and `user` relations loaded.

---

#### Update Order Status

```
PATCH /api/v1/admin/orders/{id}/status
```

**Request Body:**

| Field    | Type   | Required | Allowed Values                                                    |
|----------|--------|----------|-------------------------------------------------------------------|
| `status` | string | Yes      | `preparing`, `delivering`, `delivered`, `canceled` (depends on current status) |

**Status Transition Rules:**

```
pending    -> preparing, canceled
preparing  -> delivering, canceled
delivering -> delivered, canceled
canceled   -> (terminal)
delivered  -> (terminal)
```

**Example curl:**

```bash
curl -X PATCH http://localhost:8000/api/v1/admin/orders/1/status \
  -H "Authorization: Bearer {admin_token}" \
  -H "Content-Type: application/json" \
  -d '{"status": "preparing"}'
```

**Error Response (422):**

```json
{
    "success": false,
    "message": "Cannot transition from 'delivering' to 'preparing'."
}
```

---

#### List Users (Admin)

```
GET /api/v1/admin/users
```

**Query Parameters:**

| Parameter  | Type | Default | Description      |
|------------|------|---------|------------------|
| `per_page` | int  | 15      | Results per page |

---

#### Get Single User (Admin)

```
GET /api/v1/admin/users/{id}
```

---

#### Update User (Admin)

```
PUT /api/v1/admin/users/{id}
```

**Request Body (all fields optional):**

| Field      | Type   | Required | Notes                            |
|------------|--------|----------|----------------------------------|
| `name`     | string | No       |                                  |
| `lastname` | string | No       |                                  |
| `email`    | string | No       | Unique (except self)             |
| `phone`    | string | No       |                                  |
| `role`     | string | No       | `user` or `admin`                |
| `password` | string | No       | Min 6, will be hashed            |

The last admin cannot be demoted or deleted.

**Example curl:**

```bash
curl -X PUT http://localhost:8000/api/v1/admin/users/2 \
  -H "Authorization: Bearer {admin_token}" \
  -H "Content-Type: application/json" \
  -d '{"role": "admin"}'
```

---

#### Delete User (Admin)

```
DELETE /api/v1/admin/users/{id}
```

The last admin user cannot be deleted.

**Example curl:**

```bash
curl -X DELETE http://localhost:8000/api/v1/admin/users/2 \
  -H "Authorization: Bearer {admin_token}"
```

---

#### List Discounts (Admin)

```
GET /api/v1/admin/discounts
```

---

#### Create Discount

```
POST /api/v1/admin/discounts
```

**Request Body:**

| Field              | Type    | Required | Rules                          |
|--------------------|---------|----------|--------------------------------|
| `code`             | string  | Yes      | Unique, max 50                 |
| `description`      | string  | No       |                                |
| `percentage`       | number  | Yes      | 1-100                          |
| `start_date`       | date    | Yes      |                                |
| `end_date`         | date    | Yes      | Must be >= start_date          |
| `is_active`        | boolean | No       | Default: true                  |
| `min_order_amount` | number  | No       | Min 0                          |
| `max_uses`         | integer | No       | Min 1                          |

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/admin/discounts \
  -H "Authorization: Bearer {admin_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "code": "SUMMER10",
    "description": "Summer sale - 10% off all orders",
    "percentage": 10,
    "start_date": "2026-07-01",
    "end_date": "2026-08-31",
    "min_order_amount": 200000,
    "max_uses": 100
  }'
```

---

#### Update Discount

```
PUT /api/v1/admin/discounts/{id}
```

All fields optional. Same validation as create.

---

#### Delete Discount

```
DELETE /api/v1/admin/discounts/{id}
```

---

#### Toggle Discount Active Status

```
POST /api/v1/admin/discounts/{id}/toggle
```

Toggles the `is_active` field between `true` and `false`.

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/admin/discounts/1/toggle \
  -H "Authorization: Bearer {admin_token}"
```

**Response (200):**

```json
{
    "success": true,
    "message": "Discount status toggled successfully.",
    "data": {
        "id": 1,
        "code": "SUMMER10",
        "is_active": false,
        "..."
    }
}
```

---

#### List Gallery Items (Admin)

```
GET /api/v1/admin/gallery
```

---

#### Create Gallery Item

```
POST /api/v1/admin/gallery
```

Content-Type: `multipart/form-data`

| Field            | Type   | Required | Rules                                  |
|------------------|--------|----------|----------------------------------------|
| `title`          | string | Yes      | Max 255                                |
| `subtitle`       | string | No       |                                        |
| `details`        | string | No       |                                        |
| `gradient`       | string | No       | CSS gradient string                    |
| `link`           | string | No       | Custom link URL                        |
| `category_slug`  | string | No       | Links to `/category/{slug}`            |
| `image`          | file   | Yes      | Image, jpeg/png/jpg/gif/webp, max 2MB |

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/admin/gallery \
  -H "Authorization: Bearer {admin_token}" \
  -F "title=Summer Sale Banner" \
  -F "subtitle=Up to 30% off" \
  -F "gradient=linear-gradient(135deg, #667eea 0%, #764ba2 100%)" \
  -F "category_slug=supplements" \
  -F "image=@/path/to/banner.jpg"
```

Images are stored in `public/images/gallery/`.

---

#### Delete Gallery Item

```
DELETE /api/v1/admin/gallery/{id}
```

Deletes the item and its image file from disk.

---

#### Get Unread Notification Count

```
GET /api/v1/admin/notifications/unread-count
```

**Response (200):**

```json
{
    "success": true,
    "data": {
        "count": 3
    }
}
```

---

#### Get Unseen Order IDs

```
GET /api/v1/admin/notifications/unseen-order-ids
```

Returns the order IDs from unread `NewOrderNotification` entries.

**Response (200):**

```json
{
    "success": true,
    "data": {
        "order_ids": [5, 8, 12]
    }
}
```

---

#### Mark Order as Reviewed

```
POST /api/v1/admin/notifications/order/{orderId}/mark-reviewed
```

Marks the corresponding `NewOrderNotification` as read.

**Example curl:**

```bash
curl -X POST http://localhost:8000/api/v1/admin/notifications/order/5/mark-reviewed \
  -H "Authorization: Bearer {admin_token}"
```

**Response (200):**

```json
{
    "success": true,
    "message": "Notification marked as reviewed."
}
```

---

## Order Status Flow

```
pending -> preparing -> delivering -> delivered
   |          |            |
   v          v            v
 canceled   canceled     canceled
```

- **pending**: Order placed, awaiting admin review
- **preparing**: Admin has acknowledged and is preparing the order
- **delivering**: Order is out for delivery
- **delivered**: Order successfully delivered (terminal)
- **canceled**: Order canceled by user or admin (terminal)

### User Cancellation Rules

- Users can only cancel orders with status `pending` or `preparing`
- Cancellation window: **5 minutes** from order creation time

## File Storage

- **Product images**: `public/food_img/` (served directly)
- **Gallery images**: `public/images/gallery/`
- Run `php artisan storage:link` to create the `public/storage` symlink

## CORS Configuration

CORS is configured to allow all origins (`*`), all methods, and all headers. This is suitable for development. For production, restrict `allowed_origins` to your frontend domains in `config/cors.php`.

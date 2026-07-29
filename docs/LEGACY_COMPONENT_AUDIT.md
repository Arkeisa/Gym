# Legacy Component Audit

Audit date: 2026-07-26
Auditor: OpenCode AI

## Tables Audited

### 1. `food`

- **Current purpose**: Stores supermarket food/product items (title, details, price, category, image)
- **Model**: `App\Models\Food` (table: `food`)
- **Controllers**: `AdminController` (CRUD), `HomeController` (add to cart), `PageController` (products page), `PageController` (categories), API `ProductController`, API `CategoryController`
- **Routes**: `/dash/add_food`, `/dash/upload_food`, `/dash/view_food`, `/dash/delete_food/{id}`, `/dash/update_food/{id}`, `/dash/edit_food/{id}`, `/products`, `/categories`, `/category/{slug}`
- **Admin pages**: `admin.add_food`, `admin.show_food`, `admin.update_food`, `admin.dashboardpage`
- **Blade views**: `admin.add_food`, `admin.show_food`, `admin.update_food`, `pages.products`, `pages.category`, `pages.categories`
- **API endpoints**: `GET /api/v1/products`, `GET /api/v1/categories`, `GET /api/v1/category/{slug}`
- **Form Requests**: None
- **API Resources**: None
- **Middleware/policies**: None specific
- **Services/helpers**: None
- **JavaScript**: `homepage.js`, `cart.js` (food-related endpoints)
- **Factories/seeders**: None
- **Tests**: None
- **FK references**: `carts.food_id` references `food.id`
- **Production data risk**: Yes - existing food items in database
- **Decision**: **REMOVE** (Option C)
  - Food ordering is not part of the gym platform
  - No gym functionality depends on it
  - Cart/Order system will be refactored for gym packages
  - All food-related routes, views, controllers will be cleaned up
  - Safe to remove after cart and legacy order cleanup

### 2. `carts`

- **Current purpose**: Shopping cart for food items (userid, food_id, title, details, price, image, quantity)
- **Model**: `App\Models\Cart`
- **Controllers**: `CartController` (update), `HomeController` (add_cart, my_cart, remove_cart, confirm_order, getCartItems)
- **Routes**: `/addcart`, `/cart`, `/add-cart/{id}`, `/remove-cart/{id}`, `/confirm-order`, `/update-cart/{id}`, `/get-cart-items`
- **Admin pages**: Legacy dashboardpage (cart section)
- **Blade views**: `cart.blade.php`
- **API endpoints**: `POST /api/v1/cart/add/{id}`, `GET /api/v1/cart`, `DELETE /api/v1/cart/remove/{id}`, `POST /api/v1/cart/update/{id}`
- **Production data risk**: Yes - existing cart items
- **Decision**: **REMOVE** (Option C)
  - The gym platform uses `GymCheckoutController` for direct package checkout
  - No cart functionality needed for gym subscriptions
  - Cart routes, controllers, views will be removed
  - `DiscountController::validateCode()` references carts - needs cleanup

### 3. `c_o_f_e_s`

- **Current purpose**: Legacy café/coffee items table (title, detail, price, image, category)
- **Model**: None found
- **Controllers**: None found
- **Routes**: None found
- **Views**: None found
- **API endpoints**: None found
- **FK references**: None
- **Production data risk**: Unknown (table may be empty)
- **Decision**: **REMOVE** (Option C)
  - No code references this table at all
  - Completely orphaned legacy artifact
  - Safe to drop

### 4. `doctors`

- **Current purpose**: Legacy doctors table (name, phone, details)
- **Model**: None found
- **Controllers**: None found
- **Routes**: None found
- **Views**: None found
- **API endpoints**: None found
- **FK references**: None
- **Production data risk**: Unknown (table may be empty)
- **Decision**: **REMOVE** (Option C)
  - No code references this table at all
  - Completely orphaned legacy artifact
  - Safe to drop

### 5. `galleries`

- **Current purpose**: Homepage promotional slides/gallery items
- **Model**: `App\Models\Gallery`
- **Controllers**: `AdminController` (upload_gal, delete_gallery), `PageController` (home promo slides), `GymHomeController` (promo slides), API `GalleryController`, API `Admin\GalleryController`
- **Routes**: `/dash/upload_gal`, `/dash/delete_gallery/{id}` (admin), `GET /api/v1/gallery` (public), API admin CRUD
- **Admin pages**: Legacy admin sidebar "Gallery" section
- **Blade views**: `admin.gallery` (embedded in dashboard)
- **API endpoints**: `GET /api/v1/gallery`, `POST /api/v1/admin/gallery`, `PUT /api/v1/admin/gallery/{id}`, `DELETE /api/v1/admin/gallery/{id}`
- **FK references**: None
- **Production data risk**: Yes - existing gallery items used on homepage
- **Decision**: **REFACTOR** (Option B) → Rename to `media_items` or `promo_slides`
  - Gallery functionality IS used for gym homepage (promotional slides)
  - Refactor model, table name, and labels
  - Keep the functionality but rename to gym-relevant terminology
  - Update all references throughout codebase

---

## Legacy Code Components

### Food-related admin views
- `admin/add_food.blade.php` → REMOVE
- `admin/show_food.blade.php` → REMOVE
- `admin/update_food.blade.php` → REMOVE
- `admin/dashboardpage.blade.php` → Major refactoring needed (remove food sections, keep order management adapted for gym)

### Cart-related files
- `cart.blade.php` → REMOVE
- `resources/js/cart.js` → REMOVE (or refactor if useful JS exists)
- `public/js/cart.js` → REMOVE

### Legacy food images
- `public/food_img/` directory → REMOVE after food table removal

### Legacy routes (web.php)
- All `/dash/food*` routes → REMOVE
- All `/cart*` routes → REMOVE
- Legacy dashboard route → Refactor for gym
- Legacy admin routes → Refactor for gym

### Food-related controllers
- `HomeController` → Remove food/cart methods, keep if gym methods exist
- `AdminController` → Remove food CRUD, keep order/user management adapted
- `CartController` → REMOVE

### API controllers
- `Api\V1\ProductController` → REMOVE
- `Api\V1\CategoryController` → REMOVE
- `Api\V1\CartController` → REMOVE
- `Api\V1\OrderController` → Refactor for gym orders
- `Api\V1\GalleryController` → Rename references to match refactored gallery

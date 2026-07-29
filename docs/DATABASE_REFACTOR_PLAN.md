# Database Refactor Plan

Date: 2026-07-26

## Migration Execution Order

Each migration is additive and reversible. No existing migrations are edited.

### Phase 1: Critical Bug Fixes

| # | Migration | Purpose |
|---|-----------|---------|
| 1 | `2026_07_26_100001_migrate_user_roles_to_pivot_table.php` | Migrate `users.role` values to `roles` + `user_role` pivot. Create system roles (super-admin, admin, coach, content-manager, support, member). Assign roles to existing users based on `users.role` column. |
| 2 | `2026_07_26_100002_add_role_id_to_user_role_and_cleanup.php` | After data migration: add foreign key from `user_role.tenant_id` to `tenants.id`. Ensure unique constraints. |

### Phase 2: Duplicate Fields Resolution

| # | Migration | Purpose |
|---|-----------|---------|
| 3 | `2026_07_26_100003_migrate_phone_to_user_profiles.php` | Copy `users.phone` → `user_profiles.phone` where user_profiles.phone is null. Then drop `users.phone`. |
| 4 | `2026_07_26_100004_migrate_profile_completed_at_to_user_profiles.php` | Copy `users.profile_completed_at` → `user_profiles.profile_completed_at` where user_profiles.profile_completed_at is null. Then drop `users.profile_completed_at`. |
| 5 | `2026_07_26_100005_migrate_owner_social_links_to_table.php` | Copy JSON from `owner_profiles.social_links` to `social_links` table. Then drop `owner_profiles.social_links` column. |

### Phase 3: Order System Refactoring

| # | Migration | Purpose |
|---|-----------|---------|
| 6 | `2026_07_26_100006_add_package_id_to_order_items.php` | Add `package_id` FK to `order_items`. Add snapshot columns: `package_name`, `package_description`, `package_price`, `package_duration_days`, `package_benefits`. |
| 7 | `2026_07_26_100007_convert_order_monetary_fields_to_decimal.php` | Convert `price`, `original_price` in `order_items` from string to decimal(12,2). Convert `subtotal`, `discount_amount`, `delivery_cost`, `final_total` in `orders` to decimal(12,2). |

### Phase 4: Discounts Enhancement

| # | Migration | Purpose |
|---|-----------|---------|
| 8 | `2026_07_26_100008_enhance_discounts_table.php` | Add: `discount_type` (percentage/fixed), `fixed_amount` decimal, `per_user_limit` int, `max_discount_amount` decimal, `tenant_id` FK, `package_id` FK nullable. Create `discount_usages` table. |

### Phase 5: Foreign Keys and Indexes

| # | Migration | Purpose |
|---|-----------|---------|
| 9 | `2026_07_26_100009_add_missing_foreign_keys.php` | Add: `orders.user_id` → `users.id` (restrict), `subscriptions.payment_id` → `payments.id` (set null), `manual_access_grants.granted_by` → `users.id` (restrict), `manual_access_grants.revoked_by` → `users.id` (set null), `user_role.tenant_id` → `tenants.id` (set null). Add indexes for common query patterns. |

### Phase 6: Slug Uniqueness

| # | Migration | Purpose |
|---|-----------|---------|
| 10 | `2026_07_26_100010_fix_duplicate_slugs_and_add_unique.php` | Fix any duplicate slugs by appending `-1`, `-2`, etc. Add unique constraints: `packages.slug`, `videos.slug`, `video_categories.slug`, `forms.slug`, `achievements.slug`. |

### Phase 7: Photo Requirements

| # | Migration | Purpose |
|---|-----------|---------|
| 11 | `2026_07_26_100011_make_user_photos_storage_path_nullable.php` | Make `user_photos.storage_path` nullable (allow requirement before upload). |

### Phase 8: Manual Access

| # | Migration | Purpose |
|---|-----------|---------|
| 12 | `2026_07_26_100012_add_is_lifetime_to_manual_access_grants.php` | Add `is_lifetime` boolean default false. Add check: `ends_at` required unless `is_lifetime` is true. |

### Phase 9: Legacy Table Removal

| # | Migration | Purpose |
|---|-----------|---------|
| 13 | `2026_07_26_100013_drop_legacy_tables.php` | Drop `food`, `carts`, `c_o_f_e_s`, `doctors` tables. |

### Phase 10: Final Cleanup

| # | Migration | Purpose |
|---|-----------|---------|
| 14 | `2026_07_26_100014_drop_users_role_column.php` | Drop `users.role` column after all code references migrated. |
| 15 | `2026_07_26_100015_refactor_galleries_to_media_items.php` | Rename `galleries` table to `media_items`. Update all model references. |

---

## Backup Instructions

Before running migrations:
1. `php artisan migrate:status` to see which migrations have run
2. `mysqldump` or `pg_dump` the database
3. Copy the `storage/` directory

## Migration Status (as of 2026-07-26)

All 15 migrations have been created:
- 100001-100009: Created and verified
- 100010: Fixed `down()` method (was using non-existent `getColumnListing`)
- 100011-100014: Created and verified
- 100015: Created (renames `galleries` → `media_items`, Gallery model updated with `$table = 'media_items'`)

## Rollback Order

Migrations are reversible in reverse order. Each migration has a `down()` method.

# Tenant Architecture Decision

Date: 2026-07-26

## Current Tenant Implementation

- `tenants` table exists with basic fields
- `tenant_id` nullable foreign key on most tables: roles, user_role, user_profiles, packages, subscriptions, payments, videos, achievements, manual_access_grants, user_photos, leaderboard_snapshots, social_links, form_submissions, page_contents, navigation_items, audit_logs
- `Role` model has `tenant_id`
- `User` model has a broken `tenant()` relationship (uses wrong pivot table `user_role`)
- No global scope enforces tenant isolation
- No middleware enforces tenant context
- No tenant selection or switching logic exists

## Current Tenant Dependencies

- `roles` table: `tenant_id` nullable
- `user_role` pivot: `tenant_id` nullable
- `packages`, `subscriptions`, `payments`, `videos`: all have `tenant_id` nullable
- `site_settings`, `themes`, `owner_profiles`: all tenant-linked
- `social_links`: tenant-linked
- `page_contents`, `navigation_items`: tenant-linked
- `audit_logs`: tenant-linked

## Intended Deployment Model

**White-label single tenancy** - Each gym gets its own deployment.

Reasoning:
1. No tenant middleware or scoping exists
2. No tenant selection UI exists
3. No domain-based routing exists
4. No tenant isolation is enforced anywhere
5. The project appears to be for a single gym ("باشگاه قدرت" - Power Gym)
6. Multi-tenant complexity without multi-tenant security is dangerous

## Security Impact

If the app were deployed as multi-tenant without global scopes, any user could potentially access data from other tenants. Since no tenant isolation exists:
- No cross-tenant data leakage is currently possible because only one tenant exists
- If a second tenant were added, there would be zero data isolation
- This is a critical security gap that should NOT be "fixed" by adding full multi-tenancy unless truly needed

## Data-Isolation Impact

- Currently zero isolation between tenants
- All queries are unscoped
- No tenant context is maintained during requests

## Final Decision

**Keep tenant columns but simplify to white-label single-tenancy.**

Rationale:
1. Tenant columns are already on most tables - removing them all would require massive migrations
2. Keeping `tenant_id` as nullable allows future multi-tenancy if needed
3. Focus on making the system work correctly as a single-tenant app
4. Do NOT add global scopes, tenant middleware, or tenant switching
5. Document that if multi-tenancy is needed later, tenant isolation must be added

## Migration Impact

- No migrations needed for tenant simplification
- Tenant columns remain as-is (nullable, not enforced)
- `User::tenant()` relationship should be fixed or removed
- Tenant seeder should create a default tenant
- No tenant selection UI needed

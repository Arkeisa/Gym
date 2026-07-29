# Role Migration Guide

## Final Roles

| Role | Description |
|------|-------------|
| `super-admin` | Full system access |
| `admin` | Dashboard & management access |
| `member` | Member features & content |

## Removed Roles

The following roles have been consolidated into the final three:

| Removed Role | Migrated To |
|--------------|-------------|
| `tenant-owner` | `admin` |
| `coach` | `member` |
| `content-manager` | `member` |
| `support` | `member` |

## Migration File

```
database/migrations/2026_07_27_000001_migrate_removed_roles_to_final_roles.php
```

This migration reassigns all users with removed roles to their corresponding final roles.

## Artisan Commands

### Seed Roles

```bash
php artisan roles:seed
```

Creates the three final roles (`super-admin`, `admin`, `member`) in the database.

### Make Super Admin

```bash
php artisan user:make-super-admin user@example.com
```

Assigns the `super-admin` role to the specified user.

### Make Admin

```bash
php artisan user:make-admin user@example.com
```

Assigns the `admin` role to the specified user.

## Post-Migration Steps

1. Run `php artisan roles:seed` to ensure all roles exist.
2. Run the migration: `php artisan migrate`.
3. Assign roles to existing users as needed using the artisan commands.
4. Verify admin middleware only grants access to `super-admin` and `admin`.
5. Test login redirects via `DashboardRedirectService`.

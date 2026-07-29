# View and Route Refactor

## Route Changes

### Member Routes

- **Prefix:** `/member`
- **Route name prefix:** `member.`
- Example: `GET /member/dashboard` → `member.dashboard`

### Admin Routes

- **Prefix:** `/admin`
- **Route name prefix:** `admin.`
- Example: `GET /admin/dashboard` → `admin.dashboard`

## View Moves

### Member Views

| Before | After |
|--------|-------|
| `gym/member/*` | `member/*` |

### Admin Views

| Before | After |
|--------|-------|
| `gym/admin/*` | `admin/*` |

## Legacy Views

The following legacy views are preserved but **deprecated**:

- `admin/food` — deprecated, kept for backward compatibility
- `admin/gallery` — deprecated, kept for backward compatibility

These views should not be used for new features. Use the current admin views under `admin/`.

## Layout References

| Layout | Path |
|--------|------|
| Admin | `gym/layouts/admin.blade.php` |
| Member | `layouts/member.blade.php` |
| Public | `gym/layouts/app.blade.php` |

## Updating References

When refactoring existing code:

1. Replace `route('gym.member.*')` with `route('member.*')`.
2. Replace `route('gym.admin.*')` with `route('admin.*')`.
3. Update `@extends` and `@include` directives to reference new view paths.
4. Check for hardcoded URLs and update prefixes accordingly.

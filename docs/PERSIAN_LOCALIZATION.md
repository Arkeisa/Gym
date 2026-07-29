# Persian Localization Guide

## Configuration

| Setting | Value |
|---------|-------|
| Locale | `fa` |
| Regional | `fa_IR` |
| Timezone | `Asia/Tehran` |

## Translation Files

| File | Purpose |
|------|---------|
| `lang/fa/auth.php` | Authentication messages |
| `lang/fa/pagination.php` | Pagination labels |
| `lang/fa/passwords.php` | Password reset messages |
| `lang/fa/validation.php` | Validation error messages |
| `lang/fa/dashboard.php` | Dashboard UI strings |
| `lang/fa/app.php` | General application strings |

## RTL Support

All layouts render with full RTL support:

```html
<html lang="fa" dir="rtl">
```

- Admin layout: `gym/layouts/admin.blade.php`
- Member layout: `layouts/member.blade.php`
- Public layout: `gym/layouts/app.blade.php`

CSS frameworks and custom styles follow RTL conventions (right-to-left margins, padding, text alignment).

## Jalali Date Support

The project uses the `morilog/jalali` package for Jalali (Persian) calendar dates.

### Usage

```php
use Morilog\Jalali\Jalalian;

// Convert to Jalali
$jDate = Jalalian::now()->format('Y/m/d');

// Convert specific date
$jDate = Jalalian::fromCarbon($carbonDate)->format('Y/m/d H:i');
```

### Blade Directive

```blade
{{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d') }}
```

## Adding New Translations

1. Add keys to the appropriate file under `lang/fa/`.
2. Use `__('key')` or `@lang('key')` in Blade templates.
3. Ensure all user-facing strings are in Persian.

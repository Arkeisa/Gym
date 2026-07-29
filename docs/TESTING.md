# Testing Guide

## Running Tests

```bash
php artisan test
```

Or directly with PHPUnit:

```bash
vendor/bin/phpunit
```

## Test Files

| Test File | Coverage |
|-----------|----------|
| `Feature/RoleMigrationTest` | Role migration & seeding |
| `Feature/LocalizationTest` | Persian locale & translations |
| `Feature/DashboardRedirectTest` | Login redirect by role |
| `Feature/AdminTest` | Admin dashboard & CRUD |
| `Feature/AuthTest` | Authentication flows |
| `Feature/Gym/*` | Gym-specific feature tests |

## Writing Tests

Place new feature tests under `tests/Feature/`. Follow existing test conventions:

```php
use Tests\TestCase;

class MyFeatureTest extends TestCase
{
    public function test_example(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);
    }
}
```

## CI Notes

- Ensure all tests pass before merging.
- Run `php artisan test --parallel` for faster execution when available.

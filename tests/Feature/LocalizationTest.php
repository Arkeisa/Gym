<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_locale_is_fa(): void
    {
        $this->assertEquals('fa', config('app.locale'));
    }

    public function test_new_user_defaults_to_fa_locale(): void
    {
        $user = User::factory()->create();
        $this->assertEquals('fa', $user->locale);
    }
}

<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTabsRenderedMarkupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create(['email' => 'markup-admin@test.com']);
        $user->assignRole('super-admin');
        return $user;
    }

    private function createMember(string $email = 'markup-member@test.com'): User
    {
        $user = User::factory()->create(['email' => $email]);
        $user->assignRole('member');
        return $user;
    }

    private function renderPage(array $query = []): string
    {
        $admin = $this->createAdmin();

        return $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', $query))
            ->assertOk()
            ->getContent();
    }

    public function test_root_tab_scope_defaults_to_users(): void
    {
        $html = $this->renderPage();

        $this->assertStringContainsString("tab: 'users'", $html);
        $this->assertStringNotContainsString('x-data="{ tab: "', $html);
    }

    public function test_users_panel_comparison_uses_exact_users_identifier(): void
    {
        $html = $this->renderPage();

        $this->assertStringContainsString("x-show=\"tab === 'users'\"", $html);
        $this->assertStringContainsString("tab = 'users'", $html);
    }

    public function test_users_panel_has_no_permanent_static_hidden_class(): void
    {
        $html = $this->renderPage();

        preg_match('/<div id="panel-users"[^>]*>/', $html, $matches);

        $this->assertNotEmpty($matches);
        $this->assertStringNotContainsString('hidden', $matches[0]);
        $this->assertStringNotContainsString('display:none', $matches[0]);
    }

    public function test_users_panel_is_not_permanently_x_cloaked_when_default(): void
    {
        $admin = $this->createAdmin();

        $default = $this->actingAs($admin)
            ->get(route('admin.subscriptions.index'))
            ->assertOk()
            ->getContent();
        preg_match('/<div id="panel-users"[^>]*>/', $default, $matches);
        $this->assertNotEmpty($matches);
        $this->assertStringNotContainsString('x-cloak', $matches[0]);

        $grantsTab = $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['tab' => 'grants']))
            ->assertOk()
            ->getContent();
        preg_match('/<div id="panel-users"[^>]*>/', $grantsTab, $matches);
        $this->assertNotEmpty($matches);
        $this->assertStringContainsString('x-cloak', $matches[0]);
    }

    public function test_admin_and_ordinary_user_rows_exist_in_rendered_html(): void
    {
        $admin = $this->createAdmin();
        $plainAdmin = User::factory()->create(['email' => 'markup-plain-admin@test.com']);
        $plainAdmin->assignRole('admin');
        $member = $this->createMember('markup-rows-member@test.com');

        $html = $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['tab' => 'users']))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('مدیران سیستم', $html);
        $this->assertStringContainsString('کاربران', $html);
        $this->assertStringContainsString('markup-plain-admin@test.com', $html);
        $this->assertStringContainsString('markup-rows-member@test.com', $html);
    }

    public function test_zero_access_user_remains_rendered(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember('markup-zero-access@test.com');

        $html = $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['tab' => 'users']))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('markup-zero-access@test.com', $html);
        $this->assertStringContainsString('بدون پکیج فعال', $html);
    }

    public function test_unsupported_tab_input_falls_back_to_users(): void
    {
        $html = $this->renderPage(['tab' => 'evil-tab']);

        $this->assertStringContainsString("tab: 'users'", $html);
        $this->assertStringNotContainsString("tab: 'evil-tab'", $html);

        preg_match('/<div id="panel-users"[^>]*>/', $html, $matches);
        $this->assertNotEmpty($matches);
        $this->assertStringNotContainsString('x-cloak', $matches[0]);
    }

    public function test_tab_buttons_use_type_button(): void
    {
        $html = $this->renderPage();

        foreach (['users', 'subscriptions', 'grants'] as $id) {
            preg_match('/<button[^>]*id="tab-' . $id . '"[^>]*>/', $html, $matches);
            $this->assertNotEmpty($matches, "tab-$id button not found");
            $this->assertStringContainsString('type="button"', $matches[0]);
            $this->assertStringContainsString("@click=\"tab = '$id'\"", $matches[0]);
            $this->assertStringContainsString('aria-controls="panel-' . $id . '"', $matches[0]);
        }
    }

    public function test_server_side_selected_tab_keeps_that_panel_visible_without_js(): void
    {
        $html = $this->renderPage(['tab' => 'subscriptions']);

        $this->assertStringContainsString("tab: 'subscriptions'", $html);

        preg_match('/<div id="panel-subscriptions"[^>]*>/', $html, $matches);
        $this->assertNotEmpty($matches);
        $this->assertStringNotContainsString('x-cloak', $matches[0]);
    }
}

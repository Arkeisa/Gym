<?php

namespace Tests\Feature\Admin;

use App\Models\Discount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscountManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create(['email' => 'admin@test.com']);
        $user->assignRole('super-admin');
        return $user;
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'SUMMER20',
            'description' => 'تخفیف تابستانه',
            'percentage' => 20,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'is_active' => true,
            'min_order_amount' => 100000,
            'max_uses' => 50,
        ], $overrides);
    }

    public function test_admin_can_view_discount_list(): void
    {
        $admin = $this->createAdmin();
        Discount::create($this->validPayload());

        $response = $this->actingAs($admin)->get(route('admin.discounts.index'));

        $response->assertOk();
        $response->assertSee('SUMMER20');
    }

    public function test_admin_can_create_discount(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.discounts.store'), $this->validPayload());

        $response->assertRedirect(route('admin.discounts.index'));
        $this->assertDatabaseHas('discounts', [
            'code' => 'SUMMER20',
            'percentage' => 20,
            'used_count' => 0,
        ]);
    }

    public function test_discount_code_is_normalized_to_uppercase(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post(route('admin.discounts.store'), $this->validPayload([
            'code' => 'summer20',
        ]));

        $this->assertDatabaseHas('discounts', ['code' => 'SUMMER20']);
    }

    public function test_duplicate_discount_code_rejected_case_insensitively(): void
    {
        $admin = $this->createAdmin();
        Discount::create($this->validPayload(['code' => 'SUMMER20']));

        $response = $this->actingAs($admin)->post(route('admin.discounts.store'), $this->validPayload([
            'code' => 'summer20',
        ]));

        $response->assertSessionHasErrors('code');
    }

    public function test_discount_percentage_must_be_between_0_01_and_100(): void
    {
        $admin = $this->createAdmin();

        foreach ([0, 0.005, 100.01, 101] as $percentage) {
            $response = $this->actingAs($admin)->post(route('admin.discounts.store'), $this->validPayload([
                'percentage' => $percentage,
            ]));
            $response->assertSessionHasErrors('percentage');
        }

        $this->assertDatabaseCount('discounts', 0);
    }

    public function test_discount_percentage_boundaries_accepted(): void
    {
        $admin = $this->createAdmin();

        foreach ([0.01, 100] as $percentage) {
            $response = $this->actingAs($admin)->post(route('admin.discounts.store'), $this->validPayload([
                'percentage' => $percentage,
                'code' => 'CODE' . (int) $percentage,
            ]));
            $response->assertSessionHasNoErrors();
        }

        $this->assertDatabaseCount('discounts', 2);
    }

    public function test_discount_end_date_must_be_after_start_date(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.discounts.store'), $this->validPayload([
            'start_date' => '2026-06-01',
            'end_date' => '2026-01-01',
        ]));

        $response->assertSessionHasErrors('end_date');
    }

    public function test_admin_can_update_discount_preserving_its_own_code(): void
    {
        $admin = $this->createAdmin();
        $discount = Discount::create($this->validPayload());

        $response = $this->actingAs($admin)->put(route('admin.discounts.update', $discount), $this->validPayload([
            'code' => 'SUMMER20',
            'percentage' => 30,
        ]));

        $response->assertRedirect(route('admin.discounts.index'));
        $this->assertDatabaseHas('discounts', ['id' => $discount->id, 'code' => 'SUMMER20', 'percentage' => 30]);
    }

    public function test_admin_can_toggle_discount_active_state(): void
    {
        $admin = $this->createAdmin();
        $discount = Discount::create($this->validPayload());

        $this->actingAs($admin)->patch(route('admin.discounts.toggleActive', $discount));
        $this->assertFalse($discount->fresh()->is_active);

        $this->actingAs($admin)->patch(route('admin.discounts.toggleActive', $discount));
        $this->assertTrue($discount->fresh()->is_active);
    }

    public function test_admin_can_delete_discount(): void
    {
        $admin = $this->createAdmin();
        $discount = Discount::create($this->validPayload());

        $response = $this->actingAs($admin)->delete(route('admin.discounts.destroy', $discount));

        $response->assertRedirect(route('admin.discounts.index'));
        $this->assertDatabaseMissing('discounts', ['id' => $discount->id]);
    }

    public function test_guest_cannot_access_discount_list(): void
    {
        $response = $this->get(route('admin.discounts.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_member_cannot_access_discount_list(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');

        $response = $this->actingAs($user)->get(route('admin.discounts.index'));

        $response->assertRedirect(route('member.dashboard'));
    }

    // ─── Min order amount (money) handling ──────────────────────

    public function test_create_form_renders_formatted_min_order_control(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.discounts.create'));

        $response->assertOk();
        $response->assertSee('x-data="discountForm()"', false);
        $response->assertSee('name="min_order_amount_display"', false);
        $response->assertSee('inputmode="numeric"', false);
        $response->assertDontSee('type="number" name="min_order_amount"', false);
    }

    public function test_min_order_amount_persists_as_numeric_when_grouped(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.discounts.store'), $this->validPayload(['min_order_amount' => '1,000,000']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('discounts', ['code' => 'SUMMER20', 'min_order_amount' => 1000000]);
    }

    public function test_min_order_amount_normalizes_persian_and_arabic_digits(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.discounts.store'), $this->validPayload([
                'code' => 'PERSIAN',
                'min_order_amount' => '۱٬۰۰۰٬۰۰۰',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('admin.discounts.store'), $this->validPayload([
                'code' => 'ARABIC',
                'min_order_amount' => '١٠٠٠٠٠',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('discounts', ['code' => 'PERSIAN', 'min_order_amount' => 1000000]);
        $this->assertDatabaseHas('discounts', ['code' => 'ARABIC', 'min_order_amount' => 100000]);
    }

    public function test_min_order_amount_optional_and_empty_stores_null(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.discounts.store'), $this->validPayload(['min_order_amount' => '']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('discounts', ['code' => 'SUMMER20', 'min_order_amount' => null]);
    }

    public function test_min_order_amount_exceeding_decimal_limit_rejected(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->post(route('admin.discounts.store'), $this->validPayload(['min_order_amount' => '100000000']));

        $response->assertSessionHasErrors('min_order_amount');
        $this->assertDatabaseCount('discounts', 0);
    }

    public function test_edit_form_prefills_formatted_min_order_amount(): void
    {
        $admin = $this->createAdmin();
        $discount = Discount::create($this->validPayload(['min_order_amount' => 1000000]));

        $response = $this->actingAs($admin)->get(route('admin.discounts.edit', $discount));

        $response->assertOk();
        $response->assertSee('۱٬۰۰۰٬۰۰۰');
    }

    public function test_update_normalizes_min_order_amount(): void
    {
        $admin = $this->createAdmin();
        $discount = Discount::create($this->validPayload());

        $this->actingAs($admin)
            ->put(route('admin.discounts.update', $discount), $this->validPayload(['min_order_amount' => '۲٬۵۰۰٬۰۰۰']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('discounts', ['id' => $discount->id, 'min_order_amount' => 2500000]);
    }
}

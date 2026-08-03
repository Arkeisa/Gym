<?php

namespace Tests\Feature\Gym;

use App\Models\User;
use App\Services\WeightProgressService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeightEntryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createMember(): User
    {
        $user = User::factory()->create([
            'email' => 'member@test.com',
            'status' => 'active',
        ]);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    // =============================================
    // LOG WEIGHT ENDPOINT
    // =============================================

    public function test_member_can_log_weight(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->from(route('member.dashboard'))
            ->post(route('member.weight.store'), ['weight_kg' => 80.5]);

        $response->assertRedirect(route('member.dashboard'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('weight_entries', [
            'user_id' => $user->id,
            'weight_kg' => 80.5,
        ]);
    }

    public function test_weight_is_normalized_to_one_decimal(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->post(route('member.weight.store'), ['weight_kg' => 81.24]);

        $this->assertDatabaseHas('weight_entries', [
            'user_id' => $user->id,
            'weight_kg' => 81.2,
        ]);
    }

    public function test_weight_validation_rejects_out_of_range(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->post(route('member.weight.store'), ['weight_kg' => 5])
            ->assertSessionHasErrors('weight_kg');
        $this->actingAs($user)->post(route('member.weight.store'), ['weight_kg' => 9999])
            ->assertSessionHasErrors('weight_kg');
    }

    public function test_weight_validation_requires_value(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->post(route('member.weight.store'), [])
            ->assertSessionHasErrors('weight_kg');
    }

    public function test_guest_cannot_log_weight(): void
    {
        $response = $this->post(route('member.weight.store'), ['weight_kg' => 80]);
        $response->assertRedirect(route('login'));
    }

    public function test_optional_recorded_date_is_accepted(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->post(route('member.weight.store'), [
            'weight_kg' => 79.0,
            'recorded_at' => '2026-01-15',
        ]);

        $this->assertDatabaseHas('weight_entries', [
            'user_id' => $user->id,
            'weight_kg' => 79.0,
        ]);
    }

    // =============================================
    // WEIGHT PROGRESS SERVICE
    // =============================================

    public function test_service_orders_series_chronologically(): void
    {
        $user = $this->createMember();
        app(WeightProgressService::class)->logWeight($user, 82.0, Carbon::parse('2026-01-01'));
        app(WeightProgressService::class)->logWeight($user, 81.0, Carbon::parse('2026-01-10'));
        app(WeightProgressService::class)->logWeight($user, 80.0, Carbon::parse('2026-01-20'));

        $series = app(WeightProgressService::class)->getSeries($user);
        $weights = $series->pluck('weight_kg')->map(fn ($w) => (float) $w)->all();
        $this->assertEquals([82.0, 81.0, 80.0], $weights);

        $latest = app(WeightProgressService::class)->getLatest($user);
        $this->assertEquals(80.0, (float) $latest->weight_kg);
    }

    public function test_chart_data_contains_weights_labels_range(): void
    {
        $user = $this->createMember();
        app(WeightProgressService::class)->logWeight($user, 82.0, Carbon::parse('2026-01-01'));
        app(WeightProgressService::class)->logWeight($user, 80.0, Carbon::parse('2026-01-05'));

        $chart = app(WeightProgressService::class)->toChartData(
            app(WeightProgressService::class)->getSeries($user)
        );

        $this->assertCount(2, $chart['weights']);
        $this->assertCount(2, $chart['labels']);
        $this->assertArrayHasKey('min', $chart['range']);
        $this->assertArrayHasKey('max', $chart['range']);
        $this->assertArrayHasKey('span', $chart['range']);
    }

    public function test_range_handles_flat_series_without_division_by_zero(): void
    {
        $user = $this->createMember();
        app(WeightProgressService::class)->logWeight($user, 80.0, Carbon::parse('2026-01-01'));
        app(WeightProgressService::class)->logWeight($user, 80.0, Carbon::parse('2026-01-02'));

        $range = app(WeightProgressService::class)->getRange(
            app(WeightProgressService::class)->getSeries($user)
        );
        $this->assertGreaterThan(0, $range['span']);
    }

    // =============================================
    // PROFILE UPDATE AUTO-LOG
    // =============================================

    public function test_profile_update_logs_weight_when_current_weight_changes(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->put(route('member.profile.update'), [
            'name' => $user->name,
            'lastname' => $user->lastname,
            'email' => $user->email,
            'current_weight' => 85.5,
        ]);

        $response->assertRedirect(route('member.profile.edit'));
        $this->assertDatabaseHas('weight_entries', [
            'user_id' => $user->id,
            'weight_kg' => 85.5,
        ]);
    }

    public function test_profile_update_skips_logging_when_weight_unchanged(): void
    {
        $user = $this->createMember();
        $user->profile()->update(['current_weight' => 84.0]);

        $this->actingAs($user)->put(route('member.profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'current_weight' => 84.0,
        ]);

        $this->assertDatabaseCount('weight_entries', 0);
    }

    public function test_profile_update_skips_logging_when_weight_absent(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->put(route('member.profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
        ]);

        $this->assertDatabaseCount('weight_entries', 0);
    }
}

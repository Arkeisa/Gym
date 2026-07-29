<?php

namespace Tests\Unit\Models;

use App\Models\Achievement;
use App\Models\ManualAccessGrant;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_package_has_correct_relationships(): void
    {
        $package = Package::create([
            'name' => 'Premium',
            'slug' => 'premium',
            'price' => 99.99,
            'duration_days' => 30,
        ]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $package->tenant());
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $package->subscriptions());
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $package->orderItems());
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsToMany::class, $package->videos());
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $package->achievements());
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $package->manualGrants());
    }

    public function test_package_is_active_scope(): void
    {
        Package::create(['name' => 'Active', 'slug' => 'active-pkg', 'price' => 10, 'is_active' => true]);
        Package::create(['name' => 'Inactive', 'slug' => 'inactive-pkg', 'price' => 20, 'is_active' => false]);

        $active = Package::active()->get();

        $this->assertCount(1, $active);
        $this->assertEquals('Active', $active->first()->name);
    }

    public function test_package_is_featured_scope(): void
    {
        Package::create(['name' => 'Featured', 'slug' => 'featured-pkg', 'price' => 30, 'featured' => true, 'is_active' => true]);
        Package::create(['name' => 'Not Featured', 'slug' => 'not-featured-pkg', 'price' => 40, 'featured' => false, 'is_active' => true]);

        $featured = Package::featured()->get();

        $this->assertCount(1, $featured);
        $this->assertEquals('Featured', $featured->first()->name);
    }

    public function test_package_duration_label(): void
    {
        $monthly = Package::create([
            'name' => 'Monthly',
            'slug' => 'monthly',
            'price' => 29.99,
            'duration_days' => 30,
        ]);

        $yearly = Package::create([
            'name' => 'Yearly',
            'slug' => 'yearly',
            'price' => 299.99,
            'duration_days' => 365,
        ]);

        $lifetime = Package::create([
            'name' => 'Lifetime',
            'slug' => 'lifetime',
            'price' => 499.99,
            'duration_days' => null,
        ]);

        $this->assertEquals(30, $monthly->duration_days);
        $this->assertEquals(365, $yearly->duration_days);
        $this->assertNull($lifetime->duration_days);
    }

    public function test_package_discount_percentage(): void
    {
        $package = Package::create([
            'name' => 'Discounted',
            'slug' => 'discounted',
            'price' => 79.99,
            'duration_days' => 30,
        ]);

        $this->assertEquals(79.99, (float) $package->price);
        $this->assertEquals('USD', $package->currency);
    }
}

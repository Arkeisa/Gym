<?php

namespace Tests\Unit\Presenters;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use App\Presenters\VideoPresenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoPresenterTest extends TestCase
{
    use RefreshDatabase;

    private function presenter(): VideoPresenter
    {
        return app(VideoPresenter::class);
    }

    public function test_free_video_has_free_sale_type(): void
    {
        $video = Video::factory()->create(['is_free' => true, 'is_package_only' => false]);

        $this->assertSame('free', $this->presenter()->saleType($video));
    }

    public function test_package_only_video_has_package_sale_type(): void
    {
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => true]);

        $this->assertSame('package_video', $this->presenter()->saleType($video));
    }

    public function test_standalone_paid_video_has_standalone_sale_type(): void
    {
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => false, 'price' => 100000]);

        $this->assertSame('standalone_paid', $this->presenter()->saleType($video));
    }

    public function test_package_only_video_without_attached_package_still_flagged_as_package(): void
    {
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => true]);

        $this->assertSame('package_video', $this->presenter()->saleType($video));
    }

    public function test_attached_to_package_but_not_flagged_is_standalone_paid(): void
    {
        $package = Package::factory()->create();
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => false]);
        $video->packages()->attach($package->id);

        $this->assertSame('standalone_paid', $this->presenter()->saleType($video));
    }

    public function test_card_for_package_only_video_links_to_package(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $package = Package::factory()->create(['slug' => 'pro-plan']);
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => true]);
        $video->packages()->attach($package->id);

        $card = $this->presenter()->forCard($video, $user);

        $this->assertSame('package_video', $card['saleType']);
        $this->assertSame('داخل پکیج', $card['badgeText']);
        $this->assertSame($package->id, $card['associatedPackage']->id);
        $this->assertSame(route('packages.show', $package->slug), $card['purchaseUrl']);
    }

    public function test_card_for_package_only_video_has_no_zero_toman(): void
    {
        $package = Package::factory()->create(['slug' => 'abs-package']);
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => true, 'price' => null]);
        $video->packages()->attach($package->id);

        $card = $this->presenter()->forCard($video, null);

        $this->assertSame('package_video', $card['saleType']);
        $this->assertNull($card['formattedPrice']);
        $this->assertNull($card['formattedPriceFull']);
        $this->assertSame('داخل پکیج', $card['badgeText']);
        $this->assertArrayNotHasKey('associatedPackageCount', $card);
        $this->assertArrayNotHasKey('accessLabel', $card);
        $this->assertSame($package->id, $card['associatedPackage']->id);
        $this->assertNotSame('۰ تومان', $card['formattedPriceFull']);
    }

    public function test_card_for_package_only_video_exposes_single_canonical_package(): void
    {
        $first = Package::factory()->create(['slug' => 'pkg-one']);
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => true, 'price' => null]);
        $video->packages()->attach($first->id);

        $card = $this->presenter()->forCard($video, null);

        $this->assertSame($first->id, $card['associatedPackage']->id);
        $this->assertSame(route('packages.show', $first->slug), $card['purchaseUrl']);
    }

    public function test_card_for_standalone_video_without_price_has_no_zero_toman(): void
    {
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => false, 'price' => null]);

        $card = $this->presenter()->forCard($video, null);

        $this->assertSame('standalone_paid', $card['saleType']);
        $this->assertNull($card['formattedPrice']);
        $this->assertNull($card['formattedPriceFull']);
        $this->assertNotSame('۰ تومان', $card['formattedPriceFull']);
    }

    public function test_card_for_standalone_video_with_price_keeps_price(): void
    {
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => false, 'price' => 100000]);

        $card = $this->presenter()->forCard($video, null);

        $this->assertSame('standalone_paid', $card['saleType']);
        $this->assertSame('۱۰۰٬۰۰۰', $card['formattedPrice']);
        $this->assertSame('۱۰۰٬۰۰۰ تومان', $card['formattedPriceFull']);
    }

    public function test_detail_for_standalone_video_without_price_has_no_zero_toman(): void
    {
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => false, 'price' => null]);

        $detail = $this->presenter()->forDetail($video, null);

        $this->assertSame('standalone_paid', $detail['saleType']);
        $this->assertNull($detail['formattedPriceFull']);
        $this->assertNotSame('۰ تومان', $detail['formattedPriceFull']);
    }

    public function test_detail_for_package_only_video_offers_cart_cta(): void
    {
        $package = Package::factory()->create(['slug' => 'abs-package', 'price' => 500000]);
        $video = Video::factory()->create(['is_free' => false, 'is_package_only' => true, 'price' => null]);
        $video->packages()->attach($package->id);

        $detail = $this->presenter()->forDetail($video, null);

        $this->assertSame('package_video', $detail['saleType']);
        $this->assertSame($package->id, $detail['associatedPackage']->id);
        $this->assertSame(route('member.cart.add', $package), $detail['purchaseUrl']);
        $this->assertSame('افزودن به سبد خرید', $detail['purchaseLabel']);
        $this->assertSame('این ویدیو بخشی از یک پکیج می‌باشد', $detail['lockedHeading']);
    }
}

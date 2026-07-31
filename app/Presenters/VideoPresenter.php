<?php
namespace App\Presenters;

use App\Models\User;
use App\Models\Video;
use App\Services\VideoPlaybackService;

class VideoPresenter
{
    const SALE_FREE = 'free';
    const SALE_STANDALONE_PAID = 'standalone_paid';
    const SALE_PACKAGE = 'package_video';

    public function __construct(
        protected VideoPlaybackService $playbackService
    ) {}

    public function forCard(Video $video, ?User $user): array
    {
        $saleType = $this->saleType($video);
        $resolution = $this->playbackService->resolve($video, $user);
        $isAccessible = $this->playbackService->isPlayable($resolution);

        $result = [
            'saleType' => $saleType,
            'isAccessible' => $isAccessible,
            'formattedPrice' => null,
            'formattedPriceFull' => null,
            'associatedPackage' => null,
            'purchaseUrl' => null,
            'badgeText' => null,
        ];

        if ($saleType === self::SALE_FREE) {
            $result['badgeText'] = 'رایگان';
        } elseif ($saleType === self::SALE_STANDALONE_PAID) {
            $result['formattedPrice'] = formatTomanPlain($video->price);
            $result['formattedPriceFull'] = formatToman($video->price);
            if (!$isAccessible) {
                $result['badgeText'] = 'قفل شده';
                $result['purchaseUrl'] = route('member.checkout.video.show', $video);
            }
        } elseif ($saleType === self::SALE_PACKAGE) {
            $pkg = $video->packages->first();
            if ($pkg) {
                $result['associatedPackage'] = $pkg;
                if (!$isAccessible) {
                    $result['badgeText'] = 'داخل پکیج';
                    $result['purchaseUrl'] = route('packages.show', $pkg->slug);
                }
            } elseif (!$isAccessible) {
                $result['badgeText'] = 'قفل شده';
            }
        }

        return $result;
    }

    public function forDetail(Video $video, ?User $user): array
    {
        $saleType = $this->saleType($video);
        $resolution = $this->playbackService->resolve($video, $user);
        $isPlayable = $this->playbackService->isPlayable($resolution);

        $data = [
            'saleType' => $saleType,
            'isPlayable' => $isPlayable,
            'playback' => $resolution,
            'formattedPrice' => null,
            'formattedPriceFull' => null,
            'associatedPackage' => null,
            'lockedMessage' => null,
            'lockedHeading' => null,
            'purchaseUrl' => null,
            'purchaseLabel' => null,
        ];

        if ($saleType === self::SALE_STANDALONE_PAID) {
            $data['formattedPrice'] = formatTomanPlain($video->price);
            $data['formattedPriceFull'] = formatToman($video->price);
            if (!$isPlayable) {
                $data['lockedHeading'] = 'این ویدیو پولی است';
                $data['lockedMessage'] = 'برای تماشای کامل این ویدیو ابتدا باید آن را تهیه کنید.';
                $data['purchaseUrl'] = route('member.checkout.video.show', $video);
                $data['purchaseLabel'] = 'خرید ویدیو';
            }
        } elseif ($saleType === self::SALE_PACKAGE) {
            $pkg = $video->packages->first();
            if ($pkg) {
                $data['associatedPackage'] = $pkg;
                $data['formattedPriceFull'] = formatToman($pkg->price);
            }
            if (!$isPlayable) {
                $data['lockedHeading'] = 'این ویدیو بخشی از یک پکیج است';
                $data['lockedMessage'] = 'برای تماشای این ویدیو باید به پکیج مربوطه دسترسی داشته باشید.';
                if ($pkg) {
                    $data['purchaseUrl'] = route('packages.show', $pkg->slug);
                    $data['purchaseLabel'] = 'خرید اشتراک پکیج';
                }
            }
        } elseif ($saleType === self::SALE_FREE) {
            if (!$isPlayable) {
                $data['lockedHeading'] = 'ویدیو در دسترس نیست';
                $data['lockedMessage'] = 'این ویدیو در حال حاضر قابل پخش نیست.';
            }
        }

        return $data;
    }

    public function saleType(Video $video): string
    {
        if ($video->is_free) {
            return self::SALE_FREE;
        }

        $hasPackage = $video->relationLoaded('packages')
            ? $video->packages->isNotEmpty()
            : $video->packages()->exists();

        if ($hasPackage) {
            return self::SALE_PACKAGE;
        }

        return self::SALE_STANDALONE_PAID;
    }
}

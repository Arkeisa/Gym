<?php

namespace App\Services;

use App\Models\OwnerProfile;
use App\Models\SiteSetting;

class ContactInfoService
{
    public function all(): array
    {
        $owner = OwnerProfile::first();

        $phone = $owner?->contact_phone
            ?: SiteSetting::get('contact_phone');

        $email = $owner?->contact_email
            ?: SiteSetting::get('contact_email');

        $address = $owner?->stats['address']
            ?: SiteSetting::get('contact_address');

        return [
            'phone' => $phone,
            'email' => $email,
            'address' => $address,
            'available' => (bool) ($phone || $email || $address),
        ];
    }
}

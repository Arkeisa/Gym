<?php

namespace App\Http\Controllers;

use App\Models\OwnerProfile;
use App\Models\PageContent;
use App\Services\ContactInfoService;

class GymPageController extends Controller
{
    public function terms()
    {
        $page = $this->publishedPage('terms');

        return view('gym.pages.terms', compact('page'));
    }

    public function privacy()
    {
        $page = $this->publishedPage('privacy');

        return view('gym.pages.privacy', compact('page'));
    }

    public function contact(ContactInfoService $contactInfo)
    {
        $contactContent = PageContent::where('slug', 'contact')->where('is_published', true)->first();
        $ownerProfile = OwnerProfile::first();
        $contact = $contactInfo->all();

        return view('gym.pages.contact', compact('contactContent', 'ownerProfile', 'contact'));
    }

    private function publishedPage(string $pageType): ?PageContent
    {
        return PageContent::query()
            ->where('page_type', $pageType)
            ->where('is_published', true)
            ->orderByDesc('id')
            ->first();
    }
}

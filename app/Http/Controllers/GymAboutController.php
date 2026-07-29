<?php

namespace App\Http\Controllers;

use App\Models\OwnerProfile;
use App\Models\PageContent;

class GymAboutController extends Controller
{
    public function index()
    {
        $ownerProfile = OwnerProfile::first();
        $aboutContent = PageContent::where('slug', 'about')->where('is_published', true)->first();

        return view('gym.about.index', compact('ownerProfile', 'aboutContent'));
    }
}

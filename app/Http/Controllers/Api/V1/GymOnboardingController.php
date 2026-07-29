<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GymOnboardingController extends Controller
{
    public function show()
    {
        return response()->json(['message' => 'Onboarding is not available.'], 404);
    }

    public function submit(Request $request)
    {
        return response()->json(['message' => 'Onboarding is not available.'], 404);
    }
}

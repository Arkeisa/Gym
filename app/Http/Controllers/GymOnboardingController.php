<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class GymOnboardingController extends Controller
{
    public function show()
    {
        return redirect()->route('member.dashboard')->with('success', 'خوش آمدید!');
    }

    public function submit()
    {
        return redirect()->route('member.dashboard')->with('success', 'خوش آمدید!');
    }
}

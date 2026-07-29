<?php

namespace App\Http\Controllers;

use App\Services\MemberDashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GymDashboardController extends Controller
{
    protected MemberDashboardService $dashboardService;

    public function __construct(MemberDashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $data = $this->dashboardService->getDashboardData(Auth::user());

        return view('member.dashboard.index', $data);
    }
}

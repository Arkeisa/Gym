<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubscriptionResource;
use App\Models\Subscription;
use Illuminate\Http\Request;

class GymSubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::where('user_id', auth()->id())
            ->with('package')
            ->latest()
            ->get();

        return SubscriptionResource::collection($subscriptions);
    }

    public function show($id)
    {
        $subscription = Subscription::where('user_id', auth()->id())
            ->with(['package', 'payment'])
            ->findOrFail($id);

        return new SubscriptionResource($subscription);
    }
}

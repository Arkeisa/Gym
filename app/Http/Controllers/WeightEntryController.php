<?php

namespace App\Http\Controllers;

use App\Services\WeightProgressService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WeightEntryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'weight_kg' => 'required|numeric|min:20|max:400',
            'recorded_at' => 'nullable|date',
        ]);

        $recordedAt = !empty($validated['recorded_at'])
            ? Carbon::parse($validated['recorded_at'])
            : now();

        app(WeightProgressService::class)->logWeight(
            Auth::user(),
            (float) $validated['weight_kg'],
            $recordedAt
        );

        if ($request->expectsJson()) {
            return response()->json(['message' => 'وزن با موفقیت ثبت شد.']);
        }

        return back()->with('success', 'وزن با موفقیت ثبت شد.');
    }
}

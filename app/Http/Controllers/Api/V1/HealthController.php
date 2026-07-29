<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;

class HealthController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'API is running.',
            'data' => ['service' => 'supermarket-api', 'status' => 'healthy'],
        ]);
    }
}

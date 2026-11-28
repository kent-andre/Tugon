<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Support\Current;
use Illuminate\Http\JsonResponse;

/**
 * Records that the resident finished or skipped the welcome tour on Home,
 * so it is not shown again on any device. Settings can replay it with /home?tour=1.
 */
class TourController extends Controller
{
    public function __invoke(): JsonResponse
    {
        Resident::whereKey(Current::residentId())
            ->whereNull('tour_completed_at')
            ->update(['tour_completed_at' => now()]);

        return response()->json(['ok' => true]);
    }
}

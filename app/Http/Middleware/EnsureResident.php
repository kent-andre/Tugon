<?php

namespace App\Http\Middleware;

use App\Models\Resident;
use Closure;
use Illuminate\Http\Request;

class EnsureResident
{
    public function handle(Request $request, Closure $next)
    {
        $resident = session('resident_logged_in')
            ? Resident::whereKey(session('resident.id'))->where('status', 'approved')->first()
            : null;

        if (! $resident) {
            $request->session()->forget(['resident_logged_in', 'resident']);

            // Background calls (the welcome tour) get a JSON 401 instead of the login page
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your session expired. Please log in again.'], 401);
            }
            // Only pages can be returned to after login; a form post would land on a 405 error
            if ($request->isMethod('GET')) {
                session(['intended_url' => $request->fullUrl()]);
            }

            return redirect('/login');
        }

        // Keeps name, email and purok current if barangay staff corrected them.
        session(['resident' => $resident->sessionData()]);

        return $next($request);
    }
}

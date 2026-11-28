<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoomieProfile
{
    /**
     * Send users without a roomie profile to the questionnaire.
     *
     * Uses exists() instead of loading the relation so the profile is never
     * attached to the user that HandleInertiaRequests shares with the page.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->roomieProfile()->exists()) {
            return redirect()->route('roomie-profile.create');
        }

        return $next($request);
    }
}

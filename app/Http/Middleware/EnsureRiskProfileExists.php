<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRiskProfileExists
{
    /**
     * Redirect to risk profile quiz if user hasn't completed one yet (US-B1 AC2).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->riskProfile === null) {
            return redirect()->route('quiz.risk-profile');
        }

        return $next($request);
    }
}

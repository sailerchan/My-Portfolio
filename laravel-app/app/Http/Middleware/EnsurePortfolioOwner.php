<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortfolioOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            $request->user() !== null
                && strtolower($request->user()->email) === strtolower((string) config('portfolio.owner_email')),
            403,
        );

        return $next($request);
    }
}

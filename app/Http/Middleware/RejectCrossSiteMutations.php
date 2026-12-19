<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RejectCrossSiteMutations
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethodSafe()) {
            $site = $request->headers->get('Sec-Fetch-Site');

            if (is_string($site) && ! in_array($site, ['same-origin', 'none'], true)) {
                abort(403);
            }
        }

        return $next($request);
    }
}

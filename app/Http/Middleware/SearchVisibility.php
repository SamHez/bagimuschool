<?php

namespace App\Http\Middleware;

use App\Support\Site;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SearchVisibility
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! Site::indexingEnabled() || $request->is('admin', 'admin/*', 'filament/*', 'livewire', 'livewire/*', 'livewire-*/*', 'up') || $response->getStatusCode() >= 400) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}

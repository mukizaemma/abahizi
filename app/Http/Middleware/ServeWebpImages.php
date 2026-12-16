<?php

namespace App\Http\Middleware;

use App\Support\WebpImages;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Points public HTML pages at the lighter WebP copies made by `php artisan images:optimize`.
 */
class ServeWebpImages
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET')
            || $response->getStatusCode() !== 200
            || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            || ! is_dir(WebpImages::root() . '/' . WebpImages::DIR)
            || method_exists($response, 'getFile')
        ) {
            return $response;
        }

        $content = $response->getContent();
        // Public pages only: the public layout marks <body> with "site-editorial".
        if (is_string($content) && str_contains($content, 'site-editorial')) {
            $response->setContent(WebpImages::rewriteHtml($content));
        }

        return $response;
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * After an admin saves a form, bring them back to the page they were editing
 * (admin forms send `_return_to`, added by the admin layout's script), instead of
 * whichever list page the controller would otherwise open.
 *
 * Left alone: creating, deleting and sign-in actions, failed validation, and
 * redirects that already go back to the same page.
 */
class ReturnToEditedPage
{
    private const SKIP_ACTIONS = '/^(store|create|add|destroy|delete|remove|trash|login|logout|register|password|authenticate)/i';

    public function handle(Request $request, Closure $next): Response
    {
        $returnTo = null;
        if (! $request->isMethod('GET') && $request->request->has('_return_to')) {
            $returnTo = (string) $request->request->get('_return_to');
            // Keep it out of the controller's input (some controllers fill models from all input).
            $request->request->remove('_return_to');
        }

        $response = $next($request);

        if ($returnTo === null
            || ! $response instanceof RedirectResponse
            || ! $this->isSafePath($returnTo)
            || $request->session()->has('errors')
            || $this->isSkippedAction($request)
        ) {
            return $response;
        }

        $target = parse_url($response->getTargetUrl(), PHP_URL_PATH) ?: '/';
        $origin = parse_url($returnTo, PHP_URL_PATH) ?: '/';
        if (rtrim($target, '/') === rtrim($origin, '/')) {
            return $response;
        }

        return redirect()->to($returnTo);
    }

    private function isSafePath(string $path): bool
    {
        return str_starts_with($path, '/') && ! str_starts_with($path, '//') && ! str_contains($path, '\\');
    }

    private function isSkippedAction(Request $request): bool
    {
        $action = $request->route()?->getActionMethod() ?? '';

        return $action === '' || preg_match(self::SKIP_ACTIONS, $action) === 1;
    }
}

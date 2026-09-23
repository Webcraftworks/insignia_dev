<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class DynamicRedirectMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Schema::hasTable('redirects')) {
            $redirect = $this->resolveRedirect($request);

            if ($redirect) {
                return $this->buildRedirectResponse($redirect);
            }
        }

        $response = $next($request);

        if ($response->getStatusCode() !== 404) {
            return $response;
        }

        if (! Schema::hasTable('redirects')) {
            return $response;
        }

        $fallbackRedirect = $this->resolveRedirect($request);

        if (! $fallbackRedirect) {
            return $response;
        }

        return $this->buildRedirectResponse($fallbackRedirect);
    }

    protected function resolveRedirect(Request $request): ?Redirect
    {
        $path = '/'.trim((string) $request->path(), '/');
        $candidates = array_values(array_unique([
            $path,
            strtolower($path),
            trim($path, '/'),
            strtolower(trim($path, '/')),
            ltrim($path, '/'),
            strtolower(ltrim($path, '/')),
            $request->getSchemeAndHttpHost().$path,
            strtolower($request->getSchemeAndHttpHost().$path),
            rtrim($request->getSchemeAndHttpHost().$path, '/'),
            strtolower(rtrim($request->getSchemeAndHttpHost().$path, '/')),
        ]));

        foreach (Redirect::all() as $redirect) {
            $storedCandidates = array_values(array_unique([
                $this->normalizeUrl((string) $redirect->old_url),
                strtolower($this->normalizeUrl((string) $redirect->old_url)),
                trim((string) $redirect->old_url, '/'),
                strtolower(trim((string) $redirect->old_url, '/')),
                strtolower((string) $redirect->old_url),
                rtrim((string) $redirect->old_url, '/'),
                strtolower(rtrim((string) $redirect->old_url, '/')),
            ]));

            foreach ($candidates as $candidate) {
                foreach ($storedCandidates as $storedCandidate) {
                    if (strtolower((string) $candidate) === strtolower((string) $storedCandidate)) {
                        return $redirect;
                    }

                    if (strtolower(rtrim((string) $candidate, '/')) === strtolower(rtrim((string) $storedCandidate, '/'))) {
                        return $redirect;
                    }
                }
            }
        }

        return null;
    }

    protected function normalizeUrl(string $value): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return '/';
        }

        $parsed = parse_url($value);
        $path = $parsed['path'] ?? $value;
        $path = preg_replace('#/+#', '/', $path);
        $path = '/'.trim((string) $path, '/');

        return $path === '' ? '/' : $path;
    }

    protected function buildRedirectResponse(Redirect $redirect): Response
    {
        $target = trim((string) $redirect->new_url);

        if ($target === '') {
            abort(500, 'Redirect target cannot be empty.');
        }

        if (! preg_match('/^(https?:)?\/\//i', $target) && ! str_starts_with($target, '/')) {
            $target = '/'.$target;
        }

        return redirect()->to($target, (int) $redirect->redirect_type ?: 302);
    }
}

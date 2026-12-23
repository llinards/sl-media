<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectDuplicateUrls
{
    /**
     * Send "/darbi/" and "/index.php/darbi" to "/darbi", so search engines see one address for each page.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo();
        $isDuplicate = $request->getBaseUrl() !== '' || ($path !== '/' && str_ends_with($path, '/'));

        if (! $isDuplicate || ! $request->isMethodSafe()) {
            return $next($request);
        }

        $query = (string) $request->server('QUERY_STRING');

        return redirect()->away(
            $request->getSchemeAndHttpHost().'/'.trim($path, '/').($query === '' ? '' : "?{$query}"),
            Response::HTTP_MOVED_PERMANENTLY,
        );
    }
}

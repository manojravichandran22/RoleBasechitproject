<?php
// app/Http/Middleware/CanMiddleware.php
// app/Http/Middleware/CanMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Gate;

class CanMiddleware
{
    public function handle($request, Closure $next, string $ability)
    {
        if (!Gate::forUser($request->user())->allows('permission', $ability)) {
            abort(403);
        }

        return $next($request);
    }
}

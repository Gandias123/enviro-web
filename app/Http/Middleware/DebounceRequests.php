<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiter;

class DebounceRequests
{
    protected $limiter;

    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    public function handle(Request $request, Closure $next, $maxAttempts = 1, $decaySeconds = 30)
    {
        $key = $this->resolveRequestSignature($request);

        if ($this->limiter->tooManyAttempts($key, $maxAttempts)) {
            return response()->json(['error' => 'Too many attempts. Please try again later.'], 202);
        }

        $this->limiter->hit($key, $decaySeconds);

        return $next($request);
    }

    protected function resolveRequestSignature(Request $request)
    {
        return sha1($request->method() . '|' . $request->server('SERVER_NAME') . '|' . $request->path() . '|' . $request->ip());
    }
}

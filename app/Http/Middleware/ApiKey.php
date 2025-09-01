<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;

class ApiKey
{
    public function handle($request, Closure $next)
    {
        $key = $request->get('api_key');

        if (!$key || $key !== config('app.api_key')) {
            throw new AuthenticationException('Invalid api key');
        }

        return $next($request);
    }
}

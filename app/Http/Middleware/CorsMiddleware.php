<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorsMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $allowedOrigins = ['http://localhost:4200', 'http://127.0.0.1:4200'];
        $origin = $request->headers->get('Origin');

        $responseHeaders = [
            'Access-Control-Allow-Methods' => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With, Accept',
            'Access-Control-Allow-Credentials' => 'true',
            'Access-Control-Expose-Headers' => 'Authorization',
        ];

        if (in_array($origin, $allowedOrigins, true)) {
            $responseHeaders['Access-Control-Allow-Origin'] = $origin;
        } else {
            $responseHeaders['Access-Control-Allow-Origin'] = 'http://localhost:4200';
        }

        if ($request->getMethod() === 'OPTIONS') {
            return response()->noContent(204)->withHeaders($responseHeaders);
        }

        $response = $next($request);

        foreach ($responseHeaders as $key => $value) {
            $response->headers->set($key, $value);
        }

        return $response;
    }
}

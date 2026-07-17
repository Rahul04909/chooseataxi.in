<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $user = auth()->user();
        if (@$user->status == 'Inactive') {
            return response(['errors' => 'Sorry! Your account is inactive.'], 422);
        }
        return $response;
    }
}
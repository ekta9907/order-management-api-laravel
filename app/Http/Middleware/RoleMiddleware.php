<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next ): Response
    {

            $user = $request->user();
            $role= 'admin';

        if (!$user || $user->role !== $role) {

            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to access this resource.'
            ], 403);
        }


        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StateBasedFiltering
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Add current user's state to request for easy access
        if (auth()->check()) {
            $user = auth()->user();
            
            // Store user state in request
            $request->merge([
                'user_state_id' => $user->state_id,
                'is_super_admin' => $user->hasRole('super_admin'),
            ]);
        }

        return $next($request);
    }
}

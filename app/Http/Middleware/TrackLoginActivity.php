<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\LoginActivity;

class TrackLoginActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // This middleware is now mainly for tracking session activity
        // Login activities are created in AuthController during login
        if (Auth::check()) {
            $user = Auth::user();
            
            // Update last activity timestamp for active sessions
            $activeActivity = LoginActivity::where('user_id', $user->id)
                ->where('is_active', true)
                ->where('ip_address', $request->ip())
                ->first();
            
            if ($activeActivity) {
                // Update the activity timestamp to show user is still active
                $activeActivity->touch();
            }
        }
        
        return $next($request);
    }
}

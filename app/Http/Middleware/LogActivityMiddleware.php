<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class LogActivityMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $method = $request->method();
        $url = $request->fullUrl();
        $ip = $request->ip();
        $userAgent = $request->userAgent();

        // Log aktivitas berdasarkan method HTTP
        if ($method === 'POST') {
            Log::info('Data Creation', [
                'user_id' => $user ? $user->id : 'guest',
                'user_name' => $user ? $user->name : 'guest',
                'action' => 'CREATE',
                'url' => $url,
                'ip' => $ip,
                'user_agent' => $userAgent,
                'data' => $request->except(['password', 'password_confirmation', '_token'])
            ]);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            Log::info('Data Update', [
                'user_id' => $user ? $user->id : 'guest',
                'user_name' => $user ? $user->name : 'guest',
                'action' => 'UPDATE',
                'url' => $url,
                'ip' => $ip,
                'user_agent' => $userAgent,
                'data' => $request->except(['password', 'password_confirmation', '_token', '_method'])
            ]);
        } elseif ($method === 'DELETE') {
            Log::warning('Data Deletion', [
                'user_id' => $user ? $user->id : 'guest',
                'user_name' => $user ? $user->name : 'guest',
                'action' => 'DELETE',
                'url' => $url,
                'ip' => $ip,
                'user_agent' => $userAgent,
                'data' => $request->all()
            ]);
        }

        return $next($request);
    }
}

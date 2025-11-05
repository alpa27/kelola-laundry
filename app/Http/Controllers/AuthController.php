<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LoginActivity;
use App\Traits\LogsActivity;

class AuthController extends Controller
{
    use LogsActivity;
    public function showLogin()
    {
        return view ('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Create login activity record
            LoginActivity::create([
                'user_id' => Auth::id(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'login_type' => 'web',
                'login_at' => now(),
                'is_active' => true
            ]);

            // Log activity
            $this->logLogin();

            // redirect sesuai role
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect('/admin');
            } elseif ($role === 'kasir') {
                return redirect('/kasir');
            } elseif ($role === 'owner') {
                return redirect('/owner');
            }
        }

        return back()->withErrors([
            'username' => 'Username atau password salah',
        ]);
    }

    // logout
    public function logout(Request $request)
    {
        // Mark active login activities as inactive
        if (Auth::check()) {
            LoginActivity::where('user_id', Auth::id())
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'logout_at' => now()
                ]);

            // Log logout activity
            $this->logLogout();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

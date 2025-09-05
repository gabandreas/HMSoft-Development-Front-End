<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckUserIdle
{
    public function handle($request, Closure $next)
    {
        // Ambil waktu terakhir aktif dari session
        $lastActivity = Session::get('last_activity');

        // Waktu sekarang
        $now = now();

        // Jika user aktif dan idle lebih dari 10 menit (600 detik)
        if ($lastActivity && $now->diffInSeconds($lastActivity) > 600) {
            Auth::logout(); // Logout user
            Session::flush(); // Hapus semua data session
            return redirect('/login')->with('message', 'You have been logged out due to inactivity.');
        }

        // Update waktu terakhir aktif
        Session::put('last_activity', $now);

        return $next($request);
    }
}

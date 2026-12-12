<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * $roles dapat dipisahkan tanda koma: role:admin atau role:admin,courier
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = Auth::user();

        // Jika role user tidak ada di dalam role yang diizinkan untuk rute ini
        if (!in_array($user->role, $roles)) {
            // Arahkan kembali ke dashboard masing-masing jika mencoba buka halaman orang lain
            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard')->with('error', 'Akses ditolak ke rute tersebut.'),
                'courier' => redirect()->route('courier.dashboard')->with('error', 'Akses ditolak ke rute tersebut.'),
                default => redirect()->route('customer.catalog')->with('error', 'Akses ditolak ke rute tersebut.'),
            };
        }

        return $next($request);
    }
}
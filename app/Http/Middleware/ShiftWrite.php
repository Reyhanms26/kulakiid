<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Di luar jam shift, Kasir/Koki hanya boleh membaca (GET). Semua aksi tulis ditolak di backend. */
class ShiftWrite
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->isMethodSafe() && $request->user()?->isOffShift()) {
            $msg = 'Di luar jam shift Anda. Halaman hanya dapat dibaca.';
            return $request->expectsJson() ? response()->json(['message' => $msg], 403) : back()->withErrors(['shift' => $msg]);
        }
        return $next($request);
    }
}

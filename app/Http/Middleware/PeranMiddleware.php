<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PeranMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        if (! Auth::check()) {
            $ruteTujuan = $request->is('admin', 'admin/*') ? 'admin.login' : 'login';

            return redirect()->route($ruteTujuan)->with('pesan_error', 'Silakan masuk ke akun Anda terlebih dahulu.');
        }

        $pengguna = Auth::user();

        if (! in_array($pengguna->peran, $peran, true)) {
            // Jika kasir mencoba akses rute admin
            if ($pengguna->peran === 'kasir') {
                return redirect()->route('kasir.dasbor')->with('pesan_peringatan', 'Akses dibatasi: Halaman tersebut khusus untuk Administrator.');
            }

            // Jika admin mencoba akses rute kasir
            if ($pengguna->peran === 'admin') {
                return redirect()->route('admin.dasbor')->with('pesan_peringatan', 'Akses dialihkan ke dasbor Administrator.');
            }

            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk membuka halaman ini.');
        }

        return $next($request);
    }
}

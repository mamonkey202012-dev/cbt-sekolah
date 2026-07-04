<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles  (menggunakan variadic parameter untuk mendukung multi-role)
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Pastikan user sudah login terlebih dahulu
        if (! $request->user()) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil data role user secara aman
        $userRole = $request->user()->role;

        // Antisipasi jika 'role' di model User adalah sebuah relasi (Object), 
        // kita ambil properti 'name' atau 'slug'-nya. Jika kolom biasa, ambil langsung teksnya.
        if (is_object($userRole)) {
            $userRole = $userRole->name ?? $userRole->slug ?? null;
        }

        // Konversi ke string untuk memastikan kecocokan tipe data saat in_array
        $userRoleString = strval($userRole);

        // 3. Periksa apakah role user ada di dalam daftar role yang diizinkan
        if (! in_array($userRoleString, $roles)) {
            // Jika tidak diizinkan, batalkan request dengan response HTTP 403 Forbidden
            abort(Response::HTTP_FORBIDDEN, 'Akses ditolak. Anda tidak memiliki wewenang untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
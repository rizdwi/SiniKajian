<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cache CDN untuk HTML beranda polos (GET / tanpa query).
 *
 * Aman karena HTML beranda kini IDENTIK untuk semua pengunjung:
 * personalisasi (sapaan, avatar, banner infaq, bookmark, status
 * login, token CSRF, flash) tidak lagi dirender server — diambil
 * client-side dari /api/me (no-store). Middleware ini hanya
 * melepas Set-Cookie sesi dari respons beranda dan memasang header
 * cache CDN; tanpa Set-Cookie, edge Vercel bisa menyimpan HTML-nya.
 * Sesi pengguna tidak terpengaruh: cookie lama di browser tetap ada,
 * dan /api/me yang menetapkan/memperbarui cookie sesi (no-store).
 *
 * JANGAN tambahkan pemisahan cache berdasarkan cookie di sini atau
 * di vercel.json — terbukti tidak memisahkan cache key Vercel
 * (insiden 20 Des 2026, revert 42be93c).
 */
class CacheableHome
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $isBareHome = $request->isMethod('GET')
            && $request->path() === '/'
            && empty($request->query());

        if ($isBareHome && $response->getStatusCode() === 200) {
            $response->headers->remove('Set-Cookie');
            $response->headers->set('Cache-Control', 'public, max-age=0, s-maxage=120, stale-while-revalidate=600, stale-if-error=86400');
            $response->headers->set('Vercel-CDN-Cache-Control', 'public, s-maxage=120, stale-while-revalidate=600, stale-if-error=86400');
        }

        return $response;
    }
}

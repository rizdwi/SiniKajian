<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cache CDN khusus tamu untuk beranda (20 Des 2026).
 *
 * AKAR MASALAH: beranda selalu X-Vercel-Cache MISS + cookie sesi,
 * jadi tiap kunjungan menarik HTML penuh dari origin. Pola itu yang
 * menghabiskan Fast Origin Transfer 10,14/10 GB dan mem-pause tim
 * Vercel Nov 2026. HTML tamu identik untuk semua tamu (sapaan
 * "Tamu", bookmark kosong, tanpa banner infaq) kecuali token CSRF —
 * token di-refresh malas oleh JS lewat /api/csrf-token sebelum
 * form kirim info dibuka (lihat refreshCsrfToken di public/js/home.js),
 * jadi HTML ter-cache tidak membocorkan token sesi siapa pun.
 *
 * PEMISAHAN LOGIN/TAMU ada di vercel.json: request ber-cookie sesi
 * (majelisku-session — selalu ada saat login karena driver cookie)
 * diarahkan ke varian Cache-Control private, sehingga CDN tidak
 * pernah menyajikan HTML tamu ke pengguna login. Middleware ini
 * hanya memutuskan respons BOLEH disimpan CDN: tamu murni, tanpa
 * flash, tanpa identitas auth di sesi. Set-Cookie dilepas dari
 * respons ter-cache (sesi tamu tidak dibutuhkan; token diambil
 * terpisah saat benar-benar diperlukan).
 */
class GuestHomeCache
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->cacheable($request, $response)) {
            return $response;
        }

        // Lepas semua Set-Cookie: respons bersama tidak boleh membawa
        // sesi/token milik request yang memanaskan cache.
        foreach ($response->headers->getCookies() as $cookie) {
            $response->headers->removeCookie(
                $cookie->getName(),
                $cookie->getPath(),
                $cookie->getDomain()
            );
        }
        $response->headers->remove('Set-Cookie');

        $response->headers->set(
            'Cache-Control',
            'public, max-age=0, s-maxage=60, stale-while-revalidate=300, stale-if-error=86400'
        );
        $response->headers->set(
            'Vercel-CDN-Cache-Control',
            'public, s-maxage=60, stale-while-revalidate=300, stale-if-error=86400'
        );

        return $response;
    }

    private function cacheable(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->path() !== '/') {
            return false;
        }
        // Hanya URL polos: varian query (filter/pagination server)
        // tidak ikut ter-cache.
        if ($request->getQueryString() !== null && $request->getQueryString() !== '') {
            return false;
        }
        if ($response->getStatusCode() !== 200) {
            return false;
        }
        if ($request->headers->has('Authorization')) {
            return false;
        }
        // Pengguna login / sesi beridentitas / flash: HTML personal,
        // tidak pernah disimpan CDN.
        if (Auth::check()) {
            return false;
        }
        if ($request->hasSession()) {
            $session = $request->session();
            if ($session->has('auth_identity') || $session->has('success') || $session->has('error')) {
                return false;
            }
        }

        return true;
    }
}

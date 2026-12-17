<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ProtectPublicShop
{
    /**
     * Bot scraper berat yang sering memicu lonjakan CPU/RAM/DB di shared hosting.
     */
    private const BLOCKED_BOTS = [
        'ahrefsbot',
        'semrushbot',
        'bytespider',
        'gptbot',
        'claudebot',
        'anthropic-ai',
        'petalbot',
        'mj12bot',
        'dotbot',
        'blexbot',
        'dataforseobot',
        'yandexbot',
        'barkrowler',
        'seekerspider',
        'ccbot',
        'omgili',
        'magpie-crawler',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // 1. Blokir bot scraper berat secara instan (0 query DB, 0 session)
        $ua = strtolower((string) $request->userAgent());
        if ($ua !== '') {
            foreach (self::BLOCKED_BOTS as $bot) {
                if (str_contains($ua, $bot)) {
                    return response('Access denied.', 403);
                }
            }
        }

        // 2. Rate-limiter berbasis File Cache lokal (tidak menyentuh MySQL)
        $ip = $request->ip() ?: 'unknown';
        $isPostOrAjax = !$request->isMethod('GET') || $request->is('shop/chatbot/*') || $request->is('shop/review');
        $limit = $isPostOrAjax ? 20 : 80;
        $bucket = ($isPostOrAjax ? 'shop_rl_post_' : 'shop_rl_get_') . md5($ip) . '_' . floor(time() / 60);

        try {
            $store = Cache::store('file');
            $hits = (int) $store->get($bucket, 0) + 1;
            $store->put($bucket, $hits, 70);

            if ($hits > $limit) {
                if ($request->expectsJson() || $isPostOrAjax) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Terlalu banyak permintaan. Silakan tunggu sebentar.',
                    ], 429);
                }

                return response('Terlalu banyak permintaan. Silakan coba lagi dalam 1 menit.', 429);
            }
        } catch (\Throwable) {
            // Jangan gagalkan request jika direktori cache belum siap
        }

        // 3. Stateless session untuk pengunjung publik tanpa cookie sesi login
        //    Mencegah jutaan INSERT ke tabel `sessions` MySQL oleh bot/pengunjung anonim.
        if ($request->is('shop') || $request->is('shop/*') || $request->is('/')) {
            $sessionCookieName = (string) config('session.cookie', 'laravel_session');
            $hasSessionCookie = $request->cookies->has($sessionCookieName);
            $isAdminPreview = $request->has('preview') && $hasSessionCookie;

            if (!$isAdminPreview && $request->isMethod('GET')) {
                config(['session.driver' => 'array']);
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Turns away obvious scraping tools on pages that show member data.
 * Link-preview bots (Facebook, WhatsApp, Telegram...) are NOT blocked so sharing still works.
 */
class BlockScrapers
{
    private const BAD = [
        'python-requests', 'python-urllib', 'aiohttp', 'httpx', 'scrapy', 'curl/', 'wget', 'libwww', 'go-http-client',
        'java/', 'okhttp', 'axios', 'node-fetch', 'undici', 'guzzle', 'php/', 'headlesschrome', 'phantomjs', 'puppeteer',
        'playwright', 'selenium', 'httrack', 'webcopier', 'sitesucker', 'semrush', 'ahrefs', 'mj12bot', 'dotbot',
        'petalbot', 'bytespider', 'gptbot', 'ccbot', 'claudebot', 'anthropic-ai', 'perplexitybot', 'dataforseo', 'scraper',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $ua = strtolower((string) $request->userAgent());
        if ($ua === '') {
            abort(403);
        }
        foreach (self::BAD as $bad) {
            if (str_contains($ua, $bad)) {
                abort(403);
            }
        }
        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, noarchive, noimageindex');
        return $response;
    }
}

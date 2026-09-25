<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/site-config.php';
require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/blog.php';
require_once __DIR__ . '/press.php';
require_once __DIR__ . '/seo.php';

// IndexNow is a single POST that tells Bing, Yandex, Seznam and Naver that a
// URL changed, instead of waiting for them to crawl the sitemap again. Google
// does not participate, so this does nothing for Google rankings; it is worth
// having because it is one request and it makes Bing pick up a new article in
// hours rather than weeks.
//
// The key is a random string that has to be readable at
// https://my.apexbeauty.at/<key>.txt for the ping to be trusted. That file is
// committed next to this one. Rotating the key means writing a new file and
// setting APEX_INDEXNOW_KEY; the old file can then be deleted.
const APEX_INDEXNOW_ENDPOINT = 'https://api.indexnow.org/IndexNow';
const APEX_INDEXNOW_DEFAULT_KEY = 'a5653c72dbf6c6a1310ef43891d1d09d';

function apex_indexnow_key(): string
{
    $key = (string) apex_env('APEX_INDEXNOW_KEY', APEX_INDEXNOW_DEFAULT_KEY);
    return preg_match('/^[A-Za-z0-9-]{8,128}$/', $key) === 1 ? $key : '';
}

function apex_indexnow_enabled(): bool
{
    // Never ping from a laptop or a staging copy: the receiving engines would
    // be handed localhost URLs, and the key file would not resolve anyway.
    if (apex_indexnow_key() === '') {
        return false;
    }
    if (function_exists('apex_is_dev') && apex_is_dev()) {
        return false;
    }
    return str_starts_with(APEX_SITE_URL, 'https://');
}

// Called after a post or press entry is published. Failure is deliberately
// silent: a search engine being unreachable must never stop the admin panel
// from saving, and nothing on the site depends on the answer.
function apex_indexnow_submit(array $urls): bool
{
    if (!apex_indexnow_enabled()) {
        return false;
    }
    $host = parse_url(APEX_SITE_URL, PHP_URL_HOST);
    if (!is_string($host) || $host === '') {
        return false;
    }
    $clean = [];
    foreach ($urls as $url) {
        if (is_string($url) && str_starts_with($url, APEX_SITE_URL)) {
            $clean[$url] = true;
        }
    }
    $clean = array_keys($clean);
    if ($clean === []) {
        return false;
    }
    // The endpoint caps a single submission at 10,000 URLs; this site will
    // never approach that, but the slice keeps the promise explicit.
    $payload = json_encode([
        'host' => $host,
        'key' => apex_indexnow_key(),
        'keyLocation' => rtrim(APEX_SITE_URL, '/') . '/' . apex_indexnow_key() . '.txt',
        'urlList' => array_slice($clean, 0, 10000),
    ], JSON_UNESCAPED_SLASHES);
    if (!is_string($payload)) {
        return false;
    }

    if (function_exists('curl_init')) {
        $ch = curl_init(APEX_INDEXNOW_ENDPOINT);
        if ($ch === false) {
            return false;
        }
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json; charset=utf-8'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 4,
            CURLOPT_CONNECTTIMEOUT => 2,
        ]);
        $ok = curl_exec($ch) !== false;
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        return $ok && $status >= 200 && $status < 300;
    }

    $context = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json; charset=utf-8\r\n",
        'content' => $payload,
        'timeout' => 4,
        'ignore_errors' => true,
    ]]);
    return @file_get_contents(APEX_INDEXNOW_ENDPOINT, false, $context) !== false;
}

// Publishing an article is the only moment worth pinging: a draft has no URL
// worth crawling, and a saved edit to a live post is exactly what IndexNow
// exists for. Both helpers submit one URL per language the item was really
// written in, which is the same set the sitemap and hreflang tags use.
function apex_indexnow_publish_blog(array $post): void
{
    if (($post['status'] ?? '') !== 'published') {
        return;
    }
    $urls = [];
    foreach (array_merge(['de'], APEX_URL_LANGS) as $lang) {
        if (apex_blog_has_language($post, $lang)) {
            $urls[] = apex_blog_url(apex_blog_post_path($post['slug'], $lang));
        }
    }
    apex_indexnow_submit($urls);
}

function apex_indexnow_publish_press(array $item): void
{
    if (($item['status'] ?? '') !== 'published') {
        return;
    }
    // A press entry has no page of its own; what changed is the press index,
    // so that is what the engines are told to recrawl.
    $urls = [];
    foreach (array_merge(['de'], APEX_URL_LANGS) as $lang) {
        if (apex_press_has_language($item, $lang)) {
            $urls[] = apex_seo_url('press', $lang);
        }
    }
    apex_indexnow_submit($urls);
}

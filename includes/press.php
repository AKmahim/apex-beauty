<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/site-config.php';
require_once __DIR__ . '/i18n.php';
// apex_press_slugify() delegates to the blog's transliteration, so the two
// produce identical ids for the same title. Requiring it here rather than
// relying on the caller means press.php works standalone; without this,
// creating an entry from a context that had not already loaded blog.php was
// a fatal error.
require_once __DIR__ . '/blog.php';

// Press coverage: articles about Apex Beauty published somewhere else.
//
// Deliberately not the blog. A blog post is our text on our server and the
// whole point of a press item is that the text lives on a newspaper's site.
// So an item here is a reference: who published it, when, where it is, and a
// short description written by us in each of the site's languages.
//
// One JSON file per item, same as the blog, so adding a mention never
// rewrites the others and every change is a single file in git.

const APEX_PRESS_DIR = APEX_DATA_DIR . '/press';
const APEX_PRESS_MEDIA_DIR = APEX_ROOT . '/assets/press';
const APEX_PRESS_STATUSES = ['draft', 'published'];

// Written by us, per site language. The article itself stays in whatever
// language the outlet published it in; that is recorded separately in
// articleLang so the card can say so.
const APEX_PRESS_LANG_FIELDS = ['title', 'excerpt', 'quote', 'thumbAlt'];

function apex_press_dir(): string
{
    if (!is_dir(APEX_PRESS_DIR)) {
        mkdir(APEX_PRESS_DIR, 0775, true);
    }
    return APEX_PRESS_DIR;
}

function apex_press_media_dir(): string
{
    if (!is_dir(APEX_PRESS_MEDIA_DIR)) {
        mkdir(APEX_PRESS_MEDIA_DIR, 0775, true);
    }
    return APEX_PRESS_MEDIA_DIR;
}

function apex_press_slugify(string $value): string
{
    return apex_blog_slugify($value);
}

function apex_press_valid_id(string $id): bool
{
    return $id !== '' && strlen($id) <= 120 && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $id) === 1;
}

function apex_press_path(string $id): ?string
{
    return apex_press_valid_id($id) ? apex_press_dir() . '/' . $id . '.json' : null;
}

function apex_press_empty_langs(): array
{
    return array_fill_keys(APEX_CONTENT_LANGS, '');
}

/**
 * An external URL we are willing to link to. Anything that is not plain http
 * or https is rejected outright, because this value ends up in an href on a
 * public page and a javascript: URL there would be a scripting hole that the
 * admin panel handed to every visitor.
 */
function apex_press_clean_url(string $url): string
{
    $url = trim($url);
    if ($url === '') {
        return '';
    }
    if (!preg_match('#^https?://#i', $url)) {
        // Someone pasted "kurier.at/artikel" without a scheme.
        $url = 'https://' . ltrim($url, '/');
    }
    if (filter_var($url, FILTER_VALIDATE_URL) === false) {
        return '';
    }
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true) ? $url : '';
}

// The outlet's domain, used as a fallback label and to fetch its favicon.
function apex_press_host(string $url): string
{
    $host = strtolower((string) parse_url($url, PHP_URL_HOST));
    return preg_replace('/^www\./', '', $host) ?? $host;
}

/**
 * Media paths may only ever name a file the upload endpoint put in
 * assets/press. Previously the value was stored as sent, so a hand-edited
 * request could point the image at a traversal path or, worse, at a remote
 * URL that would then load on every view of the press page.
 */
function apex_press_clean_media(string $path): string
{
    $path = trim($path);
    if ($path === '') {
        return '';
    }
    $path = ltrim($path, '/');
    if (!preg_match('#^assets/press/[A-Za-z0-9._-]+$#', $path)) {
        return '';
    }
    if (str_contains($path, '..')) {
        return '';
    }
    return is_file(APEX_ROOT . '/' . $path) ? $path : '';
}

function apex_press_normalise(array $item, string $id): array
{
    $out = [
        'id' => $id,
        'status' => in_array($item['status'] ?? '', APEX_PRESS_STATUSES, true) ? $item['status'] : 'draft',
        'publishedAt' => is_string($item['publishedAt'] ?? null) && $item['publishedAt'] !== ''
            ? $item['publishedAt'] : gmdate('Y-m-d'),
        'updatedAt' => is_string($item['updatedAt'] ?? null) && $item['updatedAt'] !== ''
            ? $item['updatedAt'] : gmdate('Y-m-d'),
        'outlet' => is_string($item['outlet'] ?? null) ? trim($item['outlet']) : '',
        'url' => apex_press_clean_url(is_string($item['url'] ?? null) ? $item['url'] : ''),
        // The language the article itself is written in, which is often not
        // the language of the page showing it.
        'articleLang' => is_string($item['articleLang'] ?? null) && $item['articleLang'] !== ''
            ? strtolower(substr($item['articleLang'], 0, 5)) : 'de',
        'logo' => apex_press_clean_media(is_string($item['logo'] ?? null) ? $item['logo'] : ''),
        // The picture shown on the card. Stored as a site-relative path under
        // assets/press, never as a remote URL: hotlinking a newspaper's image
        // breaks when they reorganise their CDN and is not ours to serve.
        'thumb' => apex_press_clean_media(is_string($item['thumb'] ?? null) ? $item['thumb'] : ''),
        // Pins an entry to the top of the list regardless of date.
        'featured' => !empty($item['featured']),
    ];

    foreach (APEX_PRESS_LANG_FIELDS as $field) {
        $value = $item[$field] ?? null;
        $langs = apex_press_empty_langs();
        if (is_array($value)) {
            foreach (APEX_CONTENT_LANGS as $lang) {
                if (isset($value[$lang]) && is_string($value[$lang])) {
                    $langs[$lang] = $value[$lang];
                }
            }
        } elseif (is_string($value)) {
            $langs['de'] = $value;
        }
        $out[$field] = $langs;
    }

    return $out;
}

function apex_press_get(string $id): ?array
{
    $path = apex_press_path($id);
    if ($path === null || !is_file($path)) {
        return null;
    }
    $data = json_decode((string) file_get_contents($path), true);
    return is_array($data) ? apex_press_normalise($data, $id) : null;
}

function apex_press_save(string $id, array $item): ?array
{
    $path = apex_press_path($id);
    if ($path === null) {
        return null;
    }
    $existing = apex_press_get($id);
    $merged = apex_press_normalise(array_merge($existing ?? [], $item), $id);
    $merged['updatedAt'] = gmdate('Y-m-d');
    file_put_contents(
        $path,
        json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    );
    return $merged;
}

function apex_press_delete(string $id): bool
{
    $path = apex_press_path($id);
    return $path !== null && is_file($path) && unlink($path);
}

/**
 * All items, newest first. Published only by default, so the public page and
 * the sitemap never have to remember to filter.
 */
function apex_press_all(bool $publishedOnly = true): array
{
    $items = [];
    foreach (glob(apex_press_dir() . '/*.json') ?: [] as $file) {
        $id = basename($file, '.json');
        $item = apex_press_get($id);
        if ($item === null) {
            continue;
        }
        if ($publishedOnly && ($item['status'] !== 'published' || $item['url'] === '')) {
            continue;
        }
        $items[] = $item;
    }
    usort($items, static function (array $a, array $b): int {
        if ($a['featured'] !== $b['featured']) {
            return $a['featured'] ? -1 : 1;
        }
        return strcmp($b['publishedAt'], $a['publishedAt']) ?: strcmp($b['updatedAt'], $a['updatedAt']);
    });
    return $items;
}

// An item is shown in a language once we have written a headline for it there.
// Without this a German-only entry would appear as a blank card on /it.
function apex_press_has_language(array $item, string $lang): bool
{
    return trim((string) ($item['title'][$lang] ?? '')) !== '';
}

function apex_press_any_in_language(string $lang): bool
{
    foreach (apex_press_all(true) as $item) {
        if (apex_press_has_language($item, $lang)) {
            return true;
        }
    }
    return false;
}

// The most recent thumbnail, so a link to /press shared on WhatsApp shows
// real coverage rather than the default wordmark.
function apex_press_share_image(string $lang): string
{
    foreach (apex_press_all(true) as $item) {
        if ($item['thumb'] !== '' && apex_press_has_language($item, $lang)) {
            return $item['thumb'];
        }
    }
    return '';
}

function apex_press_index_path(?string $lang = null): string
{
    return apex_lang_base($lang) . '/press';
}

function apex_press_store_media(string $id, string $tmpPath, string $originalName, string $role = 'logo'): ?string
{
    if (!apex_press_valid_id($id)) {
        return null;
    }
    $ext = apex_upload_safe_extension($tmpPath, $originalName, 'image');
    if ($ext === null) {
        return null;
    }
    $role = in_array($role, ['logo', 'thumb'], true) ? $role : 'logo';
    $base = apex_press_slugify(pathinfo($originalName, PATHINFO_FILENAME));
    $base = $base !== '' ? substr($base, 0, 50) : $role;
    $filename = sprintf('%s-%s-%s-%d.%s', $id, $role, $base, time(), $ext);
    $target = apex_press_media_dir() . '/' . $filename;

    if (!move_uploaded_file($tmpPath, $target) && !rename($tmpPath, $target)) {
        return null;
    }
    return 'assets/press/' . $filename;
}

/**
 * Removes the pictures belonging to one entry.
 *
 * The glob has to be guarded. Ids collide by prefix on purpose: a second
 * mention in the same paper becomes "kurier-2", and "kurier-*" matches its
 * files too. Deleting the first entry therefore deleted the second one's
 * thumbnail and left it with a broken image. Anything still referenced by a
 * surviving entry is skipped.
 */
function apex_press_delete_media(string $id): int
{
    if (!apex_press_valid_id($id)) {
        return 0;
    }
    $inUse = [];
    foreach (apex_press_all(false) as $other) {
        if ($other['id'] === $id) {
            continue;
        }
        foreach (['thumb', 'logo'] as $field) {
            if ($other[$field] !== '') {
                $inUse[basename($other[$field])] = true;
            }
        }
    }

    $removed = 0;
    foreach (glob(apex_press_media_dir() . '/' . $id . '-*') ?: [] as $file) {
        if (isset($inUse[basename($file)])) {
            continue;
        }
        if (is_file($file) && unlink($file)) {
            $removed++;
        }
    }
    return $removed;
}

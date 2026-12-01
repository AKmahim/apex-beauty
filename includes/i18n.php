<?php

declare(strict_types=1);

require_once __DIR__ . '/security.php';

// Resolves which language a request is for from the URL itself (/en/... vs
// everything else = de), and server-renders that language into the page
// before it's sent. Every translatable element in the page templates already
// carries data-de/data-en/... attributes (used by the client-side applyLang()
// JS to swap visible text after the page loads) but the text actually baked
// between the tags was always German — crawlers that don't execute
// JavaScript (GPTBot, ClaudeBot, PerplexityBot, and non-JS-rendering indexers
// generally) only ever saw German regardless of the language a visitor
// picked. This makes /en/* a real, independently crawlable English surface
// without needing a second copy of every template.

// German is served from the root and every other language sits behind its own
// prefix. Keeping German unprefixed preserves the URLs Google already knows.
const APEX_URL_LANGS = ['en', 'fr', 'nl', 'it', 'tr'];

function apex_resolve_lang(): string
{
    static $lang = null;
    if ($lang !== null) {
        return $lang;
    }
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
    $lang = 'de';
    foreach (APEX_URL_LANGS as $code) {
        if (preg_match('#^/' . $code . '(/|$)#', $path) === 1) {
            $lang = $code;
            break;
        }
    }
    return $lang;
}

function apex_current_lang(): string
{
    return apex_resolve_lang();
}

function apex_lang_base(?string $lang = null): string
{
    $lang = $lang ?? apex_resolve_lang();
    return in_array($lang, APEX_URL_LANGS, true) ? '/' . $lang : '';
}

// The og:locale value each language should advertise.
const APEX_LOCALES = [
    'de' => 'de_AT', 'en' => 'en_US', 'fr' => 'fr_FR',
    'nl' => 'nl_NL', 'it' => 'it_IT', 'tr' => 'tr_TR',
];

function apex_locale(?string $lang = null): string
{
    $lang = $lang ?? apex_resolve_lang();
    return APEX_LOCALES[$lang] ?? 'de_AT';
}

const APEX_CONTENT_LANGS = ['de', 'en', 'fr', 'nl', 'it', 'tr'];

// Picks one language out of a { de, en, fr, ... } content field, falling back
// the same way the client-side applyLang() does: asked-for language, then
// English, then German.
// Values come out of the panel's JSON and are printed into the page as raw
// HTML, so they pass through apex_sanitize_html() on the way. See the note on
// that function: formatting survives, anything executable does not.
function apex_cms_value($field, ?string $lang = null): string
{
    if (!is_array($field)) {
        return is_string($field) ? apex_sanitize_html($field) : '';
    }
    $lang = $lang ?? apex_resolve_lang();
    foreach ([$lang, 'en', 'de'] as $try) {
        if (isset($field[$try]) && is_string($field[$try]) && $field[$try] !== '') {
            return apex_sanitize_html($field[$try]);
        }
    }
    return '';
}

// The server-side twin of the data-cmedia swap in assets/content-loader.js.
// An image uploaded in the admin panel used to exist only after JavaScript
// ran, so the HTML a crawler fetches carried no src and no alt at all: eight
// illustrations on Hairpedia and the surgeon's photo were invisible to image
// search. This prints the same src and alt into the markup; the JS then sets
// the identical values and nothing flickers.
//
// Returns an empty string when nothing has been uploaded, so the template can
// use it to decide whether to show the placeholder instead.
function apex_cms_media_attrs($path, $alt = null, ?string $lang = null, array $fallbackAlt = []): string
{
    $src = is_string($path) ? trim($path) : '';
    if ($src === '' || !preg_match('#^[A-Za-z0-9._/-]+$#', $src) || str_contains($src, '..')) {
        return '';
    }
    $out = ' src="/' . htmlspecialchars(ltrim($src, '/'), ENT_QUOTES) . '"';
    // strip_tags because alt is an attribute: a stored <em> would break out of
    // it, and apex_cms_value() returns a sanitised HTML fragment, not plain
    // text.
    $altText = trim(strip_tags(apex_cms_value($alt, $lang)));
    // An image that reaches Google with an empty alt carries no meaning and
    // no keyword, so a written fallback stands in until somebody types one in
    // the admin panel. Anything entered there wins over this.
    if ($altText === '' && $fallbackAlt !== []) {
        $altText = trim(strip_tags(apex_cms_value($fallbackAlt, $lang)));
    }
    return $out . ' alt="' . htmlspecialchars($altText, ENT_QUOTES) . '"';
}

// Renders the data-de/data-en/... attributes for a content field, so the
// client-side language switcher keeps working on CMS-driven markup exactly as
// it does on hand-written markup. Values are stored as HTML fragments (a
// heading may contain a <span>), which is what applyLang assigns via
// innerHTML, so they are escaped for the attribute here and printed raw as
// element content by apex_cms_value().
function apex_cms_attrs($field): string
{
    if (!is_array($field)) {
        return '';
    }
    $out = '';
    foreach (APEX_CONTENT_LANGS as $l) {
        if (isset($field[$l]) && is_string($field[$l])) {
            // applyLang() assigns this back through innerHTML, so escaping it
            // for the attribute is not enough on its own - it has to be safe
            // as markup too.
            $out .= ' data-' . $l . '="' . htmlspecialchars(apex_sanitize_html($field[$l]), ENT_QUOTES) . '"';
        }
    }
    return $out;
}

// Server-side rendering of a CMS field, with the template's own text as the
// fallback.
//
// Until these existed, a data-ckey element was only filled in by
// content-loader.js after the page loaded. That meant an edit made in the
// admin panel changed what a browser showed but not what the server sent, so
// Google, and every other crawler that does not run JavaScript, kept seeing
// the hardcoded original. Editing a headline in the panel had no SEO effect
// whatsoever. These render the CMS value into the HTML itself, and fall back
// to the literal that used to be hardcoded when the CMS has nothing.
function apex_cms_attrs_or($field, array $fallback): string
{
    $attrs = apex_cms_attrs($field);
    if ($attrs !== '') {
        return $attrs;
    }
    $out = '';
    foreach ($fallback as $lang => $value) {
        $out .= ' data-' . $lang . '="' . htmlspecialchars((string) $value, ENT_QUOTES) . '"';
    }
    return $out;
}

function apex_cms_value_or($field, array $fallback, ?string $lang = null): string
{
    $value = apex_cms_value($field, $lang);
    if ($value !== '') {
        return $value;
    }
    $lang = $lang ?? apex_resolve_lang();
    foreach ([$lang, 'en', 'de'] as $try) {
        if (isset($fallback[$try]) && $fallback[$try] !== '') {
            return (string) $fallback[$try];
        }
    }
    return '';
}

// Rewrites the body of any element carrying a data-{lang} attribute, mirroring
// what the client-side applyLang() does with el.innerHTML.
//
// The inner match deliberately allows nested markup of *other* tags — plenty of
// translatable strings wrap a link or a styling <span> (the GDPR consent label
// and several headings do) and an earlier leaf-only version skipped every one
// of them, leaving German text in the server-rendered English pages for any
// crawler that does not run JavaScript. What it still refuses is a nested
// element of the *same* tag name, where the first closing tag would not be our
// own and rewriting would strand a stray closer.
function apex_localize_output(string $html, string $lang): string
{
    if ($lang === 'de') {
        return $html;
    }

    $lang = preg_quote($lang, '/');
    // One HTML attribute: name, optionally = "value" / 'value'.
    $attr = '\s+[a-zA-Z_:][a-zA-Z0-9_:.-]*(?:=(?:"[^"]*"|\'[^\']*\'))?';
    // The opening tag must itself carry data-{lang}. Matching *only* those
    // elements is what keeps this single pass correct: an untranslated wrapper
    // would otherwise match first and swallow the translatable elements nested
    // inside it, so they would never get a match of their own.
    $pattern = '/<([a-zA-Z][a-zA-Z0-9]*)((?:' . $attr . ')*?\s+data-' . $lang . '="[^"]*"(?:' . $attr . ')*)\s*>'
        . '((?:(?!<\/?\1[\s>\/])[\s\S])*)<\/\1\s*>/';
    $attrPattern = '/\bdata-' . $lang . '="([^"]*)"/';

    $result = preg_replace_callback($pattern, static function (array $m) use ($attrPattern): string {
        if (!preg_match($attrPattern, $m[2], $am)) {
            return $m[0];
        }
        // The client-side applyLang() does el.innerHTML = el.getAttribute(...),
        // and getAttribute hands back the *decoded* value — so a translation
        // authored as "Hair Transplantation &lt;span&gt;at Apex Beauty&lt;/span&gt;"
        // becomes real markup there. Copying the raw attribute text through
        // instead emitted the escaped entities as visible content, so the
        // server-rendered heading literally read "<span>at Apex Beauty</span>"
        // until JS repainted it — which is exactly what a non-JS crawler ends
        // up indexing. Decoding here keeps SSR and applyLang byte-identical.
        return '<' . $m[1] . $m[2] . '>' . htmlspecialchars_decode($am[1], ENT_QUOTES) . '</' . $m[1] . '>';
    }, $html);

    return $result ?? $html;
}

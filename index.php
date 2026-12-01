<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/content.php';
require_once __DIR__ . '/includes/i18n.php';
require_once __DIR__ . '/includes/press.php';
require_once __DIR__ . '/includes/seo.php';
// /prices.php and /prices are the same page; keep one URL.
apex_canonical_redirect();
$currentLang = apex_current_lang();
// The trust-bar figures, printed into the HTML rather than left as a literal
// "0" for JavaScript to count up from. Google's crawl of this page used to see
// "0+ Patienten Behandelt" and "0 / 5 Google-Bewertungen", which on a medical
// page reads as a clinic with no patients and no rating. The count-up
// animation still runs on top; this is only what the markup says before it.
// Formatting mirrors formatCount() in the page script exactly, so the number
// does not change shape when the animation finishes.
$apexCount = static function (float $target, int $decimals = 0) use ($currentLang): string {
    if ($decimals > 0) {
        return number_format($target, $decimals, '.', '');
    }
    return number_format($target, 0, '.', $currentLang === 'de' ? '.' : ',');
};
// Title, description, share image and the Google visibility switch are edited
// in the admin panel under Website content > Search engine listing; the
// fallbacks live in includes/seo.php.
$seoPage = 'home';
$seoTitle = apex_seo_title($seoPage);
$seoDescription = apex_seo_description($seoPage);
$seoCanonicalPath = apex_seo_path($seoPage);
$seoNoindex = apex_seo_noindex($seoPage);

// FAQPage schema, generated straight from the same home.json the admin
// panel edits, so it can never drift out of sync with the visible FAQ.
$homeContent = apex_get_page_content('home') ?? [];
// Same content the admin panel edits, rendered into the HTML rather than
// swapped in by JavaScript afterwards, so an edit is visible to crawlers.
$cmsHome = $homeContent;
$faqItems = $homeContent['faq']['items'] ?? [];
$faqSchema = null;
if ($faqItems) {
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static function (array $item) use ($currentLang): array {
            $question = $item['question'][$currentLang] ?? $item['question']['en'] ?? $item['question']['de'] ?? '';
            $answer = $item['answer'][$currentLang] ?? $item['answer']['en'] ?? $item['answer']['de'] ?? '';
            return [
                '@type' => 'Question',
                'name' => strip_tags((string) $question),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => strip_tags((string) $answer),
                ],
            ];
        }, $faqItems),
    ];
}
ob_start();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang, ENT_QUOTES) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="google-site-verification" content="Tuz5JoenqojM5sXRfMcGnk07EORpdTvc5wqwM1PdEIw" />
<!-- favicon -->
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/assets/lotus-transparent.png" type="image/png">
<?php require __DIR__ . '/includes/site-pixel.php'; ?>
<title><?= htmlspecialchars($seoTitle, ENT_QUOTES) ?></title>
<?php require __DIR__ . '/includes/site-meta.php'; ?>
<?php if ($faqSchema): ?>
<script type="application/ld+json" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
<script src="<?= htmlspecialchars(apex_asset('assets/meta-pixel.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<!-- DOMPurify + wrapper: loaded before anything that writes markup into the
     DOM, so the language switcher never assigns unsanitised innerHTML. -->
<link rel="stylesheet" href="<?= htmlspecialchars(apex_asset('assets/apex-utilities.css'), ENT_QUOTES) ?>">
<script src="/assets/vendor/purify-3.1.6.min.js" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/apex-safe-html.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/apex-actions.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/cookie-consent.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/content-loader.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<link href="/assets/fonts/urbanist.css" rel="stylesheet">
<script type="importmap" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>">
{
  "imports": {
    "three": "/assets/vendor/three-0.167.0.module.js"
  }
}
</script>
<?php require __DIR__ . '/includes/site-gtm.php'; ?>
<style nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>">
  :root {
    --teal-400: #38bdf8;
    --teal-500: #0ea5e9;
    --teal-600: #0284c7;
    --teal-700: #075985;
    --blue-500: #3b82f6;
    --blue-600: #2563eb;
    --blue-700: #1d4ed8;
    --blue-900: #1e3a5f;
    --accent-amber: #7dd3fc;
    --accent-purple: #1e40af;
    --ink: #0f2027;
    --ink-soft: #45596a;
    --paper: #f7fafd;
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    font-family: -apple-system, BlinkMacSystemFont, "Inter", "Segoe UI", sans-serif;
    color: var(--ink);
    background: var(--paper);
  }
  a { text-decoration: none; color: inherit; }

  /* ---- WhatsApp floating button ---- */
  .whatsapp-fab {
    position: fixed; bottom: 24px; right: 24px; z-index: 90;
    width: 56px; height: 56px; border-radius: 50%;
    background: #25D366;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 16px 36px -10px rgba(0,0,0,0.38), 0 6px 14px -6px rgba(0,0,0,0.22);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .whatsapp-fab:hover {
    transform: translateY(-4px) scale(1.07);
    box-shadow: 0 22px 44px -10px rgba(0,0,0,0.42), 0 10px 22px -6px rgba(0,0,0,0.28);
  }
  .whatsapp-fab svg { width: 30px; height: 30px; display: block; }
  @media (max-width: 640px) {
    .whatsapp-fab { bottom: 16px; right: 16px; width: 50px; height: 50px; }
    .whatsapp-fab svg { width: 27px; height: 27px; }
  }

  /* Desktop-only 10% zoom out — mobile keeps its own tightly-tuned responsive
     scale, so this is scoped to the same breakpoint used everywhere else.
     Applied to body, not html: html is the element that actually owns the
     native scrollbar, and zooming it directly shrinks the scrollbar track
     along with the page, leaving a gap instead of spanning the full window
     height. Zooming body instead keeps html (and the scrollbar) at true
     1:1 scale while everything visually inside the page still renders at 90%. */
  @media (min-width: 901px) {
    body { zoom: 0.9; }
  }

  .cta-ghost {
    border: 1.5px solid rgba(255,255,255,0.55);
    background: rgba(255,255,255,0.22);
    backdrop-filter: blur(12px) saturate(1.3);
    -webkit-backdrop-filter: blur(12px) saturate(1.3);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.5), 0 4px 16px -10px rgba(20,40,60,0.25);
    color: var(--ink);
    font-size: 14px;
    font-weight: 600;
    padding: 10.5px 20px;
    border-radius: 10px;
  }

  /* ---- HERO ---- */
  .hero {
    position: relative;
    min-height: 92vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: #ffffff;
    padding: 56px 0 64px;
  }
  @media (min-width: 901px) {
    /* The desktop-only body zoom above (0.9) also scales down this
       min-height at render time, so 92vh fell noticeably short of the
       actual window height and let the next section peek in before any
       scrolling happened. Dividing by the zoom factor compensates so the
       hero's true on-screen height still reaches the full viewport. This
       has to come after the base .hero rule to win the cascade. Centering
    content (the base rule's align-items:center) inside this much-taller
    box left a large empty gap above the eyebrow pill, so pin content to
    the top instead — the extra height still pads out the bottom, which
    is what actually prevents the peek-through. */
    .hero { min-height: calc(100vh / 0.9); align-items: flex-start; }
  }
  .hero-inner > * { min-width: 0; }
  .hero-bg-layer {
    position: absolute;
    inset: 0;
    background-image:
      radial-gradient(circle at 12% 20%, rgba(125,211,252,0.35) 0%, transparent 45%),
      radial-gradient(circle at 90% 10%, rgba(94,185,224,0.3) 0%, transparent 50%),
      radial-gradient(circle at 80% 90%, rgba(61,111,214,0.22) 0%, transparent 50%),
      radial-gradient(circle at 10% 90%, rgba(45,212,191,0.18) 0%, transparent 45%);
  }
  .hero-mobile-video, .hero-mobile-scrim { display: none; }
  .hero-inner {
    position: relative;
    z-index: 2;
    max-width: 1600px;
    margin: 0 auto;
    padding: 0 48px;
    display: grid;
    grid-template-columns: 0.95fr 1.15fr;
    gap: 48px;
    align-items: center;
  }
  .eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #1d2f3d;
    background: rgba(255,255,255,0.45);
    border: 1px solid rgba(255,255,255,0.75);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 24px;
    backdrop-filter: blur(16px) saturate(1.5);
    -webkit-backdrop-filter: blur(16px) saturate(1.5);
  }
  .eyebrow .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--accent-amber); }
  h1 {
    font-family: 'Urbanist', -apple-system, sans-serif;
    font-size: 46px;
    line-height: 1.16;
    font-weight: 300;
    color: #1a2733;
    letter-spacing: -0.01em;
    margin-bottom: 20px;
    text-wrap: balance;
  }
  h1 span {
    background: linear-gradient(100deg, var(--blue-600), var(--blue-700));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }
  .hero-sub {
    font-size: 17px;
    line-height: 1.6;
    color: #33424d;
    max-width: 500px;
    margin-bottom: 28px;
  }
  /* Shortened, hardcoded mobile-only stand-in for .hero-sub (not CMS-driven —
     see the Glass Premium mockup, which shows a single short line instead of
     the full CMS paragraph). Shares .hero-sub's typography via the same
     class; hidden on desktop, swapped in on mobile in the media query below. */
  .hero-sub-mobile { display: none; }
  /* ---- ANNOUNCEMENT BAR (top scroller) ---- */
  .announce-bar {
    position: sticky; top: 0; z-index: 60;
    overflow: hidden;
    isolation: isolate;
    -webkit-transform: translateZ(0);
    transform: translateZ(0);
    max-height: 68px;
    transition: max-height 0.35s ease, opacity 0.3s ease;
    background: linear-gradient(100deg, rgba(224,242,254,0.68), rgba(191,225,250,0.56) 55%, rgba(219,238,254,0.62));
    background-color: rgba(255,255,255,0.5);
    backdrop-filter: blur(34px) saturate(2.4);
    -webkit-backdrop-filter: blur(34px) saturate(2.4);
    border-bottom: 1px solid rgba(255,255,255,0.65);
    box-shadow: 0 1px 0 rgba(255,255,255,0.95) inset, 0 -1px 0 rgba(15,32,39,0.06) inset, 0 10px 28px -16px rgba(37,99,235,0.3);
  }
  .announce-bar::before {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(118deg, rgba(255,255,255,0.7) 0%, rgba(255,255,255,0.18) 26%, transparent 52%, rgba(255,255,255,0.1) 76%, rgba(255,255,255,0.4) 100%);
    pointer-events: none;
  }
  .announce-glint {
    position: absolute; top: -30%; bottom: -30%;
    left: 0;
    width: 16%;
    background: linear-gradient(100deg, transparent, rgba(255,255,255,0.4), transparent);
    pointer-events: none;
    will-change: transform;
    animation: announceGlint 7s ease-in-out infinite;
  }
  @keyframes announceGlint {
    0% { transform: translateX(-250%) skewX(-18deg); }
    38% { transform: translateX(750%) skewX(-18deg); }
    100% { transform: translateX(750%) skewX(-18deg); }
  }
  .announce-bar::after {
    content: '';
    position: absolute; left: 0; right: 0; bottom: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent 0%, rgba(56,189,248,0.7) 22%, rgba(37,99,235,0.6) 40%, rgba(125,211,252,0.7) 58%, transparent 82%, transparent 100%);
    background-size: 260% 100%;
    animation: announceLineMove 6s linear infinite;
    pointer-events: none;
  }
  @keyframes announceLineMove {
    0% { background-position: 100% 0; }
    100% { background-position: -160% 0; }
  }
  .announce-bar.is-closed { max-height: 0; opacity: 0; }
  .announce-inner {
    display: flex; align-items: center; gap: 16px;
    width: 100%;
    padding: 11px 32px;
  }
  .announce-viewport { flex: 1; min-width: 0; overflow: hidden; }
  .announce-track {
    display: flex;
    width: max-content;
    will-change: transform;
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    animation: announceMarquee 26s linear infinite;
  }
  .announce-bar:hover .announce-track { animation-play-state: paused; }
  @keyframes announceMarquee {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
  }
  .announce-items {
    display: flex; align-items: center; gap: 22px;
    flex-shrink: 0;
    padding-right: 22px;
  }
  .announce-item { display: flex; align-items: center; gap: 9px; flex-shrink: 0; }
  .announce-item .ico { width: 26px; height: 26px; flex-shrink: 0; display: block; }
  .announce-item .ico svg.gi-usp { filter: none; }
  .announce-item b {
    display: block; font-size: 11.5px; color: #16232e; font-weight: 800; line-height: 1;
    white-space: nowrap; text-transform: uppercase; letter-spacing: 0.02em;
  }
  .announce-divider { width: 1px; height: 26px; background: rgba(15,32,39,0.14); flex-shrink: 0; }
  .announce-close {
    flex-shrink: 0; width: 30px; height: 30px; border-radius: 50%;
    border: 1px solid rgba(15,32,39,0.14); background: rgba(255,255,255,0.6);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; color: var(--ink-soft); font-size: 14px; line-height: 1;
    transition: all 0.15s ease;
  }
  .announce-close:hover { background: rgba(255,255,255,0.95); color: var(--ink); transform: scale(1.06); }
  .hero-ctas { display: flex; align-items: stretch; gap: 14px; margin-bottom: 32px; }
  .hero-ctas .cta-btn { padding: 15px 28px; font-size: 15.5px; display: inline-flex; align-items: center; }
  .hero-ctas .cta-ghost { white-space: nowrap; display: inline-flex; align-items: center; }
  .hero-ctas .cta-ghost {
    color: #1a2733;
    background: rgba(255,255,255,0.55);
    backdrop-filter: blur(22px) saturate(1.6);
    -webkit-backdrop-filter: blur(22px) saturate(1.6);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
    border-color: rgba(26,39,51,0.16);
    padding: 14.5px 26px;
    font-size: 15.5px;
  }
  .hero-microtrust {
    display: flex;
    flex-wrap: nowrap;
    gap: 8px;
    max-width: none;
  }
  .trust-pill {
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border-radius: 999px;
    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(16px) saturate(1.5);
    -webkit-backdrop-filter: blur(16px) saturate(1.5);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
    font-size: 12px;
    font-weight: 700;
    line-height: 1.2;
    white-space: nowrap;
    color: #1a2733;
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .trust-pill::before {
    content: ''; position: absolute; inset: 0; border-radius: 999px;
    background: linear-gradient(165deg, rgba(255,255,255,0.5) 0%, transparent 55%);
    pointer-events: none;
  }
  .trust-pill:hover { transform: translateY(-2px); }
  .trust-pill svg { flex-shrink: 0; position: relative; z-index: 1; }
  .trust-pill span { position: relative; z-index: 1; }
  .trust-pill.tp-amber { border: 1px solid rgba(56,189,248,0.5); }
  .trust-pill.tp-amber svg { color: #0284c7; }
  .trust-pill.tp-pink { border: 1px solid rgba(59,130,246,0.45); }
  .trust-pill.tp-pink svg { color: #2563eb; }
  .trust-pill.tp-teal { border: 1px solid rgba(14,165,233,0.5); }
  .trust-pill.tp-teal svg { color: #0ea5e9; }
  .star-row { display: flex; gap: 1px; }

  /* floating parallax card (foreground layer, moves opposite bg) */
  .hero-visual {
    position: relative;
    height: 600px;
  }
  .visual-frame {
    position: absolute;
    inset: 0;
    overflow: hidden;
    border-radius: 24px;
    background: linear-gradient(160deg, rgba(255,255,255,0.32), rgba(255,255,255,0.12));
    border: 1px solid rgba(255,255,255,0.6);
    box-shadow: 0 24px 48px -20px rgba(10,20,30,0.28), inset 0 1px 0 rgba(255,255,255,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(20,30,40,0.55);
    font-size: 14px;
    text-align: center;
  }
  .visual-frame video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    /* The source clip is portrait (1080x1920) inside a landscape frame, so
       cover crops most of its height; shifted from 22% toward the top so the
       Apex Beauty logo stays fully in frame instead of being clipped. */
    object-position: center 12%;
  }
  .sound-toggle {
    position: absolute; bottom: 16px; right: 16px; z-index: 2;
    width: 40px; height: 40px; border-radius: 50%;
    background: rgba(15,20,28,0.45);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.4);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; color: #fff; padding: 0;
    transition: background 0.15s ease, transform 0.15s ease;
  }
  .sound-toggle:hover { background: rgba(15,20,28,0.65); transform: scale(1.06); }
  .sound-toggle svg { width: 18px; height: 18px; display: block; }
  .sound-toggle .icon-muted { display: none; }
  .sound-toggle.is-muted .icon-on { display: none; }
  .sound-toggle.is-muted .icon-muted { display: block; }
  .sound-toggle-mobile { display: none; }
  .float-card {
    position: absolute;
    z-index: 3;
    background: rgba(255,255,255,0.5);
    backdrop-filter: blur(24px) saturate(2);
    -webkit-backdrop-filter: blur(24px) saturate(2);
    border: 1px solid rgba(255,255,255,0.9);
    border-radius: 16px;
    padding: 14px 18px;
    /* Layered box-shadow fakes the bevel/rim-lit edge a real glass shader
       would compute: bright top inset for the "light catching the top edge"
       look, a faint blue inset along the bottom for depth, and the original
       soft drop shadow underneath for elevation. */
    box-shadow:
      0 16px 32px -10px rgba(20,40,60,0.28),
      inset 0 1px 0 rgba(255,255,255,0.95),
      inset 0 -10px 18px -14px rgba(37,99,235,0.35),
      inset 1px 0 0 rgba(255,255,255,0.5),
      inset -1px 0 0 rgba(100,116,139,0.18);
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    display: flex;
    align-items: center;
    gap: 10px;
    overflow: hidden;
  }
  .fc-glass-tint {
    position: absolute; inset: 0; border-radius: inherit;
    background: linear-gradient(135deg, rgba(255,255,255,0.88) 0%, rgba(255,255,255,0.38) 45%, rgba(255,255,255,0.6) 100%);
    pointer-events: none;
    z-index: 0;
    overflow: hidden;
  }
  /* A soft diagonal highlight that slowly sweeps across the card, standing
     in for the moving specular glint a real-time glass shader renders. */
  .fc-glass-tint::before {
    content: '';
    position: absolute;
    top: -60%;
    left: 0;
    width: 26%;
    height: 220%;
    background: linear-gradient(100deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.75) 50%, rgba(255,255,255,0) 100%);
    transform: translateX(-160%) rotate(12deg);
    animation: glassSheen 7s ease-in-out infinite;
  }
  @keyframes glassSheen {
    0%, 45%, 100% { transform: translateX(-160%) rotate(12deg); }
    22% { transform: translateX(420%) rotate(12deg); }
  }
  .float-card.fc-1 { animation: floatSlow 5.5s ease-in-out infinite; }
  .float-card.fc-2 { animation: floatSlow 5.5s ease-in-out infinite; animation-delay: -2.75s; }
  @keyframes floatSlow {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
  }
  .float-card .icon, .float-card > div:not(.fc-glass-tint) {
    position: relative; z-index: 1;
  }
  .float-card .icon {
    width: 34px; height: 34px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .float-card .icon svg { width: 100%; height: 100%; }
  .float-card.fc-2 { text-decoration: none; color: var(--ink); }
  .fc-1 { top: 8%; left: -10%; }
  .fc-2 { bottom: 20%; right: -5%; }

  /* ---- TRUST BAR ---- */
  .trust-bar {
    position: relative;
    z-index: 3;
    background: white;
    border-top: 1px solid rgba(15,32,39,0.06);
    margin-top: -1px;
  }
  .trust-inner {
    max-width: 1180px;
    margin: 0 auto;
    padding: 36px 48px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
  }
  .trust-item {
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .trust-icon {
    width: 44px; height: 44px;
    flex-shrink: 0;
  }
  .trust-num { font-size: 22px; font-weight: 700; letter-spacing: -0.01em; }
  .trust-label { font-size: 13px; color: var(--ink-soft); font-weight: 500; }

  /* ---- GLASS GRADIENT ICONS ---- */
  .gi { width: 100%; height: 100%; display: block; overflow: visible; }
  .gi-ti { filter: drop-shadow(0 6px 14px rgba(15,32,39,0.22)); }
  .gi-usp { filter: drop-shadow(0 4px 10px rgba(15,32,39,0.16)); }
  .gi-fc { filter: drop-shadow(0 3px 8px rgba(15,32,39,0.20)); }

  /* ---- Hover micro-parallax ---- */
  .float-card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
  .float-card:hover { transform: translateY(-4px); }
  .float-card .icon { transition: transform 0.25s ease; }
  .float-card:hover .icon { transform: translateY(-2px) scale(1.08); }
  .trust-pill { transition: transform 0.2s ease, border-color 0.2s ease; }
  .trust-pill:hover { transform: translateY(-2px); }
  .trust-pill svg { transition: transform 0.2s ease; }
  .trust-pill:hover svg { transform: translateY(-1px) scale(1.12); }
  .trust-item .trust-icon { transition: transform 0.25s ease; }
  .trust-item:hover .trust-icon { transform: translateY(-3px) scale(1.07); }
  .step-card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
  .step-card:hover { transform: translateY(-5px); }
  .step-num { transition: transform 0.25s ease; }
  .step-card:hover .step-num { transform: translateY(-2px) scale(1.1); }

  /* ---- BEFORE & AFTER ---- */
  .ba-section {
    position: relative;
    overflow: hidden;
    background: #ffffff;
    padding: 88px 48px 96px;
  }
  .ba-bg-layer {
    position: absolute; inset: 0;
    background-image:
      radial-gradient(circle at 10% 15%, rgba(125,211,252,0.18) 0%, transparent 45%),
      radial-gradient(circle at 92% 85%, rgba(37,99,235,0.1) 0%, transparent 50%);
  }
  .ba-inner { position: relative; z-index: 2; max-width: 1180px; margin: 0 auto; }
  .ba-head { max-width: 640px; margin: 0 auto 48px; text-align: center; }
  .ba-kicker {
    display: inline-block; font-size: 13px; font-weight: 700; letter-spacing: 0.04em;
    text-transform: uppercase; color: var(--teal-700); margin-bottom: 14px;
  }
  .ba-head h2 {
    font-family: 'Urbanist', -apple-system, sans-serif; font-size: 38px; line-height: 1.16;
    font-weight: 300; color: var(--ink); margin-bottom: 14px; letter-spacing: -0.01em;
  }
  .ba-head h2 .hl {
    background: linear-gradient(100deg, var(--blue-600), var(--blue-700));
    -webkit-background-clip: text; background-clip: text; color: transparent;
    font-weight: 600;
  }
  .ba-head p { font-size: 15.5px; color: var(--ink-soft); line-height: 1.6; }

  .ba-carousel { display: flex; align-items: center; gap: 20px; margin-bottom: 40px; }
  .ba-arrow {
    flex-shrink: 0; width: 48px; height: 48px; border-radius: 50%;
    background: rgba(255,255,255,0.7); border: 1px solid rgba(255,255,255,0.9);
    backdrop-filter: blur(20px) saturate(1.8); -webkit-backdrop-filter: blur(20px) saturate(1.8);
    box-shadow: 0 12px 28px -10px rgba(20,40,60,0.28), inset 0 1px 0 rgba(255,255,255,0.9);
    display: flex; align-items: center; justify-content: center; cursor: pointer;
    color: var(--blue-700); transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .ba-arrow:hover { transform: scale(1.08); }
  .ba-arrow svg { width: 20px; height: 20px; }

  .ba-track { flex: 1; min-width: 0; overflow: hidden; touch-action: pan-y; }
  .ba-slide { display: none; }
  .ba-slide.active { display: block; }
  /* Direction-aware entrance: prev/next arrows and dot-jumps pick dir-next
     or dir-prev (see the carousel script) so the case actually slides in
     from the side it logically came from, instead of just fading in place.
     dir-init is the original subtle fade, used only on first paint. */
  .ba-slide.active.dir-next { animation: baSlideInRight 0.5s cubic-bezier(0.22, 0.9, 0.32, 1); }
  .ba-slide.active.dir-prev { animation: baSlideInLeft 0.5s cubic-bezier(0.22, 0.9, 0.32, 1); }
  .ba-slide.active.dir-init { animation: baFade 0.35s ease; }
  @keyframes baFade { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
  @keyframes baSlideInRight { from { opacity: 0; transform: translateX(44px) scale(0.98); } to { opacity: 1; transform: translateX(0) scale(1); } }
  @keyframes baSlideInLeft { from { opacity: 0; transform: translateX(-44px) scale(0.98); } to { opacity: 1; transform: translateX(0) scale(1); } }

  .ba-compare {
    display: grid; grid-template-columns: 1fr 1fr; gap: 22px;
    border-radius: 26px; padding: 14px;
    background: linear-gradient(160deg, rgba(255,255,255,0.62), rgba(255,255,255,0.4));
    backdrop-filter: blur(24px) saturate(2); -webkit-backdrop-filter: blur(24px) saturate(2);
    border: 1px solid rgba(255,255,255,0.9);
    box-shadow:
      0 30px 70px -24px rgba(20,40,60,0.32),
      inset 0 1px 0 rgba(255,255,255,0.95),
      inset 0 -14px 26px -20px rgba(37,99,235,0.22);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .ba-compare:hover {
    transform: translateY(-3px);
    box-shadow:
      0 36px 80px -22px rgba(20,40,60,0.36),
      inset 0 1px 0 rgba(255,255,255,0.95),
      inset 0 -14px 26px -20px rgba(37,99,235,0.24);
  }
  .ba-photo { position: relative; aspect-ratio: 3 / 4.7; }
  .ba-photo-frame {
    position: absolute; inset: 0; overflow: hidden; border-radius: 18px;
    background: linear-gradient(160deg, #cfe8f7 0%, #7fb8e0 50%, #3d6fd6 100%);
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.4), inset 0 -40px 60px -20px rgba(10,20,40,0.28);
  }
  .ba-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
  .ba-tag {
    position: absolute; top: 14px; left: 14px; z-index: 2;
    background: rgba(255,255,255,0.92); color: var(--ink);
    font-size: 11.5px; font-weight: 800; letter-spacing: 0.04em;
    padding: 6px 14px; border-radius: 999px;
    box-shadow: 0 6px 14px -6px rgba(20,40,60,0.3);
  }
  .ba-photo.ba-after .ba-tag { left: auto; right: 14px; }
  .ba-placeholder {
    position: absolute; inset: 0; display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 8px; text-align: center; padding: 20px;
    color: rgba(255,255,255,0.85);
  }
  .ba-placeholder svg { width: 34px; height: 34px; opacity: 0.85; }
  .ba-placeholder b { font-size: 12.5px; font-weight: 700; }
  .ba-callout {
    position: absolute; bottom: -16px; left: 12px; right: 12px; z-index: 2;
    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(20px) saturate(2); -webkit-backdrop-filter: blur(20px) saturate(2);
    border: 1px solid rgba(255,255,255,0.95); border-radius: 14px;
    padding: 12px 14px; display: flex; align-items: flex-start; gap: 10px;
    box-shadow:
      0 16px 30px -12px rgba(20,40,60,0.32),
      inset 0 1px 0 rgba(255,255,255,0.95),
      inset 0 -8px 14px -12px rgba(37,99,235,0.3);
    animation: floatSlow 5.5s ease-in-out infinite;
  }
  .ba-photo.ba-after .ba-callout { animation-delay: -2.75s; }
  .ba-callout .ba-callout-ico {
    flex-shrink: 0; width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, var(--teal-500), var(--blue-600)); color: #fff;
  }
  .ba-callout .ba-callout-ico svg { width: 15px; height: 15px; }
  .ba-callout b { display: block; font-size: 11.5px; font-weight: 800; color: var(--ink); margin-bottom: 2px; text-transform: uppercase; letter-spacing: 0.02em; }
  .ba-callout span { display: block; font-size: 11px; color: var(--ink-soft); line-height: 1.5; }

  .ba-dots { display: flex; align-items: center; justify-content: center; gap: 8px; margin: 28px 0 44px; }
  .ba-dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(29,78,216,0.22); border: none; cursor: pointer; padding: 0; transition: transform 0.2s ease, background 0.2s ease; }
  .ba-dot.active { background: var(--blue-600); transform: scale(1.3); }
  .ba-carousel.single-slide .ba-arrow { display: none; }
  .ba-dots.single-slide { display: none; }

  .ba-features {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;
    border-radius: 20px; padding: 30px 24px; margin-bottom: 36px;
    background: rgba(224,242,254,0.4);
    border: 1px solid rgba(255,255,255,0.8);
  }
  .ba-feature { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 10px; }
  .ba-feature-ico { flex-shrink: 0; width: 44px; height: 44px; transition: transform 0.25s ease; }
  .ba-feature:hover .ba-feature-ico { transform: translateY(-3px) scale(1.07); }
  .ba-feature b { display: block; font-size: 13.5px; font-weight: 700; color: var(--ink); margin-bottom: 2px; }
  .ba-feature span { display: block; font-size: 12px; color: var(--ink-soft); }

  .ba-cta-wrap { text-align: center; }

  /* ---- SERVICE / USP (draft copy) ---- */
  .service {
    position: relative;
    overflow: hidden;
    background: #0a0e14;
    padding: 88px 48px 96px;
  }
  .service-video {
    position: absolute; inset: 0; width: 100%; height: 100%;
    object-fit: cover; z-index: 0;
  }
  .service-scrim {
    position: absolute; inset: 0; z-index: 1;
    background: linear-gradient(180deg, rgba(6,10,16,0.82) 0%, rgba(6,10,16,0.68) 45%, rgba(6,10,16,0.88) 100%);
  }
  .service-inner { position: relative; z-index: 2; max-width: 1180px; margin: 0 auto; }
  .service-head { max-width: 640px; margin: 0 auto 56px; text-align: center; }
  .service-kicker {
    display: inline-block; font-size: 13px; font-weight: 700; letter-spacing: 0.04em;
    text-transform: uppercase; color: #7dd3fc; margin-bottom: 14px;
  }
  .service-head h2 { font-family: 'Urbanist', -apple-system, sans-serif; font-size: 40px; line-height: 1.16; font-weight: 300; color: #ffffff; margin-bottom: 14px; }
  .service-head p { font-size: 16.5px; color: rgba(226,232,240,0.82); line-height: 1.6; }
  .service-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; position: relative; }
  .service-steps::before {
    content: ''; position: absolute; top: 34px; left: 16.6%; right: 16.6%; height: 2px;
    background: linear-gradient(90deg, var(--accent-amber), var(--teal-600), var(--accent-purple));
    z-index: 0;
  }
  .step-card {
    position: relative; z-index: 1;
    backdrop-filter: blur(18px) saturate(1.5);
    -webkit-backdrop-filter: blur(18px) saturate(1.5);
    border-radius: 18px; padding: 28px 24px;
  }
  .step-card.s1 { background: linear-gradient(160deg, rgba(125,211,252,0.24), rgba(37,99,235,0.08)); background-color: rgba(255,255,255,0.06); border: 1px solid rgba(56,189,248,0.4); box-shadow: 0 0 0 1px rgba(56,189,248,0.12), 0 16px 36px -18px rgba(0,0,0,0.55); }
  .step-card.s2 { background: linear-gradient(160deg, rgba(96,165,250,0.22), rgba(37,99,235,0.1)); background-color: rgba(255,255,255,0.06); border: 1px solid rgba(59,130,246,0.4); box-shadow: 0 0 0 1px rgba(59,130,246,0.12), 0 16px 36px -18px rgba(0,0,0,0.55); }
  .step-card.s3 { background: linear-gradient(160deg, rgba(147,197,253,0.22), rgba(30,64,175,0.12)); background-color: rgba(255,255,255,0.06); border: 1px solid rgba(37,99,235,0.4); box-shadow: 0 0 0 1px rgba(37,99,235,0.12), 0 16px 36px -18px rgba(0,0,0,0.55); }
  .step-num {
    width: 36px; height: 36px; border-radius: 50%; color: white; font-weight: 700; font-size: 15px;
    display: flex; align-items: center; justify-content: center; margin-bottom: 18px;
    box-shadow: 0 0 0 4px rgba(255,255,255,0.08);
  }
  .step-card.s1 .step-num { background: linear-gradient(135deg, var(--accent-amber), var(--blue-600)); }
  .step-card.s2 .step-num { background: linear-gradient(135deg, var(--teal-600), var(--blue-600)); }
  .step-card.s3 .step-num { background: linear-gradient(135deg, var(--blue-600), var(--accent-purple)); }
  .step-flag { font-size: 12px; font-weight: 700; letter-spacing: 0.03em; text-transform: uppercase; color: rgba(226,232,240,0.6); margin-bottom: 6px; }
  .step-card h3 { font-size: 19px; font-weight: 700; margin-bottom: 8px; color: #ffffff; }
  .step-card p { font-size: 14px; line-height: 1.55; color: rgba(226,232,240,0.75); }
  .service-foot {
    margin-top: 48px; display: flex; align-items: center; justify-content: center; gap: 10px;
    font-size: 14px; color: rgba(226,232,240,0.75); text-align: center;
  }
  .service-foot b { color: #7dd3fc; }

  @media (max-width: 900px) {
    .nav-right .cta-btn { white-space: nowrap; }
    /* Glass Premium mockup order: eyebrow -> heading -> subtext -> video ->
       CTAs -> stats. The markup keeps hero-visual as hero-inner's 2nd child
       (desktop needs it beside the text), so on mobile the text wrapper is
       unboxed via display:contents and every hero-inner descendant gets an
       explicit flex order instead of relying on DOM position. */
    /* Mobile hero also drops its forced 92vh min-height (a desktop-only
       full-bleed-video artifact) and shrinks its top/bottom padding, so the
       whole hero + trust-bar stack fits in roughly one screen instead of
       leaving a tall gap before the stats row. */
    /* min-height fills the space left under the announce bar + nav and above
       the trust bar, so the "Unser Versprechen" section only appears on
       scroll; the flex column spreads its rows evenly into that space so the
       layout breathes instead of bunching at the top. */
    .hero { min-height: calc(100svh - 182px); padding: 12px 0 10px; }
    /* The announce bar dismisses itself after 60s (adds .is-closed, stays in
       the DOM) — reclaim its 49px so the trust bar keeps hugging the fold
       instead of letting the promise section peek in. */
    body:has(#announceBar.is-closed) .hero { min-height: calc(100svh - 133px); }
    .hero-inner {
      grid-template-columns: 1fr; padding: 0 20px;
      display: flex; flex-direction: column; align-items: stretch;
      justify-content: space-evenly; flex: 1;
      gap: 0; /* desktop grid's 48px gap would otherwise pad every flex row */
      /* As a flex item this keeps min-width:auto by default, so it refuses to
         shrink below its widest content and overflows the clipped .hero on
         narrow screens. German fits by luck; Italian and French were being cut
         off at 360px. */
      min-width: 0;
    }
    .hero-inner > * { min-width: 0; }
    .hero-sub-mobile, .hero-sub { overflow-wrap: anywhere; }
    .hero-inner > div:first-child { display: contents; }
    .eyebrow { order: 1; margin-bottom: 12px; align-self: flex-start; }
    h1 { order: 2; font-size: 26px; margin-bottom: 10px; }
    /* Only the first headline sentence shows on mobile (Glass Premium). */
    h1 br { display: none; }
    h1 .hl { display: none; }
    .hero-sub { display: none; order: 3; }
    .hero-sub-mobile { display: block; margin-bottom: 14px; font-size: 13.5px; line-height: 1.55; }
    .hero-visual { order: 4; height: 250px; margin-top: 0; margin-bottom: 14px; }
    .hero-ctas { order: 5; margin-bottom: 10px; gap: 10px; }
    .hero-ctas .cta-btn, .hero-ctas .cta-ghost { padding: 11px 22px; font-size: 14px; }
    .hero-microtrust { display: none; order: 6; }
    .fc-2 { display: none; }
    /* 360° float card pinned to the video's bottom-left corner, scaled down
       so it doesn't cover the footage. */
    .fc-1 {
      top: auto; bottom: 10px; left: 10px; right: auto;
      transform: scale(0.8); transform-origin: bottom left;
    }
    .fc-1:hover { transform: scale(0.8); }
    /* Keep the eyebrow pill on a single line on phones. */
    /* The ellipsis below only engages if the pill is actually bounded. Without
       max-width it grew to its nowrap content width (393px at a 360px
       viewport in Italian) and got cut off by the hero's overflow instead. */
    .eyebrow { font-size: 10px; padding: 5px 11px; white-space: nowrap; max-width: 100%; }
    .eyebrow span:last-child { overflow: hidden; text-overflow: ellipsis; min-width: 0; }
    .announce-inner { padding: 9px 16px; gap: 10px; }
    .announce-items { gap: 16px; }
    .announce-item b { font-size: 10.5px; }
    .announce-divider { display: none; }
    .hero-ctas { flex-wrap: wrap; }
    .trust-inner { grid-template-columns: repeat(3, auto); justify-content: space-between; padding: 10px 16px 12px; gap: 8px; }
    .trust-item { flex-direction: column; align-items: center; text-align: center; gap: 2px; }
    .trust-item .trust-icon { width: 22px; height: 22px; }
    .trust-inner .trust-item:nth-child(4) { display: none; }
    .trust-num { font-size: 13.5px; color: var(--blue-700); }
    .trust-label { font-size: 9px; white-space: nowrap; }
    .ba-section { padding: 56px 20px 64px; }
    .ba-head h2 { font-size: 26px; }
    .ba-carousel { gap: 8px; }
    .ba-arrow { width: 36px; height: 36px; }
    .ba-arrow svg { width: 16px; height: 16px; }
    .ba-compare { grid-template-columns: 1fr 1fr; gap: 10px; padding: 8px; border-radius: 18px; align-items: start; }
    .ba-photo { aspect-ratio: auto; min-width: 0; }
    .ba-photo-frame { position: relative; width: 100%; aspect-ratio: 3 / 4.3; border-radius: 12px; }
    .ba-tag { font-size: 9.5px; padding: 4px 9px; top: 8px; left: 8px; }
    .ba-photo.ba-after .ba-tag { right: 8px; }
    .ba-callout {
      position: static; margin-top: 8px; animation: none;
      padding: 7px 8px; gap: 6px; border-radius: 11px; align-items: flex-start;
    }
    .ba-callout .ba-callout-ico { width: 20px; height: 20px; }
    .ba-callout .ba-callout-ico svg { width: 11px; height: 11px; }
    .ba-callout b { display: none; }
    .ba-callout span:last-child { display: none; }
    .ba-callout span { font-size: 9.5px; line-height: 1.3; overflow-wrap: break-word; }
    .ba-features { grid-template-columns: 1fr; gap: 14px; padding: 20px 18px; }
    .service { padding: 64px 20px 72px; }
    .service-steps { grid-template-columns: 1fr; gap: 16px; position: relative; }
    .service-steps::before { display: none; }
    .service-steps::after {
      content: '';
      position: absolute;
      left: 42px; top: 46px; bottom: 46px; width: 2px;
      background: linear-gradient(180deg, var(--accent-amber), var(--teal-600), var(--accent-purple));
      opacity: 0.5;
      z-index: 0;
    }
    .step-card { display: flex; align-items: flex-start; gap: 16px; position: relative; z-index: 1; }
    .step-num { margin-bottom: 0; flex-shrink: 0; }
    .step-text { flex: 1; min-width: 0; }

    /* ---- Mobile: light "Glass Premium" layout — hero-visual (the same
       rounded video card used on desktop) stacks below the text instead of
       a full-bleed background video, so text stays dark-on-light like desktop. ---- */
    .hero { overflow: hidden; }
  }

  @media (max-width: 580px) {
    .hero-ctas .cta-btn, .hero-ctas .cta-ghost { padding: 10px 18px; font-size: 13px; }
  }

  /* ---- OUR NETWORK (live animated map) ---- */
  .network-section {
    position: relative;
    overflow: hidden;
    background: radial-gradient(ellipse at 24% 18%, #101f3d 0%, #070c18 55%, #03050c 100%);
    padding: 77px 48px 83px;
  }
  .network-inner { position: relative; z-index: 2; max-width: none; margin: 0 auto; }
  .network-head { max-width: 640px; margin: 0 auto 38px; text-align: center; }
  .network-kicker {
    display: inline-block; font-size: 13px; font-weight: 700; letter-spacing: 0.04em;
    text-transform: uppercase; color: #7dd3fc; margin-bottom: 14px;
  }
  .network-head h2 { font-family: 'Urbanist', -apple-system, sans-serif; font-size: 38px; line-height: 1.16; font-weight: 300; color: #ffffff; margin-bottom: 14px; }
  .network-head p { font-size: 15.5px; color: rgba(255,255,255,0.66); line-height: 1.6; }

  .network-map {
    position: relative;
    border-radius: 26px;
    overflow: hidden;
    border: 1px solid rgba(120,170,255,0.16);
    box-shadow: 0 34px 80px -34px rgba(0,0,0,0.7), inset 0 1px 0 rgba(255,255,255,0.06);
    width: 100%;
    margin: 0 auto;
    aspect-ratio: 1000 / 700;
    background:
      radial-gradient(circle at 18% 78%, rgba(56,132,255,0.14), transparent 45%),
      radial-gradient(circle at 82% 20%, rgba(56,189,248,0.12), transparent 50%),
      linear-gradient(160deg, #070d1e 0%, #04070f 60%, #020408 100%);
  }
  .network-map::before {
    content: '';
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(96,165,250,0.4) 1px, transparent 1.4px);
    background-size: 26px 26px;
    opacity: 0.28;
    animation: netGridPulse 6s ease-in-out infinite;
    pointer-events: none;
  }
  @keyframes netGridPulse {
    0%, 100% { opacity: 0.18; }
    50% { opacity: 0.34; }
  }

  /* ---- Globe (real WebGL 3D Earth, see assets/earth-globe.js) ---- */
  .earth-globe { position: absolute; inset: 0; }
  .earth-canvas { position: absolute; inset: 0; width: 100%; height: 100%; display: block; touch-action: none; }
  .earth-markers { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }

  .net-node { position: absolute; left: 0; top: 0; pointer-events: auto; transition: opacity 0.2s ease; }
  .net-pin {
    position: relative; width: 14px; height: 14px; border-radius: 50%;
    background: none; border: none; padding: 0; cursor: pointer; display: block;
  }
  .net-pin::before { content: ''; position: absolute; inset: -15px; border-radius: 50%; }

  .net-label {
    position: absolute; left: 50%;
    display: flex; flex-direction: column; align-items: center; text-align: center;
    white-space: nowrap; opacity: 0; pointer-events: none;
    transition: opacity 0.7s ease, transform 0.7s ease;
    transition-delay: var(--d, 0s);
  }
  /* The JS anchors the node exactly on the pole tip; this small fixed gap
     just clears the tip sphere so the flag's bottom edge reads as resting
     directly on top of the pole, perfectly centered, no lean. */
  .net-label.lbl-above { bottom: 3px; transform: translate(-50%, 10px); }
  .net-label.lbl-below { top: 32px; transform: translate(-50%, -10px); }
  .net-label.lbl-above-left { bottom: 30px; right: -14px; left: auto; align-items: flex-end; text-align: right; transform: translateY(10px); }
  .net-label.lbl-below-left { top: 28px; right: -14px; left: auto; align-items: flex-end; text-align: right; transform: translateY(-10px); }
  .net-label.lbl-right { left: auto; right: -30px; top: 50%; align-items: flex-start; text-align: left; transform: translate(10px, -50%); }
  .network-map.in-view .net-label.lbl-above,
  .network-map.in-view .net-label.lbl-below { opacity: 1; transform: translate(-50%, 0); }
  .network-map.in-view .net-label.lbl-above-left,
  .network-map.in-view .net-label.lbl-below-left { opacity: 1; transform: translateY(0); }
  .network-map.in-view .net-label.lbl-right { opacity: 1; transform: translate(0, -50%); }

  .net-label .city {
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
    background: rgba(10,16,32,0.6); width: 40px; height: 40px; border-radius: 50%;
    border: 2px solid rgba(200,212,228,0.75);
    box-shadow:
      0 4px 18px rgba(0,0,0,0.55),
      0 0 0 5px rgba(148,163,184,0.16),
      inset 0 1px 0 rgba(255,255,255,0.25);
    backdrop-filter: blur(8px) saturate(1.3);
    -webkit-backdrop-filter: blur(8px) saturate(1.3);
  }
  .net-label .city svg { width: 100%; height: 100%; display: block; opacity: 0.94; }
  .net-label .role {
    font-size: 10px; font-weight: 600; color: #fdba74; text-transform: uppercase;
    letter-spacing: 0.03em; margin-top: 0; text-shadow: 0 2px 8px rgba(0,0,0,0.85);
    max-height: 0; opacity: 0; overflow: hidden;
    transition: max-height 0.3s ease, opacity 0.3s ease, margin-top 0.3s ease;
  }
  .net-label .desc {
    max-width: 168px; white-space: normal; font-size: 11px; line-height: 1.4;
    color: rgba(255,255,255,0.75);
    max-height: 0; opacity: 0; margin-top: 0; overflow: hidden;
    transition: max-height 0.3s ease, opacity 0.3s ease, margin-top 0.3s ease;
  }
  .net-node:hover .net-label .role,
  .net-node:focus-within .net-label .role,
  .net-node.tap-active .net-label .role {
    max-height: 20px; opacity: 1; margin-top: 2px;
  }
  .net-node:hover .net-label .desc,
  .net-node:focus-within .net-label .desc,
  .net-node.tap-active .net-label .desc {
    max-height: 70px; opacity: 1; margin-top: 6px;
  }
  .net-node:hover .net-label, .net-node.tap-active .net-label { pointer-events: auto; }

  .network-legend { display: flex; justify-content: center; margin-top: 21px; }
  .network-legend .lg-item {
    display: flex; align-items: center; gap: 8px; font-size: 12px;
    color: rgba(255,255,255,0.92); text-transform: uppercase;
    letter-spacing: 0.08em; font-weight: 600;
  }
  .network-legend .lg-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: linear-gradient(135deg, var(--teal-400), var(--blue-600));
    box-shadow: 0 0 8px rgba(56,189,248,0.6);
    animation: netPulseDot 2.2s ease-in-out infinite;
  }
  @keyframes netPulseDot { 0%, 100% { opacity: 0.6; } 50% { opacity: 1; } }

  @media (max-width: 860px) {
    .network-section { padding: 64px 20px 72px; }
    .network-head h2 { font-size: 27px; }
    .network-map { aspect-ratio: 1000 / 900; }
    .net-label .city { width: 28px; height: 28px; font-size: 16px; }
    .net-label .role { font-size: 9px; }
    .net-label .desc { max-width: 128px; font-size: 10px; }
    .net-node[data-id="tr"] .net-label.lbl-above-left {
      bottom: auto; top: 26px; right: auto; left: -10px;
      align-items: flex-start; text-align: left;
      transform: translateY(-10px);
    }
    .network-map.in-view .net-node[data-id="tr"] .net-label.lbl-above-left {
      transform: translateY(0);
    }
  }

  /* ---- FAQ ---- */
  .faq-section {
    position: relative;
    overflow: hidden;
    padding: 80px 48px 88px;
    background: #ffffff;
  }
  .faq-bg {
    position: absolute; inset: 0;
    background-image:
      radial-gradient(circle at 10% 15%, rgba(125,211,252,0.32) 0%, transparent 45%),
      radial-gradient(circle at 92% 10%, rgba(94,185,224,0.26) 0%, transparent 50%),
      radial-gradient(circle at 85%, rgba(61,111,214,0.16) 0%, transparent 50%),
      radial-gradient(circle at 15% 92%, rgba(45,212,191,0.16) 0%, transparent 45%);
    z-index: 0;
  }
  .faq-inner { position: relative; z-index: 1; max-width: 1180px; margin: 0 auto; }
  .faq-head { display: flex; align-items: flex-start; gap: 18px; margin-bottom: 36px; max-width: 760px; }
  .faq-head-icon { width: 56px; height: 56px; flex-shrink: 0; filter: drop-shadow(0 6px 14px rgba(37,99,235,0.25)); }
  .faq-kicker { font-size: 12px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--teal-700); margin-bottom: 6px; }
  .faq-head h2 { font-family: 'Urbanist', -apple-system, sans-serif; font-size: 30px; font-weight: 300; color: var(--ink); margin-bottom: 8px; letter-spacing: -0.01em; }
  .faq-head p { font-size: 15px; color: var(--ink-soft); line-height: 1.6; }
  .hp-faq-list { display: grid; gap: 10px; max-width: 820px; }
  .hp-faq-item {
    border-radius: 14px; overflow: hidden;
    background: rgba(255,255,255,0.4);
    backdrop-filter: blur(22px) saturate(2);
    -webkit-backdrop-filter: blur(22px) saturate(2);
    border: 1px solid rgba(255,255,255,0.8);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.75), 0 10px 24px -16px rgba(37,99,235,0.22);
  }
  .hp-faq-q {
    display: flex; align-items: center; justify-content: space-between; gap: 14px;
    padding: 16px 20px; cursor: pointer; font-size: 14.5px; font-weight: 700; color: var(--ink);
    user-select: none;
  }
  .hp-faq-q .plus {
    flex-shrink: 0; width: 26px; height: 26px; border-radius: 50%;
    background: rgba(219,234,254,0.7); display: flex; align-items: center; justify-content: center;
    font-size: 15px; color: var(--teal-700); transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
  }
  .hp-faq-item.open .hp-faq-q .plus { transform: rotate(45deg); background: linear-gradient(120deg, var(--teal-500), var(--blue-600)); color: #fff; }
  .hp-faq-a { max-height: 0; overflow: hidden; transition: max-height 0.35s ease; }
  .hp-faq-item.open .hp-faq-a { max-height: 420px; }
  .hp-faq-a p { padding: 0 20px 18px; font-size: 13.5px; color: var(--ink-soft); line-height: 1.65; }
  @media (max-width: 900px) {
    .faq-section { padding: 56px 20px 64px; }
    .faq-head { flex-direction: column; gap: 12px; }
  }

  /* ---- CONSULTATION MODAL ---- */
  .consult-overlay {
    position: fixed; inset: 0; z-index: 200;
    display: none;
    align-items: center; justify-content: center;
    background: rgba(147,197,253,0.28);
    backdrop-filter: blur(16px) saturate(1.3);
    -webkit-backdrop-filter: blur(16px) saturate(1.3);
    padding: 20px;
  }
  .consult-overlay.open { display: flex; }
  .consult-modal {
    position: relative;
    overflow-y: auto;
    width: 100%; max-width: 600px; max-height: 92vh;
    border-radius: 26px;
    background: linear-gradient(165deg, rgba(255,255,255,0.42), rgba(219,234,254,0.3));
    backdrop-filter: blur(44px) saturate(2.2);
    -webkit-backdrop-filter: blur(44px) saturate(2.2);
    border: 1px solid rgba(255,255,255,0.85);
    box-shadow: 0 0 0 1px rgba(147,197,253,0.35), 0 20px 50px -12px rgba(37,99,235,0.28), 0 40px 90px -30px rgba(10,30,60,0.5), inset 0 1px 0 rgba(255,255,255,0.9);
  }
  .consult-topbar {
    position: sticky; top: 0; z-index: 2;
    background: linear-gradient(120deg, var(--teal-700), var(--blue-900));
    padding: 22px 30px 20px;
    border-radius: 26px 26px 0 0;
  }
  .consult-close {
    position: absolute; top: 14px; right: 14px;
    width: 32px; height: 32px; border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.3);
    background: rgba(255,255,255,0.14);
    font-size: 15px; line-height: 1; cursor: pointer; color: #fff;
  }
  .consult-head { text-align: center; margin-bottom: 20px; }
  .consult-head .clogo { display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 10px; }
  .consult-head .clogo img { height: 24px; width: auto; }
  .consult-head .clogo span { font-family: 'Fraunces', serif; font-weight: 600; font-size: 15px; color: #fff; letter-spacing: 0.02em; }
  .consult-head h2 { font-size: 19px; font-weight: 700; color: #fff; margin-bottom: 4px; }
  .consult-head p { font-size: 12.5px; color: rgba(255,255,255,0.7); }
  .consult-steps {
    display: flex; align-items: center; justify-content: center;
    font-size: 11.5px; font-weight: 600; color: rgba(255,255,255,0.55);
  }
  .cstep { display: flex; flex-direction: column; align-items: center; gap: 6px; width: 64px; }
  .cstep .dot {
    width: 34px; height: 34px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,0.12); border: 1.5px solid rgba(255,255,255,0.25);
    color: rgba(255,255,255,0.7); font-size: 13px; font-weight: 700;
    transition: all 0.2s ease;
  }
  .cstep.active .dot { background: linear-gradient(120deg, var(--teal-400), var(--blue-500)); border-color: transparent; color: #fff; box-shadow: 0 0 0 4px rgba(56,189,248,0.18); }
  .cstep.done .dot { background: var(--teal-500); border-color: transparent; color: #fff; }
  .cstep.active span:last-child, .cstep.done span:last-child { color: #fff; }
  .cstep-line { flex: 1; height: 2px; background: rgba(255,255,255,0.18); border-radius: 2px; margin: 0 2px; transform: translateY(-15px); max-width: 40px; }
  .cstep-line.done { background: var(--teal-400); }
  .consult-body { padding: 24px 30px 28px; }
  .consult-pane { display: none; }
  .consult-pane.active { display: block; }
  .pane-title { font-size: 16px; font-weight: 700; color: var(--ink); text-align: center; margin-bottom: 4px; }
  .pane-sub { font-size: 12.5px; color: var(--ink-soft); text-align: center; margin-bottom: 20px; }
  .cfield { margin-bottom: 16px; }
  .cfield label { display: block; font-size: 13px; font-weight: 700; color: var(--ink); margin-bottom: 7px; }
  .cfield input[type="text"], .cfield input[type="email"], .cfield input[type="tel"],
  .cfield select, .cfield textarea {
    width: 100%; padding: 13px 15px; font-size: 14.5px; font-family: inherit;
    border: 1.5px solid rgba(255,255,255,0.75); border-radius: 12px;
    background: rgba(255,255,255,0.3); color: var(--ink); outline: none;
    backdrop-filter: blur(18px) saturate(1.9);
    -webkit-backdrop-filter: blur(18px) saturate(1.9);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.8);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .cfield input:focus, .cfield select:focus, .cfield textarea:focus {
    border-color: var(--teal-600);
    box-shadow: 0 0 0 3px rgba(2,132,199,0.16), inset 0 1px 0 rgba(255,255,255,0.8);
  }
  .cfield textarea { min-height: 76px; resize: vertical; }
  .phone-row { display: flex; gap: 8px; }
  .phone-row .prefix {
    flex-shrink: 0; width: 78px; padding: 13px 8px; text-align: center;
    border: 1.5px solid rgba(255,255,255,0.75); border-radius: 12px;
    background: rgba(219,234,254,0.32); font-size: 14.5px; color: var(--ink); font-weight: 700;
    backdrop-filter: blur(18px) saturate(1.9);
    -webkit-backdrop-filter: blur(18px) saturate(1.9);
  }

  /* ---- Option cards (replaces old pill chips) ---- */
  .opt-grid { display: grid; gap: 10px; }
  .opt-grid.cols-2 { grid-template-columns: repeat(2, 1fr); }
  .opt-grid.cols-3 { grid-template-columns: repeat(3, 1fr); }
  .opt-grid.cols-1 { grid-template-columns: 1fr; }
  .opt-card {
    position: relative;
    overflow: hidden;
    display: flex; align-items: center; gap: 10px;
    padding: 14px 16px; border-radius: 13px; cursor: pointer; user-select: none;
    border: 1.5px solid rgba(255,255,255,0.75);
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(20px) saturate(2);
    -webkit-backdrop-filter: blur(20px) saturate(2);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.85), 0 6px 16px -12px rgba(37,99,235,0.25);
    font-size: 14px; font-weight: 600; color: var(--ink);
    transition: all 0.15s ease;
  }
  .opt-card::before {
    content: ''; position: absolute; inset: 0; border-radius: 13px;
    background: linear-gradient(160deg, rgba(255,255,255,0.65) 0%, transparent 50%);
    pointer-events: none;
  }
  .opt-card.centered { justify-content: center; text-align: center; }
  .opt-card:hover { border-color: var(--teal-500); transform: translateY(-1px); box-shadow: inset 0 1px 0 rgba(255,255,255,0.8), 0 10px 22px -12px rgba(37,99,235,0.3); }
  .opt-card .ico { font-size: 18px; flex-shrink: 0; line-height: 1; }
  .opt-badge { position: relative; z-index: 1; width: 30px; height: 30px; flex-shrink: 0; display: flex; filter: drop-shadow(0 3px 8px rgba(37,99,235,0.28)); }
  .opt-badge svg { width: 100%; height: 100%; display: block; }
  .opt-card .mark {
    position: relative; z-index: 1;
    flex-shrink: 0; width: 19px; height: 19px; border-radius: 6px;
    border: 1.5px solid rgba(15,32,39,0.25); background: rgba(255,255,255,0.7);
    display: flex; align-items: center; justify-content: center;
    transition: all 0.15s ease;
  }
  .opt-card.radio .mark { border-radius: 50%; }
  .opt-card .mark::after {
    content: ''; width: 9px; height: 9px; border-radius: 3px; background: #fff;
    opacity: 0; transform: scale(0.5); transition: all 0.15s ease;
  }
  .opt-card.radio .mark::after { border-radius: 50%; }
  .opt-card > span { position: relative; z-index: 1; }
  .opt-card.selected {
    background: linear-gradient(120deg, rgba(56,189,248,0.22), rgba(37,99,235,0.14));
    border-color: var(--teal-600);
    box-shadow: 0 0 0 1px rgba(2,132,199,0.3), 0 8px 20px -10px rgba(2,132,199,0.4), inset 0 1px 0 rgba(255,255,255,0.8);
    color: #0c4a76;
  }
  .opt-card.selected .mark { background: var(--teal-600); border-color: var(--teal-600); }
  .opt-card.selected .mark::after { opacity: 1; transform: scale(1); }
  .cgroup-note { font-size: 12px; color: var(--ink-soft); margin: 16px 0 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; }

  .photo-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 9px; margin-bottom: 8px; }
  .photo-slot {
    position: relative; border: 1.5px dashed rgba(147,197,253,0.8); border-radius: 13px;
    padding: 14px 6px 11px; text-align: center; cursor: pointer;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(18px) saturate(1.9);
    -webkit-backdrop-filter: blur(18px) saturate(1.9);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.75);
    transition: border-color 0.15s ease;
  }
  .photo-slot:hover { border-color: var(--teal-600); }
  .photo-slot.filled { border-style: solid; border-color: var(--teal-600); background: rgba(56,189,248,0.14); }
  .photo-slot .ph-ico { font-size: 21px; display: block; margin-bottom: 5px; }
  .photo-slot .opt-badge { margin: 0 auto 6px; }
  .photo-slot b { display: block; font-size: 12px; color: var(--ink); }
  .photo-slot span { display: block; font-size: 10px; color: var(--ink-soft); margin-top: 1px; }
  .photo-slot input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
  .photo-note { font-size: 12px; color: var(--ink-soft); text-align: center; margin-bottom: 16px; }
  .check-row { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; font-size: 12.5px; color: var(--ink-soft); line-height: 1.5; }
  .check-row input { margin-top: 2px; accent-color: var(--teal-600); width: 16px; height: 16px; flex-shrink: 0; }
  .check-row a { color: var(--blue-700); text-decoration: underline; }
  .gdpr-badge { font-size: 11.5px; color: var(--ink-soft); text-align: center; margin: 10px 0 4px; font-weight: 600; }
  .consult-nav { display: flex; gap: 10px; margin-top: 22px; }
  .consult-nav .cback {
    flex: 0 0 auto; padding: 13px 22px; border-radius: 12px; cursor: pointer;
    border: 1.5px solid rgba(255,255,255,0.75); background: rgba(255,255,255,0.25);
    backdrop-filter: blur(18px) saturate(1.9);
    -webkit-backdrop-filter: blur(18px) saturate(1.9);
    font-size: 14.5px; font-weight: 700; color: var(--ink);
  }
  .consult-nav .cnext {
    flex: 1; padding: 13px 22px; border-radius: 12px; cursor: pointer; border: 1px solid rgba(255,255,255,0.5);
    background: linear-gradient(100deg, var(--teal-500) 0%, var(--teal-600) 35%, var(--blue-600) 100%);
    color: #fff; font-size: 15px; font-weight: 700;
    box-shadow: 0 10px 24px -8px rgba(13,148,136,0.5), inset 0 1px 0 rgba(255,255,255,0.5);
    transition: opacity 0.15s ease, transform 0.15s ease;
  }
  .consult-nav .cnext:not(:disabled):hover { transform: translateY(-1px); }
  .consult-nav .cnext:disabled { opacity: 0.4; cursor: not-allowed; }
  .consult-success { text-align: center; padding: 20px 8px 6px; }
  .consult-success .ok-ring {
    width: 66px; height: 66px; border-radius: 50%; margin: 0 auto 16px;
    background: linear-gradient(120deg, var(--teal-500), var(--blue-600));
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 30px;
    box-shadow: 0 14px 30px -10px rgba(13,148,136,0.55);
  }
  .consult-success h3 { font-size: 20px; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
  .consult-success p { font-size: 14px; color: var(--ink-soft); line-height: 1.55; }
  @media (max-width: 560px) {
    .consult-topbar { padding: 18px 20px 16px; }
    .consult-body { padding: 20px 18px 22px; }
    .photo-grid { grid-template-columns: repeat(2, 1fr); }
    .opt-grid.cols-3 { grid-template-columns: repeat(2, 1fr); }
  }
  /* Press strip: a short row of recent coverage between the network map and
     the FAQ, so the proof sits next to the other trust signals rather than
     being hidden behind a nav link. Rendered only when entries exist. */
  .press-strip { padding: 74px 24px 6px; background: #fff; }
  .press-strip-inner { max-width: 1180px; margin: 0 auto; }
  .press-strip-head { display: flex; align-items: baseline; justify-content: space-between; gap: 18px; flex-wrap: wrap; margin-bottom: 26px; }
  .press-strip-head h2 { font-family: 'Urbanist', -apple-system, sans-serif; font-size: 30px; font-weight: 300; letter-spacing: -0.01em; color: var(--ink); overflow-wrap: anywhere; }
  .press-strip-head h2 b { font-weight: 700; }
  .press-strip-head a { font-size: 14px; font-weight: 700; color: var(--blue-700); text-decoration: none; white-space: nowrap; }
  .press-strip-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 16px; }
  .press-chip {
    display: block; min-width: 0; background: var(--paper); border: 1px solid #e3ecf5; border-radius: 16px;
    padding: 20px 22px; text-decoration: none; color: inherit; transition: transform .16s ease, box-shadow .16s ease;
  }
  .press-chip:hover { transform: translateY(-2px); box-shadow: 0 18px 38px -24px rgba(15,32,39,0.4); }
  .press-chip .pc-thumb {
    width: 100%; aspect-ratio: 16 / 10; border-radius: 12px; overflow: hidden;
    margin-bottom: 14px; background: #fff; border: 1px solid #e3ecf5;
  }
  .press-chip .pc-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .press-chip .pc-outlet { font-size: 11.5px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: var(--blue-700); margin-bottom: 8px; }
  .press-chip .pc-title { font-size: 15px; line-height: 1.45; font-weight: 600; color: var(--ink); overflow-wrap: anywhere; }
  .press-chip .pc-date { font-size: 12px; color: var(--ink-soft); margin-top: 10px; }
  @media (max-width: 640px) { .press-strip { padding: 56px 20px 4px; } }

</style>
</head>
<body data-content-page="home">
<?php require __DIR__ . '/includes/site-gtm-noscript.php'; ?>

<div class="announce-bar" id="announceBar">
  <div class="announce-glint"></div>
  <div class="announce-inner">
    <div class="announce-viewport">
      <div class="announce-track" id="announceTrack">
        <div class="announce-items">
          <div class="announce-item">
            <span class="ico"><svg class="gi gi-usp" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gAChat" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#38bdf8"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gAChat)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><rect x="14" y="16" width="36" height="24" rx="8" fill="#fff" opacity="0.92"/><path d="M22 40l0 8 10-8z" fill="#fff" opacity="0.92"/><circle cx="24" cy="28" r="2.4" fill="url(#gAChat)"/><circle cx="32" cy="28" r="2.4" fill="url(#gAChat)"/><circle cx="40" cy="28" r="2.4" fill="url(#gAChat)"/></svg></span>
            <b data-ckey="intro.t1"<?= apex_cms_attrs_or($cmsHome['intro']['t1'] ?? null, ['de' => "Beratung – Vor Ort, Österreich", 'en' => "Consultation - In person, Austria", 'fr' => "Consultation - En personne, Autriche", 'nl' => "Consult - Persoonlijk, Oostenrijk", 'it' => "Consulenza - Di persona, Austria", 'tr' => "Danışma - Yüz Yüze, Avusturya"]) ?>><?= apex_cms_value_or($cmsHome['intro']['t1'] ?? null, ['de' => "Beratung – Vor Ort, Österreich", 'en' => "Consultation - In person, Austria", 'fr' => "Consultation - En personne, Autriche", 'nl' => "Consult - Persoonlijk, Oostenrijk", 'it' => "Consulenza - Di persona, Austria", 'tr' => "Danışma - Yüz Yüze, Avusturya"], $currentLang) ?></b>
          </div>
          <div class="announce-divider"></div>
          <div class="announce-item">
            <span class="ico"><svg class="gi gi-usp" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gACase" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#60a5fa"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gACase)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><rect x="24" y="12" width="16" height="10" rx="3" fill="none" stroke="#fff" stroke-width="3" opacity="0.9"/><rect x="14" y="22" width="36" height="28" rx="6" fill="#fff" opacity="0.92"/><rect x="14" y="33" width="36" height="4" fill="url(#gACase)" opacity="0.45"/></svg></span>
            <b data-ckey="intro.t2"<?= apex_cms_attrs_or($cmsHome['intro']['t2'] ?? null, ['de' => "Reise in die Türkei – Wir organisieren alles", 'en' => "Trip to Turkey - We handle it all", 'fr' => "Voyage en Turquie - Nous nous occupons de tout", 'nl' => "Reis naar Turkije - Wij regelen alles", 'it' => "Viaggio in Turchia - Ci occupiamo di tutto", 'tr' => "Türkiye Seyahati - Her Şeyi Biz Ayarlıyoruz"]) ?>><?= apex_cms_value_or($cmsHome['intro']['t2'] ?? null, ['de' => "Reise in die Türkei – Wir organisieren alles", 'en' => "Trip to Turkey - We handle it all", 'fr' => "Voyage en Turquie - Nous nous occupons de tout", 'nl' => "Reis naar Turkije - Wij regelen alles", 'it' => "Viaggio in Turchia - Ci occupiamo di tutto", 'tr' => "Türkiye Seyahati - Her Şeyi Biz Ayarlıyoruz"], $currentLang) ?></b>
          </div>
          <div class="announce-divider"></div>
          <div class="announce-item">
            <span class="ico"><svg class="gi gi-usp" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gACross" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#3b82f6"/><stop offset="1" stop-color="#1e40af"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gACross)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><path d="M27 14h10v11h11v10H37v11H27V35H16V25h11z" fill="#fff" opacity="0.92"/></svg></span>
            <b data-ckey="intro.t3"<?= apex_cms_attrs_or($cmsHome['intro']['t3'] ?? null, ['de' => "Behandlung – Hauptklinik Türkei", 'en' => "Treatment - Main Clinic Turkey", 'fr' => "Traitement - Clinique principale en Turquie", 'nl' => "Behandeling - Hoofdkliniek Turkije", 'it' => "Trattamento - Clinica principale in Turchia", 'tr' => "Tedavi - Ana Klinik Türkiye"]) ?>><?= apex_cms_value_or($cmsHome['intro']['t3'] ?? null, ['de' => "Behandlung – Hauptklinik Türkei", 'en' => "Treatment - Main Clinic Turkey", 'fr' => "Traitement - Clinique principale en Turquie", 'nl' => "Behandeling - Hoofdkliniek Turkije", 'it' => "Trattamento - Clinica principale in Turchia", 'tr' => "Tedavi - Ana Klinik Türkiye"], $currentLang) ?></b>
          </div>
          <div class="announce-divider"></div>
          <div class="announce-item">
            <span class="ico"><svg class="gi gi-usp" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gAGlobe" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#7dd3fc"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gAGlobe)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><circle cx="28" cy="30" r="14" fill="none" stroke="#fff" stroke-width="2.4" opacity="0.85"/><ellipse cx="28" cy="30" rx="14" ry="5.5" fill="none" stroke="#fff" stroke-width="1.8" opacity="0.6"/><line x1="14" y1="30" x2="42" y2="30" stroke="#fff" stroke-width="1.8" opacity="0.6"/><path d="M43 36c4 0 7 3 7 7 0 5-7 11-7 11s-7-6-7-11c0-4 3-7 7-7z" fill="#fff" opacity="0.95"/><circle cx="43" cy="43" r="2.4" fill="url(#gAGlobe)"/></svg></span>
            <b data-ckey="intro.t4"<?= apex_cms_attrs_or($cmsHome['intro']['t4'] ?? null, ['de' => "Größtes Nachsorge-Netzwerk – AT·DE·CH", 'en' => "Largest Aftercare Network - AT·DE·CH", 'fr' => "Plus grand réseau de suivi - AT·DE·CH", 'nl' => "Grootste nazorgnetwerk - AT·DE·CH", 'it' => "La più grande rete di assistenza post-operatoria - AT·DE·CH", 'tr' => "En Büyük Bakım Sonrası Ağı - AT·DE·CH"]) ?>><?= apex_cms_value_or($cmsHome['intro']['t4'] ?? null, ['de' => "Größtes Nachsorge-Netzwerk – AT·DE·CH", 'en' => "Largest Aftercare Network - AT·DE·CH", 'fr' => "Plus grand réseau de suivi - AT·DE·CH", 'nl' => "Grootste nazorgnetwerk - AT·DE·CH", 'it' => "La più grande rete di assistenza post-operatoria - AT·DE·CH", 'tr' => "En Büyük Bakım Sonrası Ağı - AT·DE·CH"], $currentLang) ?></b>
          </div>
          <div class="announce-divider"></div>
        </div>
        <div class="announce-items" aria-hidden="true">
          <div class="announce-item">
            <span class="ico"><svg class="gi gi-usp" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gAChat2" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#38bdf8"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gAChat2)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><rect x="14" y="16" width="36" height="24" rx="8" fill="#fff" opacity="0.92"/><path d="M22 40l0 8 10-8z" fill="#fff" opacity="0.92"/><circle cx="24" cy="28" r="2.4" fill="url(#gAChat2)"/><circle cx="32" cy="28" r="2.4" fill="url(#gAChat2)"/><circle cx="40" cy="28" r="2.4" fill="url(#gAChat2)"/></svg></span>
            <b data-ckey="intro.t5"<?= apex_cms_attrs_or($cmsHome['intro']['t5'] ?? null, ['de' => "Beratung – Vor Ort, Österreich", 'en' => "Consultation - In person, Austria", 'fr' => "Consultation - En personne, Autriche", 'nl' => "Consult - Persoonlijk, Oostenrijk", 'it' => "Consulenza - Di persona, Austria", 'tr' => "Danışma - Yüz Yüze, Avusturya"]) ?>><?= apex_cms_value_or($cmsHome['intro']['t5'] ?? null, ['de' => "Beratung – Vor Ort, Österreich", 'en' => "Consultation - In person, Austria", 'fr' => "Consultation - En personne, Autriche", 'nl' => "Consult - Persoonlijk, Oostenrijk", 'it' => "Consulenza - Di persona, Austria", 'tr' => "Danışma - Yüz Yüze, Avusturya"], $currentLang) ?></b>
          </div>
          <div class="announce-divider"></div>
          <div class="announce-item">
            <span class="ico"><svg class="gi gi-usp" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gACase2" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#60a5fa"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gACase2)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><rect x="24" y="12" width="16" height="10" rx="3" fill="none" stroke="#fff" stroke-width="3" opacity="0.9"/><rect x="14" y="22" width="36" height="28" rx="6" fill="#fff" opacity="0.92"/><rect x="14" y="33" width="36" height="4" fill="url(#gACase2)" opacity="0.45"/></svg></span>
            <b data-ckey="intro.t6"<?= apex_cms_attrs_or($cmsHome['intro']['t6'] ?? null, ['de' => "Reise in die Türkei – Wir organisieren alles", 'en' => "Trip to Turkey - We handle it all", 'fr' => "Voyage en Turquie - Nous nous occupons de tout", 'nl' => "Reis naar Turkije - Wij regelen alles", 'it' => "Viaggio in Turchia - Ci occupiamo di tutto", 'tr' => "Türkiye Seyahati - Her Şeyi Biz Ayarlıyoruz"]) ?>><?= apex_cms_value_or($cmsHome['intro']['t6'] ?? null, ['de' => "Reise in die Türkei – Wir organisieren alles", 'en' => "Trip to Turkey - We handle it all", 'fr' => "Voyage en Turquie - Nous nous occupons de tout", 'nl' => "Reis naar Turkije - Wij regelen alles", 'it' => "Viaggio in Turchia - Ci occupiamo di tutto", 'tr' => "Türkiye Seyahati - Her Şeyi Biz Ayarlıyoruz"], $currentLang) ?></b>
          </div>
          <div class="announce-divider"></div>
          <div class="announce-item">
            <span class="ico"><svg class="gi gi-usp" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gACross2" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#3b82f6"/><stop offset="1" stop-color="#1e40af"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gACross2)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><path d="M27 14h10v11h11v10H37v11H27V35H16V25h11z" fill="#fff" opacity="0.92"/></svg></span>
            <b data-ckey="intro.t7"<?= apex_cms_attrs_or($cmsHome['intro']['t7'] ?? null, ['de' => "Behandlung – Hauptklinik Türkei", 'en' => "Treatment - Main Clinic Turkey", 'fr' => "Traitement - Clinique principale en Turquie", 'nl' => "Behandeling - Hoofdkliniek Turkije", 'it' => "Trattamento - Clinica principale in Turchia", 'tr' => "Tedavi - Ana Klinik Türkiye"]) ?>><?= apex_cms_value_or($cmsHome['intro']['t7'] ?? null, ['de' => "Behandlung – Hauptklinik Türkei", 'en' => "Treatment - Main Clinic Turkey", 'fr' => "Traitement - Clinique principale en Turquie", 'nl' => "Behandeling - Hoofdkliniek Turkije", 'it' => "Trattamento - Clinica principale in Turchia", 'tr' => "Tedavi - Ana Klinik Türkiye"], $currentLang) ?></b>
          </div>
          <div class="announce-divider"></div>
          <div class="announce-item">
            <span class="ico"><svg class="gi gi-usp" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gAGlobe2" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#7dd3fc"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gAGlobe2)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><circle cx="28" cy="30" r="14" fill="none" stroke="#fff" stroke-width="2.4" opacity="0.85"/><ellipse cx="28" cy="30" rx="14" ry="5.5" fill="none" stroke="#fff" stroke-width="1.8" opacity="0.6"/><line x1="14" y1="30" x2="42" y2="30" stroke="#fff" stroke-width="1.8" opacity="0.6"/><path d="M43 36c4 0 7 3 7 7 0 5-7 11-7 11s-7-6-7-11c0-4 3-7 7-7z" fill="#fff" opacity="0.95"/><circle cx="43" cy="43" r="2.4" fill="url(#gAGlobe2)"/></svg></span>
            <b data-ckey="intro.t8"<?= apex_cms_attrs_or($cmsHome['intro']['t8'] ?? null, ['de' => "Größtes Nachsorge-Netzwerk – AT·DE·CH", 'en' => "Largest Aftercare Network - AT·DE·CH", 'fr' => "Plus grand réseau de suivi - AT·DE·CH", 'nl' => "Grootste nazorgnetwerk - AT·DE·CH", 'it' => "La più grande rete di assistenza post-operatoria - AT·DE·CH", 'tr' => "En Büyük Bakım Sonrası Ağı - AT·DE·CH"]) ?>><?= apex_cms_value_or($cmsHome['intro']['t8'] ?? null, ['de' => "Größtes Nachsorge-Netzwerk – AT·DE·CH", 'en' => "Largest Aftercare Network - AT·DE·CH", 'fr' => "Plus grand réseau de suivi - AT·DE·CH", 'nl' => "Grootste nazorgnetwerk - AT·DE·CH", 'it' => "La più grande rete di assistenza post-operatoria - AT·DE·CH", 'tr' => "En Büyük Bakım Sonrası Ağı - AT·DE·CH"], $currentLang) ?></b>
          </div>
          <div class="announce-divider"></div>
        </div>
      </div>
    </div>
    <button type="button" class="announce-close" data-click="close-announce" aria-label="Close">✕</button>
  </div>
</div>

<?php
$siteHeaderMode = 'full';
$siteHomeHref = 'index.php';
include __DIR__ . '/includes/site-header.php';
?>

<section class="hero">
  <div class="hero-bg-layer"></div>
  <video class="hero-mobile-video" id="mobileVideo" data-cmedia="hero.mobileVideo" autoplay muted loop playsinline webkit-playsinline data-src="/assets/apex-video-verticle.mp4"></video>
  <div class="hero-mobile-scrim"></div>
  <button type="button" class="sound-toggle sound-toggle-mobile" id="soundToggleMobile" aria-label="Mute video" aria-pressed="true">
    <svg class="icon-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9H4z" fill="currentColor" stroke="none"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 6a9 9 0 0 1 0 12"/></svg>
    <svg class="icon-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9H4z" fill="currentColor" stroke="none"/><path d="M16 9l5 6M21 9l-5 6"/></svg>
  </button>
  <div class="hero-inner">
    <div>
      <a href="#network" class="eyebrow"><span class="dot"></span><span data-ckey="hero.eyebrow"<?= apex_cms_attrs_or($cmsHome['hero']['eyebrow'] ?? null, ['de' => "Basiert in Österreich · Größtes Nachsorge-Netzwerk", 'en' => "Based in Austria · Largest Aftercare Network"]) ?>><?= apex_cms_value_or($cmsHome['hero']['eyebrow'] ?? null, ['de' => "Basiert in Österreich · Größtes Nachsorge-Netzwerk", 'en' => "Based in Austria · Largest Aftercare Network"], $currentLang) ?></span></a>
      <h1>
        <span data-ckey="hero.headline1"<?= apex_cms_attrs_or($cmsHome['hero']['headline1'] ?? null, ['de' => "Haartransplantation in der Türkei.", 'en' => "Hair transplantation in Turkey."]) ?>><?= apex_cms_value_or($cmsHome['hero']['headline1'] ?? null, ['de' => "Haartransplantation in der Türkei.", 'en' => "Hair transplantation in Turkey."], $currentLang) ?></span><br>
        <span class="hl" data-ckey="hero.headline2"<?= apex_cms_attrs_or($cmsHome['hero']['headline2'] ?? null, ['de' => "Beratung und Nachsorge in Österreich, Deutschland und der Schweiz.", 'en' => "Consultation and aftercare in Austria, Germany and Switzerland."]) ?>><?= apex_cms_value_or($cmsHome['hero']['headline2'] ?? null, ['de' => "Beratung und Nachsorge in Österreich, Deutschland und der Schweiz.", 'en' => "Consultation and aftercare in Austria, Germany and Switzerland."], $currentLang) ?></span>
      </h1>
      <p class="hero-sub" data-ckey="hero.sub"<?= apex_cms_attrs_or($cmsHome['hero']['sub'] ?? null, ['de' => "Persönliche Beratung in Österreich, Behandlung in unserer führenden Klinik in der Türkei und professionelle Nachsorge in Österreich, Deutschland und der Schweiz. Mit einer ärztlichen Betreuung rund um die Uhr und einem der größten Nachsorgenetzwerke Europas begleiten wir Sie Schritt für Schritt auf Ihrem Weg.", 'en' => "Consultation in Austria, treatment at our leading clinic in Turkey and professional aftercare across Austria, Germany and Switzerland. With 24/7 medical supervision and one of Europe's largest aftercare networks, you're supported every step of the way."]) ?>><?= apex_cms_value_or($cmsHome['hero']['sub'] ?? null, ['de' => "Persönliche Beratung in Österreich, Behandlung in unserer führenden Klinik in der Türkei und professionelle Nachsorge in Österreich, Deutschland und der Schweiz. Mit einer ärztlichen Betreuung rund um die Uhr und einem der größten Nachsorgenetzwerke Europas begleiten wir Sie Schritt für Schritt auf Ihrem Weg.", 'en' => "Consultation in Austria, treatment at our leading clinic in Turkey and professional aftercare across Austria, Germany and Switzerland. With 24/7 medical supervision and one of Europe's largest aftercare networks, you're supported every step of the way."], $currentLang) ?></p>
      <p class="hero-sub hero-sub-mobile" data-ckey="hero.t1"<?= apex_cms_attrs_or($cmsHome['hero']['t1'] ?? null, ['de' => "Persönliche Beratung in Österreich, Behandlung in unserer führenden Klinik in der Türkei und professionelle Nachsorge in Österreich, Deutschland und der Schweiz.", 'en' => "Consultation in Austria, treatment at our leading clinic in Turkey and professional aftercare across Austria, Germany and Switzerland.", 'fr' => "Consultation en Autriche, traitement dans notre clinique de référence en Turquie et suivi professionnel en Autriche, en Allemagne et en Suisse.", 'nl' => "Consult in Oostenrijk, behandeling in onze toonaangevende kliniek in Turkije en professionele nazorg in Oostenrijk, Duitsland en Zwitserland.", 'it' => "Consulenza in Austria, trattamento presso la nostra clinica leader in Turchia e assistenza post-operatoria professionale in Austria, Germania e Svizzera.", 'tr' => "Avusturya'da danışmanlık, Türkiye'deki lider kliniğimizde tedavi ve Avusturya, Almanya ve İsviçre genelinde profesyonel bakım sonrası destek."]) ?>><?= apex_cms_value_or($cmsHome['hero']['t1'] ?? null, ['de' => "Persönliche Beratung in Österreich, Behandlung in unserer führenden Klinik in der Türkei und professionelle Nachsorge in Österreich, Deutschland und der Schweiz.", 'en' => "Consultation in Austria, treatment at our leading clinic in Turkey and professional aftercare across Austria, Germany and Switzerland.", 'fr' => "Consultation en Autriche, traitement dans notre clinique de référence en Turquie et suivi professionnel en Autriche, en Allemagne et en Suisse.", 'nl' => "Consult in Oostenrijk, behandeling in onze toonaangevende kliniek in Turkije en professionele nazorg in Oostenrijk, Duitsland en Zwitserland.", 'it' => "Consulenza in Austria, trattamento presso la nostra clinica leader in Turchia e assistenza post-operatoria professionale in Austria, Germania e Svizzera.", 'tr' => "Avusturya'da danışmanlık, Türkiye'deki lider kliniğimizde tedavi ve Avusturya, Almanya ve İsviçre genelinde profesyonel bakım sonrası destek."], $currentLang) ?></p>
      <div class="hero-ctas">
        <a href="#" class="cta-btn" data-click="open-consult" data-ckey="hero.ctaPrimary"<?= apex_cms_attrs_or($cmsHome['hero']['ctaPrimary'] ?? null, ['de' => "Kostenlose Beratung sichern", 'en' => "Get your free consultation"]) ?>><?= apex_cms_value_or($cmsHome['hero']['ctaPrimary'] ?? null, ['de' => "Kostenlose Beratung sichern", 'en' => "Get your free consultation"], $currentLang) ?></a>
        <a href="#before-after" class="cta-ghost" data-ckey="hero.ctaSecondary"<?= apex_cms_attrs_or($cmsHome['hero']['ctaSecondary'] ?? null, ['de' => "Vorher-Nachher ansehen", 'en' => "See before &amp; after"]) ?>><?= apex_cms_value_or($cmsHome['hero']['ctaSecondary'] ?? null, ['de' => "Vorher-Nachher ansehen", 'en' => "See before &amp; after"], $currentLang) ?></a>
      </div>
      <div class="hero-microtrust" id="heroMicrotrust" data-clist="hero.trustPills">
        <div class="trust-pill tp-amber" data-citem>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a4 4 0 0 0-4 4v2a4 4 0 0 0 8 0V6a4 4 0 0 0-4-4Z"/><path d="M8 14v1a4 4 0 0 0 8 0v-1"/><path d="M12 19v3"/><circle cx="19" cy="8" r="2"/></svg>
          <span data-ctext data-de="Fachärztlich Betreut" data-en="Plastic Surgeon Supervised">Fachärztlich Betreut</span>
        </div>
        <div class="trust-pill tp-pink">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22a9 9 0 0 1 0-18c4.97 0 9 3.5 9 7.5 0 2-1.5 3.5-3.5 3.5H15a1.5 1.5 0 0 0-1 2.6c.3.3.5.7.5 1.1 0 1-.9 1.8-2 1.8Z"/><circle cx="7.5" cy="10.5" r="1"/><circle cx="10.5" cy="7" r="1"/><circle cx="15" cy="7.5" r="1"/></svg>
          <span data-ckey="hero.t2"<?= apex_cms_attrs_or($cmsHome['hero']['t2'] ?? null, ['de' => "Individuelles Haarlinien-Design", 'en' => "Personalized Hairline Design", 'fr' => "Conception personnalisée de la ligne capillaire", 'nl' => "Persoonlijk ontwerp van de haarlijn", 'it' => "Design personalizzato dell'attaccatura", 'tr' => "Kişiye Özel Saç Çizgisi Tasarımı"]) ?>><?= apex_cms_value_or($cmsHome['hero']['t2'] ?? null, ['de' => "Individuelles Haarlinien-Design", 'en' => "Personalized Hairline Design", 'fr' => "Conception personnalisée de la ligne capillaire", 'nl' => "Persoonlijk ontwerp van de haarlijn", 'it' => "Design personalizzato dell'attaccatura", 'tr' => "Kişiye Özel Saç Çizgisi Tasarımı"], $currentLang) ?></span>
        </div>
        <div class="trust-pill tp-teal">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-.6-.6c-1-1-1-2.5 0-3.4L15 5"/><path d="m9 11 4 4"/><path d="m5 19-3 3"/><path d="m14 4 6 6"/></svg>
          <span data-ckey="hero.t3"<?= apex_cms_attrs_or($cmsHome['hero']['t3'] ?? null, ['de' => "Stressfreie Sedierung", 'en' => "Stress-Free Sedation", 'fr' => "Sédation sans stress", 'nl' => "Stressvrije sedatie", 'it' => "Sedazione senza stress", 'tr' => "Stressiz Sedasyon"]) ?>><?= apex_cms_value_or($cmsHome['hero']['t3'] ?? null, ['de' => "Stressfreie Sedierung", 'en' => "Stress-Free Sedation", 'fr' => "Sédation sans stress", 'nl' => "Stressvrije sedatie", 'it' => "Sedazione senza stress", 'tr' => "Stressiz Sedasyon"], $currentLang) ?></span>
        </div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="visual-frame">
        <video id="desktopVideo" data-cmedia="hero.desktopVideo" autoplay muted loop playsinline webkit-playsinline data-src="/assets/apex-video-verticle.mp4"></video>
        <button type="button" class="sound-toggle" id="soundToggle" aria-label="Mute video" aria-pressed="true">
          <svg class="icon-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9H4z" fill="currentColor" stroke="none"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 6a9 9 0 0 1 0 12"/></svg>
          <svg class="icon-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9H4z" fill="currentColor" stroke="none"/><path d="M16 9l5 6M21 9l-5 6"/></svg>
        </button>
      </div>
      <a href="#network" class="float-card fc-1">
        <div class="fc-glass-tint"></div>
        <div class="icon"><svg class="gi gi-fc" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gBadge" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#38bdf8"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><path d="M22 40l-6 16 12-4 4 8 6-15z" fill="#cfe8f7" opacity="0.9" stroke="#9fcfe8" stroke-width="0.5"/><path d="M42 40l6 16-12-4-4 8-6-15z" fill="#cfe8f7" opacity="0.9" stroke="#9fcfe8" stroke-width="0.5"/><circle cx="32" cy="28" r="26" fill="url(#gBadge)"/><ellipse cx="23" cy="17" rx="15" ry="8" fill="#fff" opacity="0.25"/><text x="32" y="33" font-family="Arial, sans-serif" font-size="14" font-weight="800" fill="#fff" text-anchor="middle">360°</text></svg></div>
        <div><span data-ckey="hero.t4"<?= apex_cms_attrs_or($cmsHome['hero']['t4'] ?? null, ['de' => "360°-Betreuung", 'en' => "360° Care", 'fr' => "Soins 360°", 'nl' => "360° Zorg", 'it' => "Cura 360°", 'tr' => "360° Bakım"]) ?>><?= apex_cms_value_or($cmsHome['hero']['t4'] ?? null, ['de' => "360°-Betreuung", 'en' => "360° Care", 'fr' => "Soins 360°", 'nl' => "360° Zorg", 'it' => "Cura 360°", 'tr' => "360° Bakım"], $currentLang) ?></span><br><span class="u-05" data-ckey="hero.t5"<?= apex_cms_attrs_or($cmsHome['hero']['t5'] ?? null, ['de' => "Beratung bis Nachsorge", 'en' => "Consultation to Aftercare", 'fr' => "De la consultation au suivi", 'nl' => "Van consult tot nazorg", 'it' => "Dalla consulenza all'assistenza post-operatoria", 'tr' => "Danışmadan Bakıma"]) ?>><?= apex_cms_value_or($cmsHome['hero']['t5'] ?? null, ['de' => "Beratung bis Nachsorge", 'en' => "Consultation to Aftercare", 'fr' => "De la consultation au suivi", 'nl' => "Van consult tot nazorg", 'it' => "Dalla consulenza all'assistenza post-operatoria", 'tr' => "Danışmadan Bakıma"], $currentLang) ?></span></div>
      </a>
      <a class="float-card fc-2" href="https://www.google.com/maps/place/Apex+Beauty+%C3%84sthetische+Chirurgie,+Medizin+Tourismus/@48.3014502,14.2879031,17z/data=!3m1!4b1!4m6!3m5!1s0x47739758cfdf6873:0x1802fb70cbb5f96d!8m2!3d48.3014502!4d14.290478!16s%2Fg%2F11h84lrbht?hl=de&entry=ttu&g_ep=EgoyMDI2MDYyOC4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer">
        <div class="fc-glass-tint"></div>
        <div class="icon"><svg width="48" height="48" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"/><path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"/><path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"/><path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"/></svg></div>
        <div>
          <span class="star-row u-10">
            <svg width="12" height="12" viewBox="0 0 20 20" fill="#fbbf24"><path d="M10 1l2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1L4.6 17.3l1.3-6L1.3 7.2l6.1-.6z"/></svg>
            <svg width="12" height="12" viewBox="0 0 20 20" fill="#fbbf24"><path d="M10 1l2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1L4.6 17.3l1.3-6L1.3 7.2l6.1-.6z"/></svg>
            <svg width="12" height="12" viewBox="0 0 20 20" fill="#fbbf24"><path d="M10 1l2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1L4.6 17.3l1.3-6L1.3 7.2l6.1-.6z"/></svg>
            <svg width="12" height="12" viewBox="0 0 20 20" fill="#fbbf24"><path d="M10 1l2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1L4.6 17.3l1.3-6L1.3 7.2l6.1-.6z"/></svg>
            <svg width="12" height="12" viewBox="0 0 20 20" fill="#fbbf24"><path d="M10 1l2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1L4.6 17.3l1.3-6L1.3 7.2l6.1-.6z"/></svg>
          </span>
          <span>4.9 </span><span class="u-05" data-ckey="hero.t6"<?= apex_cms_attrs_or($cmsHome['hero']['t6'] ?? null, ['de' => "Google-Bewertungen", 'en' => "Google Reviews", 'fr' => "Avis Google", 'nl' => "Google-recensies", 'it' => "Recensioni Google", 'tr' => "Google Yorumları"]) ?>><?= apex_cms_value_or($cmsHome['hero']['t6'] ?? null, ['de' => "Google-Bewertungen", 'en' => "Google Reviews", 'fr' => "Avis Google", 'nl' => "Google-recensies", 'it' => "Recensioni Google", 'tr' => "Google Yorumları"], $currentLang) ?></span>
        </div>
      </a>
    </div>
  </div>
</section>

<section class="trust-bar">
  <div class="trust-inner">
    <div class="trust-item">
      <div class="trust-icon"><svg class="gi gi-ti" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gPerson" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#60a5fa"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gPerson)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><circle cx="32" cy="25" r="8" fill="#fff" opacity="0.92"/><path d="M16 49c0-9 7-14 16-14s16 5 16 14v2a2 2 0 0 1-2 2H18a2 2 0 0 1-2-2z" fill="#fff" opacity="0.92"/></svg></div>
      <div><div class="trust-num"><span class="cnt" data-target="12000"><?= $apexCount(12000) ?></span>+</div><div class="trust-label" data-ckey="trustBar.stat1Label"<?= apex_cms_attrs_or($cmsHome['trustBar']['stat1Label'] ?? null, ['de' => "Patienten Behandelt", 'en' => "Patients Treated"]) ?>><?= apex_cms_value_or($cmsHome['trustBar']['stat1Label'] ?? null, ['de' => "Patienten Behandelt", 'en' => "Patients Treated"], $currentLang) ?></div></div>
    </div>
    <div class="trust-item">
      <div class="trust-icon"><svg class="gi gi-ti" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gStarTi" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#7dd3fc"/><stop offset="1" stop-color="#0284c7"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gStarTi)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><path d="M32 15l5.4 11 12.1 1.7-8.8 8.5 2.1 12-10.8-5.7-10.8 5.7 2.1-12-8.8-8.5L26.6 26z" fill="#fff" opacity="0.92"/></svg></div>
      <div><div class="trust-num"><span class="cnt" data-target="4.9" data-decimals="1"><?= $apexCount(4.9, 1) ?></span> / 5</div><div class="trust-label" data-ckey="trustBar.stat2Label"<?= apex_cms_attrs_or($cmsHome['trustBar']['stat2Label'] ?? null, ['de' => "Google-Bewertungen", 'en' => "Google Reviews", 'fr' => "Avis Google", 'nl' => "Google-recensies", 'it' => "Recensioni Google", 'tr' => "Google Yorumları"]) ?>><?= apex_cms_value_or($cmsHome['trustBar']['stat2Label'] ?? null, ['de' => "Google-Bewertungen", 'en' => "Google Reviews", 'fr' => "Avis Google", 'nl' => "Google-recensies", 'it' => "Recensioni Google", 'tr' => "Google Yorumları"], $currentLang) ?></div></div>
    </div>
    <div class="trust-item">
      <div class="trust-icon"><svg class="gi gi-ti" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gCal" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#38bdf8"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient></defs><rect x="10" y="10" width="50" height="50" rx="16" fill="#fff" opacity="0.3"/><rect x="4" y="4" width="50" height="50" rx="16" fill="url(#gCal)"/><rect x="16" y="1" width="6" height="12" rx="3" fill="#fff" opacity="0.85"/><rect x="38" y="1" width="6" height="12" rx="3" fill="#fff" opacity="0.85"/><rect x="10" y="22" width="38" height="3" rx="1.5" fill="#fff" opacity="0.7"/><circle cx="16" cy="34" r="2.6" fill="#fff" opacity="0.85"/><circle cx="26" cy="34" r="2.6" fill="#fff" opacity="0.85"/><circle cx="36" cy="34" r="2.6" fill="#fff" opacity="0.85"/><circle cx="16" cy="44" r="2.6" fill="#fff" opacity="0.85"/><circle cx="26" cy="44" r="2.6" fill="#fff" opacity="0.85"/></svg></div>
      <div><div class="trust-num"><span class="cnt" data-target="15"><?= $apexCount(15) ?></span> <span data-ckey="trustBar.stat3Unit"<?= apex_cms_attrs_or($cmsHome['trustBar']['stat3Unit'] ?? null, ['de' => "Jahre", 'en' => "Years"]) ?>><?= apex_cms_value_or($cmsHome['trustBar']['stat3Unit'] ?? null, ['de' => "Jahre", 'en' => "Years"], $currentLang) ?></span></div><div class="trust-label" data-ckey="trustBar.stat3Label"<?= apex_cms_attrs_or($cmsHome['trustBar']['stat3Label'] ?? null, ['de' => "Klinische Erfahrung", 'en' => "Clinical Experience"]) ?>><?= apex_cms_value_or($cmsHome['trustBar']['stat3Label'] ?? null, ['de' => "Klinische Erfahrung", 'en' => "Clinical Experience"], $currentLang) ?></div></div>
    </div>
    <div class="trust-item">
      <div class="trust-icon"><svg class="gi gi-ti" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gNet" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#7dd3fc"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gNet)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><g stroke="#fff" stroke-width="2.4" opacity="0.75"><line x1="32" y1="32" x2="32" y2="16"/><line x1="32" y1="32" x2="47" y2="41"/><line x1="32" y1="32" x2="17" y2="41"/></g><circle cx="32" cy="32" r="7" fill="#fff" opacity="0.95"/><circle cx="32" cy="16" r="5" fill="#fff" opacity="0.85"/><circle cx="47" cy="41" r="5" fill="#fff" opacity="0.85"/><circle cx="17" cy="41" r="5" fill="#fff" opacity="0.85"/></svg></div>
      <div><div class="trust-num" data-ckey="trustBar.stat4Main"<?= apex_cms_attrs_or($cmsHome['trustBar']['stat4Main'] ?? null, ['de' => "Größtes Netzwerk", 'en' => "Largest Network"]) ?>><?= apex_cms_value_or($cmsHome['trustBar']['stat4Main'] ?? null, ['de' => "Größtes Netzwerk", 'en' => "Largest Network"], $currentLang) ?></div><div class="trust-label" data-ckey="trustBar.stat4Label"<?= apex_cms_attrs_or($cmsHome['trustBar']['stat4Label'] ?? null, ['de' => "Für Nachsorge in AT · DE · CH", 'en' => "For Aftercare in AT · DE · CH"]) ?>><?= apex_cms_value_or($cmsHome['trustBar']['stat4Label'] ?? null, ['de' => "Für Nachsorge in AT · DE · CH", 'en' => "For Aftercare in AT · DE · CH"], $currentLang) ?></div></div>
    </div>
  </div>
</section>

<section class="service" id="promiseSection">
  <video class="service-video" id="serviceVideo" data-cmedia="promise.video" autoplay muted loop playsinline webkit-playsinline data-src="/assets/apex-drone.mp4"></video>
  <div class="service-scrim"></div>
  <div class="service-inner">
    <div class="service-head">
      <span class="service-kicker" data-ckey="promisesection.t1"<?= apex_cms_attrs_or($cmsHome['promisesection']['t1'] ?? null, ['de' => "Unser Versprechen", 'en' => "Our promise", 'fr' => "Notre promesse", 'nl' => "Onze belofte", 'it' => "La nostra promessa", 'tr' => "Sözümüz"]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t1'] ?? null, ['de' => "Unser Versprechen", 'en' => "Our promise", 'fr' => "Notre promesse", 'nl' => "Onze belofte", 'it' => "La nostra promessa", 'tr' => "Sözümüz"], $currentLang) ?></span>
      <h2 data-ckey="promise.heading"<?= apex_cms_attrs_or($cmsHome['promise']['heading'] ?? null, ['de' => "Kein Bruch zwischen Beratung, Behandlung und Nachsorge", 'en' => "No gap between consultation, treatment and aftercare"]) ?>><?= apex_cms_value_or($cmsHome['promise']['heading'] ?? null, ['de' => "Kein Bruch zwischen Beratung, Behandlung und Nachsorge", 'en' => "No gap between consultation, treatment and aftercare"], $currentLang) ?></h2>
      <p data-ckey="promise.sub"<?= apex_cms_attrs_or($cmsHome['promise']['sub'] ?? null, ['de' => "Die meisten Patienten fürchten sich nicht vor der Operation, sondern davor, was passiert, wenn sie wieder zuhause sind. Deshalb begleiten wir Sie durchgehend, nicht nur am Tag des Eingriffs.", 'en' => "Most patients aren't afraid of the procedure itself. They're afraid of what happens once they're back home. That's why we stay with you the whole way, not just on treatment day."]) ?>><?= apex_cms_value_or($cmsHome['promise']['sub'] ?? null, ['de' => "Die meisten Patienten fürchten sich nicht vor der Operation, sondern davor, was passiert, wenn sie wieder zuhause sind. Deshalb begleiten wir Sie durchgehend, nicht nur am Tag des Eingriffs.", 'en' => "Most patients aren't afraid of the procedure itself. They're afraid of what happens once they're back home. That's why we stay with you the whole way, not just on treatment day."], $currentLang) ?></p>
    </div>
    <div class="service-steps">
      <div class="step-card s1">
        <div class="step-num">1</div>
        <div class="step-text">
          <div class="step-flag" data-ckey="promisesection.t2"<?= apex_cms_attrs_or($cmsHome['promisesection']['t2'] ?? null, ['de' => "Österreich", 'en' => "Austria", 'fr' => "Autriche", 'nl' => "Oostenrijk", 'it' => "Austria", 'tr' => "Avusturya"]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t2'] ?? null, ['de' => "Österreich", 'en' => "Austria", 'fr' => "Autriche", 'nl' => "Oostenrijk", 'it' => "Austria", 'tr' => "Avusturya"], $currentLang) ?></div>
          <h3 data-ckey="promisesection.t3"<?= apex_cms_attrs_or($cmsHome['promisesection']['t3'] ?? null, ['de' => "Persönliche Beratung", 'en' => "Personal consultation", 'fr' => "Consultation personnelle", 'nl' => "Persoonlijk consult", 'it' => "Consulenza personale", 'tr' => "Kişisel Danışma"]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t3'] ?? null, ['de' => "Persönliche Beratung", 'en' => "Personal consultation", 'fr' => "Consultation personnelle", 'nl' => "Persoonlijk consult", 'it' => "Consulenza personale", 'tr' => "Kişisel Danışma"], $currentLang) ?></h3>
          <p data-ckey="promisesection.t4"<?= apex_cms_attrs_or($cmsHome['promisesection']['t4'] ?? null, ['de' => "Ihr erstes Gespräch findet vor Ort statt, nicht per anonymem Chat. Wir klären Erwartungen, Methode und Ablauf, bevor Sie reisen.", 'en' => "Your first conversation happens in person, not through an anonymous chat. We clarify expectations, method and process before you travel.", 'fr' => "Votre première conversation a lieu en personne, pas via un chat anonyme. Nous clarifions les attentes, la méthode et le déroulement avant votre voyage.", 'nl' => "Uw eerste gesprek vindt persoonlijk plaats, niet via een anonieme chat. We verduidelijken verwachtingen, methode en proces voordat u reist.", 'it' => "La tua prima conversazione avviene di persona, non tramite una chat anonima. Chiariamo aspettative, metodo e procedura prima del tuo viaggio.", 'tr' => "İlk görüşmeniz anonim bir sohbet üzerinden değil, yüz yüze gerçekleşir. Seyahat etmeden önce beklentileri, yöntemi ve süreci netleştiririz."]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t4'] ?? null, ['de' => "Ihr erstes Gespräch findet vor Ort statt, nicht per anonymem Chat. Wir klären Erwartungen, Methode und Ablauf, bevor Sie reisen.", 'en' => "Your first conversation happens in person, not through an anonymous chat. We clarify expectations, method and process before you travel.", 'fr' => "Votre première conversation a lieu en personne, pas via un chat anonyme. Nous clarifions les attentes, la méthode et le déroulement avant votre voyage.", 'nl' => "Uw eerste gesprek vindt persoonlijk plaats, niet via een anonieme chat. We verduidelijken verwachtingen, methode en proces voordat u reist.", 'it' => "La tua prima conversazione avviene di persona, non tramite una chat anonima. Chiariamo aspettative, metodo e procedura prima del tuo viaggio.", 'tr' => "İlk görüşmeniz anonim bir sohbet üzerinden değil, yüz yüze gerçekleşir. Seyahat etmeden önce beklentileri, yöntemi ve süreci netleştiririz."], $currentLang) ?></p>
        </div>
      </div>
      <div class="step-card s2">
        <div class="step-num">2</div>
        <div class="step-text">
          <div class="step-flag" data-ckey="promisesection.t5"<?= apex_cms_attrs_or($cmsHome['promisesection']['t5'] ?? null, ['de' => "Hauptklinik Istanbul", 'en' => "Main clinic, Istanbul", 'fr' => "Clinique principale, Istanbul", 'nl' => "Hoofdkliniek, Istanboel", 'it' => "Clinica principale, Istanbul", 'tr' => "Ana Klinik, İstanbul"]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t5'] ?? null, ['de' => "Hauptklinik Istanbul", 'en' => "Main clinic, Istanbul", 'fr' => "Clinique principale, Istanbul", 'nl' => "Hoofdkliniek, Istanboel", 'it' => "Clinica principale, Istanbul", 'tr' => "Ana Klinik, İstanbul"], $currentLang) ?></div>
          <h3 data-ckey="promisesection.t6"<?= apex_cms_attrs_or($cmsHome['promisesection']['t6'] ?? null, ['de' => "Behandlung mit 24/7-Betreuung", 'en' => "Treatment with 24/7 care", 'fr' => "Traitement avec soins 24h/24 et 7j/7", 'nl' => "Behandeling met 24/7 zorg", 'it' => "Trattamento con assistenza 24 ore su 24", 'tr' => "7/24 Bakımla Tedavi"]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t6'] ?? null, ['de' => "Behandlung mit 24/7-Betreuung", 'en' => "Treatment with 24/7 care", 'fr' => "Traitement avec soins 24h/24 et 7j/7", 'nl' => "Behandeling met 24/7 zorg", 'it' => "Trattamento con assistenza 24 ore su 24", 'tr' => "7/24 Bakımla Tedavi"], $currentLang) ?></h3>
          <p data-ckey="promisesection.t7"<?= apex_cms_attrs_or($cmsHome['promisesection']['t7'] ?? null, ['de' => "Die Transplantation findet in unserer Hauptklinik statt, mit durchgehender ärztlicher Betreuung, nicht nur während des Eingriffs selbst.", 'en' => "The transplant takes place at our main clinic, with continuous medical supervision, not just during the procedure itself.", 'fr' => "La greffe a lieu dans notre clinique principale, avec une supervision médicale continue, pas seulement pendant l'intervention elle-même.", 'nl' => "De transplantatie vindt plaats in onze hoofdkliniek, met continu medisch toezicht, niet alleen tijdens de ingreep zelf.", 'it' => "Il trapianto avviene presso la nostra clinica principale, con supervisione medica continua, non solo durante l'intervento stesso.", 'tr' => "Nakil, yalnızca işlem sırasında değil, sürekli tıbbi gözetim altında ana kliniğimizde gerçekleştirilir."]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t7'] ?? null, ['de' => "Die Transplantation findet in unserer Hauptklinik statt, mit durchgehender ärztlicher Betreuung, nicht nur während des Eingriffs selbst.", 'en' => "The transplant takes place at our main clinic, with continuous medical supervision, not just during the procedure itself.", 'fr' => "La greffe a lieu dans notre clinique principale, avec une supervision médicale continue, pas seulement pendant l'intervention elle-même.", 'nl' => "De transplantatie vindt plaats in onze hoofdkliniek, met continu medisch toezicht, niet alleen tijdens de ingreep zelf.", 'it' => "Il trapianto avviene presso la nostra clinica principale, con supervisione medica continua, non solo durante l'intervento stesso.", 'tr' => "Nakil, yalnızca işlem sırasında değil, sürekli tıbbi gözetim altında ana kliniğimizde gerçekleştirilir."], $currentLang) ?></p>
        </div>
      </div>
      <div class="step-card s3">
        <div class="step-num">3</div>
        <div class="step-text">
          <div class="step-flag" data-ckey="promisesection.t8"<?= apex_cms_attrs_or($cmsHome['promisesection']['t8'] ?? null, ['de' => "AT · DE · CH Netzwerk", 'en' => "AT · DE · CH network", 'fr' => "Réseau AT · DE · CH", 'nl' => "AT · DE · CH netwerk", 'it' => "Rete AT · DE · CH", 'tr' => "AT · DE · CH Ağı"]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t8'] ?? null, ['de' => "AT · DE · CH Netzwerk", 'en' => "AT · DE · CH network", 'fr' => "Réseau AT · DE · CH", 'nl' => "AT · DE · CH netwerk", 'it' => "Rete AT · DE · CH", 'tr' => "AT · DE · CH Ağı"], $currentLang) ?></div>
          <h3 data-ckey="promisesection.t9"<?= apex_cms_attrs_or($cmsHome['promisesection']['t9'] ?? null, ['de' => "Nachsorge in Ihrer Nähe", 'en' => "Aftercare near you", 'fr' => "Un suivi près de chez vous", 'nl' => "Nazorg bij u in de buurt", 'it' => "Assistenza post-operatoria vicino a te", 'tr' => "Yakınınızda Bakım"]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t9'] ?? null, ['de' => "Nachsorge in Ihrer Nähe", 'en' => "Aftercare near you", 'fr' => "Un suivi près de chez vous", 'nl' => "Nazorg bij u in de buurt", 'it' => "Assistenza post-operatoria vicino a te", 'tr' => "Yakınınızda Bakım"], $currentLang) ?></h3>
          <p data-ckey="promisesection.t10"<?= apex_cms_attrs_or($cmsHome['promisesection']['t10'] ?? null, ['de' => "Zurück zuhause endet die Betreuung nicht: unser Kliniknetzwerk in Österreich, Deutschland und der Schweiz übernimmt die Nachsorge, von Medikamenten bis PRP-Behandlungen.", 'en' => "Care doesn't end once you're home: our clinic network in Austria, Germany and Switzerland handles aftercare, from medication to PRP treatments.", 'fr' => "Le suivi ne s'arrête pas une fois rentré chez vous : notre réseau de cliniques en Autriche, en Allemagne et en Suisse assure le suivi, des médicaments aux traitements PRP.", 'nl' => "De zorg stopt niet zodra u weer thuis bent: ons klinieknetwerk in Oostenrijk, Duitsland en Zwitserland verzorgt de nazorg, van medicatie tot PRP-behandelingen.", 'it' => "L'assistenza non finisce una volta tornati a casa: la nostra rete di cliniche in Austria, Germania e Svizzera si occupa dell'assistenza post-operatoria, dai farmaci ai trattamenti PRP.", 'tr' => "Bakım, eve döndüğünüzde sona ermez: Avusturya, Almanya ve İsviçre'deki klinik ağımız, ilaçlardan PRP tedavilerine kadar bakım sonrası süreci yönetir."]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t10'] ?? null, ['de' => "Zurück zuhause endet die Betreuung nicht: unser Kliniknetzwerk in Österreich, Deutschland und der Schweiz übernimmt die Nachsorge, von Medikamenten bis PRP-Behandlungen.", 'en' => "Care doesn't end once you're home: our clinic network in Austria, Germany and Switzerland handles aftercare, from medication to PRP treatments.", 'fr' => "Le suivi ne s'arrête pas une fois rentré chez vous : notre réseau de cliniques en Autriche, en Allemagne et en Suisse assure le suivi, des médicaments aux traitements PRP.", 'nl' => "De zorg stopt niet zodra u weer thuis bent: ons klinieknetwerk in Oostenrijk, Duitsland en Zwitserland verzorgt de nazorg, van medicatie tot PRP-behandelingen.", 'it' => "L'assistenza non finisce una volta tornati a casa: la nostra rete di cliniche in Austria, Germania e Svizzera si occupa dell'assistenza post-operatoria, dai farmaci ai trattamenti PRP.", 'tr' => "Bakım, eve döndüğünüzde sona ermez: Avusturya, Almanya ve İsviçre'deki klinik ağımız, ilaçlardan PRP tedavilerine kadar bakım sonrası süreci yönetir."], $currentLang) ?></p>
        </div>
      </div>
    </div>
    <div class="service-foot">
      <span data-ckey="promisesection.t11"<?= apex_cms_attrs_or($cmsHome['promisesection']['t11'] ?? null, ['de' => "Ein Anbieter, drei Länder, ein durchgehendes Betreuungsmodell.", 'en' => "One provider, three countries, one continuous model of care.", 'fr' => "Un seul prestataire, trois pays, un modèle de soins continu.", 'nl' => "Eén aanbieder, drie landen, één doorlopend zorgmodel.", 'it' => "Un unico fornitore, tre paesi, un modello di assistenza continua.", 'tr' => "Tek sağlayıcı, üç ülke, kesintisiz bir bakım modeli."]) ?>><?= apex_cms_value_or($cmsHome['promisesection']['t11'] ?? null, ['de' => "Ein Anbieter, drei Länder, ein durchgehendes Betreuungsmodell.", 'en' => "One provider, three countries, one continuous model of care.", 'fr' => "Un seul prestataire, trois pays, un modèle de soins continu.", 'nl' => "Eén aanbieder, drie landen, één doorlopend zorgmodel.", 'it' => "Un unico fornitore, tre paesi, un modello di assistenza continua.", 'tr' => "Tek sağlayıcı, üç ülke, kesintisiz bir bakım modeli."], $currentLang) ?></span>
    </div>
  </div>
</section>

<section class="ba-section" id="before-after">
  <div class="ba-bg-layer"></div>
  <div class="ba-inner">
    <div class="ba-head">
      <span class="ba-kicker" data-ckey="beforeAfter.t1"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t1'] ?? null, ['de' => "Vorher &amp; Nachher", 'en' => "Before &amp; after", 'fr' => "Avant/après", 'nl' => "Voor en na", 'it' => "Prima e dopo", 'tr' => "Öncesi ve Sonrası"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t1'] ?? null, ['de' => "Vorher &amp; Nachher", 'en' => "Before &amp; after", 'fr' => "Avant/après", 'nl' => "Voor en na", 'it' => "Prima e dopo", 'tr' => "Öncesi ve Sonrası"], $currentLang) ?></span>
      <h2><span data-ckey="beforeAfter.heading1"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['heading1'] ?? null, ['de' => "Jeder Haaransatz.", 'en' => "Every hairline."]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['heading1'] ?? null, ['de' => "Jeder Haaransatz.", 'en' => "Every hairline."], $currentLang) ?></span> <span class="hl" data-ckey="beforeAfter.heading2"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['heading2'] ?? null, ['de' => "Mit Präzision gestaltet.", 'en' => "Designed with precision."]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['heading2'] ?? null, ['de' => "Mit Präzision gestaltet.", 'en' => "Designed with precision."], $currentLang) ?></span></h2>
      <p data-ckey="beforeAfter.sub"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['sub'] ?? null, ['de' => "Jeder Fall beginnt mit einer Kopfhaut-Analyse und endet mit einem Ergebnis, das individuell geplant wurde.", 'en' => "Every case starts with a scalp analysis and ends with a result that was planned individually."]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['sub'] ?? null, ['de' => "Jeder Fall beginnt mit einer Kopfhaut-Analyse und endet mit einem Ergebnis, das individuell geplant wurde.", 'en' => "Every case starts with a scalp analysis and ends with a result that was planned individually."], $currentLang) ?></p>
    </div>

    <div class="ba-carousel">
      <button type="button" class="ba-arrow ba-arrow-prev" id="baPrev" aria-label="Previous case">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7"/></svg>
      </button>

      <!-- Cases come from the admin panel's "Before & after" list (content
           API: home.beforeAfter.cases). This single .ba-slide is the clone
           template - content-loader.js (data-clist/data-citem) clones it
           once per case and fills data-cfield/data-cmediafield descendants;
           the JS carousel further down detects the resulting slide count and
           reveals the arrows/dots once there's more than one. -->
      <div class="ba-track" id="baTrack" data-clist="beforeAfter.cases">
        <div class="ba-slide active" data-citem data-slide="0">
          <div class="ba-compare">
            <div class="ba-photo ba-before">
              <span class="ba-tag" data-ckey="beforeAfter.t2"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t2'] ?? null, ['de' => "VORHER", 'en' => "BEFORE", 'fr' => "AVANT", 'nl' => "VOOR", 'it' => "PRIMA", 'tr' => "ÖNCESİ"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t2'] ?? null, ['de' => "VORHER", 'en' => "BEFORE", 'fr' => "AVANT", 'nl' => "VOOR", 'it' => "PRIMA", 'tr' => "ÖNCESİ"], $currentLang) ?></span>
              <div class="ba-photo-frame">
                <img src="/assets/before.webp" alt="Vorher" loading="lazy" data-cmediafield="vorherImage">
              </div>
              <div class="ba-callout">
                <div class="ba-callout-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3v3M9 14a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 0v7m-3 0h6"/></svg></div>
                <div>
                  <b data-ckey="beforeAfter.t3"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t3'] ?? null, ['de' => "Kopfhaut-Analyse", 'en' => "Scalp analysis", 'fr' => "Analyse du cuir chevelu", 'nl' => "Hoofdhuidanalyse", 'it' => "Analisi del cuoio capelluto", 'tr' => "Saç Derisi Analizi"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t3'] ?? null, ['de' => "Kopfhaut-Analyse", 'en' => "Scalp analysis", 'fr' => "Analyse du cuir chevelu", 'nl' => "Hoofdhuidanalyse", 'it' => "Analisi del cuoio capelluto", 'tr' => "Saç Derisi Analizi"], $currentLang) ?></b>
                  <span data-cfield="vorherLine1" data-de="Bereich: Stirn &amp; Krone" data-en="Area: Hairline &amp; crown">Bereich: Stirn &amp; Krone</span>
                  <span data-cfield="vorherLine2" data-de="Dichte: Gering" data-en="Density: Low">Dichte: Gering</span>
                </div>
              </div>
            </div>
            <div class="ba-photo ba-after">
              <span class="ba-tag" data-ckey="beforeAfter.t4"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t4'] ?? null, ['de' => "NACHHER", 'en' => "AFTER", 'fr' => "APRÈS", 'nl' => "NA", 'it' => "DOPO", 'tr' => "SONRASI"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t4'] ?? null, ['de' => "NACHHER", 'en' => "AFTER", 'fr' => "APRÈS", 'nl' => "NA", 'it' => "DOPO", 'tr' => "SONRASI"], $currentLang) ?></span>
              <div class="ba-photo-frame">
                <img src="/assets/after.webp" alt="Nachher" loading="lazy" data-cmediafield="nachherImage">
              </div>
              <div class="ba-callout">
                <div class="ba-callout-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12l5 5L20 6"/></svg></div>
                <div>
                  <b data-ckey="beforeAfter.t5"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t5'] ?? null, ['de' => "Präzises Ergebnis", 'en' => "Precise result", 'fr' => "Résultat précis", 'nl' => "Precies resultaat", 'it' => "Risultato preciso", 'tr' => "Hassas Sonuç"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t5'] ?? null, ['de' => "Präzises Ergebnis", 'en' => "Precise result", 'fr' => "Résultat précis", 'nl' => "Precies resultaat", 'it' => "Risultato preciso", 'tr' => "Hassas Sonuç"], $currentLang) ?></b>
                  <span data-cfield="nachherLine1" data-de="Transplantate präzise platziert" data-en="Grafts precisely placed">Transplantate präzise platziert</span>
                  <span data-cfield="nachherLine2" data-de="Natürlicher Haaransatz · Verbesserte Dichte" data-en="Natural hairline · Improved density">Natürlicher Haaransatz · Verbesserte Dichte</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <button type="button" class="ba-arrow ba-arrow-next" id="baNext" aria-label="Next case">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg>
      </button>
    </div>

    <div class="ba-dots" id="baDots">
      <button type="button" class="ba-dot active" data-goto="0" aria-label="Case 1"></button>
    </div>

    <div class="ba-features">
      <div class="ba-feature">
        <div class="ba-feature-ico"><svg class="gi gi-ti" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gBaTarget" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#60a5fa"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gBaTarget)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><circle cx="32" cy="32" r="14" fill="none" stroke="#fff" stroke-width="2.6"/><circle cx="32" cy="32" r="8" fill="none" stroke="#fff" stroke-width="2.4"/><circle cx="32" cy="32" r="2.8" fill="#fff"/></svg></div>
        <div>
          <b data-ckey="beforeAfter.t6"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t6'] ?? null, ['de' => "Mit Erfahrung gestaltet", 'en' => "Shaped by experience", 'fr' => "Façonné par l'expérience", 'nl' => "Gevormd door ervaring", 'it' => "Plasmato dall'esperienza", 'tr' => "Deneyimle Şekillendi"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t6'] ?? null, ['de' => "Mit Erfahrung gestaltet", 'en' => "Shaped by experience", 'fr' => "Façonné par l'expérience", 'nl' => "Gevormd door ervaring", 'it' => "Plasmato dall'esperienza", 'tr' => "Deneyimle Şekillendi"], $currentLang) ?></b>
          <span data-ckey="beforeAfter.t7"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t7'] ?? null, ['de' => "Für maximale Präzision", 'en' => "For maximum precision", 'fr' => "Pour une précision maximale", 'nl' => "Voor maximale precisie", 'it' => "Per la massima precisione", 'tr' => "Maksimum Hassasiyet İçin"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t7'] ?? null, ['de' => "Für maximale Präzision", 'en' => "For maximum precision", 'fr' => "Pour une précision maximale", 'nl' => "Voor maximale precisie", 'it' => "Per la massima precisione", 'tr' => "Maksimum Hassasiyet İçin"], $currentLang) ?></span>
        </div>
      </div>
      <div class="ba-feature">
        <div class="ba-feature-ico"><svg class="gi gi-ti" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gBaDensity" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#7dd3fc"/><stop offset="1" stop-color="#0284c7"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gBaDensity)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><rect x="20" y="34" width="5" height="14" rx="2.5" fill="#fff"/><rect x="29.5" y="24" width="5" height="24" rx="2.5" fill="#fff"/><rect x="39" y="29" width="5" height="19" rx="2.5" fill="#fff"/></svg></div>
        <div>
          <b data-ckey="beforeAfter.t8"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t8'] ?? null, ['de' => "Natürliche Dichte", 'en' => "Natural density", 'fr' => "Densité naturelle", 'nl' => "Natuurlijke dichtheid", 'it' => "Densità naturale", 'tr' => "Doğal Yoğunluk"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t8'] ?? null, ['de' => "Natürliche Dichte", 'en' => "Natural density", 'fr' => "Densité naturelle", 'nl' => "Natuurlijke dichtheid", 'it' => "Densità naturale", 'tr' => "Doğal Yoğunluk"], $currentLang) ?></b>
          <span data-ckey="beforeAfter.t9"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t9'] ?? null, ['de' => "Für ein echtes Ergebnis", 'en' => "For a genuine result", 'fr' => "Pour un résultat authentique", 'nl' => "Voor een echt resultaat", 'it' => "Per un risultato autentico", 'tr' => "Gerçek Bir Sonuç İçin"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t9'] ?? null, ['de' => "Für ein echtes Ergebnis", 'en' => "For a genuine result", 'fr' => "Pour un résultat authentique", 'nl' => "Voor een echt resultaat", 'it' => "Per un risultato autentico", 'tr' => "Gerçek Bir Sonuç İçin"], $currentLang) ?></span>
        </div>
      </div>
      <div class="ba-feature">
        <div class="ba-feature-ico"><svg class="gi gi-ti" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gBaShield" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#38bdf8"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gBaShield)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><path d="M32 16l14 6v10c0 11-6 18-14 22-8-4-14-11-14-22V22z" fill="none" stroke="#fff" stroke-width="2.6" stroke-linejoin="round"/><path d="M25 32l5 5 10-10" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
        <div>
          <b data-ckey="beforeAfter.t10"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t10'] ?? null, ['de' => "Individuell geplant", 'en' => "Individually planned", 'fr' => "Planifié individuellement", 'nl' => "Individueel gepland", 'it' => "Pianificato individualmente", 'tr' => "Kişiye Özel Planlandı"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t10'] ?? null, ['de' => "Individuell geplant", 'en' => "Individually planned", 'fr' => "Planifié individuellement", 'nl' => "Individueel gepland", 'it' => "Pianificato individualmente", 'tr' => "Kişiye Özel Planlandı"], $currentLang) ?></b>
          <span data-ckey="beforeAfter.t11"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t11'] ?? null, ['de' => "Für langfristige Erfolge", 'en' => "For long-term success", 'fr' => "Pour un succès à long terme", 'nl' => "Voor succes op lange termijn", 'it' => "Per un successo a lungo termine", 'tr' => "Uzun Vadeli Başarı İçin"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t11'] ?? null, ['de' => "Für langfristige Erfolge", 'en' => "For long-term success", 'fr' => "Pour un succès à long terme", 'nl' => "Voor succes op lange termijn", 'it' => "Per un successo a lungo termine", 'tr' => "Uzun Vadeli Başarı İçin"], $currentLang) ?></span>
        </div>
      </div>
    </div>

    <div class="ba-cta-wrap">
      <a href="#" class="cta-btn" data-click="open-consult" data-ckey="beforeAfter.t12"<?= apex_cms_attrs_or($cmsHome['beforeAfter']['t12'] ?? null, ['de' => "Jetzt kostenlose Beratung sichern", 'en' => "Get Quote", 'fr' => "Obtenir un devis", 'nl' => "Offerte aanvragen", 'it' => "Richiedi un preventivo", 'tr' => "Teklif Al"]) ?>><?= apex_cms_value_or($cmsHome['beforeAfter']['t12'] ?? null, ['de' => "Jetzt kostenlose Beratung sichern", 'en' => "Get Quote", 'fr' => "Obtenir un devis", 'nl' => "Offerte aanvragen", 'it' => "Richiedi un preventivo", 'tr' => "Teklif Al"], $currentLang) ?></a>
    </div>
  </div>
</section>

<section class="network-section" id="network">
  <div class="network-inner">
    <div class="network-head">
      <span class="network-kicker" data-ckey="network.t1"<?= apex_cms_attrs_or($cmsHome['network']['t1'] ?? null, ['de' => "Unser Netzwerk", 'en' => "Our network", 'fr' => "Notre réseau", 'nl' => "Ons netwerk", 'it' => "La nostra rete", 'tr' => "Ağımız"]) ?>><?= apex_cms_value_or($cmsHome['network']['t1'] ?? null, ['de' => "Unser Netzwerk", 'en' => "Our network", 'fr' => "Notre réseau", 'nl' => "Ons netwerk", 'it' => "La nostra rete", 'tr' => "Ağımız"], $currentLang) ?></span>
      <h2 data-ckey="network.heading"<?= apex_cms_attrs_or($cmsHome['network']['heading'] ?? null, ['de' => "Ein Anbieter, verbunden über vier Länder", 'en' => "One provider, connected across four countries"]) ?>><?= apex_cms_value_or($cmsHome['network']['heading'] ?? null, ['de' => "Ein Anbieter, verbunden über vier Länder", 'en' => "One provider, connected across four countries"], $currentLang) ?></h2>
      <p data-ckey="network.sub"<?= apex_cms_attrs_or($cmsHome['network']['sub'] ?? null, ['de' => "Österreich, Deutschland und die Schweiz, verbunden mit unserer Hauptklinik in der Türkei: ein durchgehendes Betreuungsnetzwerk über vier Länder hinweg.", 'en' => "Austria, Germany and Switzerland, connecting to our main clinic in Turkey: one continuous care network spanning four countries."]) ?>><?= apex_cms_value_or($cmsHome['network']['sub'] ?? null, ['de' => "Österreich, Deutschland und die Schweiz, verbunden mit unserer Hauptklinik in der Türkei: ein durchgehendes Betreuungsnetzwerk über vier Länder hinweg.", 'en' => "Austria, Germany and Switzerland, connecting to our main clinic in Turkey: one continuous care network spanning four countries."], $currentLang) ?></p>
    </div>

    <div class="network-map" id="networkMap">
      <div class="earth-globe" id="earthGlobe" data-asset-base="/assets/earth/">
        <canvas class="earth-canvas" aria-hidden="true"></canvas>
        <div class="earth-markers">
          <div class="net-node u-11" data-id="de">
            <button type="button" class="net-pin" aria-label="Germany"></button>
            <div class="net-label lbl-above">
              <span class="city flag" role="img" aria-label="Deutschland"><svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false"><rect width="3" height="0.667" y="0" fill="#1a1a1a"/><rect width="3" height="0.667" y="0.667" fill="#dd0000"/><rect width="3" height="0.666" y="1.334" fill="#ffce00"/></svg></span>
              <span class="role" data-ckey="network.t2"<?= apex_cms_attrs_or($cmsHome['network']['t2'] ?? null, ['de' => "Nachsorge", 'en' => "Aftercare", 'fr' => "Suivi", 'nl' => "Nazorg", 'it' => "Assistenza post-operatoria", 'tr' => "Bakım"]) ?>><?= apex_cms_value_or($cmsHome['network']['t2'] ?? null, ['de' => "Nachsorge", 'en' => "Aftercare", 'fr' => "Suivi", 'nl' => "Nazorg", 'it' => "Assistenza post-operatoria", 'tr' => "Bakım"], $currentLang) ?></span>
              <span class="desc" data-ckey="network.t3"<?= apex_cms_attrs_or($cmsHome['network']['t3'] ?? null, ['de' => "München, Teil unseres Nachsorge-Netzwerks.", 'en' => "Munich, part of our aftercare network.", 'fr' => "Munich, membre de notre réseau de suivi.", 'nl' => "München, onderdeel van ons nazorgnetwerk.", 'it' => "Monaco, parte della nostra rete di assistenza post-operatoria.", 'tr' => "Münih, bakım ağımızın bir parçasıdır."]) ?>><?= apex_cms_value_or($cmsHome['network']['t3'] ?? null, ['de' => "München, Teil unseres Nachsorge-Netzwerks.", 'en' => "Munich, part of our aftercare network.", 'fr' => "Munich, membre de notre réseau de suivi.", 'nl' => "München, onderdeel van ons nazorgnetwerk.", 'it' => "Monaco, parte della nostra rete di assistenza post-operatoria.", 'tr' => "Münih, bakım ağımızın bir parçasıdır."], $currentLang) ?></span>
            </div>
          </div>

          <div class="net-node u-12" data-id="ch">
            <button type="button" class="net-pin" aria-label="Switzerland"></button>
            <div class="net-label lbl-above">
              <span class="city flag" role="img" aria-label="Schweiz"><svg viewBox="0 0 2 2" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false"><rect width="2" height="2" fill="#e2101c"/><rect x="0.86" y="0.4" width="0.28" height="1.2" fill="#fff"/><rect x="0.4" y="0.86" width="1.2" height="0.28" fill="#fff"/></svg></span>
              <span class="role" data-ckey="network.t4"<?= apex_cms_attrs_or($cmsHome['network']['t4'] ?? null, ['de' => "Nachsorge", 'en' => "Aftercare", 'fr' => "Suivi", 'nl' => "Nazorg", 'it' => "Assistenza post-operatoria", 'tr' => "Bakım"]) ?>><?= apex_cms_value_or($cmsHome['network']['t4'] ?? null, ['de' => "Nachsorge", 'en' => "Aftercare", 'fr' => "Suivi", 'nl' => "Nazorg", 'it' => "Assistenza post-operatoria", 'tr' => "Bakım"], $currentLang) ?></span>
              <span class="desc" data-ckey="network.t5"<?= apex_cms_attrs_or($cmsHome['network']['t5'] ?? null, ['de' => "Zürich, Teil unseres Nachsorge-Netzwerks.", 'en' => "Zurich, part of our aftercare network.", 'fr' => "Zurich, membre de notre réseau de suivi.", 'nl' => "Zürich, onderdeel van ons nazorgnetwerk.", 'it' => "Zurigo, parte della nostra rete di assistenza post-operatoria.", 'tr' => "Zürih, bakım ağımızın bir parçasıdır."]) ?>><?= apex_cms_value_or($cmsHome['network']['t5'] ?? null, ['de' => "Zürich, Teil unseres Nachsorge-Netzwerks.", 'en' => "Zurich, part of our aftercare network.", 'fr' => "Zurich, membre de notre réseau de suivi.", 'nl' => "Zürich, onderdeel van ons nazorgnetwerk.", 'it' => "Zurigo, parte della nostra rete di assistenza post-operatoria.", 'tr' => "Zürih, bakım ağımızın bir parçasıdır."], $currentLang) ?></span>
            </div>
          </div>

          <div class="net-node nn-hub u-13" data-id="at">
            <button type="button" class="net-pin" aria-label="Austria"></button>
            <div class="net-label lbl-above">
              <span class="city flag" role="img" aria-label="Österreich"><svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false"><rect width="3" height="2" fill="#ed2939"/><rect y="0.667" width="3" height="0.666" fill="#fff"/></svg></span>
              <span class="role" data-ckey="network.t6"<?= apex_cms_attrs_or($cmsHome['network']['t6'] ?? null, ['de' => "Beratung &amp; Zentrale", 'en' => "Consultation &amp; HQ", 'fr' => "Consultation et siège", 'nl' => "Consult & hoofdkantoor", 'it' => "Consulenza e sede centrale", 'tr' => "Danışma ve Merkez"]) ?>><?= apex_cms_value_or($cmsHome['network']['t6'] ?? null, ['de' => "Beratung &amp; Zentrale", 'en' => "Consultation &amp; HQ", 'fr' => "Consultation et siège", 'nl' => "Consult & hoofdkantoor", 'it' => "Consulenza e sede centrale", 'tr' => "Danışma ve Merkez"], $currentLang) ?></span>
              <span class="desc" data-ckey="network.t7"<?= apex_cms_attrs_or($cmsHome['network']['t7'] ?? null, ['de' => "Linz, Ihr erstes Gespräch findet hier statt, persönlich vor Ort.", 'en' => "Linz, your first conversation happens here, in person.", 'fr' => "Linz, votre première conversation a lieu ici, en personne.", 'nl' => "Linz, uw eerste gesprek vindt hier persoonlijk plaats.", 'it' => "Linz, la tua prima conversazione avviene qui, di persona.", 'tr' => "Linz, ilk görüşmeniz burada, yüz yüze gerçekleşir."]) ?>><?= apex_cms_value_or($cmsHome['network']['t7'] ?? null, ['de' => "Linz, Ihr erstes Gespräch findet hier statt, persönlich vor Ort.", 'en' => "Linz, your first conversation happens here, in person.", 'fr' => "Linz, votre première conversation a lieu ici, en personne.", 'nl' => "Linz, uw eerste gesprek vindt hier persoonlijk plaats.", 'it' => "Linz, la tua prima conversazione avviene qui, di persona.", 'tr' => "Linz, ilk görüşmeniz burada, yüz yüze gerçekleşir."], $currentLang) ?></span>
            </div>
          </div>

          <div class="net-node u-14" data-id="tr">
            <button type="button" class="net-pin" aria-label="Turkey"></button>
            <div class="net-label lbl-above">
              <span class="city flag" role="img" aria-label="Türkei"><svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false"><rect width="3" height="2" fill="#e30a17"/><circle cx="1.15" cy="1" r="0.5" fill="#fff"/><circle cx="1.3" cy="1" r="0.4" fill="#e30a17"/><polygon points="1.62,0.78 1.68,0.94 1.85,0.94 1.71,1.05 1.77,1.22 1.62,1.11 1.47,1.22 1.53,1.05 1.39,0.94 1.56,0.94" fill="#fff"/></svg></span>
              <span class="role" data-ckey="network.t8"<?= apex_cms_attrs_or($cmsHome['network']['t8'] ?? null, ['de' => "Hauptklinik", 'en' => "Main clinic", 'fr' => "Clinique principale", 'nl' => "Hoofdkliniek", 'it' => "Clinica principale", 'tr' => "Ana Klinik"]) ?>><?= apex_cms_value_or($cmsHome['network']['t8'] ?? null, ['de' => "Hauptklinik", 'en' => "Main clinic", 'fr' => "Clinique principale", 'nl' => "Hoofdkliniek", 'it' => "Clinica principale", 'tr' => "Ana Klinik"], $currentLang) ?></span>
              <span class="desc" data-ckey="network.t9"<?= apex_cms_attrs_or($cmsHome['network']['t9'] ?? null, ['de' => "Istanbul, Ihre Behandlung findet hier statt, mit 24/7-Betreuung.", 'en' => "Istanbul, your treatment takes place here, with 24/7 care.", 'fr' => "Istanbul, votre traitement a lieu ici, avec des soins 24h/24 et 7j/7.", 'nl' => "Istanboel, uw behandeling vindt hier plaats, met 24/7 zorg.", 'it' => "Istanbul, il tuo trattamento avviene qui, con assistenza 24 ore su 24.", 'tr' => "İstanbul, tedaviniz burada, 7/24 bakımla gerçekleştirilir."]) ?>><?= apex_cms_value_or($cmsHome['network']['t9'] ?? null, ['de' => "Istanbul, Ihre Behandlung findet hier statt, mit 24/7-Betreuung.", 'en' => "Istanbul, your treatment takes place here, with 24/7 care.", 'fr' => "Istanbul, votre traitement a lieu ici, avec des soins 24h/24 et 7j/7.", 'nl' => "Istanboel, uw behandeling vindt hier plaats, met 24/7 zorg.", 'it' => "Istanbul, il tuo trattamento avviene qui, con assistenza 24 ore su 24.", 'tr' => "İstanbul, tedaviniz burada, 7/24 bakımla gerçekleştirilir."], $currentLang) ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="network-legend">
      <div class="lg-item"><span class="lg-dot"></span><span data-ckey="network.t10"<?= apex_cms_attrs_or($cmsHome['network']['t10'] ?? null, ['de' => "Live verbundenes Betreuungsnetzwerk", 'en' => "Live connected care network", 'fr' => "Réseau de soins connecté en direct", 'nl' => "Live verbonden zorgnetwerk", 'it' => "Rete di assistenza connessa in tempo reale", 'tr' => "Canlı Bağlantılı Bakım Ağı"]) ?>><?= apex_cms_value_or($cmsHome['network']['t10'] ?? null, ['de' => "Live verbundenes Betreuungsnetzwerk", 'en' => "Live connected care network", 'fr' => "Réseau de soins connecté en direct", 'nl' => "Live verbonden zorgnetwerk", 'it' => "Rete di assistenza connessa in tempo reale", 'tr' => "Canlı Bağlantılı Bakım Ağı"], $currentLang) ?></span></div>
    </div>
  </div>
</section>

<?php
// Same short date format the Press page uses, so the two never disagree.
$homePressDate = static function (string $iso) use ($currentLang): string {
    $ts = strtotime($iso);
    if ($ts === false) {
        return $iso;
    }
    $months = [
        'de' => ['Jan.','Feb.','März','Apr.','Mai','Juni','Juli','Aug.','Sep.','Okt.','Nov.','Dez.'],
        'en' => ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        'fr' => ['janv.','févr.','mars','avr.','mai','juin','juil.','août','sept.','oct.','nov.','déc.'],
        'nl' => ['jan.','feb.','mrt.','apr.','mei','jun.','jul.','aug.','sep.','okt.','nov.','dec.'],
        'it' => ['gen.','feb.','mar.','apr.','mag.','giu.','lug.','ago.','set.','ott.','nov.','dic.'],
        'tr' => ['Oca','Şub','Mar','Nis','May','Haz','Tem','Ağu','Eyl','Eki','Kas','Ara'],
    ];
    $set = $months[$currentLang] ?? $months['de'];
    return (int) date('j', $ts) . '. ' . $set[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
};
// Recent coverage, pulled from the same entries the Press page uses. Nothing
// renders when the list is empty, so the homepage never shows a hollow
// section while the press cooperation is still ramping up.
$homePress = array_slice(array_values(array_filter(
    apex_press_all(true),
    static fn(array $i): bool => apex_press_has_language($i, $currentLang)
)), 0, 3);
?>
<?php if ($homePress): ?>
<section class="press-strip" id="press">
  <div class="press-strip-inner">
    <div class="press-strip-head">
      <h2 data-de="Apex Beauty <b>in den Medien</b>" data-en="Apex Beauty <b>in the media</b>" data-fr="Apex Beauty <b>dans les médias</b>" data-nl="Apex Beauty <b>in de media</b>" data-it="Apex Beauty <b>sui media</b>" data-tr="Basında <b>Apex Beauty</b>">Apex Beauty <b>in den Medien</b></h2>
      <a href="<?= htmlspecialchars(apex_lang_base(), ENT_QUOTES) ?>/press" data-de="Alle Beiträge ansehen" data-en="See all coverage" data-fr="Voir tous les articles" data-nl="Bekijk alle publicaties" data-it="Vedi tutti gli articoli" data-tr="Tüm yayınları görün">Alle Beiträge ansehen</a>
    </div>
    <div class="press-strip-grid">
      <?php foreach ($homePress as $pi): ?>
      <a class="press-chip" href="<?= htmlspecialchars($pi['url'], ENT_QUOTES) ?>" target="_blank" rel="noopener noreferrer nofollow">
        <?php if ($pi['thumb'] !== ''):
          $chipAlt = trim(strip_tags(apex_cms_value($pi['thumbAlt'], $currentLang)));
          if ($chipAlt === '') { $chipAlt = trim(strip_tags(apex_cms_value($pi['title'], $currentLang))); }
        ?>
        <div class="pc-thumb"><img loading="lazy" decoding="async" src="/<?= htmlspecialchars(ltrim($pi['thumb'], '/'), ENT_QUOTES) ?>" alt="<?= htmlspecialchars($chipAlt, ENT_QUOTES) ?>" loading="lazy" width="360" height="225"></div>
        <?php endif; ?>
        <div class="pc-outlet"><?= htmlspecialchars($pi['outlet'] !== '' ? $pi['outlet'] : apex_press_host($pi['url']), ENT_QUOTES) ?></div>
        <div class="pc-title"><?= apex_cms_value($pi['title'], $currentLang) ?></div>
        <div class="pc-date"><?= htmlspecialchars($homePressDate($pi['publishedAt']), ENT_QUOTES) ?></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="faq-section" id="faq">
  <div class="faq-bg"></div>
  <div class="faq-inner">
    <div class="faq-head">
      <svg class="faq-head-icon gi" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gChatQ2" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#38bdf8"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><rect x="2" y="2" width="60" height="60" rx="18" fill="url(#gChatQ2)"/><ellipse cx="22" cy="16" rx="20" ry="12" fill="#fff" opacity="0.22"/><rect x="14" y="16" width="36" height="24" rx="8" fill="#fff" opacity="0.95"/><path d="M22 40l0 8 10-8z" fill="#fff" opacity="0.95"/><text x="32" y="34" font-family="Arial, sans-serif" font-size="18" font-weight="800" fill="#2563eb" text-anchor="middle">?</text></svg>
      <div>
        <div class="faq-kicker" data-ckey="faq.t1"<?= apex_cms_attrs_or($cmsHome['faq']['t1'] ?? null, ['de' => "Fragen &amp; Antworten", 'en' => "Questions &amp; answers", 'fr' => "Questions et réponses", 'nl' => "Vragen & antwoorden", 'it' => "Domande e risposte", 'tr' => "Sorular ve Cevaplar"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t1'] ?? null, ['de' => "Fragen &amp; Antworten", 'en' => "Questions &amp; answers", 'fr' => "Questions et réponses", 'nl' => "Vragen & antwoorden", 'it' => "Domande e risposte", 'tr' => "Sorular ve Cevaplar"], $currentLang) ?></div>
        <h2 data-ckey="faq.heading"<?= apex_cms_attrs_or($cmsHome['faq']['heading'] ?? null, ['de' => "Häufig gestellte Fragen", 'en' => "Frequently asked questions"]) ?>><?= apex_cms_value_or($cmsHome['faq']['heading'] ?? null, ['de' => "Häufig gestellte Fragen", 'en' => "Frequently asked questions"], $currentLang) ?></h2>
        <p data-ckey="faq.t2"<?= apex_cms_attrs_or($cmsHome['faq']['t2'] ?? null, ['de' => "Die Fragen, die potenzielle Patienten am häufigsten davon abhalten, eine Beratung zu buchen, ehrlich beantwortet.", 'en' => "The questions that most often hold prospective patients back from booking a consultation, answered honestly.", 'fr' => "Les questions qui empêchent le plus souvent les futurs patients de réserver une consultation, avec des réponses honnêtes.", 'nl' => "De vragen die potentiële patiënten er het vaakst van weerhouden een consult te boeken, eerlijk beantwoord.", 'it' => "Le domande che più spesso trattengono i potenziali pazienti dal prenotare una consulenza, con risposte oneste.", 'tr' => "Potansiyel hastaları bir danışma rezervasyonu yapmaktan en çok alıkoyan sorular, dürüstçe yanıtlanmıştır."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t2'] ?? null, ['de' => "Die Fragen, die potenzielle Patienten am häufigsten davon abhalten, eine Beratung zu buchen, ehrlich beantwortet.", 'en' => "The questions that most often hold prospective patients back from booking a consultation, answered honestly.", 'fr' => "Les questions qui empêchent le plus souvent les futurs patients de réserver une consultation, avec des réponses honnêtes.", 'nl' => "De vragen die potentiële patiënten er het vaakst van weerhouden een consult te boeken, eerlijk beantwoord.", 'it' => "Le domande che più spesso trattengono i potenziali pazienti dal prenotare una consulenza, con risposte oneste.", 'tr' => "Potansiyel hastaları bir danışma rezervasyonu yapmaktan en çok alıkoyan sorular, dürüstçe yanıtlanmıştır."], $currentLang) ?></p>
        <a class="u-15" href="<?= htmlspecialchars(apex_lang_base(), ENT_QUOTES) ?>/service-hair-transplant" data-ckey="faq.t3"<?= apex_cms_attrs_or($cmsHome['faq']['t3'] ?? null, ['de' => "Mehr über die Haartransplantation erfahren →", 'en' => "Learn more about hair transplantation →", 'fr' => "En savoir plus sur la greffe de cheveux →", 'nl' => "Meer weten over haartransplantatie →", 'it' => "Scopri di più sul trapianto di capelli →", 'tr' => "Saç ekimi hakkında daha fazla bilgi edinin →"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t3'] ?? null, ['de' => "Mehr über die Haartransplantation erfahren →", 'en' => "Learn more about hair transplantation →", 'fr' => "En savoir plus sur la greffe de cheveux →", 'nl' => "Meer weten over haartransplantatie →", 'it' => "Scopri di più sul trapianto di capelli →", 'tr' => "Saç ekimi hakkında daha fazla bilgi edinin →"], $currentLang) ?></a>
      </div>
    </div>

    <div class="hp-faq-list" data-clist="faq.items">
      <div class="hp-faq-item" data-citem>
        <div class="hp-faq-q" data-click="faq"><span data-cfield="question" data-de="Tut eine Haartransplantation weh?" data-en="Does a hair transplant hurt?">Tut eine Haartransplantation weh?</span><span class="plus">+</span></div>
        <div class="hp-faq-a"><p data-cfield="answer" data-de="Der Eingriff erfolgt unter örtlicher Betäubung, die Kopfhaut ist während der Operation vollständig taub. Die meisten Patienten spüren nur leichten Druck, nicht Schmerz. Nachbeschwerden sind meist mild und mit frei verkäuflichen Schmerzmitteln gut zu behandeln." data-en="The procedure is performed under local anaesthesia, so the scalp is fully numb during the operation. Most patients feel only mild pressure, not pain. Post-operative discomfort is usually mild and manageable with standard over-the-counter pain relief.">Der Eingriff erfolgt unter örtlicher Betäubung, die Kopfhaut ist während der Operation vollständig taub. Die meisten Patienten spüren nur leichten Druck, nicht Schmerz. Nachbeschwerden sind meist mild und mit frei verkäuflichen Schmerzmitteln gut zu behandeln.</p></div>
      </div>
      <div class="hp-faq-item">
        <div class="hp-faq-q" data-click="faq"><span data-ckey="faq.t4"<?= apex_cms_attrs_or($cmsHome['faq']['t4'] ?? null, ['de' => "Wird man sehen, dass ich eine Transplantation hatte?", 'en' => "Will anyone be able to tell I've had a transplant?", 'fr' => "Est-ce que cela se verra que j'ai eu une greffe ?", 'nl' => "Zal iemand kunnen zien dat ik een transplantatie heb gehad?", 'it' => "Si vedrà che ho fatto un trapianto?", 'tr' => "Saç ekimi yaptırdığım belli olur mu?"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t4'] ?? null, ['de' => "Wird man sehen, dass ich eine Transplantation hatte?", 'en' => "Will anyone be able to tell I've had a transplant?", 'fr' => "Est-ce que cela se verra que j'ai eu une greffe ?", 'nl' => "Zal iemand kunnen zien dat ik een transplantatie heb gehad?", 'it' => "Si vedrà che ho fatto un trapianto?", 'tr' => "Saç ekimi yaptırdığım belli olur mu?"], $currentLang) ?></span><span class="plus">+</span></div>
        <div class="hp-faq-a"><p data-ckey="faq.t5"<?= apex_cms_attrs_or($cmsHome['faq']['t5'] ?? null, ['de' => "In den ersten 1 bis 2 Wochen können Krusten und Rötungen sichtbar sein. Danach ist die Heilung weitgehend unsichtbar. Ab Monat 4 bis 6 verschmilzt das neue Haar natürlich mit dem vorhandenen, bei einem erfahrenen Chirurgen nicht von echtem Haar zu unterscheiden.", 'en' => "In the first 1 to 2 weeks, visible scabbing and redness may be noticeable. After that, healing is largely invisible. By months 4 to 6, the new hair blends naturally and, with an experienced surgeon, is indistinguishable from native hair.", 'fr' => "Durant les 1 à 2 premières semaines, des croûtes visibles et des rougeurs peuvent apparaître. Ensuite, la cicatrisation devient largement invisible. Entre le 4e et le 6e mois, les nouveaux cheveux se fondent naturellement et, avec un chirurgien expérimenté, deviennent indiscernables des cheveux naturels.", 'nl' => "In de eerste 1 tot 2 weken kunnen zichtbare korstjes en roodheid optreden. Daarna is de genezing grotendeels onzichtbaar. Vanaf maand 4 tot 6 vermengt het nieuwe haar zich natuurlijk en is het, bij een ervaren chirurg, niet te onderscheiden van natuurlijk haar.", 'it' => "Nelle prime 1-2 settimane possono essere visibili croste e arrossamenti. Successivamente, la guarigione diventa in gran parte invisibile. Dal 4° al 6° mese, i nuovi capelli si integrano in modo naturale e, con un chirurgo esperto, risultano indistinguibili dai capelli naturali.", 'tr' => "İlk 1-2 hafta içinde görünür kabuklanma ve kızarıklık olabilir. Bundan sonra iyileşme büyük ölçüde görünmez hale gelir. 4. ile 6. aylar arasında yeni saçlar doğal bir şekilde kaynaşır ve deneyimli bir cerrahla doğal saçtan ayırt edilemez hale gelir."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t5'] ?? null, ['de' => "In den ersten 1 bis 2 Wochen können Krusten und Rötungen sichtbar sein. Danach ist die Heilung weitgehend unsichtbar. Ab Monat 4 bis 6 verschmilzt das neue Haar natürlich mit dem vorhandenen, bei einem erfahrenen Chirurgen nicht von echtem Haar zu unterscheiden.", 'en' => "In the first 1 to 2 weeks, visible scabbing and redness may be noticeable. After that, healing is largely invisible. By months 4 to 6, the new hair blends naturally and, with an experienced surgeon, is indistinguishable from native hair.", 'fr' => "Durant les 1 à 2 premières semaines, des croûtes visibles et des rougeurs peuvent apparaître. Ensuite, la cicatrisation devient largement invisible. Entre le 4e et le 6e mois, les nouveaux cheveux se fondent naturellement et, avec un chirurgien expérimenté, deviennent indiscernables des cheveux naturels.", 'nl' => "In de eerste 1 tot 2 weken kunnen zichtbare korstjes en roodheid optreden. Daarna is de genezing grotendeels onzichtbaar. Vanaf maand 4 tot 6 vermengt het nieuwe haar zich natuurlijk en is het, bij een ervaren chirurg, niet te onderscheiden van natuurlijk haar.", 'it' => "Nelle prime 1-2 settimane possono essere visibili croste e arrossamenti. Successivamente, la guarigione diventa in gran parte invisibile. Dal 4° al 6° mese, i nuovi capelli si integrano in modo naturale e, con un chirurgo esperto, risultano indistinguibili dai capelli naturali.", 'tr' => "İlk 1-2 hafta içinde görünür kabuklanma ve kızarıklık olabilir. Bundan sonra iyileşme büyük ölçüde görünmez hale gelir. 4. ile 6. aylar arasında yeni saçlar doğal bir şekilde kaynaşır ve deneyimli bir cerrahla doğal saçtan ayırt edilemez hale gelir."], $currentLang) ?></p></div>
      </div>
      <div class="hp-faq-item">
        <div class="hp-faq-q" data-click="faq"><span data-ckey="faq.t6"<?= apex_cms_attrs_or($cmsHome['faq']['t6'] ?? null, ['de' => "Wie viele Grafts brauche ich?", 'en' => "How many grafts do I need?", 'fr' => "De combien de greffons ai-je besoin ?", 'nl' => "Hoeveel grafts heb ik nodig?", 'it' => "Di quanti innesti ho bisogno?", 'tr' => "Kaç greft ihtiyacım var?"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t6'] ?? null, ['de' => "Wie viele Grafts brauche ich?", 'en' => "How many grafts do I need?", 'fr' => "De combien de greffons ai-je besoin ?", 'nl' => "Hoeveel grafts heb ik nodig?", 'it' => "Di quanti innesti ho bisogno?", 'tr' => "Kaç greft ihtiyacım var?"], $currentLang) ?></span><span class="plus">+</span></div>
        <div class="hp-faq-a"><p data-ckey="faq.t7"<?= apex_cms_attrs_or($cmsHome['faq']['t7'] ?? null, ['de' => "Das hängt vom Ausmaß des Haarausfalls und der gewünschten Dichte ab. Eine typische Sitzung umfasst 1.500 bis 4.000 Grafts. Grad II bis III benötigt meist 1.500 bis 2.000, Grad V bis VI oft 3.000 bis 4.500. Eine kostenlose Beratung mit Haaranalyse gibt eine präzise Einschätzung.", 'en' => "This depends entirely on the degree of hair loss and desired density. A typical session ranges from 1,500 to 4,000 grafts. Grade II to III usually needs 1,500 to 2,000; grade V to VI often 3,000 to 4,500. A free consultation with scalp analysis gives an accurate estimate.", 'fr' => "Cela dépend entièrement du degré de chute de cheveux et de la densité souhaitée. Une séance typique va de 1 500 à 4 000 greffons. Le stade II à III nécessite généralement 1 500 à 2 000 ; le stade V à VI souvent 3 000 à 4 500. Une consultation gratuite avec analyse du cuir chevelu permet une estimation précise.", 'nl' => "Dit hangt volledig af van de mate van haaruitval en de gewenste dichtheid. Een gemiddelde sessie omvat 1.500 tot 4.000 grafts. Graad II tot III heeft meestal 1.500 tot 2.000 nodig; graad V tot VI vaak 3.000 tot 4.500. Een gratis consult met hoofdhuidanalyse geeft een nauwkeurige schatting.", 'it' => "Dipende interamente dal grado di caduta dei capelli e dalla densità desiderata. Una seduta tipica va da 1.500 a 4.000 innesti. Il grado II-III richiede solitamente 1.500-2.000 innesti; il grado V-VI spesso 3.000-4.500. Un consulto gratuito con analisi del cuoio capelluto fornisce una stima precisa.", 'tr' => "Bu tamamen saç dökülmesinin derecesine ve istenen yoğunluğa bağlıdır. Tipik bir seans 1.500 ile 4.000 greft arasında değişir. Derece II-III genellikle 1.500-2.000 greft gerektirir; derece V-VI ise sıklıkla 3.000-4.500 greft gerektirir. Saç derisi analizi içeren ücretsiz bir danışma, doğru bir tahmin sağlar."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t7'] ?? null, ['de' => "Das hängt vom Ausmaß des Haarausfalls und der gewünschten Dichte ab. Eine typische Sitzung umfasst 1.500 bis 4.000 Grafts. Grad II bis III benötigt meist 1.500 bis 2.000, Grad V bis VI oft 3.000 bis 4.500. Eine kostenlose Beratung mit Haaranalyse gibt eine präzise Einschätzung.", 'en' => "This depends entirely on the degree of hair loss and desired density. A typical session ranges from 1,500 to 4,000 grafts. Grade II to III usually needs 1,500 to 2,000; grade V to VI often 3,000 to 4,500. A free consultation with scalp analysis gives an accurate estimate.", 'fr' => "Cela dépend entièrement du degré de chute de cheveux et de la densité souhaitée. Une séance typique va de 1 500 à 4 000 greffons. Le stade II à III nécessite généralement 1 500 à 2 000 ; le stade V à VI souvent 3 000 à 4 500. Une consultation gratuite avec analyse du cuir chevelu permet une estimation précise.", 'nl' => "Dit hangt volledig af van de mate van haaruitval en de gewenste dichtheid. Een gemiddelde sessie omvat 1.500 tot 4.000 grafts. Graad II tot III heeft meestal 1.500 tot 2.000 nodig; graad V tot VI vaak 3.000 tot 4.500. Een gratis consult met hoofdhuidanalyse geeft een nauwkeurige schatting.", 'it' => "Dipende interamente dal grado di caduta dei capelli e dalla densità desiderata. Una seduta tipica va da 1.500 a 4.000 innesti. Il grado II-III richiede solitamente 1.500-2.000 innesti; il grado V-VI spesso 3.000-4.500. Un consulto gratuito con analisi del cuoio capelluto fornisce una stima precisa.", 'tr' => "Bu tamamen saç dökülmesinin derecesine ve istenen yoğunluğa bağlıdır. Tipik bir seans 1.500 ile 4.000 greft arasında değişir. Derece II-III genellikle 1.500-2.000 greft gerektirir; derece V-VI ise sıklıkla 3.000-4.500 greft gerektirir. Saç derisi analizi içeren ücretsiz bir danışma, doğru bir tahmin sağlar."], $currentLang) ?></p></div>
      </div>
      <div class="hp-faq-item">
        <div class="hp-faq-q" data-click="faq"><span data-ckey="faq.t8"<?= apex_cms_attrs_or($cmsHome['faq']['t8'] ?? null, ['de' => "Ist das Ergebnis dauerhaft?", 'en' => "Is the result permanent?", 'fr' => "Le résultat est-il permanent ?", 'nl' => "Is het resultaat blijvend?", 'it' => "Il risultato è permanente?", 'tr' => "Sonuç kalıcı mı?"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t8'] ?? null, ['de' => "Ist das Ergebnis dauerhaft?", 'en' => "Is the result permanent?", 'fr' => "Le résultat est-il permanent ?", 'nl' => "Is het resultaat blijvend?", 'it' => "Il risultato è permanente?", 'tr' => "Sonuç kalıcı mı?"], $currentLang) ?></span><span class="plus">+</span></div>
        <div class="hp-faq-a"><p data-ckey="faq.t9"<?= apex_cms_attrs_or($cmsHome['faq']['t9'] ?? null, ['de' => "Transplantiertes Haar stammt aus dem DHT-resistenten Spenderbereich und wächst lebenslang weiter. Nicht transplantiertes Haar kann jedoch weiter ausdünnen. Medikamente wie Finasterid oder Minoxidil nach dem Eingriff schützen das verbleibende natürliche Haar.", 'en' => "Transplanted hair is taken from the DHT-resistant donor zone and continues to grow for life. However, existing non-transplanted hair may keep thinning. Medication like finasteride or minoxidil after the procedure helps protect remaining native hair.", 'fr' => "Les cheveux transplantés proviennent de la zone donneuse résistante à la DHT et continuent de pousser à vie. Cependant, les cheveux non transplantés existants peuvent continuer à s'affiner. Des médicaments comme le finastéride ou le minoxidil après l'intervention aident à protéger les cheveux naturels restants.", 'nl' => "Getransplanteerd haar komt uit het DHT-resistente donorgebied en blijft levenslang doorgroeien. Bestaand, niet-getransplanteerd haar kan echter blijven uitdunnen. Medicatie zoals finasteride of minoxidil na de ingreep helpt het resterende natuurlijke haar te beschermen.", 'it' => "I capelli trapiantati provengono dall'area donatrice resistente al DHT e continuano a crescere per tutta la vita. Tuttavia, i capelli esistenti non trapiantati potrebbero continuare a diradarsi. Farmaci come finasteride o minoxidil dopo l'intervento aiutano a proteggere i capelli naturali rimanenti.", 'tr' => "Nakledilen saçlar DHT'ye dirençli donör bölgeden alınır ve ömür boyu büyümeye devam eder. Ancak nakledilmemiş mevcut saçlar seyrelmeye devam edebilir. İşlem sonrası finasterid veya minoksidil gibi ilaçlar, kalan doğal saçların korunmasına yardımcı olur."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t9'] ?? null, ['de' => "Transplantiertes Haar stammt aus dem DHT-resistenten Spenderbereich und wächst lebenslang weiter. Nicht transplantiertes Haar kann jedoch weiter ausdünnen. Medikamente wie Finasterid oder Minoxidil nach dem Eingriff schützen das verbleibende natürliche Haar.", 'en' => "Transplanted hair is taken from the DHT-resistant donor zone and continues to grow for life. However, existing non-transplanted hair may keep thinning. Medication like finasteride or minoxidil after the procedure helps protect remaining native hair.", 'fr' => "Les cheveux transplantés proviennent de la zone donneuse résistante à la DHT et continuent de pousser à vie. Cependant, les cheveux non transplantés existants peuvent continuer à s'affiner. Des médicaments comme le finastéride ou le minoxidil après l'intervention aident à protéger les cheveux naturels restants.", 'nl' => "Getransplanteerd haar komt uit het DHT-resistente donorgebied en blijft levenslang doorgroeien. Bestaand, niet-getransplanteerd haar kan echter blijven uitdunnen. Medicatie zoals finasteride of minoxidil na de ingreep helpt het resterende natuurlijke haar te beschermen.", 'it' => "I capelli trapiantati provengono dall'area donatrice resistente al DHT e continuano a crescere per tutta la vita. Tuttavia, i capelli esistenti non trapiantati potrebbero continuare a diradarsi. Farmaci come finasteride o minoxidil dopo l'intervento aiutano a proteggere i capelli naturali rimanenti.", 'tr' => "Nakledilen saçlar DHT'ye dirençli donör bölgeden alınır ve ömür boyu büyümeye devam eder. Ancak nakledilmemiş mevcut saçlar seyrelmeye devam edebilir. İşlem sonrası finasterid veya minoksidil gibi ilaçlar, kalan doğal saçların korunmasına yardımcı olur."], $currentLang) ?></p></div>
      </div>
      <div class="hp-faq-item">
        <div class="hp-faq-q" data-click="faq"><span data-ckey="faq.t10"<?= apex_cms_attrs_or($cmsHome['faq']['t10'] ?? null, ['de' => "Was passiert, wenn das Ergebnis nicht ausreicht?", 'en' => "What happens if I don't get enough results?", 'fr' => "Que se passe-t-il si le résultat n'est pas suffisant ?", 'nl' => "Wat gebeurt er als het resultaat onvoldoende is?", 'it' => "Cosa succede se il risultato non è sufficiente?", 'tr' => "Yeterli sonuç alamazsam ne olur?"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t10'] ?? null, ['de' => "Was passiert, wenn das Ergebnis nicht ausreicht?", 'en' => "What happens if I don't get enough results?", 'fr' => "Que se passe-t-il si le résultat n'est pas suffisant ?", 'nl' => "Wat gebeurt er als het resultaat onvoldoende is?", 'it' => "Cosa succede se il risultato non è sufficiente?", 'tr' => "Yeterli sonuç alamazsam ne olur?"], $currentLang) ?></span><span class="plus">+</span></div>
        <div class="hp-faq-a"><p data-ckey="faq.t11"<?= apex_cms_attrs_or($cmsHome['faq']['t11'] ?? null, ['de' => "Die Graft-Überlebensrate liegt bei seriösen Kliniken bei 90 bis 95%. Bleibt das Ergebnis nach 12 bis 18 Monaten unter den Erwartungen, kann eine Folgesitzung besprochen werden. Apex Beauty bietet eine Kontrolluntersuchung nach 12 Monaten an.", 'en' => "Graft survival rates at reputable clinics are generally 90 to 95%. If the result is below expectations after 12 to 18 months, a follow-up session can be discussed. Apex Beauty offers a 12-month follow-up consultation to assess the outcome.", 'fr' => "Les taux de survie des greffons dans les cliniques réputées sont généralement de 90 à 95 %. Si le résultat est inférieur aux attentes après 12 à 18 mois, une séance de suivi peut être envisagée. Apex Beauty propose une consultation de suivi à 12 mois pour évaluer le résultat.", 'nl' => "De overlevingspercentages van grafts bij gerenommeerde klinieken liggen doorgaans tussen 90 en 95%. Als het resultaat na 12 tot 18 maanden onder de verwachtingen blijft, kan een vervolgsessie worden besproken. Apex Beauty biedt een vervolgconsult na 12 maanden om het resultaat te beoordelen.", 'it' => "I tassi di sopravvivenza degli innesti nelle cliniche affidabili sono generalmente del 90-95%. Se il risultato è inferiore alle aspettative dopo 12-18 mesi, si può discutere di una seduta di follow-up. Apex Beauty offre una consulenza di controllo a 12 mesi per valutare l'esito.", 'tr' => "Saygın kliniklerde greft sağkalım oranları genellikle %90 ila %95 arasındadır. Sonuç 12-18 ay sonra beklentilerin altındaysa, bir takip seansı değerlendirilebilir. Apex Beauty, sonucu değerlendirmek için 12 aylık bir takip danışmanlığı sunar."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t11'] ?? null, ['de' => "Die Graft-Überlebensrate liegt bei seriösen Kliniken bei 90 bis 95%. Bleibt das Ergebnis nach 12 bis 18 Monaten unter den Erwartungen, kann eine Folgesitzung besprochen werden. Apex Beauty bietet eine Kontrolluntersuchung nach 12 Monaten an.", 'en' => "Graft survival rates at reputable clinics are generally 90 to 95%. If the result is below expectations after 12 to 18 months, a follow-up session can be discussed. Apex Beauty offers a 12-month follow-up consultation to assess the outcome.", 'fr' => "Les taux de survie des greffons dans les cliniques réputées sont généralement de 90 à 95 %. Si le résultat est inférieur aux attentes après 12 à 18 mois, une séance de suivi peut être envisagée. Apex Beauty propose une consultation de suivi à 12 mois pour évaluer le résultat.", 'nl' => "De overlevingspercentages van grafts bij gerenommeerde klinieken liggen doorgaans tussen 90 en 95%. Als het resultaat na 12 tot 18 maanden onder de verwachtingen blijft, kan een vervolgsessie worden besproken. Apex Beauty biedt een vervolgconsult na 12 maanden om het resultaat te beoordelen.", 'it' => "I tassi di sopravvivenza degli innesti nelle cliniche affidabili sono generalmente del 90-95%. Se il risultato è inferiore alle aspettative dopo 12-18 mesi, si può discutere di una seduta di follow-up. Apex Beauty offre una consulenza di controllo a 12 mesi per valutare l'esito.", 'tr' => "Saygın kliniklerde greft sağkalım oranları genellikle %90 ila %95 arasındadır. Sonuç 12-18 ay sonra beklentilerin altındaysa, bir takip seansı değerlendirilebilir. Apex Beauty, sonucu değerlendirmek için 12 aylık bir takip danışmanlığı sunar."], $currentLang) ?></p></div>
      </div>
      <div class="hp-faq-item">
        <div class="hp-faq-q" data-click="faq"><span data-ckey="faq.t12"<?= apex_cms_attrs_or($cmsHome['faq']['t12'] ?? null, ['de' => "Können Frauen eine Haartransplantation bekommen?", 'en' => "Can women have hair transplants?", 'fr' => "Les femmes peuvent-elles avoir une greffe de cheveux ?", 'nl' => "Kunnen vrouwen een haartransplantatie ondergaan?", 'it' => "Le donne possono sottoporsi a trapianto di capelli?", 'tr' => "Kadınlar saç ekimi yaptırabilir mi?"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t12'] ?? null, ['de' => "Können Frauen eine Haartransplantation bekommen?", 'en' => "Can women have hair transplants?", 'fr' => "Les femmes peuvent-elles avoir une greffe de cheveux ?", 'nl' => "Kunnen vrouwen een haartransplantatie ondergaan?", 'it' => "Le donne possono sottoporsi a trapianto di capelli?", 'tr' => "Kadınlar saç ekimi yaptırabilir mi?"], $currentLang) ?></span><span class="plus">+</span></div>
        <div class="hp-faq-a"><p data-ckey="faq.t13"<?= apex_cms_attrs_or($cmsHome['faq']['t13'] ?? null, ['de' => "Ja. Frauen mit androgenetischer Alopezie können geeignete Kandidatinnen sein. Bei diffusem Haarausfall über die gesamte Kopfhaut, einschließlich des Spenderbereichs, reicht die stabile Spenderdichte jedoch oft nicht aus. Eine fachärztliche Beurteilung ist essenziell.", 'en' => "Yes. Women with androgenetic alopecia can be suitable candidates. However, women with diffuse hair loss across the entire scalp, including the donor area, may not have sufficient stable donor hair. A specialist assessment is essential.", 'fr' => "Oui. Les femmes atteintes d'alopécie androgénétique peuvent être de bonnes candidates. Cependant, les femmes présentant une chute de cheveux diffuse sur l'ensemble du cuir chevelu, y compris la zone donneuse, peuvent ne pas disposer d'assez de cheveux donneurs stables. Une évaluation par un spécialiste est essentielle.", 'nl' => "Ja. Vrouwen met androgenetische alopecia kunnen geschikte kandidaten zijn. Vrouwen met diffuse haaruitval over de hele hoofdhuid, inclusief het donorgebied, hebben echter mogelijk onvoldoende stabiel donorhaar. Een beoordeling door een specialist is essentieel.", 'it' => "Sì. Le donne con alopecia androgenetica possono essere candidate idonee. Tuttavia, le donne con caduta diffusa dei capelli su tutto il cuoio capelluto, inclusa l'area donatrice, potrebbero non avere capelli donatori stabili a sufficienza. Una valutazione specialistica è essenziale.", 'tr' => "Evet. Androgenetik alopesisi olan kadınlar uygun aday olabilir. Ancak donör bölge dahil tüm saç derisinde yaygın saç dökülmesi yaşayan kadınlarda yeterli kararlı donör saç bulunmayabilir. Uzman değerlendirmesi şarttır."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t13'] ?? null, ['de' => "Ja. Frauen mit androgenetischer Alopezie können geeignete Kandidatinnen sein. Bei diffusem Haarausfall über die gesamte Kopfhaut, einschließlich des Spenderbereichs, reicht die stabile Spenderdichte jedoch oft nicht aus. Eine fachärztliche Beurteilung ist essenziell.", 'en' => "Yes. Women with androgenetic alopecia can be suitable candidates. However, women with diffuse hair loss across the entire scalp, including the donor area, may not have sufficient stable donor hair. A specialist assessment is essential.", 'fr' => "Oui. Les femmes atteintes d'alopécie androgénétique peuvent être de bonnes candidates. Cependant, les femmes présentant une chute de cheveux diffuse sur l'ensemble du cuir chevelu, y compris la zone donneuse, peuvent ne pas disposer d'assez de cheveux donneurs stables. Une évaluation par un spécialiste est essentielle.", 'nl' => "Ja. Vrouwen met androgenetische alopecia kunnen geschikte kandidaten zijn. Vrouwen met diffuse haaruitval over de hele hoofdhuid, inclusief het donorgebied, hebben echter mogelijk onvoldoende stabiel donorhaar. Een beoordeling door een specialist is essentieel.", 'it' => "Sì. Le donne con alopecia androgenetica possono essere candidate idonee. Tuttavia, le donne con caduta diffusa dei capelli su tutto il cuoio capelluto, inclusa l'area donatrice, potrebbero non avere capelli donatori stabili a sufficienza. Una valutazione specialistica è essenziale.", 'tr' => "Evet. Androgenetik alopesisi olan kadınlar uygun aday olabilir. Ancak donör bölge dahil tüm saç derisinde yaygın saç dökülmesi yaşayan kadınlarda yeterli kararlı donör saç bulunmayabilir. Uzman değerlendirmesi şarttır."], $currentLang) ?></p></div>
      </div>
      <div class="hp-faq-item">
        <div class="hp-faq-q" data-click="faq"><span data-ckey="faq.t14"<?= apex_cms_attrs_or($cmsHome['faq']['t14'] ?? null, ['de' => "Wie läuft die Anreise nach Istanbul ab?", 'en' => "How do I travel to Istanbul for the procedure?", 'fr' => "Comment se déroule le voyage à Istanbul pour l'intervention ?", 'nl' => "Hoe verloopt de reis naar Istanboel voor de ingreep?", 'it' => "Come funziona il viaggio a Istanbul per l'intervento?", 'tr' => "İşlem için İstanbul'a seyahat nasıl gerçekleşir?"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t14'] ?? null, ['de' => "Wie läuft die Anreise nach Istanbul ab?", 'en' => "How do I travel to Istanbul for the procedure?", 'fr' => "Comment se déroule le voyage à Istanbul pour l'intervention ?", 'nl' => "Hoe verloopt de reis naar Istanboel voor de ingreep?", 'it' => "Come funziona il viaggio a Istanbul per l'intervento?", 'tr' => "İşlem için İstanbul'a seyahat nasıl gerçekleşir?"], $currentLang) ?></span><span class="plus">+</span></div>
        <div class="hp-faq-a"><p data-ckey="faq.t15"<?= apex_cms_attrs_or($cmsHome['faq']['t15'] ?? null, ['de' => "Apex Beauty organisiert die gesamte Logistik für Patienten aus Österreich, Deutschland und der Schweiz. Der Eingriff dauert einen Tag. Die meisten Patienten fliegen am Vortag ein, ruhen sich eine Nacht aus und fliegen innerhalb von 48 Stunden zurück. Folgetermine können per Videoanruf stattfinden.", 'en' => "Apex Beauty coordinates all logistics for patients from Austria, Germany, and Switzerland. The procedure takes one day. Most patients fly in the day before, rest one night, and fly home within 48 hours. Follow-up appointments can be conducted remotely via video call.", 'fr' => "Apex Beauty coordonne toute la logistique pour les patients venant d'Autriche, d'Allemagne et de Suisse. L'intervention dure une journée. La plupart des patients arrivent la veille, se reposent une nuit et rentrent chez eux dans les 48 heures. Les rendez-vous de suivi peuvent se faire à distance par appel vidéo.", 'nl' => "Apex Beauty regelt alle logistiek voor patiënten uit Oostenrijk, Duitsland en Zwitserland. De ingreep duurt één dag. De meeste patiënten vliegen de dag ervoor in, rusten één nacht uit en vliegen binnen 48 uur terug. Vervolgafspraken kunnen op afstand via videogesprek plaatsvinden.", 'it' => "Apex Beauty coordina tutta la logistica per i pazienti provenienti da Austria, Germania e Svizzera. L'intervento dura un giorno. La maggior parte dei pazienti arriva il giorno prima, riposa una notte e rientra entro 48 ore. Gli appuntamenti di follow-up possono svolgersi da remoto tramite videochiamata.", 'tr' => "Apex Beauty, Avusturya, Almanya ve İsviçre'den gelen hastalar için tüm lojistiği koordine eder. İşlem bir gün sürer. Çoğu hasta bir gün önce uçarak gelir, bir gece dinlenir ve 48 saat içinde eve döner. Takip randevuları görüntülü görüşme yoluyla uzaktan yapılabilir."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t15'] ?? null, ['de' => "Apex Beauty organisiert die gesamte Logistik für Patienten aus Österreich, Deutschland und der Schweiz. Der Eingriff dauert einen Tag. Die meisten Patienten fliegen am Vortag ein, ruhen sich eine Nacht aus und fliegen innerhalb von 48 Stunden zurück. Folgetermine können per Videoanruf stattfinden.", 'en' => "Apex Beauty coordinates all logistics for patients from Austria, Germany, and Switzerland. The procedure takes one day. Most patients fly in the day before, rest one night, and fly home within 48 hours. Follow-up appointments can be conducted remotely via video call.", 'fr' => "Apex Beauty coordonne toute la logistique pour les patients venant d'Autriche, d'Allemagne et de Suisse. L'intervention dure une journée. La plupart des patients arrivent la veille, se reposent une nuit et rentrent chez eux dans les 48 heures. Les rendez-vous de suivi peuvent se faire à distance par appel vidéo.", 'nl' => "Apex Beauty regelt alle logistiek voor patiënten uit Oostenrijk, Duitsland en Zwitserland. De ingreep duurt één dag. De meeste patiënten vliegen de dag ervoor in, rusten één nacht uit en vliegen binnen 48 uur terug. Vervolgafspraken kunnen op afstand via videogesprek plaatsvinden.", 'it' => "Apex Beauty coordina tutta la logistica per i pazienti provenienti da Austria, Germania e Svizzera. L'intervento dura un giorno. La maggior parte dei pazienti arriva il giorno prima, riposa una notte e rientra entro 48 ore. Gli appuntamenti di follow-up possono svolgersi da remoto tramite videochiamata.", 'tr' => "Apex Beauty, Avusturya, Almanya ve İsviçre'den gelen hastalar için tüm lojistiği koordine eder. İşlem bir gün sürer. Çoğu hasta bir gün önce uçarak gelir, bir gece dinlenir ve 48 saat içinde eve döner. Takip randevuları görüntülü görüşme yoluyla uzaktan yapılabilir."], $currentLang) ?></p></div>
      </div>
      <div class="hp-faq-item">
        <div class="hp-faq-q" data-click="faq"><span data-ckey="faq.t16"<?= apex_cms_attrs_or($cmsHome['faq']['t16'] ?? null, ['de' => "Was unterscheidet Apex direkt von einem Vermittler?", 'en' => "What's the difference between Apex direct and a broker?", 'fr' => "Quelle est la différence entre Apex en direct et un intermédiaire ?", 'nl' => "Wat is het verschil tussen Apex rechtstreeks en een bemiddelaar?", 'it' => "Qual è la differenza tra Apex diretto e un intermediario?", 'tr' => "Apex direkt ile bir aracı kurum arasındaki fark nedir?"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t16'] ?? null, ['de' => "Was unterscheidet Apex direkt von einem Vermittler?", 'en' => "What's the difference between Apex direct and a broker?", 'fr' => "Quelle est la différence entre Apex en direct et un intermédiaire ?", 'nl' => "Wat is het verschil tussen Apex rechtstreeks en een bemiddelaar?", 'it' => "Qual è la differenza tra Apex diretto e un intermediario?", 'tr' => "Apex direkt ile bir aracı kurum arasındaki fark nedir?"], $currentLang) ?></span><span class="plus">+</span></div>
        <div class="hp-faq-a"><p data-ckey="faq.t17"<?= apex_cms_attrs_or($cmsHome['faq']['t17'] ?? null, ['de' => "Ein Vermittler koordiniert zwischen Patient und Klinik, ist aber medizinisch nicht involviert. Sie wissen oft nicht im Voraus, welches Team Sie behandelt. Apex Beauty ist eine Direktklinik: das Team, das Sie beraten hat, behandelt Sie auch, in unserer eigenen Einrichtung. Das bedeutet konsistente Qualität und direkte Verantwortung.", 'en' => "A broker coordinates between a patient and a clinic but isn't medically involved. You may not know in advance which team will treat you. Apex Beauty is a direct clinic: the team you consult with is the team that treats you, in our own facility. That means consistent quality and direct accountability.", 'fr' => "Un intermédiaire coordonne entre un patient et une clinique, mais n'est pas médicalement impliqué. Vous ne savez souvent pas à l'avance quelle équipe vous traitera. Apex Beauty est une clinique directe : l'équipe que vous consultez est celle qui vous traite, dans notre propre établissement. Cela garantit une qualité constante et une responsabilité directe.", 'nl' => "Een bemiddelaar coördineert tussen een patiënt en een kliniek, maar is medisch niet betrokken. U weet vaak niet vooraf welk team u zal behandelen. Apex Beauty is een directe kliniek: het team waarmee u een consult heeft, is ook het team dat u behandelt, in onze eigen faciliteit. Dat betekent consistente kwaliteit en directe verantwoordelijkheid.", 'it' => "Un intermediario coordina tra il paziente e una clinica, ma non è coinvolto dal punto di vista medico. Spesso non si sa in anticipo quale team ti curerà. Apex Beauty è una clinica diretta: il team con cui ti consulti è lo stesso che ti tratta, nella nostra struttura. Questo garantisce qualità costante e responsabilità diretta.", 'tr' => "Bir aracı, hasta ile klinik arasında koordinasyon sağlar ancak tıbbi olarak sürece dahil değildir. Sizi hangi ekibin tedavi edeceğini önceden bilemeyebilirsiniz. Apex Beauty ise direkt bir klinik: danıştığınız ekip, kendi tesisimizde sizi tedavi eden ekiptir. Bu da tutarlı kalite ve doğrudan sorumluluk anlamına gelir."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t17'] ?? null, ['de' => "Ein Vermittler koordiniert zwischen Patient und Klinik, ist aber medizinisch nicht involviert. Sie wissen oft nicht im Voraus, welches Team Sie behandelt. Apex Beauty ist eine Direktklinik: das Team, das Sie beraten hat, behandelt Sie auch, in unserer eigenen Einrichtung. Das bedeutet konsistente Qualität und direkte Verantwortung.", 'en' => "A broker coordinates between a patient and a clinic but isn't medically involved. You may not know in advance which team will treat you. Apex Beauty is a direct clinic: the team you consult with is the team that treats you, in our own facility. That means consistent quality and direct accountability.", 'fr' => "Un intermédiaire coordonne entre un patient et une clinique, mais n'est pas médicalement impliqué. Vous ne savez souvent pas à l'avance quelle équipe vous traitera. Apex Beauty est une clinique directe : l'équipe que vous consultez est celle qui vous traite, dans notre propre établissement. Cela garantit une qualité constante et une responsabilité directe.", 'nl' => "Een bemiddelaar coördineert tussen een patiënt en een kliniek, maar is medisch niet betrokken. U weet vaak niet vooraf welk team u zal behandelen. Apex Beauty is een directe kliniek: het team waarmee u een consult heeft, is ook het team dat u behandelt, in onze eigen faciliteit. Dat betekent consistente kwaliteit en directe verantwoordelijkheid.", 'it' => "Un intermediario coordina tra il paziente e una clinica, ma non è coinvolto dal punto di vista medico. Spesso non si sa in anticipo quale team ti curerà. Apex Beauty è una clinica diretta: il team con cui ti consulti è lo stesso che ti tratta, nella nostra struttura. Questo garantisce qualità costante e responsabilità diretta.", 'tr' => "Bir aracı, hasta ile klinik arasında koordinasyon sağlar ancak tıbbi olarak sürece dahil değildir. Sizi hangi ekibin tedavi edeceğini önceden bilemeyebilirsiniz. Apex Beauty ise direkt bir klinik: danıştığınız ekip, kendi tesisimizde sizi tedavi eden ekiptir. Bu da tutarlı kalite ve doğrudan sorumluluk anlamına gelir."], $currentLang) ?></p></div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>

<a class="whatsapp-fab" href="https://wa.me/436641999199" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" data-click="whatsapp">
  <svg viewBox="0 0 32 32" fill="#fff" aria-hidden="true"><path d="M16.004 3C9.373 3 4 8.373 4 15.004c0 2.386.7 4.61 1.902 6.478L4 29l7.72-1.865a11.94 11.94 0 0 0 4.284.788h.001C22.635 27.923 28 22.55 28 15.918 28 9.287 22.635 3 16.004 3zm0 21.9h-.001a9.9 9.9 0 0 1-5.05-1.383l-.362-.215-4.583 1.107 1.128-4.47-.236-.376a9.86 9.86 0 0 1-1.516-5.263c0-5.468 4.45-9.917 9.923-9.917 2.65 0 5.14 1.033 7.014 2.909a9.85 9.85 0 0 1 2.905 7.019c0 5.468-4.45 9.589-9.222 9.589z"/><path d="M21.62 18.164c-.297-.148-1.758-.868-2.03-.967-.273-.099-.471-.148-.669.149-.198.297-.767.966-.94 1.164-.173.198-.347.223-.644.075-.297-.149-1.254-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.058-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.148-.174.198-.298.297-.496.099-.198.05-.372-.025-.52-.074-.149-.669-1.612-.916-2.208-.242-.58-.487-.502-.669-.511l-.57-.01c-.198 0-.52.074-.792.372-.273.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.148.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.873.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
</a>

<!-- ==================== CONSULTATION MODAL ==================== -->
<div class="consult-overlay" id="consultOverlay">
  <div class="consult-modal" role="dialog" aria-modal="true" aria-labelledby="consultTitle">
    <div class="consult-topbar">
      <button type="button" class="consult-close" data-click="close-consult" aria-label="Close">✕</button>
      <div class="consult-head">
        <div class="clogo">
          <img src="/assets/lotus-transparent.png" alt="Apex Beauty">
          <span>Apex Beauty</span>
        </div>
        <h2 id="consultTitle" data-ckey="faq.t18"<?= apex_cms_attrs_or($cmsHome['faq']['t18'] ?? null, ['de' => "Kostenlose Beratung", 'en' => "Free Consultation", 'fr' => "Consultation gratuite", 'nl' => "Gratis consult", 'it' => "Consulto gratuito", 'tr' => "Ücretsiz Danışma"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t18'] ?? null, ['de' => "Kostenlose Beratung", 'en' => "Free Consultation", 'fr' => "Consultation gratuite", 'nl' => "Gratis consult", 'it' => "Consulto gratuito", 'tr' => "Ücretsiz Danışma"], $currentLang) ?></h2>
        <p data-ckey="faq.t19"<?= apex_cms_attrs_or($cmsHome['faq']['t19'] ?? null, ['de' => "Füllen Sie das Formular aus, wir melden uns innerhalb von 24 Stunden.", 'en' => "Fill in the form and we'll get back to you within 24 hours.", 'fr' => "Remplissez le formulaire, nous vous répondrons sous 24 heures.", 'nl' => "Vul het formulier in, we nemen binnen 24 uur contact met u op.", 'it' => "Compila il modulo, ti risponderemo entro 24 ore.", 'tr' => "Formu doldurun, 24 saat içinde size dönüş yapalım."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t19'] ?? null, ['de' => "Füllen Sie das Formular aus, wir melden uns innerhalb von 24 Stunden.", 'en' => "Fill in the form and we'll get back to you within 24 hours.", 'fr' => "Remplissez le formulaire, nous vous répondrons sous 24 heures.", 'nl' => "Vul het formulier in, we nemen binnen 24 uur contact met u op.", 'it' => "Compila il modulo, ti risponderemo entro 24 ore.", 'tr' => "Formu doldurun, 24 saat içinde size dönüş yapalım."], $currentLang) ?></p>
      </div>
      <div class="consult-steps" id="consultSteps">
        <div class="cstep active" data-step="1"><span class="dot">1</span><span data-ckey="faq.t20"<?= apex_cms_attrs_or($cmsHome['faq']['t20'] ?? null, ['de' => "Info", 'en' => "Info", 'fr' => "Infos", 'nl' => "Info", 'it' => "Info", 'tr' => "Bilgi"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t20'] ?? null, ['de' => "Info", 'en' => "Info", 'fr' => "Infos", 'nl' => "Info", 'it' => "Info", 'tr' => "Bilgi"], $currentLang) ?></span></div>
        <div class="cstep-line"></div>
        <div class="cstep" data-step="2"><span class="dot">2</span><span data-ckey="faq.t21"<?= apex_cms_attrs_or($cmsHome['faq']['t21'] ?? null, ['de' => "Bedarf", 'en' => "Needs", 'fr' => "Besoins", 'nl' => "Behoefte", 'it' => "Esigenze", 'tr' => "İhtiyaçlar"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t21'] ?? null, ['de' => "Bedarf", 'en' => "Needs", 'fr' => "Besoins", 'nl' => "Behoefte", 'it' => "Esigenze", 'tr' => "İhtiyaçlar"], $currentLang) ?></span></div>
        <div class="cstep-line"></div>
        <div class="cstep" data-step="3"><span class="dot">3</span><span data-ckey="faq.t22"<?= apex_cms_attrs_or($cmsHome['faq']['t22'] ?? null, ['de' => "Fotos", 'en' => "Photos", 'fr' => "Photos", 'nl' => "Foto's", 'it' => "Foto", 'tr' => "Fotoğraflar"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t22'] ?? null, ['de' => "Fotos", 'en' => "Photos", 'fr' => "Photos", 'nl' => "Foto's", 'it' => "Foto", 'tr' => "Fotoğraflar"], $currentLang) ?></span></div>
      </div>
    </div>
    <div class="consult-body">

    <!-- STEP 1: Info -->
    <div class="consult-pane active" id="cpane1">
      <div class="pane-title" data-ckey="faq.t23"<?= apex_cms_attrs_or($cmsHome['faq']['t23'] ?? null, ['de' => "Holen Sie sich Ihre kostenlose Haaranalyse", 'en' => "Get Your Free Hair Analysis", 'fr' => "Obtenez votre analyse capillaire gratuite", 'nl' => "Krijg uw gratis haaranalyse", 'it' => "Ottieni la tua analisi gratuita dei capelli", 'tr' => "Ücretsiz Saç Analizinizi Alın"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t23'] ?? null, ['de' => "Holen Sie sich Ihre kostenlose Haaranalyse", 'en' => "Get Your Free Hair Analysis", 'fr' => "Obtenez votre analyse capillaire gratuite", 'nl' => "Krijg uw gratis haaranalyse", 'it' => "Ottieni la tua analisi gratuita dei capelli", 'tr' => "Ücretsiz Saç Analizinizi Alın"], $currentLang) ?></div>
      <div class="pane-sub" data-ckey="faq.t24"<?= apex_cms_attrs_or($cmsHome['faq']['t24'] ?? null, ['de' => "Unser Expertenteam meldet sich innerhalb von 24 Stunden", 'en' => "Our expert team will contact you within 24 hours", 'fr' => "Notre équipe d'experts vous contactera sous 24 heures", 'nl' => "Ons expertteam neemt binnen 24 uur contact met u op", 'it' => "Il nostro team di esperti ti contatterà entro 24 ore", 'tr' => "Uzman ekibimiz 24 saat içinde sizinle iletişime geçecektir"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t24'] ?? null, ['de' => "Unser Expertenteam meldet sich innerhalb von 24 Stunden", 'en' => "Our expert team will contact you within 24 hours", 'fr' => "Notre équipe d'experts vous contactera sous 24 heures", 'nl' => "Ons expertteam neemt binnen 24 uur contact met u op", 'it' => "Il nostro team di esperti ti contatterà entro 24 ore", 'tr' => "Uzman ekibimiz 24 saat içinde sizinle iletişime geçecektir"], $currentLang) ?></div>
      <div class="cfield">
        <label data-ckey="faq.t25"<?= apex_cms_attrs_or($cmsHome['faq']['t25'] ?? null, ['de' => "Vollständiger Name *", 'en' => "Full Name *", 'fr' => "Nom complet *", 'nl' => "Volledige naam *", 'it' => "Nome completo *", 'tr' => "Ad Soyad *"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t25'] ?? null, ['de' => "Vollständiger Name *", 'en' => "Full Name *", 'fr' => "Nom complet *", 'nl' => "Volledige naam *", 'it' => "Nome completo *", 'tr' => "Ad Soyad *"], $currentLang) ?></label>
        <input type="text" id="cfName" data-de-ph="Ihr vollständiger Name" data-en-ph="Your full name" placeholder="Ihr vollständiger Name" data-input="validate1">
      </div>
      <div class="cfield">
        <label data-ckey="faq.t26"<?= apex_cms_attrs_or($cmsHome['faq']['t26'] ?? null, ['de' => "E-Mail *", 'en' => "Email *", 'fr' => "E-mail *", 'nl' => "E-mail *", 'it' => "E-mail *", 'tr' => "E-posta *"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t26'] ?? null, ['de' => "E-Mail *", 'en' => "Email *", 'fr' => "E-mail *", 'nl' => "E-mail *", 'it' => "E-mail *", 'tr' => "E-posta *"], $currentLang) ?></label>
        <input type="email" id="cfEmail" placeholder="email@example.com" data-input="validate1">
      </div>
      <div class="cfield">
        <label data-ckey="faq.t27"<?= apex_cms_attrs_or($cmsHome['faq']['t27'] ?? null, ['de' => "Land *", 'en' => "Country *", 'fr' => "Pays *", 'nl' => "Land *", 'it' => "Paese *", 'tr' => "Ülke *"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t27'] ?? null, ['de' => "Land *", 'en' => "Country *", 'fr' => "Pays *", 'nl' => "Land *", 'it' => "Paese *", 'tr' => "Ülke *"], $currentLang) ?></label>
        <select id="cfCountry" data-change="prefix">
          <option value="AT" data-prefix="+43">🇦🇹 Österreich</option>
          <option value="DE" data-prefix="+49">🇩🇪 Deutschland</option>
          <option value="CH" data-prefix="+41">🇨🇭 Schweiz</option>
          <option value="TR" data-prefix="+90">🇹🇷 Türkei</option>
          <option value="OTHER" data-prefix="+">🌍 Andere / Other</option>
        </select>
      </div>
      <div class="cfield">
        <label data-ckey="faq.t28"<?= apex_cms_attrs_or($cmsHome['faq']['t28'] ?? null, ['de' => "Telefon *", 'en' => "Phone *", 'fr' => "Téléphone *", 'nl' => "Telefoon *", 'it' => "Telefono *", 'tr' => "Telefon *"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t28'] ?? null, ['de' => "Telefon *", 'en' => "Phone *", 'fr' => "Téléphone *", 'nl' => "Telefoon *", 'it' => "Telefono *", 'tr' => "Telefon *"], $currentLang) ?></label>
        <div class="phone-row">
          <div class="prefix" id="cfPrefix">+43</div>
          <input type="tel" id="cfPhone" placeholder="660 123 45 67" data-input="validate1">
        </div>
      </div>
      <div class="consult-nav">
        <button type="button" class="cnext" id="cnext1" disabled data-click="step" data-step="2" data-ckey="faq.t29"<?= apex_cms_attrs_or($cmsHome['faq']['t29'] ?? null, ['de' => "Weiter", 'en' => "Continue", 'fr' => "Continuer", 'nl' => "Doorgaan", 'it' => "Continua", 'tr' => "Devam Et"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t29'] ?? null, ['de' => "Weiter", 'en' => "Continue", 'fr' => "Continuer", 'nl' => "Doorgaan", 'it' => "Continua", 'tr' => "Devam Et"], $currentLang) ?></button>
      </div>
    </div>

    <!-- STEP 2: Needs -->
    <div class="consult-pane" id="cpane2">
      <div class="cfield">
        <label data-ckey="faq.t30"<?= apex_cms_attrs_or($cmsHome['faq']['t30'] ?? null, ['de' => "Ihr Geschlecht *", 'en' => "Your Gender *", 'fr' => "Votre sexe *", 'nl' => "Uw geslacht *", 'it' => "Il tuo genere *", 'tr' => "Cinsiyetiniz *"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t30'] ?? null, ['de' => "Ihr Geschlecht *", 'en' => "Your Gender *", 'fr' => "Votre sexe *", 'nl' => "Uw geslacht *", 'it' => "Il tuo genere *", 'tr' => "Cinsiyetiniz *"], $currentLang) ?></label>
        <div class="opt-grid cols-2" id="genderRow">
          <div class="opt-card radio centered" data-value="male" data-click="pick" data-row="genderRow">
            <span data-ckey="faq.t31"<?= apex_cms_attrs_or($cmsHome['faq']['t31'] ?? null, ['de' => "Männlich", 'en' => "Male", 'fr' => "Homme", 'nl' => "Man", 'it' => "Uomo", 'tr' => "Erkek"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t31'] ?? null, ['de' => "Männlich", 'en' => "Male", 'fr' => "Homme", 'nl' => "Man", 'it' => "Uomo", 'tr' => "Erkek"], $currentLang) ?></span>
          </div>
          <div class="opt-card radio centered" data-value="female" data-click="pick" data-row="genderRow">
            <span data-ckey="faq.t32"<?= apex_cms_attrs_or($cmsHome['faq']['t32'] ?? null, ['de' => "Weiblich", 'en' => "Female", 'fr' => "Femme", 'nl' => "Vrouw", 'it' => "Donna", 'tr' => "Kadın"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t32'] ?? null, ['de' => "Weiblich", 'en' => "Female", 'fr' => "Femme", 'nl' => "Vrouw", 'it' => "Donna", 'tr' => "Kadın"], $currentLang) ?></span>
          </div>
        </div>
      </div>
      <div class="cfield">
        <label data-ckey="faq.t33"<?= apex_cms_attrs_or($cmsHome['faq']['t33'] ?? null, ['de' => "Verfahren, die Sie interessieren *", 'en' => "Procedures You're Interested In *", 'fr' => "Interventions qui vous intéressent *", 'nl' => "Ingrepen waarin u geïnteresseerd bent *", 'it' => "Procedure di tuo interesse *", 'tr' => "İlgilendiğiniz İşlemler *"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t33'] ?? null, ['de' => "Verfahren, die Sie interessieren *", 'en' => "Procedures You're Interested In *", 'fr' => "Interventions qui vous intéressent *", 'nl' => "Ingrepen waarin u geïnteresseerd bent *", 'it' => "Procedure di tuo interesse *", 'tr' => "İlgilendiğiniz İşlemler *"], $currentLang) ?></label>
        <div class="opt-grid cols-1" id="procRow">
          <div class="opt-card" data-value="hair" data-click="chip">
            <span class="mark"></span><span data-ckey="faq.t34"<?= apex_cms_attrs_or($cmsHome['faq']['t34'] ?? null, ['de' => "Haartransplantation", 'en' => "Hair Transplant", 'fr' => "Greffe de cheveux", 'nl' => "Haartransplantatie", 'it' => "Trapianto di capelli", 'tr' => "Saç Ekimi"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t34'] ?? null, ['de' => "Haartransplantation", 'en' => "Hair Transplant", 'fr' => "Greffe de cheveux", 'nl' => "Haartransplantatie", 'it' => "Trapianto di capelli", 'tr' => "Saç Ekimi"], $currentLang) ?></span>
          </div>
          <div class="opt-card" data-value="beard" data-click="chip">
            <span class="mark"></span><span data-ckey="faq.t35"<?= apex_cms_attrs_or($cmsHome['faq']['t35'] ?? null, ['de' => "Barttransplantation", 'en' => "Beard Transplant", 'fr' => "Greffe de barbe", 'nl' => "Baardtransplantatie", 'it' => "Trapianto di barba", 'tr' => "Sakal Ekimi"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t35'] ?? null, ['de' => "Barttransplantation", 'en' => "Beard Transplant", 'fr' => "Greffe de barbe", 'nl' => "Baardtransplantatie", 'it' => "Trapianto di barba", 'tr' => "Sakal Ekimi"], $currentLang) ?></span>
          </div>
          <div class="opt-card" data-value="eyebrow" data-click="chip">
            <span class="mark"></span><span data-ckey="faq.t36"<?= apex_cms_attrs_or($cmsHome['faq']['t36'] ?? null, ['de' => "Augenbrauentransplantation", 'en' => "Eyebrow Transplant", 'fr' => "Greffe de sourcils", 'nl' => "Wenkbrauwtransplantatie", 'it' => "Trapianto di sopracciglia", 'tr' => "Kaş Ekimi"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t36'] ?? null, ['de' => "Augenbrauentransplantation", 'en' => "Eyebrow Transplant", 'fr' => "Greffe de sourcils", 'nl' => "Wenkbrauwtransplantatie", 'it' => "Trapianto di sopracciglia", 'tr' => "Kaş Ekimi"], $currentLang) ?></span>
          </div>
        </div>
        <div class="cgroup-note" data-ckey="faq.t37"<?= apex_cms_attrs_or($cmsHome['faq']['t37'] ?? null, ['de' => "Unterstützende Therapien", 'en' => "Supporting Therapies", 'fr' => "Thérapies complémentaires", 'nl' => "Ondersteunende therapieën", 'it' => "Terapie di supporto", 'tr' => "Destekleyici Tedaviler"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t37'] ?? null, ['de' => "Unterstützende Therapien", 'en' => "Supporting Therapies", 'fr' => "Thérapies complémentaires", 'nl' => "Ondersteunende therapieën", 'it' => "Terapie di supporto", 'tr' => "Destekleyici Tedaviler"], $currentLang) ?></div>
        <div class="opt-grid cols-2" id="therapyRow">
          <div class="opt-card" data-value="prp" data-click="chip">
            <span class="mark"></span><span data-ckey="faq.t38"<?= apex_cms_attrs_or($cmsHome['faq']['t38'] ?? null, ['de' => "PRP-Therapie", 'en' => "PRP Therapy", 'fr' => "Thérapie PRP", 'nl' => "PRP-therapie", 'it' => "Terapia PRP", 'tr' => "PRP Tedavisi"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t38'] ?? null, ['de' => "PRP-Therapie", 'en' => "PRP Therapy", 'fr' => "Thérapie PRP", 'nl' => "PRP-therapie", 'it' => "Terapia PRP", 'tr' => "PRP Tedavisi"], $currentLang) ?></span>
          </div>
          <div class="opt-card" data-value="stemcell" data-click="chip">
            <span class="mark"></span><span data-ckey="faq.t39"<?= apex_cms_attrs_or($cmsHome['faq']['t39'] ?? null, ['de' => "Stammzelltherapie", 'en' => "Stem Cell Therapy", 'fr' => "Thérapie par cellules souches", 'nl' => "Stamceltherapie", 'it' => "Terapia con cellule staminali", 'tr' => "Kök Hücre Tedavisi"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t39'] ?? null, ['de' => "Stammzelltherapie", 'en' => "Stem Cell Therapy", 'fr' => "Thérapie par cellules souches", 'nl' => "Stamceltherapie", 'it' => "Terapia con cellule staminali", 'tr' => "Kök Hücre Tedavisi"], $currentLang) ?></span>
          </div>
          <div class="opt-card" data-value="exosome" data-click="chip">
            <span class="mark"></span><span data-ckey="faq.t40"<?= apex_cms_attrs_or($cmsHome['faq']['t40'] ?? null, ['de' => "Exosom-Therapie", 'en' => "Exosome Therapy", 'fr' => "Thérapie par exosomes", 'nl' => "Exosoomtherapie", 'it' => "Terapia con esosomi", 'tr' => "Ekzozom Tedavisi"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t40'] ?? null, ['de' => "Exosom-Therapie", 'en' => "Exosome Therapy", 'fr' => "Thérapie par exosomes", 'nl' => "Exosoomtherapie", 'it' => "Terapia con esosomi", 'tr' => "Ekzozom Tedavisi"], $currentLang) ?></span>
          </div>
          <div class="opt-card" data-value="hbot" data-click="chip">
            <span class="mark"></span><span data-ckey="faq.t41"<?= apex_cms_attrs_or($cmsHome['faq']['t41'] ?? null, ['de' => "Hyperbarer Sauerstoff", 'en' => "Hyperbaric Oxygen", 'fr' => "Oxygénothérapie hyperbare", 'nl' => "Hyperbare zuurstoftherapie", 'it' => "Ossigenoterapia iperbarica", 'tr' => "Hiperbarik Oksijen"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t41'] ?? null, ['de' => "Hyperbarer Sauerstoff", 'en' => "Hyperbaric Oxygen", 'fr' => "Oxygénothérapie hyperbare", 'nl' => "Hyperbare zuurstoftherapie", 'it' => "Ossigenoterapia iperbarica", 'tr' => "Hiperbarik Oksijen"], $currentLang) ?></span>
          </div>
        </div>
      </div>
      <div class="cfield">
        <label data-ckey="faq.t42"<?= apex_cms_attrs_or($cmsHome['faq']['t42'] ?? null, ['de' => "Wann planen Sie den Eingriff?", 'en' => "When Are You Planning the Procedure?", 'fr' => "Quand prévoyez-vous l'intervention ?", 'nl' => "Wanneer plant u de ingreep?", 'it' => "Quando prevedi l'intervento?", 'tr' => "İşlemi Ne Zaman Planlıyorsunuz?"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t42'] ?? null, ['de' => "Wann planen Sie den Eingriff?", 'en' => "When Are You Planning the Procedure?", 'fr' => "Quand prévoyez-vous l'intervention ?", 'nl' => "Wanneer plant u de ingreep?", 'it' => "Quando prevedi l'intervento?", 'tr' => "İşlemi Ne Zaman Planlıyorsunuz?"], $currentLang) ?></label>
        <div class="opt-grid cols-3" id="timingRow">
          <div class="opt-card radio centered" data-value="this-month" data-click="pick" data-row="timingRow"><span data-ckey="faq.t43"<?= apex_cms_attrs_or($cmsHome['faq']['t43'] ?? null, ['de' => "Diesen Monat", 'en' => "This month", 'fr' => "Ce mois-ci", 'nl' => "Deze maand", 'it' => "Questo mese", 'tr' => "Bu Ay"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t43'] ?? null, ['de' => "Diesen Monat", 'en' => "This month", 'fr' => "Ce mois-ci", 'nl' => "Deze maand", 'it' => "Questo mese", 'tr' => "Bu Ay"], $currentLang) ?></span></div>
          <div class="opt-card radio centered" data-value="1-3" data-click="pick" data-row="timingRow"><span data-ckey="faq.t44"<?= apex_cms_attrs_or($cmsHome['faq']['t44'] ?? null, ['de' => "In 1–3 Monaten", 'en' => "In 1–3 months", 'fr' => "Dans 1 à 3 mois", 'nl' => "Over 1–3 maanden", 'it' => "Tra 1 e 3 mesi", 'tr' => "1-3 Ay İçinde"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t44'] ?? null, ['de' => "In 1–3 Monaten", 'en' => "In 1–3 months", 'fr' => "Dans 1 à 3 mois", 'nl' => "Over 1–3 maanden", 'it' => "Tra 1 e 3 mesi", 'tr' => "1-3 Ay İçinde"], $currentLang) ?></span></div>
          <div class="opt-card radio centered" data-value="3-6" data-click="pick" data-row="timingRow"><span data-ckey="faq.t45"<?= apex_cms_attrs_or($cmsHome['faq']['t45'] ?? null, ['de' => "In 3–6 Monaten", 'en' => "In 3–6 months", 'fr' => "Dans 3 à 6 mois", 'nl' => "Over 3–6 maanden", 'it' => "Tra 3 e 6 mesi", 'tr' => "3-6 Ay İçinde"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t45'] ?? null, ['de' => "In 3–6 Monaten", 'en' => "In 3–6 months", 'fr' => "Dans 3 à 6 mois", 'nl' => "Over 3–6 maanden", 'it' => "Tra 3 e 6 mesi", 'tr' => "3-6 Ay İçinde"], $currentLang) ?></span></div>
          <div class="opt-card radio centered" data-value="6plus" data-click="pick" data-row="timingRow"><span data-ckey="faq.t46"<?= apex_cms_attrs_or($cmsHome['faq']['t46'] ?? null, ['de' => "In 6+ Monaten", 'en' => "In 6+ months", 'fr' => "Dans 6+ mois", 'nl' => "Over 6+ maanden", 'it' => "Tra 6+ mesi", 'tr' => "6+ Ay İçinde"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t46'] ?? null, ['de' => "In 6+ Monaten", 'en' => "In 6+ months", 'fr' => "Dans 6+ mois", 'nl' => "Over 6+ maanden", 'it' => "Tra 6+ mesi", 'tr' => "6+ Ay İçinde"], $currentLang) ?></span></div>
          <div class="opt-card radio centered u-02" data-value="research" data-click="pick" data-row="timingRow"><span data-ckey="faq.t47"<?= apex_cms_attrs_or($cmsHome['faq']['t47'] ?? null, ['de' => "Nur recherchieren", 'en' => "Just researching", 'fr' => "Je me renseigne seulement", 'nl' => "Alleen aan het oriënteren", 'it' => "Sto solo informandomi", 'tr' => "Sadece Araştırıyorum"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t47'] ?? null, ['de' => "Nur recherchieren", 'en' => "Just researching", 'fr' => "Je me renseigne seulement", 'nl' => "Alleen aan het oriënteren", 'it' => "Sto solo informandomi", 'tr' => "Sadece Araştırıyorum"], $currentLang) ?></span></div>
        </div>
      </div>
      <div class="cfield">
        <label data-ckey="faq.t48"<?= apex_cms_attrs_or($cmsHome['faq']['t48'] ?? null, ['de' => "Zusätzliche Notizen (optional)", 'en' => "Additional Notes (Optional)", 'fr' => "Remarques supplémentaires (facultatif)", 'nl' => "Aanvullende opmerkingen (optioneel)", 'it' => "Note aggiuntive (facoltativo)", 'tr' => "Ek Notlar (İsteğe Bağlı)"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t48'] ?? null, ['de' => "Zusätzliche Notizen (optional)", 'en' => "Additional Notes (Optional)", 'fr' => "Remarques supplémentaires (facultatif)", 'nl' => "Aanvullende opmerkingen (optioneel)", 'it' => "Note aggiuntive (facoltativo)", 'tr' => "Ek Notlar (İsteğe Bağlı)"], $currentLang) ?></label>
        <textarea id="cfNotes" data-de-ph="Ihre Ziele oder Fragen..." data-en-ph="Your goals or questions..." placeholder="Ihre Ziele oder Fragen..."></textarea>
      </div>
      <div class="consult-nav">
        <button type="button" class="cback" data-click="step" data-step="1" data-ckey="faq.t49"<?= apex_cms_attrs_or($cmsHome['faq']['t49'] ?? null, ['de' => "Zurück", 'en' => "Back", 'fr' => "Retour", 'nl' => "Terug", 'it' => "Indietro", 'tr' => "Geri"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t49'] ?? null, ['de' => "Zurück", 'en' => "Back", 'fr' => "Retour", 'nl' => "Terug", 'it' => "Indietro", 'tr' => "Geri"], $currentLang) ?></button>
        <button type="button" class="cnext" id="cnext2" disabled data-click="step" data-step="3" data-ckey="faq.t50"<?= apex_cms_attrs_or($cmsHome['faq']['t50'] ?? null, ['de' => "Weiter", 'en' => "Continue", 'fr' => "Continuer", 'nl' => "Doorgaan", 'it' => "Continua", 'tr' => "Devam Et"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t50'] ?? null, ['de' => "Weiter", 'en' => "Continue", 'fr' => "Continuer", 'nl' => "Doorgaan", 'it' => "Continua", 'tr' => "Devam Et"], $currentLang) ?></button>
      </div>
    </div>

    <!-- STEP 3: Photos -->
    <div class="consult-pane" id="cpane3">
      <div class="photo-note" data-ckey="faq.t51"<?= apex_cms_attrs_or($cmsHome['faq']['t51'] ?? null, ['de' => "📸 Fotos sind optional. Unsere Experten kontaktieren Sie in jedem Fall.", 'en' => "📸 Photos are optional. Our experts will contact you either way.", 'fr' => "📸 Les photos sont facultatives. Nos experts vous contacteront dans tous les cas.", 'nl' => "📸 Foto's zijn optioneel. Onze experts nemen sowieso contact met u op.", 'it' => "📸 Le foto sono facoltative. I nostri esperti ti contatteranno comunque.", 'tr' => "📸 Fotoğraflar isteğe bağlıdır. Uzmanlarımız her durumda sizinle iletişime geçecektir."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t51'] ?? null, ['de' => "📸 Fotos sind optional. Unsere Experten kontaktieren Sie in jedem Fall.", 'en' => "📸 Photos are optional. Our experts will contact you either way.", 'fr' => "📸 Les photos sont facultatives. Nos experts vous contacteront dans tous les cas.", 'nl' => "📸 Foto's zijn optioneel. Onze experts nemen sowieso contact met u op.", 'it' => "📸 Le foto sono facoltative. I nostri esperti ti contatteranno comunque.", 'tr' => "📸 Fotoğraflar isteğe bağlıdır. Uzmanlarımız her durumda sizinle iletişime geçecektir."], $currentLang) ?></div>
      <div class="photo-grid">
        <div class="photo-slot" id="slot-front">
          <span class="opt-badge"><svg viewBox="0 0 30 30" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gPhFront" x1="0" y1="0" x2="30" y2="30" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#7dd3fc"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><rect width="30" height="30" rx="9" fill="url(#gPhFront)"/><ellipse cx="10" cy="8" rx="9" ry="5" fill="#fff" opacity="0.18"/><circle cx="15" cy="14" r="7" fill="none" stroke="#fff" stroke-width="2"/><circle cx="12.5" cy="12.5" r="1.1" fill="#fff"/><circle cx="17.5" cy="12.5" r="1.1" fill="#fff"/><path d="M12 17c1 1.2 2 1.6 3 1.6s2-0.4 3-1.6" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/></svg></span>
          <b data-ckey="faq.t52"<?= apex_cms_attrs_or($cmsHome['faq']['t52'] ?? null, ['de' => "Vorne", 'en' => "Front", 'fr' => "Face avant", 'nl' => "Voorkant", 'it' => "Fronte", 'tr' => "Ön"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t52'] ?? null, ['de' => "Vorne", 'en' => "Front", 'fr' => "Face avant", 'nl' => "Voorkant", 'it' => "Fronte", 'tr' => "Ön"], $currentLang) ?></b>
          <span data-ckey="faq.t53"<?= apex_cms_attrs_or($cmsHome['faq']['t53'] ?? null, ['de' => "Gesicht sichtbar", 'en' => "Face visible", 'fr' => "Visage visible", 'nl' => "Gezicht zichtbaar", 'it' => "Volto visibile", 'tr' => "Yüz Görünür"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t53'] ?? null, ['de' => "Gesicht sichtbar", 'en' => "Face visible", 'fr' => "Visage visible", 'nl' => "Gezicht zichtbaar", 'it' => "Volto visibile", 'tr' => "Yüz Görünür"], $currentLang) ?></span>
          <input type="file" accept="image/*" data-change="slot" data-slot="slot-front">
        </div>
        <div class="photo-slot" id="slot-top">
          <span class="opt-badge"><svg viewBox="0 0 30 30" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gPhTop" x1="0" y1="0" x2="30" y2="30" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#60a5fa"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient></defs><rect width="30" height="30" rx="9" fill="url(#gPhTop)"/><ellipse cx="10" cy="8" rx="9" ry="5" fill="#fff" opacity="0.18"/><circle cx="15" cy="20" r="4.5" fill="none" stroke="#fff" stroke-width="2"/><path d="M15 5v8M11 9l4-4 4 4" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
          <b data-ckey="faq.t54"<?= apex_cms_attrs_or($cmsHome['faq']['t54'] ?? null, ['de' => "Oben", 'en' => "Top", 'fr' => "Dessus", 'nl' => "Bovenkant", 'it' => "Sopra", 'tr' => "Üst"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t54'] ?? null, ['de' => "Oben", 'en' => "Top", 'fr' => "Dessus", 'nl' => "Bovenkant", 'it' => "Sopra", 'tr' => "Üst"], $currentLang) ?></b>
          <span data-ckey="faq.t55"<?= apex_cms_attrs_or($cmsHome['faq']['t55'] ?? null, ['de' => "Von oben", 'en' => "From above", 'fr' => "Vue de dessus", 'nl' => "Van bovenaf", 'it' => "Dall'alto", 'tr' => "Yukarıdan"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t55'] ?? null, ['de' => "Von oben", 'en' => "From above", 'fr' => "Vue de dessus", 'nl' => "Van bovenaf", 'it' => "Dall'alto", 'tr' => "Yukarıdan"], $currentLang) ?></span>
          <input type="file" accept="image/*" data-change="slot" data-slot="slot-top">
        </div>
        <div class="photo-slot" id="slot-side">
          <span class="opt-badge"><svg viewBox="0 0 30 30" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gPhSide" x1="0" y1="0" x2="30" y2="30" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#38bdf8"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><rect width="30" height="30" rx="9" fill="url(#gPhSide)"/><ellipse cx="10" cy="8" rx="9" ry="5" fill="#fff" opacity="0.18"/><path d="M11 22c-1-2-1-4 0-6-1-1-1-3 0-4 1-3 4-5 7-5 3 0 4 2 4 4 1 0 2 1 2 2 0 2-1 3-2 3 0 2-1 4-3 5-1 1-1 2 0 3z" fill="#fff" opacity="0.92"/></svg></span>
          <b data-ckey="faq.t56"<?= apex_cms_attrs_or($cmsHome['faq']['t56'] ?? null, ['de' => "Seite", 'en' => "Side", 'fr' => "Profil", 'nl' => "Zijkant", 'it' => "Lato", 'tr' => "Yan"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t56'] ?? null, ['de' => "Seite", 'en' => "Side", 'fr' => "Profil", 'nl' => "Zijkant", 'it' => "Lato", 'tr' => "Yan"], $currentLang) ?></b>
          <span data-ckey="faq.t57"<?= apex_cms_attrs_or($cmsHome['faq']['t57'] ?? null, ['de' => "Profil", 'en' => "Profile", 'fr' => "Profil", 'nl' => "Profiel", 'it' => "Profilo", 'tr' => "Profil"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t57'] ?? null, ['de' => "Profil", 'en' => "Profile", 'fr' => "Profil", 'nl' => "Profiel", 'it' => "Profilo", 'tr' => "Profil"], $currentLang) ?></span>
          <input type="file" accept="image/*" data-change="slot" data-slot="slot-side">
        </div>
        <div class="photo-slot" id="slot-donor">
          <span class="opt-badge"><svg viewBox="0 0 30 30" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="gPhDonor" x1="0" y1="0" x2="30" y2="30" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#7dd3fc"/><stop offset="1" stop-color="#1e40af"/></linearGradient></defs><rect width="30" height="30" rx="9" fill="url(#gPhDonor)"/><ellipse cx="10" cy="8" rx="9" ry="5" fill="#fff" opacity="0.18"/><path d="M20 10a7 7 0 1 0 1.8 6.9" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"/><polyline points="22,7 21.8,11.5 17.5,10.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
          <b data-ckey="faq.t58"<?= apex_cms_attrs_or($cmsHome['faq']['t58'] ?? null, ['de' => "Spender", 'en' => "Donor", 'fr' => "Donneuse", 'nl' => "Donor", 'it' => "Donatrice", 'tr' => "Donör"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t58'] ?? null, ['de' => "Spender", 'en' => "Donor", 'fr' => "Donneuse", 'nl' => "Donor", 'it' => "Donatrice", 'tr' => "Donör"], $currentLang) ?></b>
          <span data-ckey="faq.t59"<?= apex_cms_attrs_or($cmsHome['faq']['t59'] ?? null, ['de' => "Hinterkopf", 'en' => "Back of head", 'fr' => "Arrière de la tête", 'nl' => "Achterhoofd", 'it' => "Retro della testa", 'tr' => "Baş Arkası"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t59'] ?? null, ['de' => "Hinterkopf", 'en' => "Back of head", 'fr' => "Arrière de la tête", 'nl' => "Achterhoofd", 'it' => "Retro della testa", 'tr' => "Baş Arkası"], $currentLang) ?></span>
          <input type="file" accept="image/*" data-change="slot" data-slot="slot-donor">
        </div>
      </div>
      <div class="photo-note"><span id="photoCount">0</span>/4 <span data-ckey="faq.t60"<?= apex_cms_attrs_or($cmsHome['faq']['t60'] ?? null, ['de' => "Fotos hochgeladen", 'en' => "photos uploaded", 'fr' => "photos téléchargées", 'nl' => "foto's geüpload", 'it' => "foto caricate", 'tr' => "fotoğraf yüklendi"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t60'] ?? null, ['de' => "Fotos hochgeladen", 'en' => "photos uploaded", 'fr' => "photos téléchargées", 'nl' => "foto's geüpload", 'it' => "foto caricate", 'tr' => "fotoğraf yüklendi"], $currentLang) ?></span></div>
      <div class="cfield">
        <label data-ckey="faq.t61"<?= apex_cms_attrs_or($cmsHome['faq']['t61'] ?? null, ['de' => "Rabattgutschein (optional)", 'en' => "Discount Coupon (Optional)", 'fr' => "Code de réduction (facultatif)", 'nl' => "Kortingscode (optioneel)", 'it' => "Codice sconto (facoltativo)", 'tr' => "İndirim Kuponu (İsteğe Bağlı)"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t61'] ?? null, ['de' => "Rabattgutschein (optional)", 'en' => "Discount Coupon (Optional)", 'fr' => "Code de réduction (facultatif)", 'nl' => "Kortingscode (optioneel)", 'it' => "Codice sconto (facoltativo)", 'tr' => "İndirim Kuponu (İsteğe Bağlı)"], $currentLang) ?></label>
        <input type="text" id="cfCoupon" placeholder="WELCOME5">
      </div>
      <div class="check-row">
        <input type="checkbox" id="cfPrivacy" data-change="validate3">
        <span data-de="Ich habe die &lt;a href=&quot;<?= apex_lang_base() ?>/privacy&quot; target=&quot;_blank&quot; rel=&quot;noopener noreferrer&quot;&gt;Datenschutzerklärung&lt;/a&gt; gelesen und akzeptiere die Verarbeitung meiner personenbezogenen Daten. *" data-en="I have read the &lt;a href=&quot;<?= apex_lang_base() ?>/privacy&quot; target=&quot;_blank&quot; rel=&quot;noopener noreferrer&quot;&gt;privacy policy&lt;/a&gt; and accept the processing of my personal data. *" data-fr="J'ai lu la &lt;a href=&quot;<?= apex_lang_base() ?>/privacy&quot; target=&quot;_blank&quot; rel=&quot;noopener noreferrer&quot;&gt;politique de confidentialité&lt;/a&gt; et j'accepte le traitement de mes données personnelles. *" data-nl="Ik heb het &lt;a href=&quot;<?= apex_lang_base() ?>/privacy&quot; target=&quot;_blank&quot; rel=&quot;noopener noreferrer&quot;&gt;privacybeleid&lt;/a&gt; gelezen en ga akkoord met de verwerking van mijn persoonsgegevens. *" data-it="Ho letto l'&lt;a href=&quot;<?= apex_lang_base() ?>/privacy&quot; target=&quot;_blank&quot; rel=&quot;noopener noreferrer&quot;&gt;informativa sulla privacy&lt;/a&gt; e accetto il trattamento dei miei dati personali. *" data-tr="&lt;a href=&quot;<?= apex_lang_base() ?>/privacy&quot; target=&quot;_blank&quot; rel=&quot;noopener noreferrer&quot;&gt;Gizlilik politikasını&lt;/a&gt; okudum ve kişisel verilerimin işlenmesini kabul ediyorum. *">Ich habe die <a href="<?= apex_lang_base() ?>/privacy" target="_blank" rel="noopener noreferrer">Datenschutzerklärung</a> gelesen und akzeptiere die Verarbeitung meiner personenbezogenen Daten. *</span>
      </div>
      <div class="check-row">
        <input type="checkbox" id="cfMarketing">
        <span data-ckey="faq.t62"<?= apex_cms_attrs_or($cmsHome['faq']['t62'] ?? null, ['de' => "Ich möchte über Aktionen und Angebote informiert werden.", 'en' => "I'd like to be informed about promotions and offers.", 'fr' => "Je souhaite être informé(e) des promotions et offres.", 'nl' => "Ik wil op de hoogte worden gehouden van acties en aanbiedingen.", 'it' => "Desidero essere informato/a su promozioni e offerte.", 'tr' => "Kampanyalar ve fırsatlar hakkında bilgilendirilmek istiyorum."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t62'] ?? null, ['de' => "Ich möchte über Aktionen und Angebote informiert werden.", 'en' => "I'd like to be informed about promotions and offers.", 'fr' => "Je souhaite être informé(e) des promotions et offres.", 'nl' => "Ik wil op de hoogte worden gehouden van acties en aanbiedingen.", 'it' => "Desidero essere informato/a su promozioni e offerte.", 'tr' => "Kampanyalar ve fırsatlar hakkında bilgilendirilmek istiyorum."], $currentLang) ?></span>
      </div>
      <div class="gdpr-badge" data-ckey="faq.t63"<?= apex_cms_attrs_or($cmsHome['faq']['t63'] ?? null, ['de' => "🇪🇺 DSGVO · Ihre Daten sind geschützt", 'en' => "🇪🇺 GDPR · Your data is protected", 'fr' => "🇪🇺 RGPD · Vos données sont protégées", 'nl' => "🇪🇺 AVG · Uw gegevens zijn beschermd", 'it' => "🇪🇺 GDPR · I tuoi dati sono protetti", 'tr' => "🇪🇺 GDPR · Verileriniz Korunmaktadır"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t63'] ?? null, ['de' => "🇪🇺 DSGVO · Ihre Daten sind geschützt", 'en' => "🇪🇺 GDPR · Your data is protected", 'fr' => "🇪🇺 RGPD · Vos données sont protégées", 'nl' => "🇪🇺 AVG · Uw gegevens zijn beschermd", 'it' => "🇪🇺 GDPR · I tuoi dati sono protetti", 'tr' => "🇪🇺 GDPR · Verileriniz Korunmaktadır"], $currentLang) ?></div>
      <div class="consult-nav">
        <button type="button" class="cback" data-click="step" data-step="2" data-ckey="faq.t64"<?= apex_cms_attrs_or($cmsHome['faq']['t64'] ?? null, ['de' => "Zurück", 'en' => "Back", 'fr' => "Retour", 'nl' => "Terug", 'it' => "Indietro", 'tr' => "Geri"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t64'] ?? null, ['de' => "Zurück", 'en' => "Back", 'fr' => "Retour", 'nl' => "Terug", 'it' => "Indietro", 'tr' => "Geri"], $currentLang) ?></button>
        <button type="button" class="cnext" id="cnext3" disabled data-click="submit-consult" data-ckey="faq.t65"<?= apex_cms_attrs_or($cmsHome['faq']['t65'] ?? null, ['de' => "Absenden", 'en' => "Submit", 'fr' => "Envoyer", 'nl' => "Versturen", 'it' => "Invia", 'tr' => "Gönder"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t65'] ?? null, ['de' => "Absenden", 'en' => "Submit", 'fr' => "Envoyer", 'nl' => "Versturen", 'it' => "Invia", 'tr' => "Gönder"], $currentLang) ?></button>
      </div>
    </div>

    <!-- SUCCESS -->
    <div class="consult-pane" id="cpaneSuccess">
      <div class="consult-success">
        <div class="ok-ring">✓</div>
        <h3 data-ckey="faq.t66"<?= apex_cms_attrs_or($cmsHome['faq']['t66'] ?? null, ['de' => "Vielen Dank!", 'en' => "Thank You!", 'fr' => "Merci !", 'nl' => "Bedankt!", 'it' => "Grazie!", 'tr' => "Teşekkürler!"]) ?>><?= apex_cms_value_or($cmsHome['faq']['t66'] ?? null, ['de' => "Vielen Dank!", 'en' => "Thank You!", 'fr' => "Merci !", 'nl' => "Bedankt!", 'it' => "Grazie!", 'tr' => "Teşekkürler!"], $currentLang) ?></h3>
        <p data-ckey="faq.t67"<?= apex_cms_attrs_or($cmsHome['faq']['t67'] ?? null, ['de' => "Ihre Anfrage ist bei uns eingegangen. Unser Team meldet sich innerhalb von 24 Stunden bei Ihnen.", 'en' => "We've received your request. Our team will get back to you within 24 hours.", 'fr' => "Nous avons bien reçu votre demande. Notre équipe vous recontactera sous 24 heures.", 'nl' => "We hebben uw aanvraag ontvangen. Ons team neemt binnen 24 uur contact met u op.", 'it' => "Abbiamo ricevuto la tua richiesta. Il nostro team ti risponderà entro 24 ore.", 'tr' => "Talebinizi aldık. Ekibimiz 24 saat içinde sizinle iletişime geçecektir."]) ?>><?= apex_cms_value_or($cmsHome['faq']['t67'] ?? null, ['de' => "Ihre Anfrage ist bei uns eingegangen. Unser Team meldet sich innerhalb von 24 Stunden bei Ihnen.", 'en' => "We've received your request. Our team will get back to you within 24 hours.", 'fr' => "Nous avons bien reçu votre demande. Notre équipe vous recontactera sous 24 heures.", 'nl' => "We hebben uw aanvraag ontvangen. Ons team neemt binnen 24 uur contact met u op.", 'it' => "Abbiamo ricevuto la tua richiesta. Il nostro team ti risponderà entro 24 ore.", 'tr' => "Talebinizi aldık. Ekibimiz 24 saat içinde sizinle iletişime geçecektir."], $currentLang) ?></p>
      </div>
    </div>
    </div>
  </div>
</div>

<script nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>">
  // Leads backend (see /backend) — update this when deploying so submissions
  // reach the real API instead of a local dev server.
  var LEADS_API_BASE = '';

  // Reads a cookie by name (used below for Meta's _fbp/_fbc, which the
  // Pixel script itself sets once loaded — see assets/meta-pixel.js).
  function apexReadCookie(name) {
    var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
    return match ? decodeURIComponent(match[1]) : null;
  }

  // Meta Pixel Contact event — fired from the WhatsApp floating button's
  // onclick below. Routed through window.__apexPixel.track() (defined in
  // assets/meta-pixel.js) so it's consent-gated the same way Lead is below.
  function trackWhatsAppContact() {
    window.__apexPixel.track('Contact');
  }

  // Ad landing links go straight to the homepage with a query param that
  // auto-opens the lead form (see openConsult() call near the bottom):
  //   ?open=consult        — full homepage experience in the background
  //                          (hero videos, 3D earth globe)
  //   ?open=consult-light  — lightest possible load: the form opens over a
  //                          plain background and none of the heavy assets
  //                          (71MB+156MB of video, Three.js + earth textures)
  //                          are ever requested at all.
  // Both variants skip the "sound on by default" hero behavior below, since
  // either way the visitor came for the form, not to browse the homepage.
  //
  // The pretty /consult and /en/consult URLs reach this page through an
  // Apache *internal* rewrite, which never changes the address bar — so
  // location.search is empty there and reading only the client-side query
  // string silently missed every one of those landings. PHP does see the
  // rewritten query string, so take the server's value first and fall back
  // to the URL for direct ?open=... links.
  var openParam = <?= json_encode(is_string($_GET['open'] ?? null) ? $_GET['open'] : null, JSON_UNESCAPED_SLASHES) ?>
    || new URLSearchParams(window.location.search).get('open');
  var isLightLanding = openParam === 'consult-light';
  var isAdLanding = isLightLanding || openParam === 'consult';

  function loadRealVideoSource(id) {
    var v = document.getElementById(id);
    if (!v || !v.dataset.src) return;
    if (isLightLanding) return; // leave it src-less: zero network request
    v.src = v.dataset.src;
    v.load();
  }
  loadRealVideoSource('mobileVideo');
  loadRealVideoSource('desktopVideo');
  loadRealVideoSource('serviceVideo');

  function updateNavOffset() {
    var bar = document.getElementById('announceBar');
    var nav = document.querySelector('.nav');
    if (!bar || !nav) return;
    if (bar.classList.contains('is-closed')) {
      nav.style.top = '0px';
    } else {
      nav.style.top = bar.offsetHeight + 'px';
    }
  }
  function closeAnnounceBar() {
    var bar = document.getElementById('announceBar');
    if (!bar) return;
    bar.classList.add('is-closed');
    document.querySelector('.nav').style.top = '0px';
  }
  window.addEventListener('load', updateNavOffset);
  window.addEventListener('resize', updateNavOffset);
  setTimeout(closeAnnounceBar, 60000);
  function initNetworkMap() {
    var mapEl = document.getElementById('networkMap');
    if (!mapEl) return;
    var nodes = mapEl.querySelectorAll('.net-node');
    nodes.forEach(function (node) {
      var id = node.getAttribute('data-id');
      function highlight() {
        if (window.__earthGlobeApi) window.__earthGlobeApi.setHover(id);
        node.classList.add('is-active');
      }
      function clear() {
        if (window.__earthGlobeApi) window.__earthGlobeApi.clearHover();
        node.classList.remove('is-active');
      }
      node.addEventListener('mouseenter', highlight);
      node.addEventListener('mouseleave', clear);
      node.addEventListener('focusin', highlight);
      node.addEventListener('focusout', clear);
      node.querySelector('.net-pin').addEventListener('click', function (e) {
        e.preventDefault();
        var wasActive = node.classList.contains('tap-active');
        nodes.forEach(function (n) { n.classList.remove('tap-active'); });
        if (!wasActive) {
          node.classList.add('tap-active');
          highlight();
        } else {
          clear();
        }
      });
    });
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            mapEl.classList.add('in-view');
            io.unobserve(mapEl);
          }
        });
      }, { threshold: 0.3 });
      io.observe(mapEl);
    } else {
      mapEl.classList.add('in-view');
    }
  }
  window.addEventListener('load', initNetworkMap);
  function toggleFaq(el) {
    var item = el.parentElement;
    var wasOpen = item.classList.contains('open');
    item.parentElement.querySelectorAll('.hp-faq-item').forEach(function (i) { i.classList.remove('open'); });
    if (!wasOpen) item.classList.add('open');
  }
  // Hero video sound: try to autoplay with sound on by default, and fall
  // back to muted (with a visible tap-to-unmute button) whenever a browser
  // blocks that — which is virtually always the case on mobile. There are
  // two <video> elements (desktop card + mobile full-bleed background) that
  // share the same source, so only the one actually visible for the current
  // breakpoint is ever allowed to play unmuted — otherwise both would play
  // their audio tracks at once, even the one hidden via CSS.
  function setupHeroSound(videoId, buttonId) {
    var video = document.getElementById(videoId);
    var btn = document.getElementById(buttonId);
    if (!video || !btn) return { activate: function () {}, deactivate: function () {} };
    var userMuted = null;

    function syncButton() {
      var muted = video.muted;
      btn.classList.toggle('is-muted', muted);
      btn.setAttribute('aria-pressed', String(!muted));
      btn.setAttribute('aria-label', muted ? 'Unmute video' : 'Mute video');
    }

    function tryUnmutedAutoplay() {
      if (userMuted === true) return;
      video.muted = false;
      var playPromise = video.play();
      if (playPromise && typeof playPromise.then === 'function') {
        playPromise.then(syncButton).catch(function () {
          video.muted = true;
          video.play().catch(function () {});
          syncButton();
        });
      } else {
        syncButton();
      }
    }

    function forceMute() {
      video.muted = true;
      syncButton();
    }

    btn.addEventListener('click', function () {
      video.muted = !video.muted;
      userMuted = video.muted;
      if (!video.muted) video.play().catch(function () { video.muted = true; syncButton(); });
      syncButton();
    });
    video.addEventListener('volumechange', syncButton);

    return { activate: tryUnmutedAutoplay, deactivate: forceMute };
  }
  // isAdLanding / isLightLanding are computed once, near the top of this
  // script — see the comment there for what each ?open= value does. Here,
  // an ad landing (either variant) just means: don't try to turn the hero
  // video's sound on behind the modal.
  (function initHeroSound() {
    var desktopSound = setupHeroSound('desktopVideo', 'soundToggle');
    var mobileSound = setupHeroSound('mobileVideo', 'soundToggleMobile');
    var mq = window.matchMedia('(max-width: 900px)');
    function applyForBreakpoint(isMobile) {
      if (isMobile) {
        desktopSound.deactivate();
        isAdLanding ? mobileSound.deactivate() : mobileSound.activate();
      } else {
        mobileSound.deactivate();
        isAdLanding ? desktopSound.deactivate() : desktopSound.activate();
      }
    }
    applyForBreakpoint(mq.matches);
    mq.addEventListener('change', function (e) { applyForBreakpoint(e.matches); });
  })();
  // FR/NL/IT/TR have no translated copy yet — they fall back to the English
  // strings until real translations are added for those data-* attributes.
  // All six languages carry data-* translations now. When this still said
  // ['de','en'], applyLang() treated fr/nl/it/tr as untranslated and fell
  // back to English for them, overwriting text the server had already
  // rendered in the right language.
  var APEX_TRANSLATED_LANGS = ['de', 'en', 'fr', 'nl', 'it', 'tr'];
  function applyLang(lang) {
    document.documentElement.lang = lang;
    var fallback = APEX_TRANSLATED_LANGS.indexOf(lang) === -1 ? 'en' : null;
    document.querySelectorAll('[data-de]').forEach(function (el) {
      var val = el.getAttribute('data-' + lang);
      if (val === null && fallback) val = el.getAttribute('data-' + fallback);
      if (val !== null) apexSetHTML(el, val);
    });
    document.querySelectorAll('[data-de-ph]').forEach(function (el) {
      var ph = el.getAttribute('data-' + lang + '-ph');
      if (ph === null && fallback) ph = el.getAttribute('data-' + fallback + '-ph');
      if (ph !== null) el.placeholder = ph;
    });
    document.querySelectorAll('.lang-switch-menu button').forEach(function (s) {
      var isActive = s.getAttribute('data-lang') === lang;
      s.className = isActive ? 'active' : 'inactive';
    });
    document.querySelectorAll('.lang-switch-current').forEach(function (s) {
      s.textContent = lang.toUpperCase();
    });
    if (countsDone) renderCounts(1);
  }

  /* ---- Consultation modal ---- */
  function openConsult(e) {
    if (e) e.preventDefault();
    document.getElementById('consultOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeConsult() {
    document.getElementById('consultOverlay').classList.remove('open');
    document.body.style.overflow = '';
  }
  // Ad landing (?open=consult): pop the lead form open immediately.
  if (isAdLanding) openConsult();
  document.getElementById('consultOverlay').addEventListener('click', function (e) {
    if (e.target === this) closeConsult();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeConsult();
  });
  function gotoStep(n) {
    [1, 2, 3].forEach(function (i) {
      document.getElementById('cpane' + i).classList.toggle('active', i === n);
    });
    document.getElementById('cpaneSuccess').classList.remove('active');
    document.querySelectorAll('#consultSteps .cstep').forEach(function (s) {
      var step = parseInt(s.getAttribute('data-step'), 10);
      s.classList.toggle('active', step === n);
      s.classList.toggle('done', step < n);
    });
    document.querySelector('.consult-modal').scrollTop = 0;
  }
  function pickSingle(el, rowId) {
    document.querySelectorAll('#' + rowId + ' .opt-card').forEach(function (c) { c.classList.remove('selected'); });
    el.classList.add('selected');
  }
  function toggleChip(el) { el.classList.toggle('selected'); }
  function selectedValues(rowId) {
    return Array.from(document.querySelectorAll('#' + rowId + ' .opt-card.selected'))
      .map(function (c) { return c.getAttribute('data-value'); });
  }
  function updatePrefix() {
    var sel = document.getElementById('cfCountry');
    var prefix = sel.options[sel.selectedIndex].getAttribute('data-prefix');
    document.getElementById('cfPrefix').textContent = prefix;
  }
  function validateStep1() {
    var name = document.getElementById('cfName').value.trim();
    var email = document.getElementById('cfEmail').value.trim();
    var phone = document.getElementById('cfPhone').value.trim();
    var emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    document.getElementById('cnext1').disabled = !(name.length >= 2 && emailOk && phone.length >= 5);
  }
  function validateStep2() {
    var gender = selectedValues('genderRow').length === 1;
    var procs = selectedValues('procRow').length + selectedValues('therapyRow').length > 0;
    document.getElementById('cnext2').disabled = !(gender && procs);
  }
  function validateStep3() {
    document.getElementById('cnext3').disabled = !document.getElementById('cfPrivacy').checked;
  }
  function markSlot(input, slotId) {
    var slot = document.getElementById(slotId);
    slot.classList.toggle('filled', input.files.length > 0);
    var filled = document.querySelectorAll('.photo-slot.filled').length;
    document.getElementById('photoCount').textContent = filled;
  }
  function submitConsult() {
    var params = new URLSearchParams(window.location.search);
    // Shared event_id: generated once per submission, used identically in
    // the client-side fbq('track','Lead',...) call below AND sent to the
    // backend for its CAPI Lead event (backend/capi.js) — this is what lets
    // Meta deduplicate the two into a single event.
    var eventId = (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : (Date.now() + '-' + Math.random().toString(36).slice(2));
    var lead = {
      name: document.getElementById('cfName').value.trim(),
      email: document.getElementById('cfEmail').value.trim(),
      country: document.getElementById('cfCountry').value,
      phone: document.getElementById('cfPrefix').textContent + ' ' + document.getElementById('cfPhone').value.trim(),
      gender: selectedValues('genderRow')[0] || null,
      procedures: selectedValues('procRow'),
      therapies: selectedValues('therapyRow'),
      timing: selectedValues('timingRow')[0] || null,
      notes: document.getElementById('cfNotes').value.trim(),
      photosUploaded: document.querySelectorAll('.photo-slot.filled').length,
      coupon: document.getElementById('cfCoupon').value.trim(),
      marketingOptIn: document.getElementById('cfMarketing').checked,
      lang: document.documentElement.lang,
      utm: {
        source: params.get('utm_source'),
        medium: params.get('utm_medium'),
        campaign: params.get('utm_campaign')
      },
      // Consent + CAPI match-quality fields (batch 5). trackingConsent is
      // what routes/leads.js checks before calling Meta's Conversion API —
      // the lead itself is always saved either way.
      eventId: eventId,
      trackingConsent: window.__apexConsent.hasMarketingConsent(),
      fbp: apexReadCookie('_fbp'),
      fbc: apexReadCookie('_fbc'),
      pageUrl: window.location.href,
      submittedAt: new Date().toISOString()
    };
    try {
      var leads = JSON.parse(localStorage.getItem('apexLeads') || '[]');
      leads.push(lead);
      localStorage.setItem('apexLeads', JSON.stringify(leads));
    } catch (err) { /* storage unavailable */ }
    console.log('[apex-lead]', lead);
    // localStorage above is a local fallback/cache only. The real record of
    // truth is the leads backend (see /backend) — this call is fire-and-forget
    // so a slow/offline API never blocks the success screen from showing.
    fetch(LEADS_API_BASE + '/api/leads', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(lead)
    }).then(function (res) {
      // Only a real 201 from the backend counts as a genuine lead — never
      // fire on a network error, a validation failure, or just because the
      // success screen is already showing (that's shown unconditionally,
      // see above).
      if (res.status === 201) {
        window.__apexPixel.track('Lead', { eventId: eventId });
      }
    }).catch(function (err) { console.warn('[apex-lead] backend unreachable, kept locally only', err); });
    [1, 2, 3].forEach(function (i) { document.getElementById('cpane' + i).classList.remove('active'); });
    document.querySelectorAll('#consultSteps .cstep').forEach(function (s) { s.classList.add('done'); s.classList.remove('active'); });
    document.getElementById('cpaneSuccess').classList.add('active');
  }
  document.querySelectorAll('.lang-switch-menu button').forEach(function (s) {
    s.addEventListener('click', function () {
      applyLang(s.getAttribute('data-lang'));
      var ls = s.closest('.lang-switch');
      if (ls) {
        ls.classList.remove('open');
        var t = ls.querySelector('.lang-switch-toggle');
        if (t) t.setAttribute('aria-expanded', 'false');
      }
    });
  });

  /* ---- Before & after carousel ---- */
  (function () {
    var section = document.getElementById('before-after');
    if (!section) return;
    var slides = [];
    var dots = [];
    var current = 0;
    var touchStartX = null;

    function refresh() {
      slides = Array.prototype.slice.call(section.querySelectorAll('.ba-slide'));
      if (!slides.length) return;
      var carousel = section.querySelector('.ba-carousel');
      var dotsWrap = section.querySelector('#baDots');
      if (dotsWrap) {
        dotsWrap.innerHTML = slides.map(function (_, i) {
          return '<button type="button" class="ba-dot' + (i === 0 ? ' active' : '') +
            '" data-goto="' + i + '" aria-label="Case ' + (i + 1) + '"></button>';
        }).join('');
      }
      dots = Array.prototype.slice.call(section.querySelectorAll('.ba-dot'));
      var single = slides.length <= 1;
      if (carousel) carousel.classList.toggle('single-slide', single);
      if (dotsWrap) dotsWrap.classList.toggle('single-slide', single);
      current = 0;
      slides.forEach(function (s, idx) {
        s.classList.remove('dir-next', 'dir-prev', 'dir-init');
        var isFirst = idx === 0;
        s.classList.toggle('active', isFirst);
        if (isFirst) s.classList.add('dir-init');
      });
    }

    function goTo(i, dir) {
      if (!slides.length) return;
      var next = (i + slides.length) % slides.length;
      if (!dir) {
        if (next === current) return;
        var forward = (next - current + slides.length) % slides.length;
        var backward = (current - next + slides.length) % slides.length;
        dir = forward <= backward ? 'dir-next' : 'dir-prev';
      }
      current = next;
      slides.forEach(function (s, idx) {
        var isActive = idx === current;
        s.classList.toggle('active', isActive);
        if (isActive) {
          s.classList.remove('dir-next', 'dir-prev', 'dir-init');
          void s.offsetWidth;
          s.classList.add(dir);
        }
      });
      dots.forEach(function (d, idx) { d.classList.toggle('active', idx === current); });
    }

    document.addEventListener('click', function (e) {
      if (e.target.closest('#baPrev')) { goTo(current - 1, 'dir-prev'); return; }
      if (e.target.closest('#baNext')) { goTo(current + 1, 'dir-next'); return; }
      var dot = e.target.closest('.ba-dot');
      if (dot) goTo(parseInt(dot.getAttribute('data-goto'), 10));
    });

    section.addEventListener('touchstart', function (e) {
      if (!e.touches || !e.touches.length) return;
      touchStartX = e.touches[0].clientX;
    }, { passive: true });

    section.addEventListener('touchend', function (e) {
      if (touchStartX == null || !e.changedTouches || !e.changedTouches.length) return;
      var deltaX = e.changedTouches[0].clientX - touchStartX;
      touchStartX = null;
      if (Math.abs(deltaX) < 36) return;
      goTo(current + (deltaX < 0 ? 1 : -1), deltaX < 0 ? 'dir-next' : 'dir-prev');
    }, { passive: true });

    section.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') goTo(current - 1, 'dir-prev');
      if (e.key === 'ArrowRight') goTo(current + 1, 'dir-next');
    });

    refresh();
    document.addEventListener('apex-content-loaded', refresh);
  })();

  /* ---- Rolling count-up numbers (trust bar) ---- */
  var countsDone = false;
  function formatCount(value, decimals) {
    if (decimals > 0) return value.toFixed(decimals);
    var sep = document.documentElement.lang === 'de' ? '.' : ',';
    return Math.round(value).toString().replace(/\B(?=(\d{3})+(?!\d))/g, sep);
  }
  function renderCounts(progress) {
    document.querySelectorAll('.cnt').forEach(function (el) {
      var target = parseFloat(el.getAttribute('data-target'));
      var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
      el.textContent = formatCount(target * progress, decimals);
    });
  }
  function animateCounts() {
    var duration = 1600, start = null;
    function tick(ts) {
      if (countsDone) return;
      if (!start) start = ts;
      var t = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - t, 3);
      renderCounts(eased);
      if (t < 1) { requestAnimationFrame(tick); } else { countsDone = true; }
    }
    requestAnimationFrame(tick);
    setTimeout(function () {
      if (!countsDone) { countsDone = true; renderCounts(1); }
    }, duration + 500);
  }
  var trustBar = document.querySelector('.trust-bar');
  var countsSeen = false;
  function startCountsIfVisible() {
    if (countsSeen || !trustBar) return;
    var r = trustBar.getBoundingClientRect();
    if (r.top < window.innerHeight && r.bottom > 0) {
      countsSeen = true;
      animateCounts();
      window.removeEventListener('scroll', startCountsIfVisible);
    }
  }
  if (trustBar) {
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (e) {
          if (e.isIntersecting && !countsSeen) { countsSeen = true; animateCounts(); obs.disconnect(); }
        });
      }, { threshold: 0.35 }).observe(trustBar);
    }
    window.addEventListener('scroll', startCountsIfVisible, { passive: true });
    startCountsIfVisible();
  }
</script>

<!-- ---- Our Network globe (real WebGL 3D Earth, adapted from mitchcamza/Earth3D) ----
     Loaded via a dynamic import (not a static type="module" script) so a
     light ad landing (?open=consult-light) never requests Three.js or any
     of the earth textures at all. -->
<script nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>">
  if (!isLightLanding) {
    import('/assets/earth-globe.js').then(function (mod) {
      var root = document.getElementById('earthGlobe');
      if (root) window.__earthGlobeApi = mod.initEarthGlobe(root);
    });
  }
</script>

<?php include __DIR__ . '/includes/apex-ai-widget.php'; ?>

</body>
</html>
<?php echo apex_localize_output((string) ob_get_clean(), $currentLang); ?>

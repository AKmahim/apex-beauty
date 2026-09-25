<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site-config.php';
require_once __DIR__ . '/includes/i18n.php';
require_once __DIR__ . '/includes/content.php';
require_once __DIR__ . '/includes/blog.php';
require_once __DIR__ . '/includes/press.php';
require_once __DIR__ . '/includes/seo.php';
// /prices.php and /prices are the same page; keep one URL.
apex_canonical_redirect();
$currentLang = apex_current_lang();
$langBase = apex_lang_base();
// Title, description and the Google visibility switch are edited in the admin
// panel under Website content > Press page; fallbacks live in includes/seo.php.
$seoPage = 'press';
$seoTitle = apex_seo_title($seoPage);
$seoDescription = apex_seo_description($seoPage);
$seoCanonicalPath = apex_seo_path($seoPage);
// With nothing written in this language the page is an empty list, so it is
// kept out of the index the same way the blog archive is.
$seoNoindex = apex_seo_noindex($seoPage) || !apex_press_any_in_language($currentLang);
// Same rule for press: a language with no write-up is not an alternate.
$seoLangs = array_values(array_filter(
    array_merge(['de'], APEX_URL_LANGS),
    static fn(string $lang): bool => apex_press_any_in_language($lang)
));

// Overrides the default wordmark with the newest piece of coverage, so a
// shared link previews as an article rather than a logo. site-meta.php reads
// $seoImage, so this has to be set before it is included.
$pressShareImage = apex_press_share_image($currentLang);
if ($pressShareImage !== '') {
    $seoImage = $pressShareImage;
}

$items = array_values(array_filter(
    apex_press_all(true),
    static fn(array $item): bool => apex_press_has_language($item, $currentLang)
));

$t = static function (string $de, string $en) use ($currentLang): string {
    return $currentLang === 'en' ? $en : $de;
};

$pressContent = apex_get_page_content('press') ?? [];
$prHero = $pressContent['hero'] ?? [];
$prCta = $pressContent['cta'] ?? [];
$prContact = $pressContent['contact'] ?? [];

// Marked up as the organisation rather than as our own articles. These are
// other people's publications; claiming them as Article nodes of ours would be
// wrong, and Google treats a mention as a trust signal only when it is
// attributed to the outlet that actually published it.
$pressSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => $seoTitle,
    'description' => $seoDescription,
    'url' => apex_blog_url(apex_press_index_path()),
    'about' => [
        '@type' => 'MedicalOrganization',
        'name' => APEX_BUSINESS_NAME,
        'url' => APEX_SITE_URL,
        'subjectOf' => array_map(static function (array $item) use ($currentLang): array {
            $node = [
                '@type' => 'NewsArticle',
                'headline' => strip_tags(apex_cms_value($item['title'], $currentLang)),
                'url' => $item['url'],
                'datePublished' => $item['publishedAt'],
                'inLanguage' => $item['articleLang'],
            ];
            if ($item['outlet'] !== '') {
                $node['publisher'] = ['@type' => 'Organization', 'name' => $item['outlet']];
            }
            if ($item['thumb'] !== '') {
                $node['image'] = rtrim(APEX_SITE_URL, '/') . '/' . ltrim($item['thumb'], '/');
            }
            return $node;
        }, array_slice($items, 0, 25)),
    ],
];

// Breadcrumb, the same shape the articles use, so the press page shows its
// position in search results rather than a bare URL.
$pressBreadcrumb = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => APEX_BUSINESS_NAME,
         'item' => rtrim(APEX_SITE_URL, '/') . (apex_lang_base($currentLang) ?: '/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $seoTitle,
         'item' => apex_blog_url(apex_press_index_path())],
    ],
];

$consultHref = ($langBase === '' ? '' : $langBase) . '/consult';
$dateFmt = static function (string $iso) use ($currentLang): string {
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
$langLabels = ['de' => 'Deutsch', 'en' => 'English', 'fr' => 'Français', 'nl' => 'Nederlands', 'it' => 'Italiano', 'tr' => 'Türkçe'];

ob_start();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang, ENT_QUOTES) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/assets/lotus-transparent.png" type="image/png">
<title><?= htmlspecialchars($seoTitle, ENT_QUOTES) ?></title>
<?php require __DIR__ . '/includes/site-meta.php'; ?>
<script type="application/ld+json" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"><?= json_encode($pressSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"><?= json_encode($pressBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php require __DIR__ . '/includes/site-pixel.php'; ?>
<script src="<?= htmlspecialchars(apex_asset('assets/meta-pixel.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<link rel="stylesheet" href="<?= htmlspecialchars(apex_asset('assets/apex-utilities.css'), ENT_QUOTES) ?>">
<script src="/assets/vendor/purify-3.1.6.min.js" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/apex-safe-html.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/apex-actions.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/cookie-consent.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/content-loader.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<?php require __DIR__ . '/includes/site-gtm.php'; ?>
<style nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>">
  :root {
    --teal-400: #38bdf8; --teal-500: #0ea5e9; --teal-600: #0284c7; --teal-700: #075985;
    --blue-500: #3b82f6; --blue-600: #2563eb; --blue-700: #1d4ed8; --blue-900: #1e3a5f;
    --ink: #0f2027; --ink-soft: #45596a; --paper: #f7fafd;
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: -apple-system, BlinkMacSystemFont, "Inter", "Segoe UI", sans-serif; color: var(--ink); background: #fff; }
  img { max-width: 100%; display: block; }

  .pr-hero {
    background: linear-gradient(160deg, #0b1b2b 0%, #12304d 55%, #0f2740 100%);
    color: #fff; padding: 96px 24px 108px; text-align: center; position: relative; overflow: hidden;
  }
  .pr-hero::after {
    content: ''; position: absolute; inset: auto -10% -60% -10%; height: 220px;
    background: radial-gradient(60% 100% at 50% 0%, rgba(56,189,248,0.28), transparent 70%);
    pointer-events: none;
  }
  .pr-hero-inner { max-width: 780px; margin: 0 auto; position: relative; z-index: 1; min-width: 0; }
  .pr-eyebrow {
    display: inline-block; font-size: 12px; letter-spacing: 0.14em; text-transform: uppercase;
    font-weight: 700; color: var(--teal-400); border: 1px solid rgba(56,189,248,0.35);
    background: rgba(56,189,248,0.1); border-radius: 999px; padding: 7px 16px; margin-bottom: 22px;
    max-width: 100%; overflow-wrap: anywhere;
  }
  .pr-hero h1 { font-size: clamp(30px, 5vw, 46px); line-height: 1.14; font-weight: 800; margin-bottom: 18px; overflow-wrap: anywhere; }
  .pr-hero h1 span { color: var(--teal-400); }
  .pr-hero p { font-size: clamp(15px, 2vw, 17.5px); line-height: 1.65; color: #c7dbeb; overflow-wrap: anywhere; }

  .pr-wrap { max-width: 1180px; margin: 0 auto; padding: 0 24px; }
  .pr-list { margin: -56px auto 0; position: relative; z-index: 2; display: grid; gap: 18px; }

  .pr-card {
    display: grid; grid-template-columns: 168px minmax(0, 1fr) auto; gap: 22px; align-items: center;
    background: #fff; border: 1px solid #e3ecf5; border-radius: 18px; padding: 24px 26px;
    box-shadow: 0 18px 40px -26px rgba(15,32,39,0.35); transition: box-shadow .18s ease, transform .18s ease;
  }
  .pr-card:hover { box-shadow: 0 26px 52px -26px rgba(15,32,39,0.45); transform: translateY(-2px); }
  /* Without a picture the row simply loses its first column rather than
     leaving a grey rectangle where one should be. */
  .pr-card.no-thumb { grid-template-columns: minmax(0, 1fr) auto; }
  .pr-thumb {
    width: 168px; height: 112px; border-radius: 12px; overflow: hidden; flex: none;
    background: var(--paper); border: 1px solid #e3ecf5;
  }
  .pr-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .pr-card-main { min-width: 0; }
  .pr-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 10px; }
  .pr-outlet {
    display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 800;
    letter-spacing: 0.04em; text-transform: uppercase; color: var(--blue-700);
  }
  .pr-outlet img { height: 20px; width: auto; border-radius: 4px; }
  .pr-dot { width: 3px; height: 3px; border-radius: 50%; background: #b7c7d6; }
  .pr-date { font-size: 12.5px; color: var(--ink-soft); }
  .pr-lang {
    font-size: 11px; font-weight: 700; color: var(--teal-700); background: #e8f6fe;
    border-radius: 999px; padding: 3px 9px;
  }
  .pr-card h2 { font-size: 19px; line-height: 1.35; font-weight: 700; margin-bottom: 8px; overflow-wrap: anywhere; }
  .pr-card p { font-size: 14px; line-height: 1.65; color: var(--ink-soft); overflow-wrap: anywhere; }
  .pr-quote {
    margin-top: 12px; padding-left: 14px; border-left: 3px solid var(--teal-400);
    font-size: 14px; line-height: 1.6; color: var(--ink); font-style: italic; overflow-wrap: anywhere;
  }
  .pr-go {
    display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;
    background: var(--blue-700); color: #fff; border-radius: 999px; padding: 12px 20px;
    font-size: 14px; font-weight: 700; text-decoration: none; transition: background .16s ease;
  }
  .pr-go:hover { background: var(--blue-600); }
  .pr-go svg { width: 15px; height: 15px; flex: none; }

  .pr-empty {
    text-align: center; padding: 64px 24px; color: var(--ink-soft); font-size: 15px;
    background: var(--paper); border: 1px dashed #d4e2ef; border-radius: 18px;
  }

  .pr-contact {
    margin: 64px 0 0; background: var(--paper); border: 1px solid #e3ecf5; border-radius: 22px;
    padding: 34px 32px; display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 20px; align-items: center;
  }
  .pr-contact h2 { font-size: 20px; font-weight: 700; margin-bottom: 6px; }
  .pr-contact p { font-size: 14px; line-height: 1.6; color: var(--ink-soft); }
  .pr-contact a.pr-mail {
    display: inline-flex; align-items: center; white-space: nowrap; background: #fff;
    border: 1px solid #cddcea; border-radius: 999px; padding: 12px 22px;
    font-size: 14px; font-weight: 700; color: var(--blue-700); text-decoration: none;
  }

  .pr-cta { margin: 64px 0 90px; text-align: center; background: linear-gradient(160deg, #0b1b2b, #12304d); color: #fff; border-radius: 26px; padding: 56px 32px; }
  .pr-cta h2 { font-size: clamp(22px, 3vw, 30px); font-weight: 800; margin-bottom: 12px; overflow-wrap: anywhere; }
  .pr-cta p { font-size: 15px; line-height: 1.65; color: #c7dbeb; max-width: 560px; margin: 0 auto 24px; overflow-wrap: anywhere; }
  .pr-cta a {
    display: inline-block; background: var(--teal-500); color: #06202e; border-radius: 999px;
    padding: 15px 30px; font-size: 15px; font-weight: 800; text-decoration: none;
  }

  @media (max-width: 720px) {
    .pr-hero { padding: 76px 20px 92px; }
    .pr-card, .pr-card.no-thumb { grid-template-columns: minmax(0, 1fr); gap: 16px; padding: 22px; }
    .pr-thumb { width: 100%; height: 180px; }
    .pr-go { justify-content: center; }
    .pr-contact { grid-template-columns: minmax(0, 1fr); }
    .pr-contact a.pr-mail { justify-content: center; }
  }
</style>
</head>
<body>
<?php require __DIR__ . '/includes/site-gtm-noscript.php'; ?>
<?php $siteActivePage = 'press'; include __DIR__ . '/includes/site-header.php'; ?>

<header class="pr-hero">
  <div class="pr-hero-inner">
    <span class="pr-eyebrow"<?= apex_cms_attrs_or($prHero['eyebrow'] ?? null, ['de' => 'Presse', 'en' => 'Press', 'fr' => 'Presse', 'nl' => 'Pers', 'it' => 'Stampa', 'tr' => 'Basın']) ?>><?= apex_cms_value_or($prHero['eyebrow'] ?? null, ['de' => 'Presse', 'en' => 'Press', 'fr' => 'Presse', 'nl' => 'Pers', 'it' => 'Stampa', 'tr' => 'Basın'], $currentLang) ?></span>
    <h1<?= apex_cms_attrs_or($prHero['heading'] ?? null, ['de' => 'Apex Beauty <span>in den Medien</span>', 'en' => 'Apex Beauty <span>in the media</span>', 'fr' => 'Apex Beauty <span>dans les médias</span>', 'nl' => 'Apex Beauty <span>in de media</span>', 'it' => 'Apex Beauty <span>sui media</span>', 'tr' => 'Basında <span>Apex Beauty</span>']) ?>><?= apex_cms_value_or($prHero['heading'] ?? null, ['de' => 'Apex Beauty <span>in den Medien</span>', 'en' => 'Apex Beauty <span>in the media</span>', 'fr' => 'Apex Beauty <span>dans les médias</span>', 'nl' => 'Apex Beauty <span>in de media</span>', 'it' => 'Apex Beauty <span>sui media</span>', 'tr' => 'Basında <span>Apex Beauty</span>'], $currentLang) ?></h1>
    <p<?= apex_cms_attrs_or($prHero['sub'] ?? null, ['de' => 'Berichte, Interviews und Fachbeiträge über unsere Klinik in Istanbul, unser Nachsorgenetzwerk in Österreich, Deutschland und der Schweiz und die Menschen dahinter.', 'en' => 'Reports, interviews and features about our clinic in Istanbul, our aftercare network across Austria, Germany and Switzerland, and the people behind it.', 'fr' => 'Reportages, entretiens et articles de fond sur notre clinique à Istanbul, notre réseau de suivi en Autriche, en Allemagne et en Suisse, et les personnes derrière.', 'nl' => 'Reportages, interviews en achtergrondartikelen over onze kliniek in Istanbul, ons nazorgnetwerk in Oostenrijk, Duitsland en Zwitserland en de mensen erachter.', 'it' => 'Servizi, interviste e approfondimenti sulla nostra clinica di Istanbul, sulla nostra rete di assistenza post-operatoria in Austria, Germania e Svizzera e sulle persone che ci lavorano.', 'tr' => 'İstanbul kliniğimiz, Avusturya, Almanya ve İsviçre genelindeki bakım ağımız ve arkasındaki ekip hakkında haberler, röportajlar ve makaleler.']) ?>><?= apex_cms_value_or($prHero['sub'] ?? null, ['de' => 'Berichte, Interviews und Fachbeiträge über unsere Klinik in Istanbul, unser Nachsorgenetzwerk in Österreich, Deutschland und der Schweiz und die Menschen dahinter.', 'en' => 'Reports, interviews and features about our clinic in Istanbul, our aftercare network across Austria, Germany and Switzerland, and the people behind it.', 'fr' => 'Reportages, entretiens et articles de fond sur notre clinique à Istanbul, notre réseau de suivi en Autriche, en Allemagne et en Suisse, et les personnes derrière.', 'nl' => 'Reportages, interviews en achtergrondartikelen over onze kliniek in Istanbul, ons nazorgnetwerk in Oostenrijk, Duitsland en Zwitserland en de mensen erachter.', 'it' => 'Servizi, interviste e approfondimenti sulla nostra clinica di Istanbul, sulla nostra rete di assistenza post-operatoria in Austria, Germania e Svizzera e sulle persone che ci lavorano.', 'tr' => 'İstanbul kliniğimiz, Avusturya, Almanya ve İsviçre genelindeki bakım ağımız ve arkasındaki ekip hakkında haberler, röportajlar ve makaleler.'], $currentLang) ?></p>
  </div>
</header>

<div class="pr-wrap">
  <?php if ($items): ?>
  <div class="pr-list">
    <?php foreach ($items as $item):
      $title = apex_cms_value($item['title'], $currentLang);
      $excerpt = apex_cms_value($item['excerpt'], $currentLang);
      $quote = apex_cms_value($item['quote'], $currentLang);
      $outlet = $item['outlet'] !== '' ? $item['outlet'] : apex_press_host($item['url']);
      $articleLangLabel = $langLabels[$item['articleLang']] ?? strtoupper($item['articleLang']);
    ?>
    <article class="pr-card<?= $item['thumb'] === '' ? ' no-thumb' : '' ?>">
      <?php if ($item['thumb'] !== ''):
        // Alt text is written per language; falling back to the headline keeps
        // the image described rather than announced as "image" by a reader.
        $thumbAlt = trim(strip_tags(apex_cms_value($item['thumbAlt'], $currentLang)));
        if ($thumbAlt === '') { $thumbAlt = trim(strip_tags($title)); }
      ?>
      <div class="pr-thumb">
        <img loading="lazy" decoding="async" src="/<?= htmlspecialchars(ltrim($item['thumb'], '/'), ENT_QUOTES) ?>" alt="<?= htmlspecialchars($thumbAlt, ENT_QUOTES) ?>" loading="lazy" width="168" height="112">
      </div>
      <?php endif; ?>
      <div class="pr-card-main">
        <div class="pr-meta">
          <span class="pr-outlet">
            <?php if ($item['logo'] !== ''): ?><img loading="lazy" decoding="async" src="/<?= htmlspecialchars(ltrim($item['logo'], '/'), ENT_QUOTES) ?>" alt="<?= htmlspecialchars($outlet, ENT_QUOTES) ?>" loading="lazy" width="80" height="20"><?php endif; ?>
            <?= htmlspecialchars($outlet, ENT_QUOTES) ?>
          </span>
          <span class="pr-dot"></span>
          <time class="pr-date" datetime="<?= htmlspecialchars($item['publishedAt'], ENT_QUOTES) ?>"><?= htmlspecialchars($dateFmt($item['publishedAt']), ENT_QUOTES) ?></time>
          <?php if ($item['articleLang'] !== $currentLang): ?>
          <span class="pr-lang"><?= htmlspecialchars($articleLangLabel, ENT_QUOTES) ?></span>
          <?php endif; ?>
        </div>
        <h2><?= $title ?></h2>
        <?php if (trim(strip_tags($excerpt)) !== ''): ?><p><?= $excerpt ?></p><?php endif; ?>
        <?php if (trim(strip_tags($quote)) !== ''): ?><blockquote class="pr-quote"><?= $quote ?></blockquote><?php endif; ?>
      </div>
      <?php
      // rel="noopener" so the opened page cannot reach back through
      // window.opener, and nofollow because we do not vouch for, and are not
      // trying to pass ranking signals to, someone else's site.
      ?>
      <a class="pr-go" href="<?= htmlspecialchars($item['url'], ENT_QUOTES) ?>" target="_blank" rel="noopener noreferrer nofollow"
         data-de="Artikel lesen" data-en="Read the article" data-fr="Lire l'article" data-nl="Lees het artikel" data-it="Leggi l'articolo" data-tr="Makaleyi oku">Artikel lesen
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
      </a>
    </article>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <div class="pr-list">
    <div class="pr-empty" data-de="Die ersten Beiträge erscheinen in Kürze an dieser Stelle." data-en="The first coverage will appear here shortly." data-fr="Les premiers articles paraîtront ici prochainement." data-nl="De eerste publicaties verschijnen hier binnenkort." data-it="I primi articoli compariranno qui a breve." data-tr="İlk yayınlar kısa süre içinde burada görünecek.">Die ersten Beiträge erscheinen in Kürze an dieser Stelle.</div>
  </div>
  <?php endif; ?>

  <section class="pr-contact">
    <div>
      <h2<?= apex_cms_attrs_or($prContact['heading'] ?? null, ['de' => 'Presseanfragen', 'en' => 'Press enquiries', 'fr' => 'Demandes presse', 'nl' => 'Persvragen', 'it' => 'Richieste stampa', 'tr' => 'Basın talepleri']) ?>><?= apex_cms_value_or($prContact['heading'] ?? null, ['de' => 'Presseanfragen', 'en' => 'Press enquiries', 'fr' => 'Demandes presse', 'nl' => 'Persvragen', 'it' => 'Richieste stampa', 'tr' => 'Basın talepleri'], $currentLang) ?></h2>
      <p<?= apex_cms_attrs_or($prContact['sub'] ?? null, ['de' => 'Für Interviews, Bildmaterial oder Hintergrundgespräche erreichen Sie uns direkt.', 'en' => 'For interviews, imagery or background conversations, reach us directly.', 'fr' => 'Pour des entretiens, des visuels ou des échanges de fond, contactez-nous directement.', 'nl' => 'Voor interviews, beeldmateriaal of achtergrondgesprekken bereikt u ons rechtstreeks.', 'it' => 'Per interviste, materiale fotografico o colloqui di approfondimento, contattateci direttamente.', 'tr' => 'Röportaj, görsel malzeme veya arka plan görüşmeleri için bize doğrudan ulaşabilirsiniz.']) ?>><?= apex_cms_value_or($prContact['sub'] ?? null, ['de' => 'Für Interviews, Bildmaterial oder Hintergrundgespräche erreichen Sie uns direkt.', 'en' => 'For interviews, imagery or background conversations, reach us directly.', 'fr' => 'Pour des entretiens, des visuels ou des échanges de fond, contactez-nous directement.', 'nl' => 'Voor interviews, beeldmateriaal of achtergrondgesprekken bereikt u ons rechtstreeks.', 'it' => 'Per interviste, materiale fotografico o colloqui di approfondimento, contattateci direttamente.', 'tr' => 'Röportaj, görsel malzeme veya arka plan görüşmeleri için bize doğrudan ulaşabilirsiniz.'], $currentLang) ?></p>
    </div>
<?php
    // No press mailbox exists as a site-wide constant, so the button uses the
    // channel the clinic actually answers on. Both the label and the target
    // are editable in the panel, so a dedicated presse@ address can replace
    // this without touching the template.
    $pressContactHref = trim(apex_cms_value($prContact['href'] ?? null, $currentLang));
    if ($pressContactHref === '' || !preg_match('#^(https?:|mailto:|tel:)#i', $pressContactHref)) {
        $pressContactHref = APEX_WHATSAPP_LINK;
    }
    $pressContactLabel = trim(strip_tags(apex_cms_value($prContact['label'] ?? null, $currentLang)));
    if ($pressContactLabel === '') {
        $pressContactLabel = APEX_WHATSAPP_DISPLAY;
    }
    ?>
    <a class="pr-mail" href="<?= htmlspecialchars($pressContactHref, ENT_QUOTES) ?>" rel="noopener"><?= htmlspecialchars($pressContactLabel, ENT_QUOTES) ?></a>
  </section>

  <section class="pr-cta">
    <h2<?= apex_cms_attrs_or($prCta['heading'] ?? null, ['de' => 'Ihre Haartransplantation, professionell begleitet', 'en' => 'Your hair transplant, professionally managed', 'fr' => 'Votre greffe de cheveux, accompagnée par des professionnels', 'nl' => 'Uw haartransplantatie, professioneel begeleid', 'it' => 'Il tuo trapianto di capelli, seguito da professionisti', 'tr' => 'Saç ekiminiz, profesyonel eşlikte']) ?>><?= apex_cms_value_or($prCta['heading'] ?? null, ['de' => 'Ihre Haartransplantation, professionell begleitet', 'en' => 'Your hair transplant, professionally managed', 'fr' => 'Votre greffe de cheveux, accompagnée par des professionnels', 'nl' => 'Uw haartransplantatie, professioneel begeleid', 'it' => 'Il tuo trapianto di capelli, seguito da professionisti', 'tr' => 'Saç ekiminiz, profesyonel eşlikte'], $currentLang) ?></h2>
    <p<?= apex_cms_attrs_or($prCta['sub'] ?? null, ['de' => 'Beratung in Österreich, Behandlung in unserer Klinik in Istanbul, Nachsorge zu Hause.', 'en' => 'Consultation in Austria, treatment at our clinic in Istanbul, aftercare back home.', 'fr' => 'Consultation en Autriche, traitement dans notre clinique à Istanbul, suivi chez vous.', 'nl' => 'Consult in Oostenrijk, behandeling in onze kliniek in Istanbul, nazorg thuis.', 'it' => 'Consulenza in Austria, trattamento nella nostra clinica di Istanbul, assistenza post-operatoria a casa.', 'tr' => 'Avusturya’da danışma, İstanbul’daki kliniğimizde tedavi, evinizde bakım.']) ?>><?= apex_cms_value_or($prCta['sub'] ?? null, ['de' => 'Beratung in Österreich, Behandlung in unserer Klinik in Istanbul, Nachsorge zu Hause.', 'en' => 'Consultation in Austria, treatment at our clinic in Istanbul, aftercare back home.', 'fr' => 'Consultation en Autriche, traitement dans notre clinique à Istanbul, suivi chez vous.', 'nl' => 'Consult in Oostenrijk, behandeling in onze kliniek in Istanbul, nazorg thuis.', 'it' => 'Consulenza in Austria, trattamento nella nostra clinica di Istanbul, assistenza post-operatoria a casa.', 'tr' => 'Avusturya’da danışma, İstanbul’daki kliniğimizde tedavi, evinizde bakım.'], $currentLang) ?></p>
    <a href="<?= htmlspecialchars($consultHref, ENT_QUOTES) ?>" data-de="Kostenlose Beratung sichern" data-en="Book a free consultation" data-fr="Réserver une consultation gratuite" data-nl="Gratis consult aanvragen" data-it="Prenota una consulenza gratuita" data-tr="Ücretsiz danışma alın">Kostenlose Beratung sichern</a>
  </section>
</div>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
<?php include __DIR__ . '/includes/apex-ai-widget.php'; ?>

</body>
</html>
<?php echo apex_localize_output((string) ob_get_clean(), $currentLang); ?>

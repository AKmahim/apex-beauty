<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/content.php';
require_once __DIR__ . '/includes/site-config.php';
require_once __DIR__ . '/includes/i18n.php';
require_once __DIR__ . '/includes/seo.php';
// /prices.php and /prices are the same page; keep one URL.
apex_canonical_redirect();
$currentLang = apex_current_lang();
// The copy the admin panel edits, rendered into the HTML instead of being
// swapped in by JavaScript, so an edit is visible to crawlers.
$cmsPrivacy = apex_get_page_content('privacy') ?? [];
// Title, description, share image and the Google visibility switch are edited
// in the admin panel under Website content > Search engine listing; the
// fallbacks live in includes/seo.php.
$seoPage = 'privacy';
$seoTitle = apex_seo_title($seoPage);
$seoDescription = apex_seo_description($seoPage);
$seoCanonicalPath = apex_seo_path($seoPage);
$seoNoindex = apex_seo_noindex($seoPage);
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
<?php require __DIR__ . '/includes/site-pixel.php'; ?>
<script src="<?= htmlspecialchars(apex_asset('assets/meta-pixel.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<!-- DOMPurify + wrapper: loaded before anything that writes markup into the
     DOM, so the language switcher never assigns unsanitised innerHTML. -->
<link rel="stylesheet" href="<?= htmlspecialchars(apex_asset('assets/apex-utilities.css'), ENT_QUOTES) ?>">
<script src="/assets/vendor/purify-3.1.6.min.js" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/apex-safe-html.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/apex-actions.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/cookie-consent.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="<?= htmlspecialchars(apex_asset('assets/content-loader.js'), ENT_QUOTES) ?>" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<?php require __DIR__ . '/includes/site-gtm.php'; ?>
<style nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>">
  :root {
    --teal-500: #0ea5e9;
    --teal-600: #0284c7;
    --blue-600: #2563eb;
    --blue-700: #1d4ed8;
    --blue-900: #1e3a5f;
    --ink: #0f2027;
    --ink-soft: #45596a;
    --paper: #f7fafd;
    --line: #dbe6f2;
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    font-family: -apple-system, BlinkMacSystemFont, "Inter", "Segoe UI", sans-serif;
    color: var(--ink);
    background: var(--paper);
  }
  a { color: var(--blue-700); }
  .ph-nav {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 24px; border-bottom: 1px solid var(--line); background: #fff;
  }
  .ph-nav .logo { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 15px; color: var(--ink); }
  .ph-nav .logo img { height: 28px; width: auto; }
  .lang-switch { position: relative; font-size: 12.5px; font-weight: 600; }
  .lang-switch-toggle {
    display: flex; align-items: center; gap: 6px;
    padding: 6px 12px; cursor: pointer;
    border: 1px solid var(--line); border-radius: 999px;
    background: transparent; font: inherit; font-weight: inherit; color: var(--ink);
  }
  .lang-switch-caret { width: 11px; height: 11px; flex-shrink: 0; transition: transform 0.2s ease; }
  .lang-switch.open .lang-switch-caret { transform: rotate(180deg); }
  .lang-switch-menu {
    position: absolute; top: calc(100% + 8px); right: 0;
    display: flex; flex-direction: column; gap: 2px;
    min-width: 92px; padding: 6px;
    background: #fff; border: 1px solid var(--line); border-radius: 14px;
    box-shadow: 0 18px 34px -14px rgba(15,23,42,0.25);
    opacity: 0; visibility: hidden; transform: translateY(-6px);
    transition: opacity 0.16s ease, transform 0.16s ease, visibility 0.16s;
    z-index: 60;
  }
  .lang-switch.open .lang-switch-menu { opacity: 1; visibility: visible; transform: translateY(0); }
  .lang-switch-menu button { padding: 7px 12px; cursor: pointer; border: none; font: inherit; font-weight: inherit; border-radius: 999px; text-align: left; background: transparent; color: var(--ink-soft); }
  .lang-switch-menu button:hover:not(.active) { background: #eef3fa; color: var(--ink); }
  .lang-switch-menu button.active { background: linear-gradient(100deg, var(--teal-500), var(--blue-600)); color: #fff; }
  .ph-wrap { max-width: 760px; margin: 0 auto; padding: 40px 24px 100px; }
  .ph-wrap h1 { font-size: 24px; margin-bottom: 6px; }
  .ph-updated { font-size: 12.5px; color: var(--ink-soft); margin-bottom: 32px; }
  .ph-wrap h2 { font-size: 16px; margin: 28px 0 10px; color: var(--blue-900); }
  .ph-wrap p, .ph-wrap li { font-size: 14px; line-height: 1.65; color: var(--ink); margin-bottom: 10px; }
  .ph-wrap ul { padding-left: 20px; margin-bottom: 12px; }
  .ph-wrap table { width: 100%; border-collapse: collapse; margin: 12px 0 16px; font-size: 13.5px; }
  /* Cookie-table headings translate into long single words (Dutch
     "Aanbieder"/"Essentieel", German "Kategorie") that used to push the table
     wider than a phone screen and scroll the whole page sideways. */
  .ph-wrap th, .ph-wrap td { text-align: left; padding: 8px 10px; border: 1px solid var(--line); vertical-align: top; overflow-wrap: anywhere; }
  @media (max-width: 640px) {
    .ph-wrap table { display: block; overflow-x: auto; }
    .ph-wrap th, .ph-wrap td { padding: 8px; }
  }
  .ph-wrap th { background: #eef3fa; font-size: 12px; text-transform: uppercase; letter-spacing: 0.02em; color: var(--ink-soft); }
  .back-link { display: inline-block; margin-top: 4px; font-size: 13px; font-weight: 600; }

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
</style>
</head>
<body data-content-page="privacy">
<?php require __DIR__ . '/includes/site-gtm-noscript.php'; ?>

<div class="ph-nav">
  <a class="logo" href="index.php">
    <img src="/assets/lotus-transparent.png" alt="Apex Beauty">
    <span data-de="← Zurück zu Apex Beauty" data-en="← Back to Apex Beauty" data-fr="← Retour à Apex Beauty" data-nl="← Terug naar Apex Beauty" data-it="← Torna ad Apex Beauty" data-tr="← Apex Beauty'e Dön">← Zurück zu Apex Beauty</span>
  </a>
  <div class="lang-switch" id="langSwitch">
    <button type="button" class="lang-switch-toggle" id="langSwitchToggle" aria-haspopup="listbox" aria-expanded="false">
      <span class="lang-switch-current">DE</span>
      <svg class="lang-switch-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
    </button>
    <div class="lang-switch-menu" id="langSwitchMenu" role="listbox">
      <button type="button" class="active" data-lang="de" role="option">DE</button>
      <button type="button" class="inactive" data-lang="en" role="option">EN</button>
      <button type="button" class="inactive" data-lang="fr" role="option">FR</button>
      <button type="button" class="inactive" data-lang="nl" role="option">NL</button>
      <button type="button" class="inactive" data-lang="it" role="option">IT</button>
      <button type="button" class="inactive" data-lang="tr" role="option">TR</button>
    </div>
  </div>
</div>

<div class="ph-wrap">
  <h1 data-ckey="intro.title"<?= apex_cms_attrs_or($cmsPrivacy['intro']['title'] ?? null, ['de' => "Datenschutzerklärung", 'en' => "Privacy Policy"]) ?>><?= apex_cms_value_or($cmsPrivacy['intro']['title'] ?? null, ['de' => "Datenschutzerklärung", 'en' => "Privacy Policy"], $currentLang) ?></h1>
  <p class="ph-updated" data-ckey="intro.sub"<?= apex_cms_attrs_or($cmsPrivacy['intro']['sub'] ?? null, ['de' => "Diese Seite deckt die DSGVO-Mindestangaben ab. Sie wurde nicht anwaltlich geprüft.", 'en' => "This page covers DSGVO/GDPR baseline disclosures. It has not been reviewed by a lawyer."]) ?>><?= apex_cms_value_or($cmsPrivacy['intro']['sub'] ?? null, ['de' => "Diese Seite deckt die DSGVO-Mindestangaben ab. Sie wurde nicht anwaltlich geprüft.", 'en' => "This page covers DSGVO/GDPR baseline disclosures. It has not been reviewed by a lawyer."], $currentLang) ?></p>

  <div data-clist="sections.items" id="legalSections">

  <div class="ph-legal-item" data-citem>
    <h2 data-cfield="heading" data-de="1. Verantwortlicher" data-en="1. Data Controller">1. Verantwortlicher</h2>
    <div data-cfield="body" data-de="Verantwortlich für die Datenverarbeitung auf dieser Website ist Apex Beauty. Für Fragen zum Datenschutz oder um Ihre Rechte auszuüben, kontaktieren Sie uns unter &lt;a href=&quot;mailto:privacy@apexbeauty.at&quot;&gt;privacy@apexbeauty.at&lt;/a&gt; oder per WhatsApp." data-en="Apex Beauty is responsible for data processing on this website. For privacy questions or to exercise your rights, contact us at &lt;a href=&quot;mailto:privacy@apexbeauty.at&quot;&gt;privacy@apexbeauty.at&lt;/a&gt; or via WhatsApp.">
      <p>Verantwortlich für die Datenverarbeitung auf dieser Website ist Apex Beauty. Für Fragen zum Datenschutz oder um Ihre Rechte auszuüben, kontaktieren Sie uns unter <a href="mailto:privacy@apexbeauty.at">privacy@apexbeauty.at</a> oder per WhatsApp.</p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2>2. Welche Daten wir erheben</h2>
    <div>
      <p>Wenn Sie unser Beratungsformular ausfüllen, erheben wir:</p>
      <ul>
        <li>Name, E-Mail-Adresse, Land und Telefonnummer</li>
        <li>Geschlecht, gewünschte Verfahren/Therapien und geplanter Zeitraum</li>
        <li>Optionale Notizen und optional hochgeladene Fotos</li>
        <li>Rabattgutschein-Code (falls angegeben) und Marketing-Einwilligung</li>
      </ul>
      <p>Zusätzlich erheben wir technische Cookie-Daten wie unten unter „Cookies" beschrieben.</p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2>3. Warum wir diese Daten verarbeiten</h2>
    <div>
      <p>Die Formulardaten verarbeiten wir, um Ihre Anfrage zu beantworten und eine kostenlose Beratung vorzubereiten (Rechtsgrundlage: Erfüllung eines vorvertraglichen Verhältnisses, Art. 6 Abs. 1 lit. b DSGVO). Marketing-Cookies (Meta Pixel) verarbeiten wir ausschließlich auf Grundlage Ihrer ausdrücklichen Einwilligung (Art. 6 Abs. 1 lit. a DSGVO), die Sie im Cookie-Banner erteilen oder jederzeit widerrufen können.</p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2>4. Speicherdauer</h2>
    <div>
      <p>Wir speichern Ihre Anfragedaten so lange, wie es zur Bearbeitung Ihrer Anfrage erforderlich ist, längstens jedoch 24 Monate ab Ihrer letzten Kontaktaufnahme, sofern Sie nicht vorher eine Löschung beantragen. Marketing-Cookie-Daten werden gemäß den Aufbewahrungsfristen von Meta verarbeitet, die in deren eigener Datenrichtlinie beschrieben sind.</p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2>5. An wen wir Daten weitergeben</h2>
    <div>
      <p>Ihre Formulardaten werden nicht an Dritte verkauft oder weitergegeben, außer soweit dies zur Bearbeitung Ihrer Beratungsanfrage notwendig ist. Wenn Sie Marketing-Cookies zustimmen, teilen wir Nutzungsdaten (z. B. Seitenaufrufe, Formularabsendungen) mit Meta Platforms Ireland Ltd. über den Meta Pixel, zur Messung der Werbewirksamkeit. Ohne Ihre Zustimmung findet keine Datenübermittlung an Meta statt.</p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2>6. Cookies</h2>
    <div>
      <table>
        <tr><th>Kategorie</th><th>Zweck</th><th>Anbieter</th></tr>
        <tr>
          <td>Essenziell (immer aktiv)</td>
          <td>Speichert Ihre Cookie-Auswahl und ein temporäres lokales Backup Ihrer Formulareingaben in Ihrem Browser (localStorage), damit die Seite funktioniert.</td>
          <td>Apex Beauty</td>
        </tr>
        <tr>
          <td>Marketing / Tracking (nur mit Zustimmung)</td>
          <td>Meta Pixel — misst Seitenaufrufe und Formularabsendungen zur Optimierung von Werbeanzeigen.</td>
          <td>Meta Platforms Ireland Ltd.</td>
        </tr>
      </table>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2>7. Ihre Rechte</h2>
    <div>
      <p>Nach der DSGVO haben Sie das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit und Widerspruch gegen die Verarbeitung Ihrer Daten. Ihre Einwilligung zu Marketing-Cookies können Sie jederzeit über den Link „Cookie-Einstellungen" unten auf jeder Seite widerrufen. Sie haben außerdem das Recht, sich bei einer Datenschutz-Aufsichtsbehörde zu beschweren (in Österreich: die Datenschutzbehörde, www.dsb.gv.at).</p>
      <p>Um eines dieser Rechte auszuüben, kontaktieren Sie uns unter <a href="mailto:privacy@apexbeauty.at">privacy@apexbeauty.at</a>.</p>
    </div>
  </div>

  </div>

  <a class="back-link" href="index.php" data-de="← Zurück zur Startseite" data-en="← Back to homepage" data-fr="← Retour à l'accueil" data-nl="← Terug naar homepage" data-it="← Torna alla home" data-tr="← Ana Sayfaya Dön">← Zurück zur Startseite</a>
</div>

<script nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>">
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
    document.querySelectorAll('.lang-switch-menu button').forEach(function (s) {
      var isActive = s.getAttribute('data-lang') === lang;
      s.className = isActive ? 'active' : 'inactive';
    });
    document.querySelectorAll('.lang-switch-current').forEach(function (s) {
      s.textContent = lang.toUpperCase();
    });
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
  (function () {
    var toggle = document.getElementById('langSwitchToggle');
    var ls = document.getElementById('langSwitch');
    if (!toggle || !ls) return;
    toggle.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = ls.classList.toggle('open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (ls.classList.contains('open') && !ls.contains(e.target)) {
        ls.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { ls.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); }
    });
  })();

  function trackWhatsAppContact() {
    if (window.__apexPixel) window.__apexPixel.track('Contact');
  }
</script>

<a class="whatsapp-fab" href="<?= htmlspecialchars(APEX_WHATSAPP_LINK, ENT_QUOTES) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" data-click="whatsapp">
  <svg viewBox="0 0 32 32" fill="#fff" aria-hidden="true"><path d="M16.004 3C9.373 3 4 8.373 4 15.004c0 2.386.7 4.61 1.902 6.478L4 29l7.72-1.865a11.94 11.94 0 0 0 4.284.788h.001C22.635 27.923 28 22.55 28 15.918 28 9.287 22.635 3 16.004 3zm0 21.9h-.001a9.9 9.9 0 0 1-5.05-1.383l-.362-.215-4.583 1.107 1.128-4.47-.236-.376a9.86 9.86 0 0 1-1.516-5.263c0-5.468 4.45-9.917 9.923-9.917 2.65 0 5.14 1.033 7.014 2.909a9.85 9.85 0 0 1 2.905 7.019c0 5.468-4.45 9.589-9.222 9.589z"/><path d="M21.62 18.164c-.297-.148-1.758-.868-2.03-.967-.273-.099-.471-.148-.669.149-.198.297-.767.966-.94 1.164-.173.198-.347.223-.644.075-.297-.149-1.254-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.058-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.148-.174.198-.298.297-.496.099-.198.05-.372-.025-.52-.074-.149-.669-1.612-.916-2.208-.242-.58-.487-.502-.669-.511l-.57-.01c-.198 0-.52.074-.792.372-.273.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.148.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.873.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
</a>

<?php include __DIR__ . '/includes/apex-ai-widget.php'; ?>

</body>
</html>
<?php echo apex_localize_output((string) ob_get_clean(), $currentLang); ?>

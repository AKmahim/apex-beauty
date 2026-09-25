<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/content.php';
require_once __DIR__ . '/includes/site-config.php';
require_once __DIR__ . '/includes/i18n.php';
require_once __DIR__ . '/includes/seo.php';
// /prices.php and /prices are the same page; keep one URL.
apex_canonical_redirect();
$currentLang = apex_current_lang();
// The optional copy the admin panel can carry. Every statutory field below
// comes from includes/site-config.php instead, because an Impressum is a
// legal document: it belongs in version control where a change is reviewable,
// not behind a login where it can be edited without a trace.
$cmsImpressum = apex_get_page_content('impressum') ?? [];
// Title, description, share image and the Google visibility switch are edited
// in the admin panel under Website content > Search engine listing; the
// fallbacks live in includes/seo.php.
$seoPage = 'impressum';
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
  <h1>Impressum</h1>
  <p class="ph-updated" data-de="Offenlegung gemäß § 5 E-Commerce-Gesetz und § 25 Mediengesetz." data-en="Disclosure under section 5 of the Austrian E-Commerce Act and section 25 of the Media Act." data-fr="Informations légales conformément au droit autrichien." data-nl="Wettelijke informatie conform het Oostenrijkse recht." data-it="Informazioni legali ai sensi del diritto austriaco." data-tr="Avusturya hukuku uyarınca yasal bilgiler.">Offenlegung gemäß § 5 E-Commerce-Gesetz und § 25 Mediengesetz.</p>

  <div class="ph-legal-list">

  <div class="ph-legal-item">
    <h2 data-de="Medieninhaber und Diensteanbieter" data-en="Media owner and service provider" data-fr="Propriétaire et prestataire" data-nl="Media-eigenaar en dienstverlener" data-it="Titolare e fornitore del servizio" data-tr="Medya sahibi ve hizmet sağlayıcı">Medieninhaber und Diensteanbieter</h2>
    <div>
      <p><strong><?= htmlspecialchars(APEX_BUSINESS_LEGAL_NAME) ?></strong><br>
      <?= htmlspecialchars(APEX_ADDRESS_STREET) ?><br>
      <?= htmlspecialchars(APEX_ADDRESS_POSTAL_CODE . ' ' . APEX_ADDRESS_CITY) ?><br>
      <?= htmlspecialchars(APEX_ADDRESS_COUNTRY_NAME) ?></p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2 data-de="Kontakt" data-en="Contact" data-fr="Contact" data-nl="Contact" data-it="Contatti" data-tr="İletişim">Kontakt</h2>
    <div>
      <p>Telefon: <a href="tel:<?= htmlspecialchars(APEX_WHATSAPP_E164, ENT_QUOTES) ?>"><?= htmlspecialchars(APEX_WHATSAPP_DISPLAY) ?></a><br>
      E-Mail: <a href="mailto:<?= htmlspecialchars(APEX_IMPRESSUM_EMAIL, ENT_QUOTES) ?>"><?= htmlspecialchars(APEX_IMPRESSUM_EMAIL) ?></a></p>
    </div>
  </div>

<?php
// Every statutory line below is printed only when it has been filled in.
// A half-finished Impressum with visible blanks would be both non-compliant
// and worse-looking than one that simply lists what is known so far.
$impressumRows = [
    ['Unternehmensgegenstand', APEX_IMPRESSUM_PURPOSE],
    ['Geschäftsführung', APEX_IMPRESSUM_MANAGEMENT],
    ['Firmenbuchnummer', APEX_IMPRESSUM_COMPANY_REGISTER],
    ['Firmenbuchgericht', APEX_IMPRESSUM_REGISTER_COURT],
    ['UID-Nummer', APEX_IMPRESSUM_VAT_ID],
    ['Kammerzugehörigkeit', APEX_IMPRESSUM_CHAMBER],
    ['Aufsichtsbehörde / Gewerbebehörde', APEX_IMPRESSUM_AUTHORITY],
    ['Anwendbare Rechtsvorschriften', APEX_IMPRESSUM_PROFESSIONAL_LAW],
];
$impressumRows = array_values(array_filter($impressumRows, static fn(array $r): bool => trim($r[1]) !== ''));
if ($impressumRows !== []):
?>
  <div class="ph-legal-item">
    <h2 data-de="Unternehmensangaben" data-en="Company details" data-fr="Informations sur la société" data-nl="Bedrijfsgegevens" data-it="Dati aziendali" data-tr="Şirket bilgileri">Unternehmensangaben</h2>
    <div>
      <?php foreach ($impressumRows as [$label, $value]): ?>
      <p><strong><?= htmlspecialchars($label) ?>:</strong> <?= htmlspecialchars($value) ?></p>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

  <div class="ph-legal-item">
    <h2 data-de="Ärztliche Leitung" data-en="Medical director" data-fr="Direction médicale" data-nl="Medische leiding" data-it="Direzione medica" data-tr="Tıbbi sorumlu">Ärztliche Leitung</h2>
    <div>
      <p><?= htmlspecialchars(APEX_PHYSICIAN_NAME) ?>. Die Behandlung selbst findet in der Partnerklinik in Istanbul statt; Beratung und Nachsorge erfolgen in Österreich, Deutschland und der Schweiz. Mehr dazu auf der <a href="<?= htmlspecialchars(apex_lang_base(), ENT_QUOTES) ?>/doctor">Arztseite</a>.</p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2 data-de="Online-Streitbeilegung" data-en="Online dispute resolution" data-fr="Règlement en ligne des litiges" data-nl="Onlinegeschillenbeslechting" data-it="Risoluzione delle controversie online" data-tr="Çevrim içi uyuşmazlık çözümü">Online-Streitbeilegung</h2>
    <div>
      <p>Die Europäische Kommission stellt eine Plattform zur Online-Streitbeilegung bereit: <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener noreferrer">ec.europa.eu/consumers/odr</a>. Wir sind weder verpflichtet noch bereit, an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.</p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2 data-de="Haftung für Inhalte und Links" data-en="Liability for content and links" data-fr="Responsabilité du contenu et des liens" data-nl="Aansprakelijkheid voor inhoud en links" data-it="Responsabilità per contenuti e link" data-tr="İçerik ve bağlantı sorumluluğu">Haftung für Inhalte und Links</h2>
    <div>
      <p>Die Inhalte dieser Website werden mit Sorgfalt erstellt. Medizinische Informationen sind allgemeiner Natur und ersetzen kein persönliches ärztliches Beratungsgespräch; Ergebnisse einer Haartransplantation sind individuell verschieden.</p>
      <p>Für Inhalte externer Websites, auf die wir verlinken, ist ausschließlich deren jeweiliger Betreiber verantwortlich. Das gilt auch für die auf der <a href="<?= htmlspecialchars(apex_lang_base(), ENT_QUOTES) ?>/press">Presseseite</a> verlinkten Veröffentlichungen.</p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2 data-de="Urheberrecht" data-en="Copyright" data-fr="Droit d'auteur" data-nl="Auteursrecht" data-it="Diritto d'autore" data-tr="Telif hakkı">Urheberrecht</h2>
    <div>
      <p>Texte, Bilder und Grafiken dieser Website sind urheberrechtlich geschützt. Eine Verwendung außerhalb der gesetzlich erlaubten Fälle bedarf unserer vorherigen Zustimmung.</p>
    </div>
  </div>

  <div class="ph-legal-item">
    <h2 data-de="Datenschutz" data-en="Data protection" data-fr="Protection des données" data-nl="Gegevensbescherming" data-it="Protezione dei dati" data-tr="Veri koruma">Datenschutz</h2>
    <div>
      <p>Wie wir personenbezogene Daten verarbeiten, steht in der <a href="<?= htmlspecialchars(apex_lang_base(), ENT_QUOTES) ?>/privacy">Datenschutzerklärung</a>.</p>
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

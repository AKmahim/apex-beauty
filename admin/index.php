<?php
declare(strict_types=1);

// The panel is a static shell that talks to /api, so it required nothing and
// therefore got none of the site-wide hardening. Bootstrapping it here sends
// the same headers as every other page, plus two this page in particular
// needs: never cached, never indexed.
require_once __DIR__ . '/../includes/bootstrap.php';
apex_no_store();
header('X-Robots-Tag: noindex, nofollow');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apex Beauty — Leads Admin</title>
<meta name="robots" content="noindex, nofollow">
<style nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>">
  :root {
    --blue-600: #2563eb;
    --blue-700: #1d4ed8;
    --blue-900: #1e3a5f;
    --teal-500: #0ea5e9;
    --ink: #0f2027;
    --ink-soft: #45596a;
    --paper: #f7fafd;
    --line: #dbe6f2;
  }
  * { box-sizing: border-box; }
  body {
    margin: 0;
    font-family: -apple-system, BlinkMacSystemFont, "Inter", "Segoe UI", sans-serif;
    background: var(--paper);
    color: var(--ink);
  }

  /* ---- Login screen ---- */
  #loginScreen {
    min-height: 100vh; display: flex; align-items: center; justify-content: center;
    background: linear-gradient(160deg, var(--blue-900), #0b1524);
  }
  .login-card {
    width: 320px; background: #fff; border-radius: 16px; padding: 32px;
    box-shadow: 0 30px 60px -20px rgba(0,0,0,0.5);
  }
  .login-card h1 { font-size: 18px; margin: 0 0 4px; }
  .login-card p { font-size: 13px; color: var(--ink-soft); margin: 0 0 20px; }
  .login-card input {
    width: 100%; padding: 11px 12px; border: 1.5px solid var(--line); border-radius: 10px;
    font-size: 14px; margin-bottom: 12px;
  }
  .login-card button {
    width: 100%; padding: 11px; border: none; border-radius: 10px; cursor: pointer;
    background: var(--blue-600); color: #fff; font-weight: 700; font-size: 14px;
  }
  .login-card button:hover { background: var(--blue-700); }
  .login-error { color: #dc2626; font-size: 13px; margin: 0 0 12px; display: none; }

  /* ---- Dashboard ---- */
  #dashboard { display: none; max-width: 1280px; margin: 0 auto; padding: 24px 24px 60px; }
  .db-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
  .db-header h1 { font-size: 20px; margin: 0; }
  .db-header .sub { font-size: 12.5px; color: var(--ink-soft); }
  #logoutBtn {
    border: 1.5px solid var(--line); background: #fff; padding: 8px 14px; border-radius: 9px;
    cursor: pointer; font-size: 13px; font-weight: 600; color: var(--ink);
  }
  #logoutBtn:hover { border-color: var(--blue-600); color: var(--blue-600); }

  .stat-cards { display: grid; grid-template-columns: repeat(6, 1fr); gap: 12px; margin-bottom: 20px; }
  .stat-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 14px 16px; }
  .stat-card .n { font-size: 24px; font-weight: 800; color: var(--blue-700); display: flex; align-items: baseline; gap: 6px; }
  .stat-card .l { font-size: 12px; color: var(--ink-soft); margin-top: 2px; }
  .stat-card .delta { font-size: 11.5px; font-weight: 700; }
  .stat-card .delta.up { color: #16a34a; }
  .stat-card .delta.down { color: #dc2626; }
  .stat-card .delta.flat { color: var(--ink-soft); }

  .trend-card {
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px 8px; margin-bottom: 20px;
  }
  .trend-card h3 { font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; color: var(--ink-soft); margin: 0 0 4px; }
  .trend-card .sub { font-size: 11.5px; color: var(--ink-soft); margin-bottom: 10px; }
  .trend-card .chart-wrap { height: 200px; position: relative; }

  .breakdown-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 24px; }
  .breakdown-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 14px 16px; }
  .breakdown-card h3 { font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; color: var(--ink-soft); margin: 0 0 10px; }
  .breakdown-card .chart-wrap { height: 170px; position: relative; }
  .breakdown-card .chart-wrap.donut { height: 150px; }
  .bd-empty { font-size: 12.5px; color: var(--ink-soft); }

  .insights-card {
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; margin-bottom: 20px;
  }
  .insights-card h3 { font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; color: var(--ink-soft); margin: 0 0 10px; }
  .insights-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px; }
  .insights-list li {
    font-size: 13.5px; color: var(--ink); padding: 9px 12px; border-radius: 8px; background: #f7fafd;
    border-left: 3px solid var(--teal-500);
  }
  .insights-list li.insufficient { border-left-color: var(--line); color: var(--ink-soft); font-style: italic; }

  .suggestions-card {
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; margin-bottom: 20px;
  }
  .suggestions-card h3 { font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; color: var(--ink-soft); margin: 0 0 10px; }
  .suggestions-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px; }
  .suggestions-list li {
    display: flex; align-items: flex-start; gap: 10px;
    font-size: 13.5px; color: var(--ink); padding: 9px 12px; border-radius: 8px; background: #f7fafd;
    border-left: 3px solid var(--ink-soft);
  }
  .suggestions-list li.kind-risk { border-left-color: #dc2626; }
  .suggestions-list li.kind-opportunity { border-left-color: #16a34a; }
  .suggestions-list li.kind-operational { border-left-color: var(--teal-500); }
  .suggestions-list .badge {
    flex: none; font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.02em;
    padding: 2px 7px; border-radius: 5px; white-space: nowrap; margin-top: 1px;
  }
  .suggestions-list li.priority-high .badge { background: #fee2e2; color: #b91c1c; }
  .suggestions-list li.priority-medium .badge { background: #fef3c7; color: #92400e; }
  .suggestions-list li.priority-low .badge { background: #eef3fa; color: var(--ink-soft); }
  .suggestions-list li.suggestions-empty { border-left-color: var(--line); color: var(--ink-soft); font-style: italic; }

  .forecast-card .chart-wrap { height: 220px; position: relative; }
  .forecast-summary { font-size: 13px; color: var(--ink); background: #f7fafd; border-radius: 8px; padding: 8px 12px; margin-top: 10px; }

  .anomalies-card {
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; margin-bottom: 20px;
  }
  .anomalies-card h3 { font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; color: var(--ink-soft); margin: 0 0 10px; }
  .anomalies-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 6px; }
  .anomalies-list li {
    display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--ink);
    padding: 7px 10px; border-radius: 7px; background: #f7fafd;
  }
  .anomalies-list .badge {
    flex: none; font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.02em;
    padding: 2px 7px; border-radius: 5px;
  }
  .anomalies-list li.spike .badge { background: #dcfce7; color: #15803d; }
  .anomalies-list li.drop .badge { background: #fee2e2; color: #b91c1c; }
  .anomalies-list li.anomalies-empty { background: transparent; color: var(--ink-soft); font-style: italic; }

  .status-select {
    padding: 5px 8px; border-radius: 7px; border: 1.5px solid var(--line); font-size: 12px; font-weight: 600;
    background: #fff; color: var(--ink); cursor: pointer;
  }
  .status-select.status-new { border-color: #93c5fd; color: #1d4ed8; }
  .status-select.status-contacted { border-color: #fcd34d; color: #92400e; }
  .status-select.status-converted { border-color: #86efac; color: #15803d; }
  .status-select.status-lost { border-color: #fca5a5; color: #b91c1c; }

  .toolbar {
    display: flex; flex-wrap: wrap; align-items: center; gap: 8px;
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 12px; margin-bottom: 14px;
  }
  .toolbar input, .toolbar select {
    padding: 8px 10px; border: 1.5px solid var(--line); border-radius: 8px; font-size: 13px;
  }
  .toolbar input[type="search"] { flex: 1 1 200px; min-width: 160px; }
  .toolbar button {
    padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; border: none;
  }
  .btn-primary { background: var(--blue-600); color: #fff; }
  .btn-primary:hover { background: var(--blue-700); }
  .btn-ghost { background: #fff; border: 1.5px solid var(--line) !important; color: var(--ink); }
  .btn-ghost:hover { border-color: var(--blue-600) !important; color: var(--blue-600); }
  .toolbar .spacer { flex: 1; }

  table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
  thead th {
    text-align: left; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.02em;
    color: var(--ink-soft); background: #eef3fa; padding: 10px 12px; white-space: nowrap;
  }
  tbody td { padding: 10px 12px; font-size: 13px; border-top: 1px solid var(--line); vertical-align: top; }
  tbody tr:hover { background: #f7fafd; }
  .tag { display: inline-block; background: #eaf6fe; color: #0c5c8e; border-radius: 6px; padding: 2px 7px; font-size: 11px; margin: 1px; }
  .del-btn { border: none; background: none; color: #dc2626; cursor: pointer; font-size: 12px; font-weight: 700; }
  .del-btn:hover { text-decoration: underline; }
  .empty-state { text-align: center; padding: 40px; color: var(--ink-soft); font-size: 13.5px; }

  .pagination { display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 14px; font-size: 13px; }
  .pagination button {
    padding: 6px 12px; border-radius: 7px; border: 1.5px solid var(--line); background: #fff; cursor: pointer;
  }
  .pagination button:disabled { opacity: 0.4; cursor: default; }

  @media (max-width: 980px) {
    .stat-cards { grid-template-columns: repeat(3, 1fr); }
    .breakdown-row { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 620px) {
    .stat-cards { grid-template-columns: repeat(2, 1fr); }
    .breakdown-row { grid-template-columns: 1fr; }
  }

  /* ---- Tabs ---- */
  .tabs { display: flex; gap: 4px; margin-bottom: 20px; border-bottom: 1.5px solid var(--line); }
  .tab-btn {
    border: none; background: none; padding: 10px 4px; margin-right: 20px; font-size: 14px; font-weight: 700;
    color: var(--ink-soft); cursor: pointer; border-bottom: 2.5px solid transparent; margin-bottom: -1.5px;
  }
  .tab-btn.active { color: var(--blue-700); border-bottom-color: var(--blue-600); }

  /* ---- Content panel ---- */
  .content-layout { display: flex; align-items: flex-start; gap: 18px; }
  .section-tabs {
    flex: 0 0 230px; display: flex; flex-direction: column; gap: 2px;
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 8px;
    position: sticky; top: 16px; max-height: calc(100vh - 32px); overflow-y: auto;
  }
  .section-tab-btn {
    text-align: left; border: none; background: none; padding: 10px 12px; border-radius: 8px;
    font-size: 13px; font-weight: 600; color: var(--ink-soft); cursor: pointer; line-height: 1.35;
  }
  .section-tab-btn:hover { background: #f2f6fb; color: var(--ink); }
  .section-tab-btn.active { background: var(--blue-600); color: #fff; }
  .content-editor { flex: 1; min-width: 0; }
  .lang-tabs {
    display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px;
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 8px;
  }
  .lang-tab-btn {
    border: none; background: none; padding: 7px 14px; border-radius: 999px;
    font-size: 12.5px; font-weight: 700; color: var(--ink-soft); cursor: pointer;
  }
  .lang-tab-btn:hover { background: #f2f6fb; color: var(--ink); }
  .lang-tab-btn.active { background: var(--blue-600); color: #fff; }
  .miss-dot { display: none; width: 6px; height: 6px; border-radius: 50%; background: #f59e0b; margin-left: 6px; vertical-align: middle; }
  @media (max-width: 900px) {
    .content-layout { flex-direction: column; }
    .section-tabs { position: static; flex-direction: row; overflow-x: auto; width: 100%; max-height: none; }
    .section-tab-btn { white-space: nowrap; }
  }

  .content-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 18px 20px; margin-bottom: 18px; }
  .content-card h3 { font-size: 14px; margin: 0 0 4px; }
  .content-card .sub { font-size: 12px; color: var(--ink-soft); margin: 0 0 16px; }
  .field-row { display: grid; grid-template-columns: 160px 1fr; gap: 10px; align-items: start; margin-bottom: 10px; }
  .field-row label { font-size: 12.5px; font-weight: 600; color: var(--ink-soft); padding-top: 9px; }
  .field-row input, .field-row textarea {
    width: 100%; padding: 8px 10px; border: 1.5px solid var(--line); border-radius: 8px; font-size: 13px;
    font-family: inherit; resize: vertical;
  }
  .content-save-row { display: flex; align-items: center; gap: 12px; margin-top: 6px; }
  .content-save-msg { font-size: 12.5px; color: #16a34a; opacity: 0; transition: opacity 0.2s; }
  .content-save-msg.show { opacity: 1; }

  /* A toggle has no per-language value, so it drops the label column and
     puts its caption next to the box instead of in the left gutter. */
  .field-row.toggle-row { grid-template-columns: 1fr; }
  .field-row.toggle-row label { display: flex; align-items: center; gap: 9px; padding-top: 2px; cursor: pointer; font-weight: 600; }
  .field-row.toggle-row input[type="checkbox"] { width: 16px; height: 16px; margin: 0; accent-color: var(--blue-600); cursor: pointer; }
  .char-counter { margin-top: 5px; font-size: 11px; }
  .char-counter .cc { display: inline-block; padding: 2px 8px; border-radius: 999px; font-weight: 600; }
  .char-counter .cc.ok { background: #dcfce7; color: #166534; }
  .char-counter .cc.short { background: #e0f2fe; color: #075985; }
  .char-counter .cc.over { background: #fee2e2; color: #b91c1c; }
  .char-counter .cc.empty { background: #f1f5f9; color: #64748b; }

  /* ---- Blog ---- */
  .blog-item {
    display: block; width: 100%; text-align: left; border: 0; background: transparent;
    padding: 9px 12px; border-radius: 8px; cursor: pointer; font: inherit; color: var(--ink-soft);
    font-size: 12.5px; font-weight: 600; line-height: 1.35;
  }
  .blog-item:hover { background: #f2f6fb; color: var(--ink); }
  .blog-item.active { background: var(--blue-600); color: #fff; }
  .blog-item .blog-item-meta { display: block; font-weight: 500; font-size: 11px; opacity: 0.75; margin-top: 3px; }
  .blog-badge {
    display: inline-block; font-size: 10px; font-weight: 700; text-transform: uppercase;
    letter-spacing: 0.05em; padding: 2px 6px; border-radius: 999px; margin-left: 6px; vertical-align: 1px;
  }
  .blog-badge.draft { background: #fef3c7; color: #92400e; }
  .blog-badge.published { background: #dcfce7; color: #166534; }
  .blog-item.active .blog-badge { background: rgba(255,255,255,0.22); color: #fff; }
  .blog-empty { padding: 14px 12px; font-size: 12.5px; color: var(--ink-soft); }

  .blog-toolbar-row { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 8px; }
  .blog-tool {
    border: 1.5px solid var(--line); background: #fff; border-radius: 7px; padding: 5px 10px;
    font-size: 12px; font-weight: 600; color: var(--ink-soft); cursor: pointer; font-family: inherit;
  }
  .blog-tool:hover { background: #f2f6fb; color: var(--blue-700); border-color: #b9d2ea; }
  .blog-body-area {
    width: 100%; padding: 10px 12px; border: 1.5px solid var(--line); border-radius: 8px;
    resize: vertical; min-height: 340px;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12.5px; line-height: 1.6; }
  .blog-url-preview { font-size: 11.5px; color: var(--ink-soft); margin-top: 4px; word-break: break-all; }
  .blog-danger {
    margin-left: auto; background: #fff; border: 1.5px solid #fecaca; color: #b91c1c;
    border-radius: 8px; padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit;
  }
  .blog-danger:hover { background: #fef2f2; }
  .blog-cover-preview { width: 190px; aspect-ratio: 16/9; object-fit: cover; border-radius: 10px; border: 1px solid var(--line); background: #eef5fb; }

  .list-label { font-size: 12.5px; font-weight: 600; color: var(--ink-soft); display: block; margin: 14px 0 8px; }
  .list-items { display: flex; flex-direction: column; gap: 10px; margin-bottom: 8px; }
  .list-row { position: relative; background: #fbfdff; border: 1px solid var(--line); border-radius: 10px; padding: 12px; }
  .list-row-text { display: flex; align-items: center; gap: 10px; padding: 10px 36px 10px 12px; }
  .list-row-text input { flex: 1; padding: 7px 9px; border: 1.5px solid var(--line); border-radius: 8px; font-size: 12.5px; }
  .list-row-fields { display: flex; flex-direction: column; gap: 8px; padding-right: 26px; }
  .item-field-row { display: grid; grid-template-columns: 140px 1fr; gap: 8px; align-items: start; }
  .item-field-row label { font-size: 11.5px; color: var(--ink-soft); padding-top: 7px; }
  .item-field-row input, .item-field-row textarea {
    width: 100%; padding: 7px 9px; border: 1.5px solid var(--line); border-radius: 8px; font-size: 12.5px; font-family: inherit;
  }
  .list-row-remove {
    position: absolute; top: 8px; right: 8px; border: none; background: none;
    color: #dc2626; font-size: 16px; cursor: pointer; line-height: 1;
  }
  .add-item-btn {
    border: 1.5px dashed var(--line); background: none; color: var(--ink-soft); padding: 6px 12px;
    border-radius: 8px; font-size: 12.5px; cursor: pointer; margin-top: 4px;
  }
  .add-item-btn:hover { border-color: var(--blue-600); color: var(--blue-600); }

  .media-row { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
  .media-row label { font-size: 12.5px; font-weight: 600; color: var(--ink-soft); width: 160px; flex-shrink: 0; }
  .media-preview { width: 100px; height: 60px; border-radius: 8px; border: 1.5px solid var(--line); object-fit: cover; background: #eef3fa; }
  .media-row input[type="file"] { font-size: 12px; max-width: 220px; }
  .media-upload-btn { padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; border: 1.5px solid var(--blue-600); background: #fff; color: var(--blue-600); }
  .media-upload-btn:hover { background: var(--blue-600); color: #fff; }
  .media-status { font-size: 11.5px; color: var(--ink-soft); }

  .item-media-row { display: grid; grid-template-columns: 140px 1fr; gap: 8px; align-items: center; margin-bottom: 4px; }
  .item-media-row label { font-size: 11.5px; color: var(--ink-soft); }
  .item-media-controls { display: flex; align-items: center; gap: 8px; }
  .item-media-controls .media-preview { width: 80px; height: 48px; }
  .item-media-controls input[type="file"] { font-size: 11.5px; max-width: 150px; }
  .item-media-status { font-size: 11px; color: var(--ink-soft); }

  /* ---- Admin UI language toggle (translates this dashboard's own chrome,
     separate from the site-content language tabs above) ---- */
  .admin-lang-toggle { display: flex; border: 1.5px solid var(--line); border-radius: 8px; overflow: hidden; margin-right: 10px; }
  .admin-lang-toggle button {
    border: none; background: #fff; color: var(--ink-soft); padding: 7px 12px; font-size: 12.5px; font-weight: 700; cursor: pointer;
  }
  .admin-lang-toggle button.active { background: var(--blue-600); color: #fff; }
</style>
</head>
<body>

<div id="loginScreen">
  <form class="login-card" id="loginForm">
    <h1>Apex Beauty</h1>
    <p data-i18n="login-sub">Leads admin — sign in to continue.</p>
    <p class="login-error" id="loginError" data-i18n="login-error">Incorrect password.</p>
    <input type="password" id="loginPassword" data-i18n-ph="login-password-ph" placeholder="Admin password" autocomplete="current-password" required>
    <button type="submit" data-i18n="login-submit">Sign in</button>
  </form>
</div>

<div id="dashboard">
  <div class="db-header">
    <div>
      <h1 data-i18n="header-title">Consultation leads</h1>
      <div class="sub" data-i18n="header-sub">Live submissions from the free-consultation form</div>
    </div>
    <div class="u-23">
      <div class="admin-lang-toggle" id="adminLangToggle">
        <button type="button" data-admin-lang="en" class="active">EN</button>
        <button type="button" data-admin-lang="de">DE</button>
      </div>
      <button id="logoutBtn" data-i18n="logout">Log out</button>
    </div>
  </div>

  <div class="tabs">
    <button class="tab-btn active" id="tabLeadsBtn" data-tab="leads" data-i18n="tab-leads">Leads</button>
    <button class="tab-btn" id="tabContentBtn" data-tab="content" data-i18n="tab-content">Website content</button>
    <button class="tab-btn" id="tabBlogBtn" data-tab="blog" data-i18n="tab-blog">Blog</button>
    <button class="tab-btn" id="tabPressBtn" data-tab="press" data-i18n="tab-press">Press</button>
    <button class="tab-btn" id="tabSettingsBtn" data-tab="settings" data-i18n="tab-settings">Site settings</button>
  </div>

  <div id="leadsPanel">
  <div class="stat-cards">
    <div class="stat-card"><div class="n" id="statTotal">–</div><div class="l" data-i18n="stat-total">Total leads</div></div>
    <div class="stat-card"><div class="n"><span id="stat7">–</span><span class="delta" id="stat7Delta"></span></div><div class="l" data-i18n="stat-7d">Last 7 days</div></div>
    <div class="stat-card"><div class="n" id="stat30">–</div><div class="l" data-i18n="stat-30d">Last 30 days</div></div>
    <div class="stat-card"><div class="n" id="statAvgDay">–</div><div class="l" data-i18n="stat-avgday">Avg leads / day (7d)</div></div>
    <div class="stat-card"><div class="n" id="statOptIn">–</div><div class="l" data-i18n="stat-optin">Marketing opt-ins</div></div>
    <div class="stat-card"><div class="n" id="statPhotos">–</div><div class="l" data-i18n="stat-photos">With photos uploaded</div></div>
  </div>

  <div class="insights-card">
    <h3 data-i18n="insights-title">Insights</h3>
    <ul class="insights-list" id="insightsList"></ul>
  </div>

  <div class="suggestions-card">
    <h3 data-i18n="suggestions-title">Suggestions</h3>
    <ul class="suggestions-list" id="suggestionsList"></ul>
  </div>

  <div class="trend-card forecast-card">
    <h3 data-i18n="forecast-title">Forecast</h3>
    <div class="sub" data-i18n="forecast-sub">Historical + projected daily leads, next 14 days</div>
    <div class="chart-wrap"><canvas id="chForecast"></canvas></div>
    <div class="forecast-summary" id="forecastSummary"></div>
  </div>

  <div class="anomalies-card">
    <h3 data-i18n="anomalies-title">Anomalies</h3>
    <ul class="anomalies-list" id="anomaliesList"></ul>
  </div>

  <div class="trend-card">
    <h3 data-i18n="trend-title">Leads over time</h3>
    <div class="sub" data-i18n="trend-sub">Daily submissions, last 30 days</div>
    <div class="chart-wrap"><canvas id="chTrend"></canvas></div>
  </div>

  <div class="trend-card">
    <h3 data-i18n="monthly-title">Leads per month</h3>
    <div class="sub" data-i18n="monthly-sub">Monthly submissions, last 6 months</div>
    <div class="chart-wrap"><canvas id="chMonthly"></canvas></div>
  </div>

  <div class="breakdown-row">
    <div class="breakdown-card"><h3 data-i18n="bd-procedure">By procedure</h3><div class="chart-wrap"><canvas id="chProcedure"></canvas></div></div>
    <div class="breakdown-card"><h3 data-i18n="bd-timing">By timing</h3><div class="chart-wrap"><canvas id="chTiming"></canvas></div></div>
    <div class="breakdown-card"><h3 data-i18n="bd-gender">By gender</h3><div class="chart-wrap donut"><canvas id="chGender"></canvas></div></div>
    <div class="breakdown-card"><h3 data-i18n="bd-country">By country</h3><div class="chart-wrap"><canvas id="chCountry"></canvas></div></div>
    <div class="breakdown-card"><h3 data-i18n="bd-source">By source (UTM)</h3><div class="chart-wrap"><canvas id="chSource"></canvas></div></div>
    <div class="breakdown-card"><h3 data-i18n="bd-therapy">By therapy add-on</h3><div class="chart-wrap"><canvas id="chTherapy"></canvas></div></div>
    <div class="breakdown-card"><h3 data-i18n="bd-status">By status</h3><div class="chart-wrap donut"><canvas id="chStatus"></canvas></div></div>
  </div>

  <div class="toolbar">
    <input type="search" id="fSearch" data-i18n-ph="search-ph" placeholder="Search name, email, phone…">
    <select id="fGender"><option value="" data-i18n="gender-any">Any gender</option><option value="male" data-i18n="gender-male">Male</option><option value="female" data-i18n="gender-female">Female</option></select>
    <select id="fTiming">
      <option value="" data-i18n="timing-any">Any timing</option>
      <option value="this-month" data-i18n="timing-thismonth">This month</option>
      <option value="1-3" data-i18n="timing-1-3">1–3 months</option>
      <option value="3-6" data-i18n="timing-3-6">3–6 months</option>
      <option value="6plus" data-i18n="timing-6plus">6+ months</option>
      <option value="research" data-i18n="timing-research">Just researching</option>
    </select>
    <select id="fMarketing"><option value="" data-i18n="marketing-any">Marketing: any</option><option value="true" data-i18n="marketing-in">Opted in</option><option value="false" data-i18n="marketing-out">Not opted in</option></select>
    <select id="fSource"><option value="" data-i18n="source-any">Any source</option></select>
    <select id="fStatus">
      <option value="" data-i18n="status-any">Any status</option>
      <option value="new" data-i18n="status-new">New</option>
      <option value="contacted" data-i18n="status-contacted">Contacted</option>
      <option value="converted" data-i18n="status-converted">Converted</option>
      <option value="lost" data-i18n="status-lost">Lost</option>
    </select>
    <input type="date" id="fFrom" data-i18n-title="from-date" title="From date">
    <input type="date" id="fTo" data-i18n-title="to-date" title="To date">
    <button class="btn-ghost" id="resetBtn" data-i18n="reset-btn">Reset</button>
    <span class="spacer"></span>
    <button class="btn-primary" id="exportBtn" data-i18n="export-btn">⬇ Export CSV</button>
  </div>

  <div id="tableWrap">
    <table>
      <thead>
        <tr>
          <th data-i18n="th-submitted">Submitted</th><th data-i18n="th-name">Name</th><th data-i18n="th-email">Email</th><th data-i18n="th-phone">Phone</th><th data-i18n="th-country">Country</th>
          <th data-i18n="th-gender">Gender</th><th data-i18n="th-procedures">Procedures</th><th data-i18n="th-therapies">Therapies</th><th data-i18n="th-timing">Timing</th><th data-i18n="th-source">Source</th><th data-i18n="th-marketing">Marketing</th><th data-i18n="th-photos">Photos</th><th data-i18n="th-status">Status</th><th></th>
        </tr>
      </thead>
      <tbody id="leadsBody"></tbody>
    </table>
    <div class="empty-state u-03" id="emptyState" data-i18n="empty-state">No leads match these filters yet.</div>
  </div>

  <div class="pagination">
    <button id="prevPage" data-i18n="prev-page">← Prev</button>
    <span id="pageInfo">Page 1</span>
    <button id="nextPage" data-i18n="next-page">Next →</button>
  </div>
  </div>

  <div class="u-03" id="contentPanel">
    <div class="toolbar">
      <label class="u-24" data-i18n="page-label">Page:</label>
      <select id="cPageSelect"></select>
      <span class="sub u-09" data-i18n="content-hint">Edits save immediately and appear on the live site on next page load.</span>
    </div>
    <div class="content-layout">
      <div class="section-tabs" id="cSectionTabs"></div>
      <div class="content-editor">
        <div class="lang-tabs" id="cLangTabs"></div>
        <div id="cSections"></div>
      </div>
    </div>
  </div>

  <div class="u-03" id="settingsPanel">
    <div class="content-card" id="settingsCard">
      <h3 data-i18n="settings-title">Site settings</h3>
      <div class="sub" data-i18n="settings-sub">Verification codes and tracking IDs. These apply to every page.</div>
      <div id="settingsFields"></div>
      <div class="content-save-row">
        <button class="btn-primary" id="settingsSaveBtn" data-i18n="settings-save">Save settings</button>
        <span class="content-save-msg" id="settingsSaveMsg" data-i18n="saved">Saved</span>
      </div>
    </div>
  </div>

  <div class="u-03" id="blogPanel">
    <div class="toolbar">
      <button class="btn-primary" id="blogNewBtn" data-i18n="blog-new">New article</button>
      <span class="sub u-09" data-i18n="blog-hint">Drafts stay invisible on the site. Publishing adds the article to the blog, the sitemap and llms.txt.</span>
    </div>
    <div class="content-layout">
      <div class="section-tabs" id="blogList"></div>
      <div class="content-editor">
        <div class="lang-tabs" id="blogLangTabs"></div>
        <div id="blogEditor"></div>
      </div>
    </div>
  </div>

  <div class="u-03" id="pressPanel">
    <div class="toolbar">
      <button class="btn-primary" id="pressNewBtn" data-i18n="press-new">New press entry</button>
      <span class="sub u-09" data-i18n="press-hint">Links to articles published elsewhere. Drafts stay hidden; publishing adds the entry to the press page in every language you have written a headline for.</span>
    </div>
    <div class="content-layout">
      <div class="section-tabs" id="pressList"></div>
      <div class="content-editor">
        <div class="lang-tabs" id="pressLangTabs"></div>
        <div id="pressEditor"></div>
      </div>
    </div>
  </div>
</div>

<!-- Self-hosted: a CDN script is code a third party can change after you
     have reviewed it, and the admin panel is the highest-value page here. -->
<link rel="stylesheet" href="<?= htmlspecialchars(apex_asset('assets/apex-utilities.css'), ENT_QUOTES) ?>">
<style nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>">
  /* Shown only when a dashboard request fails. */
  .panel-error { margin: 0 0 16px; padding: 12px 14px; border-radius: 10px;
    background: #fef2f2; border: 1px solid #fecaca; color: #991b1b;
    font-size: 13.5px; font-weight: 600; }
</style>

<script src="/assets/vendor/chart-4.4.4.umd.min.js" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
<script src="/admin/admin.js" nonce="<?= htmlspecialchars(apex_csp_nonce(), ENT_QUOTES) ?>"></script>
</body>
</html>

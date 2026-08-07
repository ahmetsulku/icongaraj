<?php
require_once __DIR__ . '/config.php';

$settings   = site_settings();
$brands     = all_brands();
$services   = all_services();
$page_title = $page_title ?? $settings['meta_title'] ?? 'ICON Garaj';
$page_desc  = $page_desc  ?? $settings['meta_description'] ?? '';
$active     = $active     ?? '';
$logo       = logo_src();

$svc_icons = [
  'periyodik-bakim' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
  'agir-bakim'      => '<path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>',
  'sanziman'        => '<circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/>',
  'on-takim'        => '<circle cx="5" cy="17" r="3"/><circle cx="19" cy="17" r="3"/><path d="M3 17H2l1-8h3l1-4h8l1 4h3l1 8h-1M9 17h6"/>',
  'motor'           => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/><line x1="12" y1="12" x2="12" y2="16"/><line x1="10" y1="14" x2="14" y2="14"/>',
  'turbo'           => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
];

/** Logo bloğu — admin'den logo yüklenmişse görsel, yoksa tipografik logo. */
function icon_logo_block(array $settings, string $logo, bool $footer = false): string {
    if ($logo !== '') {
        return '<img src="' . e($logo) . '" alt="' . e($settings['site_name'] ?? 'ICON Garaj') . '" class="logo-img' . ($footer ? ' ft' : '') . '"/>';
    }
    return '<div class="logo-diamond"><span>IC</span></div>'
         . '<div class="logo-words"><strong>' . e(mb_strtoupper($settings['site_name'] ?? 'ICON GARAJ'))
         . '</strong><em>' . e($settings['site_tagline'] ?? '') . '</em></div>';
}
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>"/>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>"/>
</head>
<body>

<!-- ══════════════════════ HEADER ══════════════════════ -->
<header id="hdr">
  <a href="<?= e(url('index.php')) ?>" class="logo"><?= icon_logo_block($settings, $logo) ?></a>

  <nav class="nav">
    <div class="nav-item"><a href="<?= e(url('index.php')) ?>" class="<?= $active === 'home' ? 'act' : '' ?>">Ana Sayfa</a></div>

    <div class="nav-item">
      <span class="<?= $active === 'services' ? 'act' : '' ?>">Hizmetler <span class="nav-chevron"></span></span>
      <div class="nav-drop">
        <?php foreach ($services as $s): ?>
        <a href="<?= e(service_url($s['slug'])) ?>">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $svc_icons[$s['slug']] ?? '<circle cx="12" cy="12" r="10"/>' ?></svg>
          <?= e($s['name']) ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="nav-item">
      <span class="<?= $active === 'brands' ? 'act' : '' ?>">Markalar <span class="nav-chevron"></span></span>
      <div class="nav-drop">
        <?php foreach ($brands as $b): ?>
        <a href="<?= e(brand_url($b['slug'])) ?>"><?= e($b['name']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="nav-item"><a href="<?= e(url('fiyatlar.php')) ?>" class="<?= $active === 'prices' ? 'act' : '' ?>">Fiyatlar</a></div>
    <div class="nav-item"><a href="<?= e(url('hakkimizda.php')) ?>" class="<?= $active === 'about' ? 'act' : '' ?>">Hakkımızda</a></div>
    <div class="nav-item"><a href="<?= e(url('iletisim.php')) ?>" class="<?= $active === 'contact' ? 'act' : '' ?>">İletişim</a></div>
  </nav>

  <button type="button" class="hdr-cta js-appt">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Randevu Al
  </button>
  <div class="burger" id="burger" role="button" aria-label="Menü" aria-expanded="false" tabindex="0"><span></span><span></span><span></span></div>
</header>

<!-- ══════════════════════ MOBILE NAV ══════════════════════ -->
<nav id="mnav" aria-hidden="true">
  <a href="<?= e(url('index.php')) ?>" class="mnav-link <?= $active === 'home' ? 'act' : '' ?>">Ana Sayfa</a>

  <div class="mnav-group">
    <button type="button">Hizmetler <span class="nav-chevron"></span></button>
    <div class="mnav-sub">
      <?php foreach ($services as $s): ?>
      <a href="<?= e(service_url($s['slug'])) ?>"><?= e($s['name']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="mnav-group">
    <button type="button">Markalar <span class="nav-chevron"></span></button>
    <div class="mnav-sub">
      <?php foreach ($brands as $b): ?>
      <a href="<?= e(brand_url($b['slug'])) ?>"><?= e($b['name']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <a href="<?= e(url('fiyatlar.php')) ?>" class="mnav-link <?= $active === 'prices' ? 'act' : '' ?>">Fiyatlar</a>
  <a href="<?= e(url('hakkimizda.php')) ?>" class="mnav-link <?= $active === 'about' ? 'act' : '' ?>">Hakkımızda</a>
  <a href="<?= e(url('iletisim.php')) ?>" class="mnav-link <?= $active === 'contact' ? 'act' : '' ?>">İletişim</a>

  <button type="button" class="btn-gold mnav-cta js-appt">Randevu Al</button>
</nav>

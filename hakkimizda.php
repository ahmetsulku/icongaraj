<?php
require_once __DIR__ . '/config.php';

$settings = site_settings();
$brands   = all_brands();
$services = all_services();
$ap       = $settings['about_page'] ?? [];
$about    = $settings['about'] ?? [];
$stats    = $settings['stats'] ?? [];

$page_title = $ap['meta_title'] ?? 'Hakkımızda — ICON Garaj';
$page_desc  = $ap['meta_description'] ?? '';
$active     = 'about';

$arrow_svg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';

include __DIR__ . '/header.php';
?>

<!-- ══════════════════════ HERO ══════════════════════ -->
<section id="page-hero">
  <div class="slide-bg" style="background-image:url('<?= e($ap['hero_image'] ?? '') ?>')"></div>
  <div class="slide-ov"></div>
  <div class="h-grid"></div>
  <div class="scanline"></div>
  <div class="slide-cnt">
    <div class="crumb"><a href="<?= e(url('index.php')) ?>">Ana Sayfa</a><span>/</span>Hakkımızda</div>
    <div class="s-eye"><span class="s-eye-line"></span><?= e($settings['site_name'] ?? '') ?> — <?= e($settings['established'] ?? '') ?></div>
    <h1 class="s-title"><?= e_html($ap['hero_title'] ?? 'HAKKIMIZDA') ?></h1>
    <p class="s-desc"><?= e($about['paragraph2'] ?? '') ?></p>
    <div class="s-btns">
      <button type="button" class="btn-gold js-appt" style="border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
      <a href="<?= e(url('iletisim.php')) ?>" class="btn-line">Bize Ulaşın</a>
    </div>
  </div>
</section>

<!-- ══════════════════════ HİKÂYE ══════════════════════ -->
<section class="about-story">
  <div>
    <div class="sec-eye">Kimiz?</div>
    <h2 class="sec-h"><?= e(mb_strtoupper($ap['story_title'] ?? 'HİKÂYEMİZ')) ?></h2>
    <div class="models" style="margin-top:26px">
      <?php foreach ($brands as $b): ?>
      <a href="<?= e(brand_url($b['slug'])) ?>" class="model-chip"><?= e($b['name']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <div>
    <?php foreach (($ap['story'] ?? []) as $p): ?>
    <p><?= e($p) ?></p>
    <?php endforeach; ?>
    <ul class="about-feats" style="margin-top:28px">
      <?php foreach (($about['features'] ?? []) as $f): ?>
      <li style="color:var(--snow)"><?= e($f) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ══════════════════════ STATS ══════════════════════ -->
<div id="stats">
  <?php foreach ($stats as $st): ?>
  <div class="stat">
    <div class="stat-num"><?= e($st['num']) ?><?php if (!empty($st['sup'])): ?><sup><?= e($st['sup']) ?></sup><?php endif; ?></div>
    <div class="stat-lbl"><?= e($st['label']) ?></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- ══════════════════════ DEĞERLER ══════════════════════ -->
<div class="values">
  <?php foreach (($ap['values'] ?? []) as $v): ?>
  <div class="value">
    <h4><?= e($v['title']) ?></h4>
    <p><?= e($v['text']) ?></p>
  </div>
  <?php endforeach; ?>
</div>

<!-- ══════════════════════ SÜREÇ — LIGHT ══════════════════════ -->
<section class="process">
  <div class="sec-eye">Süreç</div>
  <h2 class="sec-h dark"><?= e(mb_strtoupper($ap['process_title'] ?? 'NASIL ÇALIŞIYORUZ')) ?></h2>
  <div class="steps">
    <?php foreach (($ap['process'] ?? []) as $st): ?>
    <div class="step">
      <div class="step-no"><?= e($st['no']) ?></div>
      <div>
        <h4><?= e($st['title']) ?></h4>
        <p><?= e($st['text']) ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══════════════════════ ATÖLYE & EKİPMAN ══════════════════════ -->
<section class="equip">
  <div class="sec-eye">Altyapı</div>
  <h2 class="sec-h"><?= e(mb_strtoupper($ap['equipment_title'] ?? 'ATÖLYE & EKİPMAN')) ?></h2>
  <div class="equip-grid">
    <?php foreach (($ap['equipment'] ?? []) as $eq): ?>
    <div class="exp-item"><?= e($eq) ?></div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══════════════════════ HİZMETLER ══════════════════════ -->
<section id="services" style="padding-top:0">
  <div class="sec-head">
    <div>
      <div class="sec-eye">Ne Yapıyoruz</div>
      <h2 class="sec-h">HİZMETLERİMİZ</h2>
    </div>
    <a href="<?= e(url('fiyatlar.php')) ?>" class="see-all">Fiyat Listesi <?= $arrow_svg ?></a>
  </div>
  <div class="svc-grid">
    <?php foreach ($services as $s): ?>
    <a class="svc-card" href="<?= e(service_url($s['slug'])) ?>">
      <img class="svc-img" src="<?= e($s['image']) ?>" alt="<?= e($s['name']) ?>"/>
      <p class="svc-n"><?= e($s['no']) ?> — <?= e($s['category']) ?></p>
      <h3 class="svc-name"><?= e($s['name']) ?></h3>
      <p class="svc-desc"><?= e($s['short_desc']) ?></p>
      <svg class="svc-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══════════════════════ CTA ══════════════════════ -->
<section id="cta">
  <div class="cta-t">
    <div class="sec-eye">Tanışalım</div>
    <h2 class="sec-h">ATÖLYEMİZE BEKLERİZ</h2>
    <p><?= e($settings['address'] ?? '') ?> · <?= e($settings['working_hours'] ?? '') ?></p>
  </div>
  <div class="cta-a">
    <button type="button" class="btn-gold js-appt" style="padding:15px 38px;font-size:11.5px;border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
    <a href="<?= e(url('iletisim.php')) ?>" class="btn-line" style="padding:14px 28px">Yol Tarifi</a>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>

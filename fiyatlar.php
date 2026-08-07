<?php
require_once __DIR__ . '/config.php';

$settings = site_settings();
$brands   = all_brands();
$services = all_services();
$prices   = price_data();
$pp       = $settings['prices_page'] ?? [];

$page_title = $pp['meta_title'] ?? 'Fiyat Listesi — ICON Garaj';
$page_desc  = $pp['meta_description'] ?? '';
$active     = 'prices';

$arrow_svg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';

include __DIR__ . '/header.php';
?>

<!-- ══════════════════════ HERO ══════════════════════ -->
<section id="page-hero">
  <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1625047509168-a7026f36de04?w=1800&q=80&auto=format&fit=crop')"></div>
  <div class="slide-ov"></div>
  <div class="h-grid"></div>
  <div class="scanline"></div>
  <div class="slide-cnt">
    <div class="crumb"><a href="<?= e(url('index.php')) ?>">Ana Sayfa</a><span>/</span>Fiyatlar</div>
    <div class="s-eye"><span class="s-eye-line"></span>Fiyat Listesi</div>
    <h1 class="s-title"><?= e_html($pp['hero_title'] ?? 'FİYATLAR') ?></h1>
    <p class="s-desc"><?= e($pp['intro'] ?? '') ?></p>
    <div class="s-btns">
      <button type="button" class="btn-gold js-appt" style="border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
      <a href="<?= e(wa_link('Merhaba, aracım için fiyat bilgisi almak istiyorum.')) ?>" target="_blank" rel="noopener" class="btn-line">WhatsApp'tan Fiyat Sor</a>
    </div>
  </div>
</section>

<!-- ══════════════════════ TÜM MARKALAR — FİYAT TABLOLARI ══════════════════════ -->
<section id="prices">
  <?php $tabsData = $prices['tabs'] ?? []; $first = $tabsData[0] ?? null; ?>
  <div class="price-intro">
    <div class="sec-eye">Şeffaf Fiyatlandırma</div>
    <h2 class="sec-h dark" id="price-title"><?= $first ? e_html($first['title']) : 'FİYATLAR' ?></h2>
    <p id="price-intro-text"><?= $first ? e($first['intro']) : '' ?></p>
  </div>

  <div class="brand-tabs">
    <?php foreach ($tabsData as $i => $t): ?>
    <button class="btab<?= $i === 0 ? ' on' : '' ?>"
            data-brand="<?= e($t['brand']) ?>"
            data-title="<?= e($t['title']) ?>"
            data-intro="<?= e($t['intro']) ?>"><?= e($t['label']) ?></button>
    <?php endforeach; ?>
  </div>

  <?php foreach ($tabsData as $i => $t): ?>
  <div class="tbl-wrap price-panel" id="<?= e($t['brand']) ?>" data-brand="<?= e($t['brand']) ?>"<?= $i > 0 ? ' style="display:none"' : '' ?>>
    <table class="ptbl">
      <thead>
        <tr>
          <th>Bakım Paketi</th>
          <?php foreach ($t['columns'] as $col): ?><th><?= e($col) ?></th><?php endforeach; ?>
          <th>Periyot</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($t['rows'] as $row): ?>
        <tr>
          <td><?= e($row['name']) ?></td>
          <?php foreach ($row['prices'] as $p): ?><td class="pc"><?= e($p) ?></td><?php endforeach; ?>
          <td class="per"><?= e($row['period']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endforeach; ?>

  <p class="p-note"><?= nl2br(e($prices['note'] ?? '')) ?></p>
</section>

<!-- ══════════════════════ HİZMETLER ══════════════════════ -->
<section id="services">
  <div class="sec-head">
    <div>
      <div class="sec-eye">Fiyata Dahil Olan İşlemler</div>
      <h2 class="sec-h">HİZMET KAPSAMLARI</h2>
    </div>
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

<!-- ══════════════════════ SSS ══════════════════════ -->
<section class="faq">
  <div class="sec-eye">Sık Sorulan Sorular</div>
  <h2 class="sec-h">FİYATLAR HAKKINDA</h2>
  <div class="faq-list">
    <?php foreach (($pp['faq'] ?? []) as $i => $f): ?>
    <div class="faq-item<?= $i === 0 ? ' open' : '' ?>">
      <button type="button" class="faq-q"><?= e($f['q']) ?></button>
      <div class="faq-a"><p><?= e($f['a']) ?></p></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══════════════════════ CTA ══════════════════════ -->
<section id="cta">
  <div class="cta-t">
    <div class="sec-eye">Net Fiyat İçin</div>
    <h2 class="sec-h">ÜCRETSİZ ÖN MUAYENE</h2>
    <p>Şasi numaranızı iletin, aracınıza özel net fiyatı dakikalar içinde paylaşalım.</p>
  </div>
  <div class="cta-a">
    <button type="button" class="btn-gold js-appt" style="padding:15px 38px;font-size:11.5px;border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
    <a href="<?= e(tel_link()) ?>" class="btn-line" style="padding:14px 28px">Hemen Ara — <?= e($settings['phone'] ?? '') ?></a>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>

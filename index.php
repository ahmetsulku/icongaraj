<?php
require_once __DIR__ . '/config.php';

$settings = site_settings();
$brands   = all_brands();
$services = all_services();
$prices   = price_data();
$stats    = $settings['stats'] ?? [];
$about    = $settings['about'] ?? [];

$page_title = $settings['meta_title'] ?? 'ICON Garaj';
$page_desc  = $settings['meta_description'] ?? '';
$active     = 'home';

// Hero slaytları ilk 4 hizmetten üretilir
$hero_slides = array_slice($services, 0, 4);
$arrow_svg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';

include __DIR__ . '/header.php';
?>

<!-- ══════════════════════ HERO SLIDER (brand-bar artık altında) ══════════════════════ -->
<section id="hero">
  <div class="h-grid"></div>
  <div class="h-vignette"></div>
  <div class="scanline"></div>

  <?php foreach ($hero_slides as $i => $s): ?>
  <div class="slide<?= $i === 0 ? ' active' : '' ?>">
    <div class="slide-bg" style="background-image:url('<?= e($s['image']) ?>')"></div>
    <div class="slide-ov" style="background:linear-gradient(90deg,rgba(10,10,12,.92) 0%,rgba(10,10,12,.65) 50%,rgba(10,10,12,.1) 100%)"></div>
    <div class="slide-cnt">
      <div class="s-eye"><span class="s-eye-line"></span><?= e($s['name']) ?></div>
      <h1 class="s-title"><?= e_html($s['hero_title']) ?></h1>
      <p class="s-desc"><?= e($s['short_desc']) ?></p>
      <div class="s-btns">
        <a href="<?= e(service_url($s['slug'])) ?>" class="btn-gold">Detaylı Bilgi <?= $arrow_svg ?></a>
        <a href="<?= e(url('fiyatlar.php')) ?>" class="btn-line">Fiyatlar</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>

  <!-- Controls -->
  <div class="h-counter"><span class="h-c-now" id="cnow">01</span><span class="h-c-div"></span><span class="h-c-tot" id="ctot"><?= str_pad(count($hero_slides), 2, '0', STR_PAD_LEFT) ?></span></div>
  <div class="h-dots" id="hdots">
    <?php foreach ($hero_slides as $i => $s): ?>
    <div class="h-dot<?= $i === 0 ? ' on' : '' ?>" data-g="<?= $i ?>"></div>
    <?php endforeach; ?>
  </div>
  <div class="h-arrows">
    <button class="h-arr" id="harr-p" aria-label="Önceki"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg></button>
    <button class="h-arr" id="harr-n" aria-label="Sonraki"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg></button>
  </div>
  <div id="h-prog"></div>
</section>

<!-- ══════════════════════ BRAND BAR — hero'nun ALTINDA, normal akışta ══════════════════════ -->
<div id="brand-bar">
  <?php foreach ($brands as $b): ?>
  <a href="<?= e(brand_url($b['slug'])) ?>" class="bb-item">
    <img class="bb-logo" src="<?= e($b['logo']) ?>" alt="<?= e($b['name']) ?>"/>
    <span class="bb-name"><?= e($b['name']) ?></span>
  </a>
  <?php endforeach; ?>
</div>

<!-- ══════════════════════ SERVICES — DARK ══════════════════════ -->
<section id="services">
  <div class="sec-head">
    <div><div class="sec-eye">Ne Yapıyoruz</div><h2 class="sec-h">HİZMETLERİMİZ</h2></div>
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

<!-- ══════════════════════ STATS ══════════════════════ -->
<div id="stats">
  <?php foreach ($stats as $st): ?>
  <div class="stat">
    <div class="stat-num"><?= e($st['num']) ?><?php if (!empty($st['sup'])): ?><sup><?= e($st['sup']) ?></sup><?php endif; ?></div>
    <div class="stat-lbl"><?= e($st['label']) ?></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- ══════════════════════ BRANDS — LIGHT ══════════════════════ -->
<section id="brands-sec">
  <div class="sec-head">
    <div>
      <div class="sec-eye">Servis Verdiğimiz Markalar</div>
      <h2 class="sec-h dark">UZMAN OLDUĞUMUZ<br>MARKALAR</h2>
    </div>
    <a href="<?= e(url('hakkimizda.php')) ?>" class="see-all dark">Hakkımızda <?= $arrow_svg ?></a>
  </div>
  <div class="brands-grid">
    <?php foreach ($brands as $b): ?>
    <a class="brand-card" href="<?= e(brand_url($b['slug'])) ?>">
      <img src="<?= e($b['logo']) ?>" alt="<?= e($b['name']) ?>"/>
      <span class="brand-name"><?= e($b['name']) ?></span>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══════════════════════ PRICES — LIGHT (tamamen dinamik) ══════════════════════ -->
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
  <div class="tbl-wrap price-panel" data-brand="<?= e($t['brand']) ?>"<?= $i > 0 ? ' style="display:none"' : '' ?>>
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
  <div style="margin-top:26px"><a href="<?= e(url('fiyatlar.php')) ?>" class="see-all dark">Tüm Fiyat Listesi <?= $arrow_svg ?></a></div>
</section>

<!-- ══════════════════════ ABOUT — LIGHT ══════════════════════ -->
<section id="about">
  <div class="about-vis">
    <img src="<?= e($about['image'] ?? '') ?>" alt="<?= e($settings['site_name'] ?? '') ?> Atölyesi"/>
    <div class="about-badge"><?= e($settings['established'] ?? '') ?></div>
  </div>
  <div class="about-txt">
    <div class="sec-eye"><?= e($settings['site_name'] ?? '') ?> Hakkında</div>
    <h2 class="sec-h dark">GÜVEN VE<br>UZMANLIK</h2>
    <p><?= e($about['paragraph1'] ?? '') ?></p>
    <p><?= e($about['paragraph2'] ?? '') ?></p>
    <div style="margin-bottom:6px"></div>
    <ul class="about-feats">
      <?php foreach (($about['features'] ?? []) as $f): ?>
      <li><?= e($f) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ══════════════════════ CTA ══════════════════════ -->
<section id="cta">
  <div class="cta-t">
    <div class="sec-eye">Hemen Başlayalım</div>
    <h2 class="sec-h">ARACINI BİZE EMANET ET</h2>
    <p>Online randevu alın, biz gerisini halledelim.</p>
  </div>
  <div class="cta-a">
    <button type="button" class="btn-gold js-appt" style="padding:15px 38px;font-size:11.5px;border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
    <a href="<?= e(tel_link()) ?>" class="btn-line" style="padding:14px 28px"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 14.92z"/></svg> Hemen Ara</a>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>

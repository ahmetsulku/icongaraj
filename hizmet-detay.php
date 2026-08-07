<?php
require_once __DIR__ . '/config.php';

$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';
$service = $slug !== '' ? get_service($slug) : null;

if (!$service) {
    // Geçersiz slug: ilk hizmete yönlendir
    $all = all_services();
    if ($all) {
        header('Location: ' . service_url($all[0]['slug']));
        exit;
    }
    http_response_code(404);
    die('Hizmet bulunamadı.');
}

$settings   = site_settings();
$page_title = $service['name'] . ' — ' . ($settings['site_name'] ?? 'ICON Garaj');
$page_desc  = $service['short_desc'] ?? '';
$active     = 'services';

$others = array_values(array_filter(all_services(), fn($s) => $s['slug'] !== $service['slug']));
$arrow_svg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';

include __DIR__ . '/header.php';
?>

<!-- ══════════════════════ SERVICE HERO ══════════════════════ -->
<section id="svc-hero">
  <div class="slide-bg" style="background-image:url('<?= e($service['image']) ?>')"></div>
  <div class="slide-ov"></div>
  <div class="h-grid"></div>
  <div class="scanline"></div>
  <div class="slide-cnt">
    <div class="s-eye"><span class="s-eye-line"></span><?= e($service['no']) ?> — <?= e($service['category']) ?></div>
    <h1 class="s-title"><?= e_html($service['hero_title']) ?></h1>
    <p class="s-desc"><?= e($service['short_desc']) ?></p>
    <div class="s-btns">
      <button type="button" class="btn-gold js-appt" style="border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
      <a href="<?= e(url('fiyatlar.php')) ?>" class="btn-line">Fiyatları Gör</a>
    </div>
  </div>
</section>

<!-- ══════════════════════ SERVICE DETAIL ══════════════════════ -->
<section class="svc-detail">
  <div>
    <div class="sec-eye"><?= e($service['category']) ?></div>
    <h2 class="sec-h" style="margin-bottom:32px"><?= e(mb_strtoupper($service['name'])) ?></h2>
    <p class="svc-intro"><?= e($service['intro']) ?></p>

    <?php foreach (($service['content_blocks'] ?? []) as $block): ?>
    <div class="svc-block">
      <h3><?= e($block['title']) ?></h3>
      <p><?= e($block['text']) ?></p>
    </div>
    <?php endforeach; ?>
  </div>

  <aside class="svc-side">
    <div class="svc-feats">
      <h4>HİZMET KAPSAMI</h4>
      <ul>
        <?php foreach (($service['features'] ?? []) as $f): ?>
        <li><?= e($f) ?></li>
        <?php endforeach; ?>
      </ul>
      <button type="button" class="btn-gold js-appt">Randevu Al <?= $arrow_svg ?></button>
      <a href="<?= e(tel_link()) ?>" class="btn-line" style="margin-top:10px;width:100%;justify-content:center">Hemen Ara</a>
    </div>

    <div class="svc-other">
      <h4>DİĞER HİZMETLER</h4>
      <?php foreach ($others as $o): ?>
      <a href="<?= e(service_url($o['slug'])) ?>">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        <?= e($o['name']) ?>
      </a>
      <?php endforeach; ?>
    </div>
  </aside>
</section>

<!-- ══════════════════════ HANGİ MARKALARA ══════════════════════ -->
<section class="expertise" style="padding-top:0">
  <div class="sec-eye">Bu Hizmeti Verdiğimiz Markalar</div>
  <h2 class="sec-h">TÜM PREMIUM MARKALAR</h2>
  <div class="models" style="margin-top:24px">
    <?php foreach (all_brands() as $b): ?>
    <a href="<?= e(brand_url($b['slug'])) ?>" class="model-chip"><?= e($b['name']) ?></a>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══════════════════════ CTA ══════════════════════ -->
<section id="cta">
  <div class="cta-t">
    <div class="sec-eye">Hemen Başlayalım</div>
    <h2 class="sec-h">ARACINI BİZE EMANET ET</h2>
    <p>OEM kalitesinde parça, garantili işçilik ve şeffaf fiyat.</p>
  </div>
  <div class="cta-a">
    <button type="button" class="btn-gold js-appt" style="padding:15px 38px;font-size:11.5px;border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
    <a href="<?= e(url('fiyatlar.php')) ?>" class="btn-line" style="padding:14px 28px">Fiyatlar</a>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>

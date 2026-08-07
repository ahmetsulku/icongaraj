<?php
require_once __DIR__ . '/config.php';

$slug  = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';
$brand = $slug !== '' ? get_brand($slug) : null;

if (!$brand) {
    $all = all_brands();
    if ($all) { header('Location: ' . brand_url($all[0]['slug'])); exit; }
    http_response_code(404);
    die('Marka bulunamadı.');
}

$settings   = site_settings();
$services   = all_services();
$prices     = price_data();
$page_title = $brand['name'] . ' Servisi — ' . ($settings['site_name'] ?? 'ICON Garaj');
$page_desc  = $brand['name'] . ' için periyodik bakım, ağır bakım, şanzıman, motor ve turbo revizyonu. ' . ($brand['tagline'] ?? '');
$active     = 'brands';

// Bu markaya ait fiyat tablosu
$priceTab = null;
foreach (($prices['tabs'] ?? []) as $t) if (($t['brand'] ?? '') === $brand['slug']) $priceTab = $t;

$arrow_svg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';

include __DIR__ . '/header.php';
?>

<!-- ══════════════════════ HERO ══════════════════════ -->
<section id="page-hero">
  <div class="slide-bg" style="background-image:url('<?= e($brand['hero_image'] ?? '') ?>')"></div>
  <div class="slide-ov"></div>
  <div class="h-grid"></div>
  <div class="scanline"></div>
  <div class="slide-cnt">
    <div class="crumb"><a href="<?= e(url('index.php')) ?>">Ana Sayfa</a><span>/</span>Markalar<span>/</span><?= e($brand['name']) ?></div>
    <div class="s-eye"><span class="s-eye-line"></span>Uzman Marka Servisi</div>
    <h1 class="s-title"><?= e(mb_strtoupper($brand['name'])) ?><br><span class="outline">SERVİSİ</span></h1>
    <p class="s-desc"><?= e($brand['tagline'] ?? '') ?></p>
    <div class="s-btns">
      <button type="button" class="btn-gold js-appt" style="border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
      <a href="<?= e(url('fiyatlar.php#' . $brand['slug'])) ?>" class="btn-line">Fiyatları Gör</a>
    </div>
  </div>
</section>

<!-- ══════════════════════ GİRİŞ + MARKA KARTI ══════════════════════ -->
<section class="brand-lead">
  <div class="brand-lead-txt">
    <div class="sec-eye"><?= e($brand['name']) ?> Hakkında</div>
    <h2 class="sec-h" style="margin-bottom:26px">NEDEN ICON GARAJ?</h2>
    <p><?= e($brand['intro'] ?? '') ?></p>
    <div class="sec-eye" style="margin-top:34px">Servis Verdiğimiz Modeller</div>
    <div class="models">
      <?php foreach (($brand['models'] ?? []) as $m): ?>
      <span class="model-chip"><?= e($m) ?></span>
      <?php endforeach; ?>
    </div>
  </div>

  <aside class="brand-logo-card">
    <img src="<?= e($brand['logo']) ?>" alt="<?= e($brand['name']) ?>"/>
    <h4><?= e(mb_strtoupper($brand['name'])) ?></h4>
    <p>Marka özel diagnostik altyapı<br>OEM kalitesinde parça<br>12 ay / 20.000 km işçilik garantisi</p>
    <button type="button" class="btn-gold js-appt">Randevu Al <?= $arrow_svg ?></button>
    <a href="<?= e(wa_link('Merhaba, ' . $brand['name'] . ' aracım için bilgi almak istiyorum.')) ?>" target="_blank" rel="noopener" class="btn-line" style="margin-top:10px;width:100%;justify-content:center">WhatsApp'tan Yaz</a>
  </aside>
</section>

<!-- ══════════════════════ TEKNİK UZMANLIK ══════════════════════ -->
<section class="expertise">
  <div class="sec-eye">Teknik Yetkinlik</div>
  <h2 class="sec-h"><?= e(mb_strtoupper($brand['expertise_title'] ?? 'TEKNİK UZMANLIĞIMIZ')) ?></h2>
  <div class="exp-grid">
    <?php foreach (($brand['expertise'] ?? []) as $x): ?>
    <div class="exp-item"><?= e($x) ?></div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══════════════════════ BU MARKAYA VERDİĞİMİZ HİZMETLER ══════════════════════ -->
<section id="services">
  <div class="sec-head">
    <div>
      <div class="sec-eye"><?= e($brand['name']) ?> için</div>
      <h2 class="sec-h">VERDİĞİMİZ HİZMETLER</h2>
    </div>
    <a href="<?= e(url('fiyatlar.php#' . $brand['slug'])) ?>" class="see-all">Fiyat Listesi <?= $arrow_svg ?></a>
  </div>
  <div class="svc-grid">
    <?php foreach ($services as $s): ?>
    <a class="svc-card" href="<?= e(service_url($s['slug'])) ?>">
      <img class="svc-img" src="<?= e($s['image']) ?>" alt="<?= e($brand['name']) ?> <?= e($s['name']) ?>"/>
      <p class="svc-n"><?= e($s['no']) ?> — <?= e($brand['name']) ?></p>
      <h3 class="svc-name"><?= e($s['name']) ?></h3>
      <p class="svc-desc"><?= e($s['short_desc']) ?></p>
      <svg class="svc-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($priceTab): ?>
<!-- ══════════════════════ MARKA FİYAT TABLOSU ══════════════════════ -->
<section id="prices">
  <div class="price-intro">
    <div class="sec-eye">Şeffaf Fiyatlandırma</div>
    <h2 class="sec-h dark"><?= e_html($priceTab['title']) ?></h2>
    <p><?= e($priceTab['intro']) ?></p>
  </div>
  <div class="tbl-wrap">
    <table class="ptbl">
      <thead>
        <tr>
          <th>Bakım Paketi</th>
          <?php foreach ($priceTab['columns'] as $col): ?><th><?= e($col) ?></th><?php endforeach; ?>
          <th>Periyot</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($priceTab['rows'] as $row): ?>
        <tr>
          <td><?= e($row['name']) ?></td>
          <?php foreach ($row['prices'] as $p): ?><td class="pc"><?= e($p) ?></td><?php endforeach; ?>
          <td class="per"><?= e($row['period']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p class="p-note"><?= nl2br(e($prices['note'] ?? '')) ?></p>
</section>
<?php endif; ?>

<!-- ══════════════════════ DİĞER MARKALAR ══════════════════════ -->
<section id="brands-sec">
  <div class="sec-head">
    <div>
      <div class="sec-eye">Servis Verdiğimiz Diğer Markalar</div>
      <h2 class="sec-h dark">UZMAN OLDUĞUMUZ<br>MARKALAR</h2>
    </div>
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

<!-- ══════════════════════ CTA ══════════════════════ -->
<section id="cta">
  <div class="cta-t">
    <div class="sec-eye">Hemen Başlayalım</div>
    <h2 class="sec-h"><?= e(mb_strtoupper($brand['name'])) ?> ARACINI BİZE EMANET ET</h2>
    <p>Randevu oluşturun, WhatsApp üzerinden anında dönüş yapalım.</p>
  </div>
  <div class="cta-a">
    <button type="button" class="btn-gold js-appt" style="padding:15px 38px;font-size:11.5px;border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
    <a href="<?= e(tel_link()) ?>" class="btn-line" style="padding:14px 28px">Hemen Ara — <?= e($settings['phone'] ?? '') ?></a>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>

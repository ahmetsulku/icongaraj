<?php
require_once __DIR__ . '/config.php';

$settings = site_settings();
$brands   = all_brands();
$services = all_services();
$cp       = $settings['contact_page'] ?? [];

$page_title = $cp['meta_title'] ?? 'İletişim — ICON Garaj';
$page_desc  = $cp['meta_description'] ?? '';
$active     = 'contact';

$arrow_svg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';

include __DIR__ . '/header.php';
?>

<!-- ══════════════════════ HERO ══════════════════════ -->
<section id="page-hero">
  <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=1800&q=80&auto=format&fit=crop')"></div>
  <div class="slide-ov"></div>
  <div class="h-grid"></div>
  <div class="scanline"></div>
  <div class="slide-cnt">
    <div class="crumb"><a href="<?= e(url('index.php')) ?>">Ana Sayfa</a><span>/</span>İletişim</div>
    <div class="s-eye"><span class="s-eye-line"></span>Esenyurt / İstanbul</div>
    <h1 class="s-title"><?= e_html($cp['hero_title'] ?? 'BİZE ULAŞIN') ?></h1>
    <p class="s-desc"><?= e($cp['intro'] ?? '') ?></p>
    <div class="s-btns">
      <button type="button" class="btn-gold js-appt" style="border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
      <a href="<?= e(tel_link()) ?>" class="btn-line">Hemen Ara</a>
    </div>
  </div>
</section>

<!-- ══════════════════════ İLETİŞİM + HARİTA ══════════════════════ -->
<section class="contact-wrap">
  <div>
    <div class="sec-eye">İletişim Bilgileri</div>
    <h2 class="sec-h" style="margin-bottom:30px">ICON GARAJ</h2>

    <div class="contact-cards">
      <div class="c-card">
        <div class="c-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div>
          <h4>Adres</h4>
          <p><?= e($settings['address'] ?? '') ?></p>
        </div>
      </div>
      <div class="c-card">
        <div class="c-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.8 19.79 19.79 0 010 2.18 2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg></div>
        <div>
          <h4>Telefon / WhatsApp</h4>
          <a href="<?= e(tel_link()) ?>"><?= e($settings['phone'] ?? '') ?></a>
        </div>
      </div>
      <div class="c-card">
        <div class="c-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
        <div>
          <h4>E-Posta</h4>
          <a href="mailto:<?= e($settings['email'] ?? '') ?>"><?= e($settings['email'] ?? '') ?></a>
        </div>
      </div>
      <div class="c-card">
        <div class="c-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
        <div>
          <h4>Çalışma Saatleri</h4>
          <p><?= e($settings['working_hours'] ?? '') ?><br><span style="color:var(--steel);font-size:12.5px">Pazar günleri kapalıyız.</span></p>
        </div>
      </div>
      <?php if (!empty($settings['instagram'])): ?>
      <div class="c-card">
        <div class="c-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></div>
        <div>
          <h4>Instagram</h4>
          <a href="<?= e($settings['instagram']) ?>" target="_blank" rel="noopener">@icon_garaj</a>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <div class="contact-actions">
      <button type="button" class="btn-wa js-appt">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.01-1.04 2.47s1.06 2.86 1.21 3.06c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.04 21.5h-.01a9.5 9.5 0 01-4.83-1.32l-.35-.21-3.59.94.96-3.5-.23-.36a9.45 9.45 0 01-1.45-5.05c0-5.23 4.27-9.49 9.51-9.49 2.54 0 4.92.99 6.71 2.78a9.42 9.42 0 012.78 6.71c0 5.23-4.27 9.5-9.5 9.5m8.08-17.58A11.42 11.42 0 0012.04 1C5.8 1 .72 6.07.72 12.31c0 2 .52 3.94 1.51 5.66L.62 24l6.18-1.62a11.32 11.32 0 005.24 1.33h.01c6.24 0 11.32-5.08 11.32-11.32 0-3.03-1.18-5.87-3.25-8.01"/></svg>
        WhatsApp ile Randevu Al
      </button>
      <a class="btn-call" href="<?= e(tel_link()) ?>">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.8 19.79 19.79 0 010 2.18 2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg>
        Telefonla Ara — <?= e($settings['phone'] ?? '') ?>
      </a>
    </div>
  </div>

  <div>
    <div class="sec-eye">Konum</div>
    <h2 class="sec-h" style="margin-bottom:26px">YOL TARİFİ</h2>
    <div class="map-box">
      <?php if (!empty($settings['map_embed'])): ?>
      <iframe src="<?= e($settings['map_embed']) ?>" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" title="ICON Garaj Konum"></iframe>
      <?php endif; ?>
    </div>
    <p class="p-note" style="border-color:var(--gold);color:var(--steel);margin-top:20px">
      Atölyemiz Esenyurt'ta, E-5 ve TEM bağlantılarına yakın konumdadır.<br>
      Ziyaret öncesi randevu almanız bekleme süresini ortadan kaldırır.
    </p>
  </div>
</section>

<!-- ══════════════════════ MARKALAR ══════════════════════ -->
<section id="brands-sec">
  <div class="sec-head">
    <div>
      <div class="sec-eye">Servis Verdiğimiz Markalar</div>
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
    <h2 class="sec-h">ARACINI BİZE EMANET ET</h2>
    <p>Randevu oluşturun, WhatsApp üzerinden anında dönüş yapalım.</p>
  </div>
  <div class="cta-a">
    <button type="button" class="btn-gold js-appt" style="padding:15px 38px;font-size:11.5px;border:none;cursor:pointer;font-family:'Inter',sans-serif">Randevu Al <?= $arrow_svg ?></button>
    <a href="<?= e(tel_link()) ?>" class="btn-line" style="padding:14px 28px">Hemen Ara</a>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>

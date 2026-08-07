<?php
/** footer.php — global footer + randevu popup + JS. header.php'den sonra dahil edilir. */
$settings = $settings ?? site_settings();
$brands   = $brands   ?? all_brands();
$services = $services ?? all_services();
$logo     = $logo     ?? logo_src();
$slots    = time_slots();
?>
<!-- ══════════════════════ FOOTER ══════════════════════ -->
<footer id="footer">
  <div class="ft-grid">
    <div class="ft-brand">
      <a href="<?= e(url('index.php')) ?>" class="logo"><?= icon_logo_block($settings, $logo, true) ?></a>
      <p><?= e($settings['footer_text'] ?? '') ?></p>
      <div class="ft-soc">
        <?php if (!empty($settings['instagram'])): ?>
        <a href="<?= e($settings['instagram']) ?>" target="_blank" rel="noopener" class="soc-btn" aria-label="Instagram"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
        <?php endif; ?>
        <?php if (!empty($settings['facebook'])): ?>
        <a href="<?= e($settings['facebook']) ?>" target="_blank" rel="noopener" class="soc-btn" aria-label="Facebook"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg></a>
        <?php endif; ?>
        <a href="<?= e(wa_link('Merhaba, aracım için bilgi almak istiyorum.')) ?>" target="_blank" rel="noopener" class="soc-btn" aria-label="WhatsApp"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg></a>
      </div>
    </div>
    <div class="ft-col">
      <h4>Hizmetler</h4>
      <ul>
        <?php foreach ($services as $s): ?>
        <li><a href="<?= e(service_url($s['slug'])) ?>"><?= e($s['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="ft-col">
      <h4>Markalar</h4>
      <ul>
        <?php foreach ($brands as $b): ?>
        <li><a href="<?= e(brand_url($b['slug'])) ?>"><?= e($b['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="ft-col ft-contact">
      <h4>İletişim</h4>
      <p><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg><?= e($settings['address'] ?? '') ?></p>
      <p><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.8 19.79 19.79 0 01.4 2.18 2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg><a href="<?= e(tel_link()) ?>"><?= e($settings['phone'] ?? '') ?></a></p>
      <p><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><a href="mailto:<?= e($settings['email'] ?? '') ?>"><?= e($settings['email'] ?? '') ?></a></p>
      <p><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg><?= e($settings['working_hours'] ?? '') ?></p>
    </div>
  </div>
  <div class="ft-bot">
    <p>© <?= date('Y') ?> <?= e($settings['site_name'] ?? 'ICON Garaj') ?>. Tüm hakları saklıdır.</p>
    <p><a href="<?= e(url('iletisim.php')) ?>">İletişim</a> <span>&nbsp;·&nbsp;</span> <a href="<?= e(url('fiyatlar.php')) ?>">Fiyatlar</a></p>
  </div>
</footer>

<!-- ══════════════════════ RANDEVU POPUP ══════════════════════ -->
<div class="appt-ov" id="appt" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Randevu Al">
  <div class="appt-box">
    <button type="button" class="appt-x" id="appt-x" aria-label="Kapat">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>

    <div class="appt-head">
      <div class="sec-eye">ICON Garaj Randevu</div>
      <h3>RANDEVU OLUŞTUR</h3>
      <p>Bilgileri doldurun, randevunuz WhatsApp üzerinden bize hazır mesaj olarak iletilsin.</p>
    </div>

    <div class="appt-body">
      <div class="appt-row">
        <div class="appt-f">
          <label for="ap-name">Ad Soyad</label>
          <input type="text" id="ap-name" placeholder="Adınız Soyadınız"/>
        </div>
        <div class="appt-f">
          <label for="ap-phone">Telefon</label>
          <input type="tel" id="ap-phone" placeholder="05XX XXX XX XX"/>
        </div>
      </div>

      <div class="appt-row">
        <div class="appt-f">
          <label for="ap-brand">Araç Markası <b>*</b></label>
          <select id="ap-brand">
            <option value="">Marka seçin</option>
            <?php foreach ($brands as $b): ?>
            <option value="<?= e($b['name']) ?>"><?= e($b['name']) ?></option>
            <?php endforeach; ?>
            <option value="Diğer">Diğer</option>
          </select>
        </div>
        <div class="appt-f">
          <label for="ap-model">Model / Yıl <b>*</b></label>
          <input type="text" id="ap-model" placeholder="Örn: 320i F30 · 2018"/>
        </div>
      </div>

      <div class="appt-f">
        <label for="ap-service">Talep Edilen Hizmet</label>
        <select id="ap-service">
          <option value="">Hizmet seçin (opsiyonel)</option>
          <?php foreach ($services as $s): ?>
          <option value="<?= e($s['name']) ?>"><?= e($s['name']) ?></option>
          <?php endforeach; ?>
          <option value="Arıza Tespit / Diğer">Arıza Tespit / Diğer</option>
        </select>
      </div>

      <div class="appt-f">
        <label>Tarih Seçin <b>*</b></label>
        <div class="cal" id="ap-cal">
          <div class="cal-top">
            <button type="button" class="cal-nav" id="cal-prev" aria-label="Önceki ay"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg></button>
            <span class="cal-mon" id="cal-mon"></span>
            <button type="button" class="cal-nav" id="cal-next" aria-label="Sonraki ay"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></button>
          </div>
          <div class="cal-dows"><span>Pt</span><span>Sa</span><span>Ça</span><span>Pe</span><span>Cu</span><span>Ct</span><span>Pz</span></div>
          <div class="cal-days" id="cal-days"></div>
          <p class="cal-note">Pazar günleri kapalıyız. Çalışma saatleri: <?= e($settings['working_hours'] ?? '') ?></p>
        </div>
      </div>

      <div class="appt-f">
        <label>Saat Seçin <b>*</b></label>
        <div class="slots" id="ap-slots">
          <?php foreach ($slots as $t): ?>
          <button type="button" class="slot" data-t="<?= e($t) ?>"><?= e($t) ?></button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="appt-f">
        <label for="ap-note">Not / Şikâyet</label>
        <textarea id="ap-note" placeholder="Aracınızla ilgili belirtmek istedikleriniz..."></textarea>
      </div>

      <div class="appt-sum" id="ap-sum" hidden></div>
      <div class="appt-err" id="ap-err" hidden></div>
    </div>

    <div class="appt-foot">
      <button type="button" class="btn-wa" id="ap-send"
              data-wa="<?= e(wa_number()) ?>"
              data-site="<?= e($settings['site_name'] ?? 'ICON Garaj') ?>">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.01-1.04 2.47s1.06 2.86 1.21 3.06c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.04 21.5h-.01a9.5 9.5 0 01-4.83-1.32l-.35-.21-3.59.94.96-3.5-.23-.36a9.45 9.45 0 01-1.45-5.05c0-5.23 4.27-9.49 9.51-9.49 2.54 0 4.92.99 6.71 2.78a9.42 9.42 0 012.78 6.71c0 5.23-4.27 9.5-9.5 9.5m8.08-17.58A11.42 11.42 0 0012.04 1C5.8 1 .72 6.07.72 12.31c0 2 .52 3.94 1.51 5.66L.62 24l6.18-1.62a11.32 11.32 0 005.24 1.33h.01c6.24 0 11.32-5.08 11.32-11.32 0-3.03-1.18-5.87-3.25-8.01"/></svg>
        WhatsApp ile Randevu Al
      </button>
      <a class="btn-call" href="<?= e(tel_link()) ?>">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.8 19.79 19.79 0 010 2.18 2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg>
        Telefonla Ara — <?= e($settings['phone'] ?? '') ?>
      </a>
    </div>
  </div>
</div>

<script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>

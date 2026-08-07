<?php
require_once __DIR__ . '/config.php';
session_start();

/* ── Oturum ─────────────────────────────────────────── */
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}
$login_error = '';
if (isset($_POST['login_password'])) {
    if (hash_equals(ICON_ADMIN_PASSWORD, (string)$_POST['login_password'])) {
        $_SESSION['icon_admin'] = true;
        session_regenerate_id(true);
        header('Location: admin.php');
        exit;
    }
    $login_error = 'Hatalı şifre.';
}
$logged_in = !empty($_SESSION['icon_admin']);

/* ── Kaydetme işlemleri ─────────────────────────────── */
$saved = false;
$upload_error = '';
if ($logged_in && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $db = db_read(true);
    $act = $_POST['action'];

    if ($act === 'settings') {
        foreach (['site_name','site_tagline','meta_title','meta_description','phone','phone_link','email','address','working_hours','work_start','work_end','instagram','facebook','whatsapp','whatsapp_number','footer_text','established','map_embed','logo'] as $k) {
            if (isset($_POST[$k])) $db['settings'][$k] = trim((string)$_POST[$k]);
        }
        // WhatsApp numarasını normalize et
        if (isset($_POST['whatsapp_number'])) {
            $db['settings']['whatsapp_number'] = preg_replace('/\D+/', '', (string)$db['settings']['whatsapp_number']);
        }
        // Harita: iframe kodu yapıştırıldıysa src'yi ayıkla
        if (!empty($db['settings']['map_embed']) && stripos($db['settings']['map_embed'], '<iframe') !== false) {
            if (preg_match('/src=["\']([^"\']+)["\']/i', $db['settings']['map_embed'], $m)) {
                $db['settings']['map_embed'] = $m[1];
            }
        }
        // Logo yükleme (39:11 oranlı PNG/JPG/SVG/WEBP)
        if (!empty($_FILES['logo_file']['name']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['logo_file']['name'], PATHINFO_EXTENSION));
            $allowed = ['png','jpg','jpeg','svg','webp'];
            if (in_array($ext, $allowed, true) && $_FILES['logo_file']['size'] <= 3 * 1024 * 1024) {
                if (!is_dir(ICON_UPLOAD_DIR)) @mkdir(ICON_UPLOAD_DIR, 0775, true);
                $fname = 'logo-' . time() . '.' . $ext;
                if (@move_uploaded_file($_FILES['logo_file']['tmp_name'], ICON_UPLOAD_DIR . '/' . $fname)) {
                    $db['settings']['logo'] = 'assets/img/uploads/' . $fname;
                } else {
                    $upload_error = 'Logo yüklenemedi — assets/img/uploads klasörünün yazma iznini kontrol edin.';
                }
            } else {
                $upload_error = 'Geçersiz dosya. PNG, JPG, SVG veya WEBP olmalı ve 3 MB\'ı geçmemeli.';
            }
        }
        if (!empty($_POST['logo_remove'])) $db['settings']['logo'] = '';
        // Sayfa içerikleri
        foreach (['about_page','contact_page','prices_page'] as $pg) {
            foreach (['meta_title','meta_description','hero_title','intro'] as $k) {
                if (isset($_POST[$pg . '_' . $k])) $db['settings'][$pg][$k] = trim((string)$_POST[$pg . '_' . $k]);
            }
        }
        if (isset($_POST['about_page_story'])) {
            $db['settings']['about_page']['story'] = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', (string)$_POST['about_page_story']))));
        }
        if (isset($_POST['about_page_equipment'])) {
            $db['settings']['about_page']['equipment'] = array_values(array_filter(array_map('trim', explode("\n", (string)$_POST['about_page_equipment']))));
        }
        // İstatistikler
        if (isset($_POST['stat_num']) && is_array($_POST['stat_num'])) {
            $stats = [];
            foreach ($_POST['stat_num'] as $i => $num) {
                $stats[] = [
                    'num'   => trim((string)$num),
                    'sup'   => trim((string)($_POST['stat_sup'][$i] ?? '')),
                    'label' => trim((string)($_POST['stat_label'][$i] ?? '')),
                ];
            }
            $db['settings']['stats'] = $stats;
        }
        // Hakkımızda (yalnızca gönderilen alanlar güncellenir)
        if (isset($_POST['about_image'])) $db['settings']['about']['image']      = trim((string)$_POST['about_image']);
        if (isset($_POST['about_p1']))    $db['settings']['about']['paragraph1'] = trim((string)$_POST['about_p1']);
        if (isset($_POST['about_p2']))    $db['settings']['about']['paragraph2'] = trim((string)$_POST['about_p2']);
        if (isset($_POST['about_features'])) {
            $db['settings']['about']['features'] = array_values(array_filter(array_map('trim', explode("\n", (string)$_POST['about_features']))));
        }
        $saved = db_write($db);
    }

    if ($act === 'brands' && isset($_POST['brand_name']) && is_array($_POST['brand_name'])) {
        foreach ($db['brands'] as $i => $b) {
            if (isset($_POST['brand_name'][$i])) $db['brands'][$i]['name'] = trim((string)$_POST['brand_name'][$i]);
            if (isset($_POST['brand_logo'][$i])) $db['brands'][$i]['logo'] = trim((string)$_POST['brand_logo'][$i]);
        }
        $saved = db_write($db);
    }

    if ($act === 'brand_page' && isset($_POST['bp_slug'])) {
        $bslug = (string)$_POST['bp_slug'];
        foreach ($db['brands'] as $i => $b) {
            if ($b['slug'] !== $bslug) continue;
            foreach (['name','logo','tagline','hero_image','intro','expertise_title'] as $k) {
                if (isset($_POST['bp_' . $k])) $db['brands'][$i][$k] = trim((string)$_POST['bp_' . $k]);
            }
            $db['brands'][$i]['expertise'] = array_values(array_filter(array_map('trim', explode("\n", (string)($_POST['bp_expertise'] ?? '')))));
            $db['brands'][$i]['models']    = array_values(array_filter(array_map('trim', explode("\n", (string)($_POST['bp_models'] ?? '')))));
        }
        $saved = db_write($db);
    }

    if ($act === 'service' && isset($_POST['svc_slug'])) {
        $slug = (string)$_POST['svc_slug'];
        foreach ($db['services'] as $i => $s) {
            if ($s['slug'] !== $slug) continue;
            foreach (['no','category','name','short_desc','image','hero_title','intro'] as $k) {
                if (isset($_POST['svc_' . $k])) $db['services'][$i][$k] = trim((string)$_POST['svc_' . $k]);
            }
            // İçerik blokları
            if (isset($_POST['block_title']) && is_array($_POST['block_title'])) {
                $blocks = [];
                foreach ($_POST['block_title'] as $j => $bt) {
                    $bt = trim((string)$bt);
                    $tx = trim((string)($_POST['block_text'][$j] ?? ''));
                    if ($bt !== '' || $tx !== '') $blocks[] = ['title' => $bt, 'text' => $tx];
                }
                $db['services'][$i]['content_blocks'] = $blocks;
            }
            $db['services'][$i]['features'] = array_values(array_filter(array_map('trim', explode("\n", (string)($_POST['svc_features'] ?? '')))));
        }
        $saved = db_write($db);
    }

    if ($act === 'prices') {
        $db['prices']['note'] = trim((string)($_POST['price_note'] ?? ''));
        foreach ($db['prices']['tabs'] as $ti => $tab) {
            $p = 't' . $ti . '_';
            if (isset($_POST[$p . 'label'])) $db['prices']['tabs'][$ti]['label'] = trim((string)$_POST[$p . 'label']);
            if (isset($_POST[$p . 'title'])) $db['prices']['tabs'][$ti]['title'] = trim((string)$_POST[$p . 'title']);
            if (isset($_POST[$p . 'intro'])) $db['prices']['tabs'][$ti]['intro'] = trim((string)$_POST[$p . 'intro']);
            if (isset($_POST[$p . 'columns'])) {
                $db['prices']['tabs'][$ti]['columns'] = array_values(array_filter(array_map('trim', explode("\n", (string)$_POST[$p . 'columns']))));
            }
            if (isset($_POST[$p . 'row_name']) && is_array($_POST[$p . 'row_name'])) {
                $rows = [];
                $colCount = count($db['prices']['tabs'][$ti]['columns']);
                foreach ($_POST[$p . 'row_name'] as $ri => $rn) {
                    $rn = trim((string)$rn);
                    if ($rn === '') continue;
                    $pr = [];
                    for ($c = 0; $c < $colCount; $c++) {
                        $pr[] = trim((string)($_POST[$p . 'row_price_' . $c][$ri] ?? ''));
                    }
                    $rows[] = ['name' => $rn, 'prices' => $pr, 'period' => trim((string)($_POST[$p . 'row_period'][$ri] ?? ''))];
                }
                $db['prices']['tabs'][$ti]['rows'] = $rows;
            }
        }
        $saved = db_write($db);
    }
}

$db = db_read(true);
$tab = $_GET['tab'] ?? 'settings';
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Yönetim Paneli — <?= e($db['settings']['site_name'] ?? 'ICON Garaj') ?></title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--ink:#0A0A0A;--panel:#13151C;--card:#191C25;--gold:#C9A84C;--gold-bright:#E2BC62;--gold-dim:rgba(201,168,76,.18);--steel:#6E7485;--mist:#9BA3B5;--snow:#F2F2F2}
body{background:var(--ink);color:var(--snow);font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
.wrap{max-width:1080px;margin:0 auto;padding:40px 20px 80px}
h1{font-family:'Bebas Neue',sans-serif;letter-spacing:4px;font-size:34px}
h1 span{color:var(--gold)}
.top{display:flex;align-items:center;justify-content:space-between;margin-bottom:32px;flex-wrap:wrap;gap:14px}
.tabs{display:flex;flex-wrap:wrap;border:1px solid var(--gold-dim);margin-bottom:28px;background:var(--panel)}
.tabs a{padding:12px 22px;font-size:10.5px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--steel);border-right:1px solid var(--gold-dim);transition:.2s}
.tabs a:last-child{border-right:none}
.tabs a.on{background:var(--gold);color:var(--ink)}
.tabs a:not(.on):hover{color:var(--snow)}
.card{background:var(--panel);border:1px solid var(--gold-dim);padding:30px;margin-bottom:24px}
.card h2{font-family:'Bebas Neue',sans-serif;letter-spacing:3px;font-size:20px;color:var(--gold);margin-bottom:20px}
label{display:block;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--steel);margin:16px 0 6px}
input[type=text],input[type=password],textarea{width:100%;background:var(--card);border:1px solid var(--gold-dim);color:var(--snow);padding:11px 14px;font-family:'JetBrains Mono',monospace;font-size:12.5px;outline:none;transition:border-color .2s}
input:focus,textarea:focus{border-color:var(--gold)}
textarea{min-height:90px;resize:vertical;line-height:1.6}
.btn{display:inline-block;margin-top:22px;padding:13px 34px;background:var(--gold);color:var(--ink);border:none;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:.2s}
.btn:hover{background:var(--gold-bright)}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:0 22px}
.grid3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:0 22px}
@media(max-width:760px){.grid2,.grid3{grid-template-columns:1fr}}
.ok{background:rgba(60,160,90,.15);border:1px solid rgba(60,160,90,.5);color:#7fd39a;padding:12px 18px;font-size:12.5px;margin-bottom:22px;letter-spacing:.5px}
.err{background:rgba(200,60,60,.12);border:1px solid rgba(200,60,60,.5);color:#e08a8a;padding:12px 18px;font-size:12.5px;margin-bottom:18px}
.hint{font-size:11px;color:var(--steel);margin-top:6px;line-height:1.6}
.row-tbl{width:100%;border-collapse:collapse;margin-top:10px}
.row-tbl th{font-size:9.5px;letter-spacing:1.5px;text-transform:uppercase;color:var(--steel);text-align:left;padding:6px 6px}
.row-tbl td{padding:4px 6px;vertical-align:top}
.row-tbl input{font-size:11.5px;padding:8px 10px}
.login-box{max-width:380px;margin:14vh auto 0}
.logo-diamond{width:44px;height:44px;background:var(--gold);transform:rotate(45deg);display:flex;align-items:center;justify-content:center;margin:0 auto 30px}
.logo-diamond span{transform:rotate(-45deg);font-family:'Bebas Neue',sans-serif;font-size:15px;letter-spacing:1.5px;color:var(--ink)}
.svc-nav{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px}
.svc-nav a{padding:9px 16px;font-size:10px;letter-spacing:1.5px;text-transform:uppercase;border:1px solid var(--gold-dim);color:var(--steel);transition:.2s}
.svc-nav a.on,.svc-nav a:hover{border-color:var(--gold);color:var(--gold)}
.out{font-size:11px;letter-spacing:1.5px;text-transform:uppercase;color:var(--steel);border:1px solid var(--gold-dim);padding:9px 18px;transition:.2s}
.out:hover{border-color:var(--gold);color:var(--gold)}
</style>
</head>
<body>

<?php if (!$logged_in): ?>
<div class="login-box">
  <div class="logo-diamond"><span>IC</span></div>
  <div class="card">
    <h2 style="text-align:center">YÖNETİM PANELİ</h2>
    <?php if ($login_error): ?><div class="err"><?= e($login_error) ?></div><?php endif; ?>
    <form method="post">
      <label>Şifre</label>
      <input type="password" name="login_password" autofocus required/>
      <button class="btn" type="submit" style="width:100%">Giriş Yap</button>
    </form>
  </div>
</div>

<?php else: ?>
<div class="wrap">
  <div class="top">
    <h1><span>ICON</span> GARAJ — PANEL</h1>
    <div style="display:flex;gap:10px">
      <a class="out" href="index.php" target="_blank">Siteyi Gör</a>
      <a class="out" href="?logout=1">Çıkış</a>
    </div>
  </div>

  <?php if ($saved): ?><div class="ok">✓ Değişiklikler kaydedildi.</div><?php endif; ?>
  <?php if ($upload_error): ?><div class="err"><?= e($upload_error) ?></div><?php endif; ?>
  <?php if (!$saved && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])): ?><div class="err">Kaydedilemedi — data/db.json dosyasının yazma iznini (chmod 664/775) kontrol edin.</div><?php endif; ?>

  <div class="tabs">
    <a href="?tab=settings" class="<?= $tab === 'settings' ? 'on' : '' ?>">Site Ayarları</a>
    <a href="?tab=brands"   class="<?= $tab === 'brands'   ? 'on' : '' ?>">Markalar</a>
    <a href="?tab=brandpages" class="<?= $tab === 'brandpages' ? 'on' : '' ?>">Marka Sayfaları</a>
    <a href="?tab=services" class="<?= $tab === 'services' ? 'on' : '' ?>">Hizmetler</a>
    <a href="?tab=prices"   class="<?= $tab === 'prices'   ? 'on' : '' ?>">Fiyatlar</a>
    <a href="?tab=pages"    class="<?= $tab === 'pages'    ? 'on' : '' ?>">Sayfa İçerikleri</a>
  </div>

  <?php if ($tab === 'settings'): $st = $db['settings']; ?>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="settings"/>
    <div class="card">
      <h2>SİTE LOGOSU (39:11 ORAN)</h2>
      <p class="hint">Önerilen ölçü: 390×110 px veya katları (SVG ideal). Logo yüklendiğinde header ve footer'daki yazılı logo otomatik olarak görselle değişir. Yüklemezseniz mevcut tipografik logo kullanılmaya devam eder.</p>
      <?php if (!empty($st['logo'])): ?>
      <div style="margin-top:16px;padding:18px;background:var(--card);border:1px solid var(--gold-dim);display:flex;align-items:center;gap:20px;flex-wrap:wrap">
        <img src="<?= e($st['logo']) ?>?v=<?= time() ?>" alt="Logo" style="height:52px;width:auto;max-width:220px;object-fit:contain"/>
        <div style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--steel)"><?= e($st['logo']) ?></div>
        <label style="margin:0;display:flex;align-items:center;gap:8px;text-transform:none;letter-spacing:0;font-size:12px;color:#e08a8a;cursor:pointer">
          <input type="checkbox" name="logo_remove" value="1" style="width:auto"/> Logoyu kaldır
        </label>
      </div>
      <?php endif; ?>
      <label>Logo Dosyası Yükle (PNG / JPG / SVG / WEBP — max 3 MB)</label>
      <input type="file" name="logo_file" accept=".png,.jpg,.jpeg,.svg,.webp" style="width:100%;background:var(--card);border:1px solid var(--gold-dim);color:var(--snow);padding:11px 14px;font-size:12.5px"/>
      <label>veya Logo Yolu / URL (elle)</label>
      <input type="text" name="logo" value="<?= e($st['logo'] ?? '') ?>" placeholder="assets/img/uploads/logo.svg"/>
    </div>

    <div class="card">
      <h2>GENEL & META</h2>
      <div class="grid2">
        <div><label>Site Adı</label><input type="text" name="site_name" value="<?= e($st['site_name'] ?? '') ?>"/></div>
        <div><label>Slogan</label><input type="text" name="site_tagline" value="<?= e($st['site_tagline'] ?? '') ?>"/></div>
      </div>
      <label>Meta Title</label><input type="text" name="meta_title" value="<?= e($st['meta_title'] ?? '') ?>"/>
      <label>Meta Description</label><textarea name="meta_description"><?= e($st['meta_description'] ?? '') ?></textarea>
      <label>Footer Metni</label><textarea name="footer_text"><?= e($st['footer_text'] ?? '') ?></textarea>
    </div>
    <div class="card">
      <h2>İLETİŞİM</h2>
      <div class="grid2">
        <div><label>Telefon (Görünen)</label><input type="text" name="phone" value="<?= e($st['phone'] ?? '') ?>"/></div>
        <div><label>Telefon (tel: linki, örn +905321234567)</label><input type="text" name="phone_link" value="<?= e($st['phone_link'] ?? '') ?>"/></div>
        <div><label>E-posta</label><input type="text" name="email" value="<?= e($st['email'] ?? '') ?>"/></div>
        <div><label>Çalışma Saatleri (görünen metin)</label><input type="text" name="working_hours" value="<?= e($st['working_hours'] ?? '') ?>"/></div>
        <div><label>WhatsApp Numarası (sadece rakam, örn 905337781257)</label><input type="text" name="whatsapp_number" value="<?= e($st['whatsapp_number'] ?? '') ?>"/></div>
        <div><label>Randevu Başlangıç Saati</label><input type="text" name="work_start" value="<?= e($st['work_start'] ?? '08:30') ?>" placeholder="08:30"/></div>
        <div><label>Randevu Bitiş Saati</label><input type="text" name="work_end" value="<?= e($st['work_end'] ?? '19:00') ?>" placeholder="19:00"/></div>
      </div>
      <p class="hint">Randevu popup'ındaki saat seçenekleri bu iki saat arasında 30 dakikalık aralıklarla otomatik üretilir. WhatsApp butonu, girilen numaraya randevu bilgilerini hazır mesaj olarak gönderir.</p>
      <label>Adres</label><input type="text" name="address" value="<?= e($st['address'] ?? '') ?>"/>
      <label>Google Maps Embed (iframe kodunun tamamını yapıştırabilirsiniz — src otomatik ayıklanır)</label>
      <textarea name="map_embed"><?= e($st['map_embed'] ?? '') ?></textarea>
      <div class="grid3">
        <div><label>Instagram URL</label><input type="text" name="instagram" value="<?= e($st['instagram'] ?? '') ?>"/></div>
        <div><label>Facebook URL</label><input type="text" name="facebook" value="<?= e($st['facebook'] ?? '') ?>"/></div>
        <div><label>WhatsApp URL</label><input type="text" name="whatsapp" value="<?= e($st['whatsapp'] ?? '') ?>"/></div>
      </div>
    </div>
    <div class="card">
      <h2>İSTATİSTİKLER</h2>
      <table class="row-tbl">
        <tr><th>Sayı</th><th>Ek (örn +)</th><th>Etiket</th></tr>
        <?php foreach (($st['stats'] ?? []) as $s): ?>
        <tr>
          <td><input type="text" name="stat_num[]" value="<?= e($s['num']) ?>"/></td>
          <td><input type="text" name="stat_sup[]" value="<?= e($s['sup']) ?>"/></td>
          <td><input type="text" name="stat_label[]" value="<?= e($s['label']) ?>"/></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
    <div class="card">
      <h2>HAKKIMIZDA</h2>
      <label>Görsel URL</label><input type="text" name="about_image" value="<?= e($st['about']['image'] ?? '') ?>"/>
      <label>Rozet (örn EST. 2012)</label><input type="text" name="established" value="<?= e($st['established'] ?? '') ?>"/>
      <label>Paragraf 1</label><textarea name="about_p1"><?= e($st['about']['paragraph1'] ?? '') ?></textarea>
      <label>Paragraf 2</label><textarea name="about_p2"><?= e($st['about']['paragraph2'] ?? '') ?></textarea>
      <label>Özellikler (her satıra bir madde)</label><textarea name="about_features"><?= e(implode("\n", $st['about']['features'] ?? [])) ?></textarea>
    </div>
    <button class="btn" type="submit">Kaydet</button>
  </form>

  <?php elseif ($tab === 'brands'): ?>
  <form method="post">
    <input type="hidden" name="action" value="brands"/>
    <div class="card">
      <h2>MARKALAR (6 PREMIUM MARKA)</h2>
      <p class="hint">Logo alanına harici URL veya sunucuya yüklediğiniz dosya yolunu (örn: assets/img/brands/bmw.svg) yazabilirsiniz. PNG/SVG desteklenir.</p>
      <?php foreach ($db['brands'] as $i => $b): ?>
      <div class="grid2" style="border-top:1px solid var(--gold-dim);padding-top:6px;margin-top:16px">
        <div><label>Marka Adı</label><input type="text" name="brand_name[<?= $i ?>]" value="<?= e($b['name']) ?>"/></div>
        <div><label>Logo Yolu / URL</label><input type="text" name="brand_logo[<?= $i ?>]" value="<?= e($b['logo']) ?>"/></div>
      </div>
      <?php endforeach; ?>
    </div>
    <button class="btn" type="submit">Kaydet</button>
  </form>

  <?php elseif ($tab === 'brandpages'):
    $bcur = $_GET['b'] ?? ($db['brands'][0]['slug'] ?? '');
    $bp = null;
    foreach ($db['brands'] as $b) if ($b['slug'] === $bcur) $bp = $b;
    if (!$bp) $bp = $db['brands'][0];
  ?>
  <div class="svc-nav">
    <?php foreach ($db['brands'] as $b): ?>
    <a href="?tab=brandpages&b=<?= e($b['slug']) ?>" class="<?= $b['slug'] === $bp['slug'] ? 'on' : '' ?>"><?= e($b['name']) ?></a>
    <?php endforeach; ?>
  </div>
  <form method="post">
    <input type="hidden" name="action" value="brand_page"/>
    <input type="hidden" name="bp_slug" value="<?= e($bp['slug']) ?>"/>
    <div class="card">
      <h2><?= e(mb_strtoupper($bp['name'])) ?> SAYFASI</h2>
      <p class="hint">Sayfa adresi: <b>marka-detay.php?slug=<?= e($bp['slug']) ?></b> — Hizmetler bölümü otomatik olarak tüm hizmetleri, fiyat tablosu ise "Fiyatlar" sekmesindeki bu markaya ait tabloyu gösterir.</p>
      <div class="grid2">
        <div><label>Marka Adı</label><input type="text" name="bp_name" value="<?= e($bp['name']) ?>"/></div>
        <div><label>Logo Yolu / URL</label><input type="text" name="bp_logo" value="<?= e($bp['logo']) ?>"/></div>
      </div>
      <label>Kısa Slogan (hero altında görünür)</label>
      <input type="text" name="bp_tagline" value="<?= e($bp['tagline'] ?? '') ?>"/>
      <label>Hero Görsel URL</label>
      <input type="text" name="bp_hero_image" value="<?= e($bp['hero_image'] ?? '') ?>"/>
      <label>Giriş Paragrafı</label>
      <textarea name="bp_intro" style="min-height:120px"><?= e($bp['intro'] ?? '') ?></textarea>
    </div>
    <div class="card">
      <h2>TEKNİK UZMANLIK</h2>
      <label>Bölüm Başlığı</label>
      <input type="text" name="bp_expertise_title" value="<?= e($bp['expertise_title'] ?? '') ?>"/>
      <label>Maddeler (her satıra bir madde)</label>
      <textarea name="bp_expertise" style="min-height:150px"><?= e(implode("\n", $bp['expertise'] ?? [])) ?></textarea>
    </div>
    <div class="card">
      <h2>SERVİS VERİLEN MODELLER</h2>
      <label>Modeller (her satıra bir model)</label>
      <textarea name="bp_models" style="min-height:150px"><?= e(implode("\n", $bp['models'] ?? [])) ?></textarea>
    </div>
    <button class="btn" type="submit">Kaydet</button>
  </form>

  <?php elseif ($tab === 'services'):
    $cur = $_GET['svc'] ?? ($db['services'][0]['slug'] ?? '');
    $svc = null;
    foreach ($db['services'] as $s) if ($s['slug'] === $cur) $svc = $s;
    if (!$svc) $svc = $db['services'][0];
  ?>
  <div class="svc-nav">
    <?php foreach ($db['services'] as $s): ?>
    <a href="?tab=services&svc=<?= e($s['slug']) ?>" class="<?= $s['slug'] === $svc['slug'] ? 'on' : '' ?>"><?= e($s['name']) ?></a>
    <?php endforeach; ?>
  </div>
  <form method="post">
    <input type="hidden" name="action" value="service"/>
    <input type="hidden" name="svc_slug" value="<?= e($svc['slug']) ?>"/>
    <div class="card">
      <h2><?= e(mb_strtoupper($svc['name'])) ?></h2>
      <div class="grid3">
        <div><label>Sıra No</label><input type="text" name="svc_no" value="<?= e($svc['no']) ?>"/></div>
        <div><label>Kategori</label><input type="text" name="svc_category" value="<?= e($svc['category']) ?>"/></div>
        <div><label>Hizmet Adı</label><input type="text" name="svc_name" value="<?= e($svc['name']) ?>"/></div>
      </div>
      <label>Kısa Açıklama (kartlarda)</label><textarea name="svc_short_desc"><?= e($svc['short_desc']) ?></textarea>
      <label>Görsel URL</label><input type="text" name="svc_image" value="<?= e($svc['image']) ?>"/>
      <label>Hero Başlığı (HTML: &lt;br&gt; ve &lt;span class="outline"&gt; kullanılabilir)</label>
      <textarea name="svc_hero_title"><?= e($svc['hero_title']) ?></textarea>
      <label>Giriş Paragrafı</label><textarea name="svc_intro" style="min-height:110px"><?= e($svc['intro']) ?></textarea>
    </div>
    <div class="card">
      <h2>İÇERİK BLOKLARI</h2>
      <?php foreach (($svc['content_blocks'] ?? []) as $b): ?>
      <div style="border-top:1px solid var(--gold-dim);padding-top:6px;margin-top:16px">
        <label>Blok Başlığı</label><input type="text" name="block_title[]" value="<?= e($b['title']) ?>"/>
        <label>Blok Metni</label><textarea name="block_text[]"><?= e($b['text']) ?></textarea>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="card">
      <h2>HİZMET KAPSAMI (her satıra bir madde)</h2>
      <textarea name="svc_features" style="min-height:130px"><?= e(implode("\n", $svc['features'] ?? [])) ?></textarea>
    </div>
    <button class="btn" type="submit">Kaydet</button>
  </form>

  <?php elseif ($tab === 'prices'): ?>
  <form method="post">
    <input type="hidden" name="action" value="prices"/>
    <?php foreach ($db['prices']['tabs'] as $ti => $t): $p = 't' . $ti . '_'; ?>
    <div class="card">
      <h2><?= e(mb_strtoupper($t['label'])) ?> FİYAT TABLOSU</h2>
      <div class="grid3">
        <div><label>Sekme Etiketi</label><input type="text" name="<?= $p ?>label" value="<?= e($t['label']) ?>"/></div>
        <div><label>Başlık (HTML &lt;br&gt; olabilir)</label><input type="text" name="<?= $p ?>title" value="<?= e($t['title']) ?>"/></div>
        <div><label>Açıklama</label><input type="text" name="<?= $p ?>intro" value="<?= e($t['intro']) ?>"/></div>
      </div>
      <label>Sütun Başlıkları (her satıra bir sütun)</label>
      <textarea name="<?= $p ?>columns" style="min-height:70px"><?= e(implode("\n", $t['columns'])) ?></textarea>
      <table class="row-tbl">
        <tr>
          <th style="width:24%">Paket Adı</th>
          <?php foreach ($t['columns'] as $col): ?><th><?= e($col) ?></th><?php endforeach; ?>
          <th style="width:14%">Periyot</th>
        </tr>
        <?php
          $rows = $t['rows'];
          $rows[] = ['name' => '', 'prices' => array_fill(0, count($t['columns']), ''), 'period' => '']; // boş satır = yeni ekleme
          foreach ($rows as $row):
        ?>
        <tr>
          <td><input type="text" name="<?= $p ?>row_name[]" value="<?= e($row['name']) ?>" placeholder="Yeni satır eklemek için doldurun"/></td>
          <?php foreach ($t['columns'] as $c => $col): ?>
          <td><input type="text" name="<?= $p ?>row_price_<?= $c ?>[]" value="<?= e($row['prices'][$c] ?? '') ?>"/></td>
          <?php endforeach; ?>
          <td><input type="text" name="<?= $p ?>row_period[]" value="<?= e($row['period']) ?>"/></td>
        </tr>
        <?php endforeach; ?>
      </table>
      <p class="hint">Bir satırı silmek için "Paket Adı" alanını boşaltıp kaydedin.</p>
    </div>
    <?php endforeach; ?>
    <div class="card">
      <h2>DİPNOT</h2>
      <textarea name="price_note" style="min-height:90px"><?= e($db['prices']['note'] ?? '') ?></textarea>
    </div>
    <button class="btn" type="submit">Kaydet</button>
  </form>
  <?php elseif ($tab === 'pages'):
    $ab = $db['settings']['about_page'] ?? [];
    $co = $db['settings']['contact_page'] ?? [];
    $pr = $db['settings']['prices_page'] ?? [];
  ?>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="settings"/>
    <div class="card">
      <h2>HAKKIMIZDA SAYFASI</h2>
      <p class="hint">hakkimizda.php — Hero başlığında &lt;br&gt; ve &lt;span class="outline"&gt;...&lt;/span&gt; kullanabilirsiniz.</p>
      <div class="grid2">
        <div><label>Meta Title</label><input type="text" name="about_page_meta_title" value="<?= e($ab['meta_title'] ?? '') ?>"/></div>
        <div><label>Meta Description</label><input type="text" name="about_page_meta_description" value="<?= e($ab['meta_description'] ?? '') ?>"/></div>
      </div>
      <label>Hero Başlığı</label><input type="text" name="about_page_hero_title" value="<?= e($ab['hero_title'] ?? '') ?>"/>
      <label>Hikâye Metni (paragrafları BOŞ SATIR ile ayırın)</label>
      <textarea name="about_page_story" style="min-height:220px"><?= e(implode("\n\n", $ab['story'] ?? [])) ?></textarea>
      <label>Atölye & Ekipman Listesi (her satıra bir madde)</label>
      <textarea name="about_page_equipment" style="min-height:150px"><?= e(implode("\n", $ab['equipment'] ?? [])) ?></textarea>
    </div>
    <div class="card">
      <h2>İLETİŞİM SAYFASI</h2>
      <p class="hint">iletisim.php — Adres, telefon, e-posta, harita ve çalışma saatleri "Site Ayarları" sekmesinden yönetilir.</p>
      <div class="grid2">
        <div><label>Meta Title</label><input type="text" name="contact_page_meta_title" value="<?= e($co['meta_title'] ?? '') ?>"/></div>
        <div><label>Meta Description</label><input type="text" name="contact_page_meta_description" value="<?= e($co['meta_description'] ?? '') ?>"/></div>
      </div>
      <label>Hero Başlığı</label><input type="text" name="contact_page_hero_title" value="<?= e($co['hero_title'] ?? '') ?>"/>
      <label>Giriş Metni</label><textarea name="contact_page_intro"><?= e($co['intro'] ?? '') ?></textarea>
    </div>
    <div class="card">
      <h2>FİYATLAR SAYFASI</h2>
      <p class="hint">fiyatlar.php — Tablolar "Fiyatlar" sekmesinden yönetilir.</p>
      <div class="grid2">
        <div><label>Meta Title</label><input type="text" name="prices_page_meta_title" value="<?= e($pr['meta_title'] ?? '') ?>"/></div>
        <div><label>Meta Description</label><input type="text" name="prices_page_meta_description" value="<?= e($pr['meta_description'] ?? '') ?>"/></div>
      </div>
      <label>Hero Başlığı</label><input type="text" name="prices_page_hero_title" value="<?= e($pr['hero_title'] ?? '') ?>"/>
      <label>Giriş Metni</label><textarea name="prices_page_intro"><?= e($pr['intro'] ?? '') ?></textarea>
    </div>
    <button class="btn" type="submit">Kaydet</button>
  </form>
  <?php endif; ?>
</div>
<?php endif; ?>
</body>
</html>

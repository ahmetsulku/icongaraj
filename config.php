<?php
/**
 * ICON Garaj — config.php
 * JSON veri katmanı + global yardımcı fonksiyonlar
 */

define('ICON_DB_PATH', __DIR__ . '/data/db.json');
define('ICON_ADMIN_PASSWORD', 'icon2024!'); // <-- Canlıya almadan önce mutlaka değiştirin
define('ICON_BASE_URL', ''); // Alt dizinde çalışıyorsa örn: '/icongaraj'
define('ICON_UPLOAD_DIR', __DIR__ . '/assets/img/uploads'); // Logo yükleme klasörü (yazılabilir olmalı)

mb_internal_encoding('UTF-8');

/** db.json'u okur (istek başına 1 kez, statik cache). */
function db_read(bool $fresh = false): array {
    static $cache = null;
    if ($cache !== null && !$fresh) return $cache;
    if (!is_file(ICON_DB_PATH)) {
        die('HATA: data/db.json bulunamadı.');
    }
    $raw = file_get_contents(ICON_DB_PATH);
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        die('HATA: db.json geçersiz JSON içeriyor: ' . json_last_error_msg());
    }
    return $cache = $data;
}

/** db.json'a atomik + kilitli yazar. */
function db_write(array $data): bool {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) return false;
    $tmp = ICON_DB_PATH . '.tmp';
    $fp = fopen($tmp, 'w');
    if (!$fp) return false;
    $ok = flock($fp, LOCK_EX) && fwrite($fp, $json) !== false;
    flock($fp, LOCK_UN);
    fclose($fp);
    return $ok && rename($tmp, ICON_DB_PATH);
}

/* ── Kısayollar ─────────────────────────────────────── */

function site_settings(): array { return db_read()['settings'] ?? []; }
function setting(string $key, $default = '') { return site_settings()[$key] ?? $default; }
function all_brands(): array { return db_read()['brands'] ?? []; }
function all_services(): array { return db_read()['services'] ?? []; }
function price_data(): array { return db_read()['prices'] ?? ['tabs' => [], 'note' => '']; }

function get_service(string $slug): ?array {
    foreach (all_services() as $s) if (($s['slug'] ?? '') === $slug) return $s;
    return null;
}
function get_brand(string $slug): ?array {
    foreach (all_brands() as $b) if (($b['slug'] ?? '') === $slug) return $b;
    return null;
}

/* ── Görünüm yardımcıları ───────────────────────────── */

/** XSS güvenli çıktı. */
function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/** Kontrollü HTML alanları için (sadece admin'in girdiği <br>, <span class="outline"> vb. izinli). */
function e_html(?string $str): string {
    return strip_tags((string)$str, '<br><b><strong><em><i><span>');
}

function url(string $path = ''): string {
    return ICON_BASE_URL . '/' . ltrim($path, '/');
}
function service_url(string $slug): string {
    return url('hizmet-detay.php?slug=' . rawurlencode($slug));
}
function brand_url(string $slug): string {
    return url('marka-detay.php?slug=' . rawurlencode($slug));
}
function asset(string $path): string {
    return url('assets/' . ltrim($path, '/'));
}

/** Sadece rakam içeren WhatsApp numarası (örn 905337781257). */
function wa_number(): string {
    $n = setting('whatsapp_number', '');
    if ($n === '') $n = preg_replace('/\D+/', '', setting('phone_link', ''));
    return preg_replace('/\D+/', '', (string)$n);
}
/** Hazır metinli wa.me linki. */
function wa_link(string $text = ''): string {
    $u = 'https://wa.me/' . wa_number();
    return $text !== '' ? $u . '?text=' . rawurlencode($text) : $u;
}
/** tel: linki. */
function tel_link(): string {
    return 'tel:' . setting('phone_link', '');
}

/** Çalışma saatleri aralığından 30 dakikalık randevu slotları üretir. */
function time_slots(string $start = '', string $end = '', int $step = 30): array {
    $start = $start ?: setting('work_start', '08:30');
    $end   = $end   ?: setting('work_end', '19:00');
    [$sh, $sm] = array_map('intval', explode(':', $start) + [1 => 0]);
    [$eh, $em] = array_map('intval', explode(':', $end) + [1 => 0]);
    $slots = [];
    for ($m = $sh * 60 + $sm; $m <= $eh * 60 + $em - $step; $m += $step) {
        $slots[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
    }
    return $slots;
}

/** Logo yüklenmişse yolunu, yoksa boş string döner. */
function logo_src(): string {
    $l = trim((string)setting('logo', ''));
    if ($l === '') return '';
    return preg_match('#^https?://#i', $l) ? $l : url($l);
}

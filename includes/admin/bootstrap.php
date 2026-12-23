<?php
/**
 * Admin panel bootstrap: site bootstrap + auth, uploads, view helpers, settings schema.
 */
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Uploader.php';
require_once __DIR__ . '/HtmlSanitizer.php';
require_once __DIR__ . '/settings-schema.php';

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate');

/** Base URL path of the admin, e.g. "/admin" or "/benda/admin". */
function admin_base(): string
{
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/index.php')), '/');
}

/** Base URL path of the public site, e.g. "" or "/benda". */
function site_base(): string
{
    return rtrim(dirname(admin_base()), '/\\');
}

function admin_url(string $path = ''): string
{
    return admin_base() . '/' . ltrim($path, '/');
}

/** URL of a site file such as "assets/css/admin.css" or "uploads/x.png". */
function site_url(string $path = ''): string
{
    return site_base() . '/' . ltrim($path, '/');
}

function admin_asset(string $path): string
{
    $file = __DIR__ . '/../../' . ltrim($path, '/');
    return e(site_url($path) . '?v=' . (is_file($file) ? filemtime($file) : '1'));
}

function admin_redirect(string $path = ''): never
{
    redirect(admin_url($path));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function require_csrf(): void
{
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Sesi formulir kedaluwarsa. Silakan ulangi.');
        redirect($_SERVER['HTTP_REFERER'] ?? admin_url());
    }
}

/* ---------- Old input & validation errors (Post/Redirect/Get) ---------- */

function with_errors(array $errors, array $old, string $back): never
{
    flash_set('errors', $errors);
    flash_set('old', $old);
    admin_redirect($back);
}

function old(string $key, mixed $default = ''): string
{
    static $old = null;
    $old ??= flash_get('old', []);
    $v = array_key_exists($key, $old) ? $old[$key] : $default;
    return e(is_scalar($v) ? (string) $v : '');
}

function errors(): array
{
    static $errors = null;
    $errors ??= flash_get('errors', []);
    return $errors;
}

function error_for(string $key): string
{
    $err = errors()[$key] ?? null;
    return $err ? '<p class="form-error">' . e($err) . '</p>' : '';
}

function input(string $key): string
{
    return trim((string) ($_POST[$key] ?? ''));
}

function fmt_date(?string $dt, string $format = 'd/m/Y H:i'): string
{
    return $dt ? date($format, strtotime($dt)) : '-';
}

/**
 * Handle an optional image upload of a normal form (services, categories, articles).
 * Returns the path to store: new upload, the current one, or null when removed.
 */
function image_from_form(?string $current, array $old, string $back): ?string
{
    try {
        $new = Uploader::image($_FILES['gambar'] ?? []);
    } catch (RuntimeException $e) {
        with_errors(['gambar' => $e->getMessage()], $old, $back);
    }
    if ($new === null && empty($_POST['hapus_gambar'])) {
        return $current;
    }
    Uploader::delete($current);
    return $new;
}

/** Image upload field used by those forms. */
function image_input(?string $current, string $label, string $help): string
{
    $hasImg = $current && is_file(__DIR__ . '/../../' . $current);
    return '<div><label for="gambar" class="form-label">' . e($label) . '</label><div class="image-field">'
        . '<div class="image-field__preview" data-image-preview>' . ($hasImg ? '<img src="' . e(site_url($current)) . '" alt="Gambar saat ini">' : icon('image')) . '</div>'
        . '<div class="stack-sm grow"><input id="gambar" type="file" name="gambar" accept="image/png,image/jpeg,image/webp" class="form-input" data-image-input>'
        . '<p class="help">' . e($help) . '</p>'
        . ($hasImg ? '<label class="check small"><input type="checkbox" name="hapus_gambar" value="1"> <span>Hapus gambar ini</span></label>' : '')
        . '</div></div>' . error_for('gambar') . '</div>';
}

/* ---------- Rendering ---------- */

/** Render a view inside the admin layout. */
function render(string $view, array $data = [], string $title = 'Dashboard'): never
{
    global $company;
    $data += ['admin' => Auth::user(), 'pageTitle' => $title, 'company' => $company];
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/views/' . $view . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/views/layout.php';
    exit;
}

function require_login(): void
{
    if (!Auth::check()) {
        admin_redirect('login');
    }
}

function slugify(string $text, string $fallback = 'kategori'): string
{
    $text = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text) ?? '', '-'));
    return $text !== '' ? $text : $fallback;
}

/** Store one admin-edited setting (JSON). Null removes it, so the default from data.php is used again. */
function setting_save(string $key, mixed $value): void
{
    if ($value === null) {
        Db::run('DELETE FROM settings WHERE kunci = :k', ['k' => $key]);
        return;
    }
    Db::run(
        'INSERT INTO settings (kunci, nilai) VALUES (:k, :v) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)',
        ['k' => $key, 'v' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]
    );
}

function setting_stored(string $key): bool
{
    return (bool) Db::scalar('SELECT 1 FROM settings WHERE kunci = :k', ['k' => $key]);
}

const MESSAGE_STATUS = ['baru' => 'Baru', 'dibaca' => 'Dibaca', 'dibalas' => 'Dibalas'];

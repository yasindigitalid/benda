<?php
/**
 * Builds the $company content array used by the website.
 * Order: config/data.php (defaults) → `settings` table (values saved in the admin panel)
 *        → services & categories from the database.
 * If the database is not configured or unreachable, data.php is used as-is.
 */
declare(strict_types=1);

/** Default hero background (Unsplash, photo by Vitaly Gariev – free Unsplash License; shown mirrored). */
const HERO_DEFAULT = 'assets/img/hero-handshake.webp';

const LOGO_DEFAULT = 'assets/img/logo.png';

function company_defaults(): array
{
    $company = require __DIR__ . '/../config/data.php';
    $company['logo'] = $company['logo'] ?? LOGO_DEFAULT;
    $company['hero_image'] = $company['hero_image'] ?? HERO_DEFAULT;
    $company['seo']  = ($company['seo'] ?? []) + [
        'title'       => 'CV Berkah Nusantara Damai (Benda) – Penyedia Barang & Jasa | We Trust Each Other',
        'description' => 'CV Berkah Nusantara Damai (Benda), Kota Tangerang: penyedia pengadaan barang dan jasa untuk lembaga, instansi, sekolah dan perorangan. Mitra SIPLah Toko LADANG & SIPLah Blibli.',
        'keywords'    => 'CV Berkah Nusantara Damai, Benda, pengadaan barang dan jasa, SIPLah, SIPLah Blibli, SIPLah Toko LADANG, supplier Tangerang',
        'og_image'    => 'assets/img/og-image.png',
    ];
    return $company;
}

function load_company(): array
{
    $company = company_defaults();

    if (Db::available()) {
        try {
            foreach (Db::all('SELECT kunci, nilai FROM settings') as $row) {
                $value = json_decode((string) $row['nilai'], true);
                // These may be emptied on purpose (= hide that text); other empty values keep the default.
                $mayBeEmpty = preg_match('/^(ui|nav|scripts)\./', $row['kunci']) === 1;
                if ($value !== null && ($value !== '' || $mayBeEmpty)) {
                    array_set_path($company, $row['kunci'], $value);
                }
            }

            $cats = Db::all('SELECT slug, nama FROM service_categories ORDER BY urutan, nama');
            $company['service_categories'] = array_column($cats, 'nama', 'slug');
            $company['services'] = array_map(
                static fn (array $s): array => [
                    'title'    => $s['judul'],
                    'category' => $s['kategori'],
                    'icon'     => $s['ikon'],
                    'text'     => $s['deskripsi'],
                    'image'    => ($s['gambar'] ?: $s['kategori_gambar']) ?: null,
                ],
                Db::all(
                    'SELECT s.judul, s.deskripsi, s.ikon, s.gambar, c.slug AS kategori, c.gambar AS kategori_gambar
                       FROM services s JOIN service_categories c ON c.id = s.category_id
                      WHERE s.aktif = 1
                   ORDER BY s.urutan, s.id'
                )
            );
        } catch (Throwable $e) {
            error_log('[benda] content from database failed, using data.php: ' . $e->getMessage());
            $company = company_defaults();
        }
    }

    // Values derived from what the admin types, so they never get out of sync.
    $c = &$company['contact'];
    $c['whatsapp_intl'] = wa_intl($c['whatsapp_display']);
    $c['phone_e164']    = '+' . $c['whatsapp_intl'];
    $c['website_display'] = preg_replace('#^https?://#i', '', rtrim($c['website_url'], '/'));
    unset($c);

    return $company;
}

/** "0881 0107 00789" → "62881010700789" */
function wa_intl(string $number): string
{
    $digits = preg_replace('/\D+/', '', $number) ?? '';
    return str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
}

/** Set a nested array value by "a.b.c" path. */
function array_set_path(array &$arr, string $path, mixed $value): void
{
    $ref = &$arr;
    foreach (explode('.', $path) as $part) {
        if (!is_array($ref)) {
            $ref = [];
        }
        $ref = &$ref[$part];
    }
    $ref = $value;
}

function array_get_path(array $arr, string $path, mixed $default = null): mixed
{
    foreach (explode('.', $path) as $part) {
        if (!is_array($arr) || !array_key_exists($part, $arr)) {
            return $default;
        }
        $arr = $arr[$part];
    }
    return $arr;
}

/** Escape text, then turn *word* into <em>word</em> (safe: runs after escaping). */
function rich_text(string $text): string
{
    return nl2br(preg_replace('/\*(.+?)\*/s', '<em>$1</em>', e($text)) ?? '', false);
}

/* ---------------- Editable section texts ($company['ui']) ---------------- */

/** Fill placeholders such as {jumlah}, {brand} or {tahun} with live values. */
function fill(string $text): string
{
    global $company;
    if (!str_contains($text, '{')) {
        return $text;
    }
    $legal = array_column($company['legal'], 'value', 'label');
    return strtr($text, [
        '{jumlah}'        => (string) count($company['services']),
        '{kategori}'      => (string) count($company['service_categories']),
        '{mitra}'         => (string) count($company['partners']),
        '{tahun_berdiri}' => substr((string) $company['founded'], 0, 4),
        '{tahun}'         => date('Y'),
        '{brand}'         => $company['brand'],
        '{perusahaan}'    => $company['name'],
        '{tagline}'       => $company['tagline'],
        '{nib}'           => $legal['NIB'] ?? '',
        '{kbli}'          => $legal['KBLI'] ?? '',
    ]);
}

/** Plain (unescaped) section text, e.g. ui('hero.title'). Escape it with e() or ui_title(). */
function ui(string $key): string
{
    global $company;
    $v = array_get_path($company['ui'], $key, '');
    return is_scalar($v) ? fill((string) $v) : '';
}

/**
 * Logo for a dark background ('light') or a small square ('mark'). The built-in logo has its own versions;
 * a logo uploaded in the admin is used as it is (on dark backgrounds with a white tile, see logo_class()).
 */
function logo_for(string $variant): string
{
    global $company;
    if ($company['logo'] !== LOGO_DEFAULT) {
        return $company['logo'];
    }
    return $variant === 'light' ? 'assets/img/logo-light.png' : 'assets/img/favicon.png';
}

function logo_class(): string
{
    global $company;
    return $company['logo'] === LOGO_DEFAULT ? '' : 'logo-tile';
}

/** List values: checklist, statistics, badges. */
function ui_list(string $key): array
{
    global $company;
    $v = array_get_path($company['ui'], $key, []);
    return is_array($v) ? array_values($v) : [];
}

function ui_on(string $key): bool
{
    return ui($key) === '1';
}

/** Escaped title HTML; *word* becomes a coloured highlight. */
function ui_title(string $key): string
{
    return preg_replace('/\*(.+?)\*/s', '<span class="hl">$1</span>', e(ui($key))) ?? '';
}

/** href (+ target for external links). An empty link opens WhatsApp with the general message. */
function link_attrs(string $link): string
{
    global $company;
    if ($link === '') {
        $link = wa_link($company['contact']['whatsapp_intl'], ui('wa_message'));
    }
    return 'href="' . e($link) . '"' . (preg_match('#^https?://#i', $link) ? ' target="_blank" rel="noopener"' : '');
}

/** Menu items, without emptied labels and sections that are switched off. */
function nav_items(): array
{
    global $company;
    $sections = ['tentang' => 'about', 'layanan' => 'services', 'visi-misi' => 'vm', 'cara-kerja' => 'steps', 'legalitas' => 'legal', 'faq' => 'faq', 'kontak' => 'contact'];
    return array_filter(
        $company['nav'],
        static fn ($label, $id): bool => trim((string) $label) !== '' && (!isset($sections[$id]) || ui_on($sections[$id] . '.show')),
        ARRAY_FILTER_USE_BOTH
    );
}

/** Icon of a menu item in the phone menu (bottom sheet). */
function nav_icon(string $id): string
{
    return [
        'beranda' => 'home', 'tentang' => 'users', 'layanan' => 'package', 'visi-misi' => 'target', 'cara-kerja' => 'route',
        'legalitas' => 'shield-check', 'faq' => 'help', 'kontak' => 'mail',
    ][$id] ?? 'arrow-right';
}

/* ---------------- Custom code (Insert Header & Footer) ---------------- */

function has_custom_code(): bool
{
    global $company;
    return trim(implode('', array_map('strval', $company['scripts'] ?? []))) !== '';
}

/** Code pasted by the admin, printed as-is. <script>/<style> tags get the CSP nonce so they may run.
 *  The attribute is unquoted on purpose, so "<script" inside a JS string does not break. */
function custom_code(string $slot): string
{
    global $company;
    $code = trim((string) ($company['scripts'][$slot] ?? ''));
    if ($code === '') {
        return '';
    }
    return preg_replace('/<(script|style)\b(?![^>]*\snonce=)/i', '<$1 nonce=' . csp_nonce(), $code) . "\n";
}

<?php
/**
 * Artikel: written and read in the admin only. There is deliberately no public route,
 * link, or sitemap entry for articles.
 */
declare(strict_types=1);

const ARTICLE_STATUS = ['terbit' => 'Terbit', 'terjadwal' => 'Terjadwal', 'draf' => 'Draft'];

/** 'draf', 'terjadwal' (publish date still ahead) or 'terbit'. */
function article_status(array $a): string
{
    return match (true) {
        $a['status'] === 'draf'                    => 'draf',
        strtotime($a['published_at']) > time()     => 'terjadwal',
        default                                    => 'terbit',
    };
}

function article_status_pill(array $a): string
{
    $s = article_status($a);
    $class = ['terbit' => 'status-dibalas', 'terjadwal' => 'status-dibaca', 'draf' => 'status-off'][$s];
    return '<span class="status-pill ' . $class . '">' . e(ARTICLE_STATUS[$s]) . '</span>';
}

/* Images inside an article are stored as "uploads/…", so moving the site to another folder keeps them working. */
function article_html_for_storage(string $html): string
{
    return str_replace('src="' . site_url('uploads/'), 'src="uploads/', $html);
}

function article_html_for_view(string $html): string
{
    return str_replace('src="uploads/', 'src="' . e(site_url('uploads/')), $html);
}

function articles_index(): never
{
    $q      = trim((string) ($_GET['q'] ?? ''));
    $status = isset(ARTICLE_STATUS[$_GET['status'] ?? '']) ? (string) $_GET['status'] : '';
    $where  = ' WHERE 1=1';
    $p      = [];
    if ($status !== '') {
        $where .= match ($status) {
            'draf'      => " AND status = 'draf'",
            'terjadwal' => " AND status = 'terbit' AND published_at > :now",
            'terbit'    => " AND status = 'terbit' AND published_at <= :now",
        };
        if ($status !== 'draf') {
            $p['now'] = date('Y-m-d H:i:s');
        }
    }
    if ($q !== '') {
        $where .= ' AND (judul LIKE :q1 OR ringkasan LIKE :q2 OR isi LIKE :q3)';
        $p['q1'] = $p['q2'] = $p['q3'] = '%' . $q . '%';
    }
    $perPage  = 20;
    $total    = (int) Db::scalar('SELECT COUNT(*) FROM articles' . $where, $p);
    $pages    = max(1, (int) ceil($total / $perPage));
    $page     = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
    $offset   = ($page - 1) * $perPage;
    $articles = Db::all("SELECT id, judul, slug, gambar, status, published_at FROM articles{$where} ORDER BY published_at DESC, id DESC LIMIT {$perPage} OFFSET {$offset}", $p);
    render('articles/index', compact('articles', 'q', 'status', 'total', 'page', 'pages'), 'Artikel');
}

function article_or_back(int $id): array
{
    $a = Db::one('SELECT * FROM articles WHERE id = :id', ['id' => $id]);
    if (!$a) {
        flash_set('error', 'Artikel tidak ditemukan.');
        admin_redirect('artikel');
    }
    return $a;
}

/** The article as visitors would see it, in the website design. Only reachable from the admin. */
function articles_show(int $id): never
{
    $a = article_or_back($id);
    $a['isi'] = article_html_for_view($a['isi']);
    $others = Db::all("SELECT id, judul, ringkasan, gambar, waktu_baca, published_at FROM articles
                        WHERE id <> :id AND status = 'terbit' AND published_at <= :now ORDER BY published_at DESC, id DESC LIMIT 3", ['id' => $id, 'now' => date('Y-m-d H:i:s')]);
    article_preview('article', ['article' => $a, 'others' => $others], [
        'title'       => $a['meta_title'] ?: $a['judul'],
        'description' => $a['meta_description'] ?: $a['ringkasan'],
    ], 'artikel/' . $id, 'artikel/' . $id . '/edit');
}

/** The article list as visitors would see it: published articles only. */
function articles_list_preview(): never
{
    $articles = Db::all("SELECT id, judul, ringkasan, gambar, waktu_baca, published_at FROM articles
                          WHERE status = 'terbit' AND published_at <= :now ORDER BY published_at DESC, id DESC LIMIT 30", ['now' => date('Y-m-d H:i:s')]);
    article_preview('article-list', ['articles' => $articles], [
        'title' => 'Artikel', 'description' => 'Panduan dan informasi seputar pengadaan barang dan jasa.',
    ], 'artikel/tampilan', 'artikel');
}

function article_preview(string $section, array $data, array $page, string $path, string $back): never
{
    global $company;
    $company['scripts'] = []; // pasted scripts never run inside the admin
    $page += ['keywords' => '', 'canonical' => SITE_URL . '/', 'robots' => 'noindex, nofollow', 'hero' => false,
              'base' => site_url(), 'path' => admin_url($path)];
    $page['title'] .= ' | ' . $company['brand'];
    $articleUrl = static fn (array $row): string => admin_url('artikel/' . $row['id']);
    $listUrl    = admin_url('artikel/tampilan');
    $backUrl    = admin_url($back);
    $note       = 'Halaman ini hanya bisa dibuka dari admin, tidak tampil untuk pengunjung.';
    extract($data, EXTR_SKIP);
    require __DIR__ . '/views/articles/preview.php';
    exit;
}

function articles_form(int $id = 0): never
{
    render('articles/form', ['a' => $id ? article_or_back($id) : null], $id ? 'Edit Artikel' : 'Tulis Artikel');
}

function articles_save(int $id = 0): never
{
    $current = $id ? article_or_back($id) : null;
    $draft   = input('aksi') === 'draft';
    $isi     = article_html_for_storage(HtmlSanitizer::clean(input('isi')));
    $plain   = trim(html_entity_decode(strip_tags($isi), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $data = [
        'judul'            => input('judul'),
        'slug'             => slugify(input('slug') ?: input('judul'), 'artikel'),
        'ringkasan'        => input('ringkasan'),
        'isi'              => $isi,
        'meta_title'       => input('meta_title'),
        'meta_description' => input('meta_description'),
        'published_at'     => input('published_at'),
    ];

    // A draft only needs a title; publishing needs the complete article.
    $errors = [];
    if (mb_strlen($data['judul']) < 3 || mb_strlen($data['judul']) > 200) {
        $errors['judul'] = 'Judul wajib diisi (3–200 karakter).';
    }
    if (strlen($data['slug']) > 220) {
        $errors['slug'] = 'Slug maksimal 220 karakter.';
    } elseif (Db::scalar('SELECT 1 FROM articles WHERE slug = :s AND id <> :id', ['s' => $data['slug'], 'id' => $id])) {
        $errors['slug'] = 'Slug sudah dipakai artikel lain.';
    }
    if (mb_strlen($data['ringkasan']) > 300) {
        $errors['ringkasan'] = 'Ringkasan maksimal 300 karakter.';
    } elseif (!$draft && $data['ringkasan'] === '') {
        $errors['ringkasan'] = 'Ringkasan wajib diisi sebelum diterbitkan.';
    }
    if (strlen($isi) > 1000000) {
        $errors['isi'] = 'Konten artikel terlalu panjang.';
    } elseif (!$draft && $plain === '') {
        $errors['isi'] = 'Konten wajib diisi sebelum diterbitkan.';
    }
    if (mb_strlen($data['meta_title']) > 70) {
        $errors['meta_title'] = 'Meta title maksimal 70 karakter.';
    }
    if (mb_strlen($data['meta_description']) > 170) {
        $errors['meta_description'] = 'Meta description maksimal 170 karakter.';
    }
    $date = $data['published_at'] === '' ? new DateTime() : DateTime::createFromFormat('Y-m-d\TH:i', substr($data['published_at'], 0, 16));
    if (!$date) {
        $errors['published_at'] = 'Tanggal terbit tidak valid.';
    }
    $back = $id ? "artikel/$id/edit" : 'artikel/tulis';
    if ($errors) {
        with_errors($errors, $data, $back);
    }
    $data['gambar'] = image_from_form($current['gambar'] ?? null, $data, $back);
    $data['published_at'] = $date->format('Y-m-d H:i:s');
    $data['waktu_baca']   = max(1, (int) ceil(count(preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY) ?: []) / 200));
    $data['status']       = $draft ? 'draf' : 'terbit';

    if ($id) {
        $set = implode(', ', array_map(static fn (string $c): string => "$c = :$c", array_keys($data)));
        Db::run("UPDATE articles SET $set WHERE id = :id", $data + ['id' => $id]);
    } else {
        Db::run('INSERT INTO articles (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')', $data);
        $id = Db::lastId();
    }
    flash_set('success', 'Artikel "' . $data['judul'] . '" disimpan. Status: ' . ARTICLE_STATUS[article_status($data)] . '.');
    admin_redirect("artikel/$id/edit");
}

/** Image upload from the editor (fetch, JSON answer). */
function articles_upload(): never
{
    header('Content-Type: application/json; charset=UTF-8');
    try {
        $path = Uploader::image($_FILES['gambar'] ?? [], 'uploads/artikel');
        if ($path === null) {
            throw new RuntimeException('Tidak ada file yang dipilih.');
        }
        echo json_encode(['url' => site_url($path)]);
    } catch (RuntimeException $e) {
        http_response_code(422);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

function articles_delete(int $id): never
{
    $a = article_or_back($id);
    Db::run('DELETE FROM articles WHERE id = :id', ['id' => $id]);
    Uploader::delete($a['gambar']);
    preg_match_all('#src="(uploads/[^"]+)"#', $a['isi'], $m);
    foreach (array_unique($m[1]) as $img) {
        if (!Db::scalar('SELECT 1 FROM articles WHERE isi LIKE :p', ['p' => '%' . $img . '%'])) {
            Uploader::delete($img); // not used by another article
        }
    }
    flash_set('success', 'Artikel dihapus.');
    admin_redirect('artikel');
}


<?php
/**
 * Admin route handlers (controller functions). Views live in includes/admin/views/.
 */
declare(strict_types=1);

/* =========================== Auth =========================== */

function auth_form(): never
{
    if (Auth::check()) {
        admin_redirect();
    }
    global $company;
    $locked = Auth::lockedSeconds();
    require __DIR__ . '/views/login.php';
    exit;
}

function auth_login(): never
{
    $username = input('username');
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        flash_set('error', 'Username dan password wajib diisi.');
        with_errors([], ['username' => $username], 'login');
    }
    if (Auth::lockedSeconds() > 0) {
        flash_set('error', 'Terlalu banyak percobaan. Coba lagi dalam ' . ceil(Auth::lockedSeconds() / 60) . ' menit.');
        admin_redirect('login');
    }
    if (!Auth::attempt($username, $password)) {
        usleep(400000); // slow down brute force
        flash_set('error', Auth::lockedSeconds() > 0
            ? 'Terlalu banyak percobaan. Login dikunci 5 menit.'
            : 'Username atau password salah.');
        with_errors([], ['username' => $username], 'login');
    }
    admin_redirect();
}

function auth_logout(): never
{
    Auth::logout();
    flash_set('success', 'Anda telah keluar.');
    admin_redirect('login');
}

/* =========================== Dashboard =========================== */

function dashboard_index(): never
{
    $stats = [
        'layanan'   => (int) Db::scalar('SELECT COUNT(*) FROM services'),
        'aktif'     => (int) Db::scalar('SELECT COUNT(*) FROM services WHERE aktif = 1'),
        'kategori'  => (int) Db::scalar('SELECT COUNT(*) FROM service_categories'),
        'baru'      => (int) Db::scalar("SELECT COUNT(*) FROM inquiries WHERE status = 'baru'"),
        'pesan'     => (int) Db::scalar('SELECT COUNT(*) FROM inquiries'),
        'artikel'   => (int) Db::scalar('SELECT COUNT(*) FROM articles'),
        'bulan_ini' => (int) Db::scalar("SELECT COUNT(*) FROM inquiries WHERE created_at >= DATE_FORMAT(NOW(), '%Y-%m-01')"),
    ];
    $messages = Db::all('SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 6');
    $lastEdit = Db::scalar('SELECT MAX(t) FROM (SELECT MAX(updated_at) t FROM settings UNION ALL SELECT MAX(updated_at) FROM services UNION ALL SELECT MAX(updated_at) FROM service_categories) x');
    render('dashboard', compact('stats', 'messages', 'lastEdit'), 'Dashboard');
}

/* =========================== Layanan =========================== */

function categories_options(): array
{
    return Db::all('SELECT id, nama FROM service_categories ORDER BY urutan, nama');
}

function services_index(): never
{
    $q   = trim((string) ($_GET['q'] ?? ''));
    $cat = (int) ($_GET['kategori'] ?? 0);
    $sql = 'SELECT s.*, c.nama AS kategori FROM services s JOIN service_categories c ON c.id = s.category_id WHERE 1=1';
    $p   = [];
    if ($q !== '') {
        $sql .= ' AND (s.judul LIKE :q OR s.deskripsi LIKE :q2)';
        $p['q'] = $p['q2'] = '%' . $q . '%';
    }
    if ($cat) {
        $sql .= ' AND s.category_id = :c';
        $p['c'] = $cat;
    }
    $services   = Db::all($sql . ' ORDER BY s.urutan, s.id', $p);
    $categories = categories_options();
    render('services/index', compact('services', 'categories', 'q', 'cat'), 'Layanan');
}

function services_form(int $id = 0): never
{
    $s = null;
    if ($id) {
        $s = Db::one('SELECT * FROM services WHERE id = :id', ['id' => $id]);
        if (!$s) {
            flash_set('error', 'Layanan tidak ditemukan.');
            admin_redirect('layanan');
        }
    }
    $categories = categories_options();
    if (!$categories) {
        flash_set('error', 'Buat kategori terlebih dahulu sebelum menambah layanan.');
        admin_redirect('kategori/tambah');
    }
    $nextOrder = (int) Db::scalar('SELECT COALESCE(MAX(urutan), 0) + 1 FROM services');
    render('services/form', compact('s', 'categories', 'nextOrder'), $id ? 'Edit Layanan' : 'Tambah Layanan');
}

function services_save(int $id = 0): never
{
    $data = [
        'judul'       => input('judul'),
        'category_id' => (int) input('category_id'),
        'deskripsi'   => input('deskripsi'),
        'ikon'        => input('ikon'),
        'urutan'      => (int) input('urutan'),
        'aktif'       => isset($_POST['aktif']) ? 1 : 0,
    ];
    $errors = [];
    if (mb_strlen($data['judul']) < 3 || mb_strlen($data['judul']) > 255) {
        $errors['judul'] = 'Nama layanan wajib diisi (3–255 karakter).';
    }
    if (!Db::scalar('SELECT 1 FROM service_categories WHERE id = :id', ['id' => $data['category_id']])) {
        $errors['category_id'] = 'Pilih kategori.';
    }
    if (mb_strlen($data['deskripsi']) > 500) {
        $errors['deskripsi'] = 'Deskripsi maksimal 500 karakter.';
    }
    if (!in_array($data['ikon'], icon_choices(), true)) {
        $errors['ikon'] = 'Pilih ikon dari daftar.';
    }
    $back = $id ? "layanan/$id/edit" : 'layanan/tambah';
    if ($errors) {
        with_errors($errors, $data, $back);
    }

    $current = $id ? Db::scalar('SELECT gambar FROM services WHERE id = :id', ['id' => $id]) : null;
    $data['gambar'] = image_from_form(is_string($current) ? $current : null, $data, $back);

    if ($id) {
        Db::run('UPDATE services SET judul=:judul, category_id=:category_id, deskripsi=:deskripsi, ikon=:ikon, gambar=:gambar, urutan=:urutan, aktif=:aktif WHERE id=:id', $data + ['id' => $id]);
        flash_set('success', 'Layanan diperbarui.');
    } else {
        Db::run('INSERT INTO services (judul, category_id, deskripsi, ikon, gambar, urutan, aktif) VALUES (:judul, :category_id, :deskripsi, :ikon, :gambar, :urutan, :aktif)', $data);
        flash_set('success', 'Layanan ditambahkan.');
    }
    admin_redirect('layanan');
}

function services_toggle(int $id): never
{
    Db::run('UPDATE services SET aktif = 1 - aktif WHERE id = :id', ['id' => $id]);
    flash_set('success', 'Status tampil layanan diubah.');
    redirect($_SERVER['HTTP_REFERER'] ?? admin_url('layanan'));
}

function services_delete(int $id): never
{
    $img = Db::scalar('SELECT gambar FROM services WHERE id = :id', ['id' => $id]);
    Uploader::delete(is_string($img) ? $img : null);
    $n = Db::run('DELETE FROM services WHERE id = :id', ['id' => $id]);
    flash_set($n ? 'success' : 'error', $n ? 'Layanan dihapus.' : 'Layanan tidak ditemukan.');
    admin_redirect('layanan');
}

/* =========================== Kategori =========================== */

function categories_index(): never
{
    $categories = Db::all(
        'SELECT c.*, COUNT(s.id) AS jumlah, SUM(s.aktif) AS jumlah_aktif
           FROM service_categories c LEFT JOIN services s ON s.category_id = c.id
       GROUP BY c.id ORDER BY c.urutan, c.nama'
    );
    render('categories/index', compact('categories'), 'Kategori Layanan');
}

function categories_form(int $id = 0): never
{
    $c = null;
    if ($id && !($c = Db::one('SELECT * FROM service_categories WHERE id = :id', ['id' => $id]))) {
        flash_set('error', 'Kategori tidak ditemukan.');
        admin_redirect('kategori');
    }
    render('categories/form', compact('c'), $id ? 'Edit Kategori' : 'Tambah Kategori');
}

function categories_save(int $id = 0): never
{
    $data = ['nama' => input('nama'), 'slug' => input('slug'), 'urutan' => (int) input('urutan')];
    $data['slug'] = slugify($data['slug'] !== '' ? $data['slug'] : $data['nama']);
    $errors = [];
    if (mb_strlen($data['nama']) < 2 || mb_strlen($data['nama']) > 100) {
        $errors['nama'] = 'Nama kategori wajib diisi (2–100 karakter).';
    }
    if (strlen($data['slug']) > 60) {
        $errors['slug'] = 'Kode maksimal 60 karakter.';
    } elseif (Db::scalar('SELECT 1 FROM service_categories WHERE slug = :s AND id <> :id', ['s' => $data['slug'], 'id' => $id])) {
        $errors['slug'] = 'Kode ini sudah dipakai kategori lain.';
    }
    $back = $id ? "kategori/$id/edit" : 'kategori/tambah';
    if ($errors) {
        with_errors($errors, $data, $back);
    }
    $current = $id ? Db::scalar('SELECT gambar FROM service_categories WHERE id = :id', ['id' => $id]) : null;
    $data['gambar'] = image_from_form(is_string($current) ? $current : null, $data, $back);
    if ($id) {
        Db::run('UPDATE service_categories SET nama=:nama, slug=:slug, gambar=:gambar, urutan=:urutan WHERE id=:id', $data + ['id' => $id]);
        flash_set('success', 'Kategori diperbarui.');
    } else {
        Db::run('INSERT INTO service_categories (nama, slug, gambar, urutan) VALUES (:nama, :slug, :gambar, :urutan)', $data);
        flash_set('success', 'Kategori ditambahkan.');
    }
    admin_redirect('kategori');
}

function categories_delete(int $id): never
{
    $used = (int) Db::scalar('SELECT COUNT(*) FROM services WHERE category_id = :id', ['id' => $id]);
    if ($used) {
        flash_set('error', "Kategori masih dipakai $used layanan. Pindahkan atau hapus layanannya dulu.");
        admin_redirect('kategori');
    }
    $img = Db::scalar('SELECT gambar FROM service_categories WHERE id = :id', ['id' => $id]);
    Uploader::delete(is_string($img) ? $img : null);
    Db::run('DELETE FROM service_categories WHERE id = :id', ['id' => $id]);
    flash_set('success', 'Kategori dihapus.');
    admin_redirect('kategori');
}

/* =========================== Pesan Masuk =========================== */

function messages_filter(): array
{
    $status = (string) ($_GET['status'] ?? '');
    $q      = trim((string) ($_GET['q'] ?? ''));
    $where  = ' WHERE 1=1';
    $p      = [];
    if (isset(MESSAGE_STATUS[$status])) {
        $where .= ' AND status = :st';
        $p['st'] = $status;
    } else {
        $status = '';
    }
    if ($q !== '') {
        $where .= ' AND (name LIKE :q1 OR phone LIKE :q2 OR email LIKE :q3 OR message LIKE :q4)';
        $p['q1'] = $p['q2'] = $p['q3'] = $p['q4'] = '%' . $q . '%';
    }
    return [$where, $p, $status, $q];
}

function messages_index(): never
{
    [$where, $p, $status, $q] = messages_filter();
    $perPage = 20;
    $total   = (int) Db::scalar('SELECT COUNT(*) FROM inquiries' . $where, $p);
    $pages   = max(1, (int) ceil($total / $perPage));
    $page    = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
    $offset  = ($page - 1) * $perPage;
    $messages = Db::all("SELECT * FROM inquiries{$where} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}", $p);
    $counts  = array_column(Db::all('SELECT status, COUNT(*) n FROM inquiries GROUP BY status'), 'n', 'status');
    render('messages/index', compact('messages', 'status', 'q', 'page', 'pages', 'total', 'counts'), 'Pesan Masuk');
}

function messages_show(int $id): never
{
    $m = Db::one('SELECT * FROM inquiries WHERE id = :id', ['id' => $id]);
    if (!$m) {
        flash_set('error', 'Pesan tidak ditemukan.');
        admin_redirect('pesan');
    }
    if ($m['status'] === 'baru') {
        Db::run("UPDATE inquiries SET status = 'dibaca' WHERE id = :id", ['id' => $id]);
        $m['status'] = 'dibaca';
    }
    render('messages/show', compact('m'), 'Detail Pesan');
}

function messages_status(int $id): never
{
    $status = input('status');
    if (isset(MESSAGE_STATUS[$status])) {
        Db::run('UPDATE inquiries SET status = :s WHERE id = :id', ['s' => $status, 'id' => $id]);
        flash_set('success', 'Status pesan diubah menjadi ' . MESSAGE_STATUS[$status] . '.');
    }
    admin_redirect("pesan/$id");
}

function messages_delete(int $id): never
{
    Db::run('DELETE FROM inquiries WHERE id = :id', ['id' => $id]);
    flash_set('success', 'Pesan dihapus.');
    admin_redirect('pesan');
}

function messages_export(): never
{
    [$where, $p] = messages_filter();
    $rows = Db::all("SELECT created_at, name, email, phone, message, status FROM inquiries{$where} ORDER BY created_at DESC", $p);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="pesan-benda-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'wb');
    fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Indonesian text correctly
    fputcsv($out, ['Tanggal', 'Nama', 'Email', 'Telepon', 'Pesan', 'Status'], ',', '"', '');
    foreach ($rows as $r) {
        // Neutralise spreadsheet formulas.
        $r = array_map(static fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v, $r);
        fputcsv($out, array_values($r), ',', '"', '');
    }
    fclose($out);
    exit;
}

/* =========================== Pengaturan =========================== */

function settings_index(): never
{
    global $company;
    $tab = (string) ($_GET['tab'] ?? 'umum');
    if (!isset(SETTINGS_TABS[$tab])) {
        $tab = 'umum';
    }
    if (!empty(SETTINGS_TABS[$tab]['menu'])) {
        admin_redirect(tab_path($tab)); // moved to its own menu item
    }
    render('settings', ['tab' => $tab, 'values' => $company], 'Pengaturan');
}

/** One website section (Banner, FAQ, …): same form as Pengaturan, without the tabs. */
function section_page(string $tab): never
{
    global $company;
    render('settings', ['tab' => $tab, 'values' => $company], SETTINGS_TABS[$tab]['label']);
}

function settings_save(): never
{
    $tab = (string) ($_POST['tab'] ?? '');
    if (!isset(SETTINGS_TABS[$tab])) {
        admin_redirect('pengaturan');
    }
    $input  = $_POST['f'] ?? [];
    $errors = [];
    $save   = [];

    foreach (SETTINGS_TABS[$tab]['fields'] as $key => $def) {
        [$label, $type, $required] = $def;
        if ($type === 'image' || $type === 'heading') {
            continue; // images are handled below, after validation
        }
        if ($type === 'repeat') {
            $rows = settings_repeat_rows($key, $input[$key] ?? []);
            foreach ($rows as $i => $row) {
                foreach (SETTINGS_REPEATS[$key] as $col => [$colLabel, $colType, $colReq]) {
                    $v = $col === '_' ? $row : ($row[$col] ?? '');
                    if ($colReq && $v === '') {
                        $errors[$key] = "$label baris " . ($i + 1) . ": $colLabel wajib diisi.";
                    } elseif ($colType === 'icon' && !in_array($v, icon_choices(), true)) {
                        $errors[$key] = "$label baris " . ($i + 1) . ': ikon tidak valid.';
                    } elseif (mb_strlen($v) > 1000) {
                        $errors[$key] = "$label baris " . ($i + 1) . ": $colLabel terlalu panjang.";
                    }
                }
            }
            if ($required && !$rows) {
                $errors[$key] = "$label minimal 1 baris.";
            }
            $save[$key] = $rows;
            continue;
        }

        $v = trim((string) ($input[$key] ?? ''));
        $max = match ($type) { 'code' => 20000, 'textarea' => 2000, default => 255 };
        if ($required && $v === '') {
            $errors[$key] = "$label wajib diisi.";
        } elseif (mb_strlen($v) > $max) {
            $errors[$key] = "$label maksimal $max karakter.";
        } elseif ($v !== '' && $type === 'url' && (!preg_match('#^https?://#i', $v) || !filter_var($v, FILTER_VALIDATE_URL))) {
            $errors[$key] = "$label harus berupa alamat lengkap, mis. https://www.contoh.com";
        } elseif ($v !== '' && $type === 'date' && !DateTime::createFromFormat('!Y-m-d', $v)) {
            $errors[$key] = "$label tidak valid.";
        } elseif ($type === 'link' && $v !== '' && !preg_match('~^(#[\w-]+|/(?!/)\S*|https?://\S+|mailto:\S+|tel:[+\d\s-]+)$~i', $v)) {
            $errors[$key] = "$label tidak valid. Contoh: #kontak atau https://www.contoh.com";
        } elseif ($type === 'number' && (!ctype_digit($v) || (int) $v < $def[4][0] || (int) $v > $def[4][1])) {
            $errors[$key] = "$label harus angka {$def[4][0]}–{$def[4][1]}.";
        } elseif ($type === 'select' && !isset($def[4][$v])) {
            $errors[$key] = "Pilih $label dari daftar.";
        } elseif ($type === 'toggle' && $v !== '0' && $v !== '1') {
            $errors[$key] = "$label tidak valid.";
        } elseif ($key === 'contact.whatsapp_display' && !preg_match('/^[0-9+\s\-()]{9,20}$/', $v)) {
            $errors[$key] = 'Nomor WhatsApp tidak valid.';
        }
        $save[$key] = $v;
    }

    if ($errors) {
        flash_set('errors', $errors);
        flash_set('settings_old', $input);
        admin_redirect(tab_path($tab));
    }

    // Images: upload new / remove / keep.
    foreach (SETTINGS_TABS[$tab]['fields'] as $key => [$label, $type]) {
        if ($type !== 'image') {
            continue;
        }
        $field   = 'img_' . md5($key);
        $current = setting_stored($key) ? json_decode((string) Db::scalar('SELECT nilai FROM settings WHERE kunci = :k', ['k' => $key]), true) : null;
        try {
            $new = Uploader::image($_FILES[$field] ?? []);
        } catch (RuntimeException $e) {
            flash_set('errors', [$key => $label . ': ' . $e->getMessage()]);
            admin_redirect(tab_path($tab));
        }
        if ($new !== null) {
            Uploader::delete(is_string($current) ? $current : null);
            setting_save($key, $new);
        } elseif (!empty($_POST['remove'][$key])) {
            Uploader::delete(is_string($current) ? $current : null);
            setting_save($key, null);
        }
    }

    foreach ($save as $key => $value) {
        setting_save($key, $value);
    }
    flash_set('success', '"' . SETTINGS_TABS[$tab]['label'] . '" disimpan. Perubahan langsung tampil di website.');
    admin_redirect(tab_path($tab));
}

/** Turn posted column arrays ({col: [v1, v2]}) into clean rows, dropping empty ones. */
function settings_repeat_rows(string $key, mixed $posted): array
{
    $cols = SETTINGS_REPEATS[$key];
    $posted = is_array($posted) ? $posted : [];
    $count = 0;
    foreach (array_keys($cols) as $col) {
        $count = max($count, count((array) ($posted[$col] ?? [])));
    }
    $rows = [];
    for ($i = 0; $i < $count; $i++) {
        $row = [];
        $filled = false;
        foreach ($cols as $col => [, $type]) {
            $v = trim((string) (((array) ($posted[$col] ?? []))[$i] ?? ''));
            $row[$col] = $v;
            // An icon alone does not make a row "filled" (the select always has a value).
            if ($v !== '' && $type !== 'icon') {
                $filled = true;
            }
        }
        if ($filled) {
            $rows[] = isset($cols['_']) ? $row['_'] : $row;
        }
    }
    return $rows;
}

/* =========================== Akun =========================== */

function account_index(): never
{
    render('account', [], 'Akun Saya');
}

function account_profile(): never
{
    $admin = Auth::user();
    $data  = ['nama' => input('nama'), 'email' => input('email')];
    $errors = [];
    if (mb_strlen($data['nama']) < 2 || mb_strlen($data['nama']) > 100) {
        $errors['nama'] = 'Nama wajib diisi (2–100 karakter).';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 120) {
        $errors['email'] = 'Email tidak valid.';
    } elseif (Db::scalar('SELECT 1 FROM admin_users WHERE email = :e AND id <> :id', ['e' => $data['email'], 'id' => $admin['id']])) {
        $errors['email'] = 'Email sudah dipakai akun lain.';
    }
    if ($errors) {
        with_errors($errors, $data, 'akun');
    }
    Db::run('UPDATE admin_users SET nama = :nama, email = :email WHERE id = :id', $data + ['id' => $admin['id']]);
    flash_set('success', 'Profil disimpan.');
    admin_redirect('akun');
}

function account_password(): never
{
    $admin = Auth::user();
    $hash  = (string) Db::scalar('SELECT password_hash FROM admin_users WHERE id = :id', ['id' => $admin['id']]);
    $old   = (string) ($_POST['password_lama'] ?? '');
    $new   = (string) ($_POST['password_baru'] ?? '');
    $conf  = (string) ($_POST['password_konfirmasi'] ?? '');
    $errors = [];
    if (!password_verify($old, $hash)) {
        $errors['password_lama'] = 'Password lama salah.';
    }
    if (strlen($new) < 8 || !preg_match('/[A-Za-z]/', $new) || !preg_match('/\d/', $new)) {
        $errors['password_baru'] = 'Minimal 8 karakter, berisi huruf dan angka.';
    } elseif ($new === $old) {
        $errors['password_baru'] = 'Password baru harus berbeda dari yang lama.';
    }
    if ($new !== $conf) {
        $errors['password_konfirmasi'] = 'Konfirmasi password tidak sama.';
    }
    if ($errors) {
        with_errors($errors, [], 'akun#password');
    }
    Db::run('UPDATE admin_users SET password_hash = :h WHERE id = :id', ['h' => password_hash($new, PASSWORD_DEFAULT), 'id' => $admin['id']]);
    session_regenerate_id(true);
    flash_set('success', 'Password berhasil diganti.');
    admin_redirect('akun');
}

<?php
/**
 * Contact form handler.
 * Validates (CSRF, honeypot, rate limit), stores the inquiry (MySQL via PDO or CSV fallback),
 * then forwards the visitor to WhatsApp with the message pre-filled.
 */
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$back = './#kontak';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('./', 302);
}

if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    flash_set('form_errors', ['form' => 'Sesi formulir telah berakhir. Silakan kirim ulang pesan Anda.']);
    redirect($back);
}

// Honeypot: bots fill hidden fields. Pretend success, store nothing.
if (!empty($_POST['company_site'])) {
    flash_set('form_success', 'Terima kasih, pesan Anda telah kami terima.');
    redirect($back);
}

$input = [
    'name'    => trim((string) ($_POST['name'] ?? '')),
    'email'   => trim((string) ($_POST['email'] ?? '')),
    'phone'   => trim((string) ($_POST['phone'] ?? '')),
    'message' => trim((string) ($_POST['message'] ?? '')),
];

$errors = [];
$len = static fn (string $s): int => mb_strlen($s, 'UTF-8');

if ($len($input['name']) < 2 || $len($input['name']) > 100) {
    $errors['name'] = 'Nama wajib diisi (2–100 karakter).';
}
if ($input['email'] !== '' && (!filter_var($input['email'], FILTER_VALIDATE_EMAIL) || $len($input['email']) > 150)) {
    $errors['email'] = 'Format email tidak valid.';
}
if (!preg_match('/^[0-9+\-\s()]{8,20}$/', $input['phone'])) {
    $errors['phone'] = 'Nomor telepon tidak valid (8–20 digit).';
}
if ($len($input['message']) < 10 || $len($input['message']) > 2000) {
    $errors['message'] = 'Pesan wajib diisi (10–2000 karakter).';
}

$last = (int) ($_SESSION['last_inquiry_at'] ?? 0);
if (!$errors && time() - $last < FORM_RATE_LIMIT) {
    $errors['form'] = 'Anda baru saja mengirim pesan. Mohon tunggu sebentar sebelum mengirim lagi.';
}

if ($errors) {
    flash_set('form_errors', $errors);
    flash_set('form_old', $input);
    redirect($back);
}

// Store the inquiry. A storage failure must not block the visitor from reaching WhatsApp.
try {
    save_inquiry($input);
} catch (Throwable $ex) {
    error_log('[benda] inquiry not saved: ' . $ex->getMessage());
}

$_SESSION['last_inquiry_at'] = time();
csrf_rotate();
flash_set('form_success', 'Terima kasih! Pesan Anda telah diteruskan ke WhatsApp kami.');

$text = "Halo Benda, saya ingin bertanya.\n\n"
      . "Nama: {$input['name']}\n"
      . ($input['email'] !== '' ? "Email: {$input['email']}\n" : '')
      . "Telepon: {$input['phone']}\n\n"
      . $input['message'];

redirect(wa_link($company['contact']['whatsapp_intl'], $text));


/* -------------------------------------------------------------------------- */

function save_inquiry(array $data): void
{
    $row = [
        'created_at' => date('Y-m-d H:i:s'),
        'name'       => $data['name'],
        'email'      => $data['email'],
        'phone'      => $data['phone'],
        'message'    => $data['message'],
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
    ];

    if (Db::available()) {
        Db::run(
            'INSERT INTO inquiries (created_at, name, email, phone, message, ip_address)
             VALUES (:created_at, :name, :email, :phone, :message, :ip_address)',
            $row
        );
        return;
    }

    if (!is_dir(STORAGE_PATH) && !mkdir(STORAGE_PATH, 0750, true) && !is_dir(STORAGE_PATH)) {
        throw new RuntimeException('Cannot create storage directory');
    }

    $file  = STORAGE_PATH . '/inquiries.csv';
    $isNew = !is_file($file);
    $fh    = fopen($file, 'ab');
    if ($fh === false) {
        throw new RuntimeException('Cannot open inquiries file');
    }
    flock($fh, LOCK_EX);
    if ($isNew) {
        fputcsv($fh, array_keys($row), ',', '"', '');
    }
    // Neutralise spreadsheet formula injection (=, +, -, @ at start of a cell).
    $safe = array_map(
        static fn (string $v): string => preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v,
        $row
    );
    fputcsv($fh, $safe, ',', '"', '');
    flock($fh, LOCK_UN);
    fclose($fh);
}

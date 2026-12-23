<?php
/**
 * Safe image upload: size limit, real MIME type (finfo) + getimagesize, random file name.
 * SVG is refused on purpose (it can carry scripts).
 */
declare(strict_types=1);

final class Uploader
{
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const ALLOWED   = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const ROOT      = __DIR__ . '/../..';

    /**
     * @return string|null relative path (e.g. "uploads/2026/abc.png"), null when no file was sent
     * @throws RuntimeException when the file is not acceptable
     */
    public static function image(array $file, string $dir = 'uploads'): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Upload gambar gagal. Coba lagi.');
        }
        if ($file['size'] > self::MAX_BYTES) {
            throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::ALLOWED[$mime]) || @getimagesize($file['tmp_name']) === false) {
            throw new RuntimeException('Format gambar harus JPG, PNG, atau WebP.');
        }

        $rel = trim($dir, '/') . '/' . date('Y');
        $abs = self::ROOT . '/' . $rel;
        if (!is_dir($abs) && !mkdir($abs, 0755, true) && !is_dir($abs)) {
            throw new RuntimeException('Folder upload tidak dapat dibuat.');
        }
        $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . self::ALLOWED[$mime];
        if (!move_uploaded_file($file['tmp_name'], $abs . '/' . $name)) {
            throw new RuntimeException('Gagal menyimpan gambar.');
        }
        return $rel . '/' . $name;
    }

    /** Delete a previously uploaded file (only inside uploads/). */
    public static function delete(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'uploads/')) {
            return;
        }
        $abs  = realpath(self::ROOT . '/' . $path);
        $base = realpath(self::ROOT . '/uploads');
        if ($abs && $base && str_starts_with($abs, $base . DIRECTORY_SEPARATOR) && is_file($abs)) {
            unlink($abs);
        }
    }
}

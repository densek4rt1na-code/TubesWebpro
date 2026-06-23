<?php

class ImageUpload
{
    private const MAX_SIZE = 2097152; // 2 MB
    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function save(string $field): ?string
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES[$field];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Foto gagal diunggah. Silakan coba lagi.');
        }

        if ($file['size'] > self::MAX_SIZE) {
            throw new RuntimeException('Ukuran foto maksimal 2 MB.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::ALLOWED_TYPES[$mime])) {
            throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
        }

        // Simpan di dalam folder publik agar gambar dapat ditampilkan untuk
        // semua pengguna, tanpa bergantung pada konfigurasi DocumentRoot.
        $uploadDir = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            throw new RuntimeException('Folder upload tidak dapat dibuat.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $filename)) {
            throw new RuntimeException('Foto gagal disimpan.');
        }

        return $filename;
    }

    public static function delete(?string $filename): void
    {
        if (!$filename || basename($filename) !== $filename) {
            return;
        }

        $path = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $filename;
        if (is_file($path)) {
            unlink($path);
        }
    }
}

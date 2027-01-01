<?php

namespace App\Support;

use App\Configuration;
use Framework\Http\UploadedFile;

class ImageUploader
{
    private const MAX_SIZE = 5 * 1024 * 1024; // 5 MB
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    public static function upload(UploadedFile $file, ?float $expectedRatio = null, string $ratioLabel = ''): string
    {
        if (!$file->isOk()) {
            throw new \RuntimeException($file->getErrorMessage() ?? 'Nepodarilo sa nahrať súbor.');
        }

        if ($file->getSize() > self::MAX_SIZE) {
            throw new \RuntimeException('Obrázok nesmie byť väčší ako 5 MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file->getFileTempPath());
        if ($mime === false || !isset(self::ALLOWED_MIMES[$mime])) {
            throw new \RuntimeException('Povolené sú iba obrázky (JPG, PNG, WEBP, GIF).');
        }

        if ($expectedRatio !== null) {
            $info = @getimagesize($file->getFileTempPath());
            if ($info === false || $info[0] <= 0 || $info[1] <= 0) {
                throw new \RuntimeException('Nepodarilo sa zistiť rozmery obrázka.');
            }
            $actualRatio = $info[0] / $info[1];
            if (abs($actualRatio - $expectedRatio) / $expectedRatio > 0.05) {
                throw new \RuntimeException("Obrázok musí mať pomer strán {$ratioLabel}.");
            }
        }

        $uploadDir = rtrim(Configuration::UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $fileName = bin2hex(random_bytes(8)) . '.' . self::ALLOWED_MIMES[$mime];
        $targetPath = $uploadDir . $fileName;

        if (!$file->store($targetPath)) {
            throw new \RuntimeException('Nepodarilo sa uložiť súbor na server.');
        }

        return ltrim(Configuration::UPLOAD_URL, '/') . $fileName;
    }

    public static function deleteIfUploaded(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }
        $prefix = ltrim(Configuration::UPLOAD_URL, '/');
        if (str_starts_with($relativePath, $prefix) && is_file($relativePath)) {
            @unlink($relativePath);
        }
    }
}
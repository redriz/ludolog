<?php

namespace App\Services;

use finfo;
use GdImage;
use InvalidArgumentException;
use RuntimeException;

class AvatarService
{
    private const TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
    ];
    private const MAX_BYTES = 8 * 1024 * 1024;
    private const MAX_PIXELS = 24_000_000;
    private const MIN_SIDE = 64;
    private const FINAL_SIDE = 256;

    public static function store(array $file, float $x, float $y, float $size): string
    {
        if (in_array($file['error'] ?? null, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            throw new InvalidArgumentException('A foto é demasiado grande para o servidor. Escolha uma mais pequena.');
        }

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new InvalidArgumentException('Não foi possível receber a foto. Escolha outra e tente de novo.');
        }

        ini_set('memory_limit', '512M');

        $image = self::read($file['tmp_name'], $file['name'], $file['size']);
        $avatar = self::crop($image, $x, $y, $size);
        $filename = bin2hex(random_bytes(16)) . '.webp';

        if (!is_dir(self::directory()) && !mkdir(self::directory(), 0755, true)) {
            throw new RuntimeException('Não foi possível criar a pasta das fotos.');
        }

        if (!imagewebp($avatar, self::directory() . '/' . $filename, 82)) {
            throw new RuntimeException('Não foi possível guardar a foto.');
        }

        return $filename;
    }

    public static function delete(?string $filename): void
    {
        if ($filename === null || !preg_match('/^[a-f0-9]{32}\.webp$/D', $filename)) {
            return;
        }

        $path = self::directory() . '/' . $filename;

        if (is_file($path) && !unlink($path)) {
            throw new RuntimeException('Não foi possível apagar a foto.');
        }
    }

    private static function directory(): string
    {
        return dirname(__DIR__, 2) . '/public/uploads/avatars';
    }

    private static function read(string $path, string $originalName, int $bytes): GdImage
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $expectedType = self::TYPES[$extension] ?? null;

        if ($expectedType === null) {
            throw new InvalidArgumentException('Use uma foto em JPG, PNG ou WebP.');
        }

        if ($bytes > self::MAX_BYTES) {
            throw new InvalidArgumentException('A foto pode ter no máximo 8 MB.');
        }

        $realType = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        $details = @getimagesize($path);

        if ($realType !== $expectedType || !$details || $details['mime'] !== $expectedType) {
            throw new InvalidArgumentException('Este ficheiro não é uma foto válida.');
        }

        [$width, $height] = $details;

        if (min($width, $height) < self::MIN_SIDE) {
            throw new InvalidArgumentException('A foto deve ter pelo menos 64 por 64 píxeis.');
        }

        if ($width * $height > self::MAX_PIXELS) {
            throw new InvalidArgumentException('A foto tem demasiada resolução. O máximo é 24 megapíxeis.');
        }

        $image = match ($expectedType) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),
        };

        if (!$image) {
            throw new InvalidArgumentException('Este ficheiro não é uma foto válida.');
        }

        return $expectedType === 'image/jpeg' ? self::straighten($image, $path) : $image;
    }

    private static function straighten(GdImage $image, string $path): GdImage
    {
        $orientation = function_exists('exif_read_data') ? (@exif_read_data($path)['Orientation'] ?? 1) : 1;

        if (in_array($orientation, [2, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        if ($orientation === 4) {
            imageflip($image, IMG_FLIP_VERTICAL);
        }

        $angle = match ($orientation) {
            3 => 180,
            6, 7 => -90,
            5, 8 => 90,
            default => 0,
        };

        return $angle === 0 ? $image : imagerotate($image, $angle, 0);
    }

    private static function crop(GdImage $image, float $x, float $y, float $size): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $side = (int) round(max(1, min($size, $width, $height)));
        $left = (int) round(max(0, min($x, $width - $side)));
        $top = (int) round(max(0, min($y, $height - $side)));

        $avatar = imagecreatetruecolor(self::FINAL_SIDE, self::FINAL_SIDE);
        imagealphablending($avatar, false);
        imagesavealpha($avatar, true);
        imagecopyresampled($avatar, $image, 0, 0, $left, $top, self::FINAL_SIDE, self::FINAL_SIDE, $side, $side);

        return $avatar;
    }
}

<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Shrinks large uploaded photos before saving: max 1000px on the long side,
 * JPEG quality 82. Small images, or servers without GD, are stored unchanged.
 */
class ImageCompressor
{
    public const MAX_SIDE = 1000;
    public const QUALITY = 82;
    public const SKIP_BELOW_BYTES = 300 * 1024;

    public static function store(UploadedFile $file, string $dir, string $disk = 'public'): string
    {
        $info = @getimagesize($file->getRealPath());

        $small = $file->getSize() <= self::SKIP_BELOW_BYTES
            && $info && max($info[0], $info[1]) <= self::MAX_SIDE;

        if ($small || !$info || !function_exists('imagecreatetruecolor')) {
            return $file->store($dir, $disk);
        }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($file->getRealPath()),
            IMAGETYPE_PNG => @imagecreatefrompng($file->getRealPath()),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file->getRealPath()) : false,
            default => false,
        };
        if (!$src) {
            return $file->store($dir, $disk);
        }

        // Phone photos: apply EXIF rotation so the picture isn't sideways
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($file->getRealPath());
            $angle = match ((int) ($exif['Orientation'] ?? 1)) { 3 => 180, 6 => -90, 8 => 90, default => 0 };
            if ($angle) {
                $rotated = imagerotate($src, $angle, 0);
                if ($rotated) {
                    imagedestroy($src);
                    $src = $rotated;
                }
            }
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $scale = min(1, self::MAX_SIDE / max($w, $h));
        $nw = (int) round($w * $scale);
        $nh = (int) round($h * $scale);

        $dst = imagecreatetruecolor($nw, $nh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255)); // white behind transparent PNGs
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        ob_start();
        imagejpeg($dst, null, self::QUALITY);
        $jpeg = ob_get_clean();
        imagedestroy($src);
        imagedestroy($dst);

        $path = trim($dir, '/') . '/' . Str::random(40) . '.jpg';
        Storage::disk($disk)->put($path, $jpeg);

        return $path;
    }
}

<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

final class SystemLogoService
{
    /** Fits sidebar/header display without oversized payloads. */
    private const MAX_WIDTH = 280;

    private const MAX_HEIGHT = 96;

    /**
     * Resize to fit inside MAX_WIDTH × MAX_HEIGHT; PNG preserves transparency.
     *
     * @return string Relative path on public disk (e.g. branding/uuid.png)
     */
    public function storeFromUploadedFile(UploadedFile $file): string
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('The GD extension is required to process the logo.');
        }

        $realPath = $file->getRealPath();
        if ($realPath === false) {
            throw new RuntimeException('Could not read the uploaded file.');
        }

        $info = @getimagesize($realPath);
        if ($info === false) {
            throw new RuntimeException('Could not read image dimensions.');
        }

        [$width, $height, $type] = $info;

        $src = $this->createImageResource($realPath, $type);
        if ($src === false) {
            throw new RuntimeException('Unsupported or corrupted image format.');
        }

        $scale = min(self::MAX_WIDTH / $width, self::MAX_HEIGHT / $height, 1.0);
        $newW = max(1, (int) round($width * $scale));
        $newH = max(1, (int) round($height * $scale));

        $dst = imagecreatetruecolor($newW, $newH);
        if ($dst === false) {
            imagedestroy($src);
            throw new RuntimeException('Could not create output image.');
        }

        $usePng = in_array($type, [IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP], true);

        if ($usePng) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefilledrectangle($dst, 0, 0, $newW, $newH, $transparent);
            imagealphablending($dst, true);
        } else {
            $white = imagecolorallocate($dst, 255, 255, 255);
            imagefill($dst, 0, 0, $white);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $width, $height);
        imagedestroy($src);

        if ($usePng) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
        }

        ob_start();
        if ($usePng) {
            imagepng($dst, null, 6);
        } else {
            imagejpeg($dst, null, 90);
        }
        $binary = ob_get_clean();
        imagedestroy($dst);

        if ($binary === false || $binary === '') {
            throw new RuntimeException('Could not encode the logo.');
        }

        $ext = $usePng ? 'png' : 'jpg';
        $relativePath = 'branding/'.Str::uuid()->toString().'.'.$ext;

        Storage::disk('public')->put($relativePath, $binary);

        return $relativePath;
    }

    /** @return \GdImage|false */
    private function createImageResource(string $path, int $imageType)
    {
        return match ($imageType) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG => imagecreatefrompng($path),
            IMAGETYPE_GIF => imagecreatefromgif($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp')
                ? imagecreatefromwebp($path)
                : false,
            default => false,
        };
    }
}

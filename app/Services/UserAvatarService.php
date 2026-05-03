<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

final class UserAvatarService
{
    /** Matches UI (~72–96px CSS) at 2× density; keeps uploads small. */
    private const OUTPUT_EDGE_PX = 192;

    private const JPEG_QUALITY = 82;

    /**
     * Square-crop (center), resize to {@see OUTPUT_EDGE_PX}, save as JPEG on the public disk.
     *
     * @return string Relative path (e.g. avatars/uuid.jpg)
     */
    public function storeFromUploadedFile(UploadedFile $file): string
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('The GD extension is required to process profile photos.');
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

        if (function_exists('imageistruecolor') && function_exists('imagepalettetotruecolor')) {
            if (! imageistruecolor($src)) {
                imagepalettetotruecolor($src);
            }
        }

        $minSide = min($width, $height);
        $cropX = (int) (($width - $minSide) / 2);
        $cropY = (int) (($height - $minSide) / 2);

        $square = imagecrop($src, [
            'x' => $cropX,
            'y' => $cropY,
            'width' => $minSide,
            'height' => $minSide,
        ]);

        if ($square === false) {
            $square = imagecreatetruecolor($minSide, $minSide);
            if ($square === false) {
                imagedestroy($src);
                throw new RuntimeException('Could not crop the image.');
            }
            imagealphablending($square, false);
            imagesavealpha($square, true);
            $transparent = imagecolorallocatealpha($square, 0, 0, 0, 127);
            imagefilledrectangle($square, 0, 0, $minSide, $minSide, $transparent);
            imagealphablending($square, true);
            imagecopy($square, $src, 0, 0, $cropX, $cropY, $minSide, $minSide);
        }

        imagedestroy($src);

        $out = imagecreatetruecolor(self::OUTPUT_EDGE_PX, self::OUTPUT_EDGE_PX);
        if ($out === false) {
            imagedestroy($square);
            throw new RuntimeException('Could not create output image.');
        }

        $white = imagecolorallocate($out, 255, 255, 255);
        imagefill($out, 0, 0, $white);
        imagealphablending($out, true);

        imagecopyresampled(
            $out,
            $square,
            0,
            0,
            0,
            0,
            self::OUTPUT_EDGE_PX,
            self::OUTPUT_EDGE_PX,
            imagesx($square),
            imagesy($square)
        );

        imagedestroy($square);

        ob_start();
        imagejpeg($out, null, self::JPEG_QUALITY);
        $binary = ob_get_clean();
        imagedestroy($out);

        if ($binary === false || $binary === '') {
            throw new RuntimeException('Could not encode the image.');
        }

        $relativePath = 'avatars/'.Str::uuid()->toString().'.jpg';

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

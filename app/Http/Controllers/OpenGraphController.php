<?php

namespace App\Http\Controllers;

use GdImage;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class OpenGraphController extends Controller
{
    public function __invoke(Request $request, string $locale, string $page): Response
    {
        $metadata = array_map(fn (string $text) => __($text, [], $locale), config('marketing.pages.'.$page));
        $font = config('marketing.og_font_path');
        $logo = public_path('images/icons/icon-192.png');

        abort_unless(function_exists('imagettftext') && is_string($font) && is_readable($font) && is_readable($logo), 503);

        // Only page metadata and local assets influence the cache key.
        $revision = hash('sha256', serialize([$metadata, $font, filemtime($font), filemtime($logo)]));
        $key = 'open-graph:v1:'.$revision;
        $encoded = Cache::get($key);

        if ($encoded === null) {
            try {
                $encoded = Cache::lock($key.':lock', 10)->block(2, fn () => Cache::remember(
                    $key,
                    now()->addDays(7),
                    fn () => base64_encode($this->render($metadata['og_title'], $metadata['description'], $font, $logo)),
                ));
            } catch (LockTimeoutException) {
                abort(503);
            }
        }

        $response = response(base64_decode($encoded, true), 200, [
            'Content-Type' => 'image/png',
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setPublic()->setMaxAge(3600)->setEtag(hash('sha256', $encoded));
        $response->isNotModified($request);

        return $response;
    }

    private function render(string $title, string $description, string $font, string $logoPath): string
    {
        $image = imagecreatetruecolor(1200, 630);
        $logo = imagecreatefrompng($logoPath);
        abort_unless($image instanceof GdImage && $logo instanceof GdImage, 503);

        $ink = imagecolorallocate($image, 44, 46, 60);
        $coral = imagecolorallocate($image, 253, 111, 99);
        $white = imagecolorallocate($image, 255, 255, 255);
        $muted = imagecolorallocate($image, 191, 193, 205);
        imagefill($image, 0, 0, $ink);
        imagecopyresampled($image, $logo, 65, 65, 0, 0, 56, 56, imagesx($logo), imagesy($logo));
        imagettftext($image, 27, 0, 140, 103, $white, $font, 'ovozmind AI');

        for ($i = 0; $i < 21; $i++) {
            $halfHeight = 10 + (int) (abs(sin($i * 0.7)) * 32);
            $x = 720 + $i * 18;
            imagefilledrectangle($image, $x, 120 - $halfHeight, $x + 6, 120 + $halfHeight, $coral);
        }

        $this->drawText($image, $title, $font, $white, 49, 290, 82);
        $this->drawText($image, $description, $font, $muted, 21, 478, 42);

        ob_start();

        try {
            abort_unless(imagepng($image), 503);

            return ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }

    private function drawText(GdImage $image, string $text, string $font, int $color, int $size, int $baseline, int $lineHeight): void
    {
        $line = '';

        foreach (explode(' ', $text) as $word) {
            $candidate = trim($line.' '.$word);
            $bounds = imagettfbbox($size, 0, $font, $candidate);

            if ($line !== '' && $bounds && $bounds[2] - $bounds[0] > 1060) {
                imagettftext($image, $size, 0, 65, $baseline, $color, $font, $line);
                $baseline += $lineHeight;
                $line = $word;
            } else {
                $line = $candidate;
            }
        }

        imagettftext($image, $size, 0, 65, $baseline, $color, $font, $line);
    }
}

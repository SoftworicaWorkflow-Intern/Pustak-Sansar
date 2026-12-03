<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;

class AssetGenerator
{
    private const PALETTES = [
        ['#0B3560', '#C8302B', '#FCF9F0'],
        ['#1C3B57', '#B8893B', '#F8F3E6'],
        ['#4A192C', '#D97736', '#FDF8F0'],
        ['#16423C', '#C8302B', '#F4F6F0'],
        ['#2D3250', '#B8893B', '#F9F5EB'],
        ['#5C2018', '#0B3560', '#FAF3E8'],
    ];

    public static function ensureSamplePdf(): string
    {
        $publicRel = 'books/samples/pustak-sansar-sample.pdf';
        if (! Storage::disk('public')->exists($publicRel)) {
            Storage::disk('public')->put($publicRel, self::buildMinimalPdf(
                'Pustak Sansar — Sample Chapter Preview',
                'Nepali Books • Better Tomorrows | Chapter 1 Excerpt'
            ));
        }

        $ebookRel = 'ebooks/pustak-sansar-digital-edition.pdf';
        if (! Storage::disk('local')->exists($ebookRel)) {
            Storage::disk('local')->put($ebookRel, self::buildMinimalPdf(
                'Pustak Sansar — Licensed Digital Edition',
                'Thank you for purchasing from Pustak Sansar. Enjoy reading!'
            ));
        }

        return $publicRel;
    }

    public static function makeBookCover(string $slug, string $titleEn, string $authorEn, int $index): array
    {
        [$bg, $accent, $inkLight] = self::PALETTES[$index % count(self::PALETTES)];
        $safeTitle = htmlspecialchars(mb_substr($titleEn, 0, 34), ENT_QUOTES, 'UTF-8');
        $safeAuthor = htmlspecialchars(mb_substr($authorEn, 0, 30), ENT_QUOTES, 'UTF-8');

        // Render high-craft SVG cover (works everywhere without font path issues)
        $svgRel = "books/covers/{$slug}.svg";
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 600" width="400" height="600">
  <defs>
    <linearGradient id="g{$index}" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$bg}"/>
      <stop offset="100%" stop-color="#081C34"/>
    </linearGradient>
  </defs>
  <rect width="400" height="600" fill="url(#g{$index})"/>
  <rect x="20" y="20" width="360" height="560" fill="none" stroke="{$accent}" stroke-width="2" opacity="0.85"/>
  <rect x="28" y="28" width="344" height="544" fill="none" stroke="{$inkLight}" stroke-width="0.7" opacity="0.35"/>
  <circle cx="200" cy="175" r="46" fill="{$accent}" opacity="0.92"/>
  <path d="M110 235 L175 162 L212 204 L242 172 L292 235 Z" fill="{$inkLight}" opacity="0.92"/>
  <path d="M140 248 C172 238 190 244 200 253 C210 244 228 238 260 248 L254 270 C226 261 210 266 200 274 C190 266 174 261 146 270 Z" fill="{$inkLight}"/>
  <line x1="80" y1="310" x2="320" y2="310" stroke="{$accent}" stroke-width="2"/>
  <text x="200" y="365" text-anchor="middle" font-family="Georgia, serif" font-size="22" font-weight="700" fill="{$inkLight}">{$safeTitle}</text>
  <text x="200" y="425" text-anchor="middle" font-family="Arial, sans-serif" font-size="14" fill="{$inkLight}" opacity="0.82" letter-spacing="1">{$safeAuthor}</text>
  <text x="200" y="545" text-anchor="middle" font-family="Georgia, serif" font-size="12" fill="{$accent}" letter-spacing="3">PUSTAK SANSAR</text>
</svg>
SVG;
        Storage::disk('public')->put($svgRel, $svg);

        // If GD is loaded, also create a crisp WebP thumbnail & tiny blur data URI
        if (extension_loaded('gd')) {
            $im = imagecreatetruecolor(300, 450);
            [$r, $g, $b] = sscanf($bg, '#%02x%02x%02x');
            [$ar, $ag, $ab] = sscanf($accent, '#%02x%02x%02x');
            $bgCol = imagecolorallocate($im, $r, $g, $b);
            $accCol = imagecolorallocate($im, $ar, $ag, $ab);
            $cream = imagecolorallocate($im, 252, 249, 240);
            imagefilledrectangle($im, 0, 0, 300, 450, $bgCol);
            imagerectangle($im, 14, 14, 285, 435, $accCol);
            imagefilledellipse($im, 150, 140, 74, 74, $accCol);
            imagefilledpolygon($im, [85, 195, 138, 125, 175, 172, 200, 142, 232, 195], $cream);
            imagestring($im, 4, 26, 255, mb_substr($titleEn, 0, 26), $cream);
            imagestring($im, 3, 26, 295, mb_substr($authorEn, 0, 28), $cream);
            imagestring($im, 2, 95, 405, 'PUSTAK SANSAR', $accCol);

            $webpRel = "books/covers/{$slug}.webp";
            $thumbRel = "books/covers/thumbs/{$slug}.webp";

            ob_start();
            imagewebp($im, null, 85);
            Storage::disk('public')->put($webpRel, (string) ob_get_clean());

            $thumb = imagescale($im, 240, 360);
            ob_start();
            imagewebp($thumb, null, 78);
            Storage::disk('public')->put($thumbRel, (string) ob_get_clean());

            $blur = imagescale($im, 18, 27);
            ob_start();
            imagewebp($blur, null, 40);
            $blurUri = 'data:image/webp;base64,' . base64_encode((string) ob_get_clean());

            imagedestroy($im);
            imagedestroy($thumb);
            imagedestroy($blur);

            return [
                'cover_image' => $webpRel,
                'cover_thumb' => $thumbRel,
                'cover_blur' => $blurUri,
            ];
        }

        return [
            'cover_image' => $svgRel,
            'cover_thumb' => $svgRel,
            'cover_blur' => null,
        ];
    }

    public static function makeAuthorAvatar(string $slug, string $nameEn, int $index): string
    {
        [$bg, $accent, $cream] = self::PALETTES[$index % count(self::PALETTES)];
        $words = preg_split('/\s+/', trim($nameEn)) ?: ['PS'];
        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

        $rel = "authors/{$slug}.svg";
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240" width="240" height="240">
  <rect width="240" height="240" rx="120" fill="{$bg}"/>
  <circle cx="120" cy="120" r="108" fill="none" stroke="{$accent}" stroke-width="3" opacity="0.8"/>
  <text x="120" y="136" text-anchor="middle" font-family="Georgia, serif" font-size="68" font-weight="700" fill="{$cream}">{$initials}</text>
</svg>
SVG;
        Storage::disk('public')->put($rel, $svg);

        return $rel;
    }

    private static function buildMinimalPdf(string $title, string $subtitle): string
    {
        $esc = fn (string $s) => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
        $stream = "BT\n/F1 20 Tf\n60 720 Td\n(" . $esc($title) . ") Tj\n"
            . "/F1 13 Tf\n0 -36 Td\n(" . $esc($subtitle) . ") Tj\n"
            . "/F1 11 Tf\n0 -36 Td\n(Chapter 1: Where the Morning Sun Touches the Himalaya) Tj\n"
            . "0 -22 Td\n(In the quiet courtyards of Patan and the misty ridges above Pokhara,) Tj\n"
            . "0 -18 Td\n(stories travel faster than the mountain wind. Every bound volume carries) Tj\n"
            . "0 -18 Td\n(generations of memory, courage, and imagination across Nepal.) Tj\n"
            . "0 -28 Td\n(Published by Pustak Sansar Publication Pvt. Ltd., Kathmandu, Nepal.) Tj\nET";

        $objects = [
            "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n",
            "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n",
            "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n",
            "4 0 obj << /Length " . strlen($stream) . " >> stream\n{$stream}\nendstream endobj\n",
            "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer << /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF\n";

        return $pdf;
    }
}

<?php
// =========================================================
// LASSO — reading-page watermark
// Every full page a student opens is stamped, on the server, with that student's
// name, ID number and the date, as diagonal text repeated over the whole page.
// The text is kept almost invisible while reading (about 4% grey). An admin brings it
// back from a leaked screenshot with "Check a screenshot" on the dashboard, which
// stretches the near-white shades. Being part of the image, browser tricks can't remove it.
// =========================================================

const WATERMARK_FONT = __DIR__ . '/fonts/DejaVuSans-Bold.ttf';   // DejaVu fonts: free licence, see fonts/DejaVu-LICENSE.txt
const WATERMARK_ALPHA = 121;   // 0 = solid, 127 = clear. 121 = near-invisible; 92 was the earlier visible version

/** "Juan Dela Cruz · 2023-12345-A · Dec 3, 2026" (Philippine date); admins show their Admin ID. */
function watermarkText(array $user): string {
    $date = (new DateTimeImmutable('now', new DateTimeZone('Asia/Manila')))->format('M j, Y');
    $id = $user['student_id_number'] ?? ($user['admin_id'] ?? '');
    return trim(($user['full_name'] ?? '') . ' · ' . $id . ' · ' . $date);
}

/** The page as a JPEG with the text tiled across it, or null when the image can't be read. */
function watermarkPage(string $bytes, string $text): ?string {
    if (!function_exists('imagecreatefromstring')) return null;
    $src = @imagecreatefromstring($bytes);
    if (!$src) return null;
    $w = imagesx($src); $h = imagesy($src);
    $page = imagecreatetruecolor($w, $h);
    imagefill($page, 0, 0, imagecolorallocate($page, 255, 255, 255));   // white behind transparent PNGs
    imagecopy($page, $src, 0, 0, 0, 0, $w, $h);
    imagedestroy($src);

    $size = max(12, (int)round($w / 60));
    if (function_exists('imagettftext') && is_file(WATERMARK_FONT)) {
        watermarkLines($page, $text, $size);
    } else {
        watermarkTiles($page, $text, $size);   // no FreeType: GD's built-in font
    }
    ob_start(); imagejpeg($page, null, 85); $out = ob_get_clean();
    imagedestroy($page);
    return $out;
}

/** Parallel diagonal lines of the text (30°), drawn straight onto the page. */
function watermarkLines($page, string $text, int $size): void {
    $w = imagesx($page); $h = imagesy($page);
    $box = imagettfbbox($size, 0, WATERMARK_FONT, $text);
    $len = abs($box[2] - $box[0]) + $size * 3;          // one copy plus a gap, along the line
    $gap = $size * 5;                                    // distance between lines
    $a = deg2rad(30); $cos = cos($a); $sin = sin($a);
    $ink = imagecolorallocatealpha($page, 70, 70, 70, WATERMARK_ALPHA);
    imagealphablending($page, true);
    $n = (int)ceil(($w + $h) / min($len, $gap)) + 2;
    for ($j = -$n; $j <= $n; $j++) {
        for ($i = -$n; $i <= $n; $i++) {
            $along = ($i + ($j % 2 ? 0.5 : 0)) * $len;
            $x = $along * $cos + $j * $gap * $sin;
            $y = -$along * $sin + $j * $gap * $cos;
            if ($x < -$len || $x > $w || $y < 0 || $y > $h + $len * $sin) continue;
            imagettftext($page, $size, 30, (int)$x, (int)$y, $ink, WATERMARK_FONT, $text);
        }
    }
}

/** Fallback without FreeType: one rotated copy of the text, tiled across the page. */
function watermarkTiles($page, string $text, int $size): void {
    $stamp = watermarkStamp($text, $size);
    if (!$stamp) return;
    $w = imagesx($page); $h = imagesy($page);
    $sw = imagesx($stamp); $sh = imagesy($stamp);
    imagealphablending($page, true);
    for ($row = 0, $y = -$sh / 2; $y < $h; $y += $sh, $row++) {
        for ($x = ($row % 2) ? -$sw / 2 : 0; $x < $w; $x += $sw) imagecopy($page, $stamp, (int)$x, (int)$y, 0, 0, $sw, $sh);
    }
    imagedestroy($stamp);
}

/** One copy of the text, rotated 30°, on a transparent background (fallback path). */
function watermarkStamp(string $text, int $size) {
    $useTtf = false;
    if ($useTtf) {
        $box = imagettfbbox($size, 0, WATERMARK_FONT, $text);
        $tw = abs($box[2] - $box[0]) + 8; $th = abs($box[5] - $box[1]) + 8;
    } else {   // no FreeType: GD's built-in font, enlarged
        $font = 5; $scale = max(1, (int)round($size / 12));
        // the built-in font only knows plain letters: "·" becomes "-", "ñ" becomes "n"
        $text = str_replace('·', '-', $text);
        $plain = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        $text = ($plain !== false && $plain !== '') ? $plain : preg_replace('/[^\x20-\x7E]/', '?', $text);
        $tw = imagefontwidth($font) * strlen($text) + 4; $th = imagefontheight($font) + 4;
    }
    $img = imagecreatetruecolor($tw, $th);
    imagealphablending($img, false); imagesavealpha($img, true);
    imagefill($img, 0, 0, imagecolorallocatealpha($img, 255, 255, 255, 127));
    imagealphablending($img, true);
    $ink = imagecolorallocatealpha($img, 70, 70, 70, WATERMARK_ALPHA);
    if ($useTtf) {
        imagettftext($img, $size, 0, 4 - min($box[0], $box[6]), 4 - min($box[5], $box[7]), $ink, WATERMARK_FONT, $text);
    } else {
        imagestring($img, $font, 2, 2, $text, $ink);
        if ($scale > 1) {
            $big = imagescale($img, $tw * $scale, $th * $scale, IMG_NEAREST_NEIGHBOUR);
            imagedestroy($img); $img = $big;
            imagealphablending($img, false); imagesavealpha($img, true);
        }
    }
    $clear = imagecolorallocatealpha($img, 255, 255, 255, 127);
    $rot = imagerotate($img, 30, $clear);
    imagedestroy($img);
    if (!$rot) return null;
    imagealphablending($rot, false); imagesavealpha($rot, true);
    return $rot;
}

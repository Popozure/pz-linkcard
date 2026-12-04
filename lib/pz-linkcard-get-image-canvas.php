<?php
if (!defined('ABSPATH')) { exit; }

// Decode image bytes into a GD canvas; the URL extension is not authoritative.
if (!is_string($body) || !function_exists('imagecreatefromstring')) return null;
$decode = static function ($bytes) {
	$info = @getimagesizefromstring($bytes);
	$width = intval($info[0] ?? 0);
	$height = intval($info[1] ?? 0);
	$limit = wp_convert_hr_to_bytes(ini_get('memory_limit'));
	$available = $limit > 0 ? max(0, $limit - memory_get_usage(true) - 16 * 1024 * 1024) : null;
	if ($width <= 0 || $height <= 0 || $width > 8192 || $height > 8192
		|| $width > intdiv(16000000, max(1, $height))
		|| ($available !== null && $width * $height > intdiv($available, 8))) return null;
	$image = @imagecreatefromstring($bytes);
	return $image === false ? null : $image;
};

// Detect SVG by its contents, including URLs without an .svg extension.
if (preg_match('/\A(?:\xEF\xBB\xBF)?\s*</', $body)) {
	return require __DIR__.'/pz-linkcard-get-image-svg.php';
}

// Standalone BMP/PNG data, including files merely named .ico, is handled by GD.
if (substr($body, 0, 4) !== "\x00\x00\x01\x00") return $decode($body);
if (strlen($body) < 6) return null;
$header = unpack('vreserved/vtype/vcount', substr($body, 0, 6));
$count = $header['count'];
$directory_end = 6 + 16 * $count;
if ($header['reserved'] !== 0 || $header['type'] !== 1 || $count === 0 || $directory_end > strlen($body)) return null;

$entries = array();
for ($i = 0; $i < $count; $i++) {
	$entry = unpack('Cwidth/Cheight/Ccolors/Creserved/vplanes/vbits/Vsize/Voffset', substr($body, 6 + 16 * $i, 16));
	$entry['width'] = $entry['width'] ?: 256;
	$entry['height'] = $entry['height'] ?: 256;
	if ($entry['reserved'] !== 0 || $entry['size'] <= 0 || $entry['offset'] < $directory_end
		|| $entry['offset'] > strlen($body) || $entry['size'] > strlen($body) - $entry['offset']) continue;
	$entries[] = $entry;
}
// Prefer the largest image, then the greatest color depth; try another if corrupt.
usort($entries, static function ($a, $b) {
	return ($b['width'] * $b['height']) <=> ($a['width'] * $a['height']) ?: $b['bits'] <=> $a['bits'];
});
foreach ($entries as $entry) {
	$bytes = substr($body, $entry['offset'], $entry['size']);
	if (substr($bytes, 0, 8) === "\x89PNG\r\n\x1a\n") {
		$info = @getimagesizefromstring($bytes);
		if (($info[0] ?? 0) !== $entry['width'] || ($info[1] ?? 0) !== $entry['height']) continue;
		$image = $decode($bytes);
		if ($image !== null) return $image;
		continue;
	}
	// ICO bitmap entries contain a DIB, without the 14-byte BMP file header.
	if (strlen($bytes) < 40) continue;
	$dib = unpack('Vsize/Vwidth/Vheight/vplanes/vbits/Vcompression/Vimage_size/Vxppm/Vyppm/Vcolors/Vimportant', substr($bytes, 0, 40));
	$width = $entry['width'];
	$height = $entry['height'];
	$bits = $dib['bits'];
	if (!in_array($dib['size'], array(40, 52, 56, 108, 124), true) || $dib['size'] > strlen($bytes)
		|| $dib['width'] !== $width || $dib['height'] !== $height * 2 || $dib['planes'] !== 1
		|| !in_array($bits, array(1, 4, 8, 16, 24, 32), true)
		|| !in_array($dib['compression'], array(0, 3), true)
		|| ($dib['compression'] === 3 && !in_array($bits, array(16, 32), true))) continue;
	$palette_count = $bits <= 8 ? ($dib['colors'] ?: 1 << $bits) : $dib['colors'];
	if ($palette_count > 256 || ($bits <= 8 && $palette_count > 1 << $bits)) continue;
	$mask_bytes = $dib['size'] === 40 && $dib['compression'] === 3 ? 12 : 0;
	$pixel_offset = $dib['size'] + $mask_bytes + 4 * $palette_count;
	$stride = intdiv($width * $bits + 31, 32) * 4;
	$pixel_size = $stride * $height;
	if ($pixel_offset > strlen($bytes) || $pixel_size > strlen($bytes) - $pixel_offset) continue;
	$bitmap = substr($bytes, 0, $pixel_offset + $pixel_size);
	$bitmap = substr_replace($bitmap, pack('V', $height), 8, 4);
	$bitmap = substr_replace($bitmap, pack('V', $pixel_size), 20, 4);
	$image = $decode('BM'.pack('VvvV', 14 + strlen($bitmap), 0, 0, 14 + $pixel_offset).$bitmap);
	if ($image === null) continue;
	if (!imageistruecolor($image)) imagepalettetotruecolor($image);
	imagealphablending($image, false);
	imagesavealpha($image, true);
	$has_alpha = false;
	if ($bits === 32 && $dib['compression'] === 0) {
		for ($y = 0; $y < $height && !$has_alpha; $y++) {
			for ($x = 0; $x < $width; $x++) {
				if (ord($bytes[$pixel_offset + $y * $stride + $x * 4 + 3]) !== 0) { $has_alpha = true; break; }
			}
		}
	}
	$and_offset = $pixel_offset + $pixel_size;
	$and_stride = intdiv($width + 31, 32) * 4;
	$has_mask = strlen($bytes) - $and_offset >= $and_stride * $height;
	if (!$has_alpha && !$has_mask) { unset($image); continue; }
	for ($y = 0; $y < $height; $y++) {
		$source_y = $height - 1 - $y;
		for ($x = 0; $x < $width; $x++) {
			$alpha = 0;
			if ($has_alpha) {
				$alpha = 127 - (int) round(ord($bytes[$pixel_offset + $source_y * $stride + $x * 4 + 3]) * 127 / 255);
			} elseif ($has_mask && (ord($bytes[$and_offset + $source_y * $and_stride + intdiv($x, 8)]) & (0x80 >> ($x % 8)))) {
				$alpha = 127;
			}
			$rgb = imagecolorat($image, $x, $y) & 0xffffff;
			imagesetpixel($image, $x, $y, ($alpha << 24) | $rgb);
		}
	}
	return $image;
}
return null;

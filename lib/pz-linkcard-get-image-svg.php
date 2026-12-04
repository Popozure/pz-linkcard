<?php
if (!defined('ABSPATH')) { exit; }

// Rasterize a self-contained SVG. Never pass arbitrary downloaded XML to ImageMagick.
if (!class_exists('Imagick') || !class_exists('DOMDocument') || strlen($body) > 1048576
	|| preg_match('/<!\s*(?:DOCTYPE|ENTITY)/i', $body)) return null;
$previous_errors = libxml_use_internal_errors(true);
try {
	$source = new DOMDocument();
	if (!$source->loadXML($body, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)
		|| $source->doctype || !$source->documentElement
		|| $source->documentElement->localName !== 'svg'
		|| !in_array($source->documentElement->namespaceURI, array(null, '', 'http://www.w3.org/2000/svg'), true)) return null;
} finally {
	libxml_clear_errors();
	libxml_use_internal_errors($previous_errors);
}

// Rebuild with a small static SVG vocabulary: no images, scripts, foreignObject,
// animation, use expansion, entities, processing instructions, or foreign namespaces.
$elements = array_flip(array('svg', 'g', 'defs', 'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon',
	'linearGradient', 'radialGradient', 'stop', 'clipPath', 'mask', 'pattern', 'title', 'desc', 'text', 'tspan', 'style'));
$attributes = array_flip(explode(' ', 'id class x y x1 y1 x2 y2 cx cy r rx ry width height viewBox preserveAspectRatio d points transform opacity fill fill-opacity fill-rule stroke stroke-width stroke-opacity stroke-linecap stroke-linejoin stroke-miterlimit stroke-dasharray stroke-dashoffset clip-path clip-rule mask gradientUnits gradientTransform spreadMethod offset stop-color stop-opacity patternUnits patternContentUnits patternTransform font-family font-size font-weight font-style text-anchor dominant-baseline dx dy rotate vector-effect'));
$properties = array_flip(explode(' ', 'fill fill-opacity fill-rule stroke stroke-width stroke-opacity stroke-linecap stroke-linejoin stroke-miterlimit stroke-dasharray stroke-dashoffset opacity stop-color stop-opacity clip-path clip-rule mask font-family font-size font-weight font-style text-anchor dominant-baseline display visibility vector-effect'));
$safe_value = static function($value) {
	if (strlen($value) > 65536 || preg_match('/[\\\\<>@\x00-\x08\x0b\x0c\x0e-\x1f]|\/\*|\*\/|(?:expression|javascript|data|file|https?|ftp)\s*:/i', $value)) return false;
	$value = preg_replace('/url\(\s*[\'"]?#[a-zA-Z_][a-zA-Z0-9_.:-]*[\'"]?\s*\)/i', '', $value);
	return !preg_match('/url\s*\(|[\/\\\\]|[a-z][a-z0-9+.-]*\s*:/i', $value);
};
$safe_style = static function($style) use ($properties, $safe_value) {
	$result = array();
	foreach (explode(';', $style) as $declaration) {
		$parts = explode(':', $declaration, 2);
		if (count($parts) !== 2) continue;
		$name = strtolower(trim($parts[0]));
		$value = trim($parts[1]);
		if (isset($properties[$name]) && $safe_value($value)) $result[] = $name.':'.$value;
	}
	return implode(';', $result);
};
$clean = new DOMDocument('1.0', 'UTF-8');
$node_count = 0;
$copy_node = static function($node, $parent, $depth = 0) use (&$copy_node, &$node_count, $clean, $elements, $attributes, $safe_value, $safe_style) {
	if (++$node_count > 5000 || $depth > 64) throw new RuntimeException('SVG complexity limit.');
	if ($node instanceof DOMText || $node instanceof DOMCdataSection) {
		$parent->appendChild($clean->createTextNode($node->textContent));
		return;
	}
	if (!($node instanceof DOMElement) || !isset($elements[$node->localName])
		|| !in_array($node->namespaceURI, array(null, '', 'http://www.w3.org/2000/svg'), true)) return;
	$element = $clean->createElementNS('http://www.w3.org/2000/svg', $node->localName);
	foreach ($node->attributes as $attribute) {
		if ($attribute->namespaceURI) continue;
		$name = $attribute->name;
		if ($name === 'style') {
			$element->setAttribute('style', $safe_style($attribute->value));
		} elseif (isset($attributes[$name]) && $safe_value($attribute->value)) {
			$element->setAttribute($name, $attribute->value);
		}
	}
	$parent->appendChild($element);
	if ($node->localName === 'style') {
		// Only ordinary selector/declaration rules; imports and other at-rules are omitted.
		preg_match_all('/([^{}]+)\{([^{}]*)\}/', $node->textContent, $rules, PREG_SET_ORDER);
		foreach ($rules as $rule) {
			$selector = trim($rule[1]);
			if (!preg_match('/\A[a-zA-Z0-9_.#,\s>+~-]+\z/', $selector)) continue;
			$element->appendChild($clean->createTextNode($selector.'{'.$safe_style($rule[2]).'}'));
		}
		return;
	}
	foreach ($node->childNodes as $child) $copy_node($child, $element, $depth + 1);
};
try {
	$copy_node($source->documentElement, $clean);
} catch (RuntimeException $error) {
	return null;
}

$svg = $clean->documentElement;
$dimension = static function($value) {
	return preg_match('/\A\s*(\d+(?:\.\d+)?)\s*(?:px)?\s*\z/i', $value, $match) ? (float) $match[1] : 0;
};
$width = $dimension($svg->getAttribute('width'));
$height = $dimension($svg->getAttribute('height'));
$viewbox = preg_split('/[\s,]+/', trim($svg->getAttribute('viewBox')));
if (count($viewbox) === 4 && count(array_filter($viewbox, 'is_numeric')) === 4) {
	$width = $width ?: (float) $viewbox[2];
	$height = $height ?: (float) $viewbox[3];
}
if (!$width && !$height) { $width = 300; $height = 150; }
if ($width <= 0 || $height <= 0 || !is_finite($width) || !is_finite($height)
	|| $width > 8192 || $height > 8192 || $width * $height > 16000000) return null;
$scale = min(1, 1024 / $width, 1024 / $height);
$svg->setAttribute('width', (string) max(1, (int) round($width * $scale)));
$svg->setAttribute('height', (string) max(1, (int) round($height * $scale)));
if (!$svg->hasAttribute('viewBox')) $svg->setAttribute('viewBox', '0 0 '.$width.' '.$height);

$image = null;
$limits = array();
try {
	foreach (array(Imagick::RESOURCETYPE_MEMORY => 64 * 1024 * 1024, Imagick::RESOURCETYPE_MAP => 128 * 1024 * 1024,
		Imagick::RESOURCETYPE_DISK => 0, Imagick::RESOURCETYPE_TIME => 10, Imagick::RESOURCETYPE_THREAD => 1) as $type => $limit) {
		$limits[$type] = Imagick::getResourceLimit($type);
		Imagick::setResourceLimit($type, min($limits[$type], $limit));
	}
	$image = new Imagick();
	$image->setBackgroundColor(new ImagickPixel('transparent'));
	$image->setResolution(96, 96);
	$image->setOption('svg:substitute-entities', 'false');
	$image->readImageBlob($clean->saveXML($svg));
	$image->setIteratorIndex(0);
	$image->setImageFormat('png');
	return $decode($image->getImageBlob());
} catch (Throwable $error) {
	return null;
} finally {
	if ($image !== null) $image->clear();
	foreach ($limits as $type => $limit) Imagick::setResourceLimit($type, $limit);
}

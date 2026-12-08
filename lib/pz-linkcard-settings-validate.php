<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
	// Error
	$flg_error					=	false;
	$test_item					=	$this->options;

	foreach	(self::pz_GetOptionDefinitions() as $key => $definition ) {
		$temp_value				=	array_key_exists($key, $this->options ) ? $this->options[$key] : $definition['default'];
		$type					=	$definition['type'];
		$allow_null				=	!empty($definition['null'] );

		if	($temp_value === null ) {
			$this->options[$key]	=	$allow_null ? null : ($definition['default'] ?? '' );
			unset($test_item[$key] );
			continue;
		}

		switch	($type ) {
		case 'card_info_item':
		case 'card_content_item':
			$group = $type === 'card_info_item' ? 'info' : 'content';
			$this->options[$key] = is_string($temp_value) && array_key_exists($temp_value, self::pz_GetCardItemChoices($group)) ? $temp_value : $definition['default'];
			break;

		case	'version':
		case	'string':
			$this->options[$key]	=	strval($temp_value );
			if ($key === 'get-timing' && !in_array($this->options[$key], array('background', 'display'), true)) {
				$this->options[$key] = $definition['default'];
			}
			if ($key === 'date-pattern' && !in_array($this->options[$key], array('', 'p', 'u', 'pu'), true)) {
				$this->options[$key] = $definition['default'];
			}
			if	($key === 'click-log-retention' && !in_array($this->options[$key], array('1w', '1m', '2m', '3m', '6m', '1y', '2y', '3y', '5y', 'forever' ), true ) ) {
				$this->options[$key]	=	$definition['default'];
			}
			break;

		case	'schedule':
			$temp_value				=	sanitize_key($temp_value );
			$this->options[$key]	=	$temp_value === '' || array_key_exists($temp_value, wp_get_schedules() ) ? $temp_value : $definition['default'];
			break;

		case	'textarea':
			$temp_value				=	strval($temp_value );
			$temp_value				=	preg_replace('/^\s*$/m', '', $temp_value );		// Remove blank lines.
			$this->options[$key]	=	preg_replace("/\n{2,}/", "\n", $temp_value );	// Collapse consecutive line breaks.
			break;

		case	'code':
			$this->options[$key]	=	preg_replace('/[^0-9a-zA-Z]/', '', $temp_value );
			break;

		case	'html_tag':
			$temp_value				=	strtolower($temp_value );
			if	(!in_array($temp_value, array('div', 'blockquote', 'figure', 'article', 'section', 'nav', 'aside' ), true ) ) {
				$temp_value			=	$definition['default'];
			}
			$this->options[$key]	=	$temp_value;
			break;

		case	'flag':
			$this->options[$key]	=	($temp_value === 1 || $temp_value === '1' ) ? '1' : null;
			break;

		case	'numeric':
			if	(($temp_value === '' || $temp_value === null ) && $allow_null ) {
				$this->options[$key]	=	null;
				break;
			}
			$temp_value				=	intval($temp_value );
			if ($key === 'get-period-num' && !in_array($temp_value, array(0, 5, 10, 20, 50, 100), true)) {
				$temp_value = 50;
			}
			if ($key === 'click-cleanup-hour') {
				$temp_value = min(23, max(0, $temp_value));
			}
			if ($key === 'click-cleanup-minute') {
				$temp_value = min(59, max(0, $temp_value));
			}
			if ($key === 'cron-site-interval' && !in_array($temp_value, array(10, 30, 60, 180, 300, 600, 1800, 3600, 21600), true)) {
				$temp_value = 30;
			}
			if	(preg_match('/-(blur|spread)$/', $key ) ) {
				$temp_value			=	max(0, $temp_value );
			}
			if	(preg_match('/-scale$/', $key ) ) {
				$temp_value			=	max(1, $temp_value );
			}
			if	(preg_match('/-opacity$/', $key ) ) {
				$temp_value			=	min(100, max(0, $temp_value ) );
			}
			$this->options[$key]	=	$temp_value;
			break;

		case	'timestamp':
			if	(!is_numeric($temp_value ) ) {
				$temp_value			=	@strtotime($temp_value );
			}
			if	($temp_value < 946728000 ) {
				$temp_value			=	$allow_null ? null : '';
			}
			$this->options[$key]	=	$temp_value;
			break;

		case	'float':
			$temp_value				=	floatval($temp_value );
			$temp_value				=	min(10, max(0, $temp_value ) );
			$this->options[$key]	=	number_format($temp_value, 1, '.', '' );
			break;

		case	'pixel':
			$this->options[$key]	=	pz_linkcard_TrimNumPx($temp_value );
			break;

		case	'pixel_per':
			$this->options[$key]	=	pz_linkcard_TrimNumPx($temp_value, true );
			break;

		case	'unit':
			$temp_value				=	strtolower($temp_value );
			$this->options[$key]	=	in_array($temp_value, array('px', '%' ), true ) ? $temp_value : $definition['default'];
			break;

		case	'url':
			$temp_value				=	$this->pz_EncodeURL($temp_value );
			$this->options[$key]	=	wp_http_validate_url($temp_value );
			break;

		case	'url_template':
			$temp_value				=	$this->pz_EncodeURL($temp_value );
			$temp_value				=	preg_replace( array('/%DOMAIN%/i', '/%DOMAIN_URL%/i', '/%URL%/i' ), array('%DOMAIN%', '%DOMAIN_URL%', '%URL%'), $temp_value );
			$this->options[$key]	=	wp_http_validate_url($temp_value );
			break;

		case	'color':
			$temp_value = is_string($temp_value) ? trim($temp_value) : '';
			if (!preg_match('/\A#(?:[0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})\z/i', $temp_value)) {
				$this->options[$key] = null;
				break;
			}
			if (strlen($temp_value) === 4 || strlen($temp_value) === 5) {
				$temp_value = '#'.preg_replace('/([0-9a-f])/i', '$1$1', substr($temp_value, 1));
			}
			$this->options[$key] = strtolower($temp_value);
			break;

		case	'border':
			if	(!array_key_exists($temp_value, LIST_BORDER ) ) {
				$temp_value			=	'solid';
			}
			$this->options[$key]	=	$temp_value;
			break;

		default:
			$this->options[$key]	=	strval($temp_value );
			break;
		}

		unset($test_item[$key] );
	}

	if	($this->options['width'] === null ) {
		$this->options['width']		=	null;
		$this->options['width-unit']	=	null;
	} elseif	(empty($this->options['width-unit'] ) ) {
		$this->options['width-unit']	=	self::pz_GetDefaultOption('width-unit' );
	}

<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php

	$thumbnail_url = $this->pz_EncodeImageURL($thumbnail_url ?? null );
	if	(!$thumbnail_url || $thumbnail_url == 'https://s0.wp.com/i/blank.jpg' ) {
		return	null;
	}

	$file_dir		=	PZLKC_DIR_CACHE;
	$file_dir_url	=	PZLKC_URL_CACHE;
	if	(!$file_dir || !$file_dir_url ) {
		return	null;
	}

	$url_info		=	$this->pz_GetURLInfo($thumbnail_url );
	$is_internal	=	$url_info['is_internal'] ?? false;

	if	($is_internal ) {
		if (is_ssl() && strtolower((string) wp_parse_url($thumbnail_url, PHP_URL_HOST)) === strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST))) {
			$thumbnail_url = set_url_scheme($thumbnail_url, 'https');
		}
		return	$thumbnail_url;
	}

	$is_ico_url = preg_match('/\.ico$/i', (string) wp_parse_url($thumbnail_url, PHP_URL_PATH)) === 1;
	// Invalidate older failures too: extensionless URLs can return SVG documents.
	$file_name = hash('sha256', esc_url($thumbnail_url).'|image-v3');
	$use_webp		=	function_exists('imagewebp' );
	$use_png = !$use_webp && function_exists('imagepng');
	$use_jpeg		=	!$use_webp && !$use_png && !$is_ico_url && function_exists('imagejpeg' );
	$file_extension	=	$use_webp ? '.webp' : ($use_png ? '.png' : '.jpg');
	$file_path		=	$file_dir.$file_name.$file_extension;
	$file_url		=	$file_dir_url.$file_name.$file_extension;
	$create_null_file	=	function() use ($file_path ) {
		file_put_contents($file_path, '' );
	};

	if	(!$force ) {
		if	(file_exists($file_path ) ) {
			if	(filesize($file_path ) < 12 ) {
				return	null;
			} else {
				if	($stamp === true ) {
					$file_url	.=	'?'.gmdate('yyyymmdd-his', filemtime($file_path ) );
				}
				return	$file_url;
			}
		}
	}

	if ($cache_only) { return null; }

	if	($this->pz_ShouldBlockLocalAddress($thumbnail_url ) ) {
		$create_null_file();
		return	null;
	}

	// ここから画像取得処理
	$thumbnail_url	=	$this->pz_EncodeImageURL($thumbnail_url );
	$rget_args							=	array();
	$rget_args['timeout']				=	10;
	$redirect_limit						=	$this->options['flg-redir'] ? 8 : 0;
	$rget_args['redirection']			=	0;
	$rget_args['limit_response_size']	=	defined('MB_IN_BYTES' ) ? MB_IN_BYTES * 5 : 5242880;
	$rget_args['user-agent']			=	$this->pz_GetUserAgent();
	$rget_args['sslverify']				=	$this->options['flg-sslverify'] ? true : false;

	$get_response_url	=	function($response ) {
		if	(is_wp_error($response ) || !isset($response['http_response'] ) || !is_object($response['http_response'] ) || !method_exists($response['http_response'], 'get_response_object' ) ) {
			return	null;
		}
		$response_object	=	$response['http_response']->get_response_object();
		if	(isset($response_object->url ) && $response_object->url ) {
			return	$response_object->url;
		}
		return	null;
	};
	$get_location_url	=	function($response, $base_url ) {
		if	(is_wp_error($response ) ) {
			return	null;
		}
		$location	=	wp_remote_retrieve_header($response, 'location' );
		if	(is_array($location ) ) {
			$location	=	end($location );
		}
		if	(!$location ) {
			return	null;
		}
		$location	=	trim($location );
		if	(!preg_match('/^https?:\/\//i', $location ) ) {
			$location	=	WP_Http::make_absolute_url($location, $base_url );
		}
		return	$this->pz_EncodeImageURL($location );
	};
	$trace_redirect_url	=	function($start_url ) use ($rget_args, $get_response_url, $get_location_url, $redirect_limit ) {
		$current_url	=	$start_url;
		$trace_args		=	$rget_args;
		$trace_args['redirection']	=	0;

		for	($i = 0; $i < $redirect_limit; $i++ ) {
			if	($this->pz_ShouldBlockLocalAddress($current_url ) ) {
				return	$current_url;
			}
			$head_args				=	$trace_args;
			$head_args['method']	=	'HEAD';
			$response				=	wp_safe_remote_head($current_url, $head_args );

			if	(is_wp_error($response ) ) {
				$get_args							=	$trace_args;
				$get_args['limit_response_size']	=	1;
				$response							=	wp_safe_remote_get($current_url, $get_args );
			}

			$response_url	=	$get_response_url($response );
			if	($response_url && $response_url !== $current_url ) {
				$current_url	=	$this->pz_EncodeImageURL($response_url );
				if	($this->pz_ShouldBlockLocalAddress($current_url ) ) {
					return	$current_url;
				}
				continue;
			}

			$http_code		=	intval(wp_remote_retrieve_response_code($response ) );
			$location_url	=	$get_location_url($response, $current_url );
			if	($http_code >= 300 && $http_code < 400 && $location_url && $location_url !== $current_url ) {
				$current_url	=	$location_url;
				if	($this->pz_ShouldBlockLocalAddress($current_url ) ) {
					return	$current_url;
				}
				continue;
			}

			break;
		}
		return	$current_url;
	};
	if	($redirect_limit > 0 ) {
		$last_url	=	$trace_redirect_url($thumbnail_url );
		if	($last_url ) {
			$thumbnail_url	=	$this->pz_EncodeImageURL($last_url );
		}
	}
	if	($this->pz_ShouldBlockLocalAddress($thumbnail_url ) ) {
		$create_null_file();
		return	null;
	}

	$rget_data	=	wp_safe_remote_get($thumbnail_url, $rget_args );
	if	(is_wp_error($rget_data ) ) {
		$create_null_file();
		return	null;
	}

	$http_code	=	intval(wp_remote_retrieve_response_code($rget_data ) );
	$body		=	wp_remote_retrieve_body($rget_data );
	if	($http_code >= 400 || !$body ) {
		$create_null_file();
		return	null;
	}
	if (!$use_webp && !$use_png && preg_match('/\A(?:\xEF\xBB\xBF)?\s*</', $body)) {
		$create_null_file();
		return null;
	}

	if (!function_exists('imagecreatetruecolor') || !function_exists('imagecopyresampled') || (!$use_webp && !$use_png && !$use_jpeg)) {
		$create_null_file();
		return null;
	}
	$image = $this->pz_GetImageCanvas($body);
	if ($image === null) {
		$create_null_file();
		return null;
	}

	$image_width	=	@imagesx($image );
	$image_height	=	@imagesy($image );
	if	($image_width === false || $image_height === false || $image_width <= 0 || $image_height <= 0 ) {
		unset($image );
		$create_null_file();
		return	null;
	}

	switch	($this->options['ex-thumbnail-size'] ) {
	case	'thumbnail':
		$max_width	=	150;
		$max_height	=	150;
		break;
	case	'medium':
		$max_width	=	300;
		$max_height	=	300;
		break;
	case	'large':
		$max_width	=	1024;
		$max_height	=	1024;
		break;
	default:
		$max_width	=	150;
		$max_height	=	150;
		break;
	}

	$scale		=	min($max_width / $image_width, $max_height / $image_height );
	if ($is_ico_url) $scale = min(1, $scale);
	$new_width	=	intval($image_width * $scale );
	$new_height	=	intval($image_height * $scale );
	if	($new_width <= 0 || $new_height <= 0 ) {
		unset($image );
		$create_null_file();
		return	null;
	}

	if	(function_exists('imagepalettetotruecolor' ) ) {
		imagepalettetotruecolor($image );
	}
	imagealphablending($image, false );
	imagesavealpha($image, true );

	$image_pallet	=	imagecreatetruecolor($new_width, $new_height );
	if	(!$image_pallet ) {
		unset($image );
		$create_null_file();
		return	null;
	}

	imagealphablending($image_pallet, !($use_webp || $use_png) );
	imagesavealpha($image_pallet, $use_webp || $use_png );
	$image_pallet_bg	=	($use_webp || $use_png)
		?	imagecolorallocatealpha($image_pallet, 0, 0, 0, 127 )
		:	imagecolorallocate($image_pallet, 255, 255, 255 );
	imagefill($image_pallet, 0, 0, $image_pallet_bg );
	imagecopyresampled($image_pallet, $image, 0, 0, 0, 0, $new_width, $new_height, $image_width, $image_height );
	$save_result	=	$use_webp
		?	imagewebp($image_pallet, $file_path )
		:	($use_png ? imagepng($image_pallet, $file_path) : imagejpeg($image_pallet, $file_path, 85 ));
	if	(!$save_result ) {
		unset($image_pallet );
		unset($image );
		$create_null_file();
		return	null;
	}
	unset($image_pallet );
	unset($image );
	if	(!file_exists($file_path ) || filesize($file_path ) < 12 ) {
		$create_null_file();
		return	null;
	}
	if	($stamp === true ) {
		$file_url	.=	'?'.gmdate('yyyymmdd-his', filemtime($file_path ) );
	}
	return	$file_url;

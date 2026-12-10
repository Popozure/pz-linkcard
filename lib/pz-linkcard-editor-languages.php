<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

// WordPress loads this before the external TinyMCE plugin and marks its language pack as loaded.
// Do not resolve langs/ja.js relative to the generated script in the uploads directory.
$strings = 'tinymce.addI18n('.wp_json_encode($mce_locale).', '.wp_json_encode(array(
	'Insert Linkcard' => __('Insert Linkcard', 'pz-linkcard'),
)).');';

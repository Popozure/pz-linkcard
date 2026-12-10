<?php defined( 'ABSPATH' ) || exit;
/*
Plugin Name: Pz-LinkCard
Plugin URI: http://popozure.info/pz-linkcard
Description: リンクをカード形式で表示します。テキストだけのリンクにさようなら！
Version: 2.6.8
Author: Poporon
Author URI: https://popozure.info/about
Text Domain: pz-linkcard
Domain Path: /languages
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

require_once __DIR__.'/lib/traits/pz-linkcard-widget.php';
require_once __DIR__.'/lib/traits/pz-linkcard-cache.php';
require_once __DIR__.'/lib/traits/pz-linkcard-options.php';
require_once __DIR__.'/lib/traits/pz-linkcard-javascript.php';
require_once __DIR__.'/lib/traits/pz-linkcard-get-html.php';
require_once __DIR__.'/lib/traits/pz-linkcard-editor-block.php';
require_once __DIR__.'/lib/traits/pz-linkcard-editor-visual.php';

class class_pz_linkcard {

	use Pz_LinkCard_Widget;
	use Pz_LinkCard_Cache;
	use Pz_LinkCard_Options;
	use Pz_LinkCard_JavaScript;
	use Pz_LinkCard_Get_HTML;
	use Pz_LinkCard_Editor_Block;
	use Pz_LinkCard_Editor_Visual;

	// 設定値
	private const FONT_FAMILIES = array(
		'system-ui' => 'system-ui, sans-serif',
		'sans-serif' => 'sans-serif',
		'serif' => 'serif',
		'monospace' => 'monospace',
		'Meiryo' => '"Meiryo", sans-serif',
		'Yu Gothic' => '"Yu Gothic", sans-serif',
		'Yu Mincho' => '"Yu Mincho", serif',
		'Hiragino Sans' => '"Hiragino Sans", sans-serif',
		'Hiragino Mincho ProN' => '"Hiragino Mincho ProN", serif',
		'Noto Sans JP' => '"Noto Sans JP", sans-serif',
		'Noto Serif JP' => '"Noto Serif JP", serif',
		'Arial' => 'Arial, sans-serif',
		'Verdana' => 'Verdana, sans-serif',
		'Georgia' => 'Georgia, serif',
		'Times New Roman' => '"Times New Roman", serif',
		'Courier New' => '"Courier New", monospace',
	);

	private		const	DEFAULTS	=
		array(
			'debug-mode'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'admin-mode'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],

			'error-postid'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'error-url'							=>	['type'	=>	'url',					'null'	=>	true,	'default'	=>	null,						],
			'error-time'						=>	['type'	=>	'timestamp',			'null'	=>	true,	'default'	=>	null,						],

			'font-family-custom' => ['type' => 'string', 'null' => true, 'default' => null, 'reset-format' => true],
			'font-family' => ['type' => 'string', 'null' => true, 'default' => null, 'reset-format' => true],
			'special-format'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],

			'margin-top'						=>	['type'	=>	'pixel',				'null'	=>	true,	'default'	=>	'16px',					'reset-format'	=>	true,	],
			'margin-left'						=>	['type'	=>	'pixel',				'null'	=>	true,	'default'	=>	'16px',					'reset-format'	=>	true,	],
			'card-top'							=>	['type'	=>	'pixel',				'null'	=>	true,	'default'	=>	'8px',					'reset-format'	=>	true,	],
			'info-position'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'flg-use-sitename'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'card-left'							=>	['type'	=>	'pixel',				'null'	=>	true,	'default'	=>	'8px',					'reset-format'	=>	true,	],
			'thumbnail-position'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	2,						'reset-format'	=>	true,	],
			'thumbnail-width'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	100,					'reset-format'	=>	true,	],
			'thumbnail-height'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	100,					'reset-format'	=>	true,	],
			'width'								=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	500,					'reset-format'	=>	true,	],
			'width-unit'						=>	['type'	=>	'unit',					'null'	=>	true,	'default'	=>	'px',					'reset-format'	=>	true,	],
			'content-height'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	104,					'reset-format'	=>	true,	],
			'flg-hide-partial-lines'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						],
			'card-right'						=>	['type'	=>	'pixel',				'null'	=>	true,	'default'	=>	'8px',					'reset-format'	=>	true,	],
			'card-bottom'						=>	['type'	=>	'pixel',				'null'	=>	true,	'default'	=>	'8px',					'reset-format'	=>	true,	],
			'margin-right'						=>	['type'	=>	'pixel',				'null'	=>	true,	'default'	=>	'16px',					'reset-format'	=>	true,	],
			'centering'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'margin-bottom'						=>	['type'	=>	'pixel',				'null'	=>	true,	'default'	=>	'16px',					'reset-format'	=>	true,	],
			'enclose-tag'						=>	['type'	=>	'html_tag',				'null'	=>	false,	'default'	=>	'div',					'reset-format'	=>	true,	],
			'flg-linkall'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'flg-anti-select'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'flg-resize'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],

			'flg-style-reset'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'flg-style-important'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'date-pattern'						=>	['type'	=>	'string',				'null'	=>	false,	'default'	=>	'p',					'reset-format'	=>	true,	],
			'date-format'						=>	['type'	=>	'string',				'null'	=>	false,	'default'	=>	'Y-m-d',				'reset-format'	=>	true,	],
			'date-format-custom'				=>	['type'	=>	'string',				'null'	=>	false,	'default'	=>	'Y年n月j日',			'reset-format'	=>	true,	],
			'date-icon-post'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	'&#x1F4C5;&#xFE0F;',	'reset-format'	=>	true,	],
			'date-icon-update'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	'&#x1F504;&#xFE0F;',	'reset-format'	=>	true,	],
			'separator'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'content-inset'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'unlink-border-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#dd3333',				'reset-format'	=>	true,	],
			'sns-tw'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'sns-tw-x'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'sns-fb'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'sns-hb'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'sns-qiita'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],

			'title-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#111111',				'reset-format'	=>	true,	],
			'title-outline-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'title-bg-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'title-size'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	18,						'reset-format'	=>	true,	],
			'title-height'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	23,						'reset-format'	=>	true,	],
			'title-maxline'						=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	2,						'reset-format'	=>	true,	],
			'title-bold'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'title-italic'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'title-underline'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'title-hover'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'excerpt-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#444444',				'reset-format'	=>	true,	],
			'excerpt-outline-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'excerpt-bg-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'excerpt-size'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	11,						'reset-format'	=>	true,	],
			'excerpt-height'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	18,						'reset-format'	=>	true,	],
			'excerpt-maxline'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	3,						'reset-format'	=>	true,	],
			'excerpt-bold'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'excerpt-italic'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'excerpt-underline'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'excerpt-hover'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'url-color'							=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#4466ff',				'reset-format'	=>	true,	],
			'url-outline-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'url-bg-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'url-size'							=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	12,						'reset-format'	=>	true,	],
			'url-height'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	17,						'reset-format'	=>	true,	],
			'url-bold'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'url-italic'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'url-underline'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'url-hover'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'date-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#444444',				'reset-format'	=>	true,	],
			'date-outline-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'date-bg-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'date-size'							=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	11,						'reset-format'	=>	true,	],
			'date-height'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	16,						'reset-format'	=>	true,	],
			'date-bold'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'date-italic'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'date-underline'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'date-hover'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'heading-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#ffffff',				'reset-format'	=>	true,	],
			'heading-outline-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'heading-size'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	12,						'reset-format'	=>	true,	],
			'heading-height'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	16,						'reset-format'	=>	true,	],
			'heading-bold'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'heading-italic'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'heading-underline'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'heading-hover'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'more-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#ffffff',				'reset-format'	=>	true,	],
			'more-outline-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'more-size'							=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	12,						'reset-format'	=>	true,	],
			'more-height'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	24,						'reset-format'	=>	true,	],
			'more-bold'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'more-italic'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'more-underline'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'more-hover'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'info-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#222222',				'reset-format'	=>	true,	],
			'info-outline-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'info-bg-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'info-size'							=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	12,						'reset-format'	=>	true,	],
			'info-height'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	16,						'reset-format'	=>	true,	],
			'info-bold'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'info-italic'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'info-underline'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'info-hover'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'added-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#ffffff',				'reset-format'	=>	true,	],
			'added-outline-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'added-bg-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#365cd9',				'reset-format'	=>	true,	],
			'added-size'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	9,						'reset-format'	=>	true,	],
			'added-height'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	10,						'reset-format'	=>	true,	],
			'added-bold'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'added-italic'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'added-underline'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'added-hover'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'cat-color'							=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#222222',				'reset-format'	=>	true,	],
			'cat-outline-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'cat-bg-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#ffcc88',				'reset-format'	=>	true,	],
			'cat-size'							=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	9,						'reset-format'	=>	true,	],
			'cat-height'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	9,						'reset-format'	=>	true,	],
			'cat-bold'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'cat-italic'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'cat-underline'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'cat-hover'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],

			'ex-target'							=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	2,						'reset-format'	=>	true,	],
			'ex-info-scroll'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'ex-info-type-1'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	'i',					'reset-format'	=>	true,	],
			'ex-info-type-2'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	'n',					'reset-format'	=>	true,	],
			'ex-info-type-3'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	'a',					'reset-format'	=>	true,	],
			'ex-info-type-4'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	's',					'reset-format'	=>	true,	],
			'ex-info-type-5'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	'q',					'reset-format'	=>	true,	],
			'ex-added-text'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-siteicon'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	3,						'reset-format'	=>	true,	],
			'ex-siteicon-alt'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-content-type-1'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	'',						'reset-format'	=>	true,	],
			'ex-content-type-2'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	't',					'reset-format'	=>	true,	],
			'ex-content-type-3'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	'u',					'reset-format'	=>	true,	],
			'ex-content-type-4'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	'e',					'reset-format'	=>	true,	],
			'ex-content-type-5'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	'',						'reset-format'	=>	true,	],
			'ex-get-from'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	2,						'reset-format'	=>	true,	],
			'ex-transform-enabled'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-transform-x'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-transform-y'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-transform-rotate'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-transform-scale'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'ex-opacity'						=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'ex-bg-enabled'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-bg-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#ddeeff',				'reset-format'	=>	true,	],
			'ex-bg-image'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-border-enabled'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-border-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#114488',				'reset-format'	=>	true,	],
			'ex-border-style'					=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'ex-border-width'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	2,						'reset-format'	=>	true,	],
			'ex-border-radius'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'ex-shadow-enabled'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-shadow-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#00336644',			'reset-format'	=>	true,	],
			'ex-shadow-x'						=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-shadow-y'						=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-shadow-blur'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-shadow-spread'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-shadow-inset'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-transition'						=>	['type'	=>	'float',				'null'	=>	true,	'default'	=>	0.5,					'reset-format'	=>	true,	],
			'ex-hover-transform-enabled'		=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-hover-transform-x'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	-4,						'reset-format'	=>	true,	],
			'ex-hover-transform-y'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	-4,						'reset-format'	=>	true,	],
			'ex-hover-transform-rotate'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-hover-transform-scale'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'ex-hover-opacity'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'ex-hover-bg-enabled'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-hover-bg-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#c0e0ff',				'reset-format'	=>	true,	],
			'ex-hover-bg-image'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-hover-border-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-hover-border-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#114488',				'reset-format'	=>	true,	],
			'ex-hover-border-style'				=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'ex-hover-border-width'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	2,						'reset-format'	=>	true,	],
			'ex-hover-border-radius'			=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'ex-hover-shadow-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-hover-shadow-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#00336644',			'reset-format'	=>	true,	],
			'ex-hover-shadow-x'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	12,						'reset-format'	=>	true,	],
			'ex-hover-shadow-y'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	12,						'reset-format'	=>	true,	],
			'ex-hover-shadow-blur'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-hover-shadow-spread'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-hover-shadow-inset'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-hover-transition'				=>	['type'	=>	'float',				'null'	=>	true,	'default'	=>	0.2,					'reset-format'	=>	true,	],
			'ex-heading-text'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-heading-transform-enabled'		=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-heading-transform-x'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-heading-transform-y'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-heading-transform-rotate'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-heading-transform-scale'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'ex-heading-bg-enabled'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-heading-bg-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#003366',				'reset-format'	=>	true,	],
			'ex-heading-border-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-heading-border-color'			=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#003366',				'reset-format'	=>	true,	],
			'ex-heading-border-style'			=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'ex-heading-border-width'			=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-heading-border-radius'			=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'ex-heading-shadow-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-heading-shadow-color'			=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#00336688',			'reset-format'	=>	true,	],
			'ex-heading-shadow-x'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-heading-shadow-y'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-heading-shadow-blur'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-heading-shadow-spread'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-heading-shadow-inset'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-more-text'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-more-transform-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-more-transform-x'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-more-transform-y'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-more-transform-rotate'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-more-transform-scale'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'ex-more-bg-enabled'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-more-bg-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#446688',				'reset-format'	=>	true,	],
			'ex-more-border-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-more-border-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#446688',				'reset-format'	=>	true,	],
			'ex-more-border-style'				=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'ex-more-border-width'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-more-border-radius'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'ex-more-shadow-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-more-shadow-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#44668888',			'reset-format'	=>	true,	],
			'ex-more-shadow-x'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	4,						'reset-format'	=>	true,	],
			'ex-more-shadow-y'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	4,						'reset-format'	=>	true,	],
			'ex-more-shadow-blur'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-more-shadow-spread'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-more-shadow-inset'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-thumbnail'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	13,						'reset-format'	=>	true,	],
			'ex-thumbnail-size'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	'thumbnail',			'reset-format'	=>	true,	],
			'ex-thumbnail-alt'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-thumbnail-transform-enabled'	=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-thumbnail-transform-x'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-thumbnail-transform-y'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-thumbnail-transform-rotate'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-thumbnail-transform-scale'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'ex-thumbnail-bg-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-thumbnail-bg-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#ffffff',				'reset-format'	=>	true,	],
			'ex-thumbnail-border-enabled'		=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-thumbnail-border-color'			=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#888888',				'reset-format'	=>	true,	],
			'ex-thumbnail-border-style'			=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'ex-thumbnail-border-width'			=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'ex-thumbnail-border-radius'		=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'ex-thumbnail-shadow-enabled'		=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'ex-thumbnail-shadow-color'			=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#aaaacc',				'reset-format'	=>	true,	],
			'ex-thumbnail-shadow-x'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-thumbnail-shadow-y'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-thumbnail-shadow-blur'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'ex-thumbnail-shadow-spread'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'ex-thumbnail-shadow-inset'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],

			'in-target'							=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-info-scroll'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'in-info-type-1'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	'i',					'reset-format'	=>	true,	],
			'in-info-type-2'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	'n',					'reset-format'	=>	true,	],
			'in-info-type-3'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	'a',					'reset-format'	=>	true,	],
			'in-info-type-4'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	's',					'reset-format'	=>	true,	],
			'in-info-type-5'					=>	['type'	=>	'card_info_item',		'null'	=>	false,	'default'	=>	'q',					'reset-format'	=>	true,	],
			'in-added-text'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-siteicon'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-siteicon-alt'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-content-type-1'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	'c',					'reset-format'	=>	true,	],
			'in-content-type-2'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	't',					'reset-format'	=>	true,	],
			'in-content-type-3'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	'u',						'reset-format'	=>	true,	],
			'in-content-type-4'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	'e',					'reset-format'	=>	true,	],
			'in-content-type-5'					=>	['type'	=>	'card_content_item',	'null'	=>	false,	'default'	=>	'',						'reset-format'	=>	true,	],
			'in-get-from'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-field-title'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-field-excerpt'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-get-url'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-transform-enabled'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-transform-x'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-transform-y'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-transform-rotate'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-transform-scale'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'in-opacity'						=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'in-bg-enabled'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-bg-color'						=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#fffaf0',				'reset-format'	=>	true,	],
			'in-bg-image'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-border-enabled'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-border-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#998888',				'reset-format'	=>	true,	],
			'in-border-style'					=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'in-border-width'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	2,						'reset-format'	=>	true,	],
			'in-border-radius'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'in-shadow-enabled'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-shadow-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#66330044',			'reset-format'	=>	true,	],
			'in-shadow-x'						=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-shadow-y'						=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-shadow-blur'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-shadow-spread'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-shadow-inset'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-transition'						=>	['type'	=>	'float',				'null'	=>	true,	'default'	=>	0.5,					'reset-format'	=>	true,	],
			'in-hover-transform-enabled'		=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-hover-transform-x'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	-4,						'reset-format'	=>	true,	],
			'in-hover-transform-y'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	-4,						'reset-format'	=>	true,	],
			'in-hover-transform-rotate'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-hover-transform-scale'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'in-hover-opacity'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'in-hover-bg-enabled'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-hover-bg-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#fff0e0',				'reset-format'	=>	true,	],
			'in-hover-bg-image'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-hover-border-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-hover-border-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#998888',				'reset-format'	=>	true,	],
			'in-hover-border-style'				=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'in-hover-border-width'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	2,						'reset-format'	=>	true,	],
			'in-hover-border-radius'			=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'in-hover-shadow-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-hover-shadow-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#66330044',			'reset-format'	=>	true,	],
			'in-hover-shadow-x'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	12,						'reset-format'	=>	true,	],
			'in-hover-shadow-y'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	12,						'reset-format'	=>	true,	],
			'in-hover-shadow-blur'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-hover-shadow-spread'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-hover-shadow-inset'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-hover-transition'				=>	['type'	=>	'float',				'null'	=>	true,	'default'	=>	0.2,					'reset-format'	=>	true,	],
			'in-heading-text'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-heading-transform-enabled'		=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-heading-transform-x'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-heading-transform-y'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-heading-transform-rotate'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-heading-transform-scale'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'in-heading-bg-enabled'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-heading-bg-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#998888',				'reset-format'	=>	true,	],
			'in-heading-border-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-heading-border-color'			=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#998888',				'reset-format'	=>	true,	],
			'in-heading-border-style'			=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'in-heading-border-width'			=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-heading-border-radius'			=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'in-heading-shadow-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-heading-shadow-color'			=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#aaaacc',				'reset-format'	=>	true,	],
			'in-heading-shadow-x'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-heading-shadow-y'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-heading-shadow-blur'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-heading-shadow-spread'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-heading-shadow-inset'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-more-text'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-more-transform-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-more-transform-x'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-more-transform-y'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-more-transform-rotate'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-more-transform-scale'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'in-more-bg-enabled'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-more-bg-color'					=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#8c8c70',				'reset-format'	=>	true,	],
			'in-more-border-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-more-border-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#8c8c70',				'reset-format'	=>	true,	],
			'in-more-border-style'				=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'in-more-border-width'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-more-border-radius'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'in-more-shadow-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-more-shadow-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#66330088',			'reset-format'	=>	true,	],
			'in-more-shadow-x'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	4,						'reset-format'	=>	true,	],
			'in-more-shadow-y'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	4,						'reset-format'	=>	true,	],
			'in-more-shadow-blur'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-more-shadow-spread'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-more-shadow-inset'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-thumbnail'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-thumbnail-size'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	'thumbnail',			'reset-format'	=>	true,	],
			'in-thumbnail-alt'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-thumbnail-transform-enabled'	=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-thumbnail-transform-x'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-thumbnail-transform-y'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-thumbnail-transform-rotate'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-thumbnail-transform-scale'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	100,					'reset-format'	=>	true,	],
			'in-thumbnail-bg-enabled'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-thumbnail-bg-color'				=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#ffffff',				'reset-format'	=>	true,	],
			'in-thumbnail-border-enabled'		=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-thumbnail-border-color'			=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#888888',				'reset-format'	=>	true,	],
			'in-thumbnail-border-style'			=>	['type'	=>	'border',				'null'	=>	true,	'default'	=>	'solid',				'reset-format'	=>	true,	],
			'in-thumbnail-border-width'			=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	1,						'reset-format'	=>	true,	],
			'in-thumbnail-border-radius'		=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	4,						'reset-format'	=>	true,	],
			'in-thumbnail-shadow-enabled'		=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],
			'in-thumbnail-shadow-color'			=>	['type'	=>	'color',				'null'	=>	true,	'default'	=>	'#aaaacc',				'reset-format'	=>	true,	],
			'in-thumbnail-shadow-x'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-thumbnail-shadow-y'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-thumbnail-shadow-blur'			=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	8,						'reset-format'	=>	true,	],
			'in-thumbnail-shadow-spread'		=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,						'reset-format'	=>	true,	],
			'in-thumbnail-shadow-inset'			=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,					'reset-format'	=>	true,	],

			'flg-nofollow'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'flg-noopener'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-referer'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-relative-url'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-unlink'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-sslverify'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-robots'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'flg-local-check'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-redir-retry'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-redir'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'user-agent'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	'pzlkc',					],
			'user-agent-text'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,						],
			'flg-click-count'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-click-log'					 	=>  ['type' =>	'flag',					'null'	=>	true,	'default'	=>	1,	 		 				],
			'flg-alive-count'				 	=>  ['type' =>	'flag',	 				'null'	=>	true,	'default'	=>	null, 		 				],

			'auto-atag'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'auto-url'							=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'flg-do-shortcode'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'auto-external'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'exclude-url'						=>	['type'	=>	'textarea',				'null'	=>	true,	'default'	=>	null,						],
			'flg-edit-block'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-edit-insert'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-edit-preview'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'flg-edit-qtag'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'code1'								=>	['type'	=>	'code',					'null'	=>	true,	'default'	=>	'blogcard',					],
			'use-inline'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'flg-clear-excerpt'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'code2'								=>	['type'	=>	'code',					'null'	=>	true,	'default'	=>	null,						],
			'code3'								=>	['type'	=>	'code',					'null'	=>	true,	'default'	=>	null,						],

			'multi-myid'						=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,							],
			'multi-count'						=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,							],

			'trail-slash'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'title-remove-site-name'		=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'class-pc'							=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,						],
			'class-mobile'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,						],
			'mce-priority'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'flg-compress-js' => ['type' => 'flag', 'null' => true, 'default' => null],
			'flg-compress'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'date-format-man'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	'Y\<\b\r\>m/d\<\b\r\>H:i',	],
			'flg-inhibit'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-preview'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'preview-mode'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	'icon',						],
			'preview-restore-mode'				=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,						],
			'preview-left'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-top'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-width'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-height'					=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-docked-height'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-right-docked-width'		=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-window-left'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-window-top'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-window-width'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-window-height'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-docked-width'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-docked-height'				=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-last-bottom-docked-height'	=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-right-docked-width'		=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'preview-left-docked-width'		=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],


			'preview-two-cards'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'flg-quickmenu'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-amp-url'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'error-mode-hide'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'flg-public-only'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-special-ogp'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-special-amazon'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-special-twitter'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-special-jmty'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-special-note'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-special-qiita'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-special-yahoo-auc'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-special-fanatec'				=>	['type' =>	'flag',					'null'	=>	true,	'default'	=>	null],
			'flg-special-elecom'				=>	['type' =>	'flag',					'null'	=>	true,	'default'	=>	null],
			'flg-special-microsoft'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,							],
			'sns-period'						=>	['type'	=>	'schedule',				'null'	=>	false,	'default'	=>	'daily',					],
			'sns-period-num'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	5,							],
			'alive-period'						=>	['type'	=>	'schedule',				'null'	=>	false,	'default'	=>	'daily',					],
			'alive-period-num'					=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	5,							],
			'get-timing' => ['type' => 'string', 'null' => false, 'default' => 'background'],
			'get-period-num'					=>	['type' =>	'numeric',				'null'	=>	false,	'default'	=>	50,							],
			'cron-site-interval'				=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	30,							],
			'click-cleanup-hour'				=>	['type' =>	'numeric',				'null'	=>	false,	'default'	=>	4,							],
			'click-cleanup-minute'				=>	['type' =>	'numeric',				'null'	=>	false,	'default'	=>	0,							],
			'click-cleanup-day-0'				=>	['type' =>	'flag',					'null'	=>	true,	'default'	=>	0,							],
			'click-cleanup-day-1'				=>	['type' =>	'flag',					'null'	=>	true,	'default'	=>	0,							],
			'click-cleanup-day-2'				=>	['type' =>	'flag',					'null'	=>	true,	'default'	=>	0,							],
			'click-cleanup-day-3'				=>	['type' =>	'flag',					'null'	=>	true,	'default'	=>	0,							],
			'click-cleanup-day-4'				=>	['type' =>	'flag',					'null'	=>	true,	'default'	=>	0,							],
			'click-cleanup-day-5'				=>	['type' =>	'flag',					'null'	=>	true,	'default'	=>	0,							],
			'click-cleanup-day-6'				=>	['type' =>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'click-log-retention'			 	=>  ['type'	=>	'string', 				'null'	=>	false,	'default'	=>	'3m', 		 				],
			'flg-adminbar'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'multi-mode'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'flg-initialize'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'develop-mode'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],

			'css-add-url'						=>	['type'	=>	'url',					'null'	=>	true,	'default'	=>	null,						],
			'css-add'							=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,						],
			'css-count'							=>	['type'	=>	'numeric',				'null'	=>	false,	'default'	=>	0,							],
			'siteicon-api'						=>	['type'	=>	'url_template',			'null'	=>	true,	'default'	=>	'https://www.google.com/s2/favicons?domain=%DOMAIN%',	],
			'thumbnail-api'						=>	['type'	=>	'url_template',			'null'	=>	true,	'default'	=>	'https://s.wordpress.com/mshots/v1/%URL%?w=200',		],

			'initialize-exception'				=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	0,							],
			'flg-delete-settings'				=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-delete-image'					=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],
			'flg-delete-db'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	1,							],

			'plugin-version'					=>	['type'	=>	'version',				'null'	=>	true,	'default'	=>	null,						],
			'db-version'						=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,						],
			'db-click-version'					=>	['type'	=>	'string',				'null'	=>	true,	'default'	=>	null,						],
			'saved-date'						=>	['type'	=>	'numeric',				'null'	=>	true,	'default'	=>	null,						],
			'debug-nocache'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'error-mode'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],
			'error-hide'						=>	['type'	=>	'flag',					'null'	=>	true,	'default'	=>	null,						],

		);

	// 定数・プラグイン情報
	private		const	PLUGIN_NAME			=	'Pz-LinkCard';
	private		const	PLUGIN_SLUG			=	'pz-linkcard';

	private		const	PLUGIN_ACRONYM		=	'Pz-LkC';
	private		const	PLUGIN_PATH			=	'/pz-linkcard';
	private		const	OPTION_NAME			=	'pz_linkcard_options';
	private		const	AUTHOR_URL			=	'https://popozure.info';
	private		const	AUTHOR_NAME			=	'Popozure';
	private		const	AUTHOR_TWITTER		=	'@popozure';
	private		const	AUTHOR_TWITTER_URL	=	'https://x.com/popozure';
	private		const	AUTHOR_DONATE_URL	=	'https://www.amazon.jp/hz/wishlist/ls/12LL2TX9147CY?ref_=wl_share&tag=popozure-22';
	private		const	CRON_ALIVE			=	'pz_linkcard_alive';
	private		const	CRON_CHECK			=	'pz_linkcard_check';
	private		const	CRON_CLICK_CLEANUP	=	'pz_linkcard_click_cleanup';
	private		const	CRON_GET			=	'pz_linkcard_get';
	private		const	AJAX_GET_ENABLED	=	true;
	private		const	CACHEMAN_PAGE		=	'pz-linkcard-cacheman';								// Pzカード管理のページ名
	private		const	CACHEMAN_URL		=	'/tools.php?page=pz-linkcard-cacheman';				// Pzカード管理のURL
	private		const	SETTINGS_PAGE		=	'pz-linkcard-settings';								// Pzカード設定のページ名
	private		const	SETTINGS_URL		=	'/options-general.php?page=pz-linkcard-settings';	// Pzカード設定のURL

	private		const	ENV_PRODUCT_URL		=	'https://popozure.info/';
	private		const	ENV_DEVELOP_URL		=	'https://popozure.xsrv.jp/develop/';

	// 変数
	private		$slug;					// スラッグ
	private		$charset;				// 文字セット
	private		$amp;					// Google AMP 0:不明 1:AMP 2:通常
	private		$now;					// 現在日時（ローカル時間）

	private		$home_url;				// 自サイトのURL
	private		$scheme;				// 自サイトのスキーム
	private		$domain;				// 自サイトのドメイン名
	private		$domain_url;			// 自サイトのドメインURL

	private		$now_url;				// 現在開いているURL

	private		$plugin_basename;		// プラグイン ディレクトリの名前
	private		$plugin_dir_path;		// プラグイン ディレクトリのパス
	private		$plugin_dir_url;		// プラグイン ディレクトリのURL
	private		$plugin_link;			// プラグインページのURL
	private		$db_card;				// DBのテーブル名
	private		$db_click;				// DBのテーブル名
	private		$activate_now;			// 二重実行防止
	private		$now_page;				// 表示中のページ（1:Pzカード設定 2:Pzカード管理）
	private		$options;				// パラメータ
	private		$settings_page;			// 設定画面のパス
	private		$settings_url;			// 設定画面のURL
	private		$cacheman_page;			// 管理画面のパス
	private		$cacheman_url;			// 管理画面のURL


	private		$request_cache	=	array();
	private $internal_post_ids = null;

	private	static	function	pz_GetOptionDefinitions() {
		return	self::DEFAULTS;
	}

	private	static	function	pz_GetDefaultOptions() {
		$options	=	array();
		foreach	(self::pz_GetOptionDefinitions() as $key => $default ) {
			$options[$key]	=	$default['default'];
		}
		return	$options;
	}

	private	static	function	pz_GetDefaultOption($key ) {
		$definitions	=	self::pz_GetOptionDefinitions();
		return	array_key_exists($key, $definitions ) ? $definitions[$key]['default'] : null;
	}

	private	static	function	pz_RemoveThisLinkFallback($options ) {
		$definitions	=	self::pz_GetOptionDefinitions();
		foreach	(array_keys($options ) as $key ) {
			if	(substr($key, 0, 3 ) === 'th-' && !array_key_exists($key, $definitions ) ) {
				unset($options[$key] );
			}
		}
		return	$options;
	}

	public	function	__construct() {
		global						$wpdb;													// DBの宣言

		// プラグイン情報
		$default_headers = array(
			'Version'			=>	'Version',
			'Author'			=>	'Author',
			'AuthorURI'			=>	'Author URI',
			'TextDomain'		=>	'Text Domain',
		);
		$plugin_info			=	get_file_data(__FILE__, $default_headers );
		define('PZLKC_PLUGIN_VERSION',	$plugin_info['Version'] );							// バージョン

		// 定数

		define('PZLKC_DIR_UPLOAD',			wp_upload_dir()['basedir']. '/'.self::PLUGIN_SLUG.'/' );	// アップロード ディレクトリのパス
		define('PZLKC_URL_UPLOAD',			preg_replace('/(http|https):(\/\/.*)/', '$2', wp_upload_dir()['baseurl'] ).'/'.self::PLUGIN_SLUG.'/' );		// アップロード ディレクトリのURL

		define('PZLKC_DIR_STYLE',			PZLKC_DIR_UPLOAD.'style/' );					// CSSディレクトリのパス
		define('PZLKC_URL_STYLE',			PZLKC_URL_UPLOAD.'style/' );					// CSSディレクトリのURL

		define('PZLKC_DIR_JS', PZLKC_DIR_UPLOAD.'js/');
		define('PZLKC_URL_JS', PZLKC_URL_UPLOAD.'js/');

		define('PZLKC_DIR_CACHE',			PZLKC_DIR_UPLOAD.'cache/' );					// 画像キャッシュのパス
		define('PZLKC_URL_CACHE',			PZLKC_URL_UPLOAD.'cache/' );					// 画像キャッシュのURL


		define('PZLKC_DATE_FORMAT',			get_option('date_format' ) );
		define('PZLKC_TIME_FORMAT',			get_option('time_format' ) );
		define('PZLKC_DATETIME_FORMAT',		PZLKC_DATE_FORMAT.' '.PZLKC_TIME_FORMAT );

		define('PZLKC_FILE_TEMPLATE',		plugin_dir_path(__FILE__ ).'template/pz-linkcard-template.css' );	// 元となるテンプレート

		// 定数
		$this->slug					=	basename(dirname(__FILE__ ) );						// スラッグ
		$this->charset				=	get_bloginfo('charset' );							// 文字セット
		$this->amp					=	0;													// 今がAMP表示かどうか判定

		$this->now					=	current_time('timestamp', false );					// 現在日時（ローカル時間）
		$this->db_card				=	$wpdb->prefix.'pz_linkcard';						// DBのテーブル名
		$this->db_click				=	$wpdb->prefix.'pz_linkcard_click';					// DBのテーブル名
		$this->plugin_basename		=	plugin_basename(__FILE__ );							// プラグイン ディレクトリの名前
		$this->plugin_dir_path		=	plugin_dir_path(__FILE__ );							// プラグイン ディレクトリのパス
		$this->plugin_dir_url		=	plugin_dir_url (__FILE__ );							// プラグイン ディレクトリのURL
		$this->settings_url			=	admin_url(self::SETTINGS_URL );						// Pzカード設定のURL
		$this->cacheman_url			=	admin_url(self::CACHEMAN_URL );						// Pzカード管理のURL

		// オプション取得
		$result						=	$this->pz_LoadOptions();

		// ログ出力

		// バージョンが違う場合、初期処理を実行する
		if	($this->options['plugin-version'] <> PZLKC_PLUGIN_VERSION
			|| ($this->options['db-version'] ?? '') !== md5($this->pz_GetCardTableSQL())
			|| !array_key_exists('sns-qiita', (array) get_option(self::OPTION_NAME ) ) ) {
			$this->hook_activate();															// プラグインの再起動
		}

		// 環境情報
		$this->cacheman_url			=	admin_url(self::CACHEMAN_URL );						// Pzカード管理のURL

		// オプション取得
		$result						=	$this->pz_LoadOptions();

		// ログ出力

		// バージョンが違う場合、初期処理を実行する
		if	($this->options['plugin-version'] <> PZLKC_PLUGIN_VERSION
			|| ($this->options['db-version'] ?? '') !== md5($this->pz_GetCardTableSQL())
			|| !array_key_exists('sns-qiita', (array) get_option(self::OPTION_NAME ) ) ) {
			$this->hook_activate();															// プラグインの再起動
		}

		// 環境情報
		$this->now_url		=	esc_url_raw((is_ssl() ? 'https' : 'http' ).'://'.(isset($_SERVER['HTTP_HOST']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST'])) : '').(isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : ''));
		$this->home_url		=	esc_url(home_url().(substr(home_url(), -1, 1 ) == '/' ? '' : '/' ) );
		switch	(true ) {
		case	(substr($this->now_url, 0, strlen(Self::ENV_PRODUCT_URL ) ) == Self::ENV_PRODUCT_URL ):
			$this->options['develop-mode']		=	2;
			break;
		case	(substr($this->now_url, 0, strlen(Self::ENV_DEVELOP_URL ) ) == Self::ENV_DEVELOP_URL ):
			$this->options['develop-mode']		=	1;
			break;
		default:
			$this->options['develop-mode']		=	0;
		}

		// URL解析（自サイトチェック）（Optionsを読み込んでから）
		$this->home_url				=	esc_url(home_url() );
		$url_info					=	$this->Pz_GetURLInfo($this->home_url );
		$this->scheme				=	$url_info['scheme'];		// 自サイトのスキーム
		$this->domain				=	$url_info['domain'];		// 自サイトのドメイン名
		$this->domain_url			=	$url_info['domain_url'];	// 自サイトのドメインURL

		// 言語の国際化（日本語化）
		load_plugin_textdomain('pz-linkcard', false, $this->slug.'/languages' );

		// 有効化・無効化フック
		register_activation_hook(__FILE__, [$this, 'hook_activate' ] );
		register_deactivation_hook(__FILE__, [$this, 'hook_deactivate' ] );

		// 共通アクション（実行順）
		add_action('init', [$this, 'action_register_block' ] );
		add_action(self::CRON_ALIVE, [$this, 'schedule_hook_alive' ] );
		add_action(self::CRON_CHECK, [$this, 'schedule_hook_check' ] );
		add_action(self::CRON_CLICK_CLEANUP, [$this, 'schedule_hook_click_cleanup' ] );
		add_action(self::CRON_GET, [$this, 'schedule_hook_get' ] );
		add_action('pz_linkcard_alive_retry', [$this, 'schedule_hook_alive']);

		// WP-CRONスケジュール登録
		$this->pz_SyncCronSchedules();
		$this->pz_ScheduleClickLogCleanup();

		// 管理バーは管理画面・サイト表示の両方で登録
		add_action('wp_before_admin_bar_render', array($this, 'action_wp_before_admin_bar_render' ), 11 );
		add_filter('script_loader_src', [$this, 'filter_javascript_src'], 10, 2);

		// 管理画面のとき
		if	(is_admin() ) {
			add_filter('set_screen_option_pz_linkcard_cards_per_page', function ($status, $option, $value) {
				$value = (int) $value;
				return in_array($value, array(10, 20, 50, 100), true) ? $value : 10;
			}, 10, 3);
			// 現在の管理ページ
			$request_uri		=	isset($_SERVER['REQUEST_URI'] ) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'] ) ) : '';
			$this->now_page	=	'';
			if	(strpos($request_uri, self::SETTINGS_URL ) !== false ) {
				$this->now_page	=	1;		// Pz カード設定
			} elseif	(strpos($request_uri, self::CACHEMAN_URL ) !== false ) {
				$this->now_page	=	2;		// Pz カード管理
			}

			// 管理画面用アクション
			add_action		('init',									[$this, 'action_init' ],						10, 1 );	// プラグイン初期化
			add_filter		('admin_body_class',						[$this, 'filter_admin_body_class'] );
			add_action		('upgrader_process_complete',				[$this, 'action_upgrader_process_complete' ],	10, 2 );	// アップデートしたときの処理
			add_action		('admin_post_pz_export_file',				[$this, 'action_export_file' ],					10, 1 );	// エクスポート処理
			add_action		('enqueue_block_editor_assets',				[$this, 'action_enqueue_block_editor_assets' ],	10, 1 );	// ブロックエディタ用スクリプト
			add_action		('enqueue_block_assets',					[$this, 'action_enqueue_block_assets' ],		10, 1 );	// ブロックエディタ本文

			// カード設定画面用Ajaxアクション
			add_action		('wp_ajax_pz_lkc_clear_error_mode',			[$this, 'action_ajax_pz_lkc_error_mode_clear'] );
			add_action		('wp_ajax_pz_lkc_preview_render',			[$this, 'action_ajax_pz_lkc_preview_render'] );
			add_action		('wp_ajax_pz_lkc_preview_state',			[$this, 'action_ajax_pz_lkc_preview_state'] );

			// カード管理画面用Ajaxアクション
			add_action		('wp_ajax_pz_lkc_save_cacheman_columns',	[$this, 'action_ajax_pz_lkc_save_cacheman_columns'] );
			add_action		('wp_ajax_pz_lkc_find_used_posts',			[$this, 'action_ajax_pz_lkc_find_used_posts'] );
			add_action		('wp_ajax_pz_lkc_cacheman_pending',			[$this, 'action_ajax_pz_lkc_cacheman_pending'] );
			add_action('wp_ajax_pz_lkc_schedule_pending', [$this, 'action_ajax_pz_lkc_schedule_pending']);

			// ビジュアルエディター用Ajaxアクション
			add_action		('wp_ajax_pz_lkc_mce_post_search',			[$this, 'action_ajax_pz_lkc_mce_post_search'] );
			add_action		('wp_ajax_pz_lkc_mce_render_card',			[$this, 'action_ajax_pz_lkc_mce_render_card'] );
		} else {
			// 通常表示用フィルター
			if	($this->options['auto-atag'] || $this->options['auto-url'] ) {										// 自動置き換え
				add_filter('the_content', [$this, 'auto_replace' ] );
			}

			// ショートコード
			if	($this->options['auto-atag'] || $this->options['auto-url'] ) {
				add_shortcode('pz-linkcard-auto-replace', [$this, 'shortcode' ] );
			}
			foreach	(array('code1', 'code2', 'code3' ) as $key ) {
				$code	=	preg_replace('/[^a-zA-Z0-9]/', '', $this->options[$key] );
				if	($code ) {
					add_shortcode($code, [$this, 'shortcode' ] );
				}
			}

			// 通常表示用アクション
			add_action('wp_enqueue_scripts', [$this, 'action_wp_enqueue_scripts' ] );
		}

		// 投稿表示側でも使用するAjaxアクション
		add_action('wp_ajax_pz_lkc_card_properties', [$this, 'action_ajax_pz_lkc_card_properties']);
		add_action		('wp_ajax_pz_lkc_refresh_card',			[$this, 'action_ajax_pz_lkc_refresh_card'] );
		add_action		('wp_ajax_pz_lkc_refresh_thumbnail',	[$this, 'action_ajax_pz_lkc_refresh_thumbnail'] );
		add_action		('wp_ajax_pz_lkc_click_count', 			[$this, 'action_ajax_pz_lkc_click_count'] );	// ログインユーザー用Ajaxアクション
		add_action		('wp_ajax_nopriv_pz_lkc_click_count',	[$this, 'action_ajax_pz_lkc_click_count'] );	// 未ログインユーザー用Ajaxアクション
		if (self::AJAX_GET_ENABLED ) {
			add_action	('wp_ajax_pz_lkc_ajax_get',				[$this, 'action_ajax_pz_lkc_ajax_get'] );
			add_action	('wp_ajax_nopriv_pz_lkc_ajax_get',		[$this, 'action_ajax_pz_lkc_ajax_get'] );
		}
	}

	// テキストリンクの行とURLのみの行をリンクカードへ置き換える処理（直接HTMLタグにするのでは無くショートコードに変換する。）
	public	function	auto_replace($content, $render_shortcodes = true ) {

		if		(!$this->options['auto-external'] && !$this->options['exclude-url'] ) {
			// 内部リンクも外部リンクも変換する
			if	($this->options['auto-atag'] ) {
				$content	=	preg_replace('/(^|<br ?\/?>)(<p.*>)?<a\s.*href\s*=\s*[\'"]?((https?):\/\/[^\s<>\'"]+)[\'"]?[^<]*<\/a>(<\/p>)?$/im', '[pz-linkcard-auto-replace url="$3"]', $content );
			}
			if	($this->options['auto-url'] ) {
				$content	=	preg_replace('/(^|<br ?\/?>)(<(?:p|div)(?:\s[^<>]*)?>)?((https?):\/\/[^\s<>]+)(<\/(?:p|div)>|<br ?\/?>)?[\t ]*\r?$/im', '[pz-linkcard-auto-replace url="$3"]', $content );
			}
			if	($render_shortcodes && $this->options['flg-do-shortcode'] && ($this->options['auto-atag'] || $this->options['auto-url'] ) ) {
				$content	=	do_shortcode($content );
			}
			return	$content;
		} else {
			// 「外部リンクのみを変換する」または「除外URLが設定されている」場合
			$exclude	=	preg_split('/\R/', $this->options['exclude-url'] );	// 除外URLリスト

			// テキストリンク置き換え
			if	($this->options['auto-atag'] ) {
				preg_match_all('/(^|<br ?\/?>)(<p.*>)?(<a\s.*href\s*=\s*[\'"]?((https?):\/\/[^\s<>\'"]+)[\'"]?[^<]*<\/a>)(<\/p>)?$/im', $content, $m );
				for ($i = 0 ; $i < count($m[0]) ; $i++ ) {
					$url			=	$m[4][$i];
					$is_exclude		=	false;
					// 外部リンクのみ
					if	($this->options['auto-external'] ) {
						$url_info		=	$this->Pz_GetURLInfo($url );	// URL解析（自サイトチェック）
						if	(!$url_info['is_external'] ) {	// 外部リンクじゃない場合、
							$is_exclude	=	true;			// 除外
						}
					}

					// 除外URLチェック
					if	($this->options['exclude-url'] ) {
						foreach	($exclude as $ex) {
							$ex			=	trim($ex);
							// ワイルドカード対応（* を正規表現に変換）
							$pattern	=	preg_quote($ex, '/' );
							$pattern	=	str_replace('\*', '.*', $pattern );
							// 前方一致判定（^で行頭固定）
							if	(preg_match('/^' . $pattern . '/', $url ) ) {
								$is_exclude	=	true;	// 除外
								break;
							}
						}
					}

					// 外部リンクかつ除外URLにマッチしない場合、置き換え
					if ($is_exclude === false ) {
						$tag_from	=	$m[0][$i];
						$tag_to		=	'[pz-linkcard-auto-replace url="'.$url.'"]';
						$content	=	str_replace($tag_from, $tag_to, $content );
					}
				}
			}

			// URLのみ置き換え
			if	($this->options['auto-url'] ) {
				preg_match_all('/(^|<br ?\/?>)(<(?:p|div)(?:\s[^<>]*)?>)?((https?):\/\/[^\s<>]+)(<\/(?:p|div)>|<br ?\/?>)?[\t ]*\r?$/im', $content, $m );
				for ($i	= 0 ; $i < count($m[0]) ; $i++ ) {
					$url	=	$m[3][$i];
					$is_exclude		=	false;

					// 外部リンクのみ
					if	($this->options['auto-external'] ) {
						$url_info		=	$this->Pz_GetURLInfo($url );	// URL解析（自サイトチェック）
						if	(!$url_info['is_external'] ) {	// 外部リンクじゃない場合、
							$is_exclude	=	true;			// 除外
						}
					}

					// 除外URLチェック
					if	($this->options['exclude-url'] ) {
						foreach	($exclude as $ex) {
							$ex			=	trim($ex);
							// ワイルドカード対応（* を正規表現に変換）
							$pattern	=	preg_quote($ex, '/' );
							$pattern	=	str_replace('\*', '.*', $pattern );
							// 前方一致判定（^で行頭固定）
							if	(preg_match('/^' . $pattern . '/', $url ) ) {
								$is_exclude	=	true;	// 除外
								break;
							}
						}
					}

					// 外部リンクかつ除外URLにマッチしない場合、置き換え
					if ($is_exclude === false ) {
						$tag_from	=	$m[0][$i];
						$tag_to		=	'[pz-linkcard-auto-replace url="'.$url.'"]';
						$content	=	str_replace($tag_from, $tag_to, $content );
					}
				}
			}

			if	($render_shortcodes && $this->options['flg-do-shortcode'] && ($this->options['auto-atag'] || $this->options['auto-url'] ) ) {
				$content	=	do_shortcode($content );
			}
			return	$content;
		}
	}

	// ショートコード処理
	public	function	shortcode($atts, $content = null, $shortcode = null ) {

		// 実行時間
		// if	($this->options['debug-mode'] ) {
		// 	if	(function_exists('hrtime' ) ) {
		// 		$start_time		=	hrtime(true ) / 1000000000;
		// 	} else {
		// 		$start_time		=	microtime(true );
		// 	}
		// }

		// URLパラメータ
		switch	(true) {
		case	(!empty($atts['url'] ) ) :
			$url	=	$atts['url'];
			break;
		case	(!empty($atts['href'] ) ) :				// Aタグのようにhrefパラメータも有効にする
			$url	=	$atts['href'];
			break;
		case	(!empty($atts['uri'] ) ) :				// 密かに記述ミス対応（uriやurIでもurlとして判定する）
			$url	=	$atts['uri'];
			break;
		case	(!empty($atts['ur1'] ) ) :				// 密かに記述ミス対応（ur1でもurlとして判定する）
			$url	=	$atts['ur1'];
			break;
//		case	(!empty($atts[0] ) ) :					// 謎の記述ミスに対応
//			$url	=	$atts[0];
//			break;
//		case	(!empty($atts[1] ) ) :					// 謎の記述ミスに対応
//			$url	=	$atts[1];
//			break;
		default:
			$url	=	'';
			break;
		}

		// 最初にあるURLっぽいのを持ってくる
		if	(preg_match('/(https?:\/\/[^\s<>]+)/sui', $url, $m ) ) {
			$url	=	$m[1];
		}

		// 指定されたurlパラメータ（エラー表示用）
		$url_org	=	$url;

		// 相対URLを絶対URLに変換（ショートコードのURLで相対パス表記の場合、内部リンクと見なす）
		if	($url && $this->options['flg-relative-url'] && !mb_strpos($url, '://' ) ) {
			$url	=	$this->pz_RelToURL(esc_url(home_url() ), $url );
		}

		// URLのサニタイズ＆エンティティ化
		if	($url ) {
			$url	=	$this->pz_EncodeURL($url ,true );
		}

		// URLエラー
		if	(!$url ) {
			if	(!$this->options['error-mode'] ) {
				$post_id								=	get_the_ID();
				if	($post_id ) {
					$this->options['error-mode']		=	true;
					$this->options['error-postid']		=	$post_id;
					$this->options['error-url']			=	get_permalink();
					$this->options['error-time']		=	$this->now;
					// オプション更新
					$result	=	$this->pz_SaveOptions();
				}
			}
			$error_content = '<div style="font-size:18px;font-weight:bold;">'.esc_html__('The URL specification is incorrect.', 'pz-linkcard').'</div>';
			if (is_user_logged_in() && current_user_can('manage_options')) {
				$error_content .= '<div style="font-size:12px;">'.esc_html__('The specified URL is incorrect. Please correct it.', 'pz-linkcard').'</div>';
				$display_url = rawurldecode(html_entity_decode($url_org, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
				$error_content .= '<div style="font-size:12px;overflow-wrap:anywhere;">URL='.esc_html($display_url).'</div>';
				$parameter_names = array();
				foreach ((array) $atts as $name => $value) {
					if (is_string($name) && !in_array(strtolower($name), array('url', 'href', 'uri', 'ur1'), true)) {
						$parameter_names[] = strtoupper($name);
					}
				}
				if ($parameter_names) {
					$error_content .= '<div style="font-size:12px;">'.sprintf(/* translators: Comma-separated parameter names. */ esc_html__('* %s are specified.', 'pz-linkcard'), esc_html(implode(', ', $parameter_names))).'</div>';
				}
			}
			$error_border_color = $this->options['unlink-border-color'] ?? null;
			$error_border_style = $error_border_color !== null ? ' style="border-color:'.esc_attr($error_border_color).' !important;"' : '';
			$error_quickmenu = '';
			if (!empty($this->options['flg-quickmenu']) && is_user_logged_in() && current_user_can('manage_options')) {
				$error_quickmenu = '<span class="pz-lkc-quickmenu-indicator dashicons dashicons-ellipsis" aria-hidden="true"></span>';
			}
			$tag = '<div class="linkcard" data-pz-lkc-url-error="1"><a id="lkc-error" class="lkc-error" style="display:block;scroll-margin-top:33vh;"></a><div class="lkc-internal-wrap"'.$error_border_style.'><div class="lkc-card"><div class="lkc-content" style="height:auto !important;min-height:0 !important;">'.$error_content.'</div><div class="clear"></div></div></div>'.$error_quickmenu.'</div>';
			return			PHP_EOL.$tag.PHP_EOL;
		}

		// URLパラメータに編集後のURLを返す
		$atts['url']		=	$url;

		// titleパラメータが無かったらNULLにする
		if	(!isset($atts['title'] ) ) {
			$atts['title']	=	null;
		}

		// excerptパラメータが無かったらNULLにする
		if	(!isset($atts['excerpt'] ) ) {
			if			(isset($atts['content'] ) ) {
				$atts['excerpt']	=	$atts['content'];
			} elseif	(isset($atts['contents'] ) ) {
				$atts['excerpt']	=	$atts['contents'];
			} elseif	(isset($atts['description'] ) ) {
				$atts['excerpt']	=	$atts['description'];
			} else {
				$atts['excerpt']	=	null;
			}
		}

		// 囲まれ文字（ショートコード1のみ有効）
		if	($shortcode == $this->options['code1'] ) {
			switch	($this->options['use-inline'] ) {
			case	1:
				$atts['excerpt']	=	isset($content ) ? $content : null;
				break;
			case	2:
				$atts['title']		=	isset($content ) ? $content : null;
				break;
			}
		}

		// 記事内容取得
		$tag	=	$this->pz_GetLinkCard($atts );

		// 実行時間
		// if	($this->options['debug-mode'] ) {
		// 	if	(function_exists('hrtime' ) ) {
		// 		$end_time		=	hrtime(true ) / 1000000000;
		// 	} else {
		// 		$end_time		=	microtime(true );
		// 	}
		// 	$elapsed_time	=	$end_time - $start_time;
		// 	$format_time	=	number_format($elapsed_time, 8, '.', ',' );

		// 	echo	'<pre class="pz-monospace">URL="'.$url.'" Elapsed time: '.$format_time.' sec.</pre>';
		// }
		return	$tag;
	}

	// キャッシュやリンク先からリンクカードの表示データを作成
	private function pz_GetLinkCard($atts ) {
		if (empty($this->options['admin-mode']) || !is_user_logged_in()) {
			return $this->pz_BuildLinkCard($atts);
		}
		$started = function_exists('hrtime') ? hrtime(true) / 1000000000 : microtime(true);

		$html = $this->pz_BuildLinkCard($atts);

		$finished = function_exists('hrtime') ? hrtime(true) / 1000000000 : microtime(true);
		if (!$html) return $html;
		$elapsed = sprintf(/* translators: Elapsed time in seconds, possibly wrapped in HTML. */ esc_html__('%s sec.', 'pz-linkcard'), '<span class="pz-monospace">'.esc_html(number_format($finished - $started, 4, '.', '')).'</span>');
		$timer = '<span class="pz-linkcard-elapsed" style="position:absolute;left:100%;top:50%;transform:translateY(-50%);margin-left:8px;white-space:nowrap;font-size:12px;line-height:normal;">'.$elapsed.'</span>';
		return preg_replace_callback('/<div class="lkc-(?:external|internal)-wrap\b[^"]*"[^>]*>/', static function($match) use ($timer) {
			return $match[0].$timer;
		}, $html, 1);
	}

	private function pz_BuildLinkCard($atts) {
		$previous_ids = $this->internal_post_ids;
		$this->internal_post_ids = array();
		try {
			return $this->pz_BuildLinkCardContent($atts);
		} finally {
			$this->internal_post_ids = $previous_ids;
		}
	}

	private function pz_BuildLinkCardContent($atts) {
		$url = $atts['url'] ?? null;
		if (!$url ) {
			return null;
		}
$url_info = $this->Pz_GetURLInfo($url );
		if (isset($atts['preview-data'] ) && is_array($atts['preview-data'] ) ) {
			return $this->pz_GetHTML($atts, $url_info );
		}

		$data = $this->pz_GetCache(array('url' => $url ) );
		$data = is_array($data ) && !empty($data['url'] ) ? $data : array('url' => $url );
		$internal_error = !empty($url_info['is_internal']) ? $this->pz_GetInternalCardErrorStatus($url, $data) : 0;
		if ($internal_error) {
			$error_title = __('The requested page could not be found.', 'pz-linkcard');
			$restricted_fields = array(
				'title' => $error_title, 'excerpt' => '', 'thumbnail' => '', 'favicon' => get_site_icon_url(16),
				'url_redir' => null, 'site_name' => get_bloginfo('name'), 'charset' => 'UTF-8',
				'post_date' => 0, 'post_modified' => 0, 'no_failure' => 0,
				'update_result' => $internal_error, 'alive_result' => $internal_error,
				'regist_title' => $error_title, 'regist_excerpt' => '', 'regist_charset' => 'UTF-8', 'regist_result' => $internal_error,
			);
			$needs_save = empty($data['id']);
			foreach ($restricted_fields as $key => $value) {
				if (!array_key_exists($key, $data) || $data[$key] != $value) $needs_save = true;
			}
			$data = array_merge($data, $restricted_fields);
			$data['post_id'] = $this->pz_ResolveInternalPostID($url) ?: intval($data['post_id'] ?? 0);
			if ($needs_save) {
				$data['regist_time'] = !empty($data['regist_time']) ? $data['regist_time'] : current_time('timestamp', false);
				$data['update_time'] = $this->now;
				$data['alive_time'] = $this->now;
				$saved = $this->pz_SetCache($data);
				if (is_array($saved)) $data = $saved;
			}
			$data = $this->pz_RecordUsedPost($data);
			$atts['pz-card-data'] = $data;
			$html = $this->pz_GetHTML($atts, $url_info);
			return $html;
		}
		$data_id = !empty($data['id'] ) ? intval($data['id'] ) : 0;
		$force = isset($atts['force'] ) && $atts['force'] == true && current_user_can('manage_options');

		if (!empty($url_info['is_internal'] ) ) {
			$linked_post_id = $this->pz_ResolveInternalPostID($url) ?: intval($data['post_id'] ?? 0);
			$linked_post = $linked_post_id ? get_post($linked_post_id) : null;
			if ($linked_post && !empty($linked_post->post_password)) {
				// Read unlocked content for this visitor without saving it in the shared card cache.
				$atts['pz-card-data'] = $this->pz_GetPost($data);
				return $this->pz_GetHTML($atts, $url_info);
			}
			if ($this->options['in-get-from'] == 2 ) {
				if (!$data_id || $force ) {
					$data = $this->pz_GetPost($data );
					$saved = $this->pz_SetCache($data );
					if (is_array($saved ) ) {
						$data = $saved;
					}
				}
			} else {
				$data = $this->pz_GetPost($data );
				if (!$data_id ) {
					$saved = $this->pz_SetCache($data );
					if (is_array($saved ) ) {
						$data = $saved;
					}
				}
			}
		} elseif (!empty($url_info['is_external'] ) ) {
			$fetch_on_display = ($this->options['get-timing'] ?? 'background') === 'display';
			$unregistered = !$data_id || $this->pz_IsCardRetrievalPending($data);
			if (!$data_id && !$force && !$fetch_on_display ) {
				$data = $this->pz_SetCache(array(
					'url'				=>	$url,
					'title'				=>	'',
					'charset'			=>	null,
					'regist_title'		=>	null,
					'regist_excerpt'	=>	null,
					'regist_charset'	=>	null,
					'regist_result'		=>	null,
					'regist_time'		=>	null,
				) );
				$data = is_array($data ) ? $data : array('url' => $url );
				$data_id = !empty($data['id'] ) ? intval($data['id'] ) : 0;
			}

			if ($force || ($fetch_on_display && $unregistered) || ($this->options['debug-mode'] == true && $this->options['debug-nocache'] == true ) ) {
				$refreshed = $this->pz_RefreshExternalCard($data);
				if (is_array($refreshed)) $data = $refreshed;
			} elseif ($this->pz_IsCardRetrievalPending($data) ) {
				$atts['title'] = __('Retrieving...', 'pz-linkcard' );
				$atts['pz-pending'] = true;
				if (!wp_next_scheduled(self::CRON_GET ) ) {
					wp_schedule_single_event(time() + 3, self::CRON_GET );
				}
			}
		} else {
		}

		$data = $this->pz_RecordUsedPost($data);
		$atts['pz-card-data'] = $data;
		$html = $this->pz_GetHTML($atts, $url_info );
		return $html;
	}

// URLのエンコード（DB格納用のURL作成）
	private	function	pz_GetClickToken($card_id, $post_id ) {
		$payload	= absint($card_id ).'|'.absint($post_id );
		return	hash_hmac('sha256', $payload, wp_salt('auth') );
	}

	private function pz_GetAjaxCardToken($card_id, $source_post_id, $expires) {
		$payload = 'pz-lkc-ajax-card|'.absint($card_id).'|'.absint($source_post_id).'|'.absint($expires);
		return hash_hmac('sha256', $payload, wp_salt('nonce'));
	}

	private	function	pz_EncodeURL($url = null, $sanitize = false ) {

		// URLのサニタイズ
		if	($sanitize ) {
			$url	=	$this->pz_SanitizeURL($url );
		}

		// URL指定なし
		if	(!$url ) {
			return	null;
		}

		// 日本語がある
		if	(!preg_match("/^[\x20-\x7E]+$/", $url ) ) {
			// 国際ドメイン対応（日本語ドメイン対応）
			$url_info			=	$this->pz_GetURLInfo($url );
			if	(function_exists('idn_to_utf8' ) && !preg_match("/^[\x20-\x7E]+$/", $url_info['domain'] ) ) {
				$domain_before	=	(isset($url_info['scheme'] ) ? $url_info['scheme'] : null).'://'.(isset($url_info['domain'] ) ? $url_info['domain'] : null);
				$domain_after	=	(isset($url_info['scheme'] ) ? $url_info['scheme'] : null).'://'.(isset($url_info['domain'] ) ? idn_to_ascii($url_info['domain'], 0, INTL_IDNA_VARIANT_UTS46 ) : null);
				$url			=	$domain_after.mb_substr($url, mb_strlen($domain_before ) );		// URLのスキーム＋ドメイン部分だけ入れ替え
			}

			// 日本語がある
			if	(!preg_match("/^[\x20-\x7E]+$/", $url ) ) {
				$url	=	$this->pz_EncodeURI($url );			// エンティティ化
			}
		}

		// エンコードしたURLを返却
		return		$url;
	}

	// Keep existing percent escapes in image paths and nested query URLs.
	private function pz_EncodeImageURL($url = null ) {
		if (!is_string($url ) ) {
			return null;
		}
		$url = html_entity_decode(trim($url ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$url = esc_url_raw($url, array('http', 'https' ) );
		if (!$url || !preg_match('~^https?://~i', $url ) ) {
			return null;
		}
		return $this->pz_EncodeURL($url, false );
	}

	// URLのデコード（表示用URL作成）
	private	function	pz_DecodeURL($url = null, $sanitize = false ) {

		// URLのサニタイズ
		if	($sanitize ) {
			$url	=	$this->pz_SanitizeURL($url );
		}

		// URL指定なし
		if	(!$url ) {
			return	null;
		}

		// 国際ドメイン対応（日本語ドメイン対応）
		$url_info			=	$this->pz_GetURLInfo($url );
		if	(function_exists('idn_to_utf8' ) && substr($url_info['domain'], 0, 4 ) == 'xn--' ) {
			$domain_before	=	(isset($url_info['scheme'] ) ? $url_info['scheme'] : null).'://'.(isset($url_info['domain'] ) ? $url_info['domain'] : null);
			$domain_after	=	(isset($url_info['scheme'] ) ? $url_info['scheme'] : null).'://'.(isset($url_info['domain'] ) ? ((function_exists('idn_to_utf8' ) && defined('INTL_IDNA_VARIANT_UTS46' ) ) ? idn_to_utf8($url_info['domain'], 0, INTL_IDNA_VARIANT_UTS46 ) : $url_info['domain']) : null);
			$url			=	$domain_after.mb_substr($url, mb_strlen($domain_before ) );		// URLのスキーム＋ドメイン部分だけ入れ替え
		}

		// エンティティ文字のデコード
		do {
			$url			=	rawurldecode($url );
		} while (mb_strpos($url, '%25' ) !== false );	// %25 = % が残っていたら、再度デコード

		// 半角空白があったらエンティティ化（エンコード）
		$url				=	str_replace(' ', '%20', $url );
		$url				=	str_replace("'", '%27', $url );

		// HTMLタグをエスケープ
		$url				=	htmlspecialchars($url );

		// デコードしたURLを返却
		return		$url;
	}

	// URLのサニタイズ
	private	function	pz_SanitizeURL($url = null ) {

		// URL指定なし
		if	(!$url ) {
			return	null;
		}

		// Aタグがあったら最初にあるAタグのhrefを持ってくる
		//if	(preg_match('/<a .*href\s*=\s*[\'"]?([^ \'"<>$]+)/sui', $url, $m ) ) {
		//	$url	=	$m[1];
		//}

		// 前後のクォート文字を除去する
		$url	=	preg_replace('/^[\'"‘’“”″]+|[\'"‘’“”″]+$/', '', $url );
		for	($i = 0; $i < 5; $i++ ) {
			$url_decoded	=	html_entity_decode($url, ENT_QUOTES, get_bloginfo('charset' ) ?: 'UTF-8' );
			if	($url_decoded === $url ) {
				break;
			}
			$url	=	$url_decoded;
		}
		$url	=	str_replace(' ', '+', $url );

		// 最初にあるURLっぽいのを持ってくる
		if	(preg_match('/(https?:\/\/[^\s<>]+)/sui', $url, $m ) ) {
			$url	=	$m[1];
		}

		// エスケープ
		$url	=	str_replace(array(' ', "'" ), array('+', '%27' ), $url );
		$url	=	esc_url($url );

		// 最後のスラッシュの除去
		switch	($this->options['trail-slash'] ) {
		case	1:							// URLがドメイン名だけの場合、最後のスラッシュを除外する
			$url_info			=	$this->pz_GetURLInfo($url );
			if	(!isset($url_info['path'] ) || $url_info['path'] == '/' ) {
				$url	=	rtrim($url, '/' );
			}
			break;
		case	2:							// 常に最後のスラッシュを除外する
			$url	=	rtrim($url, '/' );
			break;
		}

		// エンティティ文字がある
		if	(mb_strpos($url, '%' ) !== false) {
			$url	=	$this->pz_DecodeURL($url ,false );
		}

		// 日本語がある
		if	(!preg_match('/^[\x20-\x7E]+$/', $url ) ) {
			$url		=	$this->pz_EncodeURL($url, false);
		}

		// サニタイズしたURLを返却する（エンティティ化済）
		return	$url;
	}

	// 相対パスをURLにする
	private function pz_RelToURL($base_url = null, $rel_path = null) {
		if (!$base_url || $rel_path === null) {
			return $rel_path;
		}

		// Preserve empty query/fragment components and the original base path.
		$parse = static function($url) {
			preg_match('~\A(?:([^:/?#]+):)?(?://([^/?#]*))?([^?#]*)(?:\?([^#]*))?(?:#(.*))?\z~s', $url, $parts, PREG_UNMATCHED_AS_NULL);
			return array(
				'scheme' => $parts[1], 'authority' => $parts[2],
				'path' => $parts[3], 'query' => $parts[4], 'fragment' => $parts[5],
			);
		};
		// RFC 3986 section 5.2.4: remove dot segments without collapsing slashes.
		$remove_dot_segments = static function($path) {
			$output = '';
			while ($path !== '') {
				if (strpos($path, '../') === 0) {
					$path = substr($path, 3);
				} elseif (strpos($path, './') === 0) {
					$path = substr($path, 2);
				} elseif (strpos($path, '/./') === 0 || $path === '/.') {
					$path = '/'.substr($path, 3);
				} elseif (strpos($path, '/../') === 0 || $path === '/..') {
					$path = '/'.substr($path, 4);
					$output = preg_replace('~/[^/]*$~', '', $output);
				} elseif ($path === '.' || $path === '..') {
					$path = '';
				} else {
					$next = strpos($path, '/', $path[0] === '/' ? 1 : 0);
					if ($next === false) {
						$output .= $path;
						$path = '';
					} else {
						$output .= substr($path, 0, $next);
						$path = substr($path, $next);
					}
				}
			}
			return $output;
		};
		$base = $parse((string) $base_url);
		$target = $parse((string) $rel_path);
		if ($target['scheme'] !== null) {
			$target['path'] = $remove_dot_segments($target['path']);
		} else {
			$target['scheme'] = $base['scheme'];
			if ($target['authority'] !== null) {
				$target['path'] = $remove_dot_segments($target['path']);
			} else {
				$target['authority'] = $base['authority'];
				if ($target['path'] === '') {
					$target['path'] = $base['path'];
					if ($target['query'] === null) {
						$target['query'] = $base['query'];
					}
				} else {
					if ($target['path'][0] !== '/') {
						$last_slash = strrpos($base['path'], '/');
						$directory = $base['authority'] !== null && $base['path'] === ''
							? '/' : ($last_slash === false ? '' : substr($base['path'], 0, $last_slash + 1));
						$target['path'] = $directory.$target['path'];
					}
					$target['path'] = $remove_dot_segments($target['path']);
				}
			}
		}
		return ($target['scheme'] !== null ? $target['scheme'].':' : '')
			.($target['authority'] !== null ? '//'.$target['authority'] : '')
			.$target['path']
			.($target['query'] !== null ? '?'.$target['query'] : '')
			.($target['fragment'] !== null ? '#'.$target['fragment'] : '');
	}

	// 日本語URLをHTMLエンコードする
	private	function	pz_EncodeURI($url ) {

		$pattern	=
			array(
				// UnEscaped
				'%2D'=>'-', '%5F'=>'_', '%2E'=>'.', '%21'=>'!', '%25'=>'%', '%7E'=>'~', '%2A'=>'*', '%28'=>'(', '%29'=>')',
				// Reserved
				'%3B'=>';', '%2C'=>',', '%2F'=>'/', '%3F'=>'?', '%3A'=>':', '%40'=>'@', '%26'=>'&', '%3D'=>'=', '%2B'=>'+', '%24'=>'$',
				// Score
				'%23'=>'#'
			);
		$url		=	rawurlencode($url );
		$url		=	strtr($url, $pattern);
		return		$url;
	}

	// ソーシャルカウント取得
	private	function	pz_RenewSNSCount($data, $force = false ) {

		if	(!isset($data ) || !is_array($data ) ) {
			return	null;
		}

		$data	=	$this->pz_GetCache($data );
		if	(!isset($data ) || !is_array($data ) ) {
			return	null;
		}

		// ソーシャルカウント
		$sns_renew	= $force;
		$update_cnt	= false;
		$sns_counts_before = array();
		foreach (array('sns_twitter', 'sns_facebook', 'sns_hatena', 'sns_qiita_likes', 'sns_qiita_stock') as $sns_key) {
			$sns_counts_before[$sns_key] = $data[$sns_key] ?? null;
		}
		$hatena_response_count	= null;
		$qiita_response_count = null;

		// タイムオーバー
		$opt	=	array('timeout' => 30 );

		// 保存期間満了でソーシャルカウントをリセット
		$update_succeeded	= isset($data['update_result'] ) && (intval($data['update_result'] ) === 0 || (intval($data['update_result'] ) >= 200 && intval($data['update_result'] ) < 400 ) );
		if	($this->now > $data['sns_nexttime'] && $update_succeeded ) {
			$sns_renew		=	true;
		}

		// エンコードURL
		$url_raw	=	rawurlencode($data['url'] );

		// Twitter Digitminimiのcount.jsoonを使用
		//if	(isset($this->options['sns-tw'] ) && !is_null($this->options['sns-tw'] ) ) {
		//	$count_before	=	$data['sns_twitter'] ?? null;
		//	if	($sns_renew || is_null($count_before ) ) {
		//		$result	=	wp_safe_remote_get('https://jsoon.digitiminimi.com/twitter/count.json?url=' .$url_raw, $opt );
		//		if	(isset($result ) && !is_wp_error($result ) && $result['response']['code'] == 200 ) {
		//			$json 	=	json_decode($result['body'] );
		//			$count	=	intval($json->count );
		//			if	(is_null($count_before ) || $count > $count_before ) {
		//				$data['sns_twitter']	=	$count;
		//				$update_cnt	=	true;
		//			}
		//		}
		//	}
		//}

		// facebook
		//if	(isset($this->options['sns-fb'] ) && !is_null($this->options['sns-fb'] ) ) {
		//	$count_before	=	$data['sns_facebook'] ?? null;
		//	if	($sns_renew || is_null($count_before ) ) {
		//		$result	=	wp_safe_remote_get('https://graph.facebook.com?fields=og_object{engagement}&id=' .$url_raw, $opt );
		//		if	(isset($result ) && !is_wp_error($result ) && $result['response']['code'] == 200 ) {
		//			$json 	=	json_decode($result['body'] );
		//			$count	=	intval($json->{'og_object'}->{'engagement'}->{'count'});
		//			if	(is_null($count_before ) || $count > $count_before ) {
		//				$data['sns_facebook']	=	$count;
		//				$update_cnt	=	true;
		//			}
		//		}
		//	}
		//}

		// はてなブックマーク
		if	(isset($this->options['sns-hb'] ) && !is_null($this->options['sns-hb'] ) ) {
			$count_before	=	$data['sns_hatena'] ?? null;
			if	($sns_renew || is_null($count_before ) ) {
				$result	=	wp_safe_remote_get('http://api.b.st-hatena.com/entry.count?url=' .$url_raw, $opt );
				if	(isset($result ) && !is_wp_error($result ) && $result['response']['code'] == 200 ) {
					$count_body = trim((string) $result['body']);
					// Hatena returns an empty body for URLs with no bookmarks.
					if ($count_body === '') $count_body = '0';
					if (ctype_digit($count_body)) {
						$count = intval($count_body);
						$hatena_response_count = $count;
						$data['sns_hatena'] = $count;
						$update_cnt = $update_cnt || $count > intval($count_before);
					}
				}
			}
		}

		// Qiita likes and stocks (public article URLs only).
		$qiita_url = wp_parse_url($data['url'] );
		if (!empty($this->options['sns-qiita'] ) && strtolower($qiita_url['host'] ?? '') === 'qiita.com'
			&& preg_match('~^/[^/]+/items/([0-9a-f]{20})/?$~i', $qiita_url['path'] ?? '', $qiita_match ) ) {
			$count_before = $data['sns_qiita_likes'] ?? null;
			$stock_before = $data['sns_qiita_stock'] ?? null;
			if ($sns_renew || is_null($count_before ) || is_null($stock_before) ) {
				$result = wp_safe_remote_get('https://qiita.com/api/v2/items/'.strtolower($qiita_match[1] ), $opt );
				if (!is_wp_error($result ) && wp_remote_retrieve_response_code($result ) === 200 ) {
					$json = json_decode(wp_remote_retrieve_body($result ), true );
					if (isset($json['likes_count'] ) && is_int($json['likes_count'] ) && $json['likes_count'] >= 0 ) {
						$qiita_response_count = $json['likes_count'];
						$data['sns_qiita_likes'] = $qiita_response_count;
						$update_cnt = $update_cnt || $qiita_response_count > intval($count_before );
					}
					if (isset($json['stocks_count']) && is_int($json['stocks_count']) && $json['stocks_count'] >= 0) {
						$data['sns_qiita_stock'] = $json['stocks_count'];
					}
				}
			}
		}

		// 取得済みのSNSカウントが変化した場合は24時間後、それ以外は登録日からの経過日で決める。
		$sns_count_changed = false;
		foreach ($sns_counts_before as $sns_key => $count_before) {
			if ($count_before !== null && $count_before !== '' && isset($data[$sns_key])
				&& intval($count_before) !== intval($data[$sns_key])) {
				$sns_count_changed = true;
				break;
			}
		}
		$data['sns_time']			=	$this->now;
		$registration_time			=	intval($data['regist_time'] ?? 0);
		$registration_age			=	$registration_time > 0 ? max(0, $this->now - $registration_time) : 0;
		if ($sns_count_changed) {
			$data['sns_nexttime']	=	$this->now + DAY_IN_SECONDS;
		} elseif ($registration_age <= WEEK_IN_SECONDS) {
			$data['sns_nexttime']	=	$this->now + DAY_IN_SECONDS;
		} elseif ($registration_age <=	MONTH_IN_SECONDS) {
			$data['sns_nexttime']	=	$this->now + WEEK_IN_SECONDS;
		} else {
			$data['sns_nexttime']	=	$this->now + MONTH_IN_SECONDS;
		}
		// MINUTE_IN_SECONDS	= 60
		// HOUR_IN_SECONDS		= 60	*	MINUTE_IN_SECONDS	= 3600
		// DAY_IN_SECONDS		= 24	*	HOUR_IN_SECONDS		= 86400
		// WEEK_IN_SECONDS		= 7		*	DAY_IN_SECONDS		= 604800
		// YEAR_IN_SECONDS		= 365	*	DAY_IN_SECONDS

		// DBの宣言
		global	$wpdb;

		// DB更新
		$sns_fields = array(
			'sns_hatena' => $data['sns_hatena'],
			'sns_qiita_likes' => $data['sns_qiita_likes'],
			'sns_qiita_stock' => $data['sns_qiita_stock'] ?? null,
			'sns_time' => $data['sns_time'],
			'sns_nexttime' => $data['sns_nexttime'],
		);
		$sns_data_changed = false;
		foreach ($sns_counts_before as $sns_key => $count_before) {
			$count_after = $data[$sns_key] ?? null;
			if (($count_before === null) !== ($count_after === null)
				|| ($count_before !== null && $count_after !== null && intval($count_before) !== intval($count_after))) {
				$sns_data_changed = true;
				break;
			}
		}
		if ($sns_data_changed) {
			$data['update_time'] = current_time('timestamp', false);
			$sns_fields['update_result'] = $data['update_result'];
			$sns_fields['update_time'] = $data['update_time'];
		}
		$result = $wpdb->update(
			$this->db_card,
			$sns_fields,
			array('id' => intval($data['id'])),
			array_fill(0, count($sns_fields), '%d'),
			array('%d')
		);
		$this->request_cache			=	array();
		$data['sns_qiita_response']		=	$qiita_response_count;
		$data['sns_hatena_response']	=	$hatena_response_count;
		$data['sns_count_increased']	=	$update_cnt;

		return	$data;
	}

	// 内部リンク・記事情報取得
	private	function	pz_GetPost($data, $allow_non_public = false ) {

		return	require('lib/pz-linkcard-get-post.php' );
	}

	private	function	pz_IsPostPubliclyViewable($post ) {
		if	(!empty($post->post_password ) && post_password_required($post) ) {
			return	false;
		}
		if	(function_exists('is_post_publicly_viewable' ) ) {
			return	is_post_publicly_viewable($post );
		}
		$post_type		=	get_post_type_object($post->post_type ?? '' );
		$post_status	=	get_post_status_object($post->post_status ?? '' );
		return	$post_type && !empty($post_type->publicly_queryable ) && $post_status && !empty($post_status->public );
	}

	private function pz_ResolveInternalPostID($url) {
		// Share URL resolution only within one card build, never visibility decisions.
		if ($this->internal_post_ids !== null && array_key_exists($url, $this->internal_post_ids)) {
			return $this->internal_post_ids[$url];
		}
		$post_id = url_to_postid($url);
		if ($this->internal_post_ids !== null) {
			$this->internal_post_ids[$url] = $post_id;
		}
		return $post_id;
	}

	private function pz_GetInternalCardErrorStatus($url, $data = array()) {
		$post_id = $this->pz_ResolveInternalPostID($url) ?: intval($data['post_id'] ?? 0);
		if (!$post_id) return intval($data['update_result'] ?? 0) === 404 ? 404 : 0;
		$post = get_post($post_id);
		if (!$post || $post->post_status === 'trash') return 404;
		return $this->pz_IsPostPubliclyViewable($post) ? 0 : 403;
	}

	private	function	pz_IsInternalCardPubliclyViewable($url, $data = array() ) {
		$post_id	=	$this->pz_ResolveInternalPostID($url);
		if	(!$post_id && !empty($data['post_id'] ) ) {
			$post_id	=	absint($data['post_id'] );
		}
		if	(!$post_id ) {
			return	true;
		}
		$post	=	get_post($post_id );
		return	$post && $this->pz_IsPostPubliclyViewable($post );
	}

	// 外部リンク・記事情報取得
	private	function	pz_NormalizeCharsetName($charset ) {
		$charset	=	trim((string) $charset );
		if	($charset === '' ) {
			return	'';
		}
		$key	=	strtolower($charset );
		$key	=	preg_replace('/[^a-z0-9]+/', '', $key );
		$aliases	=	array(
			'utf8'			=>		'UTF-8',
			'utf'			=>		'UTF-8',
			'csutf8'		=>		'UTF-8',
			'utf-8'			=>		'UTF-8',
			'utf-16'		=>		'UTF-16',
			'usascii'		=>		'ASCII',
			'ascii'			=>		'ASCII',
			'ansix341968'	=>		'ASCII',
			'shiftjis'		=>		'Shift_JIS',
			'shiftjisx0213'	=>		'Shift_JIS',
			'sjis'			=>		'Shift_JIS',
			'csshiftjis'	=>		'Shift_JIS',
			'sjiswin'		=>		'Windows-31J',
			'windows31j'	=>		'Windows-31J',
			'windows932'	=>		'Windows-31J',
			'cp932'			=>		'Windows-31J',
			'mskanji'		=>		'Windows-31J',
			'eucjp'			=>		'EUC-JP',
			'eucjpwin'		=>		'EUC-JP',
			'eucjpms'		=>		'EUC-JP',
			'ujis'			=>		'EUC-JP',
			'xeucjp'		=>		'EUC-JP',
			'cseucpkdfmtjapanese'=>	'EUC-JP',
			'jis'			=>		'ISO-2022-JP',
			'iso2022jp'		=>		'ISO-2022-JP',
			'csiso2022jp'	=>		'ISO-2022-JP',
		);
		if	(isset($aliases[$key] ) ) {
			return	$aliases[$key];
		}
		if	(preg_match('/utf.*8/', $key ) ) {
			return	'UTF-8';
		}
		if	(preg_match('/(?:shift|sjis|932|mskanji)/', $key ) ) {
			return	'SJIS-win';
		}
		if	(preg_match('/euc.*jp|ujis/', $key ) ) {
			return	'eucJP-win';
		}
		if	(preg_match('/iso2022.*jp|jis/', $key ) ) {
			return	'JIS';
		}
		return	$charset;
	}

	// All external content refresh entry points share retrieval, persistence and image caching.
	private function pz_RefreshExternalCard($data) {
		$result = $this->pz_GetRemote($data);
		if (!is_array($result) || empty($result['url'])) return null;
		if (!$this->pz_IsCardRetrievalPending($data)) {
			foreach ($data as $key => $value) {
				if (strpos($key, 'regist_') === 0) $result[$key] = $value;
			}
		}
		$saved = $this->pz_SetCache($result);
		if (!is_array($saved) || empty($saved['url'])) return null;
		foreach (array('thumbnail' => 'ex-thumbnail', 'favicon' => 'ex-siteicon') as $field => $option) {
			if (!empty($saved[$field]) && in_array((string) ($this->options[$option] ?? ''), array('1', '13'), true)) {
				$this->pz_GetImage($saved[$field]);
			}
		}
		return $saved;
	}

	private	function	pz_GetRemote($data, $headers_only = false ) {

		return	require('lib/pz-linkcard-get-remote.php' );
	}

	// 内部サイト・外部サイトの判断
	private	function	pz_GetURLInfo($url ) {

		// URLの指定なし
		if	(!isset($url ) ) {
			return	null;
		}

		// Prefer a real local post over the URL-prefix check once rewrite rules are available.
		global $wp_rewrite;
		$resolved_post_id = is_object($wp_rewrite) ? (int) $this->pz_ResolveInternalPostID($url) : 0;
		$has_internal_post = $resolved_post_id > 0 && get_post($resolved_post_id) !== null;
		// 内部リンク判定
		$domain_url			=	$this->home_url;									// ドメインURL
		if	($has_internal_post || mb_substr($url, 0, mb_strlen($domain_url ) ) == $domain_url ) {
			$is_external	=	false;
			$is_internal	=	true;		// 内部リンク
			$url_m			=	wp_parse_url($domain_url );							// URLパース（ドメイン名などを抽出）
			$scheme			=	isset($url_m['scheme'] ) ? $url_m['scheme']	: null;	// スキーム
			$domain			=	mb_substr($domain_url, mb_strlen($scheme ) + 3 );	// ドメイン
		} else {
			$is_external	=	true;		// 外部リンク
			$is_internal	=	false;
			$url_m			=	wp_parse_url($url );									// URLパース（ドメイン名などを抽出）
			$scheme			=	isset($url_m['scheme'] )	? $url_m['scheme']				: null;		// スキーム
			$scheme_c		=	$scheme						? $scheme.':'					: null;
			$domain			=	isset($url_m['host'] )		? $url_m['host']				: null;		// ドメイン名
			$domain_url		=	isset($url_m['host'] )		? $scheme_c.'//'.$url_m['host']	: null;		// ドメインURL
		}

		// サブディレクトリ型マルチサイト対応（内部リンク判定の場合のみ）
		if	(!$has_internal_post && $is_internal && function_exists('is_multisite' ) && is_multisite() && function_exists('is_subdomain_install' ) && !is_subdomain_install() && function_exists('is_main_site' ) && is_main_site() ) {
			$blog_myid		=	get_current_blog_id();
			$blog_id		=	0;
			for ($i = 1; $i <= 1000; $i++ ) {
				$blog_url	=	get_site_url($i );
				if	(!$blog_url ) {
					break;
				}
				if	($i <> $blog_myid ) {
					if (mb_substr($url, 0, mb_strlen($blog_url ) ) == $blog_url ) {
						$domain_url		=	$blog_url;
						$domain			=	preg_replace('/.*\/\/(.*)/', '$1', $blog_url );
						$is_external	=	true;		// 外部リンク
						$is_internal	=	false;
						break;
					}
				}
			}
		}

		// 返り値
		$ret_arr['is_external']	=	$is_external;					// 外部リンク
		$ret_arr['is_internal']	=	$is_internal;					// 内部リンク
		$ret_arr['scheme']		=	$scheme;						// スキーム
		$ret_arr['domain']		=	$domain;						// ドメイン
		$ret_arr['domain_url']	=	$domain_url;					// ドメインURL
		$ret_arr['port']		=	$url_m['port']		??	null;	// ポート
		$ret_arr['user']		=	$url_m['user']		??	null;	// ユーザー名
		$ret_arr['pass']		=	$url_m['pass']		??	null;	// パスワード
		$ret_arr['path']		=	$url_m['path']		??	null;	// パス（ドメイン名以降）
		$ret_arr['query']		=	$url_m['query']		??	null;	// クエスチョンマーク ? 以降
		$ret_arr['fragment']	=	$url_m['fragment']	??	null;	// ハッシュマーク # 以降

		return		$ret_arr;
	}

	// 設定が有効なときだけローカルアドレスを判定
	private	function	pz_ShouldBlockLocalAddress($url, &$reason = null ) {
		$reason = null;
		return	!empty($this->options['flg-local-check'] ) && $this->pz_IsLocalAddress($url, $reason );
	}

	private	function	pz_GetUserAgentSelection($value = null, $legacy_flg_agent = null ) {
		if	($value === 'pzlkc' || $value === 'mysite' || $value === '' ) {
			return	$value;
		}
		if	($legacy_flg_agent !== null && !$legacy_flg_agent ) {
			return	'mysite';
		}
		return	'pzlkc';
	}

	private	function	pz_GetUserAgent($selection = null ) {
		global	$wp_version;

		if	($selection === null ) {
			$selection	=	$this->options['user-agent'] ?? 'pzlkc';
		}
		$selection	=	$this->pz_GetUserAgentSelection($selection );
		switch	($selection ) {
		case	'mysite':
			return	'Mozilla/5.0 (WordPress/'.$wp_version.';) '.home_url();
		case	'':
			return	sanitize_text_field((string) ($this->options['user-agent-text'] ?? ''));
		case	'pzlkc':
		default:
			return	'Mozilla/5.0 (WordPress/'.$wp_version.';) '.self::PLUGIN_NAME.'-Crawler/'.PZLKC_PLUGIN_VERSION;
		}
	}

	private	function	pz_RobotsPathMatches($pattern, $path ) {
		if	($pattern === '' ) {
			return	false;
		}
		$regex	=	preg_quote($pattern, '#');
		$regex	=	str_replace('\\*', '.*', $regex );
		if	(substr($regex, -2 ) === '\\$' ) {
			$regex	=	substr($regex, 0, -2 ).'$';
		} else {
			$regex	.=	'.*';
		}
		return	preg_match('#^'.$regex.'#', $path ) === 1;
	}

	private function pz_CheckedRemoteGet($url, $args) {
		$limit = max(0, intval($args['redirection'] ?? 0));
		$args['redirection'] = 0;
		$args['reject_unsafe_urls'] = true;
		$visited = array();
		for ($redirects = 0; ; $redirects++) {
			$url = preg_replace('/#.*$/s', '', $url);
			if (!preg_match('~\Ahttps?://~i', $url) || isset($visited[$url]) || $this->pz_ShouldBlockLocalAddress($url)) {
				return new WP_Error('pz_lkc_unsafe_redirect', 'Unsafe URL or redirect loop.');
			}
			$visited[$url] = true;
			$response = wp_safe_remote_get($url, $args);
			if (is_wp_error($response)) return $response;
			$code = intval(wp_remote_retrieve_response_code($response));
			if ($code < 300 || $code >= 400) {
				$response['pz_lkc_checked_urls'] = array_keys($visited);
				return $response;
			}
			$location = wp_remote_retrieve_header($response, 'location');
			if (is_array($location)) $location = end($location);
			if ($redirects >= $limit || !is_string($location) || trim($location) === '' || preg_match('/[\r\n]/', $location)) {
				return new WP_Error('pz_lkc_invalid_redirect', 'Invalid redirect or redirect limit exceeded.');
			}
			$url = $this->pz_RelToURL($url, trim($location));
		}
	}

	private	function	pz_GetRobotsTxt($url, $user_agent ) {
		$scheme	=	wp_parse_url($url, PHP_URL_SCHEME );
		$host	=	wp_parse_url($url, PHP_URL_HOST );
		$port	=	wp_parse_url($url, PHP_URL_PORT );
		if	(!$scheme || !$host ) {
			return	null;
		}

		$robots_url		=	$scheme.'://'.$host.($port ? ':'.intval($port ) : '' ).'/robots.txt';
		if ($this->pz_ShouldBlockLocalAddress($robots_url)) return null;
		$transient_key	=	'pz_lkc_robots_v2_'.md5($robots_url );
		$cached			=	get_transient($transient_key );
		if	(is_array($cached ) && array_key_exists('body', $cached ) ) {
			foreach (($cached['checked_urls'] ?? array($robots_url)) as $checked_url) {
				if ($this->pz_ShouldBlockLocalAddress($checked_url)) return null;
			}
			return	$cached['body'];
		}

		$response	=	$this->pz_CheckedRemoteGet($robots_url, array(
			'timeout'				=>	5,
			'redirection'			=>	3,
			'reject_unsafe_urls'	=>	true,
			'limit_response_size'	=>	1024 * 128,
			'user-agent'			=>	sanitize_text_field($user_agent ),
			'sslverify'				=>	$this->options['flg-sslverify'] ? true : false,
		) );
		if	(is_wp_error($response ) ) {
			set_transient($transient_key, array('body' => null ), HOUR_IN_SECONDS );
			return	null;
		}

		$code	=	wp_remote_retrieve_response_code($response );
		if	($code < 200 || $code >= 300 ) {
			set_transient($transient_key, array('body' => null ), HOUR_IN_SECONDS );
			return	null;
		}

		$body	=	wp_remote_retrieve_body($response );
		set_transient($transient_key, array('body' => $body, 'checked_urls' => $response['pz_lkc_checked_urls']), DAY_IN_SECONDS );
		return	$body;
	}

	private	function	pz_IsRobotsAllowed($url, $user_agent ) {
		$robots	=	$this->pz_GetRobotsTxt($url, $user_agent );
		if	($robots === null || $robots === '' ) {
			return	true;
		}

		$ua			=	strtolower($user_agent );
		$path		=	wp_parse_url($url, PHP_URL_PATH );
		$query		=	wp_parse_url($url, PHP_URL_QUERY );
		$path		=	($path ? $path : '/' ).($query ? '?'.$query : '' );
		$groups		=	array();
		$agents		=	array();
		$rules		=	array();
		$has_rule	=	false;

		$flush_group = function() use (&$groups, &$agents, &$rules, &$has_rule) {
			if	($agents ) {
				$groups[]	=	array(
					'agents'	=>	$agents,
					'rules'		=>	$rules,
				);
			}
			$agents		=	array();
			$rules		=	array();
			$has_rule	=	false;
		};

		foreach	(preg_split('/\r\n|\r|\n/', $robots ) as $line ) {
			$line	=	preg_replace('/^\xEF\xBB\xBF/', '', $line );
			$line	=	trim(preg_replace('/#.*/', '', $line ) );
			if	($line === '' ) {
				$flush_group();
				continue;
			}
			if	(strpos($line, ':' ) === false ) {
				continue;
			}
			list($field, $value ) = array_map('trim', explode(':', $line, 2 ) );
			$field	=	strtolower($field );
			if	($field === 'user-agent' ) {
				if	($has_rule ) {
					$flush_group();
				}
				$agents[]	=	strtolower($value );
				continue;
			}
			if	(($field === 'allow' || $field === 'disallow' ) && $agents ) {
				$has_rule	=	true;
				$rules[]	=	array(
					'type'	=>	$field,
					'path'	=>	$value,
				);
			}
		}
		$flush_group();

		$best_agent_length	=	-1;
		$matched_rules		=	array();
		foreach	($groups as $group ) {
			$group_agent_length	=	-1;
			foreach	($group['agents'] as $agent ) {
				if	($agent === '*' || ($agent !== '' && strpos($ua, $agent ) !== false ) ) {
					$group_agent_length	=	max($group_agent_length, $agent === '*' ? 0 : strlen($agent ) );
				}
			}
			if	($group_agent_length < 0 ) {
				continue;
			}
			if	($group_agent_length > $best_agent_length ) {
				$best_agent_length	=	$group_agent_length;
				$matched_rules		=	$group['rules'];
			} elseif ($group_agent_length === $best_agent_length ) {
				$matched_rules	=	array_merge($matched_rules, $group['rules'] );
			}
		}

		$best_rule	=	null;
		foreach	($matched_rules as $rule ) {
			if	($rule['type'] === 'disallow' && $rule['path'] === '' ) {
				continue;
			}
			if	(!$this->pz_RobotsPathMatches($rule['path'], $path ) ) {
				continue;
			}
			$length	=	strlen($rule['path'] );
			if	(!$best_rule || $length > $best_rule['length'] || ($length === $best_rule['length'] && $rule['type'] === 'allow' ) ) {
				$best_rule	=	array(
					'type'		=>	$rule['type'],
					'length'	=>	$length,
				);
			}
		}

		return	!$best_rule || $best_rule['type'] !== 'disallow';
	}

	// ローカルアドレスかどうかの判定
	private	function	pz_IsLocalAddress($url, &$reason = null ) {
		$reason = 'local_address';

		$parts	=	wp_parse_url($url );
		if	(!is_array($parts ) || empty($parts['host'] ) ) {
			return	true;
		}

		$scheme	=	isset($parts['scheme'] )	?	strtolower($parts['scheme'] )	:	'';
		if	(!in_array($scheme, array('http', 'https' ), true ) ) {
			return	true;
		}

		if	(!empty($parts['user'] ) || !empty($parts['pass'] ) ) {
			return	true;
		}

		$port	=	isset($parts['port'] ) ? intval($parts['port'] ) : null;
		if	(isset($port ) && !in_array($port, array(80, 443 ), true ) ) {
			return	true;
		}

		$host	=	strtolower(trim($parts['host'], "[] \t\n\r\0\x0B." ) );
		if	(!$host ) {
			return	true;
		}

		if	(in_array($host, array('localhost', 'localhost.localdomain' ), true ) || preg_match('/\.(local|localhost)$/i', $host ) ) {
			return	true;
		}

		$is_public_ip = function($ip ) {
			$packed_ip = @inet_pton($ip );
			if (is_string($packed_ip ) && strlen($packed_ip ) === 16 && substr($packed_ip, 0, 12 ) === str_repeat("\x00", 10 )."\xff\xff" ) {
				$ip = inet_ntop(substr($packed_ip, 12 ) );
			}
			if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
				return false;
			}
			// PHP's global-range flag still accepts multicast addresses.
			$packed_ip = @inet_pton($ip);
			return is_string($packed_ip) && (strlen($packed_ip) === 4
				? ord($packed_ip[0]) < 224
				: ord($packed_ip[0]) !== 255);
		};

		if	(filter_var($host, FILTER_VALIDATE_IP ) !== false ) {
			return	!$is_public_ip($host );
		}

		$ips	=	array();
		if	(function_exists('dns_get_record' ) ) {
			$records	=	@dns_get_record($host, DNS_A + DNS_AAAA );
			if	(is_array($records ) ) {
				foreach	($records as $record ) {
					if	(!empty($record['ip'] ) ) {
						$ips[]	=	$record['ip'];
					}
					if	(!empty($record['ipv6'] ) ) {
						$ips[]	=	$record['ipv6'];
					}
				}
			}
		}
		if	(function_exists('gethostbynamel' ) ) {
			$ipv4s	=	@gethostbynamel($host );
			if	(is_array($ipv4s ) ) {
				$ips	=	array_merge($ips, $ipv4s );
			}
		}

		$ips	=	array_values(array_unique(array_filter($ips ) ) );
		if	(empty($ips ) ) {
			$reason = 'dns_resolution_failed';
			return	true;
		}

		foreach	($ips as $ip ) {
			if	(!$is_public_ip($ip ) ) {
				return	true;
			}
		}

		$reason = null;
		return	false;
	}

	// TITLEとMETAタグを分解
	private	function	pz_GetMeta($html, $tags	=	null, $clear	=	false ) {

		if	($clear == true || !isset($tags ) ) {
			$tags	=	null;
			$tags	=	array('none' => 'none' );
		}

		// TITLEタグ
		if	(preg_match('~<title\b[^>]*>([^<]*)</title\s*>~i', $html, $m ) ) {
			$tags['title']	=	esc_html(trim($m[1] ) );
		}

		// metaタグ パース
		$match	=	null;
		preg_match_all('/<\s*meta\b[^>]*>/is', $html, $match );
		if	(isset($match ) && is_array($match ) && count($match ) == 1 && count($match[0] ) > 0 ) {
			$attr_value_pattern	=	'(?|"\s*([^"]*?)\s*"|\'\s*([^\']*?)\s*\'|([^"\'\s>]*))';
			foreach	($match[0] as $meta_tag ) {
				if	(preg_match('/\b(?:name|property)\s*=\s*'.$attr_value_pattern.'/is', $meta_tag, $match_name ) && preg_match('/\bcontent\s*=\s*'.$attr_value_pattern.'/is', $meta_tag, $match_content ) ) {
					$tags[strtolower($match_name[1] )]	=	$match_content[1];
				}
			}
		}

		// linkタグ パース
		$match	=	null;
		preg_match_all('/<\s*link\s(?=[^>]*?\brel\s*=\s*(?|"\s*([^"]*?)\s*"|\'\s*([^\']*?)\s*\'|([^"\'>]*?)(?=\s*\/?\s*>|\s\w+\s*=) ))[^>]*?\bhref\s*=\s*(?|"\s*([^"]*?)\s*"|\'\s*([^\']*?)\s*\'|([^"\'>]*?)(?=\s*\/?\s*>|\s\w+\s*=) )[^>]*>/is', $html, $match );
		if	(isset($match ) && is_array($match ) && count($match ) == 3 && count($match[1] ) > 0 ) {
			foreach($match[1] as &$m ) {
				$m	=	strtolower($m );
			}
			unset($m );
			$tags	+=	array_combine($match[1], $match[2] );
		}

		return	$tags;
	}

	// サムネイル取得（外部リンクOGP画像取得）
	// Decode downloaded image bytes, including BMP/PNG payloads and ICO containers.
	private function pz_GetImageCanvas($body) {
		return require __DIR__.'/lib/pz-linkcard-get-image-canvas.php';
	}

	private	function	pz_GetImage($thumbnail_url, $force = false, $stamp = false, $cache_only = false ) {
		return require('lib/pz-linkcard-get-image.php' );
	}
	// 書式に関する設定を初期化する
	private	function	pz_InitializeFormatOptions() {

		$changed	=	false;
		foreach	(self::DEFAULTS as $key => $definition ) {
			if	(empty($definition['reset-format'] ) ) {
				continue;
			}
			if	(!array_key_exists($key, $this->options ) || $this->options[$key] != $definition['default'] ) {
				$changed	=	true;
			}
			$this->options[$key]	=	$definition['default'];
		}

		if	(!$changed ) {
			return	true;
		}
		return	$this->pz_SaveOptions();
	}

	// スタイルシート生成
	private	function	pz_SetStyle($filename = 'style', &$compressed_count = null ) {
		$compressed_count = 0;

		$result		=	0;
		require_once('lib/pz-linkcard-style.php' );
		return	$result;
	}

	// スタイルシート圧縮
	private	function	pz_CompressCSS($style ) {

		// 参考：https://shimotsuki.wwwxyz.jp/20200930-650
		$replaces	=	[];
		//$replaces['/@charset [^;]+;/' ] = '';
		$replaces['/([\s:]url\()[\"\']([^\"\']+)[\"\'](\)[\s;}])/' ] = '${1}${2}${3}';
		$replaces['/(\/\*(?=[!]).*?\*\/|\"(?:(?!(?<!\\\)\").)*\"|\'(?:(?!(?<!\\\)\').)*\')|\s+/' ] = '${1} ';
		$replaces['/(\/\*(?=[!]).*?\*\/|\"(?:(?!(?<!\\\)\").)*\"|\'(?:(?!(?<!\\\)\').)*\')|\/\*.*?\*\/|\s+([:])\s+|\s+([)])|([(:])\s+/s' ] = '${1}${2}${3}${4}';
		$replaces['/\s*(\/\*(?=[!]).*?\*\/|\"(?:(?!(?<!\\\)\").)*\"|\'(?:(?!(?<!\\\)\').)*\'|[ :]calc\([^;}]+\)[ ;}]|[!$&+,\/;<=>?@^_{|}~]|\A|\z)\s*/s' ] = '${1}';
		$style		=	preg_replace(array_keys($replaces ), array_values($replaces ), $style );
		do {
			$style	=	preg_replace('/(})[^{]*{}/', '$1', $style );		// 空の要素除去
		} while (preg_match('/;[^{]*{}/', $style ) );
		$style		=	trim($style );
		return		$style;
	}

	// デバッグ用の文字列表示
	private	function	pz_HTTPMessage($result ) {

		$http_message	=	array();
		require('lib/pz-linkcard-error-code.php' );
		if	(isset($http_message[$result] ) ) {
			return	$http_message[$result];
		}
		return		null;
	}

	// 日付・時刻の書式変換
	private	function	pz_Date($format, $value ) {

		if	(!$value ) {
			return	null;
		}
		$format	=	preg_replace('/<br\s*\/?>/', '\<\b\r\>', $format );
		$temp	=	gmdate($format, $value );
		$temp	=	preg_replace('/<br\s*\/?>/', PHP_EOL, $temp );
		$temp	=	esc_html($temp );
		$temp	=	str_replace(PHP_EOL, '<br>', $temp );
		return		$temp;
	}

	// プラグインを有効化
	public	function	hook_activate() {
		try {
			require_once('lib/pz-linkcard-activate.php' );
		} catch (\Throwable $error) {
			$diagnostic = sprintf(
				'Pz-LinkCard activation error: %s in %s on line %d',
				$error->getMessage(),
				$error->getFile(),
				$error->getLine()
			);
			if (function_exists('set_transient')) {
				set_transient('pz_lkc_activation_error', $diagnostic, HOUR_IN_SECONDS);
			}
			if (function_exists('deactivate_plugins')) {
				deactivate_plugins($this->plugin_basename, true);
			}
		}
	}

	// プラグインを無効化
	public	function	hook_deactivate() {

		wp_clear_scheduled_hook(self::CRON_ALIVE );		// WP-CRONスケジュール停止（リンク先存在チェック）
		wp_clear_scheduled_hook('pz_linkcard_alive_retry');
		wp_clear_scheduled_hook(self::CRON_CHECK );		// WP-CRONスケジュール停止（SNSカウント取得）
		wp_clear_scheduled_hook(self::CRON_CLICK_CLEANUP );	// WP-CRONスケジュール停止（クリックログ整理）
		wp_clear_scheduled_hook(self::CRON_GET );
	}

	// プラグインの初期化
	public	function	action_init() {

		// 管理画面用フィルター
		add_filter		('plugin_action_links_'.$this->plugin_basename,	array($this, 'filter_plugin_action_links' ),		10, 1 );		// プラグイン画面
		add_filter		('mce_external_plugins',						array($this, 'filter_mce_external_plugins' ),		$this->options['mce-priority'], 1 );	// ビジュアルエディタ用ボタン
		add_filter('mce_external_languages', [$this, 'filter_mce_external_languages']);
		add_filter		('mce_buttons',									array($this, 'filter_mce_buttons' ),				$this->options['mce-priority'], 1 );	// ビジュアルエディタ用ボタン

		// 管理画面用アクション（実行順）
		add_action		('admin_menu',									array($this, 'action_admin_menu' ) );						// 設定メニュー
		add_action		('admin_menu',									array($this, 'action_sort_pz_submenus' ), PHP_INT_MAX );	// [Pz] サブメニューの並べ替え
		add_action		('wp_dashboard_setup',							array($this, 'action_wp_dashboard_setup' ) );				// ダッシュボードウィジェット
		add_action		('admin_footer-index.php',						array($this, 'action_dashboard_widget_focus' ) );			// ダッシュボードウィジェットへ移動
		add_action		('admin_enqueue_scripts',						array($this, 'action_admin_enqueue_scripts' ) );			// 設定メニュー用スクリプト
		add_action		('admin_print_styles',							array($this, 'action_admin_print_styles' ) );				// スタイルシートの追加
		add_action		('admin_print_scripts',							array($this, 'action_admin_print_scripts' ) );				// スクリプトの追加
		add_action		('admin_notices',								array($this, 'action_admin_notices' ) );					// 注意書き
		add_action		('admin_print_footer_scripts',					array($this, 'action_admin_print_footer_scripts' ) );		// テキストエディタ用クイックタグ
	}

	// 管理画面のサブメニュー追加
	public	function	action_admin_menu() {

		if	((function_exists('is_plugin_active' ) && is_plugin_active('pz-linkcard3/pz-linkcard3.php' ) ) || (function_exists('is_plugin_active_for_network' ) && is_plugin_active_for_network('pz-linkcard3/pz-linkcard3.php' ) ) ) {
			$menu_manager	=	__('[Pz] LinkCard2 Manager',	'pz-linkcard' );
			$menu_settings	=	__('[Pz] LinkCard2 Settings',	'pz-linkcard' );
		} else {
			$menu_manager	=	__('[Pz] LinkCard Manager',		'pz-linkcard' );
			$menu_settings	=	__('[Pz] LinkCard Settings',	'pz-linkcard' );
		}
		$sns_period		=	$this->pz_GetRequestOption('sns-period', $this->options['sns-period'] );
		$flg_alive_count	=	$this->pz_GetRequestOption('flg-alive-count', $this->options['flg-alive-count'] );
		if	($sns_period && $flg_alive_count ) {
			global	$wpdb;
			$result		=	$wpdb->get_row($wpdb->prepare("SELECT COUNT(*) AS count FROM %i WHERE update_result IS NOT NULL AND update_result <> 0 AND (update_result < 200 OR update_result >= 400)", $this->db_card));
			if	(isset($result ) && isset($result->count ) ) {
				$menu_manager	.=	'&nbsp;<span class="update-plugins"><span class="update-count lkc-menu-count">'.$result->count.'</span></span>';
			}
		}
		add_management_page	(__('[Pz] LinkCard Manager', 'pz-linkcard' ),		$menu_manager,		'manage_options', 	'pz-linkcard-cacheman',	array($this, 'page_linkcards' ) );
		add_action('load-tools_page_pz-linkcard-cacheman', function () {
			if (!$this->is_cacheman_detail_request()) require __DIR__.'/lib/pz-linkcard-cacheman-screen.php';
		});


		add_options_page	(__('[Pz] LinkCard Settings', 'pz-linkcard' ),	$menu_settings,		'manage_options', 	self::SETTINGS_PAGE,	array($this, 'page_settings' ) );
	}

	// 設定・ツール内の [Pz] サブメニューを名前順に並べ替え
	public	function	action_sort_pz_submenus() {
		global	$submenu;

		foreach	(array('options-general.php', 'tools.php' ) as $parent_slug ) {
			if	(empty($submenu[$parent_slug] ) || !is_array($submenu[$parent_slug] ) ) {
				continue;
			}

			$pz_items		=	array();
			$other_items	=	array();
			$insert_at		=	null;
			foreach	($submenu[$parent_slug] as $item ) {
				$menu_name	=	isset($item[0] ) ? trim(wp_strip_all_tags(html_entity_decode((string) $item[0], ENT_QUOTES | ENT_HTML5, get_bloginfo('charset' ) ) ) ) : '';
				if	(strpos($menu_name, '[Pz]' ) !== 0 ) {
					$other_items[]	=	$item;
					continue;
				}
				if	($insert_at === null ) {
					$insert_at	=	count($other_items );
				}
				$pz_items[]	=	array(
					'name'	=>	$menu_name,
					'item'	=>	$item,
					'order'	=>	count($pz_items ),
				);
			}

			if	(count($pz_items ) < 2 ) {
				continue;
			}

			usort($pz_items, function($a, $b ) {
				$result	=	strnatcasecmp($a['name'], $b['name'] );
				return	$result !== 0 ? $result : $a['order'] <=> $b['order'];
			} );
			$sorted_pz_items	=	array_map(function($pz_item ) {
				return	$pz_item['item'];
			}, $pz_items );
			array_splice($other_items, $insert_at, 0, $sorted_pz_items );
			$submenu[$parent_slug]	=	$other_items;
		}
	}
	
	// 管理画面＞Pz カード管理
	private function is_cacheman_detail_request() {
		// This allowlist only selects an admin view; each mutating destination verifies its own nonce.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended
		$action = isset($_POST['action']) && is_string($_POST['action']) ? sanitize_key(wp_unslash($_POST['action']))
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			: (isset($_GET['action']) && is_string($_GET['action']) ? sanitize_key(wp_unslash($_GET['action'])) : '');
		return in_array($action, array('edit', 'update', 'cancel', 'click-log', 'show-import', 'show-export', 'exec-import'), true);
	}
	public function page_linkcards() {
		require __DIR__.'/lib/pz-linkcard-cacheman.php';
	}

	public	function	page_cacheman() {

		if	(!current_user_can('manage_options' ) ) {
			wp_die(esc_html__('Sorry, you are not allowed to access this page.', 'pz-linkcard' ) );
		}

		require_once('lib/pz-linkcard-cacheman.php' );
	}

	// 管理画面＞Pz カード設定
	public	function	page_settings() {

		if	(!current_user_can('manage_options' ) ) {
			wp_die(esc_html__('Sorry, you are not allowed to access this page.', 'pz-linkcard' ) );
		}

		require_once('lib/pz-linkcard-settings.php' );
	}

	// ファイルエクスポート
	private	function	pz_GetFilesystem() {
		global	$wp_filesystem;

		if	($wp_filesystem instanceof WP_Filesystem_Base ) {
			return	$wp_filesystem;
		}
		require_once ABSPATH.'wp-admin/includes/file.php';
		if	(!WP_Filesystem() ) {
			return	false;
		}
		return	$wp_filesystem;
	}

	function action_export_file() {

		if	(!current_user_can('manage_options' ) ) {
			wp_die(esc_html__('Sorry, you are not allowed to access this page.', 'pz-linkcard' ) );
		}

		require_once('lib/pz-linkcard-file-export.php' );
	}

	// 管理画面のスタイルシート、スクリプト設定
	public	function	action_admin_enqueue_scripts($hook ) {
		$this->enqueue_quicktags_button($hook);

		if	('index.php' === $hook && current_user_can('manage_options' ) ) {
			$widget_css_version = PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'css/admin_widget.css' );
			wp_enqueue_style('pz-linkcard-admin-widget-css', $this->plugin_dir_url.'css/admin_widget.css', array(), $widget_css_version );
		}

		$admin_css_version	=	PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'css/admin.css' );
		if	($this->is_editor_modal_screen($hook ) ) {
			wp_enqueue_style	('pz-linkcard-admin-css',	plugins_url('css/admin.css', __FILE__ ),			array(),			$admin_css_version );
			return;
		}

		if ($hook === 'settings_page_'.self::SETTINGS_PAGE || $hook === 'tools_page_pz-linkcard-cacheman') {
			wp_enqueue_script('pz-linkcard-screen-switch', $this->plugin_dir_url.'js/admin-screen-switch.js', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/admin-screen-switch.js'), true);
		}
		if ($hook === 'settings_page_'.self::SETTINGS_PAGE || ($hook === 'tools_page_pz-linkcard-cacheman' && !$this->is_cacheman_detail_request())) {
			wp_enqueue_style('pz-linkcard-screen-panels', $this->plugin_dir_url.'css/admin-screen-panels.css', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'css/admin-screen-panels.css'));
			wp_enqueue_script('pz-linkcard-screen-panels', $this->plugin_dir_url.'js/admin-screen-panels.js', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/admin-screen-panels.js'), false);
			wp_localize_script('pz-linkcard-screen-panels', 'pzLinkCardScreenPanels', array('close' => __('Close', 'pz-linkcard'), 'options' => __('Screen Options', 'pz-linkcard'), 'help' => __('Help', 'pz-linkcard')));
		}
		if ($hook === 'tools_page_pz-linkcard-cacheman') {
			wp_enqueue_style('pz-linkcard-lightbox', $this->plugin_dir_url.'css/lightbox.css', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'css/lightbox.css'));
			wp_enqueue_script('pz-linkcard-lightbox', $this->plugin_dir_url.'js/pz-linkcard-lightbox.js', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/pz-linkcard-lightbox.js'), true);
			wp_localize_script('pz-linkcard-lightbox', 'pzCardLightbox', array('close' => __('Close', 'pz-linkcard'), 'imageLabel' => __('Image', 'pz-linkcard')));
		}
		if ($hook === 'tools_page_pz-linkcard-cacheman' && !$this->is_cacheman_detail_request()) {
			wp_enqueue_style('pz-linkcard-cacheman-css', $this->plugin_dir_url.'css/cacheman.css', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'css/cacheman.css'));
			wp_enqueue_script('pz-linkcard-cacheman-scroll', $this->plugin_dir_url.'js/cacheman-scroll.js', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/cacheman-scroll.js'), false);
			wp_enqueue_script('pz-linkcard-cacheman-ui', $this->plugin_dir_url.'js/cacheman.js', array('jquery', 'common'), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/cacheman.js'), true);
			wp_localize_script('pz-linkcard-cacheman-ui', 'pzCardList', array('settingsUrl' => $this->settings_url, 'today' => current_time('Y-m-d'), 'pageChoices' => $this->pz_GetCachemanPerPageChoices(), 'ajaxUrl' => admin_url('admin-ajax.php'), 'pendingNonce' => wp_create_nonce('pz_lkc_cacheman_pending'), 'retrieving' => __('Retrieving...', 'pz-linkcard'), 'queueFailed' => __('Failed to queue article content retrieval.', 'pz-linkcard'), 'emptyMessage' => __('Nothing is selected.', 'pz-linkcard'), 'manyMessage' => __('11 or more items are selected. This may take some time. Do you want to proceed?', 'pz-linkcard'), 'selectedItem' => /* translators: Formatted count of the items or units named in this message. */ __('%s item selected', 'pz-linkcard'), 'selectedItems' => /* translators: Formatted count of the items or units named in this message. */ __('%s items selected', 'pz-linkcard')));
			return;
		}

		$allowed_hooks	=	array(
			'settings_page_'.self::SETTINGS_PAGE,
			'tools_page_'.self::CACHEMAN_PAGE,
		);
		if	(!in_array($hook, $allowed_hooks, true ) ) {
			return;
		}

		$numeric_options	=	array();
		foreach	(self::pz_GetOptionDefinitions() as $key => $definition ) {
			if	(($definition['type'] ?? '' ) === 'numeric' ) {
				$numeric_options[]	=	$key;
			}
		}
		$admin_js_version	=	PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/admin-settings.js' );
		wp_enqueue_script	('pz-linkcard-admin-js',		plugins_url('js/admin-settings.js', __FILE__ ),			array(),			$admin_js_version, true );
		wp_localize_script	('pz-linkcard-admin-js',		'pzLinkCardAdmin', array(
			'ajaxUrl'		=>	admin_url('admin-ajax.php' ),
			'settingsUrl'	=>	$this->settings_url,
			'cachemanUrl'	=>	$this->cacheman_url,
			'selectedItem'	=>	/* translators: Formatted count of the items or units named in this message. */ __('%s item selected', 'pz-linkcard' ),
			'selectedItems'	=>	/* translators: Formatted count of the items or units named in this message. */ __('%s items selected', 'pz-linkcard' ),
			'noticeNonce'	=>	wp_create_nonce('pz_lkc_clear_error_mode' ),
			'cachemanColumnsNonce'	=>	wp_create_nonce('pz_lkc_cacheman_columns' ),
			'findUsedPostsNonce'	=>	wp_create_nonce('pz_lkc_find_used_posts' ),
			'cachemanRetrieving' => __('Retrieving...', 'pz-linkcard'),
			'cachemanQueueFailed' => __('Failed to queue article content retrieval.', 'pz-linkcard'),
			'cachemanPendingNonce'	=>	wp_create_nonce('pz_lkc_cacheman_pending' ),
			'schedulePendingNonce' => wp_create_nonce('pz_lkc_schedule_pending'),
			'numericOptions'	=>	$numeric_options,
			'mediaTitle'	=>	__('Select Image', 'pz-linkcard' ),
			'mediaButton'	=>	__('Use this image', 'pz-linkcard' ),
			'discardChanges'	=>	__('Discard changes?', 'pz-linkcard' ),
			'previousHeading'	=>	__('Go to previous heading', 'pz-linkcard' ),
			'nextHeading'	=>	__('Go to next heading', 'pz-linkcard' ),
		) );
		wp_enqueue_style	('pz-linkcard-admin-css',	plugins_url('css/admin.css', __FILE__ ),			array(),			$admin_css_version );
		$preview_mode	=	$this->pz_GetRequestOption('preview-mode', $this->options['preview-mode'] ?? '' );
		$preview_enabled	=	$this->pz_GetRequestOption('flg-preview', $this->options['flg-preview'] ?? null );
		if	($hook === 'settings_page_'.self::SETTINGS_PAGE
			&& in_array($preview_mode, array('right', 'left'), true)
			&& !empty($preview_enabled ) ) {
			$preview_width	= $preview_mode === 'left' ? $this->pz_GetRequestOption('preview-left-docked-width', $this->options['preview-left-docked-width'] ?? 240) : $this->pz_GetRequestOption('preview-right-docked-width', $this->options['preview-right-docked-width'] ?? 240 );
			$preview_width	=	is_numeric($preview_width ) ? absint($preview_width ) : 240;
			$preview_width	=	max(180, $preview_width );
			wp_add_inline_style(
				'pz-linkcard-admin-css',
				':root{--pz-settings-preview-'.$preview_mode.'-docked-width:'.$preview_width.'px;}'
			);
		}

		if	($hook === 'tools_page_'.self::CACHEMAN_PAGE || $hook === 'settings_page_'.self::SETTINGS_PAGE ) {
			wp_enqueue_media();
		}
		if ($hook === 'tools_page_'.self::CACHEMAN_PAGE) {
			$layout_js_version = PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/admin-cacheman-layout.js');
			wp_enqueue_script('pz-linkcard-cacheman-layout', $this->plugin_dir_url.'js/admin-cacheman-layout.js', array('jquery-ui-sortable'), $layout_js_version, true);
		}
		if	($hook === 'settings_page_'.self::SETTINGS_PAGE ) {
			$admin_tabs_version	=	PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/admin-tabs.js' );
			$admin_search_version	=	PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/admin-search.js' );
			$preview_js_version	=	PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/pz-linkcard-preview.js' );
			$preview_today		=	current_datetime();
			$preview_yesterday	=	$preview_today->modify('-1 day' );
			wp_enqueue_script	('pz-linkcard-admin-tabs',		plugins_url('js/admin-tabs.js', __FILE__ ),	array(),	$admin_tabs_version, true );
			wp_enqueue_script	('pz-linkcard-admin-search',	plugins_url('js/admin-search.js', __FILE__ ), array('pz-linkcard-admin-js' ), $admin_search_version, true );
			wp_enqueue_script('pz-linkcard-category-scroll', $this->plugin_dir_url.'js/pz-linkcard-category-scroll.js', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/pz-linkcard-category-scroll.js'), true);
			wp_enqueue_script	('pz-linkcard-preview',			plugins_url('js/pz-linkcard-preview.js', __FILE__ ),	array(),	$preview_js_version, true );
			wp_enqueue_script('pz-linkcard-browser-window', $this->plugin_dir_url.'js/browser-window.js', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/browser-window.js' ), true );
			$this->enqueue_star_field_script(true );
			$this->enqueue_snowfall_script(true );
			$this->enqueue_sakura_petals_script(true );
			$this->enqueue_particles_script(true );
			$this->enqueue_ripples_script(true );
			$this->enqueue_hologram_script(true );
			$this->enqueue_card_effects_script(true );
			$this->enqueue_decorative_effects_script(true );
			$this->enqueue_pointer_tracking_script(true );
			wp_localize_script	('pz-linkcard-preview',			'pzLinkCardPreview',	array(
					'ajaxUrl'		=>	admin_url('admin-ajax.php' ),
					'nonce'			=>	wp_create_nonce('pz_lkc_preview_render' ),
					'action'		=>	'pz_lkc_preview_render',
					'stateNonce'	=>	wp_create_nonce('pz_lkc_preview_state' ),
					'stateAction'	=>	'pz_lkc_preview_state',
					'labels'		=>	array(
						'restorePreview'		=>	__('Preview', 'pz-linkcard' ),
						'restorePreviewAria'	=>	__('Preview', 'pz-linkcard' ),
						'dockPreviewBottom'		=>	__('Dock preview bottom', 'pz-linkcard' ),
						'dockPreviewRight'		=>	__('Dock preview right', 'pz-linkcard' ),
						'dockPreviewLeft' => __('Dock preview left', 'pz-linkcard'),
						'windowPreview'			=>	__('Window preview', 'pz-linkcard' ),
						'referenced'			=>	__('Referenced', 'pz-linkcard' ),
						'youMayAlsoLike'		=>	__('You may also like', 'pz-linkcard' ),
						'qiitaLikes'			=>	sprintf(/* translators: Formatted count of the items or units named in this message. */ __('%d likes', 'pz-linkcard' ), 1234 ),
						'qiitaStocks'			=>	sprintf(/* translators: Formatted count of the items or units named in this message. */ __('%d stocks', 'pz-linkcard' ), 1234 ),
						'previewPostDate'		=>	wp_date(PZLKC_DATE_FORMAT, $preview_yesterday->getTimestamp(), wp_timezone() ),
						'previewModifiedDate'	=>	wp_date(PZLKC_DATE_FORMAT, $preview_today->getTimestamp(), wp_timezone() ),
					),
			) );
			wp_enqueue_script	('pz-linkcard-color-picker',	plugins_url('js/color-picker.js', __FILE__ ),	array(),	PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/color-picker.js' ), true );
			wp_localize_script	('pz-linkcard-color-picker',	'pz_lkc_color_picker', array(
				'labels'	=>	array(
					'clear'			=>	__('Clear', 'pz-linkcard' ),
					'selectColor'	=>	__('Select color', 'pz-linkcard' ),
					'saveColor'		=>	__('Save current color', 'pz-linkcard' ),
					'resetOffset'	=>	__('Reset to offset', 'pz-linkcard' ),
				),
			) );
			wp_enqueue_style	('pz-linkcard-color-picker',	plugins_url('css/color-picker.css', __FILE__ ),	array(),	PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'css/color-picker.css' ) );
		}
	}

	public	function	filter_admin_body_class($classes ) {
		$preview_mode		=	$this->pz_GetRequestOption('preview-mode', $this->options['preview-mode'] ?? '' );
		$preview_enabled	=	$this->pz_GetRequestOption('flg-preview', $this->options['flg-preview'] ?? null );
		if	($this->now_page === 1
			&& in_array($preview_mode, array('right', 'left'), true)
			&& !empty($preview_enabled ) ) {
			$classes	.=	' pz-settings-preview-'.$preview_mode.'-docked-active';
		}
		return	$classes;
	}

	private	function	enqueue_excerpt_fit_script() {
		wp_enqueue_script	(
			'pz-linkcard-excerpt-fit',
			plugin_dir_url(__FILE__).'js/excerpt-fit.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/excerpt-fit.js'),
			true
		);
	}

	private function enqueue_star_field_script($preview = false ) {
		if (!$preview && !in_array($this->options['special-format'] ?? '', array('falling-stars', 'rising-hearts' ), true ) ) {
			return;
		}
		wp_enqueue_script(
			'pz-linkcard-star-field',
			$this->plugin_dir_url.'js/star-field.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/star-field.js' ),
			true
		);
	}

	private function enqueue_ajax_get_script() {
		if (!self::AJAX_GET_ENABLED ) {
			return;
		}
		$ajax_get_script = 'pz-linkcard-ajax-get';
		$ajax_get_path = $this->plugin_dir_path.'js/pz-linkcard-ajax-get.js';
		wp_enqueue_script(
			$ajax_get_script,
			$this->plugin_dir_url.'js/pz-linkcard-ajax-get.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.(file_exists($ajax_get_path ) ? filemtime($ajax_get_path ) : '0' ),
			true
		);
		wp_localize_script($ajax_get_script, 'pzLinkCardAjaxGet', array(
			'ajaxUrl' => admin_url('admin-ajax.php' ),
			'nonce' => wp_create_nonce('pz_lkc_ajax_get' ),
			'interval' => 3000,
		) );
	}

	private function enqueue_snowfall_script($preview = false ) {
		if (!$preview && ($this->options['special-format'] ?? '') !== 'falling-snow' ) {
			return;
		}
		wp_enqueue_script(
			'pz-linkcard-snowfall',
			$this->plugin_dir_url.'js/snowfall.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/snowfall.js' ),
			true
		);
	}

	private function enqueue_decorative_effects_script($preview = false ) {
		if (!$preview && !in_array($this->options['special-format'] ?? '', array('border-light', 'ink', 'ink2', 'cat', 'radar', 'mist', 'snow-crystals', 'trail', 'fireflies', 'neon-circuit', 'spotlight', 'confetti', 'rainy-window', 'rainy-window2', 'trianglify', 'star-road'), true) ) {
			return;
		}
		$script_path = $this->plugin_dir_path.'js/decorative-effects.js';
		wp_enqueue_script(
			'pz-linkcard-decorative-effects',
			$this->plugin_dir_url.'js/decorative-effects.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.filemtime($script_path),
			true
		);
	}

	private function enqueue_card_effects_script($preview = false ) {
		if (!$preview && !in_array($this->options['special-format'] ?? '', array('bubbles', 'bubbles2', 'shooting-stars'), true) ) {
			return;
		}
		$script_path = $this->plugin_dir_path.'js/card-effects.js';
		wp_enqueue_script(
			'pz-linkcard-card-effects',
			$this->plugin_dir_url.'js/card-effects.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.filemtime($script_path),
			true
		);
	}

	private function enqueue_hologram_script($preview = false ) {
		if (!$preview && ($this->options['special-format'] ?? '') !== 'hologram' ) {
			return;
		}
		$script_path = $this->plugin_dir_path.'js/hologram.js';
		wp_enqueue_script(
			'pz-linkcard-hologram',
			$this->plugin_dir_url.'js/hologram.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.filemtime($script_path),
			true
		);
	}

	private function enqueue_ripples_script($preview = false ) {
		if (!$preview && ($this->options['special-format'] ?? '') !== 'ripples' ) {
			return;
		}
		$script_path = $this->plugin_dir_path.'js/ripples.js';
		wp_enqueue_script(
			'pz-linkcard-ripples',
			$this->plugin_dir_url.'js/ripples.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.filemtime($script_path),
			true
		);
	}

	private function enqueue_particles_script($preview = false ) {
		if (!$preview && ($this->options['special-format'] ?? '') !== 'particles' ) {
			return;
		}
		$script_path = $this->plugin_dir_path.'js/particles.js';
		wp_enqueue_script(
			'pz-linkcard-particles',
			$this->plugin_dir_url.'js/particles.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.filemtime($script_path),
			true
		);
	}

	private function enqueue_sakura_petals_script($preview = false ) {
		if (!$preview && !in_array($this->options['special-format'] ?? '', array('falling-sakura', 'sakura-blizzard'), true) ) {
			return;
		}
		$script_path = $this->plugin_dir_path.'js/sakura-petals.js';
		wp_enqueue_script(
			'pz-linkcard-sakura-petals',
			$this->plugin_dir_url.'js/sakura-petals.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.(file_exists($script_path ) ? filemtime($script_path ) : '0' ),
			true
		);
	}

	private function enqueue_pointer_tracking_script($preview = false ) {
		if (!$preview && ($this->options['special-format'] ?? '') !== 'tracking' ) {
			return;
		}
		wp_enqueue_script(
			'pz-linkcard-pointer-tracking',
			$this->plugin_dir_url.'js/pointer-tracking.js',
			array(),
			PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/pointer-tracking.js' ),
			true
		);
	}

	// 通常時のスタイルシート
	public	function	action_wp_enqueue_scripts($hook ) {

		$this->amp		=	null;
		$css_version	=	PZLKC_PLUGIN_VERSION.'.'.$this->options['css-count'];
		if	($this->options['flg-compress'] ) {
			wp_enqueue_style	('pz-linkcard-css',			PZLKC_URL_STYLE.'style.min.css',		array(),	$css_version );
		} else {
			wp_enqueue_style	('pz-linkcard-css',			PZLKC_URL_STYLE.'style.css',			array(),	$css_version );
		}
		wp_add_inline_style('pz-linkcard-css', '.linkcard[id^="pz-lkc-"]{scroll-margin-top:96px}.linkcard[id^="pz-lkc-"]:target{animation:pz-lkc-target-highlight 5s steps(1,end)}.lkc-error:target+.lkc-internal-wrap{animation:pz-lkc-error-highlight 5s steps(1,end)}body:has(.lkc-error:target) .lkc-error+.lkc-internal-wrap{animation:pz-lkc-error-highlight 5s steps(1,end)}.linkcard.pz-lkc-pending{opacity:0.7}.pz-lkc-pending .lkc-external-wrap{position:relative}.pz-lkc-pending-loader{position:absolute;z-index:10;top:50%;left:50%;display:flex;width:66px;height:66px;margin:-33px 0 0 -33px;border-radius:4px;background:rgba(0,0,0,.45);align-items:center;justify-content:center;pointer-events:none}.pz-lkc-pending-loader::after{content:"";width:50px;aspect-ratio:1;border-radius:50%;background:radial-gradient(farthest-side,#fff 94%,#0000) top/8px 8px no-repeat,conic-gradient(#0000 30%,#fff);mask:radial-gradient(farthest-side,#0000 calc(100% - 8px),#000 0);-webkit-mask:radial-gradient(farthest-side,#0000 calc(100% - 8px),#000 0);animation:pz-lkc-pending-loader-spin 1s infinite linear}@keyframes pz-lkc-target-highlight{0%,20%,40%,60%,80%{outline:4px solid rgba(0,140,255,.95);outline-offset:4px}10%,30%,50%,70%,90%,100%{outline:4px solid rgba(0,140,255,0);outline-offset:8px}}@keyframes pz-lkc-error-highlight{0%,20%,40%,60%,80%{outline:4px solid rgba(214,54,56,.9);outline-offset:4px}10%,30%,50%,70%,90%,100%{outline:4px solid rgba(214,54,56,0);outline-offset:8px}}@keyframes pz-lkc-pending-loader-spin{100%{transform:rotate(1turn)}}' );
		if	($this->options['css-add-url'] ) {
			wp_enqueue_style	('pz-linkcard-css-add',		$this->options['css-add-url'],			array(),	$css_version );
		}
		if (!empty($this->options['flg-unlink'])) {
			wp_add_inline_style('pz-linkcard-css', '.linkcard .lkc-http-error,.linkcard .lkc-http-error a.lkc-link{cursor:not-allowed!important}');
			$error_link_script = 'js/pz-linkcard-error-link.js';
			wp_enqueue_script('pz-linkcard-error-link', $this->plugin_dir_url.$error_link_script, array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.$error_link_script), true);
		}
		$this->enqueue_excerpt_fit_script();
		wp_add_inline_style('pz-linkcard-css', '.lkc-date.lkc-date-right{box-sizing:border-box;max-width:100%;min-width:0;text-align:right}.lkc-info>.lkc-date-right{flex:0 0 auto;margin-right:0}.lkc-info{flex-wrap:nowrap;min-width:0;overflow:hidden}.lkc-info>.lkc-info-items{display:flex;align-items:center;flex:1 1 auto;min-width:0;margin:0;overflow:hidden;white-space:nowrap}.lkc-info>.lkc-info-items.lkc-info-scroll{overflow-x:auto;overflow-y:hidden;scrollbar-width:none;cursor:grab}.lkc-info-items::-webkit-scrollbar{display:none}.lkc-info-items.pz-category-dragging{cursor:grabbing;user-select:none}.lkc-info-items>*{flex:0 0 auto}');
		if (($this->options['special-format'] ?? '') === 'browser') wp_enqueue_script('pz-linkcard-browser-window', $this->plugin_dir_url.'js/browser-window.js', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.'js/browser-window.js' ), true );
		$full_card_script = 'js/pz-linkcard-full-card.js';
		wp_enqueue_script('pz-linkcard-full-card', $this->plugin_dir_url.$full_card_script, array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($this->plugin_dir_path.$full_card_script), true);
		wp_add_inline_style('pz-linkcard-css', '.lkc-external-wrap:has(a[data-pz-full-card-link]),.lkc-internal-wrap:has(a[data-pz-full-card-link]){cursor:pointer}.lkc-external-wrap > a[data-pz-full-card-link], .lkc-internal-wrap > a[data-pz-full-card-link] { display: flow-root; }');
		$category_scroll_path = $this->plugin_dir_path.'js/pz-linkcard-category-scroll.js';
		wp_enqueue_script('pz-linkcard-category-scroll', $this->plugin_dir_url.'js/pz-linkcard-category-scroll.js', array(), PZLKC_PLUGIN_VERSION.'.'.filemtime($category_scroll_path), true);
		wp_add_inline_style('pz-linkcard-css', '.lkc-cat-list{min-width:0;overflow-x:auto;overflow-y:hidden;box-sizing:border-box;scrollbar-width:none;cursor:grab}.lkc-cat-list::-webkit-scrollbar{display:none}.lkc-cat-list.pz-category-dragging{cursor:grabbing;user-select:none}');
		wp_add_inline_style('pz-linkcard-css', '.lkc-share>object{display:inline-flex}');
		if (!empty($this->options['admin-mode']) && is_user_logged_in()) {
			wp_add_inline_style('pz-linkcard-css', ".pz-linkcard-elapsed .pz-monospace{font-family:Consolas,'Yu Gothic','Osaka-Mono','Noto Sans JP',Menlo,'Courier New',monospace}");
		}
		$this->enqueue_star_field_script();
		$this->enqueue_snowfall_script();
		$this->enqueue_sakura_petals_script();
		$this->enqueue_particles_script();
		$this->enqueue_ripples_script();
		$this->enqueue_hologram_script();
		$this->enqueue_card_effects_script();
		$this->enqueue_decorative_effects_script();
		$this->enqueue_pointer_tracking_script();
		$this->enqueue_ajax_get_script();
		if	(!empty($this->options['flg-quickmenu'] ) && is_user_logged_in() && current_user_can('manage_options' ) ) {
			$quickmenu_script	=	'pz-linkcard-quickmenu';
			wp_add_inline_style('pz-linkcard-css', '.linkcard[data-lkc-id],.linkcard[data-pz-lkc-url-error]{position:relative}.pz-lkc-quickmenu-indicator{position:absolute;top:8px;right:8px;z-index:2;width:20px;height:20px;border-radius:50%;background:rgba(255,255,255,.78);color:#2271b1;font-size:20px;line-height:20px;text-align:center;opacity:0;cursor:context-menu;pointer-events:auto;transition:opacity .15s ease}.linkcard[data-lkc-id]:hover .pz-lkc-quickmenu-indicator,.linkcard[data-lkc-id]:focus-within .pz-lkc-quickmenu-indicator,.linkcard[data-pz-lkc-url-error]:hover .pz-lkc-quickmenu-indicator,.linkcard[data-pz-lkc-url-error]:focus-within .pz-lkc-quickmenu-indicator{opacity:1}' );
			$quickmenu_path		=	$this->plugin_dir_path.'js/pz-linkcard-quickmenu.js';
			wp_enqueue_style	('dashicons' );
			wp_enqueue_script	(
				$quickmenu_script,
				$this->plugin_dir_url.'js/pz-linkcard-quickmenu.js',
				array(),
				PZLKC_PLUGIN_VERSION.'.'.(file_exists($quickmenu_path ) ? filemtime($quickmenu_path ) : '0' ),
				true
			);
			wp_localize_script	($quickmenu_script,	'pz_lkc_quickmenu', array(
				'ajax_url'		=>	admin_url('admin-ajax.php' ),
				'nonce'			=>	wp_create_nonce('pz_lkc_refresh_card' ),
				'edit_url'		=>	$this->cacheman_url,
				'edit_nonce'	=>	wp_create_nonce('pz-cacheman' ),
				'settings_url'	=>	$this->settings_url,
				'logo_url'		=>	add_query_arg(
					'ver',
					file_exists($this->plugin_dir_path.'img/pz-linkcard_logo.svg' ) ? filemtime($this->plugin_dir_path.'img/pz-linkcard_logo.svg' ) : PZLKC_PLUGIN_VERSION,
					$this->plugin_dir_url.'img/pz-linkcard_logo.svg'
				),
				'labels'		=>	array(
					'copyTitle'			=>	__('Copy title', 'pz-linkcard' ),
					'copyExcerpt'		=>	__('Copy excerpt', 'pz-linkcard' ),
					'copyLink'			=>	__('Copy link address', 'pz-linkcard' ),
					'edit'				=>	__('Edit', 'pz-linkcard' ),
					'refreshContent'	=>	__('Refresh post content', 'pz-linkcard' ),
					'refreshThumbnail'	=>	__('Refresh thumbnail image', 'pz-linkcard' ),
					'properties'		=>	__('Properties', 'pz-linkcard' ),
					'propertiesTitle' => __('Link card properties', 'pz-linkcard'),
					'cardId' => __('Card ID', 'pz-linkcard'),
					'title' => __('Title', 'pz-linkcard'),
					'url' => __('URL', 'pz-linkcard'),
					'siteName' => __('Site name', 'pz-linkcard'),
					'domain' => __('Domain', 'pz-linkcard'),
					'registered' => __('Registration date', 'pz-linkcard'),
					'updated' => __('Update date', 'pz-linkcard'),
					'postId' => __('Current post ID', 'pz-linkcard'),
					'close' => __('Close', 'pz-linkcard'),
					'loading' => __('Loading...', 'pz-linkcard'),
					'propertiesFailed' => __('Failed to load card properties.', 'pz-linkcard'),
					'cacheManager'		=>	__('Pz-LinkCard Manager', 'pz-linkcard' ),
					'cardSettings'		=>	__('Pz-LinkCard Settings', 'pz-linkcard' ),
					'reload'			=>	__('Reload page', 'pz-linkcard' ),
					'refreshing'		=>	__('Retrieving...', 'pz-linkcard' ),
					'failed'			=>	__('Failed to retrieve the post content.', 'pz-linkcard' ),
				),
			) );
		}
		// クリック回数
		if	($this->options['flg-click-count'] ) {
			$click_script_path = $this->plugin_dir_path.'js/click-counter.js';
			wp_enqueue_script	(
				'pz-lkc-click',	
				plugin_dir_url(__FILE__) . 'js/click-counter.js',	
				[],		
				PZLKC_PLUGIN_VERSION.'.'.(file_exists($click_script_path ) ? filemtime($click_script_path ) : '0' ),
				true );
			wp_localize_script	('pz-lkc-click',	'pz_lkc_ajax', [
				'ajax_url'		=>	admin_url('admin-ajax.php' ),
				'nonce'			=>	wp_create_nonce('pz_lkc_nonce' ),
			] );
		}
	}

	// 管理画面時の設定（スタイルシートの追加）
	public	function	action_admin_print_styles() {

		global	$_wp_admin_css_colors;
		$admin_color_scheme	= get_user_option('admin_color' );
		$admin_secondary_color	= '';
		if	(isset($_wp_admin_css_colors[$admin_color_scheme]->colors[1] ) ) {
			$admin_secondary_color	= sanitize_hex_color($_wp_admin_css_colors[$admin_color_scheme]->colors[1] );
		}
		if	($admin_secondary_color ) {
			echo	'<style>:root{--pz-admin-color-secondary:'.esc_attr($admin_secondary_color).';}</style>';
		}

	}

	// 管理画面時の設定（スクリプトの追加）
	public	function	action_admin_print_scripts() {

	}

	// 管理画面時の注意書き設定
	public	function	action_admin_notices() {
		$activation_error = get_transient('pz_lkc_activation_error');
		if ($activation_error) {
			delete_transient('pz_lkc_activation_error');
			echo '<div class="notice notice-error"><p><strong>'.esc_html(self::PLUGIN_NAME).': '.esc_html__('Activation error', 'pz-linkcard').'</strong><br><code>'.esc_html($activation_error).'</code></p></div>';
		}

		$dbdelta_error	=	$GLOBALS['pz_lkc_dbdelta_error'] ?? '';
		if	(!$dbdelta_error && function_exists('get_transient' ) ) {
			$dbdelta_error	=	get_transient('pz_lkc_dbdelta_error' );
			if	($dbdelta_error && function_exists('delete_transient' ) ) {
				delete_transient('pz_lkc_dbdelta_error' );
			}
		}
		if	($dbdelta_error ) {
			echo '<div class="notice notice-error is-dismissible"><p><strong>'.esc_html(self::PLUGIN_NAME).': '.esc_html__('Database error', 'pz-linkcard' ).'</strong><br><code>'.esc_html($dbdelta_error).'</code></p></div>';
		}

	//	if	($this->options['error-mode'] ) {
	//		if	(!$this->options['error-mode-hide'] ) {
	//			echo '<div class="notice notice-error is-dismissible"><p><strong>'.self::PLUGIN_NAME.': '.__('Invalid URL parameter in ', 'pz-linkcard' ).'<a href="'.$this->options['error-url'].'#lkc-error" target="_blank">'.$this->options['error-url'].'</a></strong><br>'.__('*', 'pz-linkcard' ).' '.__('You can cancel this message from <a href=".'.self::SETTINGS_URL.'">the setting screen</a>.', 'pz-linkcard' ).'</p></div>';
	//		}
	//	}
	}

	// プラグインロード後（プラガブル関数用）
	public	function	action_plugins_loaded() {
	}

	// 更新完了
	public	function	action_upgrader_process_complete($upgrader_object, $options ) {

	//	// 参考：https://club.jidaikobo.com/knowledge/177.html
	//	if			($options['action'] == 'update' && $options['type'] == 'plugin' ) {
	//		if		(isset($options['plugins'] ) && is_array($options['plugins'] ) ) {
	//			foreach	($options['plugins'] as $plugin ) {
	//				// $plugin
	//			}
	//		} else {
	//			if	(isset($options['plugin'] ) ) {
	//				// $options['plugin']
	//			}
	//		}
	//	}
	}

	private	function	pz_GetAdminBarIconSvg() {
		return	'<svg class="pz-lkc-adminbar-icon" width="20" height="20" viewBox="0 0 920 720" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" style="width: 20px; height: 20px; margin-right: 4px; vertical-align: sub; color: currentColor;">'.
				'<path d="m 212.20737,246.02307 h 363.915" stroke="currentColor" stroke-width="46.9792" stroke-linecap="round" stroke-miterlimit="8" fill="none" fill-rule="evenodd" />'.
				'<path d="m 212.20737,379.02307 h 206.796" stroke="currentColor" stroke-width="46.9792" stroke-linecap="round" stroke-miterlimit="8" fill="none" fill-rule="evenodd" />'.
				'<path d="m 759.5039,252.24389 c -25.0068,0.18279 -50.0786,8.39512 -70.6035,25.02343 l -52.4609,42.5293 a 73.737587,75.212334 0 0 1 7.8105,-0.42383 73.737587,75.212334 0 0 1 47.5313,17.71094 l 28.791,-23.33984 c 13.2574,-10.74062 29.5717,-15.28849 45.3555,-13.95508 h 0.01 c 15.7837,1.33337 31.0307,8.55424 42.1504,21.35156 22.2351,25.59039 18.8419,63.01751 -7.6699,84.49609 L 658.4219,520.74193 c -26.511,21.47395 -65.2546,18.20002 -87.4941,-7.38281 -16.1178,-18.57162 -18.7691,-43.38191 -8.8829,-63.80273 l -53.1757,43.70312 c 1e-4,6.4e-4 -10e-5,0.001 0,0.002 3.2097,18.12781 11.2461,35.66986 24.2812,50.68945 v 0.008 c 39.3609,45.29988 110.0193,51.26928 156.9336,13.26172 L 832.0703,442.11303 v -0.008 C 878.9804,404.09382 885.1768,335.83074 845.8145,290.52904 826.1343,267.87912 798.6261,255.0598 770.1758,252.656 h 0.027 c -3.5563,-0.30047 -7.1269,-0.43823 -10.6993,-0.41211 z" fill="currentColor" stroke="currentColor" stroke-width="3.54463" fill-rule="evenodd" />'.
				'<path d="m 483.2719,669.21419 c 25.0068,-0.18279 50.0786,-8.39512 70.6035,-25.02343 l 52.4609,-42.5293 a 73.737587,75.212334 0 0 1 -7.8105,0.42383 73.737587,75.212334 0 0 1 -47.5313,-17.71094 l -28.791,23.33984 c -13.2574,10.74062 -29.5717,15.28849 -45.3555,13.95508 h -0.01 c -15.7837,-1.33337 -31.0307,-8.55424 -42.1504,-21.35156 -22.2351,-25.59039 -18.8419,-63.01751 7.6699,-84.49609 L 584.3539,400.71616 c 26.511,-21.47395 65.2546,-18.20002 87.4941,7.38281 16.1178,18.57162 18.7691,43.38191 8.8829,63.80273 l 53.1757,-43.70313 c -10e-5,-6.3e-4 10e-5,-9.9e-4 0,-0.002 -3.2097,-18.12781 -11.2461,-35.66986 -24.2812,-50.68945 v -0.008 C 670.2645,332.19925 599.6061,326.22985 552.6918,364.23741 L 410.7055,479.34485 v 0.008 c -46.9101,38.0114 -53.1065,106.27448 -13.7442,151.57618 19.6802,22.64992 47.1884,35.46924 75.6387,37.87304 h -0.027 c 3.5563,0.30047 7.1269,0.43823 10.6993,0.41211 z" fill="currentColor" stroke="currentColor" stroke-width="3.54463" fill-rule="evenodd" />'.
				'<path d="m 838.28841,490.2264 10e-6,69.2172 c 0,24.97305 -20.71999,45.07772 -46.45737,45.07772 l -89.85895,-10e-6" fill="none" stroke="currentColor" stroke-width="45.7624" stroke-linecap="round" stroke-linejoin="miter" stroke-miterlimit="50" />'.
				'<path d="m 336.05804,601.11245 h -208.8833 c -27.7,0 -50.000004,-22.3 -50.000004,-50 V 151.88977 c 0,-27.7 22.300004,-50 50.000004,-50 v 0 h 657.30431 c 27.7,0 50,22.3 50,50 l -10e-5,74.25782" fill="none" stroke="currentColor" stroke-width="50" stroke-linecap="round" stroke-linejoin="miter" stroke-miterlimit="50" />'.
				'</svg>';
	}

	// 管理画面・サイト表示の管理バーにメニューを追加
	public	function	action_wp_before_admin_bar_render() {

		if (!current_user_can('manage_options' ) ) {
			return;
		}

		if	(empty($this->pz_GetRequestOption('flg-adminbar', $this->options['flg-adminbar'] ) ) ) {
			return;
		}

		global $wp_admin_bar;
		echo '<style>#wpadminbar #wp-admin-bar-pz .ab-icon, #wpadminbar #wp-admin-bar-pz .ab-icon:before { color: inherit; } #wpadminbar #wp-admin-bar-pz-lkc:hover > .ab-empty-item, #wpadminbar #wp-admin-bar-pz-lkc.hover > .ab-empty-item, #wpadminbar #wp-admin-bar-pz-lkc > .ab-empty-item:focus { color: #72aee6; }</style>';
		$wp_admin_bar->add_menu(array('id' => 'pz',										'title' => '<span class="ab-icon dashicons dashicons-open-folder" aria-hidden="true"></span>'.esc_html__('Pz', 'pz-linkcard' ),				'href' => '#' ) );
		$wp_admin_bar->add_menu(array(
			'id' => 'pz-lkc', 'parent' => 'pz',
			'title' => $this->pz_GetAdminBarIconSvg().esc_html__('[Pz] LinkCard', 'pz-linkcard'),
		));
		$adminbar_links = array(
			'pz-lkc-settings' => array('archive', __('Card Manager', 'pz-linkcard'), $this->cacheman_url),
			'pz-lkc-logman' => array('chart-bar', __('Click Manager', 'pz-linkcard'), add_query_arg('action', 'click-log', $this->cacheman_url)),
			'pz-lkc-cacheman' => array('admin-generic', __('Card Settings', 'pz-linkcard'), $this->settings_url),
		);
		foreach ($adminbar_links as $id => $link) {
			$wp_admin_bar->add_menu(array(
				'id' => $id, 'parent' => 'pz-lkc',
				'title' => '<span class="ab-icon dashicons dashicons-'.esc_attr($link[0]).'" aria-hidden="true" style="font-size: 16px; margin-right: 4px; color: inherit;"></span>'.esc_html($link[1]),
				'href' => $link[2],
				'meta' => array('target' => '_parent'),
			));
		}
	}

	// 現在のリクエストで送信された設定値を優先して返す
	private function pz_GetSubmittedProperties() {
		// Callers verify their settings or AJAX nonce before applying these values.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if (!isset($_POST['properties'] ) || !is_array($_POST['properties'] ) ) {
			return null;
		}

		$definitions = self::pz_GetOptionDefinitions();
		$properties = array();
		// Values are unslashed below and accepted only for option keys defined by the plugin.
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing
		foreach (wp_unslash($_POST['properties'] ) as $key => $value ) {
			if (!is_string($key ) || !array_key_exists($key, $definitions ) || !is_scalar($value ) ) {
				continue;
			}
			$properties[$key] = (string) $value;
		}
		return $properties;
	}

	private	function	pz_GetRequestOption($key, $default = null ) {
		$properties = $this->pz_GetSubmittedProperties();
		if (is_array($properties ) && array_key_exists($key, $properties ) ) {
			return $properties[$key];
		}
		return		(array_key_exists($key, $this->options ) ? $this->options[$key] : $default );
	}

	// 設定画面プレビュー用CSS生成
	public	function	action_ajax_pz_lkc_preview_render() {
		return	require(__DIR__.'/lib/ajax/pz-linkcard-ajax-preview-render.php' );
	}

	// 設定画面プレビュー位置保存
	public	function	action_ajax_pz_lkc_preview_state() {
		return	require(__DIR__.'/lib/ajax/pz-linkcard-ajax-preview-state.php' );
	}

	// URLパラメーターエラー通知を閉じたときにエラー状態を解除
	public	function	action_ajax_pz_lkc_error_mode_clear() {
		return	require(__DIR__.'/lib/ajax/pz-linkcard-ajax-error-mode-clear.php' );
	}

	// 管理画面・表示オプション保存
	public	function	action_ajax_pz_lkc_save_cacheman_columns() {
		return	require(__DIR__.'/lib/ajax/pz-linkcard-ajax-save-cacheman-columns.php' );
	}

	public	function	action_ajax_pz_lkc_find_used_posts() {
		return	require(__DIR__.'/lib/ajax/pz-linkcard-ajax-find-used-posts.php' );
	}

	private function pz_GetSchedulePendingCounts() {
		global $wpdb;
		$now = current_time('timestamp', false);
		return $wpdb->get_row($wpdb->prepare(
			"SELECT (SELECT COUNT(*) FROM %i WHERE sns_nexttime <= %d) AS sns,
			(SELECT COUNT(*) FROM %i WHERE alive_nexttime <= %d) AS alive,
			(SELECT COUNT(*) FROM %i WHERE regist_result IS NULL OR regist_result = 0) AS unregistered",
			$this->db_card, $now, $this->db_card, $now, $this->db_card
		));
	}

	public function action_ajax_pz_lkc_schedule_pending() {
		require $this->plugin_dir_path.'lib/ajax/pz-linkcard-ajax-schedule-pending.php';
	}

	public	function	action_ajax_pz_lkc_cacheman_pending() {
		return	require(__DIR__.'/lib/ajax/pz-linkcard-ajax-cacheman-pending.php' );
	}

	private	function	pz_GetCachemanColumnKeys() {
		return	array('id', 'excerpt', 'charset', 'domain', 'sns', 'post_id', 'post_date', 'post_modified', 'regist_time', 'update_time', 'sns_time', 'alive_time', 'sns_nexttime', 'alive_nexttime', 'use_post_id', 'click_count', 'result' );
	}

	private	function	pz_GetCachemanPerPageChoices() {
		return	array(10, 20, 50, 100);
	}

	public	function	action_ajax_pz_lkc_refresh_card() {
		return	require(__DIR__.'/lib/ajax/pz-linkcard-ajax-refresh-card.php' );
	}

	public function action_ajax_pz_lkc_card_properties() {
		require __DIR__.'/lib/ajax/pz-linkcard-ajax-card-properties.php';
	}

	public	function	action_ajax_pz_lkc_refresh_thumbnail() {
		return	require(__DIR__.'/lib/ajax/pz-linkcard-ajax-refresh-thumbnail.php' );
	}

	public	function	action_ajax_pz_lkc_click_count() {

		return	require(__DIR__.'/lib/ajax/pz-linkcard-ajax-click-count.php' );
	}

	// 管理画面＞プラグイン＞一覧＞クイックメニュー
	public	function	filter_plugin_action_links($links ) {

		$links['manager']	=	'<a href="'.$this->cacheman_url.'">'.__('Manager' , 'pz-linkcard' ).'</a>';
		$links['settings']	=	'<a href="'.$this->settings_url.'">'.__('Settings', 'pz-linkcard' ).'</a>';
		return	$links;
	}

	// Schedule click-log cleanup on the selected weekdays in the site timezone.
	private function pz_ScheduleClickLogCleanup() {
		if (empty($this->options['flg-click-count']) || empty($this->options['flg-click-log'])) {
			wp_clear_scheduled_hook(self::CRON_CLICK_CLEANUP);
			return;
		}
		$hour = min(23, max(0, intval($this->options['click-cleanup-hour'] ?? 4)));
		$minute = min(59, max(0, intval($this->options['click-cleanup-minute'] ?? 0)));
		$days = array();
		for ($day = 0; $day < 7; $day++) {
			if (!array_key_exists('click-cleanup-day-'.$day, $this->options) || !empty($this->options['click-cleanup-day-'.$day])) {
				$days[] = $day;
			}
		}
		$scheduled = wp_next_scheduled(self::CRON_CLICK_CLEANUP);
		if ($scheduled) {
			$scheduled_date = (new DateTimeImmutable('@'.$scheduled))->setTimezone(wp_timezone());
			if (in_array(intval($scheduled_date->format('w')), $days, true)
				&& $scheduled_date->format('H:i') === sprintf('%02d:%02d', $hour, $minute)) {
				return;
			}
			wp_clear_scheduled_hook(self::CRON_CLICK_CLEANUP);
		}
		$now = new DateTimeImmutable('now', wp_timezone());
		for ($offset = 0; $offset <= 7; $offset++) {
			$next = $now->modify('+'.$offset.' days')->setTime($hour, $minute, 0);
			if ($next > $now && in_array(intval($next->format('w')), $days, true)) {
				wp_schedule_single_event($next->getTimestamp(), self::CRON_CLICK_CLEANUP);
				return;
			}
		}
	}

	// 保存期間から期限日時を求める（存在しない月末日は対象月の末日に丸める）
	private	function	pz_GetClickLogCutoff($retention ) {
		$period_months	= array('1m' => 1, '2m' => 2, '3m' => 3, '6m' => 6, '1y' => 12, '2y' => 24, '3y' => 36, '5y' => 60 );
		$now	= new DateTimeImmutable('now', wp_timezone() );
		if	($retention === '1w' ) {
			$cutoff	= $now->modify('-7 days' );
		} elseif (isset($period_months[$retention] ) ) {
			$total_month	= (intval($now->format('Y' ) ) * 12 ) + intval($now->format('n' ) ) - 1 - $period_months[$retention];
			$target_year	= intdiv($total_month, 12 );
			$target_month	= ($total_month % 12 ) + 1;
			$target_month_first	= new DateTimeImmutable(sprintf('%04d-%02d-01', $target_year, $target_month ), wp_timezone() );
			$target_day	= min(intval($now->format('j' ) ), intval($target_month_first->format('t' ) ) );
			$cutoff	= $now->setDate($target_year, $target_month, $target_day );
		} else {
			return	null;
		}

		// click_time は current_time('timestamp', false) と同じローカル時刻形式で保存されている
		return	$cutoff->getTimestamp() + $cutoff->getOffset();
	}

	// 期限切れ・孤立クリックログを一度に最大5,000件ずつ削除
	private	function	pz_DeleteExpiredClickLogs() {
		global $wpdb;
		$result	= array('expired' => 0, 'orphaned' => 0 );
		if	($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $this->db_click ) ) !== $this->db_click ) {
			return	$result;
		}

		$retention	= strval($this->options['click-log-retention'] ?? '3m' );
		if	(!in_array($retention, array('1w', '1m', '2m', '3m', '6m', '1y', '2y', '3y', '5y', 'forever' ), true ) ) {
			$retention	= '3m';
		}
		if	($retention !== 'forever' ) {
			$cutoff	= $this->pz_GetClickLogCutoff($retention );
			$deleted	= $wpdb->query($wpdb->prepare("DELETE FROM %i WHERE click_time < %d ORDER BY click_time ASC LIMIT 5000", $this->db_click, $cutoff) );
			$result['expired']	= $deleted === false ? 0 : intval($deleted );
		}

		// カード削除後もクリックログは保持する
		$result['orphaned']	= 0;
		return	$result;
	}

	// クリックログをすべて削除（累計クリック数は維持）
	private	function	pz_DeleteAllClickLogs() {
		global $wpdb;
		if	($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $this->db_click ) ) !== $this->db_click ) {
			return	0;
		}
		$deleted	= $wpdb->query($wpdb->prepare("DELETE FROM %i", $this->db_click));
		return	$deleted === false ? false : intval($deleted );
	}

	// Delete regular files under an upload subdirectory, optionally limited by extension.
	private	function	pz_DeleteUploadDirectoryFiles($directory, $extension = null ) {
		$directory	= trim((string) $directory );
		$real_directory	= $directory !== '' ? realpath($directory ) : false;
		$upload_directory	= defined('PZLKC_DIR_UPLOAD' ) ? realpath(PZLKC_DIR_UPLOAD ) : false;
		$result	= array('valid' => false, 'deleted' => 0, 'failed' => 0 );
		if	($real_directory === false || $upload_directory === false || !is_dir($real_directory ) ) {
			return	$result;
		}

		$normalized_directory	= strtolower(wp_normalize_path($real_directory ) );
		$normalized_upload	= strtolower(wp_normalize_path($upload_directory ) );
		$upload_root	= trailingslashit($normalized_upload );
		if	($normalized_directory === $normalized_upload || strpos(trailingslashit($normalized_directory ), $upload_root ) !== 0 ) {
			return	$result;
		}
		$result['valid']	= true;
		$file_root	= trailingslashit(wp_normalize_path($real_directory ) );

		try {
			$iterator	= new RecursiveIteratorIterator(
				new RecursiveDirectoryIterator($real_directory, FilesystemIterator::SKIP_DOTS )
			);
			foreach	($iterator as $file ) {
				if	(!$file->isFile() || $file->isLink() ) {
					continue;
				}
				if	($extension !== null && strtolower($file->getExtension() ) !== strtolower((string) $extension ) ) {
					continue;
				}
				$real_file	= realpath($file->getPathname() );
				if	($real_file === false || strpos(strtolower(wp_normalize_path($real_file ) ), strtolower($file_root ) ) !== 0 ) {
					$result['failed']++;
					continue;
				}
				wp_delete_file($real_file );
				if	(!file_exists($real_file ) ) {
					$result['deleted']++;
				} else {
					$result['failed']++;
				}
			}
		} catch (Throwable $exception ) {
			$result['failed']++;
		}
		return	$result;
	}

	// WP-CRONスケジュール（SNSカウント取得）
	public	function	schedule_hook_check() {

		$log	=	null;
		require_once('lib/pz-linkcard-cron-sns.php' );
		return		$log;
	}

	private	function	pz_SyncCronSchedules() {
		$cron_schedules		=	wp_get_schedules();
		$sns_period			=	isset($this->options['sns-period'] ) ? (string) $this->options['sns-period'] : '';
		$alive_period		=	isset($this->options['alive-period'] ) ? (string) $this->options['alive-period'] : '';
		$sns_interval		=	isset($cron_schedules[$sns_period]['interval'] ) ? intval($cron_schedules[$sns_period]['interval'] ) : 0;
		$alive_interval		=	isset($cron_schedules[$alive_period]['interval'] ) ? intval($cron_schedules[$alive_period]['interval'] ) : 0;
		$sns_first_delay	=	30 * MINUTE_IN_SECONDS;
		$alive_first_delay	=	intdiv($sns_interval + $alive_interval, 4 ) + $sns_first_delay;

		if	(!$sns_period ) {
			wp_clear_scheduled_hook(self::CRON_CHECK );
		} elseif	(wp_get_schedule(self::CRON_CHECK ) !== $sns_period ) {
			wp_clear_scheduled_hook(self::CRON_CHECK );
			wp_schedule_event(time() + $sns_first_delay, $sns_period, self::CRON_CHECK );
		}

		if	(!$alive_period ) {
			wp_clear_scheduled_hook(self::CRON_ALIVE );
			wp_clear_scheduled_hook('pz_linkcard_alive_retry');
		} elseif	(wp_get_schedule(self::CRON_ALIVE ) !== $alive_period ) {
			wp_clear_scheduled_hook(self::CRON_ALIVE );
			wp_schedule_event(time() + $alive_first_delay, $alive_period, self::CRON_ALIVE );
		}
	}

	// WP-CRONスケジュール（存在チェック）
	public	function	schedule_hook_alive() {

		$log	=	null;
		require_once('lib/pz-linkcard-cron-alive.php' );
		return		$log;
	}

	// WP-CRONスケジュール（クリックログ整理）
	public	function	schedule_hook_click_cleanup() {
		if (empty($this->options['flg-click-count']) || empty($this->options['flg-click-log'])) {
			$this->pz_ScheduleClickLogCleanup();
			return 'Click log cleanup is disabled.';
		}
		$result	= $this->pz_DeleteExpiredClickLogs();
		$this->pz_ScheduleClickLogCleanup();
		return	'Expired click logs: '.$result['expired'].PHP_EOL.'Orphaned click logs: '.$result['orphaned'].PHP_EOL;
	}

	public function schedule_hook_get() {
		require('lib/pz-linkcard-cron-get.php' );
	}

	public function action_ajax_pz_lkc_ajax_get() {
		require(__DIR__.'/lib/ajax/pz-linkcard-ajax-get.php' );
	}

}
$class_pz_linkcard	=	new class_pz_linkcard;

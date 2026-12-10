<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
	define('LIST_ENCLOSE_TAG',	array(
		'div'			=>		__('DIV Tag',			'pz-linkcard' ),
		'blockquote'	=>		__('BLOCKQUOTE Tag',	'pz-linkcard' ),
		'figure'		=>		__('FIGURE Tag',		'pz-linkcard' ),
		'article'		=>		__('ARTICLE Tag',		'pz-linkcard' ),
		'section'		=>		__('SECTION Tag',		'pz-linkcard' ),
		'nav'			=>		__('NAV Tag',			'pz-linkcard' ),
		'aside'			=>		__('ASIDE Tag',			'pz-linkcard' ),
	) );

	// 「内部リンクの設定を参照」
	define('LIST_INTERNAL',	array(''	=>	__('Use the same setting as Internal Link', 'pz-linkcard' ), ) );

	// 「余白」の書式
	define('LIST_MARGIN',	array(
		''				=>		__('Not defined',		'pz-linkcard' ),
		'0'				=>		__('0',					'pz-linkcard' ),
		'4px'			=>		__('4px',				'pz-linkcard' ),
		'8px'			=>		__('8px',				'pz-linkcard' ),
		'12px'			=>		__('12px',				'pz-linkcard' ),
		'16px'			=>		__('16px',				'pz-linkcard' ),
		'20px'			=>		__('20px',				'pz-linkcard' ),
		'24px'			=>		__('24px',				'pz-linkcard' ),
		'32px'			=>		__('32px',				'pz-linkcard' ),
		'40px'			=>		__('40px',				'pz-linkcard' ),
		'48px'			=>		__('48px',				'pz-linkcard' ),
		'56px'			=>		__('56px',				'pz-linkcard' ),
		'64px'			=>		__('64px',				'pz-linkcard' ),
	) );

	// 「枠線」の書式
	define('LIST_BORDER',	array(
		'none'			=>		__('None',				'pz-linkcard' ),
		'solid'			=>		__('Solid',				'pz-linkcard' ),
		'dotted'		=>		__('Dotted',			'pz-linkcard' ),
		'dashed'		=>		__('Dashed',			'pz-linkcard' ),
		'double'		=>		__('Double',			'pz-linkcard' ),
		'groove'		=>		__('Groove',			'pz-linkcard' ),
		'ridge'			=>		__('Ridge',				'pz-linkcard' ),
		'inset'			=>		__('Inset',				'pz-linkcard' ),
		'outset'		=>		__('Outset',			'pz-linkcard' ),
	) );

	// 「新しいタブで開く」の書式
	define('LIST_NEWTAB',	array(
		''				=>		__('None',				'pz-linkcard' ),
		'1'				=>		__('All Devices',		'pz-linkcard' ),
		'2'				=>		__('Non-mobile devices',	'pz-linkcard' ),
	) );

	define('LIST_USER_AGENT', array(
		'pzlkc'		=>	$this->pz_GetUserAgent('pzlkc' ),
		'mysite'	=>	$this->pz_GetUserAgent('mysite' ),
		''			=>	$this->pz_GetUserAgent('' ),
	) );

	// 定期実行の間隔
	$period_list	= array();
	foreach (wp_get_schedules() as $period_key => $period_value ) {
		$period_list[intval($period_value['interval'] )] = array(
			'key'		=> $period_key,
			'display'	=> $period_value['display'],
		);
	}
	ksort($period_list );
	define('LIST_PERIOD', array('' => __('Do not run', 'pz-linkcard' ) ) + array_column($period_list, 'display', 'key' ) );

	// 1回の定期実行で処理する件数
	define('LIST_PERIOD_NUMBER', array(
		'1'		=> __('1 card', 'pz-linkcard' ),
		'5'		=> __('5 cards', 'pz-linkcard' ),
		'10'	=> __('10 cards', 'pz-linkcard' ),
		'20'	=> __('20 cards', 'pz-linkcard' ),
		'50'	=> __('50 cards', 'pz-linkcard' ),
	) );

	// 引数・変数の設定
	$page				=	'pz-linkcard-settings';						// 設定画面のページ
	if	(isset($_SERVER['REQUEST_METHOD'] ) && $_SERVER['REQUEST_METHOD'] === 'POST' ) {
		check_admin_referer('pz-settings' );
	}
	$action				=	isset($_POST['action'] )					?	sanitize_key(wp_unslash($_POST['action'] ) )					:	null ;
	$submit				=	isset($_POST['submit'] )					?	sanitize_text_field(wp_unslash($_POST['submit'] ) )					:	null ;
	$tab_now			=	isset($_POST['tab-now'] )					?	sanitize_key(wp_unslash($_POST['tab-now'] ) )	:
						(isset($_GET['tab'] )						?	sanitize_key(wp_unslash($_GET['tab'] ) )		:	'pz-error' );
	$scroll_now			=	isset($_POST['scroll-now'] )				?	absint(wp_unslash($_POST['scroll-now'] ) )				:	null ;
	$return_url			=	isset($_POST['return_url'] )				?	esc_url_raw(wp_unslash($_POST['return_url'] ) )	:
						(isset($_GET['return_url'] )				?	esc_url_raw(wp_unslash($_GET['return_url'] ) )	:	'' );
	$return_url			=	$return_url ? wp_validate_redirect($return_url, '' ) : '';
	$submitted_properties = $this->pz_GetSubmittedProperties();

	// 変更の保存ボタンを押したとき
	if	(!$action	&&	$submit ) {
		$action			=	'save-changed';
	}

	// デバッグモード・管理モード
	$debug_mode			=	isset($this->options['debug-mode'] )		?	intval($this->options['debug-mode'] )		:	0 ;
	$admin_mode			=	isset($this->options['admin-mode'] )		?	intval($this->options['admin-mode'] )		:	0 ;
	$develop_mode		=	isset($this->options['develop-mode'] )		?	intval($this->options['develop-mode'] )		:	0 ;
	$menu_error			=	isset($this->options['error-mode'] )		?	intval($this->options['error-mode'] )		:	0 ;
	$menu_multi			=	isset($this->options['multi-mode'] )		?	intval($this->options['multi-mode'] )		:	0 ;
	$menu_initialize	=	isset($this->options['flg-initialize'] )	?	intval($this->options['flg-initialize'] )	:	0 ;
	$inhibit			=	isset($this->options['flg-inhibit'] )		?	intval($this->options['flg-inhibit'] )		:	0 ;

	// 入力値
	$prop		=	null;
	if	(is_array($submitted_properties ) ) {
		$prop		=	array_merge(self::pz_GetDefaultOptions(), is_array($this->options ) ? $this->options : array() );
		foreach	($submitted_properties as $key => $value ) {
			$prop[$key]	=	$value;
		}
		if	(!array_key_exists('enclose-tag', $submitted_properties ) ) {
			$prop['enclose-tag']	=	!empty($this->options['blockquote'] ) ? 'blockquote' : 'div';
		}
		ksort($prop );

		// 管理者モードの解除
		if	(!$prop['debug-mode'] ) {
			$prop['admin-mode']				=	0;
		}
		if	(!$prop['admin-mode'] ) {
			$prop['initialize-exception']	=	0;
		}
	} 

	// 画面入力値で修正
	$debug_mode			=	isset($prop['debug-mode'] )					?	intval($prop['debug-mode'] )				:	$debug_mode ;
	$admin_mode			=	isset($prop['admin-mode'] )					?	intval($prop['admin-mode'] )				:	$admin_mode ;
	$develop_mode		=	isset($prop['develop-mode'] )				?	intval($prop['develop-mode'] )				:	$develop_mode ;
	$menu_error			=	isset($prop['error-mode'] )					?	intval($prop['error-mode'] )				:	$menu_error ;
	$menu_multi			=	isset($prop['multi-mode'] )					?	intval($prop['multi-mode'] )				:	$menu_multi ;
	$menu_initialize	=	isset($prop['flg-initialize'] )				?	intval($prop['flg-initialize'] )			:	$menu_initialize ;
	$inhibit			=	isset($prop['flg-inhibit'] )				?	intval($prop['flg-inhibit'] )				:	$inhibit ;
	if	(!$debug_mode ) {
		$admin_mode	=	0;
	}

	$visible_tabs		=	array(
		'pz-error'			=>		($menu_error			!=	0 ),
		'pz-basic'			=>		true,
		'pz-position'		=>		true,
		'pz-display'		=>		true,
		'pz-letter'			=>		true,
		'pz-external'		=>		true,
		'pz-internal'		=>		true,
		'pz-check'			=>		true,
		'pz-editor'			=>		true,
		'pz-multisite'		=>		($menu_multi			!=	0 ),
		'pz-advanced'		=>		true,
		'pz-etc'			=>		true,
		'pz-initialize'		=>		($menu_initialize		!=	0 ),
		'pz-admin'			=>		($admin_mode			!=	0 ),
	);
	if	(empty($visible_tabs[$tab_now] ) ) {
		$tab_now		=	'pz-basic';
	}
	$pz_tab_active	=	function($name ) use (&$tab_now ) {
		return		($tab_now === $name )	?	' pz-tab-active'	:	'';
	};
	$pz_page_active	=	function($name ) use (&$tab_now ) {
		return		($tab_now === $name )	?	' pz-page-active'	:	'';
	};

	// 暗転（準備中）
	$show_initial_loader	=	$inhibit || (is_string($action ) && strpos($action, 'run-' ) === 0 );
	if	($show_initial_loader ) {
		echo		'<div id="pz-overlay-proc" class="pz-overlay-proc-active" style="display: flex;"><div class="pz-loader"></div></div>';
	} else {
		echo		'<div id="pz-overlay-proc" style="display: none;"><div class="pz-loader"></div></div>';
	}
	if	($scroll_now !== null && is_numeric($scroll_now ) && intval($scroll_now ) > 0 ) {
		echo		'<script>(function(y){if("scrollRestoration" in history){history.scrollRestoration="manual";}var n=0;function r(){window.scrollTo(0,y);if(++n<30&&Math.abs(window.scrollY-y)>2){requestAnimationFrame(r);}}r();document.addEventListener("DOMContentLoaded",r,{once:true});window.addEventListener("load",r,{once:true});})('.intval($scroll_now ).');</script>';
	}

	// マルチサイト
	$is_multisite	=	function_exists('is_multisite' )			?	is_multisite()								:	false ;
	$is_subdomain	=	function_exists('is_subdomain_install' )	?	is_subdomain_install()						:	false ;
	$multi_myid		=	function_exists('get_current_blog_id' )		?	get_current_blog_id()						:	0 ;
	$multi_count	=	0;
	if	($is_multisite ) {
		$menu_multi		=	1;
		$j				=	0;
		for ($i = 1; $i <= 1000; $i++ ) {
			$multi_detail	=	get_blog_details($i );
			if	(!$multi_detail ) {
				break;
			}
			if	(!$multi_detail->deleted ) {
				$j++;
				$multi_count			=	$j;
				$multi[$j]['id']		=	$multi_detail->blog_id;		// ブログID
				$multi[$j]['name']		=	$multi_detail->blogname;	// ブログ名
				$multi[$j]['url']		=	$multi_detail->home;		// ブログURL（Home_URL）
				$multi[$j]['domain']	=	preg_replace('/.*\/\/(.*)/', '$1', $multi_detail->home );	// ドメイン名
			}
		}
	}
	if	(!$is_multisite && $menu_multi &&  (!$debug_mode || !$admin_mode ) ) {
		$menu_multi	=	0;
	}

	// 出力するHTML
	$html_style		=	'';
	$html_plugin	=	'';
	$html_title		=	'';
	$html_input		=	'';
	$html_notice	=	'';
	$html_standard_notice	=	'';

	// スタイルシート再生成の有無
	$flg_style		=	false;			// スタイルシートを再生成するか
	$reset_client_storage	=	false;

	// プラグイン名・バージョン・環境表示
	$html_mode		=	($debug_mode			?	'<span class="pz-infobar-env pz-infobar-env-debug">'.	__('Debug Mode', 'pz-linkcard' ).'</span>'				:	'' ).
						($admin_mode			?	'<span class="pz-infobar-env pz-infobar-env-admin">'.	__('Admin Mode', 'pz-linkcard' ).'</span>'				:	'' ).
						($develop_mode	==	1	?	'<span class="pz-infobar-env pz-infobar-env-develop">'.	__('Development Environment', 'pz-linkcard' ).'</span>'	:	'' ).
						($develop_mode	==	2	?	'<span class="pz-infobar-env pz-infobar-env-product">'.	__('Production Environment', 'pz-linkcard' ).'</span>'	:	'' );

	// ページの見出し表示（設定）
	$page_class		=	' pz-settings';
	$switch_link	=	esc_url($this->cacheman_url );
	$switch_icon	=	'<span class="dashicons dashicons-archive" style="vertical-align: text-bottom;"></span>';
	$switch_label	=	__('Manager', 'pz-linkcard' );
	$html_search	=	'<div id="pz-infobar-search"><div class="pz-infobar-search-box"><span class="dashicons dashicons-search pz-infobar-search-icon" aria-hidden="true"></span><input type="text" id="pz-search-box" class="pz-infobar-search-text" placeholder="'.esc_attr__('Search settings', 'pz-linkcard' ).'" autocomplete="off"><span id="pz-search-status"></span></div><button type="button" id="pz-search-btn" class="pz-infobar-search-button" title="次を検索 F3">'.esc_html__('Find next', 'pz-linkcard' ).'</button><button type="button" id="pz-search-prev-btn" class="pz-infobar-search-button" title="前を検索 SHIFT+F3" disabled>'.esc_html__('Find previous', 'pz-linkcard' ).'</button></div>';
	$html_plugin	=	'<div id="pz-infobar"><div class="pz-infobar-left"><a href="'.esc_url($this->settings_url ).'" class="pz-infobar-plugin-logo"><img src="'.esc_url($this->plugin_dir_url.'img/pz-linkcard_logo.svg' ).'" width="156px" height="28px" alt="'.esc_attr(self::PLUGIN_NAME ).'"></a><span class="pz-infobar-plugin-ver pz-monospace">ver.'.esc_html(PZLKC_PLUGIN_VERSION ).'</span>'.$html_mode.'</div><div class="pz-infobar-right">'.$html_search.'<a href="'.$switch_link.'" class="pz-infobar-switch" title="Pz カード管理画面へ切り替える F4"><span class="pz-infobar-switch-icon">'.$switch_icon.'</span><span class="pz-infobar-switch-label">'.$switch_label.'</span></a></div></div>';
	$title_icon		=	'<span class="dashicons dashicons-admin-generic" style="vertical-align: bottom; width: 32px; height: 32px; font-size: 32px;"></span>';
	$title_label	=	__('Pz-LinkCard Settings', 'pz-linkcard' );
	$help_page		=	self::AUTHOR_URL.'/pz-linkcard-manager';
	$is_dashboard_return	=	$this->pz_IsDashboardWidgetReturnUrl($return_url );
	$dashboard_back_link	=	$return_url
		? '<a class="pz-header-dashboard-back" href="'.esc_url($return_url ).'" title="'.esc_attr($is_dashboard_return ? __('Return to Dashboard', 'pz-linkcard' ) : __('Return to Previous Page', 'pz-linkcard' ) ).'"><span class="dashicons dashicons-exit" aria-hidden="true"></span></a>'
		: '';
	$html_title		=	'<div class="pz-header"><h1>'.$dashboard_back_link.'<span class="pz-header-title"><a class="pz-header-title-link" href="'.esc_url($this->settings_url ).'"><span class="pz-header-title-icon">'.$title_icon.'</span><span class="pz-header-title-text">'.$title_label.'</span></a><a class="pz-help-icon" href="'.$help_page.'" rel="external noopener noreferrer help" referrerpolicy="no-referrer" target="_blank"><img src="'.$this->plugin_dir_url.'img/help.png" width="16" height="16" title="'.__('Help', 'pz-linkcard' ).'" alt="help" /></a></span></h1></div>';

	// POSTする値 INPUT要素
	$temp_param		=
		array(
			'debug-mode'		=>		intval($debug_mode ),
			'admin-mode'		=>		intval($admin_mode ),
			'develop-mode'		=>		intval($develop_mode ),
			'multi-mode'		=>		intval($menu_multi ),
			'tab-now'			=>		esc_attr($tab_now ),
			'scroll-now'		=>		esc_attr($scroll_now ),
			'return_url'		=>		esc_url($return_url ),
		);
	foreach		($temp_param		as	$temp_name => $temp_value ) {
		$html_input	.=	'<input type="hidden" name="'.$temp_name.'" value="'.$temp_value.'" title="'.$temp_name.'" size="4" />';
	}
	// モードによって表示させる
	$html_style		.=	$develop_mode	==	0	?	'.pz-develop-only { display: none; } '	:	'';
	if	($html_style ) {
		$html_style	=	'<style>'.$html_style.'</style>';
	}

	// プラグインのバージョンが違っている
	if	($this->options['plugin-version']	<>	PZLKC_PLUGIN_VERSION ) {
		$html_notice		.=	'<div class="notice notice-info is-dismissible"><p><strong>'.__('The plugin may have been updated.', 'pz-linkcard' ).'</strong></p></div>';
		$flg_style			=	true;
	}

	// 定義漏れチェック
	if	( ($this->options['admin-mode'] ) && ($prop ) && ($action !== 'init-plugin' ) ) {
		$default_check_exceptions	=	array(
			'thumbnail-dir',
			'thumbnail-url',
			'blockquote',
		);
		$default_definitions	=	self::pz_GetOptionDefinitions();
		$checked_prop		=	self::pz_RemoveThisLinkFallback($prop );
		foreach	($default_definitions as $key => $value ) {
			if	(!array_key_exists($key, $checked_prop ) ) {
				$html_notice	.=	'<div class="notice notice-error is-dismissible">'.sprintf(/* translators: 1: missing option key, 2: developer contact link. */ __('The settings data is missing "%1$s".<br>This may be a plugin issue. Please contact the developer. (%2$s)', 'pz-linkcard' ), esc_html($key), '<a href="https://x.com/'. self::AUTHOR_TWITTER .'" target="_blank" rel="external noopener noreferrer" referrerpolicy="no-referrer">@'.self::AUTHOR_TWITTER.'</a>' ).'</div>';
			}
		}
		// foreach	($checked_prop as $key => $value ) {
		// 	if	(in_array($key, $default_check_exceptions, true ) ) {
		// 		continue;
		// 	}
		// 	if	(!array_key_exists($key, $default_definitions ) ) {
		// 		$html_notice	.=	'<div class="notice notice-error is-dismissible">'.sprintf(__('Undefined key "%1$s" in DEFAULTS.<br>It may be a glitch. Please inform the developer. (%2$s)', 'pz-linkcard' ), esc_html($key), '<a href="https://x.com/'. self::AUTHOR_TWITTER .'" target="_blank">'.self::AUTHOR_TWITTER.'</a>' ).'</div>';
		// 	}
		// }
	}

	// アクションの指示があったとき
	if	($action ) {
		switch	($action ) {
		case	'save-changed':								// 変更を保存ボタン
			$flg_change			=	false;
			if	(is_array($submitted_properties ) ) {
				$prop	=	array_merge(self::pz_GetDefaultOptions(), is_array($this->options ) ? $this->options : array() );
				foreach	($submitted_properties as $key => $value ) {
					$prop[$key]	=	$value;
					if	(array_key_exists($key, $this->options ) ) {
						if	($value		!==	$this->options[$key] ) {
							$flg_change	=	true;			// 変更あり
						}
					}
				}
				if (($prop['user-agent'] ?? 'pzlkc') === '') {
					$browser_user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : '';
					if ($browser_user_agent !== ($this->options['user-agent-text'] ?? '')) {
						$flg_change = true;
					}
					$prop['user-agent-text'] = $browser_user_agent;
				}
				unset($prop['url-length'], $this->options['url-length'], $prop['blockquote'], $this->options['blockquote'] );
			} else {
				$html_notice	.=	'<div class="notice notice-error is-dismissible"><p><strong>'.__('No settings data was received. Please contact the developer if this problem persists.', 'pz-linkcard' ).'</strong></p></div>';
			}
			
			// パラメーターに変更があった場合
			if	($flg_change ) {
				$this->options			=	$prop;
				$flg_error				=	false;						// エラーの有無
				require_once ('pz-linkcard-settings-validate.php' );	// 値の検証
				if	(!$flg_error ) {
					$result	=	$this->pz_SaveOptions();				// オプションの更新
					if	($result ) {
						$settings_saved_date	=	!empty($this->options['saved-date'] ) ? '（'.esc_html(gmdate('Y/m/d H:i:s', $this->options['saved-date'] ) ).'）' : '';
						$html_notice	.=	'<div class="notice notice-success is-dismissible"><p><strong>'.__('Successfully saved the settings.', 'pz-linkcard' ).$settings_saved_date.'</strong></p></div>';
					} else {
						if	(function_exists('wp_cache_delete' ) ) {
							wp_cache_delete(self::OPTION_NAME, 'options' );
							wp_cache_delete('alloptions', 'options' );
						}
						global	$wpdb;
						$saved_value	=	$wpdb->get_var($wpdb->prepare("SELECT option_value FROM %i WHERE option_name = %s LIMIT 1", $wpdb->options, self::OPTION_NAME) );
						$saved_options	=	($saved_value !== null ) ? maybe_unserialize($saved_value ) : array();
						if	($saved_options != $this->options ) {
							$save_debug = $GLOBALS['pz_lkc_option_save_debug'] ?? array();
							$db_error = trim((string) ($save_debug['direct_write_error'] ?? $wpdb->last_error));
							$diagnostic = 'WP update='.wp_json_encode($save_debug['update_option_result'] ?? null).'; direct DB write='.wp_json_encode($save_debug['direct_write_result'] ?? null).'; option row exists='.(!empty($save_debug['option_exists']) ? 'yes' : 'no').'; submitted/saved keys='.($save_debug['submitted_keys'] ?? '?').'/'.($save_debug['saved_keys'] ?? '?').'; DB error='.($db_error !== '' ? $db_error : __('none', 'pz-linkcard'));
							$html_notice .= '<div class="notice notice-error is-dismissible"><p><strong>'.__('Failed to save the settings.', 'pz-linkcard').'</strong><br><code>'.esc_html($diagnostic).'</code></p></div>';
						} else {
							$html_notice	.=	'<div class="notice notice-info is-dismissible"><p><strong>'.__('The settings have not changed.', 'pz-linkcard' ).'</strong></p></div>';
						}
					}
				}
			} elseif (null !== $submitted_properties ) {
				$html_notice	.=	'<div class="notice notice-info is-dismissible"><p><strong>'.__('The settings have not changed.', 'pz-linkcard' ).'</strong></p></div>';
			}
			if (is_array($submitted_properties) && empty($flg_error) && !empty($this->options['flg-compress-js'])) {
				$this->pz_SetJavaScript($js_compressed_count);
			}
			$flg_style			=	true;				// スタイルシートの再生成
			break;

		case	'init-plugin':							// プラグインの再起動
			$this->activate_now	=	false;
			$this->hook_activate();
			$flg_style			=	true;				// スタイルシートの再生成
			break;

		case	'init-format':
			$result		=	$this->pz_InitializeFormatOptions();
			if	($result ) {
				$flg_style		=	true;
				$prop		=	$this->options;
				$html_notice	.=	'<div class="notice notice-success is-dismissible"><p><strong>'.__('Successfully initialized the formatting settings.', 'pz-linkcard' ).'</strong></p></div>';
			} else {
				$html_notice	.=	'<div class="notice notice-error is-dismissible"><p><strong>'.__('Failed to initialize the formatting settings.', 'pz-linkcard' ).'</strong></p></div>';
			}
			break;

		case	'init-settings':						// 設定の初期化
			// 保存済みの値ではなく、実行時に画面で選択されている状態を優先する
			$this->options['initialize-exception']	=	!empty($prop['initialize-exception'] ) ? 1 : 0;
			if	($this->options['initialize-exception'] ) {
				foreach	(array('debug-mode', 'admin-mode' ) as $mode_name ) {
					$this->options[$mode_name]	=	!empty($prop[$mode_name] ) ? 1 : 0;
				}
			}
			$result		=	$this->pz_InitializeOptions();
			delete_user_meta(get_current_user_id(), 'pz_lkc_cacheman_columns' );
			delete_user_meta(get_current_user_id(), 'pz_lkc_cacheman_per_page' );
			$reset_client_storage	=	true;
			if	($result ) {
				// 表示オプションも初期化後の値で直ちに描画する
				$debug_mode		=	intval($this->options['debug-mode'] );
				$admin_mode		=	intval($this->options['admin-mode'] );
				$develop_mode	=	intval($this->options['develop-mode'] );
				$menu_error		=	intval($this->options['error-mode'] );
				$menu_multi		=	intval($this->options['multi-mode'] );
				$menu_initialize =	intval($this->options['flg-initialize'] );
				$html_style		=	'';
				$html_style		.=	$develop_mode	== 0 ? '.pz-develop-only { display: none; } ' : '';
				$html_style		=	$html_style ? '<style>'.$html_style.'</style>' : '';
				$flg_style		=	true;				// スタイルシートの再生成
				$prop		=	$this->options;
				$html_notice	.=	'<div class="notice notice-success is-dismissible"><p><strong>'.__('Successfully initialized the settings.', 'pz-linkcard' ).'</strong></p></div>';
			} else {
				$html_notice	.=	'<div class="notice notice-error is-dismissible"><p><strong>'.__('Failed to initialize the settings.', 'pz-linkcard' ).'</strong></p></div>';
			}
			break;

		case	'delete-expired-click-logs':
			$deleted	= $this->pz_DeleteExpiredClickLogs();
			$deleted_count	= intval($deleted['expired'] ) + intval($deleted['orphaned'] );
			$html_notice	.= '<div class="notice notice-success is-dismissible"><p><strong>'.sprintf(/* translators: Formatted count of the items or units named in this message. */ esc_html__('Deleted %s detailed click logs.', 'pz-linkcard' ), esc_html(number_format_i18n($deleted_count ) ) ).'</strong></p></div>';
			$flg_style	= false;
			break;

		case	'delete-all-click-logs':
			$deleted_count	= $this->pz_DeleteAllClickLogs();
			if	($deleted_count === false ) {
				$html_notice	.= '<div class="notice notice-error is-dismissible"><p><strong>'.esc_html__('Failed to delete detailed click logs.', 'pz-linkcard' ).'</strong></p></div>';
			} else {
				$html_notice	.= '<div class="notice notice-success is-dismissible"><p><strong>'.sprintf(/* translators: Formatted count of the items or units named in this message. */ esc_html__('Deleted %s detailed click logs.', 'pz-linkcard' ), esc_html(number_format_i18n($deleted_count ) ) ).'</strong></p></div>';
			}
			$flg_style	= false;
			break;

		case	'delete-all-card-table-rows':
			if	(empty($_POST['confirm-delete-card-table'] ) ) {
				$html_notice	.= '<div class="notice notice-error is-dismissible"><p><strong>'.esc_html__('Please confirm that deleted LinkCard data cannot be restored.', 'pz-linkcard' ).'</strong></p></div>';
				break;
			}
			global	$wpdb;
			$deleted_count	= $wpdb->query($wpdb->prepare("DELETE FROM %i", $this->db_card));
			if	(false === $deleted_count ) {
				$html_notice	.= '<div class="notice notice-error is-dismissible"><p><strong>'.esc_html__('Failed to delete all LinkCard data.', 'pz-linkcard' ).'</strong></p></div>';
			} else {
				$html_notice	.= '<div class="notice notice-success is-dismissible"><p><strong>'.sprintf(/* translators: Formatted count of the items or units named in this message. */ esc_html__('Deleted %s LinkCard records.', 'pz-linkcard' ), esc_html(number_format_i18n($deleted_count ) ) ).'</strong></p></div>';
			}
			$flg_style	= false;
			break;

		case	'delete-invalid-click-records':
			global	$wpdb;
			$deleted_count = $wpdb->query($wpdb->prepare("DELETE click_log FROM %i AS click_log WHERE NOT EXISTS (SELECT 1 FROM %i AS card WHERE card.url_key = click_log.url_key)", $this->db_click, $this->db_card));
			if	(false === $deleted_count ) {
				$html_notice .= '<div class="notice notice-error is-dismissible"><p><strong>'.esc_html__('Failed to delete invalid click records.', 'pz-linkcard' ).'</strong></p></div>';
			} else {
				$html_notice .= '<div class="notice notice-success is-dismissible"><p><strong>'.sprintf(/* translators: Formatted count of the items or units named in this message. */ esc_html__('Deleted %s invalid click records.', 'pz-linkcard' ), esc_html(number_format_i18n($deleted_count ) ) ).'</strong></p></div>';
			}
			$flg_style = false;
			break;

		case	'delete-all-click-table-rows':
			if	(empty($_POST['confirm-delete-click-table'] ) ) {
				$html_notice	.= '<div class="notice notice-error is-dismissible"><p><strong>'.esc_html__('Please confirm that deleted click data cannot be restored.', 'pz-linkcard' ).'</strong></p></div>';
				break;
			}
			global	$wpdb;
			$deleted_count	= $wpdb->query($wpdb->prepare("DELETE FROM %i", $this->db_click));
			if	(false === $deleted_count ) {
				$html_notice	.= '<div class="notice notice-error is-dismissible"><p><strong>'.esc_html__('Failed to delete all click data.', 'pz-linkcard' ).'</strong></p></div>';
			} else {
				$html_notice	.= '<div class="notice notice-success is-dismissible"><p><strong>'.sprintf(/* translators: Formatted count of the items or units named in this message. */ esc_html__('Deleted %s click records.', 'pz-linkcard' ), esc_html(number_format_i18n($deleted_count ) ) ).'</strong></p></div>';
			}
			$flg_style	= false;
			break;

		case	'delete-all-image-cache':
			if	(empty($_POST['confirm-delete-image-cache'] ) ) {
				$html_notice	.= '<div class="notice notice-error is-dismissible"><p><strong>'.esc_html__('Please confirm that deleted image cache files cannot be restored.', 'pz-linkcard' ).'</strong></p></div>';
				break;
			}
			$delete_result	= $this->pz_DeleteUploadDirectoryFiles(PZLKC_DIR_CACHE );
			if	(!$delete_result['valid'] ) {
				$html_notice	.= '<div class="notice notice-error is-dismissible"><p><strong>'.esc_html__('The image cache directory is not configured or does not exist.', 'pz-linkcard' ).'</strong></p></div>';
			} elseif ($delete_result['failed'] > 0 ) {
				$html_notice	.= '<div class="notice notice-error is-dismissible"><p><strong>'.sprintf(/* translators: Formatted count of the items or units named in this message. */ esc_html__('Deleted %1$s image cache files. Failed to delete %2$s files.', 'pz-linkcard' ), esc_html(number_format_i18n($delete_result['deleted'] ) ), esc_html(number_format_i18n($delete_result['failed'] ) ) ).'</strong></p></div>';
			} else {
				$html_notice	.= '<div class="notice notice-success is-dismissible"><p><strong>'.sprintf(/* translators: Formatted count of the items or units named in this message. */ esc_html__('Deleted %s image cache files.', 'pz-linkcard' ), esc_html(number_format_i18n($delete_result['deleted'] ) ) ).'</strong></p></div>';
			}
			$flg_style	= false;
			break;

		case	'clear-error':
			$flg_style			=	false;
			$menu_error			=	false;
			$tab_now			=	'pz-basic';
			$saved_options		=	get_option(self::OPTION_NAME, array() );
			if	(!is_array($saved_options ) ) {
				$saved_options	=	array();
			}
			$saved_options['error-mode']	=	null;
			$result				=	update_option(self::OPTION_NAME, $saved_options );
			$this->options		=	$saved_options;
			if	(!$result && get_option(self::OPTION_NAME, array() ) !== $saved_options ) {
				$html_notice	.=	'<div class="notice notice-error is-dismissible"><p><strong>'.__('Failed to reset the error condition.', 'pz-linkcard' ).'</strong></p></div>';
			}
			break;

		case	'run-pz_linkcard_check':
			$flg_style			=	false;
			break;

		case	'run-pz_linkcard_alive':
			$flg_style			=	false;
			break;

		case	'run-pz_linkcard_click_cleanup':
			$flg_style			=	false;
			break;

		default:

		}
	}

	// プレビュー状態を設定保存時にも保持する
	foreach		(array(
		'preview-mode', 'preview-restore-mode',
		'preview-left', 'preview-top', 'preview-width', 'preview-height',
		'preview-two-cards',
		'preview-window-left', 'preview-window-top', 'preview-window-width', 'preview-window-height',
		'preview-docked-width', 'preview-docked-height', 'preview-last-bottom-docked-height',
		'preview-right-docked-width', 'preview-left-docked-width',
	) as $temp_name ) {
		$temp_value		=	array_key_exists($temp_name, $this->options ) ? $this->options[$temp_name] : null;
		$html_input		.=	'<input type="hidden" name="properties['.$temp_name.']" value="'.esc_attr($temp_value ?? '' ).'" data-pz-preview-state="'.esc_attr($temp_name ).'" />';
	}

	// スタイルシート生成
	if	($flg_style ) {
		$result		=	$this->pz_SetStyle('style', $css_compressed_count);
		switch		($result ) {
		case	1:
			$style_file		=	PZLKC_DIR_STYLE.'style.css';
			$style_date		=	file_exists($style_file ) ? filemtime($style_file ) : null;
			$saved_date		=	($action == 'save-changed' && !empty($style_date ) ) ? '（'.esc_html(wp_date('Y/m/d H:i:s', $style_date ) ).'）' : '';
			$html_notice	.=	'<div class="notice notice-success is-dismissible"><p><strong>'.__('Updated the appearance of the LinkCard.', 'pz-linkcard').$saved_date.'</strong></p></div>';
			break;
		case	2:
			$html_notice	.=	'<div class="notice notice-error is-dismissible"><p><strong>'.__('Failed to save the CSS file.', 'pz-linkcard').'</strong></p></div>';
			break;
		case	9:
			$html_notice	.=	'<div class="notice notice-error is-dismissible"><p><strong>'.__('Failed to load the CSS template.', 'pz-linkcard').'</strong></p></div>';
		default:
		}
	}
	if ($action === 'save-changed') {
		if (!empty($css_compressed_count)) {
			/* translators: %s: Number of CSS files compressed. */
			$message = sprintf(__('Compressed %s CSS files.', 'pz-linkcard'), number_format_i18n($css_compressed_count));
			$html_notice .= '<div class="notice notice-success is-dismissible"><p><strong>'.esc_html($message).'</strong></p></div>';
		}
		if (!empty($js_compressed_count)) {
			/* translators: %s: Number of JavaScript files compressed. */
			$message = sprintf(__('Compressed %s JS files.', 'pz-linkcard'), number_format_i18n($js_compressed_count));
			$html_notice .= '<div class="notice notice-success is-dismissible"><p><strong>'.esc_html($message).'</strong></p></div>';
		}
	}
	if	($reset_client_storage ) {
		echo '<script>(function(){try{Object.keys(window.localStorage).forEach(function(key){if(key.indexOf("pz-linkcard-")===0){window.localStorage.removeItem(key);}});}catch(e){}})();</script>';
	}

	// 記述エラー（保存処理後の設定値で表示を判定）
	if	($this->options['error-mode'] ) {
		if	(!$this->options['error-mode-hide'] ) {
			$error_url		=	$this->options['error-url'];
			$html_standard_notice	.=	'<div class="notice notice-error is-dismissible pz-lkc-error-mode-notice"><p><strong>'.self::PLUGIN_NAME.': '.__('Invalid URL parameter in ', 'pz-linkcard' ).'<a href="'.esc_url($error_url ).'#lkc-error" target="_blank" rel="external noopener noreferrer" referrerpolicy="no-referrer">'.esc_html($this->pz_DecodeURL($error_url ) ).'</a></strong><br>'.__('*', 'pz-linkcard' ).' '.__('You can dismiss this message from <a href="./options-general.php?page=pz-linkcard-settings&tab=pz-error#pz-error-reset-settings">the settings screen</a>.', 'pz-linkcard' ).'</p></div>';
		}
	}

	global	$wpdb;
	$option_id	=	$wpdb->get_var($wpdb->prepare("SELECT option_id FROM %i WHERE option_name = %s LIMIT 1", $wpdb->options, self::OPTION_NAME) );
	if	(!$option_id ) {
		$html_notice	.=	'<div class="notice notice-warning is-dismissible"><p><strong>'.esc_html(self::PLUGIN_NAME).': '.esc_html__('Settings option was not found in the database.', 'pz-linkcard' ).'</strong><br>'.
			esc_html__('Option name', 'pz-linkcard' ).': <code>'.esc_html(self::OPTION_NAME).'</code><br>'.
			esc_html__('Table', 'pz-linkcard' ).': <code>'.esc_html($wpdb->options).'</code>'.
			(!empty($GLOBALS['pz_lkc_option_error'] ) ? '<br>'.esc_html__('Database error', 'pz-linkcard' ).': <code>'.esc_html($GLOBALS['pz_lkc_option_error'] ).'</code>' : '' ).
			'</p></div>';
	}

	// ぽぽづれ。のURL
	$pz_url			=	self::AUTHOR_URL;
	$pz_url_info	=	$this->Pz_GetURLInfo($pz_url );
	$pz_domain		=	$pz_url_info['domain'];				// ドメイン名
	$pz_domain_url	=	$pz_url_info['domain_url'];			// ドメインURL

	// Pz-LinkCardのURL
	$plugin_url			=	self::AUTHOR_URL.self::PLUGIN_PATH;

	// HELPアイコン
	$help_open			=	'&nbsp;<a href="'.$pz_url.'/pz-linkcard/pz-linkcard-settings-';
	$help_close			=	'" rel="external noopener noreferrer help" referrerpolicy="no-referrer" target="_blank"><img src="'.$this->plugin_dir_url.'img/help.png" class="pz-help-icon" title="'.__('Help', 'pz-linkcard' ).'" alt="help"></a>';

	// 各種ロゴ
	$logo_pz		=	'<img src="'.$this->plugin_dir_url.'img/icon_popozure.ico"    width="16" height="16" alt="'.__('Popozure Logo',		'pz-linkcard' ).'">';
	$logo_pz_lkc	=	'<img src="'.$this->plugin_dir_url.'img/icon-pz-linkcard.png" width="16" height="16" alt="'.__('Pz-LinkCard Logo',	'pz-linkcard' ).'">';
	$logo_pz3		=	'<img src="'.$this->plugin_dir_url.'img/icon_pz3.png"         width="16" height="16" alt="'.__('Pz-LinkCard3 Logo',	'pz-linkcard' ).'">';
	$logo_wp		=	'<img src="'.$this->plugin_dir_url.'img/icon_WordPress.png"   width="16" height="16" alt="'.__('WordPress.org Logo','pz-linkcard' ).'">';
	$logo_tw		=	'<img src="'.$this->plugin_dir_url.'img/icon_tw.png"          width="16" height="16" alt="'.__('Twitter Logo',		'pz-linkcard' ).'">';
	$logo_x			=	'<img src="'.$this->plugin_dir_url.'img/icon_x.png"           width="16" height="16" alt="'.__('X Logo',			'pz-linkcard' ).'">';
	$logo_az		=	'<img src="'.$this->plugin_dir_url.'img/icon_amazon.png"      width="16" height="16" alt="'.__('Amazon Logo',		'pz-linkcard' ).'">';

	// 修正履歴
	$html_preview	=	'';
	if	(!array_key_exists('flg-preview', $this->options ) || !empty($this->options['flg-preview'] ) ) {
		$preview_css		=	'';
		$preview_css_file	=	PZLKC_DIR_STYLE.'preview.css';
		if	(file_exists($preview_css_file ) ) {
			$preview_css	=	file_get_contents($preview_css_file );
		}
		$preview_mode	=	$this->options['preview-mode'] ?? 'icon';
		$preview_two_cards	=	!empty($this->options['preview-two-cards'] );
		$preview_class	=	$preview_two_cards ? ' pz-settings-preview-two-cards' : '';
		$preview_style	=	'';
		if	(in_array($preview_mode, array('window', 'right', 'left', 'docked' ), true ) ) {
			$preview_class	.=	' pz-settings-preview-ready';
			if ($preview_mode === 'left') {
                $preview_class .= ' pz-settings-preview-docked pz-settings-preview-docked-left';
                $left_width = max(180, absint($this->options['preview-left-docked-width'] ?? 240));
                $preview_style = 'left:var(--pz-overlay-left,160px);right:auto;top:calc(var(--wp-admin--admin-bar--height, 32px) + 40px);bottom:0;width:'.$left_width.'px;height:auto;max-height:none;';
            } elseif ($preview_mode === 'right') {
				$preview_class	.=	' pz-settings-preview-docked pz-settings-preview-docked-right';
				$right_width		= max(180, absint($this->options['preview-right-docked-width'] ?? 180 ) );
				if	($right_width > 0 ) {
					$preview_style	=	'left:auto;right:0;top:calc(var(--wp-admin--admin-bar--height, 32px) + 40px);bottom:0;width:'.$right_width.'px;height:auto;max-height:none;';
				}
			} elseif	($preview_mode === 'docked' ) {
				$preview_class	.=	' pz-settings-preview-docked';
				$docked_height	= absint($this->options['preview-docked-height'] ?? $this->options['preview-last-bottom-docked-height'] ?? 0 );
				if	($docked_height > 0 ) {
					$preview_style	=	'left:160px;right:0;top:auto;bottom:0;width:calc(100vw - 160px);height:'.$docked_height.'px;max-height:none;';
				}
			} else {
				$window_left	=	$this->options['preview-window-left'] ?? null;
				$window_top		=	$this->options['preview-window-top'] ?? null;
				$window_width	=	$this->options['preview-window-width'] ?? null;
				$window_height	=	$this->options['preview-window-height'] ?? null;
				if	($window_left !== null && $window_top !== null && $window_width !== null && $window_height !== null ) {
					$preview_style	=	'left:'.intval($window_left).'px;top:'.intval($window_top).'px;right:auto;bottom:auto;width:'.max(240, absint($window_width) ).'px;height:'.max(100, absint($window_height) ).'px;max-height:none;';
				}
			}
		}

		$preview_cards = array();
		$preview_items = '';
		foreach (array('ex', 'in') as $preview_prefix) {
			for ($preview_index = 1; $preview_index <= 2; $preview_index++) {
				$preview_slot = count($preview_cards);
				$preview_card = $this->pz_GetSettingsPreviewCard($preview_prefix, $preview_index);
				$preview_cards[] = $preview_card;
				if ($preview_index === 2 && !$preview_two_cards) {
					continue;
				}
				$preview_items .= '<div class="pz-settings-preview-item'.($preview_index === 2 ? ' pz-settings-preview-extra' : '').'" data-pz-preview-slot="'.$preview_slot.'">'.$preview_card.'</div>';
			}
		}

		$html_preview	=	'<style id="pz-linkcard-preview-css" type="text/css">'.$preview_css.'</style>'.
							'<section class="pz-settings-preview-window'.$preview_class.'"'.($preview_style ? ' style="'.esc_attr($preview_style ).'"' : '' ).' role="dialog" aria-labelledby="pz-settings-preview-title">'.
							'<div class="pz-settings-preview-handle" data-pz-preview-handle>'.
							'<span id="pz-settings-preview-title" class="pz-settings-preview-title">'.esc_html__('Preview', 'pz-linkcard' ).'</span>'.
							'<span class="pz-settings-preview-controls">'.
							'<button type="button" class="pz-settings-preview-button" data-pz-preview-mode data-no-overlay="1" aria-label="'.esc_attr__('Dock preview bottom', 'pz-linkcard' ).'"><img src="'.esc_url($this->plugin_dir_url.'img/preview-dock-bottom.svg' ).'" width="16" height="16" alt="" /></button>'.
							'<button type="button" class="pz-settings-preview-button" data-pz-preview-mode-secondary data-no-overlay="1" aria-label="'.esc_attr__('Dock preview right', 'pz-linkcard' ).'"><img src="'.esc_url($this->plugin_dir_url.'img/preview-dock-right.svg' ).'" width="16" height="16" alt="" /></button>'.
							'<button type="button" class="pz-settings-preview-button" data-pz-preview-mode-left data-no-overlay="1" aria-label="'.esc_attr__('Dock preview left', 'pz-linkcard' ).'"><img src="'.esc_url($this->plugin_dir_url.'img/preview-dock-left.svg' ).'" width="16" height="16" alt="" /></button>'.
							'<button type="button" class="pz-settings-preview-button" data-pz-preview-close data-no-overlay="1" aria-label="'.esc_attr__('Close preview', 'pz-linkcard' ).'"><img src="'.esc_url($this->plugin_dir_url.'img/preview-close.svg' ).'" width="16" height="16" alt="" /></button>'.
							'</span>'.
							'</div>'.
							'<div class="pz-settings-preview-body">'.
							'<div class="pz-settings-preview-palette">'.
							'<button type="button" class="pz-settings-preview-background pz-settings-preview-background-white" data-pz-preview-background="white" aria-label="'.esc_attr__('White background', 'pz-linkcard' ).'" title="'.esc_attr__('White background', 'pz-linkcard' ).'"></button>'.
							'<button type="button" class="pz-settings-preview-background pz-settings-preview-background-gray" data-pz-preview-background="gray" aria-label="'.esc_attr__('Gray background', 'pz-linkcard' ).'" title="'.esc_attr__('Gray background', 'pz-linkcard' ).'"></button>'.
							'<button type="button" class="pz-settings-preview-background pz-settings-preview-background-black" data-pz-preview-background="black" aria-label="'.esc_attr__('Black background', 'pz-linkcard' ).'" title="'.esc_attr__('Black background', 'pz-linkcard' ).'"></button>'.
							'<button type="button" class="pz-settings-preview-background pz-settings-preview-background-red" data-pz-preview-background="red" aria-label="'.esc_attr__('Red background', 'pz-linkcard' ).'" title="'.esc_attr__('Red background', 'pz-linkcard' ).'"></button>'.
							'<button type="button" class="pz-settings-preview-background pz-settings-preview-background-green" data-pz-preview-background="green" aria-label="'.esc_attr__('Green background', 'pz-linkcard' ).'" title="'.esc_attr__('Green background', 'pz-linkcard' ).'"></button>'.
							'<button type="button" class="pz-settings-preview-background pz-settings-preview-background-blue" data-pz-preview-background="blue" aria-label="'.esc_attr__('Blue background', 'pz-linkcard' ).'" title="'.esc_attr__('Blue background', 'pz-linkcard' ).'"></button>'.
							'<button type="button" class="pz-settings-preview-background pz-settings-preview-background-rectangles" data-pz-preview-background="rectangles" aria-label="'.esc_attr__('Rectangle pattern background', 'pz-linkcard' ).'" title="'.esc_attr__('Rectangle pattern background', 'pz-linkcard' ).'"></button>'.
							'<button type="button" class="pz-settings-preview-background pz-settings-preview-background-diagonal" data-pz-preview-background="diagonal" aria-label="'.esc_attr__('Diagonal pattern background', 'pz-linkcard' ).'" title="'.esc_attr__('Diagonal pattern background', 'pz-linkcard' ).'"></button>'.
							'<button type="button" class="pz-settings-preview-background pz-settings-preview-background-crosshatch" data-pz-preview-background="crosshatch" aria-label="'.esc_attr__('Crosshatch pattern background', 'pz-linkcard' ).'" title="'.esc_attr__('Crosshatch pattern background', 'pz-linkcard' ).'"></button>'.
							'</div>'.
							'<div class="pz-settings-preview-list" data-pz-preview-cards="'.esc_attr(wp_json_encode($preview_cards)).'">'.$preview_items.'</div>'.
							'<label class="pz-settings-preview-two-cards-control"><input type="checkbox" data-pz-preview-two-cards data-no-overlay="1"'.checked($preview_two_cards, true, false).' /> '.esc_html__('Show two cards for each type', 'pz-linkcard' ).'</label>'.
							'</div>'.
							'</section>';
	}

	$changelog		=	'';
	$changelog_limit	=	(function_exists('wp_is_mobile' ) && wp_is_mobile() ) ? 3 : 10;
	$changelog_file = $this->plugin_dir_path.'/readme.txt';
	if (!is_readable($changelog_file)) {
		$legacy_changelog_file = $this->plugin_dir_path.'/changelog.old';
		$changelog_file = is_readable($legacy_changelog_file) ? $legacy_changelog_file : '';
	}
	if ($changelog_file !== '') {
		$changelog = file_get_contents($changelog_file);
	}
	if (false !== $changelog && $changelog !== '') {
		$changelog	=	str_replace(array("\r\n", "\r" ), "\n", $changelog );	// 改行コードを統一
		$changelog_pattern	=	'/^== Changelog ==\s*(?<entries>(?:^= [^=\r\n]+ =\s*(?:(?!^= [^=\r\n]+ =|^== ).*\R?)*){1,'.$changelog_limit.'})/m';
		preg_match($changelog_pattern, $changelog, $m );
		$changelog	=	$m['entries'] ?? '';
		$changelog	=	trim($changelog );
		$changelog	=	esc_html($changelog );
		$changelog	=	preg_replace('/^\* (.*)$/mi',				'<span class="pz-log-ja">*&ensp;$1</span>',								$changelog);	// 日本語文の行のインデント調整
		$changelog	=	preg_replace('/^  (.*)$/mi',				'<span class="pz-log-en">&ensp;&ensp;$1</span>',						$changelog);	// 英文の行のインデント調整
		$changelog	=	preg_replace('/= (.*) =\n/i',				'<h4>'.__('Version', 'pz-linkcard' ).' $1</h4>',						$changelog);	// バージョン番号の表記調整

		$changelog	=	preg_replace('/\[added\]\s*/i',				'<span class="pz-log-added">Added</span>&ensp;',						$changelog);	// 追加
		$changelog	=	preg_replace('/\[fixed\]\s*/i',				'<span class="pz-log-fixed">Fixed</span>&ensp;',						$changelog);	// 修正
		$changelog	=	preg_replace('/\[modified\]\s*/i',			'<span class="pz-log-modified">Modified</span>&ensp;',					$changelog);	// 変更
		$changelog	=	preg_replace('/\[removed\]\s*/i',			'<span class="pz-log-removed">Removed</span>&ensp;',					$changelog);	// 修正
		$changelog	=	preg_replace('/\[tested\]\s*/i',			'<span class="pz-log-tested">Tested</span>&ensp;',						$changelog);	// テスト
		$changelog	=	preg_replace('/\[pending\]\s*/i',			'<span class="pz-log-pending">Pending</span>&ensp;',					$changelog);	// 保留事項

		$changelog	=	preg_replace('/&ensp;&ensp;added:\s*/i',	'&ensp;&ensp;<span class="pz-log-added">Added</span>&ensp;',			$changelog);	// 追加
		$changelog	=	preg_replace('/&ensp;&ensp;fixed:\s*/i',	'&ensp;&ensp;<span class="pz-log-fixed">Fixed</span>&ensp;',			$changelog);	// 修正
		$changelog	=	preg_replace('/&ensp;&ensp;modified:\s*/i',	'&ensp;&ensp;<span class="pz-log-modified">Modified</span>&ensp;',		$changelog);	// 変更
		$changelog	=	preg_replace('/&ensp;&ensp;removed:\s*/i',	'&ensp;&ensp;<span class="pz-log-removed">Removed</span>&ensp;',		$changelog);	// 修正
		$changelog	=	preg_replace('/&ensp;&ensp;tested:\s*/i',	'&ensp;&ensp;<span class="pz-log-tested">Tested</span>&ensp;',			$changelog);	// テスト
		$changelog	=	preg_replace('/&ensp;&ensp;pending:\s*/i',	'&ensp;&ensp;<span class="pz-log-pending">Pending</span>&ensp;',		$changelog);	// テスト
		$changelog	=	preg_replace('/\[Pz3\]*/i',					$logo_pz3,																$changelog);	// テスト
		$changelog	=	preg_replace('/（Thanks\s+(?:(.*?)\s+)?@([^\s）]+)\s+on x\.com）/iu',				'<a href="https://x.com/$2" class="pz-thx" rel="external noopener noreferrer" referrerpolicy="no-referrer" target="_blank">'.						'Thanks<span class="pz-thx-name">$1</span>'.$logo_x. '<span class="pz-thx-account">@$2</span></a>', $changelog);
		$changelog	=	preg_replace('/（Thanks\s+(?:(.*?)\s+)?@([^\s）]+)\s+on twitter\.com）/iu',			'<a href="https://twitter.com/$2" class="pz-thx" rel="external noopener noreferrer" referrerpolicy="no-referrer" target="_blank">'.					'Thanks<span class="pz-thx-name">$1</span>'.$logo_tw.'<span class="pz-thx-account">@$2</span></a>', $changelog);
		$changelog	=	preg_replace('/（Thanks\s+(?:(.*?)\s+)?@([^\s）]+)\s+on wordpress\.org）/iu',		'<a href="https://wordpress.org/support/users/$2" class="pz-thx" rel="external noopener noreferrer" referrerpolicy="no-referrer" target="_blank">'.	'Thanks<span class="pz-thx-name">$1</span>'.$logo_wp.'<span class="pz-thx-account">@$2</span></a>', $changelog);
		$changelog	=	preg_replace('/（Thanks\s+(?:(.*?)\s+)?(#[^\s）]+)\s+on popozure\.info）/iu',		'<a href="'.$pz_url.'" class="pz-thx" rel="external noopener noreferrer" referrerpolicy="no-referrer" target="_blank">'.								'Thanks<span class="pz-thx-name">$1</span>'.$logo_pz.'<span class="pz-thx-account">$2</span></a>', $changelog);
		$changelog	=	str_replace("\r\n",		'<br>',	$changelog );															// 改行をBRタグに変換
		$changelog	=	str_replace("\r",		'<br>',	$changelog );															// 改行をBRタグに変換
		$changelog	=	str_replace("\n",		'<br>',	$changelog );															// 改行をBRタグに変換
		$changelog	=	'<div class="pz-basic-changelog">'.$changelog.'</div>';
	}

	// カスタムフィールドの一覧
	global	$wpdb;
	$meta_keys = $wpdb->get_col("SELECT DISTINCT meta_key FROM $wpdb->postmeta WHERE SUBSTRING(meta_key, 1, 1 ) <> '_'");
	$meta_list = array('' => '' );
	foreach ($meta_keys as $meta_key ) {
		$meta_list[$meta_key] = $meta_key;
	}
	ksort($meta_list );

	// プロパティーズにコピー
	if	($action !== 'clear-error' || !is_array($prop ) ) {
		$prop		=	$this->options;
	}
	if	($action === 'clear-error' ) {
		$prop['error-mode']	=	null;
	}
	if	(!array_key_exists('enclose-tag', $prop ) ) {
		$prop['enclose-tag']	=	!empty($prop['blockquote'] ) ? 'blockquote' : 'div';
	}

	$show_error			=	($menu_error		==	0	?	'style="display: none;"' : '' );
	$show_basic			=	'';
	$show_position		=	'';
	$show_display		=	'';
	$show_letter		=	'';
	$show_external		=	'';
	$show_internal		=	'';
	$show_check			=	'';
	$show_editor		=	'';
	$show_multisite		=	($menu_multi		==	0	?	'style="display: none;"' : '' );
	$show_advanced		=	'';
	$show_etc			=	'';
	$show_initialize	=	($menu_initialize	==	0	?	'style="display: none;"' : '' );
	$show_admin			=	($admin_mode		==	0	?	'style="display: none;"' : '' );


	// 画面描画
	echo	wp_kses($html_style, array('style' => array() ) );
	$settings_allowed_html	=	wp_kses_allowed_html('post' );
	$settings_allowed_html['a']['referrerpolicy']	=	true;
	?>
	<div class="pz-dashboard<?php echo esc_attr($page_class.($debug_mode ? ' pz-debug-mode' : '' ).($admin_mode ? ' pz-admin-mode' : '' ) ); ?> wrap">
		<?php
			$infobar_allowed_html			=	wp_kses_allowed_html('post' );
			$infobar_allowed_html['input']	=	array(
				'type'			=> true,
				'id'			=> true,
				'class'			=> true,
				'placeholder'	=> true,
				'autocomplete'	=> true,
			);
			$infobar_allowed_html['button']	=	array(
				'type'		=> true,
				'id'		=> true,
				'class'		=> true,
				'disabled'	=> true,
			);
			echo	wp_kses($html_plugin, $infobar_allowed_html );
			echo	wp_kses($html_title, $settings_allowed_html );
			echo '<hr class="wp-header-end">';
			echo	wp_kses($html_standard_notice, $settings_allowed_html );
			if	($html_notice ) {
				echo	'<div class="pz-toast-container" role="status" aria-live="polite" style="display:none;">'.wp_kses($html_notice, $settings_allowed_html ).'</div>';
			}
		?>
		<div class="pz-man-screen-tabs pz-settings-screen-tabs">
		<div class="pz-man-screen-options pz-settings-screen-options">
			<button type="button" id="pz-settings-screen-options-toggle" class="pz-man-screen-options-toggle" title="<?php echo esc_attr(__('Screen Options', 'pz-linkcard' ).' F2'); ?>" aria-expanded="false" aria-controls="pz-settings-screen-options-panel" data-no-overlay="1">
				<span class="pz-screen-toggle-label-wide"><?php esc_html_e('Screen Options', 'pz-linkcard' ); ?></span><span class="pz-screen-toggle-label-compact dashicons dashicons-forms" aria-hidden="true"></span><span class="dashicons dashicons-arrow-down" aria-hidden="true"></span>
			</button>
			<div id="pz-settings-screen-options-panel" class="pz-man-screen-options-panel pz-settings-screen-options-panel" hidden>
				<fieldset>
					<legend><?php esc_html_e('Modes', 'pz-linkcard' ); ?></legend>
					<label title="<?php echo esc_attr(__('Show diagnostic settings and information for troubleshooting.', 'pz-linkcard' ).wp_strip_all_tags(__('(Deprecated)', 'pz-linkcard' ) ) ); ?>">
						<input type="hidden" name="properties[debug-mode]" value="" form="pz-settings-form" />
						<input type="checkbox" name="properties[debug-mode]" value="1" class="pz-tab-show" form="pz-settings-form" <?php checked($this->options['debug-mode'] ); ?> />
						<span class="pz-screen-option-name"><?php esc_html_e('Debug Mode', 'pz-linkcard' ); ?></span>
						<span class="pz-screen-option-description"><?php echo esc_html(__('Show diagnostic settings and information for troubleshooting.', 'pz-linkcard' ).wp_strip_all_tags(__('(Deprecated)', 'pz-linkcard' ) ) ); ?></span>
					</label>
					<label class="pz-settings-debug-dependent"<?php echo $debug_mode ? '' : ' style="display: none;"'; ?> title="<?php echo esc_attr(__('Unlock special settings.', 'pz-linkcard' ).wp_strip_all_tags(__('(Deprecated)', 'pz-linkcard' ) ) ); ?>">
						<input type="hidden" name="properties[admin-mode]" value="" form="pz-settings-form" />
						<input type="checkbox" name="properties[admin-mode]" value="1" class="pz-tab-show" form="pz-settings-form" <?php checked($admin_mode ); echo (!$admin_mode ? ' readonly="readonly"' : '' ); ?> ondblclick="this.readOnly=false;" />
						<span class="pz-screen-option-name"><?php esc_html_e('Administrator Mode', 'pz-linkcard' ); ?></span>
						<span class="pz-screen-option-description"><?php echo esc_html(__('Unlock special settings.', 'pz-linkcard' ).wp_strip_all_tags(__('(Deprecated)', 'pz-linkcard' ) ) ); ?></span>
					</label>
					<label class="pz-settings-admin-dependent"<?php echo $admin_mode ? '' : ' style="display: none;"'; ?> title="<?php echo esc_attr__('Display the Multisite tab on the settings screen.', 'pz-linkcard' ); ?>">
						<input type="hidden" name="properties[multi-mode]" value="" form="pz-settings-form" />
						<input type="checkbox" name="properties[multi-mode]" value="1" class="pz-tab-show" form="pz-settings-form" <?php checked($menu_multi || $is_multisite ); echo ($is_multisite ? ' readonly="readonly"' : '' ); ?> />
						<span class="pz-screen-option-name"><?php esc_html_e('MultiSite Mode', 'pz-linkcard' ); ?></span>
						<span class="pz-screen-option-description"><?php esc_html_e('Display the Multisite tab on the settings screen.', 'pz-linkcard' ); ?></span>
					</label>
					<label title="<?php echo esc_attr__('Display the Initialize tab on the settings screen.', 'pz-linkcard' ); ?>">
						<input type="hidden" name="properties[flg-initialize]" value="" form="pz-settings-form" />
						<input type="checkbox" name="properties[flg-initialize]" value="1" class="pz-tab-show" form="pz-settings-form" <?php checked($menu_initialize ); ?> />
						<span class="pz-screen-option-name"><?php esc_html_e('Initialize Tab', 'pz-linkcard' ); ?></span>
						<span class="pz-screen-option-description"><?php esc_html_e('Display the Initialize tab on the settings screen.', 'pz-linkcard' ); ?></span>
					</label>
				</fieldset>
			</div>
		</div>
		<div class="pz-page-help">
			<button type="button" class="pz-page-help-toggle" title="<?php echo esc_attr(__('Help', 'pz-linkcard' ).' F1'); ?>" aria-expanded="false" aria-controls="pz-settings-help-panel" data-no-overlay="1">
				<span class="pz-screen-toggle-label-wide"><?php esc_html_e('Help', 'pz-linkcard' ); ?></span><span class="pz-screen-toggle-label-compact dashicons dashicons-editor-help" aria-hidden="true"></span><span class="dashicons dashicons-arrow-down" aria-hidden="true"></span>
			</button>
			<div id="pz-settings-help-panel" class="pz-page-help-panel" hidden>
				<h3><?php esc_html_e('Keyboard Shortcuts', 'pz-linkcard'); ?></h3>
				<dl class="pz-man-shortcut-list">
					<div><dt><kbd>F1</kbd></dt><dd><?php esc_html_e('Show Help', 'pz-linkcard' ); ?></dd></div>
					<div><dt><kbd>F2</kbd></dt><dd><?php esc_html_e('Show Screen Options', 'pz-linkcard' ); ?></dd></div>
					<div><dt><kbd>F3</kbd> / <kbd>Shift</kbd>+<kbd>F3</kbd></dt><dd><?php echo esc_html(__('Find next', 'pz-linkcard' ).' / '.__('Find previous', 'pz-linkcard' ) ); ?></dd></div>
					<div><dt><kbd>F4</kbd></dt><dd><?php esc_html_e('Switch between Card Manager and Settings', 'pz-linkcard' ); ?></dd></div>
					<div><dt><kbd>F6</kbd></dt><dd><?php esc_html_e('Focus current tab', 'pz-linkcard' ); ?></dd></div>
					<div><dt><kbd>Ctrl</kbd>+<kbd>F</kbd> / <kbd>Alt</kbd>+<kbd>Q</kbd></dt><dd><?php esc_html_e('Search settings', 'pz-linkcard' ); ?></dd></div>
					<div><dt><kbd>Ctrl</kbd>+<kbd>S</kbd> / <kbd>Alt</kbd>+<kbd>S</kbd></dt><dd><?php esc_html_e('Save Changes', 'pz-linkcard'); ?></dd></div>
					<div><dt><kbd>Ctrl</kbd>+<kbd>←</kbd> / <kbd>Ctrl</kbd>+<kbd>→</kbd></dt><dd><?php esc_html_e('Switch tabs', 'pz-linkcard' ); ?></dd></div>
					<div><dt><kbd>Shift</kbd>+<kbd><?php esc_html_e('Wheel', 'pz-linkcard' ); ?></kbd> / <kbd><?php esc_html_e('Right click', 'pz-linkcard' ); ?></kbd>+<kbd><?php esc_html_e('Wheel', 'pz-linkcard' ); ?></kbd></dt><dd><?php esc_html_e('Increase or decrease values, or select the previous or next option', 'pz-linkcard' ); ?></dd></div>
					<div><dt><kbd>Alt</kbd>+<kbd>V</kbd></dt><dd><?php esc_html_e('Cycle preview: hidden, window, left, bottom, right', 'pz-linkcard'); ?></dd></div>
				</dl>
			</div>
		</div>
		</div>
		<div id="pz-tabbar-wrapper" class="pz-tabbar-wrapper">
			<button type="button" class="pz-tab-scroll pz-tab-left" aria-label="<?php esc_attr_e('Scroll tabs left', 'pz-linkcard' ); ?>"><span class="dashicons dashicons-arrow-left-alt2"></span></button>
			<div id="pz-tabbar" class="pz-tabs">
			<a class="pz-tab pz-red<?php echo esc_attr($pz_tab_active('pz-error' )); ?>"			name="pz-error"			href="#pz-error"		<?php echo $show_error ? 'style="'.esc_attr('display: none;').'"' : '';			?>><?php esc_html_e('Error', 'pz-linkcard' ); ?></a>
			<a class="pz-tab pz-hide<?php echo esc_attr($pz_tab_active('pz-basic' )); ?>"			name="pz-basic"			href="#pz-basic"		<?php echo $show_basic ? 'style="'.esc_attr('display: none;').'"' : '';			?>><?php esc_html_e('Basic', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-position' )); ?>"				name="pz-position"		href="#pz-position"		<?php echo $show_position ? 'style="'.esc_attr('display: none;').'"' : '';		?>><?php esc_html_e('Position', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-display' )); ?>"				name="pz-display"		href="#pz-display"		<?php echo $show_display ? 'style="'.esc_attr('display: none;').'"' : '';		?>><?php esc_html_e('Display', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-letter' )); ?>"				name="pz-letter"		href="#pz-letter"		<?php echo $show_letter ? 'style="'.esc_attr('display: none;').'"' : '';		?>><?php esc_html_e('Letter', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-external' )); ?>"				name="pz-external"		href="#pz-external"		<?php echo $show_external ? 'style="'.esc_attr('display: none;').'"' : '';		?>><?php esc_html_e('External Link', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-internal' )); ?>"				name="pz-internal"		href="#pz-internal"		<?php echo $show_internal ? 'style="'.esc_attr('display: none;').'"' : '';		?>><?php esc_html_e('Internal Link', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-check' )); ?>"					name="pz-check"			href="#pz-check"		<?php echo $show_check ? 'style="'.esc_attr('display: none;').'"' : '';			?>><?php esc_html_e('Link Check', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-editor' )); ?>"				name="pz-editor"		href="#pz-editor"		<?php echo $show_editor ? 'style="'.esc_attr('display: none;').'"' : '';		?>><?php esc_html_e('Editor', 'pz-linkcard' ); ?></a>
			<a class="pz-tab pz-orange<?php echo esc_attr($pz_tab_active('pz-multisite' )); ?>"	name="pz-multisite"		href="#pz-multisite"	<?php echo $show_multisite ? 'style="'.esc_attr('display: none;').'"' : '';		?>><?php esc_html_e('Multisite', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-advanced' )); ?>"				name="pz-advanced"		href="#pz-advanced"		<?php echo $show_advanced ? 'style="'.esc_attr('display: none;').'"' : '';		?>><?php esc_html_e('Advanced', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-etc' )); ?>"					name="pz-etc"			href="#pz-etc"			<?php echo $show_etc ? 'style="'.esc_attr('display: none;').'"' : '';			?>><?php esc_html_e('etc.', 'pz-linkcard' ); ?></a>
			<a class="pz-tab<?php echo esc_attr($pz_tab_active('pz-initialize' )); ?>"			name="pz-initialize"	href="#pz-initialize"	<?php echo $show_initialize ? 'style="'.esc_attr('display: none;').'"' : '';	?>><?php esc_html_e('Initialize', 'pz-linkcard' ); ?></a>
			<a class="pz-tab pz-purple<?php echo esc_attr($pz_tab_active('pz-admin' )); ?>"		name="pz-admin"			href="#pz-admin"		<?php echo $show_admin ? 'style="'.esc_attr('display: none;').'"' : '';			?>><?php esc_html_e('Admin', 'pz-linkcard' ); ?></a>
			</div>
			<button type="button" class="pz-tab-scroll pz-tab-right" aria-label="<?php esc_attr_e('Scroll tabs right', 'pz-linkcard' ); ?>"><span class="dashicons dashicons-arrow-right-alt2"></span></button>
		</div>
	<article>
		<form id="pz-settings-form" action="" method="post">
			<?php wp_nonce_field('pz-settings' ); ?>
			<?php
				echo wp_kses(
					$html_input,
					array(
						'input' => array(
							'type'					=> true,
							'name'					=> true,
							'value'					=> true,
							'title'					=> true,
							'size'					=> true,
							'data-pz-preview-state'	=> true,
						),
					)
				);
			?>
			<div class="pz-submit-hide"><?php submit_button(); ?></div>
			<?php
				require_once('pz-linkcard-settings-error.php' );			// 「エラー」タブ
				require_once('pz-linkcard-settings-basic.php' );			// 「基本」タブ
				require_once('pz-linkcard-settings-position.php' );			// 「配置」タブ
				require_once('pz-linkcard-settings-display.php' );			// 「表示」タブ
				require_once('pz-linkcard-settings-letter.php' );			// 「文字」タブ
				require_once('pz-linkcard-settings-card.php' );				// 「外部リンク」「内部リンク」タブ
				require_once('pz-linkcard-settings-check.php' );			// 「リンク先の検査」タブ
				require_once('pz-linkcard-settings-editor.php' );			// 「エディター」タブ
				require_once('pz-linkcard-settings-multisite.php' );		// 「マルチサイト」タブ
				require_once('pz-linkcard-settings-advanced.php' );			// 「上級者向け」タブ
				require_once('pz-linkcard-settings-etc.php' );				// 「その他」タブ
				require_once('pz-linkcard-settings-initialize.php' );		// 「初期化」タブ
				require_once('pz-linkcard-settings-admin.php' );			// 「管理者」タブ
			?>
			<div class="pz-indicator"><div class="pz-button-top" title="<?php esc_attr_e('Scroll to the top', 'pz-linkcard' ); ?>"><?php echo wp_kses_post(__('^<br>Top', 'pz-linkcard' ) ); ?></div><div class="pz-tab-name">&nbsp;</div></div>
		</form>
		<?php echo $html_preview; ?>
		</article>
		<?php require_once dirname(__DIR__).'/includes/pz-color-picker.php'; ?>
</div>
<?php

// 数値にする
function	pz_linkcard_TrimNum($val ) {
	$val		=	mb_convert_kana($val, 'n' );
	$val		=	strtolower($val );
	$val		=	preg_replace('/[^0-9]/', '', $val );
	if	($val	<>	null) {
		$val	=	intval($val );
	}
	return	$val;
}

// 数値にする
function	pz_linkcard_TrimNumPx($val, $unit_percent = false ) {
	$val		=	mb_convert_kana($val, 'n' );			// 半角にする
	$val		=	strtolower($val );						// 小文字にする
	$unit		=	'px';									// 単位 px
	if (($unit_percent == true ) && (substr($val, -1 ) == '%' ) ) {
		$unit	=	'%';									// 単位 %
	}
	$val		=	preg_replace('/[^0-9]/', '', $val );	// 数字だけにする

	switch	($val ) {
	case	null:
	case	0:
		return	$val;
		break;
	}
	return		$val.$unit;
}

// ディレクトリ配下のファイル数と使用サイズを一度の走査で取得
function pz_linkcard_GetDirStats($dir ) {
	$stats = array('count' => 0, 'size' => null );
	$handle = is_dir($dir ) ? opendir($dir ) : false;
	if (!$handle ) {
		return $stats;
	}
	$stats['size'] = 0;
	while (($file = readdir($handle ) ) !== false ) {
		if ($file === '.' || $file === '..' ) {
			continue;
		}
		$fullpath = $dir.'/'.$file;
		if (is_dir($fullpath ) && !is_link($fullpath ) ) {
			$child = pz_linkcard_GetDirStats($fullpath );
			$stats['count'] += $child['count'];
			$stats['size'] += $child['size'] ?? 0;
		} elseif (is_file($fullpath ) ) {
			$stats['count']++;
			$size = filesize($fullpath );
			if ($size !== false ) {
				$stats['size'] += $size;
			}
		}
	}
	closedir($handle );
	return $stats;
}

// 既存の呼び出し元との互換性を維持
function pz_linkcard_GetDirSize($dir ) {
	$stats = pz_linkcard_GetDirStats($dir );
	return $stats['size'];
}

function pz_linkcard_GetDirFileCount($dir ) {
	$stats = pz_linkcard_GetDirStats($dir );
	return $stats['count'];
}

// 数値をKB、MB、TBの単位に変換
function	pz_linkcard_GetSizeStringSi($val ) {
	$label	=	array('B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB' );
	for($i = 0; $val >= 1024 && $i < (count($label ) -1 ); $val /= 1024, $i++ );
	return	(round($val, 2 ).' '.$label[$i] );
}

// 数値をKB、MB、TBの単位に変換
function	pz_linkcard_GetStringBytes($val ) {
	if	($val	==	1 ) {
		return	number_format($val ).' byte';
	} else {
		return	number_format($val ).' bytes';
	}
}

// 
function		pz_linkcard_Select($prop, $name, $items ) {
	echo		'<select name="properties['.esc_attr($name).']">';
	foreach		($items				as	$key => $value ) {
		echo	'<option value="'.esc_attr($key).'" '.selected($prop[$name], $key, false).'>'.esc_html($value).'</option>';
	}
	echo		'</select>';
}

//
function		pz_linkcard_Checkbox($prop, $name, $explanatory_text ) {
	echo		'<label>';
	echo		'<input type="hidden"   name="properties['.esc_attr($name).']" value="" />';
	echo		'<input type="checkbox" name="properties['.esc_attr($name).']" value="1" '.checked($prop[$name], '1', false).'/>';
	echo		wp_kses_post($explanatory_text);
	echo		'</label>';
}

//
function		pz_linkcard_Option($prop, $name, $explanatory_text, $item_list ) {
	echo		'<label>'.wp_kses_post($explanatory_text).'<select name="properties['.esc_attr($name).']">';
	foreach		($item_list		as $item_value => $item_desc ) {
		echo	'<option value="'.esc_attr($item_value).'"'.selected($prop[$name], $item_value, false).'>'.esc_html($item_desc).'</option>';
	}
	echo		'</select></label>';
}
// テキスト項目
function		pz_linkcard_echo_text($item_name, $item_value, $item_title, $item_notice, $item_class , $item_maxlength , $item_disabled, $item_only = false ) {
	$item_maxlength			=	intval(esc_attr($item_maxlength ) );
	if		($item_maxlength	<=	0 ) {
		$item_maxlength		=	'';
	}
	$html_result	=	'<input type="text" name="properties['.esc_attr($item_name ).']" value="'.esc_attr($item_value ).'" maxlength="'.esc_attr($item_maxlength ).'" class="'.esc_attr($item_class ).'" '.esc_attr($item_disabled ).' /><br><span class="pz-note">'.esc_attr($item_notice ).'</span></td>';
	$html_result	=	'<tr><th scope="row">'.wp_kses_post($item_title).'</th><td>'.$html_result.'</tr>';
	echo			wp_kses($html_result, pz_linkcard_settings_allowed_html());
}

// チェックボックス
function		pz_linkcard_echo_checkbox($item_name, $item_value, $item_list, $item_title, $item_notice, $item_enabled = true ) {
	if			($item_enabled		==	false ) {
		echo		'<label>';
		echo		'<input type="checkbox" disabled="disabled" />';
		echo wp_kses_post($item_notice);
		echo		'</label>';
	} else {
		echo		'<label>';
		echo		'<input type="hidden"   name="properties['.esc_attr($item_name).']" value="" />';
		echo		'<input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.($item_value == '1' ? 'checked="checked" ' : '' ).'/>';
		echo wp_kses_post($item_notice);
		echo		'</label>';
	}
}

// リスト項目
function		pz_linkcard_echo_list($item_name, $item_value, $item_list, $item_title, $item_notice, $item_enabled = true ) {
	$html_result		=	'<tr><th scope="row">'.esc_attr($item_title ).'</th><td>';
	if	($item_enabled	==	true ) {
		$html_result	.=	'<select name="properties['.esc_attr($item_name ).']">';
	} else {
		$html_result	.=	'<select name="" disabled="disabled">';
	}
	foreach		($item_list	as	$key => $value ) {
		$html_result	.=	'<option value="'.esc_attr($key ).'" '.(esc_attr($key ) == esc_attr($item_value ) ? 'selected="selected"' : '' ).'>'.esc_attr($value ).'</option>';
	}
	$html_result		.=	'</select>';
	if	($item_notice ) {
		$html_result	.=	'<br><span class="pz-note">'.esc_attr($item_notice ).'</span>';
	}
	$html_result		.=	'</td></tr>';
	echo					wp_kses($html_result, pz_linkcard_settings_allowed_html());
}

// スケジュール用リスト項目
function pz_linkcard_echo_schedule_select($item_name, $item_value, $item_list, $is_disabled = false ) {
	echo '<select name="properties['.esc_attr($item_name ).']"'.disabled($is_disabled, true, false).'>';
	foreach ($item_list as $key => $value ) {
		echo '<option value="'.esc_attr($key ).'" '.selected((string) $key, (string) $item_value, false ).'>'.esc_html($value ).'</option>';
	}
	echo '</select>';
}

// コンボボックス項目
function	pz_linkcard_echo_combo($item_name, $item_value, $item_list, $item_title, $item_notice, $item_class, $item_maxlength, $item_disabled ) {
	$html_result		=	'<tr><th scope="row">'.esc_attr($item_title ).'</th><td>';
	if	($item_disabled ) {
		$html_result	.=	'<input type="text" name="" value="'.esc_attr($item_value).'" disabled="disabled" class="pz-combo" />';
	} else {
		$html_result	.=	'<input type="text" name="properties['.esc_attr($item_name ).']" value="'.esc_attr($item_value ).'" maxlength="'.esc_attr($item_maxlength ).'" list="datalist-'.esc_attr($item_name ).'" class="pz-combo" />';
	}
	$html_result		.=	'<datalist id="datalist-'.esc_attr($item_name).'">';
	foreach		($item_list	as	$key => $value ) {
		$html_result	.=	'<option value="'.esc_attr($key ).'" '.(esc_attr($key ) == esc_attr($item_value ) ? 'selected="selected"' : '' ).'>'.esc_attr($value ).'</option>';
	}
	$html_result		.=	'</datalist>';
	if	($item_notice ) {
		$html_result	.=	'<br><span class="pz-note">'.esc_attr($item_notice ).'</span>';
	}
	$html_result		.=	'</td></tr>';
	echo					wp_kses($html_result, pz_linkcard_settings_allowed_html());
}

// Keep settings controls while filtering generated form fragments.
function pz_linkcard_settings_allowed_html() {
	$allowed = wp_kses_allowed_html('post');
	$attributes = array_fill_keys(array('id', 'class', 'name', 'type', 'value', 'title', 'size', 'maxlength', 'min', 'max', 'step', 'list', 'form', 'disabled', 'readonly', 'checked', 'selected', 'multiple', 'required', 'data-*', 'aria-*'), true);
	foreach (array('input', 'select', 'option', 'datalist') as $tag) {
		$allowed[$tag] = $attributes;
	}
	return $allowed;
}

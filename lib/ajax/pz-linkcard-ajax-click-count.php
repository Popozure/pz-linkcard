<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

	// nonce チェック
	if	(!check_ajax_referer('pz_lkc_nonce', 'nonce', false ) ) {
		wp_send_json_error('invalid nonce');
	}
	if (empty($this->options['flg-click-count'])) {
		wp_send_json_success('Click recording is disabled');
		return;
	}

	// 入力チェック
	$lkc_id	=	isset($_POST['lkc_id'])	?	intval($_POST['lkc_id'] )		:	'';
	$post_id	=	isset($_POST['post_id'])	?	absint($_POST['post_id'] )		:	0;
	$click_token	=	isset($_POST['click_token'] ) ? sanitize_text_field(wp_unslash($_POST['click_token'] ) ) : '';
	if	(empty($lkc_id)) {
		wp_send_json_error('unknown Data ID.');
		return;
	}
	$expected_click_token	=	$this->pz_GetClickToken($lkc_id, $post_id );
	if	($click_token === '' || !hash_equals($expected_click_token, $click_token ) ) {
		wp_send_json_error('invalid click token', 403 );
		return;
	}

	// カウントをインクリメント
	global $wpdb;
	$click_time	=	current_time('timestamp', false );
	$user_ip	=	isset($_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ) ) : '';
	if	(!filter_var($user_ip, FILTER_VALIDATE_IP ) ) {
		$user_ip	=	'';
	}
	$ip_hash	=	$user_ip ? hash_hmac('sha256', 'pz-linkcard-click|'.date_i18n('Y-m-d', $click_time ).'|'.$user_ip, wp_salt('auth') ) : '';
	$user_agent	=	isset($_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'] ) ) : '';
	$user_agent	=	function_exists('mb_substr' ) ? mb_substr($user_agent, 0, 1024 ) : substr($user_agent, 0, 1024 );
	$click_log_enabled	=	!empty($this->options['flg-click-count'] ) && !empty($this->options['flg-click-log'] );

	// Keep duplicate protection when detailed logging is disabled, without storing a click log.
	if (!$click_log_enabled) {
		$duplicate_key = 'pz_lkc_click_'.hash('sha256', $this->db_card.'|'.$lkc_id.'|'.$post_id.'|'.$ip_hash);
		$lock_name = 'pz_lkc_click_'.md5($wpdb->dbname.'|'.$duplicate_key);
		if ((string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock_name)) !== '1') {
			wp_send_json_error('Click recording is busy', 429);
			return;
		}
		try {
			$last_click = get_transient($duplicate_key);
			if ($last_click !== false && intval($last_click) > time() - 30) {
				$click_result = 'Click already counted';
			} else {
				$updated = $wpdb->query($wpdb->prepare('UPDATE %i SET click_count = click_count + 1 WHERE id = %d', $this->db_card, $lkc_id));
				$click_result = $updated ? 'Click counted' : '';
				if ($updated) set_transient($duplicate_key, time(), 30);
			}
		} finally {
			$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock_name));
		}
		if ($click_result !== '') {
			wp_send_json_success($click_result);
		} else {
			wp_send_json_error('DB update failed');
		}
		return;
	}

	// 同じカード・記事・IPハッシュの30秒以内のクリックは重複とする
	if	($click_log_enabled ) {
		$wpdb->query('START TRANSACTION' );
		$url_key	= (string) $wpdb->get_var($wpdb->prepare("SELECT url_key FROM %i WHERE id = %d FOR UPDATE", $this->db_card, $lkc_id) );
		if	(!$url_key ) {
			$wpdb->query('ROLLBACK' );
			wp_send_json_error('DB update failed');
			return;
		}
		$duplicate_click_id	=	$wpdb->get_var($wpdb->prepare("SELECT click_id FROM %i
			WHERE url_key = %s
				AND click_time >= %d
				AND COALESCE(post_id, 0) = %d
				AND COALESCE(ip_hash, '') = %s
			ORDER BY click_time DESC
			LIMIT 1 FOR UPDATE", $this->db_click, $url_key, $click_time - 30, $post_id, $ip_hash) );
		if	($duplicate_click_id ) {
			$wpdb->query('COMMIT' );
			wp_send_json_success('Click already counted');
			return;
		}
	}

	$updated = $wpdb->query($wpdb->prepare("UPDATE %i SET click_count = click_count + 1 WHERE id = %d;", $this->db_card, $lkc_id) );
	if	($updated && $click_log_enabled ) {
		$logged		=	$wpdb->insert(
			$this->db_click,
			array(
				'click_time'	=>	$click_time,
				'url_key'		=>	$url_key,
				'post_id'		=>	$post_id ?: null,
				'ip_hash'		=>	$ip_hash ?: null,
				'user_agent'	=>	$user_agent ?: null,
			),
			array('%d', '%s', '%d', '%s', '%s' )
		);
		if	($logged === false ) {
			$wpdb->query('ROLLBACK' );
			wp_send_json_error('Click log failed');
			return;
		}
		$wpdb->query('COMMIT' );
	}

	// 更新結果
	if	($updated ) {
		wp_send_json_success('Click counted');
	} else {
		if	($click_log_enabled ) {
			$wpdb->query('ROLLBACK' );
		}
		wp_send_json_error('DB update failed');
	}

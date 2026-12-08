<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
	// WP-CRONスケジュール（存在チェック）
	// DBの宣言
	global	$wpdb;

	// 次回生存確認日時を越えているものを古い順に必要件数だけ抽出
	$max_count	=	max(1, intval($this->options['alive-period-num'] ) );
	$candidate_count	=	$max_count * 3;
	$proc_datas = array();
	$candidate_offset = 0;
	do {
		$candidates = $wpdb->get_results($wpdb->prepare("SELECT id,url,domain,alive_nexttime FROM %i WHERE alive_nexttime < %d ORDER BY alive_nexttime ASC, id ASC LIMIT %d OFFSET %d", $this->db_card, $this->now, $candidate_count, $candidate_offset));
		if (!is_array($candidates)) break;
		foreach ($candidates as $candidate) {
			$url_info = $this->pz_GetURLInfo($candidate->url);
			if (!empty($url_info['is_internal'])) continue;
			$proc_datas[] = $candidate;
			if (count($proc_datas) >= $candidate_count) break;
		}
		$candidate_offset += count($candidates);
	} while (count($candidates) === $candidate_count && count($proc_datas) < $candidate_count);
	if	(is_array($proc_datas ) && count($proc_datas ) > 1 ) {
		usort($proc_datas, function($a, $b ) {
			$domain_order	=	strcmp((string) $a->domain, (string) $b->domain );
			if	($domain_order !== 0 ) {
				return	$domain_order;
			}
			$time_order	=	intval($a->alive_nexttime ) <=> intval($b->alive_nexttime );
			return	$time_order !== 0 ? $time_order : intval($a->id ) <=> intval($b->id );
		} );
	}

	// 生存確認
	$proc_count	=	0;
	$retry_at = null;
	if (isset($proc_datas ) && is_array($proc_datas ) && count($proc_datas) > 0) {
		foreach($proc_datas as $data ) {
			$next_access = $this->pz_ClaimCronSiteAccess($data->url, $data->domain ?? '', $site_lock);
			if ($next_access > 0) {
				$retry_at = $retry_at === null ? $next_access : min($retry_at, $next_access);
				$next_check = current_time('timestamp', false) + max(1, $next_access - time());
				$wpdb->update(
					$this->db_card,
					array('alive_nexttime' => $next_check ),
					array('id' => intval($data->id ) ),
					array('%d' ),
					array('%d' )
				);
				$message	=	sprintf(/* translators: URL being checked; when numbered, the first value is the processing sequence number. */ __('[SKIP] URL=%s', 'pz-linkcard' ), $data->url ).PHP_EOL;
				$message	.=	sprintf(/* translators: Scheduled date and time. */ __('&ensp;&ensp;&ensp;&ensp;The scheduled check time (%s) has passed.', 'pz-linkcard' ), gmdate('Y-m-d H:i', intval($data->alive_nexttime ) ) ).PHP_EOL;
				$message	.=	sprintf(/* translators: Scheduled date and time. */ __('&ensp;&ensp;&ensp;&ensp;Skipping this URL because its domain is the same as the previous one. The next check is scheduled for %s.', 'pz-linkcard' ), gmdate('Y-m-d H:i', $next_check ) );
				$log		.=	$message.PHP_EOL;
				continue;
			}
			try {
				$proc_count++;
				$message	=	sprintf(/* translators: URL being checked; when numbered, the first value is the processing sequence number. */ __('[%1$d] URL=%2$s', 'pz-linkcard' ), $proc_count, $data->url ).PHP_EOL;
				$message	.=	sprintf(/* translators: Scheduled date and time. */ __('&ensp;&ensp;&ensp;&ensp;The scheduled check time (%s) has passed.', 'pz-linkcard' ), gmdate('Y-m-d H:i', intval($data->alive_nexttime ) ) );
				$log		.=	$message.PHP_EOL;

				// リンク先を取得
				if (isset($data ) && isset($data->id ) ) {
					$before	=	$this->pz_GetCache(array('id' => intval($data->id ) ) );
					$after = $this->pz_GetRemote($before, true);
					$after_result	=	isset($after['alive_result'] ) ? intval($after['alive_result'] ) : 0;
					$before['alive_nexttime'] = $after['alive_nexttime'] ?? $this->pz_GetNextAliveTime($after_result, $this->now);
					$before['alive_result']		=	$after['alive_result'];
					$before['update_result']		=	$before['alive_result'];
					$before['alive_time']		=	$this->now;

					// if	(!$before['thumbnail'] ) {
					// 	$before['thumbnail']	=	$after['thumbnail'];
					// }
					// if	(!$before['favicon'] ) {
					// 	$before['favicon']		=	$after['favicon'];
					// }
					$result		=	$this->pz_SetCache($before );

					// 実行ログ
					$message	=	sprintf(/* translators: 1: HTTP status code, 2: next scheduled check date and time. */ __('&ensp;&ensp;&ensp;&ensp;HTTP status code %1$d was returned. The next check is scheduled for %2$s.', 'pz-linkcard' ), intval($result['alive_result'] ), gmdate('Y-m-d H:i', intval($result['alive_nexttime'] ) ) );
					$log		.=	$message.PHP_EOL;
				}

				if	($proc_count >= $max_count ) {
					break;
				}
			} finally {
				$this->pz_ReleaseCronSiteAccess($site_lock);
			}
		}
	}
	if ($retry_at !== null && !empty($this->options['alive-period'])) {
		$this->pz_ScheduleCronRetry('pz_linkcard_alive_retry', $retry_at + 1);
	}

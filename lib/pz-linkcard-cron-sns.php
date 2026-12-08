<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
	// WP-CRONスケジュール（SNSカウント取得）
	// DBの宣言
	global	$wpdb;

	// SNS次回取得日時を越えているものを古い順に必要件数だけ抽出
	$max_count	=	max(1, intval($this->options['sns-period-num'] ) );
	$proc_datas	=	$wpdb->get_results($wpdb->prepare("SELECT id,sns_nexttime FROM %i WHERE sns_nexttime < %d ORDER BY sns_nexttime ASC, id ASC LIMIT %d", $this->db_card, $this->now, $max_count) );

	// SNSカウント取得
	$proc_count	=	0;
	if (isset($proc_datas ) && is_array($proc_datas ) && count($proc_datas ) > 0) {
		foreach($proc_datas as $data ) {
			$proc_count++;

			// SNSカウントを取得
			$result		=	$this->pz_RenewSNSCount(array('id' => intval($data->id ) ) );	// SNS取得＆キャッシュ更新

			// 実行ログ
			$hatena_count	=	isset($result['sns_hatena_response'] ) && $result['sns_hatena_response'] !== null ? number_format_i18n(intval($result['sns_hatena_response'] ) ) : '-';
			$message	=	sprintf(/* translators: URL being checked; when numbered, the first value is the processing sequence number. */ __('[%1$d] URL=%2$s', 'pz-linkcard' ), $proc_count, $result['url'] ).PHP_EOL;
			$message	.=	sprintf(/* translators: Scheduled date and time. */ __('&ensp;&ensp;&ensp;&ensp;The scheduled check time (%s) has passed.', 'pz-linkcard' ), gmdate('Y-m-d H:i', intval($data->sns_nexttime ) ) ).PHP_EOL;
			$message	.=	sprintf(/* translators: Scheduled date and time. */ __('&ensp;&ensp;&ensp;&ensp;A Hatena Bookmark count of %1$s was returned. The next check is scheduled for %2$s.', 'pz-linkcard' ), $hatena_count, gmdate('Y-m-d H:i', intval($result['sns_nexttime'] ) ) );
			if (isset($result['sns_qiita_response'] ) ) {
				$message .= PHP_EOL.sprintf(/* translators: Qiita like count. */ __('A Qiita like count of %s was returned.', 'pz-linkcard' ), number_format_i18n(intval($result['sns_qiita_response'] ) ) );
			}
			$log		.=	$message.PHP_EOL;
		}
	}

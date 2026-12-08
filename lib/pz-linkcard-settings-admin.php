<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
	global $wpdb;
	$card_table_exists = ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($this->db_card ))) === $this->db_card);
	$click_table_exists = ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($this->db_click ))) === $this->db_click);

	switch	($action) {
	case	'run-'.self::CRON_CHECK:
		wp_clear_scheduled_hook(self::CRON_CHECK );
		$cron_log		=	'* execute: '.self::CRON_CHECK.PHP_EOL.PHP_EOL;
		$cron_log		.=	$this->schedule_hook_check();
		$this->pz_SyncCronSchedules();
		break;
	case	'run-'.self::CRON_ALIVE:
		wp_clear_scheduled_hook(self::CRON_ALIVE );
		$cron_log		=	'* execute: '.self::CRON_ALIVE.PHP_EOL.PHP_EOL;
		$cron_log		.=	$this->schedule_hook_alive();
		$this->pz_SyncCronSchedules();
		break;
	case	'run-'.self::CRON_CLICK_CLEANUP:
		wp_clear_scheduled_hook(self::CRON_CLICK_CLEANUP );
		$cron_log		=	'* execute: '.self::CRON_CLICK_CLEANUP.PHP_EOL.PHP_EOL;
		$cron_log		.=	$this->schedule_hook_click_cleanup();
		break;
	}

	// WP-Cron の実行結果
	if (isset($cron_log ) ) {
		$cron_log			=	esc_attr(esc_html($cron_log ) );
		$cron_log			=	str_replace('&amp;ensp;', '&ensp;', $cron_log );
		$cron_log			=	str_replace(PHP_EOL, '<br>', $cron_log );
	}

	// WP-Cronスケジュールを取得
	$cron_schedule	=	_get_cron_array();
	$cron_list		=	array();
	$schedules		=	wp_get_schedules();		// タイミングの定数（604800→週1回 など）
	foreach			($cron_schedule	as $timestamp	=> $cronhooks ) {
		foreach		($cronhooks		as $hook		=> $dings ) {
			foreach	($dings			as $signature	=> $data ) {
				if	(($hook == self::CRON_ALIVE ) || ($hook == self::CRON_CHECK ) || ($hook == self::CRON_CLICK_CLEANUP ) ) {
					$myjob		=	true;
					$button		=	'class="pz-button-sure" value="run-'.$hook.'"';
					$display	=	'class="pz-cron-list-lkc"';
				} else {
					$myjob		=	false;
					$button		=	'class="pz-button-disabled" disabled="disabled"';
					$display	=	'class="pz-cron-list-other"';
				}
				$schedule		=	isset($schedules[$data['schedule']]['display'] ) ? $schedules[$data['schedule']]['display'] : $data['schedule'] ;
				$interval		=	isset($data['interval'] ) ? $data['interval'].' '.__('Sec.', 'pz-linkcard' ) : null ;
				$cron_list[]	=	array(
					//'key'			=>	($myjob ? '1' : '2' ).$hook,
					'key'			=>	$timestamp,
					'hook'			=>	esc_html($hook ),
					'myjob'			=>	$myjob,
					'next_time'		=>	esc_html(wp_date(get_option('date_format' ).' '.get_option('time_format' ), $timestamp ) ),
					'schedule'		=>	esc_html($schedule ),
					'interval'		=>	$interval,
					'button'		=>	'<button type="submit" name="action" '.$button.' onclick="return confirm(\''.esc_js(__('Are you sure?', 'pz-linkcard' ) ).'\' );">'.esc_html__('Run Now', 'pz-linkcard' ).'</button>',
					'display'		=>	$display
					);
			}
		}
	}
	usort($cron_list, function($a, $b ) {
		$time_compare	=	intval($a['key'] ) <=> intval($b['key'] );
		return	$time_compare !== 0 ? $time_compare : strcmp($a['hook'], $b['hook'] );
	} );

?>
<div class="pz-page pz-page-admin<?php echo esc_attr($pz_page_active('pz-admin' )); ?>" id="pz-admin">
	<div class="pz-admin-notice"><?php esc_html_e('Do not use this mode for normal operation, as some settings can prevent the plugin from working.', 'pz-linkcard' ); ?></div>
	<div class="pz-submit-float"><?php submit_button(); ?></div>

	<section class="pz-maintenance-section">
	<h2><?php esc_html_e('Plugin Information', 'pz-linkcard' ); ?></h2>
	<table class="form-table pz-admin-info-table">
		<tr>
			<th scope="row" rowspan="2"><?php esc_html_e('Plugin', 'pz-linkcard' ); ?></th>
			<th scope="row"><?php esc_html_e('Name', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo esc_html(self::PLUGIN_NAME ); ?></span></td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Version', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo esc_html(PZLKC_PLUGIN_VERSION ); ?></span></td>
		</tr>
		<tr>
			<th scope="row" rowspan="2"><?php esc_html_e('Link Card Table', 'pz-linkcard' ); ?></th>
			<th scope="row"><?php esc_html_e('Table Name', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo esc_html($this->db_card ); ?></span> <span class="pz-table-exists-badge <?php echo $card_table_exists ? 'pz-table-exists' : 'pz-table-missing'; ?>"><?php echo $card_table_exists ? wp_kses_post(__('&#x2705;&#xFE0F;', 'pz-linkcard' ) ).esc_html__('Exists', 'pz-linkcard' ) : wp_kses_post(__('&#x1F6AB;&#xFE0F;', 'pz-linkcard' ) ).esc_html__('Not Found.', 'pz-linkcard' ); ?></span></td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Hash', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo esc_html($prop['db-version'] ); ?></span></td>
		</tr>
		<tr>
			<th scope="row" rowspan="2"><?php esc_html_e('Click Information Table', 'pz-linkcard' ); ?></th>
			<th scope="row"><?php esc_html_e('Table Name', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo esc_html($this->db_click ); ?></span> <span class="pz-table-exists-badge <?php echo $click_table_exists ? 'pz-table-exists' : 'pz-table-missing'; ?>"><?php echo $click_table_exists ? wp_kses_post(__('&#x2705;&#xFE0F;', 'pz-linkcard' ) ).esc_html__('Exists', 'pz-linkcard' ) : wp_kses_post(__('&#x1F6AB;&#xFE0F;', 'pz-linkcard' ) ).esc_html__('Not Found.', 'pz-linkcard' ); ?></span></td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Hash', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo esc_html($prop['db-click-version'] ); ?></span></td>
		</tr>
		<tr>
			<th scope="row" colspan="2"><?php esc_html_e('Option Name', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo esc_html(self::OPTION_NAME ); ?></span></td>
		</tr>
		<tr>
			<th scope="row" colspan="2"><?php esc_html_e('Options Size', 'pz-linkcard' ); ?></th>
			<td>
				<?php $option_size = strlen(serialize($this->options ) ); ?>
				<span class="pz-monospace"><?php printf(esc_html(/* translators: Formatted count of the items or units named in this message. */ _n('%s bytes', '%s Bytes', $option_size, 'pz-linkcard' ) ), esc_html(number_format_i18n($option_size ) ) ); ?></span>
			</td>
		</tr>
		<tr>
			<th scope="row" colspan="2"><?php esc_html_e('Last Saved Settings', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo is_numeric($this->options['saved-date'] ) ? esc_html($this->pz_Date(PZLKC_DATETIME_FORMAT, $this->options['saved-date'] ) ) : esc_html($this->options['saved-date'] ); ?></span></td>
		</tr>
	</table>
	</section>
	<?php submit_button(); ?>

	<section class="pz-maintenance-section">
	<h2><?php esc_html_e('Environmental Information', 'pz-linkcard' ); ?></h2>
	<table class="form-table">
		<tr>
			<th scope="row"><?php esc_html_e('WordPress Version', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo esc_html(get_bloginfo('version' ) ); ?></span></td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('PHP Version', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php echo esc_html(phpversion() ); ?></span></td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Database Server Version', 'pz-linkcard' ); ?></th>
			<td><span class="pz-monospace"><?php global $wpdb; echo esc_html($wpdb->db_version() ); ?></span></td>
		</tr>
	</table>
	</section>

	<section class="pz-maintenance-section">
	<h2><?php esc_html_e('For Debugging', 'pz-linkcard' ); ?></h2>
	<table class="form-table">
		<tr>
			<th scope="row"><?php esc_html_e('Error Conditions', 'pz-linkcard' ); ?></th>
			<td>
				<label>
					<input type="hidden"   name="properties[error-mode]" value="" />
					<input type="checkbox" name="properties[error-mode]" value="1" <?php checked($prop['error-mode'] ); ?> />
					<?php esc_html_e('Check to enable error conditions.', 'pz-linkcard' ); ?>
				</label>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('DB Update Mode', 'pz-linkcard' ); ?></th>
			<td>
				<label>
					<input type="hidden"   name="properties[debug-nocache]" value="" />
					<input type="checkbox" name="properties[debug-nocache]" value="1" <?php checked($prop['debug-nocache'] ); ?> class="pz-tab-show" />
					<?php esc_html_e('Always retrieve content from the linked page, even if it is cached in the database.', 'pz-linkcard' ); ?>
				</label>
			</td>
		</tr>
	</table>
	</section>
	<?php submit_button(); ?>

	<?php if (isset($cron_log ) ) { ?>
		<h2><?php esc_html_e('Execution Result', 'pz-linkcard' ); ?></h2>
		<div>
			<?php esc_html_e('Execution Result', 'pz-linkcard' ); ?>
		</div>
		<div class="pz-cron-log">
			<?php echo wp_kses_post($cron_log); ?>
		</div>
	<?php } ?>

	<section class="pz-maintenance-section">
	<h2><?php esc_html_e('WP-Cron Information', 'pz-linkcard' ); ?></h2>
	<div class="pz-cron-margin">
		<label>
			<input type="checkbox" value="1" class="pz-cron-all" />
			<?php esc_html_e('View all schedules.', 'pz-linkcard' ); ?>
		</label>
	</div>
	<div class="pz-cron-list-wrap">
		<table class="pz-cron-list widefat striped">
			<thead>
				<tr>
					<th scope="col" class="pz-cron-head-run"><?php esc_html_e('Run', 'pz-linkcard' ); ?></th>
					<th scope="col" class="pz-cron-head-hook"><?php esc_html_e('Hook', 'pz-linkcard' ); ?></th>
					<th scope="col" class="pz-cron-head-next-time"><?php echo wp_kses_post(__('Next Time', 'pz-linkcard' ).__('🔺', 'pz-linkcard' )); ?></th>
					<th scope="col" class="pz-cron-head-schedule"><?php esc_html_e('Schedule', 'pz-linkcard' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($cron_list as $key => $cron ) { ?>
					<tr <?php echo $cron['display']; ?>>
						<td class="pz-cron-body-run"><?php echo $cron['button']; ?></td>
						<td class="pz-cron-body-hook"><?php echo esc_html($cron['hook']); ?></td>
						<td class="pz-cron-body-next-time"><?php echo esc_html($cron['next_time']); ?></td>
						<td class="pz-cron-body-schedule"><?php echo esc_html($cron['schedule']); ?></td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
	</section>
</div>

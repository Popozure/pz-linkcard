<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="pz-page<?php echo esc_attr($pz_page_active('pz-etc' )); ?>" id="pz-etc">
	<div class="pz-submit-float"><?php submit_button(); ?></div>
	<section class="pz-maintenance-section">
	<h2><?php echo wp_kses_post(__('Stylesheet Settings', 'pz-linkcard' ).$help_open.'css'.$help_close); ?></h2>
	<table class="form-table">
		<tr>
			<th scope="row"><?php esc_html_e('Stylesheet URL to Add', 'pz-linkcard' ); ?></th>
			<td><input name="properties[css-add-url]"	type="url"  size="120" title="<?php echo	esc_attr($prop['css-add-url'] ); ?>" value="<?php echo	esc_attr($prop['css-add-url'] ); ?>" /><br><p><?php echo wp_kses_post(__('(', 'pz-linkcard' ).__('ex.', 'pz-linkcard' ).' '.$this->home_url.'/style.css '.__(')', 'pz-linkcard' )); ?></p></td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Stylesheet Text to Add', 'pz-linkcard' ); ?></th>
			<td>
				<textarea name="properties[css-add]" maxlength="1024" class="pz-css-add code"><?php echo	esc_textarea($prop['css-add'] ); ?></textarea>
			</td>
		</tr>
		<tr class="pz-debug-only">
			<th scope="row"><?php esc_html_e('Stylesheet Version', 'pz-linkcard' ); ?></th>
			<td><input name="" type="number" min="0" step="1" size="10" title="<?php echo esc_attr($prop['css-count'] ); ?>" value="<?php echo esc_attr($prop['css-count'] ); ?>" readonly="readonly" /></td>
		</tr>
		<tr>
			<th scope="row"><?php echo wp_kses_post(__('CSS File URL', 'pz-linkcard' )); ?></th>
			<td><input name=""							type="text" size="120" title="<?php echo esc_attr(PZLKC_URL_STYLE.'style.css'     ); ?>" class="pz-click-all-select" value="<?php echo	esc_attr(PZLKC_URL_STYLE.'style.css'     ); ?>" readonly="readonly" /></td>
		</tr>
		<tr>
			<th scope="row"><?php echo wp_kses_post(__('CSS File URL', 'pz-linkcard' ).' '.__('(Compressed)', 'pz-linkcard' )); ?></th>
			<td><input name="" 							type="text" size="120" title="<?php echo esc_attr(PZLKC_URL_STYLE.'style.min.css' ); ?>" class="pz-click-all-select" value="<?php echo	esc_attr(PZLKC_URL_STYLE.'style.min.css' ); ?>" readonly="readonly" /></td>
		</tr>
		<tr class="pz-debug-only">
			<th scope="row"><?php esc_html_e('Stylesheet Template File', 'pz-linkcard' ); ?></th>
			<td><input name=""	type="text" size="120" title="<?php echo esc_attr(PZLKC_FILE_TEMPLATE ); ?>" class="pz-click-all-select" value="<?php echo esc_attr(PZLKC_FILE_TEMPLATE ); ?>" readonly="readonly" /></td>
		</tr>

	</table>
	</section>
	<?php submit_button(); ?>

	<section class="pz-maintenance-section">
	<h2><?php echo wp_kses_post(__('Web-API Settings', 'pz-linkcard' ).$help_open.'web-api'.$help_close); ?></h2>
	<table class="form-table">
		<tr>
			<th scope="row"><?php esc_html_e('Site Icon API', 'pz-linkcard' ); ?></th>
			<td>
				<input name="properties[siteicon-api]" type="url" size="120" class="pz-click-all-select" value="<?php echo	esc_attr($prop['siteicon-api'] ); ?>" />
				<p><?php echo wp_kses_post(__('%DOMAIN% is replaced with the domain name.', 'pz-linkcard' ).' '.__('(', 'pz-linkcard' ).__('ex.', 'pz-linkcard' ).' '.$pz_domain.' '.__(')', 'pz-linkcard' ).'<br>'.__('%DOMAIN_URL% is replaced with the domain URL.', 'pz-linkcard').' '.__('(', 'pz-linkcard' ).__('ex.', 'pz-linkcard' ).' '.$pz_domain_url.' '.__(')', 'pz-linkcard' ).'<br>'.__('%URL% is replaced with the article URL.', 'pz-linkcard' ).' '.__('(', 'pz-linkcard' ).__('ex.', 'pz-linkcard' ).' '.$pz_url.self::PLUGIN_PATH.' '.__(')', 'pz-linkcard' )); ?></p>
				<p><?php esc_html_e('ex1.', 'pz-linkcard' ); ?><input name="" type="text" size="70" class="pz-click-all-select" value="https://www.google.com/s2/favicons?domain=%DOMAIN%" readonly="readonly" /></p>
				<p><?php esc_html_e('ex2.', 'pz-linkcard' ); ?><input name="" type="text" size="70" class="pz-click-all-select" value="https://favicon.hatena.ne.jp/?url=%URL%" readonly="readonly" /></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Thumbnail API', 'pz-linkcard' ); ?></th>
			<td>
				<input name="properties[thumbnail-api]" type="url" size="120" class="pz-click-all-select" value="<?php echo	esc_attr($prop['thumbnail-api'] ); ?>" />
				<p><?php echo wp_kses_post(__('%URL% is replaced with the article URL.', 'pz-linkcard' ).' '.__('(', 'pz-linkcard' ).__('ex.', 'pz-linkcard' ).' '.$pz_url.self::PLUGIN_PATH.' '.__(')', 'pz-linkcard' )); ?></p>
				<p><?php esc_html_e('ex1.', 'pz-linkcard' ); ?><input name="" type="text" size="70" class="pz-click-all-select" value="https://s.wordpress.com/mshots/v1/%URL%?w=200" readonly="readonly" /></p>
				<p><?php esc_html_e('ex2.', 'pz-linkcard' ); ?><input name="" type="text" size="70" class="pz-click-all-select" value="https://capture.heartrails.com/200x200?%URL%" readonly="readonly" /></p>
			</td>
		</tr>
	</table>
	</section>
	<?php submit_button(); ?>

	<section class="pz-maintenance-section">
	<h2><?php echo wp_kses_post(__('Image Settings', 'pz-linkcard' ).$help_open.'image'.$help_close); ?></h2>
	<table class="form-table">
		<tr>
			<th scope="row"><?php esc_html_e('Image Cache URL', 'pz-linkcard' ); ?></th>
			<td>
				<p><input name="" type="url" title="<?php echo esc_attr(PZLKC_URL_CACHE); ?>" class="pz-click-all-select" value="<?php echo esc_attr(PZLKC_URL_CACHE); ?>" size="120" readonly="readonly" /></p>
				<p><?php esc_html_e('Schemes (http and https) are omitted.', 'pz-linkcard' ); ?></p>
				<p><?php $image_cache_stats = pz_linkcard_GetDirStats(PZLKC_DIR_CACHE ); echo esc_html(sprintf(/* translators: Formatted count of the items or units named in this message. */ __('File Count: %s', 'pz-linkcard' ), number_format_i18n($image_cache_stats['count'] ) ) ); ?></p>
				<p><?php $size = $image_cache_stats['size']; echo esc_html(sprintf(/* translators: Formatted count of the items or units named in this message. */ __('Used: %1$s (%2$s bytes)', 'pz-linkcard' ), pz_linkcard_GetSizeStringSi($size ), number_format_i18n($size ) ) ); ?></p>
				<p class="pz-image-cache-delete"><button type="submit" name="action" value="delete-all-image-cache" class="pz-button-sure pz-db-clear" disabled="disabled" onclick="return confirm('<?php echo esc_js(__('Delete all image cache files? This action cannot be undone.', 'pz-linkcard' ) ); ?>');"><?php esc_html_e('Delete All', 'pz-linkcard' ); ?></button><label><input id="pz-confirm-delete-image-cache" class="pz-db-clear-enabled" type="checkbox" name="confirm-delete-image-cache" value="1"> <?php esc_html_e('I understand that this data cannot be restored and authorize its deletion.', 'pz-linkcard' ); ?></label></p>
			</td>
		</tr>
		<tr class="pz-debug-only">
			<th scope="row"><?php esc_html_e('Image Cache Directory', 'pz-linkcard' ); ?></th>
			<td>
				<p><input name="" type="text" title="<?php echo esc_attr(PZLKC_DIR_CACHE); ?>" class="pz-click-all-select" value="<?php echo esc_attr(PZLKC_DIR_CACHE); ?>" size="120" readonly="readonly" /></p>
			</td>
		</tr>
	</table>
	</section>

	<?php
		global	$wpdb;
		$get_table_size = function($table_name ) use ($wpdb ) {
			$table_status	= $wpdb->get_row($wpdb->prepare('SHOW TABLE STATUS LIKE %s', $wpdb->esc_like($table_name ) ) );
			$data_size		= $table_status ? intval($table_status->Data_length ) : 0;
			$index_size		= $table_status ? intval($table_status->Index_length ) : 0;
			$record_count	= $table_status ? intval($wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM %i', $table_name) ) ) : 0;
			return array(
				'count'	=> $record_count,
				'data'	=> $data_size,
				'index'	=> $index_size,
				'total'	=> $data_size + $index_size,
			);
		};
		$card_table_size	= $get_table_size($this->db_card );
		$click_table_size	= $get_table_size($this->db_click );
	?>
	<section class="pz-maintenance-section">
	<h2><?php esc_html_e('Database Table Information', 'pz-linkcard' ); ?></h2>
	<table class="form-table pz-linkcard-table-info">
		<tr>
			<th scope="row"><?php esc_html_e('LinkCard Data', 'pz-linkcard' ); ?></th>
			<td>
				<p><input type="text" class="pz-click-all-select" value="<?php echo esc_attr($this->db_card ); ?>" size="48" readonly="readonly"></p>
				<p><?php echo esc_html(sprintf(/* translators: Formatted count of the items or units named in this message. */ __('Records: %s', 'pz-linkcard' ), number_format_i18n($card_table_size['count'] ) ) ); ?></p>
				<p><?php echo esc_html(sprintf(/* translators: Formatted count of the items or units named in this message. */ __('Total Size: %1$s (%2$s bytes), Index: %3$s (%4$s bytes), Data: %5$s (%6$s bytes)', 'pz-linkcard' ), size_format($card_table_size['total'], 2 ), number_format_i18n($card_table_size['total'] ), size_format($card_table_size['index'], 2 ), number_format_i18n($card_table_size['index'] ), size_format($card_table_size['data'], 2 ), number_format_i18n($card_table_size['data'] ) ) ); ?></p>
				<p class="pz-destructive-action"><button type="submit" name="action" value="delete-all-card-table-rows" class="pz-button-sure pz-db-clear" disabled="disabled" onclick="return confirm('<?php echo esc_js(__('Delete all LinkCard data? This action cannot be undone.', 'pz-linkcard' ) ); ?>');"><?php esc_html_e('Delete All', 'pz-linkcard' ); ?></button><label><input id="pz-confirm-delete-card-table" class="pz-db-clear-enabled" type="checkbox" name="confirm-delete-card-table" value="1"> <?php esc_html_e('I understand that this data cannot be restored and authorize its deletion.', 'pz-linkcard' ); ?></label></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Click Data', 'pz-linkcard' ); ?></th>
			<td>
				<p><input type="text" class="pz-click-all-select" value="<?php echo esc_attr($this->db_click ); ?>" size="48" readonly="readonly"></p>
				<p><?php echo esc_html(sprintf(/* translators: Formatted count of the items or units named in this message. */ __('Records: %s', 'pz-linkcard' ), number_format_i18n($click_table_size['count'] ) ) ); ?></p>
				<p><?php echo esc_html(sprintf(/* translators: Formatted count of the items or units named in this message. */ __('Total Size: %1$s (%2$s bytes), Index: %3$s (%4$s bytes), Data: %5$s (%6$s bytes)', 'pz-linkcard' ), size_format($click_table_size['total'], 2 ), number_format_i18n($click_table_size['total'] ), size_format($click_table_size['index'], 2 ), number_format_i18n($click_table_size['index'] ), size_format($click_table_size['data'], 2 ), number_format_i18n($click_table_size['data'] ) ) ); ?></p>
				<div class="pz-click-data-actions">
					<p class="pz-destructive-action"><button type="submit" name="action" value="delete-all-click-table-rows" class="pz-button-sure pz-db-clear" disabled="disabled" onclick="return confirm('<?php echo esc_js(__('Delete all click data? This action cannot be undone.', 'pz-linkcard' ) ); ?>');"><?php esc_html_e('Delete All', 'pz-linkcard' ); ?></button><label><input id="pz-confirm-delete-click-table" class="pz-db-clear-enabled" type="checkbox" name="confirm-delete-click-table" value="1"> <?php esc_html_e('I understand that this data cannot be restored and authorize its deletion.', 'pz-linkcard' ); ?></label></p>
					<button type="submit" name="action" value="delete-invalid-click-records" class="button" onclick="return confirm('<?php echo esc_js(__('Delete invalid click records? This action cannot be undone.', 'pz-linkcard' ) ); ?>');"><?php esc_html_e('Delete Invalid Records', 'pz-linkcard' ); ?></button>
				</div>
			</td>
		</tr>
	</table>
	</section>

</div>

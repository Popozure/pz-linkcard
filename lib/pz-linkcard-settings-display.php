<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="pz-page<?php echo esc_attr($pz_page_active('pz-display' )); ?>" id="pz-display">
	<div class="pz-submit-float"><?php submit_button(); ?></div>
	<h2><?php echo wp_kses_post(__('Display Settings', 'pz-linkcard' ).$help_open.'display'.$help_close); ?></h2>

	<section class="pz-display-section" aria-labelledby="pz-display-styles">
		<h3 id="pz-display-styles"><?php esc_html_e('Stylesheet', 'pz-linkcard' ); ?></h3>
		<table class="form-table pz-display-table">
		<tr>
			<th scope="row"><?php esc_html_e('Reset Image', 'pz-linkcard' ); ?></th>
			<td>
				<?php pz_linkcard_Checkbox($prop, 'flg-style-reset', __('Resetting image styles may help if an unwanted border appears around an image.', 'pz-linkcard' ).__('(Recommended)', 'pz-linkcard' ) ); ?>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Important Style', 'pz-linkcard' ); ?></th>
			<td>
				<?php pz_linkcard_Checkbox($prop, 'flg-style-important', __('If the style is not applied due to the theme or plugin, you can apply it forcibly.', 'pz-linkcard' ).__('(Recommended)', 'pz-linkcard' ) ); ?>
			</td>
		</tr>
		</table>
	</section>
	<section class="pz-display-section" aria-labelledby="pz-display-dates">
		<h3 id="pz-display-dates"><?php esc_html_e('Publication and Update Dates', 'pz-linkcard' ); ?></h3>
		<table class="form-table pz-display-table">
		<tr>
			<th scope="row"><?php esc_html_e('Publication and Update Dates', 'pz-linkcard' ); ?></th>
			<td>
				<?php pz_linkcard_Option($prop, 'date-pattern', '', array(
								''		=>		__('None', 'pz-linkcard' ),
								'p'		=>		__('Post Date', 'pz-linkcard' ),
								'u'		=>		__('Update Date', 'pz-linkcard' ),
								'pu'	=>		__('Post Date and Update Date', 'pz-linkcard' ), ) ); ?>
				<span id="pz-date-update-note" class="pz-note"<?php echo $prop['date-pattern'] === 'u' ? '' : ' hidden'; ?>><?php esc_html_e('* If the post date and update date are the same, the post date is displayed.', 'pz-linkcard'); ?></span>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Date Format', 'pz-linkcard'); ?></th>
			<td>
				<?php $selected_date_format = $prop['date-format'] === 'Y年n月j日' ? 'custom' : $prop['date-format']; ?>
				<?php $custom_date_format = $prop['date-format'] === 'Y年n月j日' ? $prop['date-format'] : $prop['date-format-custom']; ?>
				<?php foreach (array('Y.m.d', 'Y-m-d', 'F j, Y') as $date_format) : ?>
				<label class="pz-date-format-option"><input type="radio" name="properties[date-format]" value="<?php echo esc_attr($date_format); ?>" <?php checked($selected_date_format, $date_format); ?> <?php disabled(empty($prop['date-pattern'])); ?> /><?php echo esc_html($date_format); ?></label>
				<?php endforeach; ?>
				<label class="pz-date-format-custom"><input type="radio" name="properties[date-format]" value="custom" <?php checked($selected_date_format, 'custom'); ?> aria-label="<?php esc_attr_e('Custom Date Format', 'pz-linkcard'); ?>" <?php disabled(empty($prop['date-pattern'])); ?> /><input type="text" name="properties[date-format-custom]" value="<?php echo esc_attr($custom_date_format); ?>" size="20" aria-label="<?php esc_attr_e('Custom Date Format', 'pz-linkcard'); ?>" <?php disabled(empty($prop['date-pattern']) || $selected_date_format !== 'custom'); ?> /></label>
			</td>
		</tr>
		<?php
		$date_icons = array('&#x1F4C5;&#xFE0F;', '&#x1F5D3;&#xFE0F;', '&#x1F504;&#xFE0F;', '&#x270F;&#xFE0F;', '&#x1F4DD;&#xFE0F;', '&#x270D;&#xFE0F;', '&#x1F5D2;&#xFE0F;', '&#x1F4CB;&#xFE0F;', '&#x2B50;&#xFE0F;', '&#x2728;&#xFE0F;', '&#x1F3B5;&#xFE0F;', '&#x1F3B6;&#xFE0F;', '&#x1F389;&#xFE0F;', '&#x1F380;&#xFE0F;', '&#x1F381;&#xFE0F;', '&#x1F4CC;&#xFE0F;', __('Post Date', 'pz-linkcard').':', __('Update Date', 'pz-linkcard').':', __('Post (Update) Date:', 'pz-linkcard'));
		?>
		<tr>
			<th scope="row"><?php esc_html_e('Icon', 'pz-linkcard'); ?></th>
			<td>
				<?php foreach (array('date-icon-post' => __('Post Date', 'pz-linkcard'), 'date-icon-update' => __('Update Date', 'pz-linkcard')) as $icon_key => $icon_label) : ?>
				<?php $selected_icon = html_entity_decode((string) $prop[$icon_key], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
				<label class="pz-display-date-icon">
				<?php echo esc_html($icon_label); ?>：
				<select name="properties[<?php echo esc_attr($icon_key); ?>]" <?php disabled(!in_array((string) $prop['date-pattern'], $icon_key === 'date-icon-post' ? array('p', 'u', 'pu') : array('u', 'pu'), true)); ?>>
					<option value="" <?php selected($prop[$icon_key], ''); ?>><?php esc_html_e('None', 'pz-linkcard'); ?></option>
					<?php foreach ($date_icons as $date_icon) : ?>
					<?php $date_icon_value = html_entity_decode($date_icon, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
					<option value="<?php echo esc_attr(str_replace('&', '&amp;', $date_icon)); ?>" <?php selected($selected_icon, $date_icon_value); ?>><?php echo esc_html($date_icon_value); ?></option>
					<?php endforeach; ?>

				</select>
				</label>
				<?php endforeach; ?>
			</td>
		</tr>
		</table>
	</section>
	<section class="pz-display-section" aria-labelledby="pz-display-card">
		<h3 id="pz-display-card"><?php esc_html_e('Link Card', 'pz-linkcard' ); ?></h3>
		<table class="form-table pz-display-table">
		<tr>
			<th scope="row"><?php esc_html_e('Separator Line', 'pz-linkcard'); ?></th>
			<td>
				<?php pz_linkcard_Checkbox($prop, 'separator', __('Display a separator line between site information and article content', 'pz-linkcard' ) ); ?>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Hide Cut-off Lines', 'pz-linkcard'); ?></th>
			<td>
				<?php pz_linkcard_Checkbox($prop, 'flg-hide-partial-lines', __('Hide text lines that are cut off at the bottom of the LinkCard.', 'pz-linkcard'). __('(Recommended)', 'pz-linkcard')); ?>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Broken Link Border', 'pz-linkcard' ); ?></th>
			<td>
				<div class="pz-color-note-row">
					<input name="properties[unlink-border-color]" type="text" value="<?php echo esc_attr($prop['unlink-border-color'] ); ?>" class="pz-sync-text pz-color pz-monospace pz-color-picker" />
					<span class="pz-note"><?php esc_html_e('* If you do not wish to change the border color, press the “Clear” button to leave it blank.', 'pz-linkcard' ); ?></span>
				</div>
			</td>
		</tr>
		</table>
	</section>
	<section class="pz-display-section" aria-labelledby="pz-display-sns">
		<h3 id="pz-display-sns"><?php esc_html_e('SNS Count', 'pz-linkcard' ); ?></h3>
		<table class="form-table pz-display-table">
		<tr>
			<th scope="row"><?php esc_html_e('Display', 'pz-linkcard' ); ?></th>
			<td>
				<ul>
					<li>
						<label>
							<input type="hidden"   name="properties[sns-tw]" value="" />
							<input type="checkbox" name="properties[sns-tw]" value="1" <?php checked($prop['sns-tw'] ); ?> />
							<?php echo wp_kses_post(__('X (Twitter)', 'pz-linkcard' ).__('* The count is not updated', 'pz-linkcard' )); ?>
						</label>
						<label>
							<input type="hidden"   name="properties[sns-tw-x]" value="" />
							<input type="checkbox" name="properties[sns-tw-x]" value="1" <?php checked($prop['sns-tw-x'] ); ?> />
							<?php echo wp_kses_post(__('Use "Tweet" instead of "Post" as the count label.', 'pz-linkcard' )); ?>
						</label>
					</li>
					<li>
						<label>
							<input type="hidden"   name="properties[sns-fb]" value="" />
							<input type="checkbox" name="properties[sns-fb]" value="1" <?php checked($prop['sns-fb'] ); ?> />
							<?php echo wp_kses_post(__('Facebook', 'pz-linkcard' ).__('* The count is not updated', 'pz-linkcard' )); ?>
						</label>
					</li>
					<li>
						<label>
							<input type="hidden"   name="properties[sns-hb]" value="" />
							<input type="checkbox" name="properties[sns-hb]" value="1" <?php checked($prop['sns-hb'] ); ?> />
							<?php echo wp_kses_post(__('Hatena', 'pz-linkcard' )); ?>
						</label>
					</li>
					<li>
						<label>
							<input type="hidden"   name="properties[sns-qiita]" value="" />
							<input type="checkbox" name="properties[sns-qiita]" value="1" <?php checked($prop['sns-qiita'] ); ?> />
							<?php echo wp_kses_post(__('Qiita likes and stocks', 'pz-linkcard' )); ?>
						</label>
					</li>
				</ul>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e('Recurrence', 'pz-linkcard' ); ?></th>
			<td>
				<?php
					echo sprintf(/* translators: Link to the related settings. */ esc_html__('The %s are on the “Advanced” tab.', 'pz-linkcard'), '<a class="pz-schedule-setting-link" href="#pz-sns-recurrence-settings">'.esc_html__('settings', 'pz-linkcard').'</a>');
				?>
			</td>
		</tr>
		</table>
	</section>
	<?php submit_button(); ?>
</div>

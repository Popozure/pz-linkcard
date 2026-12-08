<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
	$title_list	=	array(
		array( 'name' => 'ex',	'type' => 'external',	'title' => __('External Link Settings',		'pz-linkcard' )	),
		array( 'name' => 'in',	'type' => 'internal',	'title' => __('Internal Link Settings',		'pz-linkcard' )	),
	);
	$default_definitions	=	self::pz_GetOptionDefinitions();
	$render_letter_link = static function($part) {
		$link = '<a href="#pz-letter" class="pz-letter-setting-link" data-heading="pz-letter-heading-'.esc_attr($part).'">'.esc_html__('Letter', 'pz-linkcard').'</a>';
		echo '<p>'.wp_kses_post(sprintf(/* translators: Link to the related settings. */ __('Configure the text appearance on the %s tab.', 'pz-linkcard'), $link)).'</p>';
	};
	$render_card_items = function($prefix, $group) {
		echo '<tr><th scope="row">'.esc_html__('Display Items', 'pz-linkcard').'</th><td><div class="pz-card-item-selects">';
		$definitions = self::pz_GetOptionDefinitions();
		for ($i = 1; $i <= 5; $i++) {
			$name = $prefix.'-'.$group.'-type-'.$i;
			$value = $this->options[$name] ?? $definitions[$name]['default'];
			echo '<label><span>'.esc_html($i).'</span><select name="properties['.esc_attr($name).']">';
			foreach (self::pz_GetCardItemChoices($group) as $key => $label) {
				echo '<option value="'.esc_attr($key).'"'.selected($value, $key, false).'>'.esc_html($label).'</option>';
			}
			echo '</select></label>';
		}
		echo '</div>';
		if ($group === 'info') {
			$name = $prefix.'-info-scroll';
			echo '<p><label><input type="hidden" name="properties['.esc_attr($name).']" value="" /><input type="checkbox" name="properties['.esc_attr($name).']" value="1" '.checked($this->options[$name] ?? null, 1, false).' />'.esc_html__('Drag to reveal overflowing items.', 'pz-linkcard').'</label></p>';
		}
		echo '</td></tr>';
	};
	foreach ($title_list as $t) {
		echo	'<div class="pz-page'.$pz_page_active('pz-'.$t['type'] ).'" id="pz-'.esc_attr($t['type']).'">';
		echo	'<div class="pz-submit-float">';
		submit_button();
		echo	'</div>';

		echo	'<h2>'.esc_html($t['title']).$help_open.$t['type'].'-link'.$help_close.'</h2>';

		// 入力項目のHTMLテンプレート
		$temp_color				=	'<tr><th scope="row">%s</th><td><input name="properties[%s]" type="color" value="%s" class="pz-sync-text pz-letter-color-code" /><input name="properties[%s]" type="text"  value="%s" class="pz-sync-text" /></td></tr>';
		$temp_text				=	'<tr><th scope="row">%s</th><td><input name="properties[%s]" type="text" value="%s" size="%s" class="%s" %s />%s</td></tr>';
		$temp_checkbox			=	'<tr><th scope="row">%s</th><td><label><input type="hidden" name="properties[%s]" value="" /><input type="checkbox" %s value="1" %s />%s</label></td></tr>';
		$temp_select			=	'<tr><th scope="row">%s</th><td><select %s class="%s" %s >%s</select></td>%s</tr>';
		$echo_card_appearance	=	function($t, $prop, $state = '' ) {
			$prefix				=	$t['name'].$state;
			$is_hover			=	($state === '-hover' );
			$enabled_default	=	$is_hover ? 0 : 1;

			echo				'<tr><th scope="row">'.esc_html__('Adjustment', 'pz-linkcard' ).'</th><td><span class="pz-card-prop-row">';
			$item_name			=	$prefix.'-transform-enabled';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : 1;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Enabled', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			foreach	(array('x' => array(__('Horizontal', 'pz-linkcard' ), -100, 100, 0, 'px' ), 'y' => array(__('Vertical', 'pz-linkcard' ), -100, 100, 0, 'px' ), 'rotate' => array(__('Rotate', 'pz-linkcard' ), -360, 360, 0, 'deg' ), 'scale' => array(__('Scale', 'pz-linkcard' ), 1, 200, 100, '%' ) ) as $transform_key => $transform_item ) {
				$item_name		=	$prefix.'-transform-'.$transform_key;
				$item_value		=	isset($prop[$item_name] ) ? intval($prop[$item_name] ) : $transform_item[3];
				$item_center	=	($transform_item[1] < 0 || $transform_key === 'scale') ? ' data-center="'.esc_attr($transform_item[3] ).'"' : '';
				echo			'<label class="pz-card-prop-number"><span>'.esc_html($transform_item[0] ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="'.esc_attr($transform_item[1] ).'" max="'.esc_attr($transform_item[2] ).'" step="1" /><span>'.esc_html($transform_item[4] ).'</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="'.esc_attr($transform_item[1] ).'" max="'.esc_attr($transform_item[2] ).'" step="1"'.$item_center.' /></span></label>';
			}
			$item_name			=	$prefix.'-opacity';
			$item_value			=	isset($prop[$item_name] ) ? max(0, min(100, intval($prop[$item_name] ) ) ) : 100;
			echo				'<label class="pz-card-prop-number"><span>'.esc_html__('Opacity', 'pz-linkcard' ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="100" step="1" /><span>%</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="100" step="1" data-center="100" /></span></label>';
			echo				'</span></td></tr>';

			echo				'<tr><th scope="row">'.esc_html__('Background Color', 'pz-linkcard' ).'</th><td><span class="pz-card-prop-row">';
			$item_name			=	$prefix.'-bg-enabled';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : $enabled_default;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Enabled', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			$item_name			=	$prefix.'-bg-color';
			$item_value			=	isset($prop[$item_name] ) ? $prop[$item_name] : '';
			echo				'<label class="pz-card-prop-color"><span>'.esc_html__('Color', 'pz-linkcard' ).'</span><input type="text" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" class="pz-sync-text pz-color pz-monospace pz-color-picker" /></label>';
			$item_name			=	$prefix.'-bg-image';
			$item_value			=	isset($prop[$item_name] ) ? esc_attr($prop[$item_name] ) : '';
			echo				'<label class="pz-card-prop-bulk"><span>'.esc_html__('Batch Specified Properties', 'pz-linkcard' ).'</span><span class="pz-card-prop-media"><input type="text" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value).'" size="80" class="large-text" maxlength="300" /><button type="button" class="button pz-media-select-image" data-target="properties['.esc_attr($item_name ).']" data-format="css-url">'.esc_html__('Media', 'pz-linkcard' ).'</button></span></label>';
			echo				'</span></td></tr>';

			$border_row_class	=	$is_hover ? ' class="pz-admin-only"' : '';
			echo				'<tr'.$border_row_class.'><th scope="row">'.esc_html__('Border Color', 'pz-linkcard' ).'</th><td><span class="pz-card-prop-row">';
			$item_name			=	$prefix.'-border-enabled';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : $enabled_default;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Enabled', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			$item_name			=	$prefix.'-border-color';
			$item_value			=	isset($prop[$item_name] ) ? $prop[$item_name] : '';
			echo				'<label class="pz-card-prop-color"><span>'.esc_html__('Color', 'pz-linkcard' ).'</span><input type="text" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" class="pz-sync-text pz-color pz-monospace pz-color-picker" /></label>';
			$item_name			=	$prefix.'-border-style';
			$item_value			=	isset($prop[$item_name] ) ? $prop[$item_name] : 'solid';
			echo				'<label class="pz-card-prop-select"><span>'.esc_html__('Style', 'pz-linkcard' ).'</span><select name="properties['.esc_attr($item_name).']">';
			foreach	(LIST_BORDER as $option_value => $option_text ) {
				echo			'<option value="'.esc_attr($option_value ).'"'.selected($item_value, $option_value, false ).'>'.esc_html($option_text ).'</option>';
			}
			echo				'</select></label>';
			$item_name			=	$prefix.'-border-width';
			$item_value			=	isset($prop[$item_name] ) ? intval($prop[$item_name] ) : 1;
			echo				'<label class="pz-card-prop-number"><span>'.esc_html__('Width', 'pz-linkcard' ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="64" step="1" /><span>px</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="64" step="1" /></span></label>';
			$item_name			=	$prefix.'-border-radius';
			$item_value			=	isset($prop[$item_name] ) ? intval($prop[$item_name] ) : 4;
			echo				'<label class="pz-card-prop-number"><span>'.esc_html__('Rounded Corners', 'pz-linkcard' ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="64" step="1" /><span>px</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="64" step="1" /></span></label>';
			echo				'</span></td></tr>';

			echo				'<tr><th scope="row">'.esc_html__('Shadow', 'pz-linkcard' ).'</th><td><span class="pz-card-prop-row">';
			$item_name			=	$prefix.'-shadow-enabled';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : 0;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Enabled', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			$item_name			=	$prefix.'-shadow-color';
			$item_value			=	isset($prop[$item_name] ) ? $prop[$item_name] : '#aaaacc';
			echo				'<label class="pz-card-prop-color"><span>'.esc_html__('Color', 'pz-linkcard' ).'</span><input type="text" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" class="pz-sync-text pz-color pz-monospace pz-color-picker" /></label>';
			foreach	(array('x' => __('Horizontal', 'pz-linkcard' ), 'y' => __('Vertical', 'pz-linkcard' ), 'blur' => __('Blur', 'pz-linkcard' ), 'spread' => __('Spread', 'pz-linkcard' ) ) as $shadow_key => $shadow_label ) {
				$item_name		=	$prefix.'-shadow-'.$shadow_key;
				$item_value		=	isset($prop[$item_name] ) ? intval($prop[$item_name] ) : ($shadow_key === 'spread' ? 0 : 8);
				$item_min		=	in_array($shadow_key, array('blur', 'spread' ), true ) ? 0 : -64;
				echo			'<label class="pz-card-prop-number"><span>'.esc_html($shadow_label ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="'.esc_attr($item_min ).'" max="64" step="1" /><span>px</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="'.esc_attr($item_min ).'" max="64" step="1" /></span></label>';
			}
			$item_name			=	$prefix.'-shadow-inset';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : 0;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Inner Shadow', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			echo				'</span></td></tr>';

			echo				'<tr><th scope="row">'.esc_html__('Change Duration', 'pz-linkcard' ).'</th><td><span class="pz-card-prop-row">';
			$item_name			=	$prefix.'-transition';
			$item_value			=	number_format(isset($prop[$item_name] ) ? floatval($prop[$item_name] ) : 0, 1, '.', '' );
			echo				'<label class="pz-card-prop-number"><span>'.esc_html__('Seconds', 'pz-linkcard' ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="10" step="0.1" /><span>s</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="10" step="0.1" /></span></label>';
			echo				'</span></td></tr>';
		};

		$echo_part_appearance	=	function($t, $prop, $part ) use ($default_definitions ) {
			$prefix				=	$t['name'].'-'.$part;
			$enabled_default	=	0;

			echo				'<tr><th scope="row">'.esc_html__('Adjustment', 'pz-linkcard' ).'</th><td><span class="pz-card-prop-row">';
			$item_name			=	$prefix.'-transform-enabled';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : $enabled_default;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Enabled', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			foreach	(array('x' => array(__('Horizontal', 'pz-linkcard' ), -100, 100, 0, 'px' ), 'y' => array(__('Vertical', 'pz-linkcard' ), -100, 100, 0, 'px' ), 'rotate' => array(__('Rotate', 'pz-linkcard' ), -360, 360, 0, 'deg' ), 'scale' => array(__('Scale', 'pz-linkcard' ), 1, 200, 100, '%' ) ) as $transform_key => $transform_item ) {
				$item_name		=	$prefix.'-transform-'.$transform_key;
				$item_value		=	isset($prop[$item_name] ) ? intval($prop[$item_name] ) : $transform_item[3];
				$item_center	=	($transform_item[1] < 0 || $transform_key === 'scale') ? ' data-center="'.esc_attr($transform_item[3] ).'"' : '';
				echo			'<label class="pz-card-prop-number"><span>'.esc_html($transform_item[0] ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="'.esc_attr($transform_item[1] ).'" max="'.esc_attr($transform_item[2] ).'" step="1" /><span>'.esc_html($transform_item[4] ).'</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="'.esc_attr($transform_item[1] ).'" max="'.esc_attr($transform_item[2] ).'" step="1"'.$item_center.' /></span></label>';
			}
			echo				'</span></td></tr>';

			echo				'<tr><th scope="row">'.esc_html__('Background Color', 'pz-linkcard' ).'</th><td><span class="pz-card-prop-row">';
			$item_name			=	$prefix.'-bg-enabled';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : $enabled_default;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Enabled', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			$item_name			=	$prefix.'-bg-color';
			$item_value			=	isset($prop[$item_name] ) ? $prop[$item_name] : '';
			echo				'<label class="pz-card-prop-color"><span>'.esc_html__('Color', 'pz-linkcard' ).'</span><input type="text" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" class="pz-sync-text pz-color pz-monospace pz-color-picker" /></label>';
			echo				'</span></td></tr>';

			echo				'<tr><th scope="row">'.esc_html__('Border Color', 'pz-linkcard' ).'</th><td><span class="pz-card-prop-row">';
			$item_name			=	$prefix.'-border-enabled';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : $enabled_default;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Enabled', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			$item_name			=	$prefix.'-border-color';
			$item_value			=	isset($prop[$item_name] ) ? $prop[$item_name] : '';
			echo				'<label class="pz-card-prop-color"><span>'.esc_html__('Color', 'pz-linkcard' ).'</span><input type="text" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" class="pz-sync-text pz-color pz-monospace pz-color-picker" /></label>';
			$item_name			=	$prefix.'-border-style';
			$item_value			=	isset($prop[$item_name] ) ? $prop[$item_name] : 'solid';
			echo				'<label class="pz-card-prop-select"><span>'.esc_html__('Style', 'pz-linkcard' ).'</span><select name="properties['.esc_attr($item_name).']">';
			foreach	(LIST_BORDER as $option_value => $option_text ) {
				echo			'<option value="'.esc_attr($option_value ).'"'.selected($item_value, $option_value, false ).'>'.esc_html($option_text ).'</option>';
			}
			echo				'</select></label>';
			$item_name			=	$prefix.'-border-width';
			$item_value			=	isset($prop[$item_name] ) ? intval($prop[$item_name] ) : 1;
			echo				'<label class="pz-card-prop-number"><span>'.esc_html__('Width', 'pz-linkcard' ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="64" step="1" /><span>px</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="64" step="1" /></span></label>';
			$item_name			=	$prefix.'-border-radius';
			$item_value			=	isset($prop[$item_name] ) ? intval($prop[$item_name] ) : 4;
			echo				'<label class="pz-card-prop-number"><span>'.esc_html__('Rounded Corners', 'pz-linkcard' ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="64" step="1" /><span>px</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="0" max="64" step="1" /></span></label>';
			echo				'</span></td></tr>';

			echo				'<tr><th scope="row">'.esc_html__('Shadow', 'pz-linkcard' ).'</th><td><span class="pz-card-prop-row">';
			$item_name			=	$prefix.'-shadow-enabled';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : $enabled_default;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Enabled', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			$item_name			=	$prefix.'-shadow-color';
			$item_value			=	isset($prop[$item_name] ) ? $prop[$item_name] : '#aaaacc';
			echo				'<label class="pz-card-prop-color"><span>'.esc_html__('Color', 'pz-linkcard' ).'</span><input type="text" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" class="pz-sync-text pz-color pz-monospace pz-color-picker" /></label>';
			foreach	(array('x' => __('Horizontal', 'pz-linkcard' ), 'y' => __('Vertical', 'pz-linkcard' ), 'blur' => __('Blur', 'pz-linkcard' ), 'spread' => __('Spread', 'pz-linkcard' ) ) as $shadow_key => $shadow_label ) {
				$item_name		=	$prefix.'-shadow-'.$shadow_key;
				$item_value		=	isset($prop[$item_name] ) ? intval($prop[$item_name] ) : ($shadow_key === 'spread' ? 0 : 8);
				$item_min		=	in_array($shadow_key, array('blur', 'spread' ), true ) ? 0 : -64;
				echo			'<label class="pz-card-prop-number"><span>'.esc_html($shadow_label ).'</span><span><input type="number" name="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="'.esc_attr($item_min ).'" max="64" step="1" /><span>px</span><input type="range" class="pz-card-range" data-target="properties['.esc_attr($item_name).']" value="'.esc_attr($item_value ).'" min="'.esc_attr($item_min ).'" max="64" step="1" /></span></label>';
			}
			$item_name			=	$prefix.'-shadow-inset';
			$item_value			=	array_key_exists($item_name, $prop ) ? $prop[$item_name] : 0;
			echo				'<label class="pz-card-prop-switch"><span>'.esc_html__('Inner Shadow', 'pz-linkcard' ).'</span><input type="hidden" name="properties['.esc_attr($item_name).']" value="" /><input type="checkbox" name="properties['.esc_attr($item_name).']" value="1" '.checked($item_value, 1, false ).' /><span class="pz-card-switch-ui"></span></label>';
			echo				'</span></td></tr>';
		};

		// 基本設定
		$copy_from_prefix		=	$t['name'] === 'ex' ? 'in' : 'ex';
		$copy_button_label		=	$t['name'] === 'ex'
			? __('Copy Settings from Internal Link', 'pz-linkcard' )
			: __('Copy Settings from External Link', 'pz-linkcard' );
		$copy_confirm_message	=	$t['name'] === 'ex'
			? __('Are you sure you want to overwrite the external link settings?', 'pz-linkcard' )
			: __('Are you sure you want to overwrite the internal link settings?', 'pz-linkcard' );
		echo	'<p><button type="button" class="button pz-copy-link-settings" data-pz-copy-from="'.esc_attr($copy_from_prefix ).'" data-pz-copy-to="'.esc_attr($t['name'] ).'" data-pz-confirm="'.esc_attr($copy_confirm_message ).'">'.esc_html($copy_button_label ).'</button></p>';

		echo	'<section class="pz-card-settings-section"><h3>'.esc_html__('Basic', 'pz-linkcard' ).'</h3>';
		echo	'<table class="form-table pz-card-settings-table">';

		// リンクを新しいウィンドウまたはタブで開く
		$item_name			=	$t['name'].'-target';
		if	(array_key_exists($item_name, $default_definitions ) ) {
			$item_value		=	esc_attr($prop[$item_name] );
			$item_list		=	LIST_NEWTAB;
			$item_title		=	__('Open New Window/Tab', 'pz-linkcard' );
			$item_notice	=	'';
			$item_enabled	=	true;
			pz_linkcard_echo_list($item_name, $item_value, $item_list, $item_title, $item_notice,  $item_enabled );
		} else {
			$item_value		=	'';
			$item_list		=	LIST_INTERNAL;
			$item_title		=	__('Open New Window/Tab', 'pz-linkcard' );
			$item_notice	=	'';
			$item_enabled	=	false;
			pz_linkcard_echo_list($item_name, $item_value, $item_list, $item_title, $item_notice,  $item_enabled );
		}

		echo			'</table></section>';

		// サイト情報の設定
		$item_header		=	__('Site Information',	'pz-linkcard' );
		echo			'<section class="pz-card-settings-section"><h3>'.wp_kses_post($item_header).'</h3>';
		echo			'<table class="form-table pz-card-settings-table">';
		$render_card_items($t['name'], 'info');

		// サイト名の後ろに表示するテキスト
		$item_title			=	__('Text',	'pz-linkcard' );
		$item_notice		=	__('Enter a string to display after the site name.', 'pz-linkcard' );
		$item_class			=	'regular-text';
		$item_name			=	$t['name'].'-added-text';
		$item_value			=	esc_attr($prop[$item_name] );
		$item_list		=	array(
			__('External site',			'pz-linkcard' ),
			__('This site',				'pz-linkcard' ),
			__('This page',				'pz-linkcard' ),
		);
		echo			'<tr><th scope="row">'.wp_kses_post($item_title).'</th><td>';
		echo			'<label><input type="text" name="properties['.esc_attr($item_name ).']" value="'.esc_attr($item_value ).'" class="'.esc_attr($item_class ).'" list="datalist-'.esc_attr($item_name ).'" /></label>';
		echo			'<datalist id="datalist-'.esc_attr($item_name ).'">';
		foreach			($item_list			as	$value ) {
			echo		'<option value="'.esc_attr($value ).'">'.esc_attr($value ).'</option>';
		}
		echo			'</datalist>';
		if				($item_notice ) {
			echo		'<p>'.wp_kses_post($item_notice).'</p>';
		}
		$render_letter_link('added');
		echo			'</td></tr>';

		// サイトアイコンの取得方法
		$item_title	=			__('Site Icon Retrieval Method', 'pz-linkcard' );
		$item_name			=	$t['name'].'-siteicon';
		$item_notice		=	'';
		if	(array_key_exists($item_name, $default_definitions ) ) {
			$s_name			=	'name="properties['.esc_attr($item_name).']"';
			$item_class		=	'';
			$s_switch		=	'';
			$item_value		=	esc_attr($prop[$item_name] );
			$item_value_list	=
				array(
					''		=>	__('None',					'pz-linkcard' ),
					'1'		=>	__('Direct',				'pz-linkcard' ),
					'13'	=>	__('Direct > Use WebAPI',	'pz-linkcard' ),
					'3'		=>	__('Use WebAPI',			'pz-linkcard' ),
				);
			$s_option		=	'';
		} else {
			$s_name			=	'';
			$item_class		=	'';
			$s_switch		=	'disabled="disabled"';
			$item_value		=	'';
			$item_value_list	=	LIST_INTERNAL;
		}
		foreach		($item_value_list		as	$value	=>	$description ) {
			$s_option	.=	'<option value="'.$value.'" '.($item_value == $value ? 'selected="selected"' : '' ).'>'.$description.'</option>';
		}
		echo	wp_kses(sprintf($temp_select,   $item_title, $s_name, $item_class, $s_switch, $s_option, $item_notice ), pz_linkcard_settings_allowed_html());

		// サイトアイコンの代替テキスト
		$item_title	=		__('Alternative text', 'pz-linkcard' );
		$item_name		=		$t['name'].'-siteicon-alt';
		$s_len		=		'';
		$item_class	=		'regular-text';
		$item_notice		=		'';
		if	(array_key_exists($item_name, $default_definitions ) ) {
			$s_name		=	'name="properties['.esc_attr($item_name).']"';
			$item_value	=	esc_attr($prop[$item_name] );
			$s_switch	=	'';
		} else {
			$s_name		=	'';
			$item_value	=	__('Use the same setting as Internal Link', 'pz-linkcard' );;
			$s_switch	=	'disabled="disabled"';
		}
		echo	wp_kses(sprintf($temp_text, $item_title, $s_name, $item_value, $s_len, $item_class, $s_switch, $item_notice ), pz_linkcard_settings_allowed_html());

		echo	'</table></section>';

		// 記事内容の設定
		$item_title		=	__('Article Content',	'pz-linkcard' );
		echo			'<section class="pz-card-settings-section"><h3>'.wp_kses_post($item_title).'</h3>';
		echo			'<table class="form-table pz-card-settings-table pz-card-article-content-table">';
		$render_card_items($t['name'], 'content');

		// 記事内容の取得方法
		$item_title	=		__('Content Retrieval Method', 'pz-linkcard' );
		$item_name		=		$t['name'].'-get-from';
		$item_notice		=		'';
		if	(array_key_exists($item_name, $default_definitions ) ) {
			$s_name			=	'name="properties['.esc_attr($item_name).']"';
			$item_class		=	'pz-sync-check';
			$s_switch		=	'';
			$item_value		=	esc_attr($prop[$item_name] );
			$item_value_list	=
				array(
					''			=>	__('Always generate the excerpt from the latest article content', 							'pz-linkcard' ),
					'1'			=>	__('Always use the latest article content, giving priority to the "Excerpt" field',			'pz-linkcard' ),
					'3'			=>	__('Always use the latest article content, giving priority to the specified custom field',	'pz-linkcard' ),
					'2'			=>	__('Always display the content saved in Card Manager', 										'pz-linkcard' ),
				);
			$s_option		=	'';
		} else {
			$s_name			=	'';
			$item_class		=	'';
			$s_switch		=	'disabled="disabled"';
			$item_value		=	'';
			if	($t['name'] == 'th' ) {
				$item_value_list	=	LIST_INTERNAL;
			} else {
				$item_value_list	=	array();
			}
		}
		foreach		($item_value_list		as	$value	=>	$description ) {
			
			if	(($t['name'] == 'ex' ) && ($value == '' || $value == '1' || $value == '3' ) ) {
				$dis		=	'disabled="disabled"';
			} else {
				$dis		=	'';
			}

			$s_option	.=	'<option value="'.$value.'" '.($item_value == $value ? 'selected="selected"' : '' ).' '.$dis.'>'.$description.'</option>';
		}
		echo	wp_kses(sprintf($temp_select,   $item_title, $s_name, $item_class, $s_switch, $s_option, $item_notice ), pz_linkcard_settings_allowed_html());

		// タイトル用カスタムフィールド
		$item_name			=	$t['name'].'-field-title';
		$item_value			=	'';
		$item_list			=	$meta_list;
		$item_title			=	__('Custom Field (Title)',		'pz-linkcard' );
		$item_notice		=	'';
		$item_class			=	'';
		$item_disabled		=	null;
		if	(array_key_exists($item_name, $default_definitions ) ) {
			$item_value		=	$prop[$item_name];
		} else {
			if	($t['name'] == 'th' ) {
				$item_value	=	__('Use the same setting as Internal Link', 'pz-linkcard' );
			}
			$item_disabled		=	'disabled="disabled"';
		}
		pz_linkcard_echo_combo($item_name, $item_value, $item_list, $item_title, $item_notice, $item_class, 99, $item_disabled );

		// 抜粋文用カスタムフィールド
		$item_name			=	$t['name'].'-field-excerpt';
		$item_value			=	'';
		$item_list			=	$meta_list;
		$item_title			=	__('Custom Field (Excerpt)',	'pz-linkcard' );
		$item_notice		=	'';
		$item_class			=	'';
		$item_disabled		=	null;
		if	(array_key_exists($item_name, $default_definitions ) ) {
			$item_value		=	$prop[$item_name];
		} else {
			if	($t['name'] == 'th' ) {
				$item_value	=	__('Use the same setting as Internal Link', 'pz-linkcard' );
			}
			$item_disabled		=	'disabled="disabled"';
		}
		pz_linkcard_echo_combo($item_name, $item_value, $item_list, $item_title, $item_notice, $item_class, 99, $item_disabled );

		// リンク種別ごとの追加項目
		switch	($t['name'] ) {
		case	'ex':
			$item_name		=	null;
			$item_value		=	null;
			$item_title		=	__('Reserved', 'pz-linkcard' );
			$item_notice	=	__('Reserved', 'pz-linkcard' );
			$item_enabled	=	false;
			echo	'<tr><th>'.wp_kses_post($item_title).'</th><td>';
			pz_linkcard_echo_checkbox($item_name, $item_value, $item_list, $item_title, $item_notice, $item_enabled );
			echo	'</td></tr>';
			echo	'<tr><th>'.wp_kses_post($item_title).'</th><td>';
			pz_linkcard_echo_checkbox($item_name, $item_value, $item_list, $item_title, $item_notice, $item_enabled );
			echo	'</td></tr>';
			break;

		case	'in':
			$item_name		=	'in-get-url';
			$item_value		=	$prop[$item_name];
			$item_list		=	null;
			$item_title		=	__('HTTP Retrieval Fallback', 'pz-linkcard' );
			$item_notice	=	__('If an internal URL cannot be resolved to a post, category, or tag, retrieve its content over HTTP.', 'pz-linkcard' );
			$item_enabled	=	true;
			echo	'<tr><th>'.wp_kses_post($item_title).'</th><td>';
			pz_linkcard_echo_checkbox($item_name, $item_value, $item_list, $item_title, $item_notice, $item_enabled );
			echo	'</td></tr>';

			$item_name		=	null;
			$item_value		=	null;
			$item_list		=	null;
			$item_title		=	__('Reserved', 'pz-linkcard' );
			$item_notice	=	__('Reserved', 'pz-linkcard' );
			$item_enabled	=	false;
			echo	'<tr><th>'.wp_kses_post($item_title).'</th><td>';
			pz_linkcard_echo_checkbox($item_name, $item_value, $item_list, $item_title, $item_notice, $item_enabled );
			echo	'</td></tr>';
			break;

		default:
			$item_name		=	null;
			$item_value		=	null;
			$item_title		=	__('Reserved', 'pz-linkcard' );
			$item_notice	=	__('Use the same setting as Internal Link', 'pz-linkcard' );
			$item_enabled	=	false;
			echo	'<tr><th>'.wp_kses_post($item_title).'</th><td>';
			pz_linkcard_echo_checkbox($item_name, $item_value, $item_list, $item_title, $item_notice, $item_enabled );
			echo	'</td></tr>';
			echo	'<tr><th>'.wp_kses_post($item_title).'</th><td>';
			pz_linkcard_echo_checkbox($item_name, $item_value, $item_list, $item_title, $item_notice, $item_enabled );
			echo	'</td></tr>';
		}
		echo	'</table></section>';

		echo	'<section class="pz-card-settings-section"><h3>'.esc_html__('Link Card', 'pz-linkcard' ).'</h3>';
		echo	'<table class="form-table pz-card-settings-table">';

		// リンクカードの外観設定

		// 通常時の外観
		$echo_card_appearance($t, $prop );
		echo			'</table></section>';

		echo	'<section class="pz-card-settings-section"><h3>'.esc_html__('On Hover', 'pz-linkcard' ).'</h3>';
		echo	'<p><button type="button" class="button pz-copy-card-to-hover" data-pz-card-prefix="'.esc_attr($t['name'] ).'">'.esc_html__('Copy Settings from Link Card', 'pz-linkcard' ).'</button></p>';
		echo	'<table class="form-table pz-card-settings-table">';
		$echo_card_appearance($t, $prop, '-hover' );
		echo			'</table></section>';
		// 見出しの設定
		$item_title		=	__('Heading',	'pz-linkcard' );
		echo			'<section class="pz-card-settings-section"><h3>'.wp_kses_post($item_title).'</h3>';
		echo			'<table class="form-table pz-card-settings-table">';

		// 見出しテキスト
		$item_title			=	__('Text',	'pz-linkcard' );
		$item_notice		=	__('Enter text to display over the top border.', 'pz-linkcard' );
		$item_class			=	'regular-text';
		$item_name			=	$t['name'].'-heading-text';
		$item_value			=	esc_attr($prop[$item_name] );
		$item_list		=	array(
			__('External site',			'pz-linkcard' ),
			__('This site',				'pz-linkcard' ),
			__('This page',				'pz-linkcard' ),
			__('Reference',				'pz-linkcard' ),
		);
		echo			'<tr><th scope="row">'.wp_kses_post($item_title).'</th><td>';
		echo			'<label><input type="text" name="properties['.esc_attr($item_name ).']" value="'.esc_attr($item_value ).'" class="'.esc_attr($item_class ).'" list="datalist-'.esc_attr($item_name ).'" /></label>';
		echo			'<datalist id="datalist-'.esc_attr($item_name ).'">';
		foreach			($item_list			as	$value ) {
			echo		'<option value="'.esc_attr($value ).'">'.esc_attr($value ).'</option>';
		}
		echo			'</datalist>';
		if				($item_notice ) {
			echo		'<p>'.wp_kses_post($item_notice).'</p>';
		}
		$render_letter_link('heading');
		echo			'</td></tr>';
		$echo_part_appearance($t, $prop, 'heading' );
		echo			'</table></section>';



		// 続きを読むボタンの設定
		$item_header		=	__('More',	'pz-linkcard' );
		echo			'<section class="pz-card-settings-section"><h3>'.wp_kses_post($item_header).'</h3>';
		echo			'<table class="form-table pz-card-settings-table">';

		// 続きを読むボタンのテキスト
		$item_title			=	__('Text',	'pz-linkcard' );
		$item_notice		=	__('Enter text to display over the lower-right corner of the article content.', 'pz-linkcard' );
		$item_class			=	'regular-text';
		$item_name			=	$t['name'].'-more-text';
		$item_value			=	esc_attr($prop[$item_name] );
		$item_list		=	array(
			__('More...',				'pz-linkcard' ),
			__('Read more',				'pz-linkcard' ),
			__('Go read the article',	'pz-linkcard' ),
		);
		echo			'<tr><th scope="row">'.wp_kses_post($item_title).'</th><td>';
		echo			'<label><input type="text" name="properties['.esc_attr($item_name ).']" value="'.esc_attr($item_value ).'" class="'.esc_attr($item_class ).'" list="datalist-'.esc_attr($item_name ).'" /></label>';
		echo			'<datalist id="datalist-'.esc_attr($item_name ).'">';
		foreach			($item_list			as	$value ) {
			echo		'<option value="'.esc_attr($value ).'">'.esc_attr($value ).'</option>';
		}
		echo			'</datalist>';
		if				($item_notice ) {
			echo		'<p>'.wp_kses_post($item_notice).'</p>';
		}
		$render_letter_link('more');
		echo			'</td></tr>';
		$echo_part_appearance($t, $prop, 'more' );
		echo			'</table></section>';

		// サムネイルの設定
		echo	'<section class="pz-card-settings-section"><h3>'.esc_html__('Thumbnail', 'pz-linkcard' ).'</h3>';
		echo	'<table class="form-table pz-card-settings-table">';

		// サムネイルの取得方法
		$item_title	=		__('Thumbnail', 'pz-linkcard' );
		$item_name		=		$t['name'].'-thumbnail';
		$item_notice		=		'';
		if	(array_key_exists($item_name, $default_definitions ) ) {
			$s_name			=	'name="properties['.esc_attr($item_name).']"';
			$item_class		=	'pz-sync-check';
			$s_switch		=	'';
			$item_value		=	esc_attr($prop[$item_name] );
			$item_value_list	=
				array(
					''			=>	__('None',					'pz-linkcard' ),
					'1'			=>	__('Direct',				'pz-linkcard' ),
					'13'		=>	__('Direct > Use WebAPI',	'pz-linkcard' ),
					'3'			=>	__('Use WebAPI',			'pz-linkcard' ),
				);
			$s_option		=	'';
		} else {
			$s_name			=	'';
			$item_class		=	'';
			$s_switch		=	'disabled="disabled"';
			$item_value		=	'';
			$item_value_list	=	LIST_INTERNAL;
		}
		foreach		($item_value_list		as	$value	=>	$description ) {
			$s_option	.=	'<option value="'.$value.'" '.($item_value == $value ? 'selected="selected"' : '' ).'>'.$description.'</option>';
		}
		echo	wp_kses(sprintf($temp_select,   $item_title, $s_name, $item_class, $s_switch, $s_option, $item_notice ), pz_linkcard_settings_allowed_html());

		// サムネイル画像サイズ
		$item_title	=		__('Thumbnail Size', 'pz-linkcard' );
		$item_name		=		$t['name'].'-thumbnail-size';
		$item_notice		=		'';
		if	(array_key_exists($item_name, $default_definitions ) ) {
			$s_name			=	'name="properties['.esc_attr($item_name).']"';
			$item_class		=	'pz-sync-check';
			$s_switch		=	'';
			$item_value		=	esc_attr($prop[$item_name] );
			$item_value_list	=
				array(
					'thumbnail'	=>	__('Thumbnail (150px)', 'pz-linkcard' ),
					'medium'	=>	__('Medium (300px)', 'pz-linkcard' ),
					'large'		=>	__('Large (1024px)', 'pz-linkcard' ),
				);
			$s_option		=	'';
		} else {
			$s_name			=	'';
			$item_class		=	'';
			$s_switch		=	'disabled="disabled"';
			$item_value		=	'';
			$item_value_list	=	LIST_INTERNAL;
		}
		foreach		($item_value_list		as	$value	=>	$description ) {
			$s_option	.=	'<option value="'.$value.'" '.($item_value == $value ? 'selected="selected"' : '' ).'>'.$description.'</option>';
		}
		echo	wp_kses(sprintf($temp_select,   $item_title, $s_name, $item_class, $s_switch, $s_option, $item_notice ), pz_linkcard_settings_allowed_html());

		// サムネイルの代替テキスト
		$item_title	=		__('Thumbnail Alt Text', 'pz-linkcard' );
		$item_name		=		$t['name'].'-thumbnail-alt';
		$s_len		=		'';
		$item_class	=		'regular-text';
		$item_notice		=		'';
		if	(array_key_exists($item_name, $default_definitions ) ) {
			$s_name		=	'name="properties['.esc_attr($item_name).']"';
			$item_value	=	esc_attr($prop[$item_name] );
			$s_switch	=	'';
		} else {
			$s_name		=	'';
			$item_value	=	__('Use the same setting as Internal Link', 'pz-linkcard' );;
			$s_switch	=	'disabled="disabled"';
		}
		echo	wp_kses(sprintf($temp_text, $item_title, $s_name, $item_value, $s_len, $item_class, $s_switch, $item_notice ), pz_linkcard_settings_allowed_html());
		$echo_part_appearance($t, $prop, 'thumbnail' );

		echo	'</table></section>';

		submit_button();
		echo	'</div>';
	}

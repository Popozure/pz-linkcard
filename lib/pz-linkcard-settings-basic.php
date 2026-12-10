<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="pz-page<?php echo esc_attr($pz_page_active('pz-basic' )); ?>" id="pz-basic">
	<div class="pz-submit-float"><?php submit_button(); ?></div>

	<div class="pz-tips" style="
		display: none;
		margin: 0 -8px 0 -8px;
		padding: 4px 2px 2px 4px;
		width: 100%;
		border: 1px solid #000;
		border-radius: 4px;
		box-shadow: inset 4px 4px 4px rgba(0,0,0,0.5);
		background-color: #eff;
		color: #444;">
	</div>

	<section class="pz-settings-detail-section">
	<h2><?php echo wp_kses_post(__('Basic Settings', 'pz-linkcard' ).$help_open.'basic'.$help_close); ?></h2>
	<table class="form-table">
<?php
	// 簡単書式設定
	$item_name			=	'special-format';
	$item_list			=	array(
		''					=>	__('None',								'pz-linkcard' ),
		'LkC'				=>	__('Pz-LkC Default',					'pz-linkcard' ),
		'hbc'				=>	__('Normal',							'pz-linkcard' ),
		'cmp'				=>	__('Compact',							'pz-linkcard' ),
		'smp'				=>	__('Simple',							'pz-linkcard' ),
		'floating'			=>	__('Floating border',					'pz-linkcard' ),
		'floating2'			=>	__('Floating border 2',					'pz-linkcard' ),
		'sticky-note'		=>	__('Sticky Note',						'pz-linkcard' ),
		'accent'			=>	__('Accent (Thick)',					'pz-linkcard' ),
		'accent2'			=>	__('Accent (Thin)',						'pz-linkcard' ),
		'JIN'				=>	__('Headline',							'pz-linkcard' ),
		'sqr'				=>	__('Square',							'pz-linkcard' ),
		'glass'				=>	__('Glass',								'pz-linkcard' ),
		'metal'				=>	__('Metal',								'pz-linkcard' ),

//		'trianglify'		=>	__('Triangle Mesh',						'pz-linkcard' ),

		'rising-hearts'		=>	__('Rising hearts',						'pz-linkcard' ),
		'falling-stars'		=>	__('Falling stars',						'pz-linkcard' ),
		'star-road'			=>	__('Star Road',							'pz-linkcard' ),
		'falling-snow'		=>	__('Falling snow',						'pz-linkcard' ),
		'snow-crystals'		=>	__('Snow Crystals',						'pz-linkcard' ),
		'falling-sakura'	=>	__('Cherry blossom petals',				'pz-linkcard' ),
//		'sakura-blizzard'	=>	__('Cherry Blossom Blizzard',			'pz-linkcard' ),

		'bubbles'			=>	__('Soap Bubbles',						'pz-linkcard' ),
//		'bubbles2'			=>	__('Popping Soap Bubbles',				'pz-linkcard' ),
		'rainy-window'		=>	__('Rainy Window',						'pz-linkcard' ),
		'rainy-window2'		=>	__('Rainy Window (Foreground)',			'pz-linkcard' ),
//		'shooting-stars'	=>	__('Shooting Stars',					'pz-linkcard' ),
//		'fireflies'			=>	__('Fireflies',							'pz-linkcard' ),
//		'ink'				=>	__('Ink',								'pz-linkcard' ),
//		'ink2'				=>	__('Ink (Game Style)',					'pz-linkcard' ),
//		'radar'				=>	__('Radar',								'pz-linkcard' ),
//		'mist'				=>	__('Mist',								'pz-linkcard' ),
//		'border-light'		=>	__('Light Border',						'pz-linkcard' ),
//		'neon-circuit'		=>	__('Neon Circuit',						'pz-linkcard' ),

		'particles'			=>	__('Particles',							'pz-linkcard' ),
		'spotlight'			=>	__('Spotlight',							'pz-linkcard' ),

//		'hologram'			=>	__('Hologram',							'pz-linkcard' ),
//		'confetti'			=>	__('Confetti',							'pz-linkcard' ),
//		'trail'				=>	__('Trail',								'pz-linkcard' ),

//		'ripples'			=>	__('Ripples',							'pz-linkcard' ),
		'tracking'			=>	__('3D Tracking',						'pz-linkcard' ),
		'browser'			=>	__('Browser',							'pz-linkcard' ),
		'wxp'				=>	__('Windows XP',						'pz-linkcard' ),
		'w95'				=>	__('Windows 95',						'pz-linkcard' ),
		'mac'				=>	__('Mac OS',							'pz-linkcard' ),
		'sBR'				=>	__('Stitch blue & red',					'pz-linkcard' ),
		'sGY'				=>	__('Stitch green & yellow',				'pz-linkcard' ),
		'stitch-free'		=>	__('Stitch free',						'pz-linkcard' ),
		'pin'				=>	__('Pushpin',							'pz-linkcard' ),
		'ct1'				=>	__('Cellophane tape "center"',			'pz-linkcard' ),
		'ct2'				=>	__('Cellophane tape "Top corner"',		'pz-linkcard' ),
		'ct3'				=>	__('Cellophane tape "long"',			'pz-linkcard' ),
		'ct4'				=>	__('Cellophane tape "diagonal"',		'pz-linkcard' ),
		'tac'				=>	__('Cellophane Tape and Curled Paper',	'pz-linkcard' ),
		'ppc'				=>	__('Curled Paper',						'pz-linkcard' ),
		'ecl'				=>	__('Enclose',							'pz-linkcard' ),
		'ref'				=>	__('Reflection',						'pz-linkcard' ),
		'inI'				=>	__('Information orange',				'pz-linkcard' ),
		'inN'				=>	__('Neutral bluegreen',					'pz-linkcard' ),
		'inE'				=>	__('Enlightened green',					'pz-linkcard' ),
		'inR'				=>	__('Resistance blue',					'pz-linkcard' ),
		'slt'				=>	__('Slanting',							'pz-linkcard' ),
		'3Dr'				=>	__('3D Rotation',						'pz-linkcard' ),
	);
	$item_descript		=	__('Easy Format',					'pz-linkcard' );
	$item_notice		=	__('*', 'pz-linkcard' ).' '.__('These settings take precedence over other formatting settings.', 'pz-linkcard' );
	$item_value = $prop[$item_name] === 'fbd' ? 'floating' : $prop[$item_name];
	pz_linkcard_echo_list($item_name, $item_value, $item_list, $item_descript, $item_notice );
?>
		<tr>
			<th scope="row"><?php esc_html_e('Saved Date and Time', 'pz-linkcard' ); ?></th>
			<td>
				<span class="pz-admin-only">
					<input name="properties[saved-date]" type="number" min="0" step="1" value="<?php echo esc_attr($this->options['saved-date'] ); ?>" readonly="readonly" /><br/>
				</span>
				<?php echo is_numeric($this->options['saved-date'] ) ? esc_html($this->pz_Date(PZLKC_DATETIME_FORMAT, $this->options['saved-date'] ) ) : esc_html($this->options['saved-date'] ); ?>
			</td>
		</tr>
	</table>
	<?php submit_button(); ?>


	</section>
	<section class="pz-settings-detail-section">
	<h2><?php echo wp_kses_post(__('Changelog', 'pz-linkcard' )); ?></h2>
	<div class="pz-changelog">
		<?php echo	$changelog; ?>
	</div>
	<?php submit_button(); ?>


	</section>
	<section class="pz-settings-detail-section">
	<h2><?php echo wp_kses_post(__('Related Information', 'pz-linkcard' )); ?></h2>
	<table class="form-table">
<?php
	$plugin_support_url	=	'https://wordpress.org/support/plugin/pz-linkcard/';
	$poporon_x_url		=	'https://x.com/popo68k';
	$intro_card		=	static function($link, $icon, $name, $description, $class, $dashicon = '' ) {
		echo	'<div class="pz-introduction-base"><a href="'.esc_url($link ).'" rel="external noopener noreferrer" referrerpolicy="no-referrer" target="_blank" class="pz-introduction-card '.esc_attr($class ).'"><div class="pz-introduction-thumb">';
		if	($dashicon ) {
			echo	'<div class="dashicons '.esc_attr($dashicon ).' pz-introduction-dashicon"></div>';
		} else {
			echo	'<img src="'.esc_url($icon ).'" alt="'.esc_attr($name ).'" />';
		}
		echo	'</div><div class="pz-introduction-content"><div class="pz-introduction-title">'.esc_html($name ).'</div><div class="pz-introduction-description">'.esc_html($description ).'</div></div></a></div>';
	};
?>
		<tr>
			<th scope="row"><?php echo wp_kses_post(__('How to Use', 'pz-linkcard' ).' '.__('(', 'pz-linkcard' ).__('Japanese Only', 'pz-linkcard' ).__(')', 'pz-linkcard' )); ?></th>
			<td>
				<?php $intro_card($plugin_url, $this->plugin_dir_url.'img/logo_pz-linkcard.png', self::PLUGIN_NAME, 'Version '.PZLKC_PLUGIN_VERSION, 'pz-introduction-pzlkc' ); ?>
			</td>
		</tr>
		<tr>
			<th scope="row" rowspan="3"><?php esc_html_e('When in Trouble', 'pz-linkcard' ); ?></th>
			<td>
				<?php $intro_card($plugin_support_url, '', __('Pz-LinkCard Forum', 'pz-linkcard' ), __('This is the Pz-LinkCard forum on the official WordPress.org website.', 'pz-linkcard' ), 'pz-introduction-wporg', 'dashicons-wordpress' ); ?>
			</td>
		</tr>
		<tr>
			<td>
				<?php $intro_card(self::AUTHOR_TWITTER_URL, $this->plugin_dir_url.'img/icon_x.png', __('Popozure.', 'pz-linkcard' ).' ('.self::AUTHOR_TWITTER.')', __('If you find any problems, please let us know via direct message.', 'pz-linkcard' ), 'pz-introduction-twitter' ); ?>
			</td>
		</tr>
		<tr>
			<td>
				<?php $intro_card($poporon_x_url, $this->plugin_dir_url.'img/icon_x.png', __('Poporon@Popozure.', 'pz-linkcard' ).' (@popo68k)', __("It's okay here too.", 'pz-linkcard' ), 'pz-introduction-twitter' ); ?>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e("Author's Site", 'pz-linkcard' ); ?></th>
			<td>
				<?php $intro_card($pz_url, $this->plugin_dir_url.'img/popozure_large.png', __('Popozure.', 'pz-linkcard' ), __("Poporon's PC Daily Diary", 'pz-linkcard' ), 'pz-introduction-popozure' ); ?>
			</td>
		</tr>

		<tr>
			<th scope="row"><?php esc_html_e('Donation', 'pz-linkcard' ); ?></th>
			<td>
				<?php $intro_card(self::AUTHOR_DONATE_URL, $this->plugin_dir_url.'img/icon_amazon.png', __('Wishlist', 'pz-linkcard' ), __('You do not have to send me a gift, but if you make your own purchases through this link, I will receive a little extra money. That helps keep me motivated.', 'pz-linkcard' ), 'pz-introduction-amazon' ); ?>
			</td>
		</tr>

	</table>
	<?php submit_button(); ?>

	</section>
	</div>

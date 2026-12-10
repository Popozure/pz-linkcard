<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
	// スタイルシート出力先を準備
	$css_dir			=	PZLKC_DIR_STYLE;
	if	(!is_dir($css_dir ) ) {
		if	(!wp_mkdir_p($css_dir ) ) {
			$result			=	9;
			return;
		}
	}

	$result			=	0;
	$prop			=	$this->options;

	if (!isset($prop['style'] ) || !$prop['style'] ) {
		// テンプレートファイルを読み込む
		$file_text	=	file_get_contents(PZLKC_FILE_TEMPLATE );
		if ($file_text ) {
			if (in_array($prop['special-format'], array('ref', 'ct1', 'ct2', 'ct3', 'ct4', 'tac' ), true ) ) {
				$heading_front_css = '.lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 3; }';
				$file_text = str_replace('/*CSS-ADD*/', $heading_front_css.'/*CSS-ADD*/', $file_text );
			}
			// 特殊フォーマットごとの固定スタイル
			switch ($prop['special-format'] ) {
			case 'LkC': // Pz-LkC Default
				$file_text	=	str_replace('/*EX-BG-IMAGE*/',			'background-image: linear-gradient(#78f 0%, #78f 10%, #fff 30%);', $file_text );
				$file_text	=	str_replace('/*IN-BG-IMAGE*/',			'background-image: linear-gradient(#ca4 0%, #ca4 10%, #fff 30%);', $file_text );
				break;
			case 'hbc': // プリセット: はてなブログカード風
				$file_text	=	str_replace('/*EX-BORDER*/',			'border: 1px solid rgba(0,0,0,0.1);', $file_text );
				$file_text	=	str_replace('/*IN-BORDER*/',			'border: 1px solid rgba(0,0,0,0.1);', $file_text );
				$file_text	=	str_replace('/*SHADOW*/',				'box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);', $file_text );
				break;
			case 'tracking':
				$tracking_selectors = '.lkc-external-wrap, .lkc-external-wrap:hover, .lkc-internal-wrap, .lkc-internal-wrap:hover';
				$css = $tracking_selectors.' { --pz-lkc-tracking-enabled: 1; transform: perspective(900px) rotateX(var(--pz-lkc-tracking-x, 0deg)) rotateY(var(--pz-lkc-tracking-y, 0deg)) /*IMPORTANT*/; transform-origin: center center; transition: transform .12s ease-out, box-shadow .2s ease, background-color .2s ease, border-color .2s ease, opacity .2s ease /*IMPORTANT*/; }';
				$css .= '.lkc-external-wrap.pz-lkc-tracking-active, .lkc-internal-wrap.pz-lkc-tracking-active { will-change: transform; }';
				$css .= '@media (prefers-reduced-motion: reduce) { '.$tracking_selectors.' { transform: none /*IMPORTANT*/; transition: none /*IMPORTANT*/; } }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'rising-hearts':
				$falling_shape_path = 'M12 21 3 12C-4 4 7-2 12 5 17-2 28 4 21 12Z';
				$heart_layout_seed = 7919;
				$next_heart_random = function() use (&$heart_layout_seed ) {
					$heart_layout_seed = ($heart_layout_seed * 251 + 19 ) % 65521;
					return $heart_layout_seed / 65521;
				};
				$falling_hearts = array();
				$falling_shapes_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="600" viewBox="0 0 640 600"><defs><path id="shape" d="'.$falling_shape_path.'"/></defs><g fill="none" stroke="white" stroke-width="1.6" stroke-linejoin="round">';
				// Keep the existing density in a larger tile, without repeating horizontal rows.
				for ($heart_index = 0; $heart_index < 36; $heart_index++ ) {
					for ($heart_attempt = 0; $heart_attempt < 80; $heart_attempt++ ) {
						$heart_x = round(16 + $next_heart_random() * 584, 2 );
						$heart_y = round(16 + $next_heart_random() * 544, 2 );
						$heart_clear = true;
						foreach ($falling_hearts as $heart ) {
							$heart_dx = abs($heart_x - $heart[0] );
							$heart_dy = abs($heart_y - $heart[1] );
							$heart_dx = min($heart_dx, 640 - $heart_dx );
							$heart_dy = min($heart_dy, 600 - $heart_dy );
							if ($heart_dx * $heart_dx + $heart_dy * $heart_dy < 44 * 44 ) {
								$heart_clear = false;
								break;
							}
						}
						if ($heart_clear ) break;
					}
					$falling_hearts[] = array($heart_x, $heart_y );
					$heart_scale = round(.65 + $next_heart_random() * .4, 3 );
					$heart_rotation = round(-35 + $next_heart_random() * 70, 2 );
					$heart_horizontal_offsets = array(0 );
					$heart_vertical_offsets = array(0 );
					if ($heart_x < 40 ) $heart_horizontal_offsets[] = 640;
					if ($heart_x > 584 ) $heart_horizontal_offsets[] = -640;
					if ($heart_y < 24 ) $heart_vertical_offsets[] = 600;
					if ($heart_y > 552 ) $heart_vertical_offsets[] = -600;
					// Wrap hearts across image edges without cutting them off.
					foreach ($heart_horizontal_offsets as $heart_horizontal_offset ) {
						foreach ($heart_vertical_offsets as $heart_vertical_offset ) {
							$falling_shapes_svg .= '<g transform="translate('.($heart_x + $heart_horizontal_offset ).' '.($heart_y + $heart_vertical_offset ).')"><use href="#shape" transform="rotate('.$heart_rotation.' 12 12) scale('.$heart_scale.')"/></g>';
						}
					}
				}
				$falling_shapes_svg .= '</g></svg>';
				$falling_animation = 'pz-lkc-hearts-fall-y';
				$heart_horizontal_duration = round(27 * 640 * sqrt(3 ) / 600, 6 );
				$falling_background_size = '640px 600px';
				$falling_duration = '27s';
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; isolation: isolate; }';
				$css .= '.lkc-external-wrap, .lkc-internal-wrap { --pz-lkc-hearts-enabled: 1; }';
				$css .= '.pz-lkc-hearts-layer { position: absolute; inset: 0; z-index: 0; overflow: hidden; border-radius: inherit; pointer-events: none; }';
				$css .= '.pz-lkc-heart-fall { position: absolute; width: var(--pz-lkc-heart-size); height: var(--pz-lkc-heart-size); animation: pz-lkc-heart-rise 27s linear var(--pz-lkc-heart-delay) infinite; }';
				$css .= '.pz-lkc-heart-sway { display: block; width: 100%; height: 100%; animation: pz-lkc-heart-sway var(--pz-lkc-heart-sway-duration) ease-in-out var(--pz-lkc-heart-sway-delay) infinite alternate; }';
				$css .= '.pz-lkc-heart-sway svg { display: block; width: 100%; height: 100%; overflow: visible; transform: rotate(var(--pz-lkc-heart-rotation)); }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { position: relative; z-index: 1; } .lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$css .= '@keyframes pz-lkc-heart-rise { from { transform: translate(0, 0); } to { transform: translate(var(--pz-lkc-heart-rise-x), var(--pz-lkc-heart-rise-y)); } }';
				$css .= '@keyframes pz-lkc-heart-sway { from { transform: translateX(var(--pz-lkc-heart-sway-from)); } to { transform: translateX(var(--pz-lkc-heart-sway-to)); } }';
				$css .= '@media (prefers-reduced-motion: reduce) { .pz-lkc-heart-fall, .pz-lkc-heart-sway { animation: none; } }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'bubbles':
			case 'bubbles2':
			case 'shooting-stars':
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; isolation: isolate; }';
				$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before, .lkc-external-wrap::after, .lkc-internal-wrap::after { content: ""; display: block; position: absolute; inset: 0; z-index: 0; border-radius: inherit; pointer-events: none; }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { position: relative; z-index: 1; } .lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				if (in_array($prop['special-format'], array('bubbles', 'bubbles2'), true) || $prop['special-format'] === 'shooting-stars') {
					$effect = $prop['special-format'] === 'shooting-stars' ? 'meteors' : $prop['special-format'];
					$css .= '.lkc-external-wrap, .lkc-internal-wrap { --pz-lkc-card-effect: '.$effect.'; }';
					$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before, .lkc-external-wrap::after, .lkc-internal-wrap::after { display: none; }';
					$css .= '.pz-lkc-card-effect-layer { position: absolute; inset: 0; z-index: 0; overflow: hidden; border-radius: inherit; pointer-events: none; }';
					$css .= '.pz-lkc-bubble { position: absolute; display: block; box-sizing: border-box; width: var(--pz-lkc-effect-size); height: var(--pz-lkc-effect-size); border-radius: 50%; border: 1px solid rgba(165, 225, 250, .8); background: radial-gradient(ellipse at 28% 23%, rgba(255,255,255,.9), transparent 16%), radial-gradient(circle at 35% 30%, rgba(210,250,255,.18), transparent 65%, rgba(235,185,245,.23) 86%, rgba(145,225,245,.35)); box-shadow: inset 1px 1px 3px rgba(255,255,255,.65), inset -1px -1px 3px rgba(225,170,240,.4); animation: pz-lkc-bubble-float var(--pz-lkc-effect-duration) linear var(--pz-lkc-effect-delay) infinite, pz-lkc-bubble-sway var(--pz-lkc-bubble-sway-duration) ease-in-out var(--pz-lkc-bubble-sway-delay) infinite alternate; }';
					$css .= '.pz-lkc-card-effect-layer.pz-lkc-bubble-front-layer{z-index:3;pointer-events:none}.pz-lkc-bubble-lens{overflow:hidden;isolation:isolate;pointer-events:none}.pz-lkc-bubble-lens-scene{position:absolute;display:block;top:-1px;left:-1px;transform-origin:0 0;pointer-events:none;z-index:-1}.pz-lkc-bubble-lens::after{content:"";position:absolute;inset:0;border-radius:inherit;background:inherit;pointer-events:none}';
					$css .= '@keyframes pz-lkc-bubble-sway { from { translate: calc(var(--pz-lkc-bubble-sway) * -1) 0; } to { translate: var(--pz-lkc-bubble-sway) 0; } }';
					$css .= '@keyframes pz-lkc-bubble-float { 0% { transform: translate(0,0); opacity: 0; } 12% { opacity: .9; } 85% { opacity: .7; } 100% { transform: translate(var(--pz-lkc-effect-dx), var(--pz-lkc-effect-dy)); opacity: 0; } }';
					$css .= '.pz-lkc-sky-star { position: absolute; width: var(--pz-lkc-star-size); height: var(--pz-lkc-star-size); border-radius: 50%; background: #f3f8ff; box-shadow: 0 0 4px rgba(195,225,255,.8); animation: pz-lkc-sky-twinkle var(--pz-lkc-star-duration) ease-in-out var(--pz-lkc-star-delay) infinite alternate; pointer-events: none; } @keyframes pz-lkc-sky-twinkle { from { opacity: .2; transform: scale(.7); } to { opacity: .95; transform: scale(1.15); } }';
					$css .= '.pz-lkc-meteor { position: absolute; display: block; width: var(--pz-lkc-effect-size); height: 2px; border-radius: 50%; background: linear-gradient(90deg, transparent, rgba(125,210,255,.35) 45%, rgba(190,240,255,.9) 88%, white); box-shadow: 0 0 7px rgba(145,220,255,.55); transform-origin: right center; animation: pz-lkc-meteor-fly var(--pz-lkc-effect-duration) linear var(--pz-lkc-effect-delay) infinite; }';
					$css .= '.pz-lkc-meteor::after { content: ""; position: absolute; right: -2px; top: -1px; width: 4px; height: 4px; border-radius: 50%; background: white; box-shadow: 0 0 8px 2px rgba(170,235,255,.8); }';
					$css .= '@keyframes pz-lkc-meteor-fly { 0%, 85% { transform: translate(0,0) rotate(var(--pz-lkc-effect-angle)); opacity: 0; } 87% { opacity: 1; } 98% { opacity: .9; } 100% { transform: translate(var(--pz-lkc-effect-dx), var(--pz-lkc-effect-dy)) rotate(var(--pz-lkc-effect-angle)); opacity: 0; } }';
					$css .= '@media (prefers-reduced-motion: reduce) { .pz-lkc-card-effect-layer { display: none; } }';
				}
				$css .= '@media (prefers-reduced-motion: reduce) { .lkc-external-wrap::before, .lkc-internal-wrap::before, .lkc-external-wrap::after, .lkc-internal-wrap::after { animation: none; background-position: 50% 50%; } }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'border-light':
			case 'ink':
			case 'ink2':
			case 'cat':
			case 'radar':
			case 'mist':
			case 'snow-crystals':
			case 'trail':
			case 'fireflies':
			case 'neon-circuit':
			case 'spotlight':
			case 'confetti':
			case 'star-road':
			case 'trianglify':
			case 'rainy-window2':
			case 'rainy-window':
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; isolation: isolate; --pz-lkc-decorative-effect: '.$prop['special-format'].'; }';
				$css .= '.pz-lkc-decorative-layer { position: absolute; inset: 0; z-index: 0; overflow: hidden; border-radius: inherit; pointer-events: none; } .pz-lkc-decorative-layer * { pointer-events: none; }';
				$css .= '.pz-lkc-effect-star-road canvas { display: block; width: 100%; height: 100%; } .pz-lkc-effect-trianglify svg { display: block; width: 100%; height: 100%; }';
				if ($prop['special-format'] === 'rainy-window2') { $css .= '.pz-lkc-decorative-layer.pz-lkc-effect-rainy-window2 { z-index: 3; } .pz-lkc-rain-lens { position: absolute; top: 0; left: 0; display: block; overflow: hidden; border-radius: 50%; z-index: 0; } .pz-lkc-rain-lens-scene { display: block; position: absolute; top: 0; left: 0; transform-origin: 0 0; pointer-events: none; } .pz-lkc-effect-rainy-window2 .pz-lkc-rain-canvas { position: relative; z-index: 1; }'; }
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { position: relative; z-index: 1; } .lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$css .= '.pz-lkc-firefly { position: absolute; display: block; width: var(--pz-lkc-size); height: var(--pz-lkc-size); border-radius: 50%; background: #ffffcf; color: var(--pz-lkc-color); box-shadow: 0 0 5px 2px currentColor, 0 0 15px 4px currentColor; animation: pz-lkc-firefly-flight var(--pz-lkc-duration) ease-in-out var(--pz-lkc-delay) infinite alternate, pz-lkc-firefly-glow var(--pz-lkc-glow-duration) ease-in-out var(--pz-lkc-delay) infinite; }';
				$css .= '@keyframes pz-lkc-firefly-flight { 0% { transform: translate(0,0); } 35% { transform: translate(var(--pz-lkc-mid-x), var(--pz-lkc-mid-y)); } 70% { transform: translate(var(--pz-lkc-end-x), var(--pz-lkc-mid-y)); } 100% { transform: translate(var(--pz-lkc-end-x), var(--pz-lkc-end-y)); } } @keyframes pz-lkc-firefly-glow { 0%, 100% { opacity: .12; } 40% { opacity: .95; } 65% { opacity: .5; } }';
				$css .= '.pz-lkc-circuit-svg { display: block; width: 100%; height: 100%; overflow: hidden; } .pz-lkc-circuit-base { fill: none; stroke: rgba(90,175,170,.2); stroke-width: 1; } .pz-lkc-circuit-pulse { fill: none; stroke: var(--pz-lkc-color); stroke-width: 1.5; stroke-linecap: round; stroke-dasharray: 14 150; filter: drop-shadow(0 0 3px var(--pz-lkc-color)); animation: pz-lkc-circuit-run var(--pz-lkc-duration) linear var(--pz-lkc-delay) infinite; } .pz-lkc-circuit-terminal { fill: white; stroke: var(--pz-lkc-color); stroke-width: 1; } @keyframes pz-lkc-circuit-run { to { stroke-dashoffset: -328; } }';
				$css .= '.pz-lkc-effect-spotlight { opacity: 0; background: radial-gradient(circle 110px at var(--pz-lkc-pointer-x,50%) var(--pz-lkc-pointer-y,50%), rgba(255,255,230,.8), rgba(255,235,155,.3) 45%, transparent 100%); transition: opacity .2s ease; } .pz-lkc-effect-spotlight.pz-lkc-light-active { opacity: 1; }';
				$css .= '.pz-lkc-confetti-piece { position: absolute; display: block; width: var(--pz-lkc-size); height: calc(var(--pz-lkc-size) * 1.5); background: var(--pz-lkc-color); border-radius: 1px; animation: pz-lkc-confetti-burst var(--pz-lkc-duration) ease-out both; } @keyframes pz-lkc-confetti-burst { 0% { transform: translate(0,0) rotate(0deg) scale(.5); opacity: 0; } 10% { opacity: .95; } 45% { transform: translate(var(--pz-lkc-mid-x),var(--pz-lkc-mid-y)) rotate(180deg); } 100% { transform: translate(var(--pz-lkc-end-x),var(--pz-lkc-end-y)) rotate(var(--pz-lkc-rotation)); opacity: 0; } }';
				$css .= '.pz-lkc-effect-rainy-window, .pz-lkc-effect-rainy-window2 { background: linear-gradient(135deg,rgba(180,220,240,.08),rgba(235,250,255,.05)); } .pz-lkc-rain-canvas { display: block; width: 100%; height: 100%; }';
				$css .= '.pz-lkc-effect-border-light { box-sizing: border-box; padding: 2px; -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0); -webkit-mask-composite: xor; mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0); mask-composite: exclude; } .pz-lkc-border-glow { position: absolute; inset: -100%; display: block; background: conic-gradient(from 0deg, transparent 0deg 220deg, rgba(115,220,255,.25) 250deg, #b2f3ff 280deg, white 290deg, #dcb8ff 300deg, transparent 330deg); animation: pz-lkc-border-orbit 8s linear infinite; } .lkc-external-wrap:hover .pz-lkc-border-glow, .lkc-internal-wrap:hover .pz-lkc-border-glow { filter: brightness(1.3); } @keyframes pz-lkc-border-orbit { to { transform: rotate(360deg); } }';
				$css .= '.pz-lkc-snow-crystal { position: absolute; display: block; width: var(--pz-lkc-size); height: var(--pz-lkc-size); background-repeat: no-repeat; background-size: contain; animation: pz-lkc-soft-fall var(--pz-lkc-duration) linear var(--pz-lkc-delay) infinite, pz-lkc-soft-sway var(--pz-lkc-sway-duration) ease-in-out var(--pz-lkc-delay) infinite alternate; } .pz-lkc-snow-crystal { filter: drop-shadow(0 0 2px rgba(160,225,255,.55)); } @keyframes pz-lkc-soft-fall { 0% { transform: translate(0,0) rotate(0deg); opacity: 0; } 12% { opacity: .85; } 85% { opacity: .75; } 100% { transform: translate(var(--pz-lkc-end-x),var(--pz-lkc-end-y)) rotate(var(--pz-lkc-rotation)); opacity: 0; } } @keyframes pz-lkc-soft-sway { from { translate: calc(var(--pz-lkc-sway) * -1) 0; } to { translate: var(--pz-lkc-sway) 0; } }';
				if ($prop['special-format'] === 'cat') {
					$css .= '.pz-lkc-effect-cat{z-index:3}.pz-lkc-cat-walker{position:absolute;bottom:0;left:4px;display:block;width:96px;height:76.3636px;animation:pz-lkc-cat-walk var(--pz-lkc-cat-duration) linear var(--pz-lkc-cat-delay) infinite}.pz-lkc-cat-facing{display:block;width:100%;height:100%;animation:pz-lkc-cat-turn var(--pz-lkc-cat-duration) steps(1,end) var(--pz-lkc-cat-delay) infinite}.pz-lkc-cat-sprite{display:block;width:100%;height:100%;background-image:url("'.esc_url(add_query_arg('ver', filemtime($this->plugin_dir_path.'img/cat-walk.png'), $this->plugin_dir_url.'img/cat-walk.png')).'");background-size:768px 100%;background-repeat:repeat-x;animation:pz-lkc-cat-frames 1.1s steps(8,end) infinite}@keyframes pz-lkc-cat-frames{to{background-position:-768px 0}}@keyframes pz-lkc-cat-walk{0%,100%{transform:translateX(0)}50%{transform:translateX(var(--pz-lkc-cat-distance))}}@keyframes pz-lkc-cat-turn{0%{transform:scaleX(1)}50%{transform:scaleX(-1)}}@media(prefers-reduced-motion:reduce){.pz-lkc-effect-cat *{animation:none}}';
				}
				$css .= '.pz-lkc-ink-splat{position:absolute;display:block;width:var(--pz-lkc-size);height:var(--pz-lkc-size);background-size:contain;background-repeat:no-repeat;animation:pz-lkc-ink-splash var(--pz-lkc-duration) linear var(--pz-lkc-delay) infinite}@keyframes pz-lkc-ink-splash{0%,3%{opacity:0;transform:translate(-50%,-50%) rotate(var(--pz-lkc-rotation)) scale(.08)}7%{opacity:1;transform:translate(-50%,-50%) rotate(var(--pz-lkc-rotation)) scale(1.16,.88)}11%,70%{opacity:.95;transform:translate(-50%,-50%) rotate(var(--pz-lkc-rotation)) scale(1)}92%,100%{opacity:0;transform:translate(-50%,-45%) rotate(var(--pz-lkc-rotation)) scale(1.04)}}@media(prefers-reduced-motion:reduce){.pz-lkc-ink-splat{animation:none;opacity:.65;transform:translate(-50%,-50%) rotate(var(--pz-lkc-rotation))}}';
				$css .= '.pz-lkc-ink-cloud { position: absolute; display: block; width: var(--pz-lkc-size); height: var(--pz-lkc-size); border-radius: 48% 52% 60% 40%; background: radial-gradient(ellipse at 40% 40%, var(--pz-lkc-color), transparent 68%); animation: pz-lkc-ink-bloom var(--pz-lkc-duration) ease-in-out var(--pz-lkc-delay) infinite; } @keyframes pz-lkc-ink-bloom { 0% { transform: translate(-50%,-50%) scale(.15) rotate(0deg); opacity: 0; } 35% { opacity: .48; } 70% { opacity: .28; } 100% { transform: translate(calc(-50% + var(--pz-lkc-end-x)),calc(-50% + var(--pz-lkc-end-y))) scale(1.4) rotate(60deg); opacity: 0; } }';
				$css .= '.pz-lkc-effect-radar { background: repeating-radial-gradient(circle at center, transparent 0 29px, rgba(105,195,160,.16) 30px 31px, transparent 32px 60px); } .pz-lkc-radar-sweep { position: absolute; display: block; left: 50%; top: 50%; width: var(--pz-lkc-size); height: var(--pz-lkc-size); border-radius: 50%; background: conic-gradient(from 0deg, transparent 0deg 300deg, rgba(90,235,180,.02) 310deg, rgba(90,235,180,.32) 358deg, transparent 360deg); animation: pz-lkc-radar-turn 8s linear infinite; } .pz-lkc-radar-dot { position: absolute; width: 3px; height: 3px; border-radius: 50%; background: #a8f5cb; box-shadow: 0 0 5px #78dfac; animation: pz-lkc-radar-blip 8s linear var(--pz-lkc-delay) infinite; } @keyframes pz-lkc-radar-turn { from { transform: translate(-50%,-50%) rotate(0deg); } to { transform: translate(-50%,-50%) rotate(360deg); } } @keyframes pz-lkc-radar-blip { 0% { opacity: 1; } 10% { opacity: .6; } 50%,100% { opacity: .08; } }';
				$css .= '.pz-lkc-mist-bank { position: absolute; display: block; inset: -25% -35%; background: radial-gradient(ellipse at 30% 60%,rgba(230,242,250,.7),transparent 48%),radial-gradient(ellipse at 70% 30%,rgba(170,195,215,.18),transparent 40%),radial-gradient(ellipse at 80% 80%,rgba(255,255,255,.7),transparent 45%); animation: pz-lkc-mist-drift var(--pz-lkc-duration) ease-in-out var(--pz-lkc-delay) infinite alternate; } .pz-lkc-mist-bank:nth-child(2) { animation-direction: alternate-reverse; } @keyframes pz-lkc-mist-drift { from { transform: translate(-12%,2%) scale(1); opacity: .2; } to { transform: translate(14%,-3%) scale(1.08); opacity: .65; } }';
				$css .= '.pz-lkc-trail-segment { position: absolute; display: block; height: 2px; border-radius: 2px; transform-origin: left center; background: linear-gradient(90deg,rgba(145,205,255,.05),rgba(170,225,255,.6),white); box-shadow: 0 0 6px rgba(150,220,255,.7); animation: pz-lkc-trail-fade .65s ease-out both; } .pz-lkc-trail-segment::after { content: ""; position: absolute; right: -1px; top: -1px; width: 4px; height: 4px; border-radius: 50%; background: white; box-shadow: 0 0 8px #a4e7ff; } @keyframes pz-lkc-trail-fade { from { opacity: .95; } to { opacity: 0; } }';
				$css .= '@media (prefers-reduced-motion: reduce) { .pz-lkc-decorative-layer * { animation: none; transition: none; } .pz-lkc-firefly { opacity: .55; } .pz-lkc-circuit-pulse { stroke-dasharray: none; opacity: .35; } .pz-lkc-confetti-piece, .pz-lkc-trail-segment { display: none; } .pz-lkc-ink-cloud { opacity: .2; transform: translate(-50%,-50%); } .pz-lkc-radar-sweep { transform: translate(-50%,-50%); } .pz-lkc-radar-dot { opacity: .4; } .pz-lkc-mist-bank { opacity: .35; } }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'hologram':
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; isolation: isolate; --pz-lkc-hologram-enabled: 1; }';
				$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before, .lkc-external-wrap::after, .lkc-internal-wrap::after { content: ""; display: block; position: absolute; inset: 0; z-index: 0; border-radius: inherit; pointer-events: none; transition: opacity .3s ease; }';
				$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before { background-image: linear-gradient(115deg, rgba(255, 145, 195, .5) 0%, rgba(255, 225, 130, .5) 18%, rgba(135, 255, 200, .5) 36%, rgba(115, 220, 255, .55) 54%, rgba(180, 145, 255, .5) 72%, rgba(255, 150, 215, .5) 90%, rgba(255, 225, 130, .5) 100%); background-size: 240% 240%; background-position: var(--pz-lkc-hologram-x, 50%) var(--pz-lkc-hologram-y, 50%); opacity: .6; }';
				$css .= '.lkc-external-wrap::after, .lkc-internal-wrap::after { background-image: radial-gradient(ellipse at var(--pz-lkc-hologram-x, 50%) var(--pz-lkc-hologram-y, 50%), rgba(255, 255, 255, .7), transparent 55%), repeating-linear-gradient(135deg, transparent 0 5px, rgba(255, 255, 255, .14) 6px, transparent 7px 12px); opacity: .35; }';
				$css .= '.lkc-external-wrap.pz-lkc-hologram-active::before, .lkc-internal-wrap.pz-lkc-hologram-active::before { opacity: 1; } .lkc-external-wrap.pz-lkc-hologram-active::after, .lkc-internal-wrap.pz-lkc-hologram-active::after { opacity: .8; }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { position: relative; z-index: 1; } .lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$css .= '@media (prefers-reduced-motion: reduce) { .lkc-external-wrap::before, .lkc-internal-wrap::before, .lkc-external-wrap::after, .lkc-internal-wrap::after { transition: none; } }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'ripples':
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; isolation: isolate; --pz-lkc-ripples-enabled: 1; }';
				$css .= '.pz-lkc-ripples-layer { position: absolute; inset: 0; z-index: 0; overflow: hidden; border-radius: inherit; pointer-events: none; }';
				$css .= '.pz-lkc-ripple { position: absolute; display: block; box-sizing: border-box; width: var(--pz-lkc-ripple-size); height: var(--pz-lkc-ripple-size); margin-left: calc(var(--pz-lkc-ripple-size) / -2); margin-top: calc(var(--pz-lkc-ripple-size) / -2); border: 1px solid rgba(125, 225, 255, .85); border-radius: 50%; box-shadow: 0 0 10px rgba(155, 235, 255, .4), inset 0 0 8px rgba(155, 235, 255, .28); animation: pz-lkc-ripple-spread 1.8s ease-out both; pointer-events: none; }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { position: relative; z-index: 1; } .lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$css .= '@keyframes pz-lkc-ripple-spread { from { transform: scale(.02); opacity: .85; } to { transform: scale(1); opacity: 0; } }';
				$css .= '@media (prefers-reduced-motion: reduce) { .pz-lkc-ripples-layer { display: none; } }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'particles':
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; isolation: isolate; --pz-lkc-particles-enabled: 1; }';
				$css .= '.pz-lkc-particles-layer { position: absolute; inset: 0; z-index: 0; overflow: hidden; border-radius: inherit; pointer-events: none; }';
				$css .= '.pz-lkc-particles-layer canvas { display: block; width: 100%; height: 100%; pointer-events: none; }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { position: relative; z-index: 1; } .lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'falling-sakura':
			case 'sakura-blizzard':
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; isolation: isolate; --pz-lkc-sakura-enabled: 1; }';
				$css .= '.lkc-external-wrap, .lkc-internal-wrap { --pz-lkc-sakura-blizzard: '.($prop['special-format'] === 'sakura-blizzard' ? '1' : '0').'; }';
				$css .= '.pz-lkc-sakura-layer, .pz-lkc-sakura-front-layer { position: absolute; inset: 0; z-index: 0; overflow: hidden; border-radius: inherit; pointer-events: none; }';
				$css .= '.pz-lkc-sakura-front-layer { z-index: 3; }';
				$css .= '.pz-lkc-sakura-petal { position: absolute; display: block; width: var(--pz-lkc-sakura-size); height: var(--pz-lkc-sakura-height); animation: pz-lkc-sakura-drift var(--pz-lkc-sakura-duration) linear var(--pz-lkc-sakura-delay) infinite; }';
				$css .= '.pz-lkc-sakura-petal svg { display: block; width: 100%; height: 100%; overflow: visible; color: var(--pz-lkc-sakura-color); animation: pz-lkc-sakura-flutter var(--pz-lkc-sakura-flutter-duration) ease-in-out var(--pz-lkc-sakura-flutter-delay) infinite alternate; transform-origin: center; }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { position: relative; z-index: 1; } .lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$css .= '@keyframes pz-lkc-sakura-drift { 0% { transform: translate(0, 0); } 25% { transform: translate(var(--pz-lkc-sakura-sway-1), var(--pz-lkc-sakura-y-1)); } 50% { transform: translate(var(--pz-lkc-sakura-sway-2), var(--pz-lkc-sakura-y-2)); } 75% { transform: translate(var(--pz-lkc-sakura-sway-3), var(--pz-lkc-sakura-y-3)); } 100% { transform: translate(var(--pz-lkc-sakura-drift-x), var(--pz-lkc-sakura-fall-y)); } }';
				$css .= '@keyframes pz-lkc-sakura-nearest-drift { 0%,89% { transform: translate(0, 0); } 91.75% { transform: translate(var(--pz-lkc-sakura-sway-1), var(--pz-lkc-sakura-y-1)); } 94.5% { transform: translate(var(--pz-lkc-sakura-sway-2), var(--pz-lkc-sakura-y-2)); } 97.25% { transform: translate(var(--pz-lkc-sakura-sway-3), var(--pz-lkc-sakura-y-3)); } 100% { transform: translate(var(--pz-lkc-sakura-drift-x), var(--pz-lkc-sakura-fall-y)); } }';
				$css .= '@keyframes pz-lkc-sakura-flutter { 0% { transform: rotate(var(--pz-lkc-sakura-rotation-start)) scaleX(.72); } 100% { transform: rotate(var(--pz-lkc-sakura-rotation-end)) scaleX(1.08); } }';
				$css .= '@media (prefers-reduced-motion: reduce) { .pz-lkc-sakura-petal, .pz-lkc-sakura-petal svg { animation: none; } }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'falling-stars':
				$falling_shape_path = 'M12 1 15.4 8.2 23 9.3 17.5 14.7 18.8 22.5 12 18.8 5.2 22.5 6.5 14.7 1 9.3 8.6 8.2Z';
				$trail_lifetime = 3;
				$falling_shapes_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="480" height="600" viewBox="0 0 480 600"><style>@keyframes pz-lkc-star-spin{to{transform:rotate(-360deg)}}.star-core,.star-tail{transform-origin:12px 12px;animation:pz-lkc-star-spin 4.8s linear infinite}@keyframes pz-lkc-star-particle{0%{transform:translate(var(--trail-origin-x),var(--trail-origin-y)) scale(var(--trail-scale));opacity:var(--trail-opacity)}70%{opacity:var(--trail-opacity)}100%{transform:translate(var(--trail-x),var(--trail-y)) scale(var(--trail-scale));opacity:0}}.star-particle{transform:translate(var(--trail-x),var(--trail-y)) scale(var(--trail-scale));opacity:var(--trail-opacity);animation:pz-lkc-star-particle '.$trail_lifetime.'s linear infinite}@media(prefers-reduced-motion:reduce){.star-core,.star-tail,.star-particle{animation:none/*IMPORTANT*/}}</style><defs><path id="shape" d="'.$falling_shape_path.'"/>';
				$falling_star_templates = array(
					array(16, 14, 1, 6, -1 ), array(442, 124, .7, 8, -3 ), array(90, 52, .85, 7, -2 ),
					array(132, 90, .9, 6.5, -.5 ), array(323, 8, .75, 7.5, -5 ),
					array(203, 134, .8, 8.5, -2.5 ), array(292, 178, .55, 9.5, -6 ),
				);
				$star_layout_seed = 2719;
				$next_star_random = function() use (&$star_layout_seed ) {
					$star_layout_seed = ($star_layout_seed * 251 + 19 ) % 65521;
					return $star_layout_seed / 65521;
				};
				$falling_stars = array();
				$falling_star_count = (int) round(count($falling_star_templates ) * 3 * .49 * .7 );
				for ($layout_index = 0; $layout_index < $falling_star_count; $layout_index++ ) {
					$star = $falling_star_templates[$layout_index % count($falling_star_templates )];
					// Separate the diagonal paths, then scatter positions along them in a taller tile.
					$star_route = ($layout_index + .5 + ($next_star_random() - .5 ) * .4 ) * 480 / $falling_star_count;
					$star[1] = round(16 + $next_star_random() * 552, 2 );
					$star[0] = round(fmod($star_route - .8 * $star[1] - 21.6 * $star[2] + 480, 480 ), 2 );
					$star[4] = round(-$next_star_random() * $star[3], 2 );
					$falling_stars[] = $star;
				}
				$trail_particle_count = 8;
				foreach ($falling_stars as $star_index => $star ) {
					// Give each star a distinct, repeatable tail without changing patterns on preview refresh.
					$trail_seed = 1069 + $star_index * 997;
					$next_trail_random = function() use (&$trail_seed ) {
						$trail_seed = ($trail_seed * 251 + 19 ) % 65521;
						return $trail_seed / 65521;
					};
					$falling_shapes_svg .= '<g id="trail-'.$star_index.'" fill="white">';
					for ($trail_index = 0; $trail_index < $trail_particle_count; $trail_index++ ) {
						$trail_distance = 20 + $next_trail_random() * 110;
						$trail_angle = deg2rad(-51.34 + ($next_trail_random() - .5 ) * 70 );
						$trail_fade = ($trail_distance - 20 ) / 110;
						$trail_distance *= $trail_lifetime / 5;
						$trail_scale = round((.20 + $next_trail_random() * .36 ) * 1.5, 3 );
						$trail_origin_x = round(20 + ($next_trail_random() - .5 ) * 12 - 12 * $trail_scale, 3 );
						$trail_origin_y = round(2 + ($next_trail_random() - .5 ) * 12 - 12 * $trail_scale, 3 );
						// Offset the falling tile so each emitted particle drifts up and right on screen.
						$trail_x = round($trail_origin_x + 480 / 27 * $trail_lifetime / $star[2] + cos($trail_angle ) * $trail_distance, 2 );
						$trail_y = round($trail_origin_y - 600 / 27 * $trail_lifetime / $star[2] + sin($trail_angle ) * $trail_distance, 2 );
						$trail_opacity = round(.88 - $trail_fade * .65, 2 );
						$trail_spin_duration = round(2.8 + $next_trail_random() * 1.92, 2 );
						$trail_spin_delay = round(-$next_trail_random() * 8, 2 );
						$trail_emission_delay = round(-($trail_index + $next_trail_random() ) * $trail_lifetime / $trail_particle_count, 3 );
						$falling_shapes_svg .= '<g class="star-particle" style="--trail-origin-x:'.$trail_origin_x.'px;--trail-origin-y:'.$trail_origin_y.'px;--trail-x:'.$trail_x.'px;--trail-y:'.$trail_y.'px;--trail-scale:'.$trail_scale.';--trail-opacity:'.$trail_opacity.';animation-delay:'.$trail_emission_delay.'s"><g class="star-tail" style="animation-duration:'.$trail_spin_duration.'s;animation-delay:'.$trail_spin_delay.'s"><use href="#shape"/></g></g>';
					}
					$falling_shapes_svg .= '</g>';
				}
				$falling_shapes_svg .= '</defs>';
				foreach ($falling_stars as $star_index => $star ) {
					// Wrap stars and their tails across the repeating tile edges.
					foreach (array(-480, 0, 480 ) as $horizontal_offset ) {
						foreach (array(0, 600 ) as $vertical_offset ) {
							$falling_shapes_svg .= '<g transform="translate('.($star[0] + $horizontal_offset ).' '.($star[1] + $vertical_offset ).') scale('.$star[2].')"><use href="#trail-'.$star_index.'"/><g class="star-core" style="animation-duration:'.round($star[3] * .8, 2 ).'s;animation-delay:'.$star[4].'s"><use href="#shape" fill="none" stroke="white" stroke-width="1.6" stroke-linejoin="round"/></g></g>';
						}
					}
				}
				$falling_shapes_svg .= '</svg>';
				$falling_background_size = '480px 600px';
				$falling_duration = '27s';
				$falling_animation = 'pz-lkc-stars-fall';
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; isolation: isolate; }';
				$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before { content: ""; position: absolute; inset: 0; z-index: 0; border-radius: inherit; background-image: url("data:image/svg+xml,'.rawurlencode($falling_shapes_svg ).'"); background-repeat: repeat; background-size: '.$falling_background_size.'; pointer-events: none; animation: '.$falling_animation.' '.$falling_duration.' linear infinite; }';
				$css .= '.lkc-external-wrap, .lkc-internal-wrap { --pz-lkc-stars-enabled: 1; }';
				$css .= '.lkc-external-wrap.pz-lkc-stars-field-ready::before, .lkc-internal-wrap.pz-lkc-stars-field-ready::before { animation: none; background-position: calc(var(--pz-lkc-star-field-x, 0px) - var(--pz-lkc-stars-left, 0px)) calc(var(--pz-lkc-star-field-y, 0px) - var(--pz-lkc-stars-top, 0px)); }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { position: relative; z-index: 1; } .lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$css .= '@keyframes pz-lkc-stars-fall { from { background-position: 0 0; } to { background-position: -480px 600px; } }';
				$css .= '@media (prefers-reduced-motion: reduce) { .lkc-external-wrap::before, .lkc-internal-wrap::before { animation: none; } }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'falling-snow':
				$falling_shapes_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="200" viewBox="0 0 160 200"><style>@keyframes sway{from{transform:translateX(-9px)}to{transform:translateX(9px)}}@keyframes fall{from{transform:translateY(0)}to{transform:translateY(200px)}}.fall{animation:fall 9s linear infinite}.sway{animation:sway 4s ease-in-out infinite alternate}@media(prefers-reduced-motion:reduce){.fall,.sway{animation:none/*IMPORTANT*/}}</style><g fill="white">';
				$snowflakes = array(
					array(18, 16, 2, 3.2, -1, 'alternate' ),
					array(108, 76, 1.5, 4.7, -3, 'alternate-reverse' ),
					array(54, 144, 2.5, 3.9, -2.4, 'alternate' ),
					array(136, 182, 2, 5.3, -.7, 'alternate-reverse' ),
					array(76, 38, 1.5, 2.8, -1.8, 'alternate-reverse' ),
					array(24, 102, 1.5, 4.3, -3.7, 'alternate' ),
					array(124, 130, 2, 3.6, -2.1, 'alternate' ),
					array(88, 9, 2, 4.1, -2.8, 'alternate-reverse' ),
					array(38, 63, 1.5, 3.6, -1.5, 'alternate' ),
					array(142, 113, 2.5, 4.8, -3.1, 'alternate-reverse' ),
					array(66, 170, 2, 3.4, -1.8, 'alternate' ),
					array(116, 30, 1.5, 5.1, -4, 'alternate-reverse' ),
					array(50, 136, 1.5, 4.2, -.9, 'alternate' ),
					array(96, 193, 2, 3.7, -2.7, 'alternate-reverse' ),
				);
				$snow_motion_seed = 6795;
				$next_snow_motion_random = function() use (&$snow_motion_seed ) {
					$snow_motion_seed = ($snow_motion_seed * 251 + 19 ) % 65521;
					return $snow_motion_seed / 65521;
				};
				foreach ($snowflakes as $snowflake ) {
					list($snow_x, $snow_y, $snow_radius, $sway_duration, $sway_delay, $sway_direction ) = $snowflake;
					$fall_duration = round(10.5 / ($snow_radius - .5 ) * (.94 + $next_snow_motion_random() * .12 ), 2 );
					$fall_delay = round(-$next_snow_motion_random() * $fall_duration, 2 );
					$falling_shapes_svg .= '<g class="fall" style="animation-duration:'.$fall_duration.'s;animation-delay:'.$fall_delay.'s"><g class="sway" style="animation-duration:'.$sway_duration.'s;animation-delay:'.$sway_delay.'s;animation-direction:'.$sway_direction.'">';
					foreach (array(-200, 0, 200 ) as $snow_offset ) {
						$falling_shapes_svg .= '<circle cx="'.$snow_x.'" cy="'.($snow_y + $snow_offset ).'" r="'.$snow_radius.'"/>';
					}
					$falling_shapes_svg .= '</g></g>';
				}
				$falling_shapes_svg .= '</g></svg>';
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; isolation: isolate; }';
				$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before { content: ""; position: absolute; inset: 0; z-index: 0; border-radius: inherit; background-image: var(--pz-lkc-snow-image, url("data:image/svg+xml,'.rawurlencode($falling_shapes_svg ).'")); background-repeat: repeat; background-size: 160px 200px; pointer-events: none; animation: none; }';
				$css .= '.lkc-external-wrap, .lkc-internal-wrap { --pz-lkc-snow-enabled: 1; }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { position: relative; z-index: 1; } .lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$css .= '.lkc-external-wrap::after, .lkc-internal-wrap::after { content: ""; position: absolute; right: 0; bottom: 0; left: 0; z-index: -1; height: var(--pz-lkc-snow-bank-height, 16px); border-bottom-left-radius: inherit; border-bottom-right-radius: inherit; background: var(--pz-lkc-snow-bank, radial-gradient(ellipse 24% 100% at 12% 100%, #fff 96%, transparent 100%), radial-gradient(ellipse 28% 75% at 43% 100%, #fff 96%, transparent 100%), radial-gradient(ellipse 25% 95% at 74% 100%, #fff 96%, transparent 100%), radial-gradient(ellipse 20% 65% at 100% 100%, #fff 96%, transparent 100%)); transform-origin: center bottom; pointer-events: none; animation: pz-lkc-snow-accumulate var(--pz-lkc-snow-bank-duration, 40s) linear var(--pz-lkc-snow-bank-delay, 0s) both; }';
				$css .= '@keyframes pz-lkc-snow-accumulate { 0% { transform: scaleY(0); opacity: 0; } 10% { transform: scaleY(.1); opacity: .75; } 100% { transform: scaleY(1); opacity: .95; } }';
				$css .= '.pz-lkc-snowman { position: absolute; left: var(--pz-lkc-snowman-left, 70%); bottom: var(--pz-lkc-snowman-bottom, 8px); z-index: 0; width: 28px; height: 43px; pointer-events: none; }';
				$css .= '.pz-lkc-snowman::before, .pz-lkc-snowman::after { content: ""; position: absolute; display: block; border-radius: 50%; opacity: 0; transform: scale(.1) translateY(4px); }';
				$css .= '.pz-lkc-snowman::before { left: 2px; bottom: 0; width: 24px; height: 24px; transform-origin: center bottom; background: radial-gradient(circle at 50% 34%, #52616b 0 1px, transparent 1.3px), radial-gradient(circle at 50% 54%, #52616b 0 1px, transparent 1.3px), radial-gradient(circle at 50% 74%, #52616b 0 1px, transparent 1.3px), linear-gradient(145deg, #fff 45%, #e8eef3); box-shadow: inset -2px -2px 3px rgba(110, 130, 145, .28); animation: pz-lkc-snowman-form 1.4s cubic-bezier(.2,.8,.3,1.2) var(--pz-lkc-snowman-body-delay, 28s) both; }';
				$css .= '.pz-lkc-snowman::after { left: 6px; bottom: 19px; width: 16px; height: 16px; transform-origin: center bottom; background: radial-gradient(circle at 35% 38%, #52616b 0 1px, transparent 1.3px), radial-gradient(circle at 61% 38%, #52616b 0 1px, transparent 1.3px), radial-gradient(ellipse at 83% 54%, #ef9a36 0 1.6px, transparent 1.9px), linear-gradient(145deg, #fff 45%, #e8eef3); box-shadow: inset -1px -1px 2px rgba(110, 130, 145, .28); animation: pz-lkc-snowman-form 1.2s cubic-bezier(.2,.8,.3,1.2) var(--pz-lkc-snowman-head-delay, 33s) both; }';
				$css .= '@keyframes pz-lkc-snowman-form { 0% { opacity: 0; transform: scale(.1) translateY(4px); } 70% { opacity: 1; transform: scale(1.12) translateY(-1px); } 100% { opacity: 1; transform: scale(1) translateY(0); } }';
				$css .= '@media (prefers-reduced-motion: reduce) { .lkc-external-wrap::after, .lkc-internal-wrap::after { animation: none; transform: scaleY(1); opacity: .95; } }';
				$css .= '@media (prefers-reduced-motion: reduce) { .pz-lkc-snowman::before, .pz-lkc-snowman::after { animation: none; opacity: 1; transform: none; } }';
				$css .= '@media (prefers-reduced-motion: reduce) { .lkc-external-wrap::before, .lkc-internal-wrap::before { animation: none; } }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'smp': // プリセット: シンプル
				$file_text	=	str_replace('/*EX-BG-COLOR*/',			'', $file_text );
				$file_text	=	str_replace('/*EX-BG-IMAGE*/',			'', $file_text );
				$file_text	=	str_replace('/*EX-BORDER*/',			'border: none;', $file_text );
				$file_text	=	str_replace('/*EX-SHADOW*/',			'box-shadow: none;', $file_text );
				$file_text	=	str_replace('/*IN-BG-IMAGE*/',			'', $file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',			'', $file_text );
				$file_text	=	str_replace('/*IN-BORDER*/',			'border: none;', $file_text );
				$file_text	=	str_replace('/*IN-SHADOW*/',			'box-shadow: none;', $file_text );
				$file_text	=	str_replace('/*NONE-INFO*/',			'display: none /*IMPORTANT*/;', $file_text );
				$file_text	=	str_replace('/*NONE-EXCERPT*/',			'display: none /*IMPORTANT*/;', $file_text );
				break;
			case 'floating':
				$file_text = str_replace(array('/*EX-BORDER*/', '/*IN-BORDER*/'), 'border: none /*IMPORTANT*/;', $file_text );
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; display: flow-root; margin: 12px; padding: 12px; border: none; box-shadow: none; overflow: visible; }';
				$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before { content: ""; position: absolute; inset: -12px 12px 12px -12px; pointer-events: none; z-index: 0; }';
				foreach (array('ex', 'in') as $t) {
					$border_enabled = !empty($prop[$t.'-border-enabled']);
					$border_color = $prop[$t.'-border-color'] ?? '';
					$border_style = $prop[$t.'-border-style'] ?? 'solid';
					$border_width = intval($prop[$t.'-border-width'] ?? 0);
					$border_radius = intval($prop[$t.'-border-radius'] ?? 0);
					$border = $border_enabled && $border_style
						? 'border: '.$border_width.'px '.$border_style.' '.$border_color.';'
						: 'border: none;';
					$css .= '.lkc-'.$t.'ternal-wrap, .lkc-'.$t.'ternal-wrap::before { border-radius: '.$border_radius.'px; }';
					$css .= '.lkc-'.$t.'ternal-wrap::before { '.$border.' }';
				}
				$css .= '.lkc-external-wrap > *, .lkc-internal-wrap > * { position: relative; z-index: 1; }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { margin: 0; padding: 0; }';
				$css .= '.lkc-info { border-radius: 10px; }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'floating2':
				$file_text = str_replace(array('/*EX-BORDER*/', '/*IN-BORDER*/'), 'border: none /*IMPORTANT*/;', $file_text );
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; display: flow-root; margin: 12px; padding: 12px; border: none; box-shadow: none; overflow: visible; }';
				$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before { content: ""; position: absolute; inset: -12px 12px 12px -12px; pointer-events: none; z-index: 0; }';
				foreach (array('ex', 'in') as $t) {
					$border_enabled = !empty($prop[$t.'-border-enabled']);
					$border_color = $prop[$t.'-border-color'] ?? '';
					$border_style = $prop[$t.'-border-style'] ?? 'solid';
					$border_width = intval($prop[$t.'-border-width'] ?? 0);
					$border_radius = intval($prop[$t.'-border-radius'] ?? 0);
					$border = $border_enabled && $border_style
						? 'border: '.$border_width.'px '.$border_style.' '.$border_color.';'
						: 'border: none;';
					$css .= '.lkc-'.$t.'ternal-wrap, .lkc-'.$t.'ternal-wrap::before { border-radius: '.$border_radius.'px; }';
					$css .= '.lkc-'.$t.'ternal-wrap::before { '.$border.' }';
				}
				$css .= '.lkc-external-wrap > *, .lkc-internal-wrap > * { position: relative; z-index: 1; }';
				$css .= '.lkc-external-wrap .lkc-card, .lkc-internal-wrap .lkc-card { margin: 0; padding: 0; transform: translate(-12px, -12px); }';
				$css .= '.lkc-info { border-radius: 10px; }';
				$css .= '.lkc-content, .lkc-content-item, .lkc-info { overflow: visible !important; } .lkc-info, .lkc-title, .lkc-url, .lkc-url-info, .lkc-date, .lkc-excerpt { text-shadow: none !important; } .lkc-title, .lkc-url:not(.lkc-info *), .lkc-excerpt, .lkc-info > * { filter: drop-shadow(8px 8px 3px #000000); } .lkc-info { position: relative; z-index: 0; } .lkc-content { position: relative; z-index: 1; } .lkc-thumbnail { position: relative; z-index: 2; filter: drop-shadow(8px 8px 3px #00000099); } .lkc-info > .lkc-info-items { filter: drop-shadow(8px 8px 3px #00000099); }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'sticky-note':
			case 'accent2':
			case 'accent': // プリセット：アクセント
				$file_text	=	str_replace('/*EX-BG-COLOR*/',			'background-color: #ffffff;', $file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',			'background-color: #ffffff;', $file_text );
				$css = '.lkc-external-wrap, .lkc-internal-wrap { position: relative; }';
				$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before { content: ""; position: absolute; z-index: 3; left: 8px; top: 8px; bottom: 8px; width: 16px; pointer-events: none; }';
				$css .= '.lkc-external-wrap::before { background-color: '.$prop['ex-bg-color'].'; } .lkc-internal-wrap::before { background-color: '.$prop['in-bg-color'].'; }';
				$css .= '.lkc-external-wrap:hover, .lkc-internal-wrap:hover { background-color: #ffffff /*IMPORTANT*/; }';
				if ($prop['special-format'] === 'sticky-note') {
					$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before { left: auto; right: 0; top: 0; bottom: 0; width: 32px; } .lkc-card { padding-right: 32px; }';
				} else {
					$css .= '.lkc-card { padding-left: 24px; }';
				}
				if ($prop['special-format'] === 'accent2') {
					$css .= '.lkc-external-wrap::before, .lkc-internal-wrap::before { width: 8px; border-radius: 4px; } .lkc-card { padding-left: 16px; }';
				}
				$file_text	= str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'cmp': // プリセット: コンパクト
				$file_text	=	str_replace('/*CONTENT-HEIGHT*/',		'height: 100px;', $file_text );
				$file_text	=	str_replace('/*WRAP-MARGIN*/',			'margin: 0;', $file_text );
				$file_text	=	str_replace('/*PADDING*/',				'padding: 0;', $file_text );
				$file_text	=	str_replace('/*CARD-TOP*/',				'margin: 0;', $file_text );
				$file_text	=	str_replace('/*CARD-BOTTOM*/',			'', $file_text );
				$file_text	=	str_replace('/*CARD-LEFT*/',			'', $file_text );
				$file_text	=	str_replace('/*CARD-RIGHT*/',			'', $file_text );
				$file_text	=	str_replace('/*MARGIN-TITLE*/',			'margin: 30px 0 0 108px;', $file_text );
				$file_text	=	str_replace('/*MARGIN-URL*/',			'margin: 0 0 0 108px;', $file_text );
				$file_text	=	str_replace('/*MARGIN-EXCERPT*/',		'margin: 0 0 0 108px;', $file_text );
				$file_text	=	str_replace('/*CONTENT-PADDING*/',		'padding: 0;', $file_text );
				$file_text	=	str_replace('/*CONTENT-MARGIN*/',		'margin: 0;', $file_text );

				$file_text	=	str_replace('/*THUMBNAIL-WIDTH*/',		'display: block; overflow: hidden;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-HEIGHT*/',		'height: 108px;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-WIDTH*/',	'width: 100px;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-HEIGHT*/',	'height: 108px;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-POSITION*/',	'float: left;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-MARGIN*/',		'margin: -2px 8px 0 -1px;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-RADIUS*/',		'', $file_text );
				$file_text	=	str_replace('/*POSITION-INFO*/',		'position: absolute; top: 8px; left: 108px;', $file_text );
				$file_text	=	str_replace('/*NONE-INFO*/',			'display: none /*IMPORTANT*/;', $file_text );
				$css = '.lkc-external-wrap, .lkc-internal-wrap { overflow: hidden; }';
				$css .= '.lkc-external-wrap .lkc-thumbnail, .lkc-external-wrap .lkc-thumbnail-img { border-radius: '.intval($prop['ex-border-radius'] ?? 0).'px '.intval($prop['ex-thumbnail-border-radius'] ?? 0).'px '.intval($prop['ex-thumbnail-border-radius'] ?? 0).'px '.intval($prop['ex-border-radius'] ?? 0).'px; }';
				$css .= '.lkc-internal-wrap .lkc-thumbnail, .lkc-internal-wrap .lkc-thumbnail-img { border-radius: '.intval($prop['in-border-radius'] ?? 0).'px '.intval($prop['in-thumbnail-border-radius'] ?? 0).'px '.intval($prop['in-thumbnail-border-radius'] ?? 0).'px '.intval($prop['in-border-radius'] ?? 0).'px; }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'JIN': // プリセット: JIN風
				$file_text	=	str_replace('/*MARGIN-TOP*/',			'margin: 24px auto 30px auto;', $file_text );
				$file_text	=	str_replace('/*MARGIN-BOTTOM*/',		'', $file_text );
				$file_text	=	str_replace('/*MARGIN-LEFT*/',			'', $file_text );
				$file_text	=	str_replace('/*MARGIN-RIGHT*/',			'', $file_text );
				$file_text	=	str_replace('/*CARD-TOP*/',				'margin: 24px 20px 20px 20px /*IMPORTANT*/;', $file_text );
				$file_text	=	str_replace('/*CARD-BOTTOM*/',			'', $file_text );
				$file_text	=	str_replace('/*CARD-LEFT*/',			'', $file_text );
				$file_text	=	str_replace('/*CARD-RIGHT*/',			'', $file_text );
				$file_text	=	str_replace('/*WRAP-MARGIN*/',			'margin: 0 auto;', $file_text );
				$file_text	=	str_replace('/*EX-BG-COLOR*/',			'', $file_text );
				$file_text	=	str_replace('/*EX-BG-IMAGE*/',			'', $file_text );
				$file_text	=	str_replace('/*IN-BG-IMAGE*/',			'', $file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',			'', $file_text );
				$file_text	=	str_replace('/*OPTION*/',				'.linkcard p { display: none; }', $file_text );
				foreach		(array('ex', 'in' )	as	$t ) {
					$T		=	strtoupper($t );
					$file_text		=	str_replace('/*'.$T.'-HEADING*/',		'display: inline-flex /*IMPORTANT*/; align-items: center; padding: 0 16px /*IMPORTANT*/; position: absolute; top: -15px; left: 20px; padding: 0 10px; height: 20px; '.pz_linkcard_txt_color('background-color: ', $prop['in-border-color'] ).';', $file_text );
					$value_border	=	'border: solid '.($prop[$t.'-border-color'] ?? '').' 4px;';
					$file_text		=	str_replace('/*'.$T.'-BORDER*/',			$value_border, $file_text );
					$file_text		=	str_replace('/*'.$T.'-HEADING-BASE-BORDER*/',	$value_border, $file_text );
					$value_bg_color	=	'background-color: '.$prop[$t.'-border-color'] ?? '';
					$file_text		=	str_replace('/*'.$T.'-HEADING-BASE-BG-COLOR*/',	$value_bg_color.';', $file_text );
					$file_text		=	str_replace('/*'.$T.'-HOVER-HEADING-BG-COLOR*/',	$value_bg_color.';', $file_text );
					foreach	(array('TRANSFORM', 'BG-COLOR', 'BG-IMAGE', 'BORDER', 'SHADOW', 'RADIUS', 'TRANSITION' ) as $hover_property ) {
						$file_text	=	str_replace('/*'.$T.'-HOVER-'.$hover_property.'*/', '', $file_text );
					}
				}
				if (isset($prop['flg-resize'] ) && $prop['flg-resize'] == '1' ) {
					$size_title			=	intval(preg_replace('/[^0-9]/', '', isset($prop['title-size'] ) ? $prop['title-size'] : self::pz_GetDefaultOption('title-size' ) ) );
					$size_excerpt		=	intval(preg_replace('/[^0-9]/', '', isset($prop['excerpt-size'] ) ? $prop['excerpt-size'] : self::pz_GetDefaultOption('excerpt-size' ) ) );
					$height_title		=	intval(preg_replace('/[^0-9]/', '', isset($prop['title-height'] ) ? $prop['title-height'] : self::pz_GetDefaultOption('title-height' ) ) );
					$height_excerpt		=	intval(preg_replace('/[^0-9]/', '', isset($prop['excerpt-height'] ) ? $prop['excerpt-height'] : self::pz_GetDefaultOption('excerpt-height' ) ) );
					$thumbnail_width	=	150;
					$file_text	=	str_replace('/*RESIZE*/',
						'@media screen and (max-width: 767px)  { .lkc-internal-wrap { max-width: 100% } .lkc-external-wrap { max-width: 100% } .lkc-title { font-size: '.intval($size_title * 0.9).'px; line-height: '.intval($height_title * 0.9).'px; } .lkc-excerpt { font-size: '.intval($size_excerpt * 0.95).'px; } .lkc-thumbnail { max-width: '.intval($thumbnail_width * 0.9).'px; } .lkc-thumbnail-img { max-width: '.intval($thumbnail_width * 0.9).'px; } }'.
						'@media screen and (max-width: 512px)  { .lkc-internal-wrap { max-width: 100% } .lkc-external-wrap { max-width: 100% } .lkc-title { font-size: '.intval($size_title * 0.8).'px; line-height: '.intval($height_title * 0.8).'px; } .lkc-excerpt { font-size: '.intval($size_excerpt * 0.80).'px; } .lkc-thumbnail { max-width: '.intval($thumbnail_width * 0.7).'px; } .lkc-thumbnail-img { max-width: '.intval($thumbnail_width * 0.7).'px; } }'.
						'@media screen and (max-width: 320px)  { .lkc-internal-wrap { max-width: 100% } .lkc-external-wrap { max-width: 100% } .lkc-title { font-size: '.intval($size_title * 0.7).'px; line-height: '.intval($height_title * 0.7).'px; } .lkc-excerpt { font-size: '.intval($size_excerpt * 0.60).'px; } .lkc-thumbnail { max-width: '.intval($thumbnail_width * 0.5).'px; } .lkc-thumbnail-img { max-width: '.intval($thumbnail_width * 0.5).'px; } }', $file_text );
				}
				$file_text		=	str_replace('/*SCALE*/',		'transform: scale(1.1);', $file_text );
				$file_text		=	str_replace('/*TRANSFORM*/',	'-webkit-transition: color 0.4s ease, background 0.4s ease, transform 0.4s ease, opacity 0.4s ease, border 0.4s ease, padding 0.4s ease, left 0.4s ease, box-shadow 0.4s ease; transition: color 0.4s ease, background 0.4s ease, transform 0.4s ease, opacity 0.4s ease, border 0.4s ease, padding 0.4s ease, left 0.4s ease, box-shadow 0.4s ease;', $file_text );
				break;
			case 'ecl': // プリセット: 囲み
				$css	=	'.lkc-external-wrap         , .lkc-internal-wrap { transition: all 0.7s ease-in-out; border-width: 2px; }';
				$css	.=	'.lkc-external-wrap::before , .lkc-internal-wrap::before { content: ""; display: block; position: absolute; border: 2px solid #888888; box-sizing: border-box; width: 24px; height: 24px; transition: all 0.7s ease-in-out; top: -6px; left: -6px; border-width: 2px 0 0 2px; }';
				$css	.=	'.lkc-external-wrap::after  , .lkc-internal-wrap::after  { content: ""; display: block; position: absolute; border: 2px solid #888888; box-sizing: border-box; width: 24px; height: 24px; transition: all 0.7s ease-in-out; bottom: -6px; right: -6px; border-width: 0 2px 2px 0; }';
				$css	.=	'.lkc-external-wrap:hover         { '.pz_linkcard_txt_color('border-color: ', $prop['ex-bg-color'] ).' }';
				$css	.=	'.lkc-internal-wrap:hover         { '.pz_linkcard_txt_color('border-color: ', $prop['in-bg-color'] ).' }';
				$css	.=	'.lkc-external-wrap:hover::before { width: calc(100% + 12px); height: calc(100% + 12px); '.pz_linkcard_txt_color('border-color: ', $prop['ex-bg-color'] ).' }';
				$css	.=	'.lkc-internal-wrap:hover::before { width: calc(100% + 12px); height: calc(100% + 12px); '.pz_linkcard_txt_color('border-color: ', $prop['in-bg-color'] ).' }';
				$css	.=	'.lkc-external-wrap:hover::after  { width: calc(100% + 12px); height: calc(100% + 12px); '.pz_linkcard_txt_color('border-color: ', $prop['ex-bg-color'] ).' }';
				$css	.=	'.lkc-internal-wrap:hover::after  { width: calc(100% + 12px); height: calc(100% + 12px); '.pz_linkcard_txt_color('border-color: ', $prop['in-bg-color'] ).' }';
				$file_text	=	str_replace('/*OPTION*/',			$css, $file_text );
				break;
			case 'ref': // プリセット: 反射
				$css	=	'.lkc-external-wrap, .lkc-internal-wrap { overflow: visible; }';
				$css	.=	'.lkc-card { position: relative; overflow: hidden; }';
				$css	.=	'.lkc-external-wrap:hover .lkc-card::before, .lkc-internal-wrap:hover .lkc-card::before { margin-left: 300%; }';
				$css	.=	'.lkc-external-wrap .lkc-card::before, .lkc-internal-wrap .lkc-card::before { content: ""; display: block; width: 500px; height: 120px; position: absolute; top: -10px; left: -500px; transform: rotate(-45deg); transition: all .3s ease-in-out; }';
				$css	.=	'.lkc-external-wrap .lkc-card::before { '.pz_linkcard_txt_color('background-color: ',  $prop['ex-border-color'] ).' }';
				$css	.=	'.lkc-internal-wrap .lkc-card::before { '.pz_linkcard_txt_color('background-color: ',  $prop['in-border-color'] ).' }';
				$file_text	=	str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'wxp': // Windows XP
				$file_text	=	str_replace('/*EX-BORDER*/',		'border: none;',	$file_text );
				$file_text	=	str_replace('/*IN-BORDER*/',		'border: none;',	$file_text );
				$file_text	=	str_replace('/*THUMBNAIL-MARGIN*/',	'margin: 0 8px;',	$file_text );
				$file_text	=	str_replace('/*CONTENT-MARGIN*/',	'margin: 8px 0;',	$file_text );
				$css	=	'.lkc-external-wrap , .lkc-internal-wrap { display: flow-root; }';
				$css	.=	'.lkc-external-wrap a , .lkc-internal-wrap a { cursor: default; }';
				$css	.=	'.lkc-unlink *	{ color: #888; }';
				$css	.=	'.lkc-card		{ margin: 16px; padding: 0; border: 3px #1f61e3 solid; border-radius: 5px; background: #eeecdf; }';
				$css	.=	'.lkc-info		{ margin: 0; padding: 4px; background: linear-gradient(to bottom, #2790ff, #1f61e3); background: -webkit-linear-gradient(top, #2790ff, #1f61e3); font-weight: bold; font-size: 11px; line-height: 16px; }';
				$css	.=	'.lkc-domain	{ color: #fff /*IMPORTANT*/; }';
				$css	.=	'.lkc-thumbnail	{ margin: 0 8px /*IMPORTANT*/; }';
				$css	.=	'.lkc-title		{ padding: 0; }';
				$css	.=	'.lkc-url		{ padding: 4px; cursor: pointer; }';
				$css	.=	'.lkc-excerpt	{ padding: 4px; }';
				$file_text	=	str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'w95': // Windows 95
				$file_text	=	str_replace('/*EX-BORDER*/',		'border: none;', $file_text );
				$file_text	=	str_replace('/*IN-BORDER*/',		'border: none;', $file_text );
				$file_text	=	str_replace('/*CONTENT-MARGIN*/',	'margin: 4px 0;', $file_text );
				$css	=	'.lkc-external-wrap , .lkc-internal-wrap { display: flow-root; }';
				$css	.=	'.lkc-external-wrap a , .lkc-internal-wrap a { cursor: default; }';
				$css	.=	'.lkc-unlink *	{ color: #888; }';
				$css	.=	'.lkc-card		{ margin: 16px; padding: 4px; border: 3px #c0c7c8 solid; background: #e0e0e0; border: 1px #87888f solid; }';
				$css	.=	'.lkc-info		{ margin: 0; padding: 4px; border: 1px #87888f solid; background: #0000a8; font-weight: bold; font-size: 11px; line-height: 16px; }';
				$css	.=	'.lkc-domain	{ color: #fff /*IMPORTANT*/; font-weight: normal; }';
				$css	.=	'.lkc-thumbnail	{ margin: 0 4px /*IMPORTANT*/; }';
				$css	.=	'.lkc-title		{ padding: 0; }';
				$css	.=	'.lkc-url		{ padding: 4px; cursor: pointer; }';
				$css	.=	'.lkc-excerpt	{ padding: 4px; }';
				$file_text	=	str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'mac': // Mac OS
				$file_text = str_replace('/*EX-BORDER*/', 'border: none;', $file_text );
				$file_text = str_replace('/*IN-BORDER*/', 'border: none;', $file_text );
				$file_text = str_replace('/*CONTENT-MARGIN*/', 'margin: 8px 0;', $file_text );
				$css = '.lkc-external-wrap, .lkc-internal-wrap { display: flow-root; padding: 0; border: 0; background: transparent; box-shadow: none; }';
				$css .= '.lkc-card { margin: 12px; padding: 8px; border: 1px solid #b8c0cc; border-radius: 10px; background: linear-gradient(#f8fafc, #e8edf3); box-shadow: 0 3px 10px rgba(0,0,0,.22); }';
				$css .= '.lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$css .= '.lkc-info { position: relative; margin: -8px -8px 8px; padding: 5px 8px 5px 44px; border-radius: 9px 9px 0 0; background: linear-gradient(#eaf3ff, #c9dcf5); color: #1d3557; font-size: 11px; line-height: 16px; }';
				$css .= '.lkc-info::before { content: ""; position: absolute; left: 10px; top: 9px; width: 9px; height: 9px; border-radius: 50%; background: #ff5f57; box-shadow: 13px 0 #febc2e, 26px 0 #28c840; }';
				$css .= '.lkc-info { text-align: center; } .lkc-domain { color: #000 /*IMPORTANT*/; margin-left: auto; margin-right: auto; text-align: center; } .lkc-siteicon, .lkc-share { display: none /*IMPORTANT*/; } .lkc-title { color: #111827; font-weight: 600; } .lkc-url, .lkc-url-info { color: #1769aa; } .lkc-thumbnail { margin: 0 8px /*IMPORTANT*/; }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'glass': // Glass
				$glass_ex_bg = sanitize_hex_color($prop['ex-bg-color'] ?? '') ?: '#dbeeff';
				$glass_in_bg = sanitize_hex_color($prop['in-bg-color'] ?? '') ?: '#fff4d9';
				$glass_rgba = function($hex ) {
					$hex = ltrim($hex, '#');
					if (strlen($hex) === 3 ) $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
					return 'rgba('.hexdec(substr($hex, 0, 2 )).','.hexdec(substr($hex, 2, 2 )).','.hexdec(substr($hex, 4, 2 )).',.5)';
				};
				$css = '.lkc-external-wrap { background-color: '.$glass_rgba($glass_ex_bg ).'; } .lkc-internal-wrap { background-color: '.$glass_rgba($glass_in_bg ).'; }';
				$css .= '.lkc-external-wrap, .lkc-internal-wrap { position: relative; overflow: visible; background-image: radial-gradient(circle at 18% 12%, rgba(255,255,255,.5), transparent 34%), radial-gradient(circle at 82% 88%, rgba(176,215,255,.22), transparent 42%), linear-gradient(135deg, rgba(255,255,255,.38), rgba(220,235,255,.14)); background-size: 100% 100%; box-shadow: 0 8px 24px rgba(31,56,85,.18), inset 0 1px rgba(255,255,255,.62); backdrop-filter: blur(2px) saturate(125%); -webkit-backdrop-filter: blur(2px) saturate(125%); }';
				$css .= '.lkc-card { position: relative; overflow: hidden; } .lkc-card, .lkc-content, .lkc-info { background-color: transparent /*IMPORTANT*/; background-image: none /*IMPORTANT*/; }';
				$css .= '.lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 6; }';
				$css .= '.lkc-external-wrap::after, .lkc-internal-wrap::after { content: ""; position: absolute; z-index: 5; inset: 0; border-radius: inherit; background: linear-gradient(110deg, transparent 44%, rgba(255,255,255,.72) 50%, transparent 56%) 100% 0 / 300% 100% no-repeat; opacity: 0; pointer-events: none; transition: background-position .55s ease, opacity .2s ease; }';
				$css .= '.lkc-external-wrap:hover::after, .lkc-internal-wrap:hover::after { background-position: 0 0; opacity: 1; }';
				$css .= '.lkc-title { text-shadow: 0 1px rgba(255,255,255,.7); }';
				$css .= '.lkc-info, .lkc-title, .lkc-url, .lkc-url-info, .lkc-date, .lkc-excerpt { text-shadow: 4px 4px 5px #00000088 /*IMPORTANT*/; }';
				$css .= '.lkc-info { background: rgba(255,255,255,.28); }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'metal': // Metal
				$css = '.lkc-external-wrap, .lkc-internal-wrap { display: flow-root; }';
				$ex_bg = sanitize_hex_color($prop['ex-bg-color'] ?? '') ?: '#dbe3ea';
				$in_bg = sanitize_hex_color($prop['in-bg-color'] ?? '') ?: '#dbe3ea';
				$metal_gradient = 'linear-gradient(165deg, #f1f3f5 0%, #b7bec5 45%, #e7eaed 52%, #9aa3ac 100%)';
				$css .= '.lkc-external-wrap { background-color: '.$ex_bg.'; background-image: '.$metal_gradient.'; background-blend-mode: multiply; }';
				$css .= '.lkc-internal-wrap { background-color: '.$in_bg.'; background-image: '.$metal_gradient.'; background-blend-mode: multiply; }';
				$css .= '.lkc-external-wrap, .lkc-internal-wrap { position: relative; overflow: visible; }';
				$css .= '.lkc-card { position: relative; overflow: hidden; }';
				$css .= '.lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 6; }';
				$css .= '.lkc-external-wrap::after, .lkc-internal-wrap::after { content: ""; position: absolute; z-index: 5; inset: 0; border-radius: inherit; background: linear-gradient(110deg, transparent 44%, rgba(255,255,255,.6) 50%, transparent 56%) 100% 0 / 300% 100% no-repeat; opacity: 0; pointer-events: none; transition: background-position .55s ease, opacity .2s ease; }';
				$css .= '.lkc-external-wrap:hover::after, .lkc-internal-wrap:hover::after { background-position: 0 0; opacity: 1; }';
				$css .= '.lkc-title { color: #111820; font-weight: 700; text-shadow: 0 1px rgba(255,255,255,.7); } .lkc-url, .lkc-url-info { color: #164f7a; }';
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'browser': // Browser
				$css = '.lkc-external-wrap, .lkc-internal-wrap { display: flow-root; }';
				$css .= '.lkc-external-wrap .lkc-heading, .lkc-internal-wrap .lkc-heading { z-index: 2; }';
				$css .= '.lkc-card { position: relative; margin: 0; padding: 8px; overflow: hidden; border: 0; border-radius: 0; background: #eef1f5; box-shadow: 0 4px 12px rgba(60,64,67,.28); }';
				$css .= '.lkc-browser-tab { position: relative; display: flex /*IMPORTANT*/; width: min(220px, calc(100% - 28px)); min-height: 30px; margin: -2px 0 0 4px; padding: 5px 30px 5px 10px; align-items: center; gap: 6px; border-radius: 8px 8px 0 0; background: #fff; color: #3c4043; box-sizing: border-box; }';
				$css .= '.lkc-browser-tab::after { content: "×"; position: absolute; top: 50%; right: 9px; color: #5f6368; font-size: 14px; line-height: 1; transform: translateY(-50%); }';
				$css .= '.lkc-content { position: relative; margin: 0 -8px -8px; padding: 42px 8px 8px; background: #fff; }';
				foreach (array('ex' => 'external', 'in' => 'internal' ) as $prefix => $type ) {
					$bg = !empty($prop[$prefix.'-bg-enabled'] ) ? (sanitize_hex_color($prop[$prefix.'-bg-color'] ?? '') ?: 'transparent') : 'transparent';
					$radius = max(0, intval($prop[$prefix.'-border-radius'] ?? 0 ) );
					$css .= '.lkc-'.$type.'-wrap .lkc-card { background: '.$bg.'; border-radius: '.$radius.'px; }';
				}
				$css .= '.lkc-content::before { content: "←   →   ↻"; position: absolute; top: 0; right: 0; left: 0; height: 34px; padding: 8px 12px; border-top: 1px solid #d5d9dd; border-bottom: 1px solid #d5d9dd; background: #f8f9fa; color: #5f6368; font-size: 14px; line-height: 17px; letter-spacing: 2px; box-sizing: border-box; }';
				$css .= '.lkc-content::after { content: "●"; position: absolute; top: 5px; right: 12px; left: 68px; height: 24px; padding: 4px 10px; overflow: hidden; border: 1px solid #dfe1e5; border-radius: 14px; background: #fff; color: #5f6368; font-size: 9px; line-height: 14px; box-sizing: border-box; pointer-events: none; }';
				$css .= '.lkc-content .lkc-browser-url { position: absolute; z-index: 1; top: 8px; right: 22px; left: 92px; margin: 0; padding: 0; overflow: hidden; background: transparent; color: #3c4043; font-size: 11px; line-height: 18px; text-overflow: ellipsis; white-space: nowrap; }';
				$css .= '.lkc-browser-tab .lkc-browser-site-name { font-size: 12px /*IMPORTANT*/; flex: 1 1 auto; min-width: 0; padding: 0; overflow: hidden; color: #3c4043 /*IMPORTANT*/; text-overflow: ellipsis; white-space: nowrap; }';
				$css .= '.lkc-browser-siteicon { display: inline-flex; flex: 0 0 16px; width: 16px; height: 16px; margin: 0; } .lkc-browser-siteicon img { display: block; width: 16px; height: 16px; object-fit: contain; }';
				$content_height = intval($prop['content-height'] ?? 0);
				if ($content_height > 0 && intval($prop['thumbnail-position'] ?? 0) === 3) {
					$content_height += intval($prop['thumbnail-height'] ?? 0);
				}
				if ($content_height > 0) {
					// The configured height is the article area; add browser chrome outside it.
					$css .= '.lkc-content { height: '.($content_height + 42).'px; box-sizing: border-box; }';
				}
				$file_text = str_replace('/*OPTION*/', $css, $file_text );
				break;
			case 'ct1': // プリセット: セロファンテープ中央
				$file_text	=	str_replace('/*WRAP-BEFORE*/',		'content: ""; display: block; position: absolute; left:   40%; top: -16px; width: 95px; height: 25px; z-index: 2; pointer-events: none; background-color: rgba(243,245,228,0.5); border: 2px solid rgba(255,255,255,0.5); -webkit-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -moz-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -webkit-transform: rotate(3deg); -moz-transform: rotate(3deg); -o-transform: rotate(3deg);', $file_text );
				$file_text	=	str_replace('/*SHADOW*/',			'box-shadow: 0px 0px 2px rgba(0, 0, 0, 0.2);', $file_text );
				break;
			case 'ct2': // プリセット: セロファンテープ左右
				$file_text	=	str_replace('/*MARGIN-LEFT*/',		'padding-left: 40px;', $file_text );
				$file_text	=	str_replace('/*MARGIN-RIGHT*/',		'padding-right: 25px;', $file_text );
				$file_text	=	str_replace('/*WRAP-BEFORE*/',		'content: ""; display: block; position: absolute; left:  -40px; top: -4px; width: 75px; height: 25px; z-index: 2; pointer-events: none; background-color: rgba(243,245,228,0.5); border: 2px solid rgba(255,255,255,0.5); -webkit-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -moz-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -webkit-transform: rotate(-45deg); -moz-transform: rotate(-45deg); -o-transform: rotate(-45deg);', $file_text );
				$file_text	=	str_replace('/*WRAP-AFTER*/',		'content: ""; display: block; position: absolute; right: -20px; top: -2px; width: 75px; height: 25px; z-index: 2; pointer-events: none; background-color: rgba(243,245,228,0.5); border: 2px solid rgba(255,255,255,0.5); -webkit-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -moz-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -webkit-transform: rotate(16deg); -moz-transform: rotate(16deg); -o-transform: rotate(16deg); transform: rotate(16deg);', $file_text );
				$file_text	=	str_replace('/*SHADOW*/',			'box-shadow: 0px 0px 2px rgba(0, 0, 0, 0.2);', $file_text );
				break;
			case 'ct3': // プリセット: セロファンテープ上部
				$file_text	=	str_replace('/*MARGIN-LEFT*/',		'padding-left: 32px;', $file_text );
				$file_text	=	str_replace('/*MARGIN-RIGHT*/',		'padding-right: 32px;', $file_text );
				$file_text	=	str_replace('/*WRAP-BEFORE*/', 		'content: ""; display: block; position: absolute; left:   -5%; top: -12px; width: 110%; height: 25px; z-index: 2; pointer-events: none; background-color: rgba(243,245,228,0.5); border: 2px solid rgba(255,255,255,0.5); -webkit-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -moz-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -webkit-transform: rotate(-3deg); -moz-transform: rotate(-3deg); -o-transform: rotate(-3deg);', $file_text );
				$file_text	=	str_replace('/*SHADOW*/',			'box-shadow: 0px 0px 2px rgba(0, 0, 0, 0.2);', $file_text );
				break;
			case 'ct4': // プリセット: セロファンテープ左上
				$file_text	=	str_replace('/*MARGIN-LEFT*/',		'padding-left: 24px;', $file_text );
				$file_text	=	str_replace('/*WRAP-BEFORE*/',		'content: ""; display: block; position: absolute; left:  -24px; top: 0px; width: 200px; height: 25px; z-index: 2; pointer-events: none; background-color: rgba(243,245,228,0.5); border: 2px solid rgba(255,255,255,0.5); -webkit-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -moz-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -webkit-transform: rotate(-8deg); -moz-transform: rotate(-8deg); -o-transform: rotate(-8deg);', $file_text );
				$file_text	=	str_replace('/*SHADOW*/',			'box-shadow: 0px 0px 2px rgba(0, 0, 0, 0.2);', $file_text );
				break;
			case 'ppc': // プリセット: 紙めくれ
				$file_text	=	str_replace('/*WRAP-AFTER*/',		'z-index: -1; content:""; height: 10px; width: 60%; position: absolute; right: 16px; bottom: 14px; left: auto; transform: skew(5deg) rotate(3deg); -webkit-transform: skew(5deg) rotate(3deg); -moz-transform: skew(5deg) rotate(3deg); box-shadow: 0 16px 16px rgba(0,0,0,1); -webkit-box-shadow: 0 16px 16px rgba(0,0,0,1); -moz-box-shadow: 0 16px 12px rgba(0,0,0,1);', $file_text );
				$file_text	=	str_replace('/*SHADOW*/',			'box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.8);', $file_text );
				$file_text	=	str_replace('/*OPTION*/',			'.linkcard { position: relative; z-index: 0; }', $file_text );
				break;
			case 'tac': // プリセット: テープと紙めくれ
				$file_text	=	str_replace('/*MARGIN-LEFT*/',		'padding-left: 24px;', $file_text );
				$file_text	=	str_replace('/*WRAP-BEFORE*/',		'content: ""; display: block; position: absolute; left:  -24px; top: 0px; width: 200px; height: 25px; z-index: 2; pointer-events: none; background-color: rgba(243,245,228,0.5); border: 2px solid rgba(255,255,255,0.5); -webkit-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -moz-box-shadow: 1px 1px 4px rgba(200,200,180,0.8); box-shadow: 1px 1px 4px rgba(200,200,180,0.8); -webkit-transform: rotate(-8deg); -moz-transform: rotate(-8deg); -o-transform: rotate(-8deg);', $file_text );
				$file_text	=	str_replace('/*WRAP-AFTER*/',		'z-index: -1; content:""; height: 10px; width: 60%; position: absolute; right: 16px; bottom: 14px; left: auto; transform: skew(5deg) rotate(3deg); -webkit-transform: skew(5deg) rotate(3deg); -moz-transform: skew(5deg) rotate(3deg); box-shadow: 0 16px 16px rgba(0,0,0,1); -webkit-box-shadow: 0 16px 16px rgba(0,0,0,1); -moz-box-shadow: 0 16px 12px rgba(0,0,0,1);', $file_text );
				$file_text	=	str_replace('/*SHADOW*/',			'box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.8);', $file_text );
				$file_text	=	str_replace('/*OPTION*/',			'.linkcard { position: relative; z-index: 0; }', $file_text );
				break;
			case 'sBR': // プリセット: 縫い目 赤系
				$file_text	=	str_replace('/*EX-BORDER*/',		'border: 2px dashed rgba(255,255,255,0.5);', $file_text );
				$file_text	=	str_replace('/*IN-BORDER*/',		'border: 2px dashed rgba(255,255,255,0.5);', $file_text );
				$file_text	=	str_replace('/*EX-BG-COLOR*/',		'background: #bcddff; box-shadow: 0 0 0 5px #aabbee, 3px 3px 6px 4px rgba(0,0,0,0.6); -moz-box-shadow: 0 0 0 5px #aabbee, 3px 3px 6px 4px rgba(0,0,0,0.6); -webkit-box-shadow: 0 0 0 5px #aabbee, 3px 3px 6px 4px rgba(0,0,0,0.6);', $file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',		'background: #f8d0d0; box-shadow: 0 0 0 5px #e8a8a8, 3px 3px 6px 4px rgba(0,0,0,0.6); -moz-box-shadow: 0 0 0 5px #e8a8a8, 3px 3px 6px 4px rgba(0,0,0,0.6); -webkit-box-shadow: 0 0 0 5px #e8a8a8, 3px 3px 6px 4px rgba(0,0,0,0.6);', $file_text );
				break;
			case 'sGY': // プリセット: 縫い目 緑黄系
				$file_text	=	str_replace('/*EX-BORDER*/',		'border: 2px dashed rgba(255,255,255,0.5);', $file_text );
				$file_text	=	str_replace('/*IN-BORDER*/',		'border: 2px dashed rgba(255,255,255,0.5);', $file_text );
				$file_text	=	str_replace('/*EX-BG-COLOR*/',		'background: #acefdd; box-shadow: 0 0 0 5px #8abecb, 3px 3px 6px 4px rgba(0,0,0,0.6); -moz-box-shadow: 0 0 0 5px #8abecb, 3px 3px 6px 4px rgba(0,0,0,0.6); -webkit-box-shadow: 0 0 0 5px #8abecb, 3px 3px 6px 4px rgba(0,0,0,0.6);', $file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',		'background: #ffde51; box-shadow: 0 0 0 5px #fbca4d, 3px 3px 6px 4px rgba(0,0,0,0.6); -moz-box-shadow: 0 0 0 5px #fbca4d, 3px 3px 6px 4px rgba(0,0,0,0.6); -webkit-box-shadow: 0 0 0 5px #fbca4d, 3px 3px 6px 4px rgba(0,0,0,0.6);', $file_text );
				break;
			case 'stitch-free': // プリセット: 縫い目 フリー
				$file_text	=	str_replace('/*EX-BORDER*/',		'border: 2px dashed rgba(255,255,255,0.5);', $file_text );
				$file_text	=	str_replace('/*IN-BORDER*/',		'border: 2px dashed rgba(255,255,255,0.5);', $file_text );
				$file_text	=	str_replace('/*EX-BG-COLOR*/',		'background: '.($prop['ex-bg-color'] ?? '').'; box-shadow: 0 0 0 5px '.($prop['ex-border-color'] ?? '').', 3px 3px 6px 4px rgba(0,0,0,0.6); -moz-box-shadow: 0 0 0 5px '.($prop['ex-border-color'] ?? '').', 3px 3px 6px 4px rgba(0,0,0,0.6); -webkit-box-shadow: 0 0 0 5px '.($prop['ex-border-color'] ?? '').', 3px 3px 6px 4px rgba(0,0,0,0.6);', $file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',		'background: '.($prop['in-bg-color'] ?? '').'; box-shadow: 0 0 0 5px '.($prop['in-border-color'] ?? '').', 3px 3px 6px 4px rgba(0,0,0,0.6); -moz-box-shadow: 0 0 0 5px '.($prop['in-border-color'] ?? '').', 3px 3px 6px 4px rgba(0,0,0,0.6); -webkit-box-shadow: 0 0 0 5px '.($prop['in-border-color'] ?? '').', 3px 3px 6px 4px rgba(0,0,0,0.6);', $file_text );
				break;
			case 'pin': // プリセット: 押しピン
				$file_text	=	str_replace('/*WRAP-AFTER*/',		'content: ""; display: block; position: absolute; background-image: url("'.$this->plugin_dir_url.'img/pin.png"); background-repeat: no-repeat; background-position: center; left: 47%; top: -16px; width: 40px; height: 40px; z-index: 1; pointer-events: none;', $file_text );
				break;
			case 'inN': // プリセット: Ingress Neutral
				$color		=	'#59fbea';
				$file_text	=	str_replace('/*EX-BORDER*/', 		'border: 4px solid '.$color.';', $file_text );
				$file_text	=	str_replace('/*IN-BORDER*/', 		'border: 4px solid '.$color.';', $file_text );
				$file_text	=	str_replace('/*TITLE-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*URL-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*EXCERPT-COLOR*/',	'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*MORE-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*INFO-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*ADDED-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*EX-BG-COLOR*/',		'background-color: rgba(  35 , 100 ,  93 , 0.90 );', $file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',		'background-color: rgba(   8 ,  25 ,  23 , 0.90 );', $file_text );
				break;
			case 'inI': // プリセット: Ingress Enlightened
				$color		=	'#ebbc4a';
				$file_text	=	str_replace('/*EX-BORDER*/', 		'border: 4px solid '.$color.';', $file_text );
				$file_text	=	str_replace('/*IN-BORDER*/', 		'border: 4px solid '.$color.';', $file_text );
				$file_text	=	str_replace('/*TITLE-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*URL-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*EXCERPT-COLOR*/',	'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*MORE-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*INFO-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*ADDED-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*EX-BG-COLOR*/',		'background-color: rgba(  94 ,  75, 29 , 0.90 );', $file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',		'background-color: rgba(  23 ,  18,  7 , 0.90 );', $file_text );
				break;
			case 'inE': // プリセット: Ingress Enlightened Color
				$color		=	'#28f428';
				$file_text	=	str_replace('/*EX-BORDER*/', 		'border: 4px solid '.$color.';', $file_text );
				$file_text	=	str_replace('/*IN-BORDER*/', 		'border: 4px solid '.$color.';', $file_text );
				$file_text	=	str_replace('/*TITLE-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*URL-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*EXCERPT-COLOR*/',	'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*MORE-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*INFO-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*ADDED-COLOR*/',		'color: '.$color.';', $file_text );
				$file_text	=	str_replace('/*EX-BG-COLOR*/',		'background-color: rgba(  16 ,  97 ,  16 , 0.90 );', $file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',		'background-color: rgba(   4 ,  24 ,   4 , 0.90 );', $file_text );
				break;
			case 'inR': // プリセット: Ingress Resistance Color
				$color		=	'#00c2ff';
				$file_text	=	str_replace('/*EX-BORDER*/', 		'border: 4px solid '.$color.';',	$file_text );
				$file_text	=	str_replace('/*IN-BORDER*/', 		'border: 4px solid '.$color.';',	$file_text );
				$file_text	=	str_replace('/*TITLE-COLOR*/',		'color: '.$color.';',	$file_text );
				$file_text	=	str_replace('/*URL-COLOR*/',		'color: '.$color.';',	$file_text );
				$file_text	=	str_replace('/*EXCERPT-COLOR*/',	'color: '.$color.';',	$file_text );
				$file_text	=	str_replace('/*MORE-COLOR*/',		'color: '.$color.';',	$file_text );
				$file_text	=	str_replace('/*INFO-COLOR*/',		'color: '.$color.';',	$file_text );
				$file_text	=	str_replace('/*ADDED-COLOR*/',		'color: '.$color.';',	$file_text );
				$file_text	=	str_replace('/*EX-BG-COLOR*/',		'background-color: rgba(   0 ,  77 , 102 , 0.90 );',	$file_text );
				$file_text	=	str_replace('/*IN-BG-COLOR*/',		'background-color: rgba(   0 ,  19 ,  25 , 0.90 );',	$file_text );
				break;
			case 'slt': // プリセット: 斜め
				$file_text	=	str_replace('/*WRAP*/',					'transform:skew(-10deg) rotate(1deg); -webkit-transform: skew(-10deg) rotate(1deg); -moz-transform:skew(-10deg) rotate(1deg);', $file_text );
				$file_text	=	str_replace('/*MARGIN-LEFT*/',			'padding-left: 12px;', $file_text );
				$file_text	=	str_replace('/*MARGIN-RIGHT*/',			'padding-right: 30px;', $file_text );
				break;
			case '3Dr': // プリセット: 3D回転
				$file_text	=	str_replace('/*WRAP*/',					'-webkit-transform:perspective(150px) scale3d(0.84,0.9,1) rotate3d(1,0,0,12deg);',			$file_text );
				$file_text	=	str_replace('/*SHADOW*/',				'box-shadow: 0 20px 16px rgba(0, 0, 0, 0.6) , 0px 32px 32px rgba(0, 0, 0, 0.2) inset;',		$file_text );
				break;
			case 'sqr': // プリセット: スクエア
				$file_text	=	str_replace('/*HEIGHT*/',				'height: 340px;',	$file_text );
				$file_text	=	str_replace('/*CONTENT-HEIGHT*/',		'height: 340px;',	$file_text );
				$file_text	=	str_replace('/*THUMBNAIL-POSITION*/',	'display: block;',	$file_text );
				$file_text	=	str_replace('/*THUMBNAIL-MARGIN*/',		'margin: 0;',		$file_text );
				$file_text	=	str_replace('/*THUMBNAIL-WIDTH*/',		'',					$file_text );
				$file_text	=	str_replace('/*THUMBNAIL-HEIGHT*/',		'',					$file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-WIDTH*/',	'width: calc(100% - 2px);',				$file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-HEIGHT*/',	'height: 200px; overflow: hidden;',		$file_text );
				$file_text	=	str_replace('/*OPTION*/',				'.lkc-external-wrap, .lkc-internal-wrap { overflow: visible; } .lkc-card { display: flex; flex-direction: column; height: calc(100% - 16px); overflow: hidden; box-sizing: border-box; } .lkc-content { flex: 1 1 auto; min-height: 0; } .lkc-info { flex: 0 0 auto; }', $file_text );
				break;
			}

			// テキスト選択を禁止
			if		($prop['flg-anti-select'] ) {
				$file_text			=	str_replace('/*SELECTION*/',		'user-select: none;',		$file_text );
			}

			// 文字スタイル
			$items		=	array('title', 'url', 'excerpt', 'date', 'info', 'added', 'heading', 'more', 'cat' );
			foreach	($items as $item ) {

				$item_name			=	strtolower($item.'-color' );
				if		(array_key_exists($item_name, $prop ) && $prop[$item_name] ) {
					$after			=	'color: '.$prop[$item_name].';';
					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

				$item_name			=	strtolower($item.'-outline-color' );
				if		(array_key_exists($item_name, $prop ) && $prop[$item_name] ) {
					$after			=	'letter-spacing: 1px; text-shadow: 0 -1px '.$prop[$item_name]  .', 1px -1px '.$prop[$item_name]  .', 1px 0 '.$prop[$item_name]  .', 1px 1px '.$prop[$item_name]  .', 0 1px '.$prop[$item_name]  .', -1px 1px '.$prop[$item_name]  .', -1px 0 '.$prop[$item_name]  .', -1px -1px '.$prop[$item_name]  .';';

					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

				$item_name			=	strtolower($item.'-bg-color' );
				if		(array_key_exists($item_name, $prop ) && $prop[$item_name] ) {
					$after			=	'padding: 4px; background-color: '.$prop[$item_name].';';
					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

				$item_name			=	strtolower($item.'-size' );
				if		(array_key_exists($item_name, $prop ) && $prop[$item_name] ) {
					$after			=	'font-size: '.intval($prop[$item_name] ).'px;';
					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

				$item_name			=	strtolower($item.'-height' );
				if		(array_key_exists($item_name, $prop ) && $prop[$item_name] ) {
					$after			=	'line-height: '.intval($prop[$item_name] ).'px;';
					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

				$item_name			=	strtolower($item.'-maxline' );
				if		(array_key_exists($item_name, $prop ) ) {
					$maxline		=	intval($prop[$item_name] );
					if	($maxline	==	0 ) {
						$after		=	'white-space: wrap; text-overflow: ellipsis;';
					} else {
						$after		=	'white-space: wrap; text-overflow: ellipsis; display: -webkit-box /*IMPORTANT*/; -webkit-box-orient: vertical; -webkit-line-clamp: '.$maxline.';';
					}
					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

				$item_name			=	strtolower($item.'-bold' );
				if		(array_key_exists($item_name, $prop ) ) {
					if	($prop[$item_name] ) {
						$after		=	'font-weight: bold;';
					} else {
						$after		=	'font-weight: normal;';
					}
					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

				$item_name			=	strtolower($item.'-italic' );
				if		(array_key_exists($item_name, $prop ) ) {
					if	($prop[$item_name] ) {
						$after		=	'font-style: italic;';
					} else {
						$after		=	'font-style: normal;';
					}
					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

				$item_name			=	strtolower($item.'-underline' );
				if		(array_key_exists($item_name, $prop ) ) {
					if	($prop[$item_name] ) {
						$after		=	'text-decoration: underline !important;';
					} else {
						$after		=	'text-decoration: none !important;';
					}
					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

				$item_name			=	strtolower($item.'-hover' );
				if		(array_key_exists($item_name, $prop ) ) {
					if	($prop[$item_name] ) {
						$after		=	'text-decoration: underline !important;';
					} else {
						$after		=	'text-decoration: none !important;';
					}
					$file_text		=	str_replace('/*'.strtoupper($item_name ).'*/',		$after,		$file_text );
				}

			}

			// カード外側の余白
			if	($prop['margin-top']		!==		'' ) {
				$file_text		=	str_replace('/*MARGIN-TOP*/',		'margin-top: '.		$prop['margin-top'].	' /*IMPORTANT*/;',		$file_text );
			}
			if	($prop['margin-bottom']		!==		'' ) {
				$file_text		=	str_replace('/*MARGIN-BOTTOM*/',	'margin-bottom: '.	$prop['margin-bottom'].' /*IMPORTANT*/;',		$file_text );
			}
			if	($prop['margin-left']		!==		'' ) {
				$file_text		=	str_replace('/*MARGIN-LEFT*/',		'padding-left: '.	$prop['margin-left'].	' /*IMPORTANT*/;',		$file_text );
			}
			if	($prop['margin-right']		!==		'' ) {
				$file_text		=	str_replace('/*MARGIN-RIGHT*/',		'padding-right: '.	$prop['margin-right'].	' /*IMPORTANT*/;',		$file_text );
			}

			// リンク切れの場合の枠線
			if	(!empty($prop['unlink-border-color'] ) ) {
				$file_text	=	str_replace('/*UNLINK-BORDER-COLOR*/', 'border-color: '.$prop['unlink-border-color'].' /*IMPORTANT*/;', $file_text );
			}

			// カード内側の余白
			$file_text	=	str_replace('/*PADDING*/',				'padding: 0;', $file_text );

			// カード本体の余白
			$margin_top		=	$prop['card-top']		== ''	? '8px' : $prop['card-top'];
			$margin_bottom	=	$prop['card-bottom']	== ''	? '8px' : $prop['card-bottom'];
			$margin_left	=	$prop['card-left']		== ''	? '8px' : $prop['card-left'];
			$margin_right	=	$prop['card-right']		== ''	? '8px' : $prop['card-right'];
			$file_text		=	str_replace('/*CARD-TOP*/',		'margin-top: '.		$margin_top.	';', $file_text );
			$file_text		=	str_replace('/*CARD-BOTTOM*/',	'margin-bottom: '.	$margin_bottom.	';', $file_text );
			$file_text		=	str_replace('/*CARD-LEFT*/',	'margin-left: '.	$margin_left.	';', $file_text );
			$file_text		=	str_replace('/*CARD-RIGHT*/',	'margin-right: '.	$margin_right.	';', $file_text );

			// img 要素のスタイルをリセット
			if (isset($prop['flg-style-reset'] ) ) {
				$file_text	=	str_replace('/*RESET-IMG*/',	'margin: 0 /*IMPORTANT*/; padding: 0; border: none;', $file_text );
				$file_text	=	str_replace('/*STATIC*/',		'position: static /*IMPORTANT*/;', $file_text );
			}

			// 中央寄せ
			if (isset($prop['centering'] ) && $prop['centering'] == '1' ) {
				$file_text	=	str_replace('/*WRAP-MARGIN*/',			'margin: 0 auto;',		$file_text );
			} else {
				$file_text	=	str_replace('/*WRAP-MARGIN*/', 			'margin: 0;',			$file_text );
			}

			// 共通の影
			if (isset($this->options['shadow']) && $this->options['shadow'] == '1') {
				if (isset($this->options['shadow-inset']) && $this->options['shadow-inset'] == '1') {
					$file_text = str_replace('/*SHADOW*/',		'box-shadow: 8px 8px 8px rgba(0, 0, 0, 0.4) , 0 0 16px rgba(0, 0, 0, 0.3) inset;', $file_text );
				} else {
					$file_text = str_replace('/*SHADOW*/',		'box-shadow: 8px 8px 8px rgba(0, 0, 0, 0.4);', $file_text );
				}
			} else {
				if (isset($this->options['shadow-inset']) && $this->options['shadow-inset'] == '1') {
					$file_text = str_replace('/*SHADOW*/',		'box-shadow: 0 0 16px rgba(0, 0, 0, 0.5) inset;', $file_text );
				}
			}

			// サムネイルの位置とサイズ
			$thumbnail_adjust		=	2;
			$thumbnail_width	= intval($prop['thumbnail-width'] );
			$thumbnail_height	= intval($prop['thumbnail-height'] );
			switch ($prop['thumbnail-position'] ) {
			case '1':			// 右側にサムネイル
				$file_text	=	str_replace('/*THUMBNAIL-POSITION*/',		'float: right;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-MARGIN*/',			'margin: 0 0 0 8px;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-WIDTH*/',			'width: '.($thumbnail_width + $thumbnail_adjust ).'px;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-WIDTH*/',		'width: '.$thumbnail_width.'px /*IMPORTANT*/;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-HEIGHT*/',		'height: '.$thumbnail_height.'px /*IMPORTANT*/;', $file_text );
				break;
			case '2':			// 左側にサムネイル
				$file_text	=	str_replace('/*THUMBNAIL-POSITION*/',		'float: left;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-MARGIN*/',			'margin: 0 8px 0 0;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-WIDTH*/',			'width: '.($thumbnail_width + $thumbnail_adjust ).'px;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-WIDTH*/',		'width: '.$thumbnail_width .'px /*IMPORTANT*/;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-HEIGHT*/',		'height: '.$thumbnail_height.'px /*IMPORTANT*/;', $file_text );
				break;
			case '3':			// 上側にサムネイル
				$file_text	=	str_replace('/*THUMBNAIL-POSITION*/',		'display: block;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-MARGIN*/',			'margin: 0 0 8px 0;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-WIDTH*/',		'width: calc(100% - 2px) /*IMPORTANT*/;', $file_text );
				$file_text	=	str_replace('/*THUMBNAIL-IMG-HEIGHT*/',		'height: '.$thumbnail_height.'px /*IMPORTANT*/; overflow: hidden;', $file_text );
				break;
			}

			// サムネイルと文字サイズのレスポンシブ調整
			if (isset($prop['flg-resize'] ) && $prop['flg-resize'] ) {
				$size_title			=	intval(preg_replace('/[^0-9]/', '', $prop['title-size'] ) );
				$size_excerpt		=	intval(preg_replace('/[^0-9]/', '', $prop['excerpt-size'] ) );
				$height_title		=	intval(preg_replace('/[^0-9]/', '', $prop['title-height'] ) );
				$height_excerpt		=	intval(preg_replace('/[^0-9]/', '', $prop['excerpt-height'] ) );
				$thumbnail_height	=	intval($prop['thumbnail-height'] );
				$thumbnail_width	=	intval($prop['thumbnail-width'] );
				$responsive_css = '';
				$fixed_content_height = intval($prop['content-height'] ?? 0);
				$thumbnail_position = intval($prop['thumbnail-position'] ?? 0);
				$resize_content_height = $fixed_content_height > 0 && in_array($thumbnail_position, array(1, 2, 3), true);
				if ($thumbnail_position === 3) $fixed_content_height += $thumbnail_height;
				foreach (array(array(600, 0.9, 0.9, 0.95), array(480, 0.7, 0.8, 0.8), array(320, 0.5, 0.7, 0.6)) as $resize) {
					list($breakpoint, $image_scale, $title_scale, $excerpt_scale) = $resize;
					$responsive_css .= '@media screen and ( max-width: '.$breakpoint.'px ) { ';
					$responsive_css .= '.lkc-title { font-size: '.intval($size_title * $title_scale).'px; line-height: '.intval($height_title * $title_scale).'px; } ';
					$responsive_css .= '.lkc-excerpt { font-size: '.intval($size_excerpt * $excerpt_scale).'px; } ';
					$responsive_css .= '.lkc-thumbnail { width: '.intval($thumbnail_width * $image_scale).'px /*IMPORTANT*/; } ';
					$responsive_css .= 'img.lkc-thumbnail-img { height: '.intval($thumbnail_height * $image_scale).'px /*IMPORTANT*/; width: '.intval($thumbnail_width * $image_scale).'px /*IMPORTANT*/; } ';
					if ($resize_content_height) {
						$responsive_css .= '.lkc-content { height: '.max(1, intval($fixed_content_height * $image_scale)).'px /*IMPORTANT*/; } ';
					}
					$responsive_css .= '}';
				}
				$file_text = str_replace('/*RESIZE*/', $responsive_css, $file_text );
			}

			// カード幅
			if	($prop['width']	===	null || $prop['width'] === '' ) {
				$width_unit	=	null;
				$file_text	=	str_replace('/*WIDTH*/',			'',										$file_text );
			} else {
				$width_value	=	intval($prop['width'] );
				$width_unit		=	isset($prop['width-unit'] ) && $prop['width-unit'] === '%' ? '%' : 'px';
				if	($width_unit	==	'%' ) {
					$file_text	=	str_replace('/*WIDTH*/',		'width: '.$width_value.$width_unit.';',			$file_text );
				} else {
					$file_text	=	str_replace('/*WIDTH*/',		'max-width: '.$width_value.$width_unit.';',		$file_text );
				}
			}

			// 記事情報エリアの高さ
			$content_height	=	$prop['content-height'];
			if	($content_height	==	'' ) {
			} else {
				$content_height	=	intval($content_height );
				if	($prop['thumbnail-position']	==	'3' ) {
					$content_height	=	$content_height + intval($thumbnail_height );
				}
				if	($content_height	>	0 ) {
					$content_height	.=	'px';
				}
				$file_text	=	str_replace('/*CONTENT-HEIGHT*/',	'height: '.$content_height.';',				$file_text );
			}

			// 抜粋エリアを内側に見せる
			// 記事情報エリアの余白
			if (isset($prop['content-inset'] ) && $prop['content-inset'] == '1' ) {
				$file_text	=	str_replace('/*CONTENT-PADDING*/',	'padding: 6px;', $file_text );
				$file_text	=	str_replace('/*CONTENT-INSET*/',	'box-shadow:  inset 4px 4px 4px rgba(255,255,255,1);', $file_text );
				$file_text	=	str_replace('/*CONTENT-BG-COLOR*/',	'background-color: rgba(255, 255, 255, 0.8 );', $file_text );
			}

			switch (!empty($prop['separator']) ? 0 : $prop['info-position'] ) {
			case 1:				// サイト情報を上に表示
				$file_text	=	str_replace('/*CONTENT-MARGIN*/',	'margin: 6px 0 0 0;', $file_text );
				break;
			case 2:				// サイト情報を下に表示
				$file_text	=	str_replace('/*CONTENT-MARGIN*/',	'margin: 0 0 8px 0;', $file_text );
				break;
			default:
				$file_text	=	str_replace('/*CONTENT-MARGIN*/',	'margin: 0;', $file_text );
				break;
			}

			// 抜粋の余白
			$file_text	=	str_replace('/*MARGIN-EXCERPT*/',		'margin: 0;', $file_text );

			// サイトアイコン
			$file_text	=	str_replace('/*SITEICON-HEIGHT*/',		'height: 16px;', $file_text );
			$file_text	=	str_replace('/*SITEICON-WIDTH*/',		'width: 16px;', $file_text );

			$file_text = str_replace('/*SEPARATOR-COLOR*/', 'color: '.$prop['info-color'].';', $file_text );

			// リンク種別ごとの設定
			$replace_part_style	=	function($prefix, $placeholder_prefix ) use (&$file_text, $prop ) {
				if	(!empty($prop[$prefix.'-transform-enabled'] ) ) {
					$value_transform_x		= isset($prop[$prefix.'-transform-x'] ) ? intval($prop[$prefix.'-transform-x'] ) : 0;
					$value_transform_y		= isset($prop[$prefix.'-transform-y'] ) ? intval($prop[$prefix.'-transform-y'] ) : 0;
					$value_transform_rotate	= isset($prop[$prefix.'-transform-rotate'] ) ? intval($prop[$prefix.'-transform-rotate'] ) : 0;
					$value_transform_scale	= isset($prop[$prefix.'-transform-scale'] ) ? intval($prop[$prefix.'-transform-scale'] ) : 100;
					if	($value_transform_x || $value_transform_y || $value_transform_rotate || $value_transform_scale != 100 ) {
						$file_text	=	str_replace('/*'.$placeholder_prefix.'-TRANSFORM*/',		'transform: translate('.$value_transform_x.'px, '.$value_transform_y.'px) rotate('.$value_transform_rotate.'deg) scale('.($value_transform_scale / 100).');', $file_text );
					}
				}

				if	(!empty($prop[$prefix.'-bg-enabled'] ) && !empty($prop[$prefix.'-bg-color'] ) ) {
					$file_text	=	str_replace('/*'.$placeholder_prefix.'-BG-COLOR*/',		'background-color: '.$prop[$prefix.'-bg-color'].';', $file_text );
				}

				if	(!empty($prop[$prefix.'-border-enabled'] ) ) {
					$value_style		=	isset($prop[$prefix.'-border-style'] ) ? $prop[$prefix.'-border-style'] : 'solid';
					$value_width		=	isset($prop[$prefix.'-border-width'] ) ? $prop[$prefix.'-border-width'] : '1px';
					$value_width_num	=	strval(intval(preg_replace('/[^0-9]/', '', $value_width ) ) );
					$value_color		=	isset($prop[$prefix.'-border-color'] ) ? $prop[$prefix.'-border-color'] : '';
					$value_radius		=	isset($prop[$prefix.'-border-radius'] ) ? intval($prop[$prefix.'-border-radius'] ) : 0;
					if	($value_style ) {
						$file_text	=	str_replace('/*'.$placeholder_prefix.'-BORDER*/',		'border: '.($value_color ? $value_color : '' ).' '.($value_style ? $value_style : '' ).' '.($value_width_num ? $value_width_num.'px' : '' ).' /*IMPORTANT*/;', $file_text );
					}
					if	($value_radius > 0 ) {
						$file_text	=	str_replace('/*'.$placeholder_prefix.'-RADIUS*/',		'border-radius: '.$value_radius.'px; -webkit-border-radius: '.$value_radius.'px; -moz-border-radius: '.$value_radius.'px;', $file_text );
					}
				}

				if	(!empty($prop[$prefix.'-shadow-enabled'] ) ) {
					$value_shadow_color		= !empty($prop[$prefix.'-shadow-color'] ) ? $prop[$prefix.'-shadow-color'] : 'rgba(0,0,0,0.3)';
					$value_shadow_x			= isset($prop[$prefix.'-shadow-x'] ) ? intval($prop[$prefix.'-shadow-x'] ) : 8;
					$value_shadow_y			= isset($prop[$prefix.'-shadow-y'] ) ? intval($prop[$prefix.'-shadow-y'] ) : 8;
					$value_shadow_blur		= isset($prop[$prefix.'-shadow-blur'] ) ? intval($prop[$prefix.'-shadow-blur'] ) : 8;
					$value_shadow_spread	= isset($prop[$prefix.'-shadow-spread'] ) ? intval($prop[$prefix.'-shadow-spread'] ) : 0;
					$value_shadow_inset		= isset($prop[$prefix.'-shadow-inset'] ) ? $prop[$prefix.'-shadow-inset'] : 0;
					$file_text	=	str_replace('/*'.$placeholder_prefix.'-SHADOW*/',			'box-shadow: '.($value_shadow_inset ? 'inset ' : '' ).$value_shadow_x.'px '.$value_shadow_y.'px '.$value_shadow_blur.'px '.$value_shadow_spread.'px '.$value_shadow_color.';', $file_text );
				}
			};
			foreach		(array('ex', 'in' )	as	$t ) {
				$T		=	strtoupper($t );

				$value_transform_enabled	= !empty($prop[$t.'-transform-enabled'] );
				if	($value_transform_enabled ) {
					$value_transform_x		= isset($prop[$t.'-transform-x'] ) ? intval($prop[$t.'-transform-x'] ) : 0;
					$value_transform_y		= isset($prop[$t.'-transform-y'] ) ? intval($prop[$t.'-transform-y'] ) : 0;
					$value_transform_rotate	= isset($prop[$t.'-transform-rotate'] ) ? intval($prop[$t.'-transform-rotate'] ) : 0;
					$value_transform_scale	= isset($prop[$t.'-transform-scale'] ) ? intval($prop[$t.'-transform-scale'] ) : 100;
					if	($value_transform_x || $value_transform_y || $value_transform_rotate || $value_transform_scale != 100 ) {
						$file_text	=	str_replace('/*'.$T.'-WRAP-TRANSFORM*/',		'transform: translate('.$value_transform_x.'px, '.$value_transform_y.'px) rotate('.$value_transform_rotate.'deg) scale('.($value_transform_scale / 100).');', $file_text );
					}
				}
				$value_opacity	= isset($prop[$t.'-opacity'] ) ? max(0, min(100, intval($prop[$t.'-opacity'] ) ) ) : 100;
				if	($value_transform_enabled && $value_opacity != 100 ) {
					$file_text	=	str_replace('/*'.$T.'-WRAP-OPACITY*/',		'opacity: '.($value_opacity / 100).';', $file_text );
				}
				$value_transition	= isset($prop[$t.'-transition'] ) ? floatval($prop[$t.'-transition'] ) : 0;
				if	($value_transition > 0 ) {
					$file_text	=	str_replace('/*'.$T.'-WRAP-TRANSITION*/',	'transition: all '.$value_transition.'s ease;', $file_text );
				}
				// 背景色
				$key				=	$t.'-bg-color';
				$value				=	$prop[$key];
				$pname				=	strtoupper($key );
				$value_bg_enabled	=	isset($prop[$t.'-bg-enabled'] ) ? $prop[$t.'-bg-enabled'] : 1;
				if		($value_bg_enabled && $value ) {
					$file_text		=	str_replace('/*'.$pname.'*/',	'background-color: '.$value.';',	$file_text );
				}

				// 背景画像
				$key				=	$t.'-bg-image';
				$value				=	$prop[$key];
				$pname				=	strtoupper($key );
				if		($value_bg_enabled && $value ) {
					if	(preg_match('/https?(:\/\/[-_.!~*\'()a-zA-Z0-9;\/?:\@&=+\$,%#]+)$/',	$value ) ) {
						$file_text	=	str_replace('/*'.$pname.'*/',	'background-image: url("'.esc_url($value ).'");',		$file_text );
					} else {
						$file_text	=	str_replace('/*'.$pname.'*/',	'background-image: '.esc_html($value ).';',				$file_text );
					}
				}

				// リンクカードの枠線
				$value_style		=	isset($prop[$t.'-border-style'] ) ? $prop[$t.'-border-style'] : $prop['border-style'];
				$value_width		=	isset($prop[$t.'-border-width'] ) ? $prop[$t.'-border-width'] : $prop['border-width'];
				$value_width_num	=	strval(intval(preg_replace('/[^0-9]/', '', $value_width ) ) );
				$value_radius		=	isset($prop[$t.'-border-radius'] ) ? intval($prop[$t.'-border-radius'] ) : 0;
				$value_border_enabled	=	isset($prop[$t.'-border-enabled'] ) ? $prop[$t.'-border-enabled'] : 1;
				if	($value_border_enabled && $value_style ) {
					$value_color	=	$prop[$t.'-border-color'];
					$border			=	'border: '.
										($value_color		?	$value_color		:	'' ).' '.
										($value_style		?	$value_style		:	'' ).' '.
										($value_width_num	?	$value_width_num.'px'	:	'' ).';';
					$file_text		=	str_replace('/*'.strtoupper($t ).'-BORDER*/',	$border, $file_text );
				}

				// 影
				$param				=	'';
				// '4px 4px 8px rgba(0,0,0,0.5)'
				// '8px 8px 8px rgba(0,0,0,0.5)'
				// '16px 16px 8px rgba(0,0,0,0.5)'	
				// '32px 32px 16px rgba(0,0,0,0.2)'
				// 'inset 8px 8px 8px rgba(0,0,0,0.5)'
				// 'inset 4px 4px 4px rgba(255,255,255,0.5), inset -4px -4px 4px rgba(0,0,0,0.5)'
				// 'inset 4px 4px 4px rgba(255,255,255,0.5), inset -4px -4px 4px rgba(0,0,0,0.5)'
				$value_shadow_enabled	=	$prop[$t.'-shadow-enabled'] ?? 0;
				if	($value_shadow_enabled ) {
					$value_shadow_color		=	!empty($prop[$t.'-shadow-color'] ) ? $prop[$t.'-shadow-color'] : 'rgba(0,0,0,0.3)';
					$value_shadow_x			=	isset($prop[$t.'-shadow-x'] ) ? intval($prop[$t.'-shadow-x'] ) : 8;
					$value_shadow_y			=	isset($prop[$t.'-shadow-y'] ) ? intval($prop[$t.'-shadow-y'] ) : 8;
					$value_shadow_blur		=	isset($prop[$t.'-shadow-blur'] ) ? intval($prop[$t.'-shadow-blur'] ) : 8;
					$value_shadow_spread	=	isset($prop[$t.'-shadow-spread'] ) ? intval($prop[$t.'-shadow-spread'] ) : 0;
					$value_shadow_inset		=	isset($prop[$t.'-shadow-inset'] ) ? $prop[$t.'-shadow-inset'] : 0;
					$param					=	($value_shadow_inset ? 'inset ' : '' ).
												$value_shadow_x.'px '.$value_shadow_y.'px '.$value_shadow_blur.'px '.$value_shadow_spread.'px '.$value_shadow_color;
				}
				if	($param ) {
					$file_text		=	str_replace('/*'.$T.'-SHADOW*/',		'box-shadow: '.$param.';',	$file_text );
				}

				// 角丸
				if		($value_radius > 0 ) {
					$file_text	=	str_replace('/*'.$T.'-RADIUS*/',			'border-radius: '.$value_radius.'px; -webkit-border-radius: '.$value_radius.'px; -moz-border-radius: '.$value_radius.'px;',		$file_text );
				} else {
					$file_text	=	str_replace('/*'.$T.'-RADIUS*/',			'',		$file_text );
				}

				$value_hover_transform_enabled	= !empty($prop[$t.'-hover-transform-enabled'] );
				if	($value_hover_transform_enabled ) {
					$value_hover_transform_x		= isset($prop[$t.'-hover-transform-x'] ) ? intval($prop[$t.'-hover-transform-x'] ) : 0;
					$value_hover_transform_y		= isset($prop[$t.'-hover-transform-y'] ) ? intval($prop[$t.'-hover-transform-y'] ) : 0;
					$value_hover_transform_rotate	= isset($prop[$t.'-hover-transform-rotate'] ) ? intval($prop[$t.'-hover-transform-rotate'] ) : 0;
					$value_hover_transform_scale	= isset($prop[$t.'-hover-transform-scale'] ) ? intval($prop[$t.'-hover-transform-scale'] ) : 100;
					if	($value_hover_transform_x || $value_hover_transform_y || $value_hover_transform_rotate || $value_hover_transform_scale != 100 ) {
						$file_text	=	str_replace('/*'.$T.'-HOVER-TRANSFORM*/', 'transform: translate('.$value_hover_transform_x.'px, '.$value_hover_transform_y.'px) rotate('.$value_hover_transform_rotate.'deg) scale('.($value_hover_transform_scale / 100).');', $file_text );
					}

					$value_hover_opacity	= isset($prop[$t.'-hover-opacity'] ) ? max(0, min(100, intval($prop[$t.'-hover-opacity'] ) ) ) : 100;
					if	($value_hover_opacity != 100 ) {
						$file_text	=	str_replace('/*'.$T.'-HOVER-OPACITY*/', 'opacity: '.($value_hover_opacity / 100).';', $file_text );
					}
				}

				$value_hover_bg_enabled	= isset($prop[$t.'-hover-bg-enabled'] ) ? $prop[$t.'-hover-bg-enabled'] : 0;
				if	($value_hover_bg_enabled ) {
					$value_hover_bg_color	= isset($prop[$t.'-hover-bg-color'] ) ? $prop[$t.'-hover-bg-color'] : '';
					if	($value_hover_bg_color ) {
						$file_text	=	str_replace('/*'.$T.'-HOVER-BG-COLOR*/', 'background-color: '.$value_hover_bg_color.';', $file_text );
					}
					$value_hover_image	= isset($prop[$t.'-hover-bg-image'] ) ? $prop[$t.'-hover-bg-image'] : '';
					if	($value_hover_image ) {
						if	(preg_match('/https?(:\/\/[-_.!~*\'()a-zA-Z0-9;\/?:\@&=+\$,%#]+)$/',	$value_hover_image ) ) {
							$file_text	=	str_replace('/*'.$T.'-HOVER-BG-IMAGE*/', 'background-image: url("'.esc_url($value_hover_image ).'");', $file_text );
						} else {
							$file_text	=	str_replace('/*'.$T.'-HOVER-BG-IMAGE*/', 'background-image: '.esc_html($value_hover_image ).';', $file_text );
						}
					}
				}
				$value_hover_border_enabled	= isset($prop[$t.'-hover-border-enabled'] ) ? $prop[$t.'-hover-border-enabled'] : 0;
				if	($value_hover_border_enabled ) {
					$value_hover_border_style	= isset($prop[$t.'-hover-border-style'] ) ? $prop[$t.'-hover-border-style'] : 'solid';
					$value_hover_border_width	= isset($prop[$t.'-hover-border-width'] ) ? $prop[$t.'-hover-border-width'] : '1px';
					$value_hover_border_width_num	= strval(intval(preg_replace('/[^0-9]/', '', $value_hover_border_width ) ) );
					$value_hover_border_color	= isset($prop[$t.'-hover-border-color'] ) ? $prop[$t.'-hover-border-color'] : '';
					if	($value_hover_border_style ) {
						$file_text	=	str_replace('/*'.$T.'-HOVER-BORDER*/', 'border: '.($value_hover_border_color ? $value_hover_border_color : '' ).' '.($value_hover_border_style ? $value_hover_border_style : '' ).' '.($value_hover_border_width_num ? $value_hover_border_width_num.'px' : '' ).';', $file_text );
					}
					$value_hover_border_radius	= isset($prop[$t.'-hover-border-radius'] ) ? intval($prop[$t.'-hover-border-radius'] ) : 4;
					if	($value_hover_border_radius > 0 ) {
						$file_text	=	str_replace('/*'.$T.'-HOVER-RADIUS*/', 'border-radius: '.$value_hover_border_radius.'px; -webkit-border-radius: '.$value_hover_border_radius.'px; -moz-border-radius: '.$value_hover_border_radius.'px;', $file_text );
					}
				}
				$value_hover_shadow_enabled	= isset($prop[$t.'-hover-shadow-enabled'] ) ? $prop[$t.'-hover-shadow-enabled'] : 0;
				if	($value_hover_shadow_enabled ) {
					$value_hover_shadow_color	= !empty($prop[$t.'-hover-shadow-color'] ) ? $prop[$t.'-hover-shadow-color'] : 'rgba(0,0,0,0.3)';
					$value_hover_shadow_x		= isset($prop[$t.'-hover-shadow-x'] ) ? intval($prop[$t.'-hover-shadow-x'] ) : 8;
					$value_hover_shadow_y		= isset($prop[$t.'-hover-shadow-y'] ) ? intval($prop[$t.'-hover-shadow-y'] ) : 8;
					$value_hover_shadow_blur	= isset($prop[$t.'-hover-shadow-blur'] ) ? intval($prop[$t.'-hover-shadow-blur'] ) : 8;
					$value_hover_shadow_spread	= isset($prop[$t.'-hover-shadow-spread'] ) ? intval($prop[$t.'-hover-shadow-spread'] ) : 0;
					$value_hover_shadow_inset	= isset($prop[$t.'-hover-shadow-inset'] ) ? $prop[$t.'-hover-shadow-inset'] : 0;
					$file_text	=	str_replace('/*'.$T.'-HOVER-SHADOW*/', 'box-shadow: '.($value_hover_shadow_inset ? 'inset ' : '' ).$value_hover_shadow_x.'px '.$value_hover_shadow_y.'px '.$value_hover_shadow_blur.'px '.$value_hover_shadow_spread.'px '.$value_hover_shadow_color.';', $file_text );
				}
				$value_hover_transition	= isset($prop[$t.'-hover-transition'] ) ? floatval($prop[$t.'-hover-transition'] ) : 0;
				if	($value_hover_transition > 0 ) {
					$file_text	=	str_replace('/*'.$T.'-HOVER-TRANSITION*/', 'transition: all '.$value_hover_transition.'s ease;', $file_text );
				}

				// ヘッダーの位置
				$pos					=	intval($prop['heading-height'] ) / 2 + ($value_border_enabled ? intval($value_width_num ) : 0 ) * 1;
				$file_text	=	str_replace('/*'.$T.'-HEADING*/',					'position: absolute; top: -'.$pos.'px; left: 20px; padding: 0 '.$pos.'px; ',		$file_text );



				// ヘッダーの枠線
				if	($value_border_enabled && $value_style ) {
					$param				=	'border: '
											.($prop[$t.'-border-color']  	?	$prop[$t.'-border-color'].' '	:	'' )
											.($value_style  				?	$value_style.' '					:	'' )
											.($value_width_num > 0			?	$value_width_num.'px '				:	'' ).' /*IMPORTANT*/;';
					$file_text			=	str_replace('/*'.$T.'-HEADING-BASE-BORDER*/',			$param,		$file_text );
				}

				// ヘッダーの角丸
				if	($value_radius > 0 ) {
					$file_text			=	str_replace('/*'.$T.'-HEADING-BASE-RADIUS*/',			'border-radius: '.$value_radius.'px;',			$file_text );
				}

				// ヘッダーの影
				if	($value_shadow_enabled ) {
					$file_text			=	str_replace('/*'.$T.'-HEADING-BASE-SHADOW*/',			'box-shadow: 8px 8px 8px rgba(0,0,0,0.3);',		$file_text );
				}

				// ヘッダーの背景色
				if	((isset($prop['heading-bg-color'] ) && $prop['heading-bg-color'] ) || $prop[$t.'-bg-color'] ) {
					$param				=	'background-color: '
											.((isset($prop['heading-bg-color'] ) && $prop['heading-bg-color'] )		?	$prop['heading-bg-color']	:	
											 ($prop[$t.'-bg-color']			?	$prop[$t.'-bg-color']			:	'' ) ).';';
					$file_text			=	str_replace('/*'.$T.'-HEADING-BASE-BG-COLOR*/',			$param,		$file_text );
				}

				// 続きを読むボタン
				$border					=	'border: none;';
				$position08				=	'position: absolute; bottom:  8px; right:  8px; padding: 0 12px; ';
				$file_text			=	str_replace('/*'.$T.'-MOREBTN*/',		$position08.$border,			$file_text );

				$replace_part_style($t.'-heading',	$T.'-HEADING' );
				if (empty($prop[$t.'-heading-bg-enabled'])) {
					$file_text = str_replace('/*'.$T.'-HEADING-BG-COLOR*/', 'background-color: transparent /*IMPORTANT*/;', $file_text);
				}
				if (empty($prop[$t.'-heading-border-enabled'])) {
					$file_text = str_replace('/*'.$T.'-HEADING-BORDER*/', 'border-color: transparent /*IMPORTANT*/;', $file_text);
				}
				$replace_part_style($t.'-more',		$T.'-MORE' );
				if (!in_array($prop['special-format'] ?? '', array('cmp', 'sqr'), true)) {
					$file_text = str_replace('/*'.$T.'-THUMBNAIL-BORDER*/', '', $file_text);
					$file_text .= '.lkc-'.$t.'ternal-wrap .lkc-thumbnail { /*'.$T.'-THUMBNAIL-BORDER*/ } .lkc-'.$t.'ternal-wrap .lkc-thumbnail-img { border: none !important; }';
				}
				$replace_part_style($t.'-thumbnail',	$T.'-THUMBNAIL' );
				if (($prop['special-format'] ?? '') !== 'cmp') {
					$thumbnail_radius = intval($prop[$t.'-thumbnail-border-radius'] ?? 0);
					$thumbnail_radius_css = '.lkc-'.$t.'ternal-wrap .lkc-thumbnail, .lkc-'.$t.'ternal-wrap .lkc-thumbnail-img { border-radius: '.$thumbnail_radius.'px; }';
					$file_text = str_replace('/*CSS-ADD*/', $thumbnail_radius_css.'/*CSS-ADD*/', $file_text );
				}
				if	(!empty($prop[$t.'-thumbnail-transform-enabled'] ) || !empty($prop[$t.'-thumbnail-shadow-enabled'] ) ) {
					$file_text	=	str_replace('/*'.$T.'-THUMBNAIL-OVERFLOW*/',	'overflow: visible;', $file_text );
				}
			}

			if (!in_array($prop['special-format'] ?? '', array('cmp', 'sqr'), true)) {
				$crop_width = ($prop['thumbnail-position'] ?? '') === '3' ? '100%' : max(0, intval($prop['thumbnail-width'])).'px';
				$crop_height = max(0, intval($prop['thumbnail-height'])).'px';
				$file_text .= '.lkc-external-wrap .lkc-thumbnail, .lkc-internal-wrap .lkc-thumbnail { width: '.$crop_width.' !important; height: '.$crop_height.' !important; max-width: 100%; overflow: hidden !important; box-sizing: border-box; } .lkc-external-wrap .lkc-thumbnail-img, .lkc-internal-wrap .lkc-thumbnail-img { display: block; width: 100% !important; height: 100% !important; box-sizing: border-box; object-fit: cover; }';
			}
			$file_text .= '.lkc-external-wrap > a[data-pz-full-card-link], .lkc-internal-wrap > a[data-pz-full-card-link] { display: flow-root; }';
			$font_family = self::FONT_FAMILIES[$prop['font-family'] ?? ''] ?? '';
			if (in_array($prop['font-family'] ?? '', array('', 'other'), true)) {
				$font_name = trim((string) ($prop['font-family-custom'] ?? ''));
				$font_name = preg_replace_callback('/[^a-zA-Z0-9 _.\x80-\xFF-]/', static function($match) { return '\\'.dechex(ord($match[0])).' '; }, $font_name);
				$font_family = $font_name !== '' ? '"'.$font_name.'"' : '';
			}

			if ($font_family !== '') {
				$file_text .= '.lkc-external-wrap, .lkc-internal-wrap, .lkc-external-wrap *, .lkc-internal-wrap * { font-family: '.$font_family.' !important; }';
			}
			$file_text .= "\n.linkcard, .lkc-content { display: flex; flex-direction: column; } .lkc-content-layout { display: flow-root; flex: 0 0 auto; min-width: 0; }";
			// 追加CSS
			if (isset($prop['css-add'] ) ) {
				$file_text	=	str_replace('/*CSS-ADD*/',			esc_html($prop['css-add'] ), $file_text );
			} else {
				$file_text	=	str_replace('/*CSS-ADD*/',			'', $file_text );
			}

			// クレジットリンクを表示する
			if (isset($prop['plugin-link'] ) && $prop['plugin-link'] == '1' ) {
				$file_text	=	str_replace('/*CREDIT*/',			'display: block;', $file_text );
			} else {
				$file_text	=	str_replace('/*CREDIT*/',			'display: none;', $file_text );
			}

			// 重要度
			if (isset($prop['flg-style-important'] ) ) {
				$file_text	=	str_replace('/*IMPORTANT*/',	'!important', $file_text );
			}

			// 文字セットと生成情報
			$charset		=	'@charset "'.$this->charset.'";';											// 文字セット
			$info_text		=	'/* '.self::PLUGIN_NAME.' ver.'.PZLKC_PLUGIN_VERSION.' CSS #'.$this->now.' */';	// プラグイン名とバージョン
			$info_text_comp	=	'/*'.self::PLUGIN_ACRONYM.PZLKC_PLUGIN_VERSION.'#'.$this->now.'*/';				// 圧縮版の生成情報

			// テンプレート内に残ったコメントを削除
			$file_text		=	preg_replace('/\s*\/\*[^*]*\*+([^\/][^*]*\*+)*\//', '', $file_text );		// コメントの削除
			$css_text		=	$charset.PHP_EOL.$info_text.PHP_EOL.PHP_EOL.$file_text;
			$css_text_comp	=	$charset.$this->pz_CompressCSS($file_text ).$info_text_comp;

			// CSSファイルを書き出す
			$result			=	file_put_contents(PZLKC_DIR_STYLE.$filename.'.css',		$css_text );
			$result_comp	=	file_put_contents(PZLKC_DIR_STYLE.$filename.'.min.css',	$css_text_comp );
			if ($result_comp === strlen($css_text_comp) && !empty($prop['flg-compress'])) $compressed_count++;

			if ($result || $result_comp ) {
				$result		=	1;
			} else {
				$result		=	2;
			}
		} else {
			$result			=	9;
		}
	}

function pz_linkcard_txt_color($prop,       $attr ) {
	return	($attr ? $prop.$attr.';' : '' );
}

<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

trait Pz_LinkCard_JavaScript {

	// Preserve literal contents and line breaks required by automatic semicolon insertion.
	private function pz_CompressJS($script) {
		if (!is_string($script) || $script === '' || strpos($script, "\xE2\x80\xA8") !== false || strpos($script, "\xE2\x80\xA9") !== false) return $script;
		$length = strlen($script);
		$index = 0;
		$read_literal = null;
		$scan_code = null;
		$read_literal = static function($quote) use (&$index, $length, $script, &$scan_code) {
			$start = $index++;
			while ($index < $length) {
				$char = $script[$index++];
				if ($char === '\\') {
					if ($index >= $length) throw new \RuntimeException('Incomplete JavaScript escape');
					if ($script[$index] === "\r" && ($script[$index + 1] ?? '') === "\n") $index++;
					$index++;
					continue;
				}
				if ($char === $quote) return substr($script, $start, $index - $start);
				if ($quote === '`' && $char === '$' && ($script[$index] ?? '') === '{') {
					$index++;
					$scan_code(true);
				} elseif ($quote !== '`' && ($char === "\r" || $char === "\n")) {
					throw new \RuntimeException('Unclosed JavaScript string');
				}
			}
			throw new \RuntimeException('Unclosed JavaScript literal');
		};
		$scan_code = static function($interpolation = false) use (&$index, $length, $script, &$read_literal, &$scan_code) {
			$output = '';
			$pending = '';
			$previous = '';
			$depth = 0;
			$parentheses = array();
			while ($index < $length) {
				$char = $script[$index];
				$next = $script[$index + 1] ?? '';
				if (strpos(" \t\r\n\f\v", $char) !== false) {
					$pending .= $char;
					$index++;
					continue;
				}
				if ($char === '/' && ($next === '/' || $next === '*')) {
					$start = $index;
					if ($next === '/') {
						$index += 2;
						while ($index < $length && $script[$index] !== "\r" && $script[$index] !== "\n") $index++;
						$pending .= ' ';
					} else {
						$end = strpos($script, '*/', $index + 2);
						if ($end === false) throw new \RuntimeException('Unclosed JavaScript comment');
						$comment = substr($script, $start, $end + 2 - $start);
						$index = $end + 2;
						// Keep license notices and legacy conditional comments verbatim.
						if (($comment[2] ?? '') === '!' || ($comment[2] ?? '') === '@') {
							$output .= $pending.$comment;
							$pending = '';
						} else {
							$pending .= strpbrk($comment, "\r\n") !== false ? "\n" : ' ';
						}
					}
					continue;
				}
				if ($pending !== '') {
					$last = substr($output, -1);
					$has_newline = strpbrk($pending, "\r\n") !== false;
					// Keep possible ASI boundaries and restricted productions (return, async, ++, etc.).
					$after_delimiter = in_array($previous, array(';', ',', '{', '(', '[', ':', '?', '=', '!', '~', '*', '/', '%', '&', '|', '^', '<', '>'), true);
					$before_delimiter = strpos(';,)}]', $char) !== false;
					$restricted = in_array($previous, array('return', 'throw', 'break', 'continue', 'yield', 'async'), true);
					if ($output !== '' && $has_newline && ($restricted || (!$after_delimiter && !$before_delimiter))) {
						$output .= "\n";
					} elseif ($output !== '') {
						// Do not merge identifiers, numeric literals, regex flags or separate operators.
						$word = '/[a-zA-Z0-9_$\x80-\xFF\\\\]/';
						$pair = $last.$char;
						$needs_space = (preg_match($word, $last) && preg_match($word, $char))
							|| ($last === '/' && preg_match($word, $char))
							|| ($last === '.' && ctype_digit($char)) || (ctype_digit($last) && $char === '.')
							|| in_array($pair, array('++', '--', '**', '&&', '||', '??', '?.', '==', '!=', '<=', '>=', '<<', '>>', '+=', '-=', '*=', '/=', '%=', '&=', '|=', '^=', '=>', '//', '/*', '<!'), true)
							|| ($char === '>' && substr($output, -2) === '--');
						if ($needs_space) $output .= ' ';
					}
					$pending = '';
				}
				if ($char === '"' || $char === "'" || $char === '`') {
					$output .= $read_literal($char);
					$previous = 'value';
					continue;
				}
				if ($char === '/') {
					if ($previous === '}') throw new \RuntimeException('Ambiguous JavaScript slash');
					$is_regex = $previous === '' || in_array($previous, array('control-close', 'return', 'throw', 'yield', 'case', 'else', 'do', 'typeof', 'delete', 'void', 'await', 'new', 'in', 'instanceof', 'of', 'extends'), true)
						|| (strlen($previous) === 1 && strpos('([{:;,=!?&|+-*%~^<>', $previous) !== false);
					if ($is_regex) {
						$start = $index++;
						$in_class = false;
						$closed = false;
						while ($index < $length) {
							$current = $script[$index++];
							if ($current === '\\') { $index++; continue; }
							if ($current === "\r" || $current === "\n") throw new \RuntimeException('Unclosed JavaScript regex');
							if ($current === '[') $in_class = true;
							elseif ($current === ']') $in_class = false;
							elseif ($current === '/' && !$in_class) { $closed = true; break; }
						}
						if (!$closed) throw new \RuntimeException('Unclosed JavaScript regex');
						while ($index < $length && preg_match('/[a-z]/i', $script[$index])) $index++;
						$output .= substr($script, $start, $index - $start);
						$previous = 'value';
						continue;
					}
				}
				if (preg_match('/[a-zA-Z0-9_$\x80-\xFF]/', $char)) {
					$start = $index++;
					while ($index < $length && preg_match('/[a-zA-Z0-9_$\x80-\xFF]/', $script[$index])) $index++;
					$previous = substr($script, $start, $index - $start);
					$output .= $previous;
					continue;
				}
				if (substr($script, $index, 4) === '<!--' || substr($script, $index, 3) === '-->') throw new \RuntimeException('Legacy JavaScript comment');
				$index++;
				$output .= $char;
				if ($char === '{') $depth++;
				if ($char === '}') {
					if ($interpolation && $depth === 0) return $output;
					$depth--;
				}
				if ($char === '(') $parentheses[] = in_array($previous, array('if', 'while', 'for', 'with', 'switch', 'catch'), true);
				if ($char === ')' && array_pop($parentheses)) {
					$previous = 'control-close';
				} else {
					$previous = $char;
				}
			}
			if ($interpolation) throw new \RuntimeException('Unclosed JavaScript interpolation');
			return $output;
		};
		try {
			return $scan_code();
		} catch (\Throwable $error) {
			// Unsupported or ambiguous syntax must keep its original behavior.
			return $script;
		}
	}

	private function pz_GetJavaScriptFiles() {
		$directory = $this->plugin_dir_path.'js/';
		if (!is_dir($directory)) return array();
		$files = array();
		$iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS));
		foreach ($iterator as $file) {
			if (!$file->isFile() || $file->isLink() || substr($file->getFilename(), -3) !== '.js' || substr($file->getFilename(), -7) === '.min.js') continue;
			$files[] = str_replace('\\', '/', substr($file->getPathname(), strlen($directory)));
		}
		sort($files, SORT_STRING);
		return $files;
	}

	public function filter_javascript_src($src, $handle) {
		if (empty($this->options['flg-compress-js']) || !is_string($src)) return $src;
		$script_path = wp_parse_url($src, PHP_URL_PATH);
		$base_path = wp_parse_url($this->plugin_dir_url.'js/', PHP_URL_PATH);
		if (!is_string($script_path) || !is_string($base_path) || strpos($script_path, $base_path) !== 0) return $src;
		$filename = substr($script_path, strlen($base_path));
		if (!in_array($filename, $this->pz_GetJavaScriptFiles(), true)) return $src;
		$original = $this->plugin_dir_path.'js/'.$filename;
		$minified = PZLKC_DIR_JS.substr($filename, 0, -3).'.min.js';
		if (!is_file($original) || !is_file($minified) || filemtime($minified) !== filemtime($original)) return $src;
		$minified_src = PZLKC_URL_JS.substr($filename, 0, -3).'.min.js';
		return add_query_arg('ver', PZLKC_PLUGIN_VERSION.'.'.filemtime($minified), $minified_src);
	}

	private function pz_SetJavaScript(&$compressed_count = null) {
		$compressed_count = 0;
		$directory = PZLKC_DIR_JS;
		if (!is_dir($directory) && !wp_mkdir_p($directory)) return false;
		$success = true;
		foreach ($this->pz_GetJavaScriptFiles() as $filename) {
			$original = $this->plugin_dir_path.'js/'.$filename;
			$compressed = $directory.substr($filename, 0, -3).'.min.js';
			$parent = dirname($compressed);
			if (!is_dir($parent) && !wp_mkdir_p($parent)) { $success = false; continue; }
			clearstatcache(true, $original);
			clearstatcache(true, $compressed);
			if (!is_file($original)) { $success = false; continue; }
			$timestamp = filemtime($original);
			if (is_file($compressed) && filemtime($compressed) === $timestamp) continue;
			$javascript = file_get_contents($original);
			if ($javascript === false) { $success = false; continue; }
			$javascript = $this->pz_CompressJS($javascript);
			// Publish only complete files; concurrent requests keep the old file until rename.
			$temporary = tempnam($parent, 'pzjs-');
			if ($temporary === false) { $success = false; continue; }
			$written = file_put_contents($temporary, $javascript, LOCK_EX);
			if ($written === strlen($javascript) && chmod($temporary, defined('FS_CHMOD_FILE') ? FS_CHMOD_FILE : 0644) && touch($temporary, $timestamp) && rename($temporary, $compressed)) {
				$compressed_count++;
				clearstatcache(true, $compressed);
			} else {
				$success = false;
				if (is_file($temporary)) wp_delete_file($temporary);
			}
		}
		return $success;
	}

}

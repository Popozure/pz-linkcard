<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
	check_admin_referer('pz_export_file_action' );

	global	$wpdb;

	$column_omit	=	array('id', 'url_key', 'scheme', 'domain', 'use_post_id1', 'use_post_id2', 'use_post_id3', 'use_post_id4', 'use_post_id5', 'use_post_id6', 'sns_pocket' );
	$result	=	$wpdb->get_results($wpdb->prepare('SELECT * FROM %i LIMIT 1', $this->db_card), ARRAY_A );
	if	(!$result ) {
		wp_die(esc_html__('No export data was found.', 'pz-linkcard' ) );
	}

	$column_all	=	array_keys($result[0] );
	$column_output	=	array_values(array_diff($column_all, $column_omit ) );
	$data_all	=	$wpdb->get_results($wpdb->prepare('SELECT * FROM %i', $this->db_card), ARRAY_A );

	$filename	=	'pz_linkcard_export_utf8_'.gmdate('Ymd_His').'.csv';
	$wp_filesystem	=	$this->pz_GetFilesystem();
	if	(!$wp_filesystem ) {
		wp_die(esc_html__('Could not initialize filesystem access for export.', 'pz-linkcard' ) );
	}

	header('Content-Type: text/csv; charset=UTF-8' );
	header('Content-Disposition: attachment; filename="'.sanitize_file_name($filename ).'"' );
	header('Cache-Control: no-cache, no-store, must-revalidate' );
	header('Pragma: no-cache' );

	$build_csv_line	=	function($row ) {
		$values	=	array();
		foreach	($row as $value ) {
			$value		=	(string) $value;
			if (preg_match('/^[\x00-\x20]*[=+\-@]/', $value ) ) {
				$value	=	"'".$value;
			}
			$values[]	=	'"'.str_replace('"', '""', $value ).'"';
		}
		return	implode(',', $values )."\r\n";
	};

	$csv_output	=	$build_csv_line($column_output );
	foreach	($data_all as $data ) {
		foreach	($column_omit as $column_name ) {
			unset($data[$column_name] );
		}
		foreach	($data as &$item ) {
			$item	=	str_replace(array("\r", "\n", "\t" ), ' ', ($item ?? '' ) );
		}
		unset($item );
		$csv_output	.=	$build_csv_line($data );
	}

	if	(!$wp_filesystem->put_contents('php://output', $csv_output ) ) {
		wp_die(esc_html__('Failed to write the export file.', 'pz-linkcard' ) );
	}

<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

global $wpdb;
// Convert legacy refresh reservations before selecting pending cards.
$refresh_keys = $wpdb->get_col($wpdb->prepare("SELECT option_name FROM %i WHERE option_name LIKE %s", $wpdb->options, $wpdb->esc_like('pz_lkc_refresh_').'%'));
foreach ((array) $refresh_keys as $refresh_key) {
	if (!preg_match('/^pz_lkc_refresh_([0-9]+)$/', $refresh_key, $refresh_match)) continue;
	if ($wpdb->update($this->db_card, array('regist_result' => null), array('id' => intval($refresh_match[1])), null, array('%d')) !== false) {
		delete_option($refresh_key);
	}
}
if ($refresh_keys) $this->request_cache = array();

$pending_rows = $wpdb->get_results($wpdb->prepare("SELECT id, url, url_key, domain
	FROM %i
	WHERE regist_result IS NULL OR regist_result = 0
	ORDER BY CASE
		WHEN domain IS NULL OR domain = '' OR LOWER(domain) = '(unknown)' THEN COALESCE(NULLIF(url, ''), url_key)
		ELSE domain
	END ASC, id ASC", $this->db_card));
$retry_at = null;
$limit = intval($this->options['get-period-num'] ?? 50);
if (!in_array($limit, array(0, 5, 10, 20, 50, 100), true)) $limit = 50;
$processed = 0;
$interval = intval($this->options['cron-site-interval'] ?? 30);
if (!in_array($interval, array(10, 30, 60, 180, 300, 600, 1800, 3600, 21600), true)) $interval = 30;
$get_start_key = static function($row) {
	$host = wp_parse_url((string) $row->url, PHP_URL_HOST);
	$site = strtolower(rtrim(trim(is_string($host) && $host !== '' ? $host : (string) ($row->domain ?? '')), '.'));
	return 'pz_lkc_get_start_'.md5($site !== '' ? $site : (string) $row->url);
};
$site_pending_counts = array();
foreach ((array) $pending_rows as $pending_row) {
	$start_key = $get_start_key($pending_row);
	$site_pending_counts[$start_key] = ($site_pending_counts[$start_key] ?? 0) + 1;
}
foreach ((array) $pending_rows as $pending_row ) {
	$domain = strtolower(trim((string) ($pending_row->domain ?? '' ) ) );
	if ($domain === '' || $domain === '(unknown)' ) {
		$url_host = wp_parse_url((string) ($pending_row->url ?? '' ), PHP_URL_HOST );
		$domain = is_string($url_host ) ? strtolower(rtrim($url_host, '.' ) ) : '';
	}
	$data = $this->pz_GetCache(array('id' => intval($pending_row->id ) ) );
	$start_key = $get_start_key($pending_row);
	if (!is_array($data ) || empty($data['url'] ) || !$this->pz_IsCardRetrievalPending($data) ) {
		$site_pending_counts[$start_key]--;
		continue;
	}
	$url_info = $this->pz_GetURLInfo($data['url']);
	$is_internal = !empty($url_info['is_internal']);
	$site_lock = null;
	if (!$is_internal) {
		if ($limit > 0 && $processed >= $limit) {
			$retry_at = $retry_at === null ? time() + 3 : min($retry_at, time() + 3);
			continue;
		}
		// Persist the first-item delay across cron retries, until this site's queue drains.
		add_option($start_key, time() + intdiv($interval, 2), '', false);
		$start_at = intval(get_option($start_key, 0));
		if ($start_at > time()) {
			$retry_at = $retry_at === null ? $start_at : min($retry_at, $start_at);
			continue;
		}
		$next_access = $this->pz_ClaimCronSiteAccess($data['url'], $domain, $site_lock);
		if ($next_access > 0) {
			$retry_at = $retry_at === null ? $next_access : min($retry_at, $next_access);
			continue;
		}
	}
	try {
		if ($is_internal) {
			$result = $this->pz_GetPost($data);
			$result = is_array($result) ? $this->pz_SetCache($result) : null;
		} else {
			$processed++;
			$result = $this->pz_RefreshExternalCard($data);
		}
		if (is_array($result) && !$this->pz_IsCardRetrievalPending($result)) {
			$site_pending_counts[$start_key]--;
		}
		else $retry_at = $retry_at === null ? time() + 60 : min($retry_at, time() + 60);
	} finally {
		$this->pz_ReleaseCronSiteAccess($site_lock);
	}
}

foreach ($site_pending_counts as $start_key => $remaining) {
	if ($remaining === 0) delete_option($start_key);
}

if ($retry_at !== null) {
	$this->pz_ScheduleCronRetry(self::CRON_GET, $retry_at);
}

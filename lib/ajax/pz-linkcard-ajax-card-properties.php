<?php
if (!defined('ABSPATH')) { exit; }
if (!current_user_can('manage_options')) {
    wp_send_json_error(__('You do not have permission to update LinkCard data.', 'pz-linkcard'), 403);
}
if (!check_ajax_referer('pz_lkc_refresh_card', 'nonce', false)) {
    wp_send_json_error(__('Invalid request.', 'pz-linkcard'), 403);
}
$card_id = isset($_POST['card_id']) && is_scalar($_POST['card_id']) ? absint(wp_unslash($_POST['card_id'])) : 0;
$data = $card_id ? $this->pz_GetCache(array('id' => $card_id)) : null;
if (!is_array($data) || empty($data['url'])) {
    wp_send_json_error(__('Not selected', 'pz-linkcard'), 404);
}
$title = (string) ($data['title'] ?? '');
$url_info = $this->Pz_GetURLInfo($data['url']);
if (!empty($url_info['is_internal']) && ($this->options['in-get-from'] ?? null) != 2) {
    $current_data = $this->pz_GetPost($data);
    if (is_array($current_data)) {
        $title = (string) ($current_data['title'] ?? '');
    }
}
$site_icon = !empty($data['favicon']) ? $this->pz_GetImage($data['favicon']) : '';
if (!$site_icon && !empty($url_info['is_internal'])) {
    $site_icon = get_site_icon_url(24);
}
$site_icon = $site_icon ?: $this->plugin_dir_url.'img/siteicon_dummy.png';
$target_option = $this->options[!empty($url_info['is_internal']) ? 'in-target' : 'ex-target'] ?? null;
$open_new_tab = $target_option == 1 || ($target_option == 2 && !wp_is_mobile());
$format = get_option('date_format').' '.get_option('time_format');
wp_send_json_success(array(
    'cardId' => $card_id,
    'title' => $title,
    'url' => (string) $data['url'],
    'urlTarget' => $open_new_tab ? '_blank' : '_self',
    'siteName' => (string) ($data['site_name'] ?? ''),
    'siteIcon' => esc_url_raw($site_icon),
    'domain' => (string) ($data['domain'] ?? ''),
    'registered' => !empty($data['regist_time']) ? wp_date($format, intval($data['regist_time'])) : '-',
    'updated' => !empty($data['update_time']) ? wp_date($format, intval($data['update_time'])) : '-',
));

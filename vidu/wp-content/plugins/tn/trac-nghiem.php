<?php
/**
 * Plugin Name: Trac Nghiem
 * Description: Plugin lam trac nghiem co tinh diem va luu ket qua
 * Version: 1.0
 * Author: Ban
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// tao menu
add_action('admin_menu', function() {
    add_menu_page('Trac nghiem', 'Trac nghiem', 'manage_options', 'tn-admin', 'tn_admin_page');
    add_submenu_page('tn-admin', 'Tao cau hoi', 'Tao cau hoi', 'manage_options', 'tn-admin', 'tn_admin_page');
    add_submenu_page('tn-admin', 'Ket qua', 'Ket qua', 'manage_options', 'tn-ketqua', 'tn_ketqua_page');
    add_submenu_page('tn-admin', 'Cai dat', 'Cai dat', 'manage_options', 'tn-setting', 'tn_setting_page');
});

// include cac file
include plugin_dir_path(__FILE__) . 'admin/admin-page.php';
include plugin_dir_path(__FILE__) . 'admin/ketqua-page.php';
include plugin_dir_path(__FILE__) . 'admin/setting-page.php';
include plugin_dir_path(__FILE__) . 'frontend/shortcode.php';

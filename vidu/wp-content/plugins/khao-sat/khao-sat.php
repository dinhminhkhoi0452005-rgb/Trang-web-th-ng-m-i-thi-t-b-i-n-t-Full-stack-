<?php
/*
Plugin Name: Khảo Sát Khách Hàng (Khao Sat)
Description: Plugin khảo sát (tạo khảo sát, tạo câu hỏi, hiển thị form & xem kết quả).
Version: 1.1
Author: DMK
*/
if ( ! defined( 'ABSPATH' ) ) exit;
global $ks_db_version;
$ks_db_version = '1.1';
// Kích hoạt: tạo bảng
register_activation_hook(__FILE__, 'ks_install');
function ks_install() {
    global $wpdb, $ks_db_version;
    $charset_collate = $wpdb->get_charset_collate();
    $t_khaosat = $wpdb->prefix . 'ks_khaosat';
    $t_cauhoi  = $wpdb->prefix . 'ks_cauhoi';
    $t_option  = $wpdb->prefix . 'ks_cauhoi_option';
    $t_traloi  = $wpdb->prefix . 'ks_traloi';

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    $sql = "
    CREATE TABLE $t_khaosat (
        id BIGINT NOT NULL AUTO_INCREMENT,
        tieu_de VARCHAR(255) NOT NULL,
        ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;

    CREATE TABLE $t_cauhoi (
        id BIGINT NOT NULL AUTO_INCREMENT,
        khaosat_id BIGINT NOT NULL,
        noi_dung TEXT NOT NULL,
        loai VARCHAR(20) NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;

    CREATE TABLE $t_option (
        id BIGINT NOT NULL AUTO_INCREMENT,
        cauhoi_id BIGINT NOT NULL,
        noi_dung VARCHAR(255) NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;

    CREATE TABLE $t_traloi (
        id BIGINT NOT NULL AUTO_INCREMENT,
        khaosat_id BIGINT NOT NULL,
        cauhoi_id BIGINT NOT NULL,
        tra_loi TEXT NOT NULL,
        ngay DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;
    ";

    // dbDelta expects single statements; we split and run
    foreach (explode(";", $sql) as $s) {
        $s = trim($s);
        if ($s) dbDelta($s . ";");
    }

    add_option('ks_db_version', $ks_db_version);
}

// Hủy kích hoạt: xóa bảng
register_deactivation_hook(__FILE__, 'ks_uninstall');
function ks_uninstall() {
    global $wpdb;
    $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}ks_traloi");
    $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}ks_cauhoi_option");
    $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}ks_cauhoi");
    $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}ks_khaosat");
    delete_option('ks_db_version');
}

// Admin menu
add_action('admin_menu', 'ks_admin_menu');
function ks_admin_menu() {
     add_menu_page(
        'Khảo sát', 
        'Khảo sát', 
        'manage_options', 
        'ks_main', 
        'ks_page_khaosat', 
        'dashicons-feedback', 
        26
    );
    add_submenu_page('ks_main', 'Thêm khảo sát', 'Thêm khảo sát', 'manage_options', 'ks_them_khaosat', 'ks_page_them_khaosat');
    add_submenu_page('ks_main', 'Thêm câu hỏi', 'Thêm câu hỏi', 'manage_options', 'ks_them_cauhoi', 'ks_page_them_cauhoi');
    add_submenu_page('ks_main', 'Kết quả', 'Kết quả', 'manage_options', 'ks_ketqua', 'ks_page_ketqua');
}

// Các callback trang admin (gọi file template)
function ks_page_khaosat()    { include plugin_dir_path(__FILE__) . 'templates/tao-khaosat.php'; }
function ks_page_them_khaosat(){ include plugin_dir_path(__FILE__) . 'templates/tao-khaosat.php'; }
function ks_page_them_cauhoi() { include plugin_dir_path(__FILE__) . 'templates/tao-cauhoi.php'; }
function ks_page_ketqua()      { include plugin_dir_path(__FILE__) . 'templates/ketqua.php'; }

// Shortcode hiển thị form khảo sát trên frontend
add_shortcode('khao_sat', 'ks_form_shortcode');
function ks_form_shortcode() {
    ob_start();
    include plugin_dir_path(__FILE__) . 'templates/form-khaosat.php';
    return ob_get_clean();
}

// Enqueue Chart.js trên trang admin kết quả
add_action('admin_enqueue_scripts', function($hook){
    if (strpos($hook, 'ks_ketqua') !== false || $hook === 'toplevel_page_ks_main') {
        wp_enqueue_script('chartjs', 'https://cdn.jsdelivr.net/npm/chart.js', [], null);
    }
});

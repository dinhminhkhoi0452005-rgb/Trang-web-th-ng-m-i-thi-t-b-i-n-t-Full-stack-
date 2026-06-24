<?php
/*
Plugin Name: Dark Mode & Background Switcher
Description: Chuyển đổi chế độ sáng/tối và đổi ảnh nền website.
Version: 1.0
Author: đmk
*/

if (!defined('ABSPATH')) exit;

// Enqueue script & style
add_action('wp_enqueue_scripts', 'dmb_enqueue_scripts');
function dmb_enqueue_scripts() {
    wp_enqueue_style('dmb-style', plugin_dir_url(__FILE__) . 'style.css');
    wp_enqueue_script('dmb-script', plugin_dir_url(__FILE__) . 'script.js', array('jquery'), null, true);

    // Truyền dữ liệu ảnh nền từ PHP sang JS
    $backgrounds = array(
        plugin_dir_url(__FILE__) . 'bg1.jpg',
        plugin_dir_url(__FILE__) . 'bg2.jpg'
    );
    wp_localize_script('dmb-script', 'dmbData', array(
        'backgrounds' => $backgrounds
    ));
}

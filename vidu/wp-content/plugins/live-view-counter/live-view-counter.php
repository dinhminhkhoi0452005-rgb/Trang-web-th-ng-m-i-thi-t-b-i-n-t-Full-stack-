<?php
/**
 * Plugin Name: Live View Counter for WooCommerce
 * Description: Hiển thị số người đang xem sản phẩm (giả lập realtime).
 * Version: 1.0
 * Author: ĐMK
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class Live_View_Counter {

    public function __construct() {
        // Tải CSS & JS
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);

        // Hiển thị trên trang sản phẩm
        add_action('woocommerce_single_product_summary', [$this, 'display_counter'], 25);
    }

    public function enqueue_assets() {
        wp_enqueue_style('live-view-style', plugin_dir_url(__FILE__) . 'assets/css/style.css');
        wp_enqueue_script('live-view-script', plugin_dir_url(__FILE__) . 'assets/js/view-counter.js', ['jquery'], false, true);
    }

    public function display_counter() {
        echo '<div id="live-view-counter" data-min="5" data-max="20">
                <span class="eye-icon">👁️</span>
                <span class="view-number"></span> người đang xem sản phẩm này
              </div>';
    }
}

new Live_View_Counter();

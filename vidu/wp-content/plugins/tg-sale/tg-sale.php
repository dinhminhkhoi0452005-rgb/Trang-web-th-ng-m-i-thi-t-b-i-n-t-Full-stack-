<?php
/*
Plugin Name: Sale Countdown WooCommerce
Description: Hiển thị thời gian khuyến mãi còn lại cho sản phẩm WooCommerce (sản phẩm đơn + biến thể), áp dụng trong chi tiết sản phẩm, danh sách sản phẩm và shortcode.
Version: 2.0
Author: ĐMK
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Bảo mật

/* =============================
   Hàm lấy ngày kết thúc sale (cả biến thể)
============================= */
function scwc_get_sale_end_date( $product ) {
    // Nếu là sản phẩm đơn giản hoặc biến thể
    if ( $product->is_type('simple') || $product->is_type('variation') ) {
        return get_post_meta( $product->get_id(), '_sale_price_dates_to', true );
    }

    // Nếu là sản phẩm cha (variable)
    if ( $product->is_type('variable') ) {
        $variations = $product->get_children();
        $closest_date = null;

        foreach ( $variations as $variation_id ) {
            $date_to = get_post_meta( $variation_id, '_sale_price_dates_to', true );
            if ( $date_to && ( ! $closest_date || $date_to < $closest_date ) ) {
                $closest_date = $date_to;
            }
        }
        return $closest_date;
    }

    return false;
}

/* =============================
   Countdown trong chi tiết sản phẩm
============================= */
add_action('woocommerce_single_product_summary', 'scwc_show_countdown_single', 25);

function scwc_show_countdown_single() {
    global $product;

    if ( ! $product->is_on_sale() ) return;

    $date_to = scwc_get_sale_end_date( $product );

    if ( $date_to ) {
        $end_date = date( 'Y/m/d H:i:s', $date_to );
        echo '<div class="scwc-countdown" data-time="' . esc_attr( $end_date ) . '"></div>';
    }
}

/* =============================
   Countdown trong danh sách sản phẩm
============================= */
add_action('woocommerce_after_shop_loop_item_title', 'scwc_show_countdown_loop', 15);

function scwc_show_countdown_loop() {
    global $product;

    if ( ! $product->is_on_sale() ) return;

    $date_to = scwc_get_sale_end_date( $product );

    if ( $date_to ) {
        $end_date = date( 'Y/m/d H:i:s', $date_to );
        echo '<div class="scwc-countdown" data-time="' . esc_attr( $end_date ) . '"></div>';
    }
}

/* =============================
   Shortcode: [sale_countdown id="123"]
============================= */
add_shortcode('sale_countdown', function($atts){
    $atts = shortcode_atts( array( 'id' => 0 ), $atts );
    $product = wc_get_product($atts['id']);

    if ( ! $product || ! $product->is_on_sale() ) return '';

    $date_to = scwc_get_sale_end_date( $product );
    if ( $date_to ) {
        $end_date = date( 'Y/m/d H:i:s', $date_to );
        return '<div class="scwc-countdown" data-time="' . esc_attr( $end_date ) . '"></div>';
    }
    return '';
});

/* =============================
   Script Countdown (chạy cho tất cả countdown)
============================= */
add_action('wp_footer', 'scwc_countdown_script');
function scwc_countdown_script() {
    ?>
    <style>
        .scwc-countdown {
            margin: 8px 0;
            padding: 6px 12px;
            background: linear-gradient(45deg, #e11d48, #f97316);
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            border-radius: 4px;
            display: inline-block;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
    </style>
    <script>
    document.addEventListener("DOMContentLoaded", function(){
        const countdowns = document.querySelectorAll(".scwc-countdown");

        countdowns.forEach(function(countdown){
            const endTime = new Date(countdown.getAttribute("data-time")).getTime();

            const timer = setInterval(function(){
                let now = new Date().getTime();
                let distance = endTime - now;

                if(distance < 0){
                    clearInterval(timer);
                    countdown.innerHTML = "⏰ Khuyến mãi đã kết thúc!";
                    return;
                }

                let days = Math.floor(distance / (1000 * 60 * 60 * 24));
                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);

                countdown.innerHTML = "⏰ Còn: " + days + " ngày " + hours + "h " + minutes + "m " + seconds + "s";
            }, 1000);
        });
    });
    </script>
    <?php
}

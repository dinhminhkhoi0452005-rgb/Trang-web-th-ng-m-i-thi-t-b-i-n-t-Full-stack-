<?php
/*
Plugin Name: nút mua ngay
Description: Làm nổi bật giá + thêm nút "Mua ngay" trên trang danh sách, dùng AJAX cho simple product và hiển thị cảnh báo cho sản phẩm biến thể.
Version: 1.5
Author: ĐMK
*/

if ( ! defined( 'ABSPATH' ) ) exit;

/* =========================
   CSS: giữ nguyên style cũ
========================= */
add_action( 'wp_head', function() {
    echo '<style>
        .price, .woocommerce-variation-price {
            background: linear-gradient(90deg, #ffe259, #ffa751);
            color: #000 !important;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 1.5em;
            font-weight: 700;
            display: inline-block;
            margin: 10px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .price ins, .woocommerce-variation-price ins { color: #d90429 !important; text-decoration: none; }
        .price del, .woocommerce-variation-price del { opacity: 0.6; font-size: 0.9em; }
        ul.products li.product .price { font-weight: 800 !important; }

        .buy-now-button {
            display: inline-block;
            background: #ff5722;
            color: #fff !important;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 600;
            text-transform: uppercase;
            margin-left: 6px;
            text-decoration: none;
        }
        .buy-now-button:hover { background: #e64a19; color: #fff !important; text-decoration: none; }
    </style>';
});

/* ===================================
   Thêm nút "Mua ngay" trong danh sách
=================================== */
add_action( 'woocommerce_after_shop_loop_item', function() {
    global $product;
    if ( ! $product ) return;

    $product_id = $product->get_id();

    // Nếu là sản phẩm đơn giản → AJAX
    if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
        $fallback = esc_url( add_query_arg( array( 'add-to-cart' => $product_id, 'buy_now' => 'true' ), home_url( $_SERVER['REQUEST_URI'] ) ) );
        echo '<a href="'. $fallback .'" class="buy-now-button" data-product_id="'. esc_attr( $product_id ) .'">Mua ngay</a>';
    }
    // Nếu là sản phẩm biến thể → dẫn sang trang chi tiết + thông báo
    elseif ( $product->is_type( 'variable' ) ) {
        $link = get_permalink( $product_id );
        echo '<a href="'. esc_url( $link ) .'" class="buy-now-button buy-now-variable" data-product_name="'. esc_attr( $product->get_name() ) .'">Mua ngay</a>';
    }
}, 20);

/* ===================================
   JS cho sản phẩm simple + variable
=================================== */
add_action( 'wp_enqueue_scripts', function() {
    if ( ! class_exists( 'WooCommerce' ) ) return;

    wp_register_script( 'beshop-buy-now', plugins_url( '/assets/buy-now.js', __FILE__ ), array( 'jquery' ), '1.1', true );
    wp_localize_script( 'beshop-buy-now', 'beshop_buy_now_params', array(
        'checkout_url' => wc_get_checkout_url(),
        'ajax_url'     => admin_url( 'admin-ajax.php' ),
        'variant_alert' => 'Vui lòng chọn biến thể trước khi mua hàng.'
    ));
    wp_enqueue_script( 'beshop-buy-now' );
});

/* ===================================
   Fallback nếu JS tắt (simple only)
=================================== */
add_action( 'template_redirect', function() {
    if ( isset( $_GET['buy_now'] ) && isset( $_GET['add-to-cart'] ) ) {
        wp_safe_redirect( wc_get_checkout_url() );
        exit;
    }
});

/* ===================================
   Tạo file JS nếu chưa có
=================================== */
register_activation_hook( __FILE__, function() {
    $dir = plugin_dir_path( __FILE__ ) . 'assets';
    if ( ! file_exists( $dir ) ) wp_mkdir_p( $dir );

    $js_file = $dir . '/buy-now.js';
    $content = <<<JS
jQuery(function($){
    // Nút Mua Ngay cho sản phẩm đơn giản
    $(document).on('click', '.buy-now-button:not(.buy-now-variable)', function(e){
        e.preventDefault();
        var btn = $(this);
        var product_id = btn.data('product_id');
        if (!product_id) return;
        var qty = 1;

        if (typeof wc_add_to_cart_params !== 'undefined' && wc_add_to_cart_params.wc_ajax_url) {
            var add_url = wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart');
            $.post(add_url, { product_id: product_id, quantity: qty }, function(){
                window.location = beshop_buy_now_params.checkout_url;
            }).fail(function(){
                window.location = btn.attr('href');
            });
        } else {
            $.post(beshop_buy_now_params.ajax_url, {
                action: 'woocommerce_add_to_cart',
                product_id: product_id,
                quantity: qty
            }, function(){
                window.location = beshop_buy_now_params.checkout_url;
            }).fail(function(){
                window.location = btn.attr('href');
            });
        }
    });

    // Nút Mua Ngay cho sản phẩm biến thể
    $(document).on('click', '.buy-now-variable', function(e){
        e.preventDefault();
        alert(beshop_buy_now_params.variant_alert);
        window.location = $(this).attr('href');
    });
});
JS;
    file_put_contents( $js_file, $content );
});

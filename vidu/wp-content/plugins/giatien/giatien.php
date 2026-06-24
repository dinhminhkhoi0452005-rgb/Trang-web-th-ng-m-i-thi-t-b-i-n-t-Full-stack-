<?php
/*
Plugin Name: Highlight Price Plugin
Description: Làm giá sản phẩm WooCommerce nổi bật hơn (không ẩn hay thay đổi vị trí gì cả).
Version: 1.2
Author: ĐMK
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// Thêm CSS làm nổi bật giá
add_action( 'wp_head', function() {
    echo '<style>
        /* Làm nổi bật toàn bộ vùng giá */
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

        /* Làm nổi bật giá khuyến mãi */
        .price ins, .woocommerce-variation-price ins {
            color: #d90429 !important;
            text-decoration: none;
        }

        /* Làm mờ giá gốc */
        .price del, .woocommerce-variation-price del {
            opacity: 0.6;
            font-size: 0.9em;
        }

        /* Tăng độ đậm cho giá ngoài trang danh sách sản phẩm */
        ul.products li.product .price,
        .woocommerce ul.products li.product .price {
            font-weight: 800 !important;
        }
    </style>';
});

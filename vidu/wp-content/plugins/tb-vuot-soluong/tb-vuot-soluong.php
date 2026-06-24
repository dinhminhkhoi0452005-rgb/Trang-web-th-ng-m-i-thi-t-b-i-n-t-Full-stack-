<?php
/**
 * Plugin Name: Thông báo đặt hàng vượt tồn kho (Admin notice + Email)
 * Description: Gửi email (nếu SMTP hoạt động) và hiển thị thông báo trong Dashboard khi có đơn hàng đặt vượt số lượng tồn kho. Tương thích XAMPP (hiển thị admin notice để test).
 * Version: 1.2
 * Author: ĐMK
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// -------------------------------
// 1) Kiểm tra đơn hàng sau khi tạo
// -------------------------------
add_action( 'woocommerce_thankyou', 'dmk_notify_overstock_check_order', 10, 1 );
function dmk_notify_overstock_check_order( $order_id ) {
    if ( ! $order_id ) return;
    if ( ! function_exists( 'wc_get_order' ) ) return; // WooCommerce chưa active

    $order = wc_get_order( $order_id );
    if ( ! $order ) return;

    $alerts = array();

    foreach ( $order->get_items() as $item ) {
        $product = $item->get_product();
        if ( ! $product ) continue;

        // Bỏ qua sản phẩm không quản lý kho
        if ( ! $product->managing_stock() ) continue;

        $ordered_qty = (int) $item->get_quantity();
        $stock_qty   = $product->get_stock_quantity();

        if ( is_numeric( $stock_qty ) && $ordered_qty > $stock_qty ) {
            $alerts[] = array(
                'product_id'   => $product->get_id(),
                'product_name' => $product->get_name(),
                'ordered'      => $ordered_qty,
                'stock'        => $stock_qty,
            );
        }
    }

    if ( empty( $alerts ) ) return;

    // Lưu thông tin vào order meta để hiển thị trong admin sau
    update_post_meta( $order_id, '_dmk_overstock_alerts', $alerts );
    update_post_meta( $order_id, '_dmk_overstock_notified', '1' );

    // Gửi email cho admin (trên XAMPP thường không gửi trừ khi cấu hình SMTP)
    $admin_email = get_option( 'admin_email' );
    $subject = '⚠️ Đơn hàng vượt tồn kho #' . $order_id;
    $message = "Đơn hàng: #{$order_id}\n";
    foreach ( $alerts as $a ) {
        $message .= "- {$a['product_name']} (ID:{$a['product_id']}) — đặt: {$a['ordered']} — tồn: {$a['stock']}\n";
    }
    $message .= "Xem quản trị: " . admin_url( 'post.php?post=' . $order_id . '&action=edit' ) . "\n";

    wp_mail( $admin_email, $subject, $message );
}

// -------------------------------------
// 2) Xử lý hành động 'đánh dấu đã xử lý'
// -------------------------------------
add_action( 'admin_init', 'dmk_overstock_admin_actions' );
function dmk_overstock_admin_actions() {
    if ( ! current_user_can( 'manage_woocommerce' ) && ! current_user_can( 'manage_options' ) ) return;

    // Đánh dấu 1 order đã xử lý
    if ( isset( $_GET['dmk_overstock_mark_seen'] ) && isset( $_GET['dmk_overstock_nonce'] ) ) {
        $order_id = intval( $_GET['dmk_overstock_mark_seen'] );
        if ( $order_id && wp_verify_nonce( $_GET['dmk_overstock_nonce'], 'dmk_overstock_mark_seen_action' ) ) {
            update_post_meta( $order_id, '_dmk_overstock_admin_seen', '1' );
            // redirect để xóa param
            wp_safe_redirect( remove_query_arg( array( 'dmk_overstock_mark_seen', 'dmk_overstock_nonce' ) ) );
            exit;
        }
    }

    // Đánh dấu tất cả order đã xử lý
    if ( isset( $_GET['dmk_overstock_mark_all_seen'] ) && isset( $_GET['dmk_overstock_nonce'] ) ) {
        if ( wp_verify_nonce( $_GET['dmk_overstock_nonce'], 'dmk_overstock_mark_all_seen_action' ) ) {
            if ( function_exists( 'wc_get_orders' ) ) {
                $orders = wc_get_orders( array( 'limit' => -1, 'meta_key' => '_dmk_overstock_notified', 'meta_value' => '1' ) );
                foreach ( $orders as $o ) {
                    $id = is_object( $o ) ? $o->get_id() : intval( $o );
                    update_post_meta( $id, '_dmk_overstock_admin_seen', '1' );
                }
            }
            wp_safe_redirect( remove_query_arg( array( 'dmk_overstock_mark_all_seen', 'dmk_overstock_nonce' ) ) );
            exit;
        }
    }
}

// -----------------------------------
// 3) Hiển thị admin notice cho orders
// -----------------------------------
add_action( 'admin_notices', 'dmk_overstock_admin_notices' );
function dmk_overstock_admin_notices() {
    if ( ! current_user_can( 'manage_woocommerce' ) && ! current_user_can( 'manage_options' ) ) return;
    if ( ! function_exists( 'wc_get_orders' ) ) return;

    $orders = wc_get_orders( array( 'limit' => -1, 'meta_key' => '_dmk_overstock_notified', 'meta_value' => '1' ) );
    $pending = array();

    foreach ( $orders as $o ) {
        $id = $o->get_id();
        $seen = get_post_meta( $id, '_dmk_overstock_admin_seen', true );
        if ( $seen === '1' ) continue;

        $alerts = get_post_meta( $id, '_dmk_overstock_alerts', true );
        if ( empty( $alerts ) ) continue;

        $pending[] = array( 'order_id' => $id, 'alerts' => $alerts );
    }

    if ( empty( $pending ) ) return;

    $nonce_all = wp_create_nonce( 'dmk_overstock_mark_all_seen_action' );
    $mark_all_url = add_query_arg( array( 'dmk_overstock_mark_all_seen' => 1, 'dmk_overstock_nonce' => $nonce_all ), admin_url() );

    echo '<div class="notice notice-error is-dismissible"><p><strong>Có ' . esc_html( count( $pending ) ) . ' đơn hàng đặt vượt tồn kho:</strong></p>';
    echo '<ul style="margin:0 0 8px 18px;">';

    foreach ( $pending as $p ) {
        $order_link = admin_url( 'post.php?post=' . $p['order_id'] . '&action=edit' );
        echo '<li style="margin-bottom:6px;">';
        echo '<a href="' . esc_url( $order_link ) . '"><strong>Đơn #' . esc_html( $p['order_id'] ) . '</strong></a> — ';

        $parts = array();
        foreach ( $p['alerts'] as $a ) {
            $parts[] = esc_html( $a['product_name'] ) . ' (đặt: ' . intval( $a['ordered'] ) . ', tồn: ' . intval( $a['stock'] ) . ')';
        }
        echo implode( ', ', $parts );

        $nonce = wp_create_nonce( 'dmk_overstock_mark_seen_action' );
        $mark_url = add_query_arg( array( 'dmk_overstock_mark_seen' => $p['order_id'], 'dmk_overstock_nonce' => $nonce ), admin_url() );
        echo ' — <a href="' . esc_url( $mark_url ) . '">Đánh dấu đã xử lý</a>';
        echo '</li>';
    }

    echo '</ul><p><a href="' . esc_url( $mark_all_url ) . '" class="button">Đánh dấu tất cả đã xử lý</a></p></div>';
}

// -----------------------------
// 4) Gợi ý debug nếu không thấy
// -----------------------------
// Nếu bạn không thấy admin notice:
// - Kiểm tra plugin đã active chưa (Plugins > Installed Plugins).
// - Kiểm tra WooCommerce đã active chưa.
// - Kiểm tra sản phẩm phải bật "Manage stock?" và có stock số (ví dụ 2), và Allow backorders = "Allow, but notify customer" nếu muốn khách có thể đặt vượt.
// - Tạo 1 order thử với số lượng lớn hơn tồn kho.
// - Trên XAMPP, wp_mail() thường không gửi mail (dùng WP Mail SMTP hoặc MailHog để kiểm tra). Nhưng admin notice sẽ luôn hiển thị khi order được đánh dấu.

// Hết plugin

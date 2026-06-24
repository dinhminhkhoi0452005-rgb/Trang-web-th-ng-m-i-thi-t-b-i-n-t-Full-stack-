<?php
/**
 * Plugin Name: Đếm lượt xem bài viết
 * Description: Plugin đếm và hiển thị lượt xem bài viết, thống kê theo category.
 * Version: 1.3
 * Author: đmk
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// -----------------------
// Hàm đếm lượt xem
// -----------------------
function pvc_count_post_views($post_id) {
    if (!is_single()) return;

    if (empty($post_id)) {
        global $post;
        $post_id = $post->ID;
    }

    $views = get_post_meta($post_id, 'pvc_views', true);
    $views = $views ? (int)$views + 1 : 1;
    update_post_meta($post_id, 'pvc_views', $views);
}
add_action('wp_head', function() {
    if (is_single()) {
        pvc_count_post_views(get_the_ID());
    }
});

// -----------------------
// Hiển thị lượt xem ngoài frontend
// -----------------------
function pvc_show_post_views($content) {
    global $post;

    if (!isset($post->ID)) return $content;

    $views = get_post_meta($post->ID, 'pvc_views', true);
    $views = $views ? $views : 0;

    if (is_single()) {
        $content .= '<p><strong>Lượt xem: </strong>' . $views . '</p>';
    } elseif (is_home() || is_archive() || is_search()) {
        $content .= '<br><em>Lượt xem: ' . $views . '</em>';
    }

    return $content;
}
add_filter('the_content', 'pvc_show_post_views');
add_filter('the_excerpt', 'pvc_show_post_views');

// -----------------------
// Lấy tổng lượt xem theo Category
// -----------------------
function pvc_get_views_by_category($cat_id) {
    global $wpdb;

    $views = $wpdb->get_var($wpdb->prepare("
        SELECT SUM(CAST(pm.meta_value AS UNSIGNED)) 
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->term_relationships} tr ON (p.ID = tr.object_id)
        INNER JOIN {$wpdb->term_taxonomy} tt ON (tr.term_taxonomy_id = tt.term_taxonomy_id)
        LEFT JOIN {$wpdb->postmeta} pm ON (p.ID = pm.post_id AND pm.meta_key = 'pvc_views')
        WHERE p.post_type = 'post'
        AND p.post_status = 'publish'
        AND tt.taxonomy = 'category'
        AND tt.term_id = %d
    ", $cat_id));

    return $views ? (int)$views : 0;
}

// -----------------------
// Lấy danh sách bài viết theo Category
// -----------------------
function pvc_get_posts_by_category($cat_id) {
    global $wpdb;

    return $wpdb->get_results($wpdb->prepare("
        SELECT p.ID, p.post_title, COALESCE(pm.meta_value, 0) AS views
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->term_relationships} tr ON (p.ID = tr.object_id)
        INNER JOIN {$wpdb->term_taxonomy} tt ON (tr.term_taxonomy_id = tt.term_taxonomy_id)
        LEFT JOIN {$wpdb->postmeta} pm ON (p.ID = pm.post_id AND pm.meta_key = 'pvc_views')
        WHERE p.post_type = 'post'
        AND p.post_status = 'publish'
        AND tt.taxonomy = 'category'
        AND tt.term_id = %d
        ORDER BY CAST(views AS UNSIGNED) DESC
    ", $cat_id));
}

// -----------------------
// Trang thống kê trong Admin
// -----------------------
function pvc_add_admin_menu() {
    add_menu_page(
        'Thống kê lượt xem',
        'Lượt xem bài viết',
        'manage_options',
        'pvc-stats',
        'pvc_stats_page',
        'dashicons-visibility',
        20
    );
}
add_action('admin_menu', 'pvc_add_admin_menu');

// -----------------------
// Nội dung trang thống kê
// -----------------------
function pvc_stats_page() {
    // Lấy ID category theo slug hoặc tên
    $cat1_id = get_cat_ID('Sản phẩm mới'); 
    $cat2_id = get_cat_ID('Thú vị công nghệ'); 

    $cat1_name = get_cat_name($cat1_id);
    $cat2_name = get_cat_name($cat2_id);

    $cat1_posts = pvc_get_posts_by_category($cat1_id);
    $cat2_posts = pvc_get_posts_by_category($cat2_id);

    $cat1_views = pvc_get_views_by_category($cat1_id);
    $cat2_views = pvc_get_views_by_category($cat2_id);

    echo '<div class="wrap"><h1>Thống kê lượt xem theo Category</h1>';

    // ----- Bảng 1 -----
    echo '<h2>' . esc_html($cat1_name) .' (Tổng: ' . number_format($cat1_views) . ' lượt xem) </h2>';
    echo '<table class="widefat fixed striped"><thead><tr><th>Bài viết</th><th>Lượt xem</th></tr></thead><tbody>';
    foreach ($cat1_posts as $p) {
        echo '<tr><td><a href="' . get_edit_post_link($p->ID) . '">' . esc_html($p->post_title) . '</a></td>';
        echo '<td>' . number_format($p->views) . '</td></tr>';
    }
    echo '</tbody></table>';

    // ----- Bảng 2 -----
    echo '<h2>' . esc_html($cat2_name) . ' (Tổng: ' . number_format($cat2_views) . ' lượt xem) </h2>';
    echo '<table class="widefat fixed striped"><thead><tr><th>Bài viết</th><th>Lượt xem</th></tr></thead><tbody>';
    foreach ($cat2_posts as $p) {
        echo '<tr><td><a href="' . get_edit_post_link($p->ID) . '">' . esc_html($p->post_title) . '</a></td>';
        echo '<td>' . number_format($p->views) . '</td></tr>';
    }
    echo '</tbody></table>';


    echo '</div>';
}


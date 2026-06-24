<?php
/**
 * Plugin Name: Đánh giá ảo
 * Description: Tạo đánh giá ảo cho sản phẩm WooCommerce. Có thể chọn danh mục, sản phẩm, nội dung, số sao (hỗ trợ 0.5). Đánh giá được lưu dưới dạng comment với meta is_demo=1.
 * Version: 1.3
 * Author: ĐMK
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class DanhGiaAo {
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_post_tao_danh_gia', array( $this, 'handle_create_review' ) );
        add_action( 'admin_post_xoa_danh_gia', array( $this, 'handle_delete_review' ) );
        add_action( 'wp_ajax_load_products_by_cat', array( $this, 'ajax_load_products_by_cat' ) );
    }

    public function add_admin_menu() {
        add_menu_page(
            'Đánh giá ảo',
            'Đánh giá ảo',
            'manage_options',
            'danh-gia-ao',
            array( $this, 'admin_page' ),
            'dashicons-star-filled',
            80
        );
    }

    public function admin_page() {
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Không có quyền truy cập.' );

        $terms = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
        ) );
        ?>
        <div class="wrap">
            <h1>Đánh giá ảo</h1>

            <h2>Thêm đánh giá</h2>
            <form method="post" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
                <?php wp_nonce_field( 'tao_danh_gia', 'dg_nonce' ); ?>
                <input type="hidden" name="action" value="tao_danh_gia">

                <table class="form-table" style="max-width:800px;">
                    <tr>
                        <th><label for="dg_author">Tên khách hàng</label></th>
                        <td><input id="dg_author" name="dg_author" type="text" required class="regular-text"></td>
                    </tr>
                    <tr>
                        <th><label for="dg_category">Chọn danh mục</label></th>
                        <td>
                            <select id="dg_category" name="dg_category" style="min-width:320px;">
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ( $terms as $t ) : ?>
                                    <option value="<?php echo esc_attr( $t->term_id ); ?>">
                                        <?php echo esc_html( $t->name ); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="dg_product">Chọn sản phẩm</label></th>
                        <td id="dg_products_wrap">
                            <select id="dg_product" name="dg_product" required style="min-width:320px;">
                                <option value="">-- Vui lòng chọn danh mục trước --</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="dg_rating">Số sao</label></th>
                        <td>
                            <select id="dg_rating" name="dg_rating" required>
                                <?php
                                for ( $i = 1.0; $i <= 5.0; $i += 0.5 ) {
                                    $val = number_format( $i, 1 );
                                    echo '<option value="'. esc_attr($val) .'">'. esc_html($val) .' sao</option>';
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="dg_content">Nội dung đánh giá</label></th>
                        <td>
                            <textarea id="dg_content" name="dg_content" rows="6" class="large-text" placeholder="Nhập nội dung đánh giá..."></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th></th>
                        <td><button class="button button-primary" type="submit">Tạo đánh giá</button></td>
                    </tr>
                </table>
            </form>
        </div>

        <script>
        jQuery(document).ready(function($){
            $('#dg_category').on('change', function(){
                var cat_id = $(this).val();
                if(cat_id){
                    $.post(ajaxurl, {
                        action: 'load_products_by_cat',
                        cat_id: cat_id,
                        _ajax_nonce: '<?php echo wp_create_nonce("load_products_by_cat"); ?>'
                    }, function(response){
                        $('#dg_products_wrap').html(response);
                    });
                } else {
                    $('#dg_products_wrap').html('<select id="dg_product" name="dg_product" style="min-width:320px;"><option value="">-- Vui lòng chọn danh mục trước --</option></select>');
                }
            });
        });
        </script>
        <?php
    }

    public function ajax_load_products_by_cat() {
        check_ajax_referer('load_products_by_cat');

        $cat_id = intval($_POST['cat_id']);
        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'term_id',
                    'terms'    => $cat_id,
                )
            )
        );
        $products = get_posts($args);

        echo '<select id="dg_product" name="dg_product" required style="min-width:320px;">';
        echo '<option value="">-- Chọn sản phẩm --</option>';
        foreach($products as $p){
            echo '<option value="'. esc_attr($p->ID) .'">'. esc_html($p->post_title) .'</option>';
        }
        echo '</select>';

        wp_die();
    }

    public function handle_create_review() {
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Không có quyền.' );
        if ( ! isset( $_POST['dg_nonce'] ) || ! wp_verify_nonce( $_POST['dg_nonce'], 'tao_danh_gia' ) ) wp_die( 'Nonce không hợp lệ.' );

        $author  = sanitize_text_field($_POST['dg_author']);
        $post_id = intval($_POST['dg_product']);
        $rating  = sanitize_text_field($_POST['dg_rating']);
        $content = sanitize_textarea_field($_POST['dg_content']);

        if ( empty( $author ) || empty( $post_id ) ) {
            wp_redirect( add_query_arg( 'dg_msg', 'missing', admin_url('admin.php?page=danh-gia-ao') ) );
            exit;
        }

        $commentdata = array(
            'comment_post_ID'      => $post_id,
            'comment_author'       => $author,
            'comment_author_email' => 'demo'.rand(1000,9999).'@gmail.com',
            'comment_content'      => $content,
            'comment_type'         => 'review',
            'comment_approved'     => 1,
            'user_id'              => 0,
        );

        $comment_id = wp_insert_comment( $commentdata );

        if ( $comment_id ) {
            add_comment_meta( $comment_id, 'rating', $rating );
            add_comment_meta( $comment_id, 'is_demo', '1' );
        }

        wp_redirect( admin_url('admin.php?page=danh-gia-ao') );
        exit;
    }

    public function handle_delete_review() {
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Không có quyền.' );
        if ( ! isset( $_POST['dg_nonce_del'] ) || ! wp_verify_nonce( $_POST['dg_nonce_del'], 'xoa_danh_gia' ) ) wp_die( 'Nonce không hợp lệ.' );

        $comment_id = intval($_POST['comment_id']);
        if ( $comment_id ) {
            $is_demo = get_comment_meta( $comment_id, 'is_demo', true );
            if ( $is_demo == '1' ) {
                wp_delete_comment( $comment_id, true );
            }
        }

        wp_redirect( admin_url('admin.php?page=danh-gia-ao') );
        exit;
    }
}

new DanhGiaAo();

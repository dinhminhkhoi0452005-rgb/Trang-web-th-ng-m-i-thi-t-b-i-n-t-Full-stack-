<?php
/**
 * Plugin Name: Plugin khachhang
 * Description: create table khách hàng và lưu vào csdl
 * Version: 1.0
 * Author: đmk
 */

function tao_bang()
{
    global $wpdb;
    $tenbang = $wpdb->prefix . 'khachhang';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE  $tenbang(
        MaKH BIGINT NOT NULL AUTO_INCREMENT,
        Hoten varchar(100) Not Null,
        Email varchar(100) Not null,
        Primary key (MaKH)
    )$charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'tao_bang');

function xoa_bang()
{
    global $wpdb;
    $ten_bang = $wpdb->prefix . 'khachhang';
    $wpdb->query("DROP TABLE IF EXISTS $ten_bang");
}
//register_deactivation_hook(__FILE__, 'xoa_bang');
register_uninstall_hook(__FILE__, 'xoa_bang');


add_action('admin_menu', 'khachhang_add_menu');
function khachhang_add_menu()
{
    add_menu_page(
        'Quản lý Khách Hàng',
        'Khách Hàng',
        'manage_options',
        'khachhang-plugin',
        'khachhang_form_page'
    );
}
function khachhang_form_page()
{
?>
    <div class="wrap">
        <h1>Đăng ký thành viên KH</h1>
        <form action="" method="post">
            <label for="hoten">Nhập vào họ tên: </label> <br>
            <input type="text" name="hoten" id="hoten">
            <br><br>
            <label for="email">Email: </label>
            <input type="email" name="email" id="email">
            <br>
            <input type="submit" name="submit_button" value="lưu">
        </form>
    </div>
 <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset(
        $_POST['hoten'],
        $_POST['email']
    )) {
        global $wpdb;
        $ten_bang = $wpdb->prefix . "khachhang";
        $ten = sanitize_text_field($_POST['hoten']);
        $email = sanitize_text_field($_POST['email']);
        $wpdb->insert(
            $ten_bang,
            [
                'hoten' => $ten,
                'email' => $email
            ]
        );
        echo '<div class="updated"><p>Khách hàng đã thêm thành công!<p/></div>';
    }
}
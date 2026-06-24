<?php
/**
 * Plugin Name: kiểm tra câu 2
 * Description: tạo menu laptop và các chức năng nhập
 * Version: 1.0
 * Author: Đinh Minh Khôi
 */

function tao_bang_laptop()
{
    global $wpdb;
    $tenbang = $wpdb->prefix . 'laptop';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE  $tenbang(
        MaSP BIGINT NOT NULL AUTO_INCREMENT,
        NH varchar(100)   NOT NULL,
        Gia Number (50) NOT NULL,
        TinhTrang Not Null,
        
        Primary key (MaSP)
    )$charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'tao_bang_laptop');

function xoa_bang()
{
    global $wpdb;
    $ten_bang = $wpdb->prefix . 'laptop';
    $wpdb->query("DROP TABLE IF EXISTS $ten_bang");
}
register_deactivation_hook(__FILE__, 'xoa_bang');


add_action('admin_menu', 'laptop_menu');
function laptop_menu()
{
    add_menu_page(
        'Quản lý laptop',
        'Laptop',
        'manage_options',
        'laptop-plugin',
        'tt_laptop'
    );
}
function tt_laptop()
{
?>
    <div class="wrap">
        <h1>Thông tin LAPTOP</h1>
        <form action="" method="post">
            <label >NHÃN HIỆU </label> <br>
            <select name="nhanhieu" >
                <option >Intel</option>
                <option >Sony</option>
                <option >Apple</option>
                <option >Asus</option>
            </select><br><br>
            
            <label >Giá bán </label><br>
            <input type="number" name="gia">
            <br>
             <label >Tình trạng </label><br>
            <select name="tinhtrang" >
                <option >Còn hàng</option>
                <option >Hết hàng</option>
            </select><br><br>
            <label >Khuyến mãi</label><br>
            



           

            <input type="submit" name="submit_button" value="lưu">
        </form>
    </div>
 <?php
    
}
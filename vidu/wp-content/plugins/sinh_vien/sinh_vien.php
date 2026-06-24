<?php
/*
 * Plugin Name: Sinh viên
 * Description: Plugin tạo menu "Thông tin" với form Họ tên & Email; khi gửi hiện lời cảm ơn.
 * Version: 1.0
 * Author: đmk
 */

if (!defined('ABSPATH')) { exit; }

add_action('admin_menu', 'sv_add_menu');
function sv_add_menu() {
    add_menu_page(
        'Thông tin sinh viên',    // Tiêu đề trang
        'Thông tin',              // Tên menu trong admin
        'manage_options',         // Quyền admin
        'sinh-vien-thong-tin',    // slug
        'pk_hien_thi_noi_dung_trang', // Hàm hiển thị
        'dashicons-id',           // Icon
        80
    );


    add_submenu_page( 
        'sinh-vien-thong-tin',    // slug
        'Thông tin sinh viên',    // Tiêu đề trang con
        'Trang con',              // Tên menu trong admin
        'manage_options',         // Quyền admin
        'trangphuphu',            //slugmenuphu
        'trangphu', // Hàm hiển thị
        
    );
}


function pk_hien_thi_noi_dung_trang() {
  
    if (isset($_POST['submit_button'])) {
        $name  = sanitize_text_field($_POST['your_name']);
        $email = sanitize_email($_POST['your_email']);

        if (!empty($name) && !empty($email)) {
            echo "<div class='updated'><p><strong>Cám ơn bạn, $name đã gửi thông tin!</strong></p></div>";
        } else {
            echo "<div class='error'><p>Vui lòng nhập đủ Họ tên và Email.</p></div>";
        }
    }
?>
    <div class="wrap"> 
        <h1>Nhập Thông tin của bạn</h1> 
        <form method="post"> 
            <label for="your_name">Nhập họ tên của bạn:</label><br> 
            <input type="text" name="your_name" id="your_name" value=""> 
            <br><br>
            <label for="your_email">Nhập email của bạn:</label><br> 
            <input type="email" name="your_email" id="your_email" value=""> 
            <br><br> 
            <input type="submit" name="submit_button" value="Gửi" class="button button-primary"> 
        </form> 
    </div> 
<?php
}


function trangphu(){
?>
   <H1>đây là trang phụ</H1>
<?php
 
}
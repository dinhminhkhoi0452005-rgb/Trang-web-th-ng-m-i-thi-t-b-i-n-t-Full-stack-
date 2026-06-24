<?php 
/*
* Plugin Name: Plugin Có Menu Cài Đặt 
* Description: Ví dụ tạo menu admin và trang cài đặt. 
* Version: 1.0 
* Author: đmk
*/ 
// B1: Gắn vào action admin_menu 

if(!defined('ABSPATH'))
{
    exit;
}

add_action('admin_menu', 'pk_add_menu_plugin'); 
function pk_add_menu_plugin() { 
add_menu_page( 
'Cài đặt Plugin',       // Tiêu đề trang 
'Cài đặt Plugin',       // Tên menu 
'manage_options',       // Quyền truy cập (chỉ admin) 
'plugin-cai-dat',       // slug (dùng để xác định trang) 
'pk_hien_thi_noi_dung_trang', // Hàm hiển thị nội dung 
'dashicons-admin-generic', // Icon 
80                      
); 
} 
// Vị trí trong menu admin
function pk_hien_thi_noi_dung_trang() { 
?> 
<div class="wrap"> 
6 
<h1>Cài đặt Plugin của bạn</h1> 
<form method="post"> 
<label for="your_text">Nhập nội dung bạn muốn lưu:</label><br> 
<input type="text" name="your_text" id="your_text" value=""> 
<br><br> 
<input type="submit" name="submit_button" value="Lưu"> 
</form> 
</div> 
<?php 

// B3: Xử lý khi nhấn Lưu 
if (isset($_POST['submit_button'])) { 
$text = sanitize_text_field($_POST['your_text']); 
echo "<div class='updated'><p>Bạn vừa nhập: 
<strong>$text</strong></p></div>"; 
} 
} 



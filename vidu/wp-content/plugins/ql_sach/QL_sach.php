<?php
/*
 * Plugin Name: Quản lý Sách
 * Description: Plugin tạo menu Quản lý Sách với các submenu Thêm, Sửa, Xóa, Hiển Thị sách.
 * Version: 1.0
 * Author: ĐMK
 */

if (!defined('ABSPATH')) exit;

add_action('admin_menu', 'qls_add_menu');

function qls_add_menu() {

    add_menu_page(
        'Quản lý Sách',
        'Quản lý Sách',
        'manage_options',   
        'qlsach',
        'qls_hien_thi',
        'dashicons-book-alt',
        6
    );


    add_submenu_page(
        'qlsach',
        'Thêm Sách',
        'Thêm Sách',
        'manage_options',
        'qlsach-them',
        'qls_them_sach'
    );

 
    add_submenu_page(
        'qlsach',
        'Sửa Sách',
        'Sửa Sách',
        'manage_options',
        'qlsach-sua',
        'qls_sua_sach'
    );

    add_submenu_page(
        'qlsach',
        'Xóa Sách',
        'Xóa Sách',
        'manage_options',
        'qlsach-xoa',
        'qls_xoa_sach'
    );

    add_submenu_page(
        'qlsach',
        'Hiển Thị',
        'Hiển Thị',
        'manage_options',
        'qlsach-hien-thi',
        'qls_hien_thi'
    );
}


function qls_them_sach() {
    echo '<div class="wrap"><h1>Thêm Sách</h1>';

  
    if (isset($_POST['qls_submit'])) {
        $ten_sach   = sanitize_text_field($_POST['ten_sach']);
        $tac_gia    = sanitize_text_field($_POST['tac_gia']);
        $the_loai   = sanitize_text_field($_POST['the_loai']);
        $nam_xb     = sanitize_text_field($_POST['nam_xuat_ban']);
        $trang_thai = sanitize_text_field($_POST['trang_thai']);

        echo "<div class='updated notice'><p><strong>Bạn vừa nhập:</strong> <br>";
        echo "Tên sách: $ten_sach <br>";
        echo "Tác giả: $tac_gia <br>";
        echo "Thể loại: $the_loai <br>";
        echo "Năm xuất bản: $nam_xb <br>";
        echo "Trạng thái: $trang_thai</p></div>";
    }

    echo '<form method="post">';
    echo '<p><label>Tên sách:</label> <br>';
    echo '<input type="text" name="ten_sach" required></p>';

    echo '<p><label>Tác giả:</label> <br>';
    echo '<input type="text" name="tac_gia" required></p>';

    // Thể loại 
    echo '<p><label>Thể loại:</label> <br>';
    echo '<input type="radio" name="the_loai" value="Trinh thám" required> Trinh thám <br>';
    echo '<input type="radio" name="the_loai" value="Kinh dị"> Kinh dị <br>';
    echo '<input type="radio" name="the_loai" value="Tiểu thuyết"> Tiểu thuyết </p>';

    echo '<p><label>Năm xuất bản:</label> <br>';
    echo '<input type="number" name="nam_xuat_ban" id="nam_xuat_ban" min="1990" max="2025" required> </p>';

    // Trạng thái 
    echo '<p><label>Trạng thái:</label> <br>';
    echo '<input type="radio" name="trang_thai" value="Còn hàng" required> Còn hàng <br>';
    echo '<input type="radio" name="trang_thai" value="Hết hàng"> Hết hàng </p>';

    echo '<p><input type="submit" name="qls_submit" class="button button-primary" value="Gửi"> </p>';
    echo '</form>';

    echo '</div>';
}




function qls_sua_sach() {
    echo '<div class="wrap"><h1>Sửa Sách</h1><p>Bạn đang ở trang Sửa sách.</p></div>';
}

function qls_xoa_sach() {
    echo '<div class="wrap"><h1>Xóa Sách</h1><p>Bạn đang ở trang Xóa sách.</p></div>';
}

function qls_hien_thi() {
    echo '<div class="wrap"><h1>Danh sách Sách</h1><p>Đây là trang hiển thị sách.</p></div>';
}

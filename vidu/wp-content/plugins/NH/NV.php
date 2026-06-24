<?php
/**
 * Plugin Name: Plugin nhân viên
 * Description: Tạo bảng nhân viên và lưu dữ liệu vào CSDL
 * Version: 1.0
 * Author: đmk
 */
function tao_bang_nv()
{
    global $wpdb;
    $tenbang = $wpdb->prefix . 'nhanvien';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $tenbang (
        MaNV BIGINT NOT NULL AUTO_INCREMENT,
        Hoten VARCHAR(100) NOT NULL,
        Gioitinh BOOLEAN NOT NULL, 
        Diachi VARCHAR(255) NOT NULL,
        Email VARCHAR(100) NOT NULL,
        PRIMARY KEY (MaNV)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'tao_bang_nv');


add_action('admin_menu', 'nhanvien_add_menu');
function nhanvien_add_menu()
{
    add_menu_page(
        'Quản lý Nhân viên',  //tiêu đề trang
        'Nhân viên',          //tên trong menu
        'manage_options',     //quyền
        'nhanvien-plugin',    // slug
        'nhanvien_form_page'  // hàm callback
    );
}
function nhanvien_form_page()
{
?>
    <div class="wrap">
        <h1>Thêm Nhân viên</h1>
        <form action="" method="post">
            <label for="hoten">Họ tên:</label><br>
            <input type="text" name="hoten" id="hoten" required><br><br>

            <label for="gioitinh">Giới tính:</label><br>
            <select name="gioitinh" id="gioitinh">
                <option value="1">Nam</option>
                <option value="0">Nữ</option>
            </select><br><br>

            <label for="diachi">Địa chỉ:</label><br>
            <input type="text" name="diachi" id="diachi"><br><br>

            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" required><br><br>

            <input type="submit" name="submit_button" value="Lưu">
        </form>

        



<h2>Danh sách nhân viên:</h2>
<ul>
    <?php
    global $wpdb;
    $ten_bang = $wpdb->prefix . "nhanvien";
    $nhanviens = $wpdb->get_results("SELECT * FROM $ten_bang");
    
    if ($nhanviens) {
        foreach ($nhanviens as $nv) {
            echo '<li>' . esc_html($nv->Hoten) . 
                 ' - ' . ($nv->Gioitinh ? 'Nam' : 'Nữ') . 
                 ' - ' . esc_html($nv->Email) . '</li>';
        }
    } else {
        echo '<li>Chưa có nhân viên nào</li>';
    }
    ?>
</ul>






    </div>
<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset(
        $_POST['hoten'],
        $_POST['gioitinh'],
        $_POST['diachi'],
        $_POST['email']
    )) {
        global $wpdb;
        $ten_bang = $wpdb->prefix . "nhanvien";

        $ten = sanitize_text_field($_POST['hoten']);
        $gioitinh = intval($_POST['gioitinh']); 
        $diachi = sanitize_text_field($_POST['diachi']);
        $email = sanitize_email($_POST['email']);

        $wpdb->insert(
            $ten_bang,
            [
                'Hoten' => $ten,
                'Gioitinh' => $gioitinh,
                'Diachi' => $diachi,
                'Email' => $email
            ]
        );

        echo '<div class="updated"><p>Nhân viên đã được thêm thành công!</p></div>';



        
    }

    
}

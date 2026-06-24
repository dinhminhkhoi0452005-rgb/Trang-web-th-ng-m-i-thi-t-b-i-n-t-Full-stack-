<!-- Tạo menu quản lí "cấu hình plugin" tạo form nhập liệu cho phép nhập vào tên ngành học,
 khi nhấn nút submit dữ liệu được lưu vào bản option (sử dùng hàm update option)
 khi load lại trang hiển thị danh sách các ngành đã nhập (sử dụng hàm get option) -->
 


<?php 
/** 
* Plugin Name: Plugin cài đặt
* Description: Tạo menu admin và lưu dữ liệu bằng Options API. 
* Version: 1.1 
* Author: đmk
*/ 

// Tạo menu 
add_action('admin_menu', 'chp_add_menu'); 
function chp_add_menu() { 
    add_menu_page( 
        'Cài đặt Plugin',   // Tiêu đề trang
        'Cài đặt Plugin',   // Tên menu
        'manage_options',   // Quyền
        'plugin-cai-dat',   // Slug
        'chp_render_page'   // Hàm callback (đồng bộ tên)
    ); 
} 
 
function chp_render_page() {
    // Lấy danh sách ngành đã lưu (mặc định là mảng rỗng)
    $nganh_list = get_option('chp_nganh', []);

    if (isset($_POST['chp_submit'])) {
        $ten_nganh = sanitize_text_field($_POST['ten_nganh']);
        if (!empty($ten_nganh)) {
            $nganh_list[] = $ten_nganh;
            update_option('chp_nganh', $nganh_list); // lưu lại
            echo '<div class="updated"><p>Đã lưu ngành mới!</p></div>';
        }
    }
?>
    <div class="wrap">
        <h1>Cấu hình Plugin</h1>
        <form method="post">
            <label>Nhập tên ngành: </label>
            <input type="text" name="ten_nganh" required>
            <button type="submit" name="chp_submit" class="button button-primary">Lưu</button>
        </form>

        <h2>Danh sách ngành đã nhập:</h2>
        <ul>
            <?php
            if (!empty($nganh_list)) {
                foreach ($nganh_list as $nganh)  {
                    echo '<li>' . esc_html($nganh) . '</li>';
                }
            } else {
                echo '<li>Chưa có ngành nào</li>';
            }
            ?>
        </ul>
    </div>
<?php
}

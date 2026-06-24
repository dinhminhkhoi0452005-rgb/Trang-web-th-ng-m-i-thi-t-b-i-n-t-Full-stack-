<?php 
/** 
* Plugin Name: Plugin lưu số dt và chủ sở hữu
* Description: Tạo menu admin và lưu dữ liệu bằng Options API. 
* Version: 1.1 
* Author: đmk
*/ 

// Tạo menu 
add_action('admin_menu', 'chp_add_menu2'); 
function chp_add_menu2() { 
    add_menu_page( 
        'Cài đặt Plugin 2',   // Tiêu đề trang
        'Cài đặt Plugin 2',   // Tên menu
        'manage_options',   // Quyền
        'plugin-cai-dat',   // Slug
        'chp_render_page'   // Hàm callback (đồng bộ tên)
    ); 
} 
 
function chp_render_page() {
    // Lấy danh sách ngành đã lưu (mặc định là mảng rỗng)
    $ten_chu_list = get_option('tenchu', []);
     $so_dt_list = get_option('sodt', []);

    if (isset($_POST['chp_submit'])) {
        $ten_chu = sanitize_text_field($_POST['ten_chu']);
        $so_dt = sanitize_text_field($_POST['so_dt']);
        if (!empty($ten_chu) && !empty($so_dt)) {
            $ten_chu_list[] = $ten_chu;
             $so_dt_list[] = $so_dt;
            update_option('tenchu', $ten_chu_list); 
            update_option('sodt', $so_dt_list);// lưu lại
            echo '<div class="updated"><p>Đã lưu thong tin mới!</p></div>';
        }
    }
?>
    <div class="wrap">
        <h1>Cấu hình Plugin</h1>
        <form method="post">
            <label>Nhập tên chu so huu: </label>
            <input type="text" name="ten_chu" required>
            <label>Nhập so dt: </label>
            <input type="text" name="so_dt" required>
            <button type="submit" name="chp_submit" class="button button-primary">Lưu</button>
        </form>

        <h2>Danh sách thong tin thue bao:</h2>
        <ul>
            <?php
            if (!empty($ten_chu_list)) {
                foreach ($ten_chu_list as $tenchu) {
                    echo '<li>' . esc_html($tenchu) . '</li>';
                }
                
            if (!empty($so_dt_list)) {
                foreach ($so_dt_list as $sodt) {
                    echo '<li>' . esc_html($sodt) . '</li>';
                }
            
            } else {
                echo '<li>Chưa có thuê bao nào</li>';
            }
            ?>
        </ul>
    </div>
<?php
}
}
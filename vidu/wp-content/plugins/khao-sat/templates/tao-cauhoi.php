<?php
if (!current_user_can('manage_options')) wp_die('Không có quyền');

global $wpdb;
$khaosats = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ks_khaosat ORDER BY id DESC");

if (isset($_POST['ks_tao_cauhoi']) && check_admin_referer('ks_tao_cauhoi')) {
    $khaosat_id = intval($_POST['khaosat_id']);
    $noi_dung   = sanitize_text_field($_POST['noi_dung']);
    $loai       = sanitize_text_field($_POST['loai']);

    $ok = $wpdb->insert($wpdb->prefix . 'ks_cauhoi', [
        'khaosat_id' => $khaosat_id,
        'noi_dung'   => $noi_dung,
        'loai'       => $loai
    ]);

    if ($ok) {
        $cauhoi_id = $wpdb->insert_id;

        // Tách options: chấp nhận xuống dòng hoặc dấu phẩy
        if ($loai !== 'text' && !empty($_POST['option'])) {
            $options = preg_split('/[\r\n,]+/', $_POST['option']);
            foreach ($options as $op) {
                $op = trim($op);
                if ($op !== '') {
                    $wpdb->insert($wpdb->prefix . 'ks_cauhoi_option', [
                        'cauhoi_id' => $cauhoi_id,
                        'noi_dung'  => sanitize_text_field($op)
                    ]);
                }
            }
        }
        echo '<div class="updated"><p>Đã thêm câu hỏi thành công!</p></div>';
    } else {
        echo '<div class="error"><p>Lỗi khi thêm câu hỏi.</p></div>';
    }
}
?>
<div class="wrap">
    <h1>Thêm câu hỏi</h1>
    <form method="post">
        <?php wp_nonce_field('ks_tao_cauhoi'); ?>
        <table class="form-table">
            <tr>
                <th>Chọn khảo sát</th>
                <td>
                    <select name="khaosat_id" required>
                        <?php foreach ($khaosats as $ks): ?>
                            <option value="<?php echo $ks->id; ?>"><?php echo esc_html($ks->tieu_de); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th>Nội dung câu hỏi</th>
                <td><input type="text" name="noi_dung" required class="regular-text"></td>
            </tr>
            <tr>
                <th>Loại</th>
                <td>
                    <select name="loai">
                        <option value="radio">Chọn 1</option>
                        <option value="checkbox">Chọn nhiều</option>
                        <option value="text">Nhập ý kiến</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th>Danh sách lựa chọn</th>
                <td>
                    <textarea name="option" rows="6" cols="50" placeholder="Mỗi dòng 1 lựa chọn HOẶC cách nhau bằng dấu phẩy"></textarea>
                    <p class="description">Chỉ dùng nếu loại là radio hoặc checkbox.</p>
                </td>
            </tr>
        </table>
        <p><input type="submit" name="ks_tao_cauhoi" class="button button-primary" value="Lưu câu hỏi"></p>
    </form>
</div>

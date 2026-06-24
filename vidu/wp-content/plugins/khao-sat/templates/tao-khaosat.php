<?php
if (!current_user_can('manage_options')) wp_die('Không có quyền');
global $wpdb;

// Xử lý form tạo khảo sát
if (isset($_POST['ks_tao']) && check_admin_referer('ks_tao_khaosat')) {
    $tieu_de = sanitize_text_field($_POST['tieu_de']);
    $wpdb->insert($wpdb->prefix . 'ks_khaosat', ['tieu_de' => $tieu_de]);
    wp_redirect(admin_url('admin.php?page=ks_them_khaosat&msg=success'));
    exit;
}

// Hiển thị thông báo sau redirect
if (isset($_GET['msg']) && $_GET['msg'] === 'success') {
    echo '<div class="updated"><p>Đã thêm khảo sát!</p></div>';
}

// Lấy danh sách khảo sát
$rows = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ks_khaosat ORDER BY id DESC");
?>
<div class="wrap">
    <h1>Thêm khảo sát</h1>
    <form method="post">
        <?php wp_nonce_field('ks_tao_khaosat'); ?>
        <table class="form-table">
            <tr>
                <th>Tiêu đề</th>
                <td><input type="text" name="tieu_de" required class="regular-text"></td>
            </tr>
        </table>
        <p><input type="submit" name="ks_tao" class="button button-primary" value="Lưu khảo sát"></p>
    </form>

    <h2>Danh sách khảo sát</h2>
    <table class="widefat">
        <thead>
            <tr><th>ID</th><th>Tiêu đề</th><th>Ngày</th></tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?php echo $r->id; ?></td>
                <td><?php echo esc_html($r->tieu_de); ?></td>
                <td><?php echo $r->ngay_tao; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

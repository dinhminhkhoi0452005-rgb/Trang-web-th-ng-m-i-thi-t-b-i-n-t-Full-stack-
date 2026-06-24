<?php
global $wpdb;

// Lấy khảo sát mới nhất
$khaosat = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}ks_khaosat ORDER BY id DESC LIMIT 1");
if (!$khaosat) { echo "<p>Hiện chưa có khảo sát.</p>"; return; }

// Lấy câu hỏi thuộc khảo sát
$cauhois = $wpdb->get_results(
    $wpdb->prepare("SELECT * FROM {$wpdb->prefix}ks_cauhoi WHERE khaosat_id=%d ORDER BY id ASC", $khaosat->id)
);

// Xử lý form gửi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ks_nonce']) && wp_verify_nonce($_POST['ks_nonce'], 'ks_gui')) {
    foreach ($cauhois as $ch) {
        $field = 'cauhoi_' . $ch->id;

        if ($ch->loai === 'checkbox') {
            if (!empty($_POST[$field]) && is_array($_POST[$field])) {
                foreach ($_POST[$field] as $val) {
                    $wpdb->insert("{$wpdb->prefix}ks_traloi", [
                        'khaosat_id' => $khaosat->id,
                        'cauhoi_id'  => $ch->id,
                        'tra_loi'    => sanitize_text_field($val)
                    ]);
                }
            }
        } else {
            $val = isset($_POST[$field]) ? sanitize_text_field($_POST[$field]) : '';
            if ($val !== '') {
                $wpdb->insert("{$wpdb->prefix}ks_traloi", [
                    'khaosat_id' => $khaosat->id,
                    'cauhoi_id'  => $ch->id,
                    'tra_loi'    => $val
                ]);
            }
        }
    }
    // Redirect tránh double submit
    wp_safe_redirect(add_query_arg('ks_thanks', '1', wp_get_referer() ?: home_url()));
    exit;
}

// Hiển thị thông báo
if (isset($_GET['ks_thanks']) && $_GET['ks_thanks'] === '1') {
    echo '<div class="ks-thanks">Cảm ơn bạn đã tham gia khảo sát!</div>';
}

// Hiển thị form
echo "<h2>" . esc_html($khaosat->tieu_de) . "</h2>";
echo '<form method="post">';
wp_nonce_field('ks_gui', 'ks_nonce');

foreach ($cauhois as $ch) {
    echo '<div class="ks-question">';
    echo '<p><strong>' . esc_html($ch->noi_dung) . '</strong></p>';

    if ($ch->loai === 'text') {
        echo "<textarea name='cauhoi_{$ch->id}' rows='3' cols='50'></textarea>";
    } else {
        $opts = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}ks_cauhoi_option WHERE cauhoi_id=%d", $ch->id));
        if ($opts) {
            foreach ($opts as $op) {
                $label = esc_html($op->noi_dung);
                if ($ch->loai === 'radio') {
                    echo "<label><input type='radio' name='cauhoi_{$ch->id}' value='{$label}'> {$label}</label><br>";
                } else {
                    echo "<label><input type='checkbox' name='cauhoi_{$ch->id}[]' value='{$label}'> {$label}</label><br>";
                }
            }
        } else {
            echo "<em>Chưa có lựa chọn cho câu hỏi này.</em>";
        }
    }
    echo '</div>';
}
echo '<p><button type="submit" class="ks-submit">Gửi khảo sát</button></p>';
echo '</form>';

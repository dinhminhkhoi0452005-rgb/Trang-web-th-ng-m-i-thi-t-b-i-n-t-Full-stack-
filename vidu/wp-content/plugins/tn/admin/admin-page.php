<?php
function tn_admin_page() {
    global $wpdb;
    $table = $wpdb->prefix . "tn_cauhoi";

    // xu ly them cau hoi
    if (isset($_POST['them_cauhoi'])) {
        $cauhoi = sanitize_text_field($_POST['cauhoi']);
        $a = sanitize_text_field($_POST['dapan_a']);
        $b = sanitize_text_field($_POST['dapan_b']);
        $c = sanitize_text_field($_POST['dapan_c']);
        $d = sanitize_text_field($_POST['dapan_d']);
        $dapandung = sanitize_text_field($_POST['dap_an_dung']);

        $wpdb->insert($table, [
            'cauhoi' => $cauhoi,
            'dapan_a' => $a,
            'dapan_b' => $b,
            'dapan_c' => $c,
            'dapan_d' => $d,
            'dap_an_dung' => $dapandung
        ]);

        echo "<div class='updated'><p>Đã thêm câu hỏi</p></div>";
    }

    // lay danh sach cau hoi
    $rows = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
    ?>
    <div class="wrap">
        <h2>Thêm câu hỏi trắc nghiệm</h2>
        <form method="post">
            <p><label>Câu hỏi: <br><textarea name="cauhoi" required></textarea></label></p>
            <p><label>Đáp án A: <input type="text" name="dapan_a" required></label></p>
            <p><label>Đáp án B: <input type="text" name="dapan_b" required></label></p>
            <p><label>Đáp án C: <input type="text" name="dapan_c" required></label></p>
            <p><label>Đáp án D: <input type="text" name="dapan_d" required></label></p>
            <p><label>Đáp án đúng:
                <select name="dap_an_dung" required>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </label></p>
            <p><button type="submit" name="them_cauhoi" class="button button-primary">Thêm</button></p>
        </form>

        <hr>
        <h2>Danh sách câu hỏi</h2>
        <table class="widefat">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Câu hỏi</th>
                    <th>A</th>
                    <th>B</th>
                    <th>C</th>
                    <th>D</th>
                    <th>Đúng</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows): ?>
                    <?php foreach($rows as $r): ?>
                        <tr>
                            <td><?php echo $r->id; ?></td>
                            <td><?php echo esc_html($r->cauhoi); ?></td>
                            <td><?php echo esc_html($r->dapan_a); ?></td>
                            <td><?php echo esc_html($r->dapan_b); ?></td>
                            <td><?php echo esc_html($r->dapan_c); ?></td>
                            <td><?php echo esc_html($r->dapan_d); ?></td>
                            <td><strong><?php echo esc_html($r->dap_an_dung); ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7">Chưa có câu hỏi nào</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

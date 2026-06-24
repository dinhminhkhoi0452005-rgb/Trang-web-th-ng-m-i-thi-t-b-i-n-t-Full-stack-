<?php
function tn_ketqua_page() {
    global $wpdb;
    $table = $wpdb->prefix . "tn_ketqua";
    $rows = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
    ?>
    <div class="wrap">
        <h2>Ket qua trac nghiem</h2>
        <table class="widefat">
            <thead>
                <tr>
                    <th>Ten</th>
                    <th>Email</th>
                    <th>Diem</th>
                    <th>Thoi gian lam (s)</th>
                    <th>Thoi gian nop</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rows as $r): ?>
                <tr>
                    <td><?php echo esc_html($r->ten); ?></td>
                    <td><?php echo esc_html($r->email); ?></td>
                    <td><?php echo intval($r->diem); ?></td>
                    <td><?php echo intval($r->thoi_gian_lam); ?></td>
                    <td><?php echo $r->thoi_gian_nop; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

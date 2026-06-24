<?php
function tn_setting_page() {
    global $wpdb;
    $table = $wpdb->prefix . "tn_setting";

    if(isset($_POST['save_time'])) {
        $time = intval($_POST['thoi_gian']);
        $wpdb->query("DELETE FROM $table");
        $wpdb->insert($table, ['thoi_gian' => $time]);
        echo "<div class='updated'><p>Da luu thoi gian $time phut</p></div>";
    }

    $row = $wpdb->get_row("SELECT * FROM $table ORDER BY id DESC LIMIT 1");
    $time = $row ? $row->thoi_gian : 15;
    ?>
    <div class="wrap">
        <h2>Cai dat thoi gian lam bai</h2>
        <form method="post">
            <label>Thoi gian (phut):</label>
            <input type="number" name="thoi_gian" value="<?php echo $time; ?>">
            <button type="submit" name="save_time" class="button button-primary">Luu</button>
        </form>
    </div>
    <?php
}

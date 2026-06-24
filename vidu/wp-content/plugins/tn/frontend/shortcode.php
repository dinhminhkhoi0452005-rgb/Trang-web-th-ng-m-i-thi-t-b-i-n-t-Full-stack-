<?php
function tn_hien_thi_trac_nghiem() {
    global $wpdb;
    $table_cauhoi = $wpdb->prefix . "tn_cauhoi";
    $table_ketqua = $wpdb->prefix . "tn_ketqua";
    $table_setting = $wpdb->prefix . "tn_setting";

    // lay thoi gian lam bai
    $row = $wpdb->get_row("SELECT * FROM $table_setting ORDER BY id DESC LIMIT 1");
    $thoigian = $row ? $row->thoi_gian : 15; // phut

    if(isset($_POST['nop_bai'])) {
        $ten = sanitize_text_field($_POST['ten']);
        $email = sanitize_email($_POST['email']);
        $batdau = intval($_POST['bat_dau']);
        $ketthuc = time();
        $thoigian_lam = $ketthuc - $batdau;

        $cauhoi = $wpdb->get_results("SELECT * FROM $table_cauhoi");
        $diem = 0;
        foreach($cauhoi as $c) {
            $traloi = $_POST['cauhoi_'.$c->id] ?? '';
            if(strtoupper($traloi) == strtoupper($c->dap_an_dung)) $diem++;
        }

        $wpdb->insert($table_ketqua, [
            'ten' => $ten,
            'email' => $email,
            'diem' => $diem,
            'thoi_gian_lam' => $thoigian_lam,
            'thoi_gian_nop' => current_time('mysql')
        ]);

        return "<p>Ban da hoan thanh bai thi. Diem: <strong>$diem</strong></p>";
    }

    // form lam bai
    $cauhoi = $wpdb->get_results("SELECT * FROM $table_cauhoi ORDER BY RAND()");
    ob_start();
    ?>
    <form method="post">
        <p><label>Ten: <input type="text" name="ten" required></label></p>
        <p><label>Email: <input type="email" name="email" required></label></p>
        <input type="hidden" name="bat_dau" value="<?php echo time(); ?>">

        <p><strong>Thoi gian lam bai: <?php echo $thoigian; ?> phut</strong></p>

        <?php foreach($cauhoi as $c): ?>
            <p><strong><?php echo esc_html($c->cauhoi); ?></strong></p>
            <label><input type="radio" name="cauhoi_<?php echo $c->id; ?>" value="A"> <?php echo $c->dapan_a; ?></label><br>
            <label><input type="radio" name="cauhoi_<?php echo $c->id; ?>" value="B"> <?php echo $c->dapan_b; ?></label><br>
            <label><input type="radio" name="cauhoi_<?php echo $c->id; ?>" value="C"> <?php echo $c->dapan_c; ?></label><br>
            <label><input type="radio" name="cauhoi_<?php echo $c->id; ?>" value="D"> <?php echo $c->dapan_d; ?></label><br>
        <?php endforeach; ?>

        <button type="submit" name="nop_bai">Nop bai</button>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('tn', 'tn_hien_thi_trac_nghiem');

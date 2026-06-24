<?php
if (!current_user_can('manage_options')) wp_die('Không có quyền');
global $wpdb;
// Lấy khảo sát mới nhất
$khaosat = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}ks_khaosat ORDER BY id DESC LIMIT 1");
if (!$khaosat) { 
    echo "<p>Chưa có khảo sát.</p>"; 
    return; 
}
$cauhois = $wpdb->get_results(
    $wpdb->prepare("SELECT * FROM {$wpdb->prefix}ks_cauhoi WHERE khaosat_id=%d", $khaosat->id)
);
?>
<div class="wrap">
    <h1>Kết quả: <?php echo esc_html($khaosat->tieu_de); ?></h1>

    <style>
        .chart-bar, .chart-pie {
            max-width: 300px;   /* Giới hạn chiều rộng */
            max-height: 350px;  /* Giới hạn chiều cao */
            margin-bottom: 20px;
        }
    </style>
    <?php foreach ($cauhois as $ch): ?>
        <h2><?php echo esc_html($ch->noi_dung); ?></h2>

        <?php if ($ch->loai === 'text'): 
            $rows = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT tra_loi, ngay FROM {$wpdb->prefix}ks_traloi WHERE cauhoi_id=%d ORDER BY ngay DESC",
                    $ch->id
                )
            );
            if ($rows) {
                echo "<ul>";
                foreach ($rows as $r) {
                    echo "<li>" . esc_html($r->tra_loi) . " <small>(" . $r->ngay . ")</small></li>";
                }
                echo "</ul>";
            } else {
                echo "<p>Chưa có ý kiến.</p>";
            }
        else:
            // Lấy danh sách options và đếm
            $opts = $wpdb->get_results(
                $wpdb->prepare("SELECT * FROM {$wpdb->prefix}ks_cauhoi_option WHERE cauhoi_id=%d", $ch->id)
            );
            $labels = [];
            $data = [];
            foreach ($opts as $op) {
                $count = $wpdb->get_var(
                    $wpdb->prepare(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}ks_traloi WHERE cauhoi_id=%d AND tra_loi=%s",
                        $ch->id,
                        $op->noi_dung
                    )
                );
                $labels[] = $op->noi_dung;
                $data[] = intval($count);
            }
            // Hiển thị danh sách + canvas cho chart
            echo "<ul>";
            foreach ($labels as $i => $lab) {
                echo "<li>" . esc_html($lab) . " - " . $data[$i] . "</li>";
            }
            echo "</ul>";
            ?>
            <div style="display:flex; gap:30px; align-items:center; margin-bottom:30px;">
                <canvas id="bar_<?php echo $ch->id; ?>" width="350" height="300"></canvas>
                <canvas id="pie_<?php echo $ch->id; ?>" width="350" height="300"></canvas>
            </div>


            <script>
            (function(){
                const labels = <?php echo json_encode($labels); ?>;
                const data = <?php echo json_encode($data); ?>;

                // Bar chart
                const ctxB = document.getElementById('bar_<?php echo $ch->id; ?>').getContext('2d');
                new Chart(ctxB, {
                    type: 'bar',
                    data: { 
                        labels: labels, 
                        datasets: [{
                            label: 'Số người chọn', 
                            data: data, 
                            backgroundColor: '#42a5f5'
                        }] 
                    },
                    options: {
                        responsive: false,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, ticks: { precision:0 } }
                        }
                    }
                });

                // Pie chart
                const ctxP = document.getElementById('pie_<?php echo $ch->id; ?>').getContext('2d');
                new Chart(ctxP, {
                    type: 'pie',
                    data: { 
                        labels: labels, 
                        datasets: [{ 
                            data: data, 
                            backgroundColor: ['#42a5f5', '#66bb6a', '#ffa726', '#ab47bc', '#ef5350'] 
                        }] 
                    },
                    options: {
                        responsive: false,
                        maintainAspectRatio: false
                    }
                });
            })();
            </script>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

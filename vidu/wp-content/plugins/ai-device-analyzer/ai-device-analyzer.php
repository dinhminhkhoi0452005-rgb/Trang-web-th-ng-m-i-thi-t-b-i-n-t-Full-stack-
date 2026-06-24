<?php
/*
Plugin Name: AI Device Analyzer
Description: Plugin demo: người dùng nhập tên thiết bị -> phân tích bằng AI (gọi API thật).
Version: 0.2
Author: đmk
*/

if (!defined('ABSPATH')) exit;
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Thông báo đơn giản trong admin để xác nhận plugin active.
 */
add_action('admin_notices', function(){
    if (current_user_can('manage_options')) {
        echo '<div class="notice notice-success is-dismissible"><p><strong>AI Device Analyzer</strong> đã được kích hoạt thành công ✅. Bạn có thể dùng shortcode <code>[ai_device_analyzer]</code> để hiển thị form.</p></div>';
    }
});

// ====== HIỂN THỊ FORM NHẬP THIẾT BỊ ======
function ada_device_form() {
    ob_start(); 
        // ====== GIỚI THIỆU TRANG ======
    echo '<div style="max-width:750px;margin:40px auto 20px auto;text-align:center;font-family:Segoe UI, sans-serif;">';
    echo '<h1 style="color:#0073aa;margin-bottom:15px;">🌐 Phân tích công nghệ</h1>';
    echo '<p style="font-size:17px;line-height:1.7;color:#444;padding:0 10px;">';
    echo 'Đây là trang <strong>Phân tích công nghệ</strong> giúp bạn hiểu rõ hơn về thiết bị công nghệ của mình. ';
    echo 'Chỉ cần nhập tên thiết bị vào bên dưới — chúng tôi sẽ giúp bạn phân tích và cung cấp đánh giá chi tiết để bạn hiểu rõ hơn về điểm mạnh, điểm yếu và khả năng phù hợp của thiết bị.';
    echo '</p>';
    echo '</div>';

    ?>
    
    <div style="max-width:500px;margin:20px auto;padding:20px;border:1px solid #ccc;border-radius:10px;">
        <h3 style="text-align:center;">🔍 Phân tích thiết bị của bạn</h3>
        <form method="post" id="ada-form">
            <label for="device_name">Nhập tên thiết bị (VD: iPhone 14, Dell XPS 13...):</label>
            <input type="text" id="device_name" name="device_name" required
                   style="width:100%;padding:8px;margin:10px 0;border-radius:5px;border:1px solid #aaa;">
            <button type="submit" name="ada_submit"
                    style="background:#0073aa;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;">
                Phân tích ngay
            </button>
        </form>
    </div>
    <?php

    // Hiển thị kết quả nếu có
    if (isset($_SESSION['ada_result'])) {
        $r = $_SESSION['ada_result'];
        $score = rand(7, 10);

        echo '<div style="max-width:600px;margin:30px auto;font-family:Segoe UI, sans-serif;">';

        // CARD THÔNG TIN
        echo '<div style="background:#f4f6f8;border-radius:12px;padding:20px;margin-bottom:15px;box-shadow:0 2px 6px rgba(0,0,0,0.1);">';
        echo '<h3 style="margin-top:0;color:#0073aa;">📱 Thiết bị được phân tích:</h3>';
        echo '<p style="font-size:18px;font-weight:600;color:#333;">' . esc_html($r['device']) . '</p>';
        echo '</div>';

        // CARD ĐIỂM MẠNH
        echo '<div style="background:#e8f5e9;border-left:6px solid #4CAF50;border-radius:12px;padding:20px;margin-bottom:15px;box-shadow:0 2px 6px rgba(0,0,0,0.08);">';
        echo '<h3 style="margin-top:0;color:#2e7d32;">💪 Điểm mạnh</h3><ul style="margin:0;padding-left:20px;">';
        foreach ($r['strengths'] as $s) echo '<li style="margin-bottom:5px;">' . esc_html($s) . '</li>';
        echo '</ul></div>';

        // CARD ĐIỂM YẾU
        echo '<div style="background:#fff3e0;border-left:6px solid #ff9800;border-radius:12px;padding:20px;margin-bottom:15px;box-shadow:0 2px 6px rgba(0,0,0,0.08);">';
        echo '<h3 style="margin-top:0;color:#e65100;">⚠️ Điểm yếu</h3><ul style="margin:0;padding-left:20px;">';
        foreach ($r['weaknesses'] as $w) echo '<li style="margin-bottom:5px;">' . esc_html($w) . '</li>';
        echo '</ul></div>';

        // CARD THÍCH HỢP
        if (!empty($r['suitable_for'])) {
            echo '<div style="background:#e3f2fd;border-left:6px solid #1976d2;border-radius:12px;padding:20px;margin-bottom:15px;box-shadow:0 2px 6px rgba(0,0,0,0.08);">';
            echo '<h3 style="margin-top:0;color:#0d47a1;">✅ Thích hợp để làm gì</h3><ul style="margin:0;padding-left:20px;">';
            foreach ($r['suitable_for'] as $s) echo '<li style="margin-bottom:5px;">' . esc_html($s) . '</li>';
            echo '</ul></div>';
        }

        // CARD KHÔNG THÍCH HỢP
        if (!empty($r['not_suitable_for'])) {
            echo '<div style="background:#ffebee;border-left:6px solid #d32f2f;border-radius:12px;padding:20px;margin-bottom:15px;box-shadow:0 2px 6px rgba(0,0,0,0.08);">';
            echo '<h3 style="margin-top:0;color:#b71c1c;">🚫 Không thích hợp để làm gì</h3><ul style="margin:0;padding-left:20px;">';
            foreach ($r['not_suitable_for'] as $s) echo '<li style="margin-bottom:5px;">' . esc_html($s) . '</li>';
            echo '</ul></div>';
        }


        // CARD ĐÁNH GIÁ TỔNG QUAN
        echo '<div style="background:#f0f4ff;border-left:6px solid #2196f3;border-radius:12px;padding:20px;box-shadow:0 2px 6px rgba(0,0,0,0.08);">';
        echo '<h3 style="margin-top:0;color:#0d47a1;">⭐ Đánh giá tổng quan</h3>';
        echo '<div style="background:#ddd;border-radius:10px;overflow:hidden;width:100%;height:20px;margin-bottom:8px;">';
        echo '<div style="width:' . ($score * 10) . '%;background:#2196f3;height:100%;"></div>';
        echo '</div>';
        echo '<p style="margin:0;font-size:16px;">Điểm trung bình: <strong>' . $score . '/10</strong></p>';
        echo '</div>';

        echo '</div>';

        unset($_SESSION['ada_result']);
    }

}
    add_shortcode('ai_device_analyzer', 'ada_device_form');

    // ====== XỬ LÝ KHI NGƯỜI DÙNG GỬI FORM ======
    add_action('init', function() {
        if (isset($_POST['ada_submit']) && !empty($_POST['device_name'])) {
            $device_name = sanitize_text_field($_POST['device_name']);
            // ==== GỌI OPENAI API (chuẩn JSON) ====
            $api_key = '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'; // ⚠️ Thay bằng API key của bạn
    $prompt = "Bạn là chuyên gia công nghệ. Phân tích thiết bị: \"$device_name\".

        Hãy chỉ trả về JSON **đúng cấu trúc sau**, không có chữ hay giải thích nào khác ngoài JSON:
        {
        \"strengths\": [\"liệt kê 3-5 điểm mạnh\"],
        \"weaknesses\": [\"liệt kê 3-5 điểm yếu\"],
        \"suitable_for\": [\"liệt kê 2-4 mục đích phù hợp nhất với thiết bị này\"],
        \"not_suitable_for\": [\"liệt kê 2-4 mục đích không phù hợp\"]
        }";


        $response = wp_remote_post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $api_key,
            ],
            'body' => json_encode([
                'model' => 'gpt-4o-mini',
                'response_format' => [ 'type' => 'json_object' ], // 🔥 BẮT BUỘC GPT trả JSON hợp lệ
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.3,
            ]),
            'timeout' => 30,
        ]);

        if (is_wp_error($response)) {
            $error_message = $response->get_error_message();
            $_SESSION['ada_result'] = [
                'device' => $device_name,
                'strengths' => ['Không thể kết nối API'],
                'weaknesses' => [$error_message],
            ];
        } else {
            $body = json_decode(wp_remote_retrieve_body($response), true);
            $content = $body['choices'][0]['message']['content'] ?? '';
                    
            error_log("=== AI RAW RESPONSE START ===");
            error_log(print_r($body, true));
            error_log("=== AI RAW RESPONSE END ===");

            // Ghi log để kiểm tra nếu cần
            error_log("AI Response raw: " . $content);

            $data = json_decode($content, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $_SESSION['ada_result'] = [
                    'device' => $device_name,
                    'strengths' => $data['strengths'] ?? ['(Không có dữ liệu)'],
                    'weaknesses' => $data['weaknesses'] ?? ['(Không có dữ liệu)'],
                ];
            } else {
                $_SESSION['ada_result'] = [
                    'device' => $device_name,
                    'strengths' => ['Không đọc được JSON từ AI'],
                    'weaknesses' => [$content],
                ];
            }
        }



        wp_redirect($_SERVER['REQUEST_URI']);
        exit;
    }
});

<?php
 /*
   Plugin Name: bai thu hai
   Description: day la plugin 
   Author: dmk
   Version: 1.0
*/

if(!defined('ABSPATH'))
{
    exit;
}

function my_first_plugin_function() {
 echo 'Hello, this is my first plugin!';
}

add_action('admin_footer_text', 'my_first_plugin_function');



// Thay đổi nội dung bài viết trước khi hiển thị

// function my_custom_filter($content) {

// return $content .'-Đoạn văn này đã được thay đổi';

// }

// add_filter('the_content', 'my_custom_filter');

function them_loi_cam_on($content){
   if(is_single() && is_main_query()){
    $camon= "<p><em> Cam on da doc </em></p>";
    return$content.$camon;
   }
   return $content;
}

add_filter('the_content', 'them_loi_cam_on');





function tra_tien_de_xem_them( $text ) {
    if ( ! is_singular() && is_main_query() && ! is_feed() ) {
        return '<a href="' . esc_url( get_permalink() ) . '">Xem thêm</a>';
    }
    return $text;
}
add_filter( 'the_content', 'tra_tien_de_xem_them', 999 );
add_filter( 'the_excerpt', 'tra_tien_de_xem_them', 999 );






function tu_cam($text) {
    // Danh sách các từ cần lọc
    $Tu_bay = array('sex', 'chiến tranh', 'ma túy');

    foreach ($Tu_bay as $word) {
        // Regex không phân biệt hoa/thường
        $pattern = '/' . preg_quote($word, '/') . '/i';
        // Gạch chân đỏ
        $replacement = '<span style="text-decoration: underline; text-decoration-color: red;">$0</span>';
        $text = preg_replace($pattern, $replacement, $text);
    }

    return $text;
}

// Áp dụng cho nội dung, tóm tắt và tiêu đề
add_filter('the_content', 'tu_cam');
add_filter('the_excerpt', 'tu_cam');
add_filter('the_title', 'tu_cam');
add_filter('comment_text', 'tu_cam');





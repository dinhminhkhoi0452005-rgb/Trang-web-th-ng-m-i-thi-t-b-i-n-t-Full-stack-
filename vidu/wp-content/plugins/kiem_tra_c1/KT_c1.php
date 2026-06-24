<?php
 /*
   Plugin Name: kiểm tra câu 1
   Description: Thêm từ New vào bài post
   Author: Đinh Minh Khôi
   Version: 1.0
*/
if(!defined('ABSPATH'))
{
    exit;
}
 function them_new($post_class){
   if(is_single() && is_main_query()){
    $moi= "<H2><em> (NEW) </em></H2>";
    return$moi.$post_class;
   }
   return $post_class;
}
add_filter('the_content', 'them_new');


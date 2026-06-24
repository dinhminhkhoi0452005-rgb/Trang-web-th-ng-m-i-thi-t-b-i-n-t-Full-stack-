<?php
/*
   Plugin Name: bai dau tien
   Description: day la plugin sinh ra form nhap thong tin
   Author: dmk
   Version: 1.0
*/

if(!defined('ABSPATH'))
{
    exit;
}

 function tt($data)
    {
        $hoten = $data['hoten'] ??'';
        $quequan= $data['quequan'] ??'';
        $sothich= $data['sothich'] ??'';


          return [
            'hoten'=> htmlspecialchars($hoten),
            'quequan'=> htmlspecialchars($quequan),
            'sothich'=> htmlspecialchars($sothich),
];
    }

function bdt_render_form(){
 ob_start();
?>
  <form method="post" action="bai1nangcaoKQ.php">
    Nhập họ tên: <input type="text" name="hoten" required><br><br>
    Quê quán: <input type="text" name="quequan" required><br><br>
    Sở thích: <input type="text" name="sothich" required><br><br>
    <input type="submit" name="submit" value="đăng ký">
    </form>

<?php

 if (isset($_POST['submit'])) 
    {
    $kq = tt ($_POST);
    echo $kq['hoten']. '-'. $kq['quequan']. '-'. $kq['sothich'];

 }    

 return ob_get_clean();

}

add_shortcode('bai_dau_tien','bdt_render_form');
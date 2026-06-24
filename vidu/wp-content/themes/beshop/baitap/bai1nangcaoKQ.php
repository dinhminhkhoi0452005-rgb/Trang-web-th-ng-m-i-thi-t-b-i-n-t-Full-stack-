<?php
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


    
 if (isset($_POST['submit'])) 
    {
    $kq = tt ($_POST);
    echo $kq['hoten']. '-'. $kq['quequan']. '-'. $kq['sothich'];

 }    
?>













<?php

function tentuoi() {
    $hoTen = $_POST['hoten'];
    $tuoi = $_POST['tuoi'];
    return ['hoten'=> $hoTen,
           'tuoi' => $tuoi
];
}
$hienthi = tentuoi();

echo 'tên '.$hienthi['hoten'].' tuổi '.$hienthi['tuoi'].'';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>

<form method="post">
    Họ tên: <input type="text" name="hoten" required><br><br>
    Tuổi: <input type="number" name="tuoi" required><br><br>
    <input type="submit" name="submit" value="Gửi">
</form>



</body>
</html>

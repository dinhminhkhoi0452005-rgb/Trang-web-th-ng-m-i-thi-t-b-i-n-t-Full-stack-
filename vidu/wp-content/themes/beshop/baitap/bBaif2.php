<?php
function viethoa($n) {
    echo "chuỗi sau khi viết hoa là:".   ucfirst($n) ;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>

<form method="post">
   nhập vào 1 chuỗi: <input type="text" name="chuoi" required><br><br>

    <input type="submit" name="submit" value="Gửi">
</form>

<?php
if (isset($_POST['submit'])) {
    $C = $_POST['chuoi'];
  
    viethoa($C);
}
?>

</body>
</html>

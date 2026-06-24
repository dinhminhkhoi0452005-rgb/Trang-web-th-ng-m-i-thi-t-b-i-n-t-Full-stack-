<!-- thiết kế form cho phép đăng ký thành viên bao gồm : username , password, nhập lại password, 
họ tên, giới tính, cccd, sdt, quequan - các trường bắt buột username, password, 
nhập lại pass, họ tên, giới tính, cccd, quequan - pass và nhập lại pass phải giống nhau 
- pass có chiều dài tối thiểu 8 kí tự, 8 kí tự có một kí tự hoa, một kí tự số, một kí tự đặc biệt
nếu thoả thì hiện câu thông báo đăng ký thành công -->

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký thành viên</title>
  
</head>
<body>

<div class="container">
    <h2>Đăng ký thành viên</h2>
    <form method="post" action="">
    <label >Username *</label><br>
    <input type="text" name="username" required><br><br>


    <label >Password *</label><br>
    <input type="text" name="password" required><br><br>

    
    <label>Nhập lại Password *</label><br>
    <input type="text" name="nlpass" required><br><br>


    <label>Họ tên *</label><br>
    <input type="text" name="hoten" required><br><br>


   

    <label>Giới tính *</label><br>
    <input type="radio"  name="gioitinh" value="Nam" required>
    <label>Nam</label>

    <input type="radio"  name="gioitinh" value="Nữ">
    <label>Nữ</label>
    <br><br>


    <label >CCCD *</label><br>
    <input type="text"  name="cccd" required><br><br>


    <label>Số điện thoại</label><br>
    <input type="text"  name="sdt"><br><br>


    <label>Quê quán *</label><br>
    <input type="text"  name="quequan" required><br><br>


    <input type="submit" name="submit" value="Đăng ký">
</form>

</div>

</body>
</html>

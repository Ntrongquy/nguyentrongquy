<?php
session_start();
// Sửa đường dẫn lùi ra ngoài thư mục admin để tìm file kết nối db
include "cornect_db.php";

if(isset($_POST['btn_them'])) {
    $ten_dang_nhap = $_POST['ten_dang_nhap'];
    $email = $_POST['email'];
    $vai_tro = $_POST['vai_tro'];
    $mat_khau = md5($_POST['mat_khau']); 
    
    // Sử dụng câu lệnh mysqli_query chuẩn từ biến $conn của file cornect_db.php
    $query = "INSERT INTO nguoidung (ten_dang_nhap, mat_khau, email, vai_tro, trang_thai) 
              VALUES ('$ten_dang_nhap', '$mat_khau', '$email', '$vai_tro', 1)";
              
    if(mysqli_query($conn, $query)) {
        // Tạo thông báo thành công lưu vào session
        $_SESSION['success_msg'] = "Thêm người dùng mới thành công!";
        // Chuyển hướng quay lại đúng tab Người dùng ở trang quản trị chính
        header("Location: index.php?view=nguoidung");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Lỗi thực thi: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm người dùng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">   
    <div class="container mt-5" style="max-width: 800px;">
       <div class="card shadow-sm border-0 p-4 rounded-3">
           <h1 class="mb-4 fs-3 fw-bold text-dark"><i class="bi bi-person-plus-fill text-success"></i> Thêm người dùng mới</h1>
           
           <form action="" method="POST">
              <div class="row mb-3">
                <label for="inputAccount" class="col-sm-2 col-form-label fw-semibold">Tên đăng nhập</label>
                <div class="col-sm-10">
                  <input type="text" name="ten_dang_nhap" class="form-control" id="inputAccount" required>
                </div>
              </div>

              <div class="row mb-3">
                <label for="inputEmail" class="col-sm-2 col-form-label fw-semibold">Email</label>
                <div class="col-sm-10">
                  <input type="email" name="email" class="form-control" id="inputEmail" required>
                </div>
              </div>
              
              <div class="row mb-3">
                <label for="inputPassword" class="col-sm-2 col-form-label fw-semibold">Mật Khẩu</label>
                <div class="col-sm-10">
                  <input type="password" name="mat_khau" class="form-control" id="inputPassword" required>
                </div>
              </div>

              <div class="row mb-3">
                <label for="inputvai_tro" class="col-sm-2 col-form-label fw-semibold">Vai trò</label>
                <div class="col-sm-10">
                    <select class="form-select" name="vai_tro" required>
                        <option value="" selected disabled>Chọn vai trò</option>
                        <option value="Admin">Admin</option>
                        <option value="Staff">Nhân Viên</option>
                        <option value="Customer">Khách hàng</option>
                    </select>
                </div>
              </div>

              <div class="row mt-4">
                 <div class="col-sm-10 offset-sm-2">
                     <button type="submit" name="btn_them" class="btn btn-success me-2 fw-semibold px-4">Thêm mới</button>
                     <a class="btn btn-secondary px-4" href="index.php?view=nguoidung" role="button">Quay lại</a>
                 </div>
              </div>
           </form>
       </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
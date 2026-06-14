<?php
include 'cornect_db.php';
$msg = "";
$msg_type = "danger"; // Mặc định màu thông báo lỗi (đỏ)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password']; 
    $name = $conn->real_escape_string(trim($_POST['name']));

    if (empty($email) || empty($password) || empty($name)) {
        $msg = "Vui lòng nhập đầy đủ thông tin!";
    } else {
        // 1. Kiểm tra email đã tồn tại chưa
        $check = $conn->query("SELECT id FROM nguoidung WHERE email = '$email'");
        if ($check && $check->num_rows > 0) {
            $msg = "Email này đã được sử dụng!";
        } else {
            // Tự động cắt chuỗi email để lấy làm 'ten_dang_nhap' (Ví dụ: admin@gmail.com -> admin)
            $username = explode('@', $email)[0];
            $username = $conn->real_escape_string($username);

            // 2. Lưu vào bảng nguoidung (Bổ sung thêm cột ten_dang_nhap)
            $sql_user = "INSERT INTO nguoidung (ten_dang_nhap, email, mat_khau, vai_tro, trang_thai) 
                         VALUES ('$username', '$email', '$password', 0, 1)";
            
            if ($conn->query($sql_user)) {
                $u_id = $conn->insert_id;
                
                // 3. Lưu vào bảng khachhang (Bổ sung thêm biến $email vào trường dữ liệu)
                $sql_customer = "INSERT INTO khachhang (nguoi_dung_id, ho_ten, email, sdt, dia_chi) 
                                 VALUES ($u_id, '$name', '$email', '', 'Chưa cập nhật')";
                $conn->query($sql_customer);
                
                // Đăng ký xong, chuyển hướng về login kèm tham số báo thành công
                header("Location: login.php?registered=1");
                exit();
            } else {
                // Nếu vẫn lỗi, in ra lỗi SQL cụ thể để dễ kiểm tra
                $msg = "Đã xảy ra lỗi khi tạo tài khoản hệ thống: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản | Sneaker Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; color: #2d3748; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .register-card { max-width: 450px; width: 100%; border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: #fff; padding: 2.5rem; }
        .btn-orange-ki { background-color: #f37021; border: none; color: white; font-weight: 600; transition: all 0.2s; }
        .btn-orange-ki:hover { background-color: #d95f14; color: white; }
        .form-control:focus { border-color: #f37021; box-shadow: 0 0 0 0.25rem rgba(243, 112, 33, 0.25); }
    </style>
</head>
<body>

<div class="register-card">
    <div class="text-center mb-4">
        <h4 class="fw-bold text-dark d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-shop text-warning"></i> Giày Sneaker
        </h4>
        <p class="text-muted small">Tạo tài khoản mới để trải nghiệm dịch vụ sắm giày hàng hiệu</p>
    </div>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-<?= $msg_type ?> py-2 small text-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $msg ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Họ và Tên</label>
            <input type="text" name="name" class="form-control py-2 text-dark" placeholder="Nhập họ tên của bạn" required>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Địa chỉ Email</label>
            <input type="email" name="email" class="form-control py-2 text-dark" placeholder="name@gmail.com" required>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-semibold text-secondary">Mật khẩu</label>
            <input type="password" name="password" class="form-control py-2 text-dark" placeholder="•••••" required>
        </div>

        <button type="submit" class="btn btn-orange-ki w-100 py-2.5 rounded-3 mb-3">Đăng ký ngay</button>
        
        <div class="text-center mt-3">
            <span class="small text-muted">Đã có tài khoản? </span>
            <a href="login.php" class="small fw-bold text-decoration-none" style="color: #f37021;">Đăng nhập tại đây</a>
        </div>
    </form>
</div>

</body>
</html>
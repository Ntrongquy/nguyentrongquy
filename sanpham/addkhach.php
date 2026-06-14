<?php
session_start();
include 'db.php';
if (isset($_POST['submit'])) {
    $nguoi_dung_id = trim($_POST['nguoi_dung_id']);
    $ho_ten = trim($_POST['ho_ten']);
    $sdt = trim($_POST['sdt']);
    $dia_chi = trim($_POST['dia_chi']);
    $sql = "INSERT INTO khachhang (nguoi_dung_id, ho_ten, sdt, dia_chi) VALUES ('$nguoi_dung_id', '$ho_ten', '$sdt', '$dia_chi')";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_msg'] = "Thêm mới khách hàng thành công! 🎉";
        header("Location: khachhang.php");
        exit();
    } else {
        $error_msg = "Lỗi hệ thống: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5" style="max-width: 500px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="card-title fw-bold text-center mb-4 text-success">THÊM KHÁCH HÀNG MỚI</h4>
            
            <?php if (isset($error_msg)): ?>
                <div class="alert alert-danger fw-bold small mb-3"><?= $error_msg ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Người dùng ID</label>
                    <input type="number" name="nguoi_dung_id" class="form-control" placeholder="Ví dụ: 12" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Họ và tên</label>
                    <input type="text" name="ho_ten" class="form-control" placeholder="Nhập họ và tên khách hàng" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Số điện thoại</label>
                    <input type="text" name="sdt" class="form-control" placeholder="Nhập số điện thoại" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Địa chỉ nhận hàng</label>
                    <textarea name="dia_chi" class="form-control" rows="3" placeholder="Nhập địa chỉ chi tiết" required></textarea>
                </div>
                
                <button type="submit" name="submit" class="btn btn-success w-100 fw-bold mb-2">Thêm mới ngay</button>
                <a href="khachhang.php" class="btn btn-outline-secondary w-100 fw-bold">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
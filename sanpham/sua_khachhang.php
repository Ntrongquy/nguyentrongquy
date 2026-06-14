<?php
session_start(); 
include 'db.php';
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM khachhang WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $kh = $result->fetch_assoc();
    
    if (!$kh) {
        $_SESSION['success_msg'] = "Không tìm thấy thông tin khách hàng này!";
        header("Location: khachhang.php");
        exit();
    }
} else {
    header("Location: khachhang.php");
    exit();
}
if (isset($_POST['submit'])) {
    $nguoi_dung_id = trim($_POST['nguoi_dung_id']);
    $ho_ten = trim($_POST['ho_ten']);
    $sdt = trim($_POST['sdt']);
    $dia_chi = trim($_POST['dia_chi']); 
    $sql_update = $conn->prepare("UPDATE khachhang SET nguoi_dung_id = ?, ho_ten = ?, sdt = ?, dia_chi = ? WHERE id = ?");
    $sql_update->bind_param("isssi", $nguoi_dung_id, $ho_ten, $sdt, $dia_chi, $id);
    
    if ($sql_update->execute()) {
        $_SESSION['success_msg'] = "Cập nhật thông tin khách hàng thành công! 🎉";
        header("Location: khachhang.php");
        exit();
    } else {
        $error_msg = "Lỗi hệ thống không thể cập nhật: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa thông tin khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5" style="max-width: 500px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="card-title fw-bold text-center mb-4 text-warning">CẬP NHẬT THÔNG TIN KHÁCH HÀNG</h4>
            
            <?php if (isset($error_msg)): ?>
                <div class="alert alert-danger fw-bold small mb-3"><?= $error_msg ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Người dùng ID</label>
                    <input type="number" name="nguoi_dung_id" class="form-control" value="<?= htmlspecialchars($kh['nguoi_dung_id'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Họ và tên</label>
                    <input type="text" name="ho_ten" class="form-control" value="<?= htmlspecialchars($kh['ho_ten'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Số điện thoại</label>
                    <input type="text" name="sdt" class="form-control" value="<?= htmlspecialchars($kh['sdt'] ?? '') ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Địa chỉ nhận hàng</label>
                    <textarea name="dia_chi" class="form-control" rows="3" required><?= htmlspecialchars($kh['dia_chi'] ?? '') ?></textarea>
                </div>
                
                <button type="submit" name="submit" class="btn btn-warning w-100 fw-bold mb-2 text-dark">Cập nhật ngay</button>
                <a href="khachhang.php" class="btn btn-outline-secondary w-100 fw-bold">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
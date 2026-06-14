<?php
session_start(); 
include 'db.php';

$id = intval($_GET['id']);
$sp = $conn->query("SELECT * FROM sanpham WHERE id = $id")->fetch_assoc();

// Lấy toàn bộ danh mục để hiển thị tùy chọn thay đổi
$categories = $conn->query("SELECT * FROM danhmuc ORDER BY id ASC");

if (isset($_POST['submit'])) {
    $ten_sp = $conn->real_escape_string($_POST['ten_sp']);
    $gia_goc = floatval($_POST['gia_goc']);
    $so_luong_ton = intval($_POST['so_luong_ton']);
    $danh_muc_id = !empty($_POST['danh_muc_id']) ? intval($_POST['danh_muc_id']) : "NULL";
    $mo_ta_chi_tiet = $conn->real_escape_string($_POST['mo_ta_chi_tiet']); 

    if (!empty($_FILES['hinh_anh']['name'])) {
        $hinh_anh = $_FILES['hinh_anh']['name'];
        move_uploaded_file($_FILES['hinh_anh']['tmp_name'], "img/" . basename($hinh_anh));
        // ĐÃ CẬP NHẬT: Lưu cả thông số danh_muc_id
        $sql = "UPDATE sanpham SET ten_sp='$ten_sp', gia_goc=$gia_goc, so_luong_ton=$so_luong_ton, hinh_anh='$hinh_anh', mo_ta_chi_tiet='$mo_ta_chi_tiet', danh_muc_id=$danh_muc_id WHERE id=$id";
    } else {
        // ĐÃ CẬP NHẬT: Lưu cả thông số danh_muc_id
        $sql = "UPDATE sanpham SET ten_sp='$ten_sp', gia_goc=$gia_goc, so_luong_ton=$so_luong_ton, mo_ta_chi_tiet='$mo_ta_chi_tiet', danh_muc_id=$danh_muc_id WHERE id=$id";
    }
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_msg'] = "Cập nhật sản phẩm thành công! 🎉";
        header("Location: index.php");
        exit();
    } else {
        echo "Lỗi dữ liệu: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Admin | Cập nhật sản phẩm</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
        .form-card { border: none; border-radius: 16px; box-shadow: 0 8px 30px rgba(0,0,0,0.04); }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e2e8f0; padding: 10px 14px; }
        .form-control:focus, .form-select:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1); }
    </style>
</head>
<body>
<div class="container my-5" style="max-width: 650px;">

    <div class="mb-3">
        <a href="index.php" class="text-decoration-none text-secondary small fw-medium"><i class="bi bi-arrow-left me-1"></i> Huỷ bỏ, quay về bảng quản lý</a>
    </div>

    <div class="card form-card bg-white">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill small mb-2 fw-bold text-uppercase">Cập nhật thông tin</span>
                <h3 class="fw-bold text-dark">Chỉnh sửa máy đọc sách</h3>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Tên máy đọc sách</label>
                    <input type="text" name="ten_sp" class="form-control" value="<?= htmlspecialchars($sp['ten_sp']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Phân loại dòng máy (Danh mục)</label>
                    <select name="danh_muc_id" class="form-select" required>
                        <option value="">-- Chọn phân loại hãng máy --</option>
                        <?php if ($categories && $categories->num_rows > 0): ?>
                            <?php while($cat = $categories->fetch_assoc()): ?>
                                <option value="<?= $cat['id'] ?>" <?= (int)$sp['danh_muc_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['ten_danh_muc']) ?>
                                </option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-secondary">Giá bán hiện tại (đ)</label>
                        <input type="number" name="gia_goc" class="form-control" value="<?= $sp['gia_goc'] ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-secondary">Số lượng tồn kho thực tế</label>
                        <input type="number" name="so_luong_ton" class="form-control" value="<?= $sp['so_luong_ton'] ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Mô tả thông số chi tiết</label>
                    <textarea name="mo_ta_chi_tiet" class="form-control" rows="4"><?= htmlspecialchars($sp['mo_ta_chi_tiet'] ?? '') ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary d-block">Hình ảnh sản phẩm hiện tại</label>
                    <?php if(!empty($sp['hinh_anh'])): ?>
                        <div class="p-2 border rounded bg-light d-inline-block mb-2">
                            <img src="img/<?= htmlspecialchars($sp['hinh_anh']) ?>" class="rounded" style="width: 70px; height: 70px; object-fit: contain;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="hinh_anh" class="form-control" accept="image/*">
                </div>
                
                <button type="submit" name="submit" class="btn btn-warning w-100 fw-bold text-white py-2 rounded-3 shadow-sm mb-2">
                    <i class="bi bi-check-circle-fill me-1"></i> Lưu thay đổi sản phẩm
                </button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
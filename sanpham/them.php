<?php
session_start(); 
include 'db.php'; 
$error_msg = ""; 

$categories = $conn->query("SELECT * FROM danhmuc ORDER BY id ASC");

if (isset($_POST['submit'])) {
    $ten_sp = $conn->real_escape_string($_POST['ten_sp']);
    $slug = $conn->real_escape_string(trim($_POST['slug']));
    $gia_goc = floatval($_POST['gia_goc']);
    $so_luong_ton = intval($_POST['so_luong_ton']);
    $danh_muc_id = !empty($_POST['danh_muc_id']) ? intval($_POST['danh_muc_id']) : "NULL";
    $mo_ta_chi_tiet = $conn->real_escape_string($_POST['mo_ta']); 
    
    $hinh_anh = $_FILES['hinh_anh']['name'];
    if (!empty($hinh_anh)) {
        move_uploaded_file($_FILES['hinh_anh']['tmp_name'], "img/" . basename($hinh_anh));
    } else {
        $hinh_anh = ""; 
    }

    $check_slug = "SELECT id FROM sanpham WHERE slug = '$slug' AND slug != ''";
    $result_check = $conn->query($check_slug);
    
    if ($result_check && $result_check->num_rows > 0) {
        $error_msg = "Lỗi: Định danh (Slug) '$slug' này đã tồn tại trên hệ thống!";
    } else {
        $sql = "INSERT INTO sanpham (ten_sp, slug, gia_goc, so_luong_ton, hinh_anh, mo_ta_chi_tiet, danh_muc_id) 
                VALUES ('$ten_sp', '$slug', $gia_goc, $so_luong_ton, '$hinh_anh', '$mo_ta_chi_tiet', $danh_muc_id)";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['success_msg'] = "Thêm sản phẩm mới thành công! 🎉";
            header("Location: index.php");
            exit();
        } else {
            $error_msg = "Lỗi hệ thống: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Admin | Thêm sản phẩm</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
        .form-card { border: none; border-radius: 16px; box-shadow: 0 8px 30px rgba(0,0,0,0.04); }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e2e8f0; padding: 10px 14px; }
        .form-control:focus, .form-select:focus { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    </style>
</head>
<body>

<div class="container my-5" style="max-width: 650px;">
    
    <div class="mb-3">
        <a href="index.php" class="text-decoration-none text-secondary small fw-medium"><i class="bi bi-arrow-left me-1"></i> Trở về danh sách trang quản trị</a>
    </div>

    <?php if(!empty($error_msg)): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-3 small" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error_msg ?>
        </div>
    <?php endif; ?>

    <div class="card form-card bg-white">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
               <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill small mb-2 fw-bold text-uppercase tracking-wider">Hệ Thống Kho Giày</span>
               <h3 class="fw-bold text-dark">Thêm mẫu giày mới</h3>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Tên mẫu giày <span class="text-danger">*</span></label>
                    <input type="text" name="ten_sp" class="form-control" placeholder="Ví dụ: Nike Air Force 1" value="<?= isset($_POST['ten_sp']) ? htmlspecialchars($_POST['ten_sp']) : '' ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Thương hiệu giày (Danh mục) <span class="text-danger">*</span></label>
                    <select name="danh_muc_id" class="form-select" required>
                        <option value="">-- Chọn thương hiệu --</option>
                        <?php if ($categories && $categories->num_rows > 0): ?>
                            <?php while($cat = $categories->fetch_assoc()): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['ten_danh_muc']) ?></option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-secondary">Định danh ngắn (Slug)</label>
                        <input type="text" name="slug" class="form-control" placeholder="Ví dụ: nike-air-force-1" value="<?= isset($_POST['slug']) ? htmlspecialchars($_POST['slug']) : '' ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-secondary">Số lượng tồn kho <span class="text-danger">*</span></label>
                        <input type="number" name="so_luong_ton" class="form-control" placeholder="Số lượng hiện có" value="<?= isset($_POST['so_luong_ton']) ? htmlspecialchars($_POST['so_luong_ton']) : '' ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Giá bán công bố (đ) <span class="text-danger">*</span></label>
                    <input type="number" name="gia_goc" class="form-control" placeholder="Nhập giá bán" value="<?= isset($_POST['gia_goc']) ? htmlspecialchars($_POST['gia_goc']) : '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Thông tin mô tả chi tiết sản phẩm</label>
                    <textarea name="mo_ta" class="form-control" rows="4" placeholder="Chất liệu, size, màu sắc, phong cách thiết kế..."><?= isset($_POST['mo_ta']) ? htmlspecialchars($_POST['mo_ta']) : '' ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Hình ảnh sản phẩm hiển thị</label>
                    <input type="file" name="hinh_anh" class="form-control" accept="image/*">
                </div>

                <div class="pt-2">
                    <button type="submit" name="submit" class="btn btn-success w-100 fw-bold py-2 rounded-3 shadow-sm mb-2">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Thêm giày vào kho
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 
session_start(); 
include 'db.php'; 

// Lấy danh sách khách hàng từ bảng khachhang
$sql_list = "SELECT * FROM khachhang ORDER BY id DESC"; 
$result = $conn->query($sql_list);

// Tính tổng
$sql_total = "SELECT COUNT(*) as tong FROM khachhang";
$result_total = $conn->query($sql_total);
$total = $result_total->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container-fluid px-4 my-5">
    
    <div class="mb-3">
        <a href="index.php" class="btn btn-outline-primary btn-sm fw-bold shadow-sm">
            <i class="bi bi-arrow-left"></i> Quay lại trang Sản Phẩm
        </a>
    </div>

    <?php if (isset($_SESSION['success_msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show fw-bold shadow-sm mb-4" role="alert">
            <?= $_SESSION['success_msg']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_msg']); ?>
    <?php endif; ?>

    <h2 class="fw-bold text-dark mb-4">Hệ thống quản lý khách hàng</h2>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div></div> 
        
        <div class="d-flex align-items-center gap-3">
            <div class="btn btn-info text-white fw-bold shadow-sm py-2" style="pointer-events: none;">
                Tổng số khách hàng: <span class="badge bg-white text-info fs-6"><?= $total['tong'] ?? 0 ?></span>
            </div>
            <a href="addkhach.php" class="btn btn-success fw-bold shadow-sm py-2">Thêm khách hàng</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 text-center">
                    <thead class="table-dark text-capitalize fs-7">
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th style="width: 130px;">Người dùng ID</th>
                            <th>Họ và tên</th>
                            <th style="width: 180px;">Số điện thoại</th>
                            <th class="text-start">Địa chỉ nhận hàng</th>
                            <th style="width: 150px;">Hành động</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold text-secondary"><?= $row['id'] ?></td>
                                    
                                    <td class="fw-semibold text-primary">#<?= htmlspecialchars($row['nguoi_dung_id'] ?? '') ?></td>
                                    
                                    <td class="text-dark fw-bold"><?= htmlspecialchars($row['ho_ten']) ?></td>
                                    
                                    <td class="text-success fw-semibold">
                                        <?= htmlspecialchars($row['sdt']) ?>
                                    </td>
                                    
                                    <td class="text-start text-muted">
                                        <?= htmlspecialchars($row['dia_chi']) ?>
                                    </td>
                                    
                                    <td>
                                        <div class="d-flex gap-2 justify-content-center">
                                            <a href="sua_khachhang.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm fw-bold px-2">Sửa</a>
                                            <a href="xoa_khachhang.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm fw-bold px-2" onclick="return confirm('Bạn chắc chắn muốn xóa khách hàng này?')">Xóa</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-4 text-muted fs-5">
                                    Danh sách khách hàng hiện tại đang trống.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
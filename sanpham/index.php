<?php 
session_start(); 

// Gọi file kết nối database
include '../cornect_db.php'; 

// Kiểm tra quyền hạn Admin
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] != 1 && $_SESSION['user']['role'] !== 'Admin')) {
    header('Location: ../login.php'); 
    exit;
}

// Xác định tab dữ liệu đang chọn
$view = isset($_GET['view']) ? trim($_GET['view']) : 'sanpham';

// --- TRUY VẤN DỮ LIỆU TỔNG QUAN ---
$query1 = $conn->query("SELECT COUNT(id) AS tong FROM sanpham");
$total_sp = $query1 ? $query1->fetch_assoc() : ['tong' => 0];

$query2 = $conn->query("SELECT COUNT(id) AS tong FROM khachhang");
$total_kh = $query2 ? $query2->fetch_assoc() : ['tong' => 0];

$query3 = $conn->query("SELECT COUNT(id) AS tong FROM sanpham WHERE so_luong_ton <= 3");
$total_low_stock = $query3 ? $query3->fetch_assoc() : ['tong' => 0];

// --- TRUY VẤN DỮ LIỆU TAB SẢN PHẨM ---
$danh_muc_filter = isset($_GET['danh_muc_id']) ? trim($_GET['danh_muc_id']) : '';
$stock_filter = isset($_GET['stock_status']) ? trim($_GET['stock_status']) : '';

if ($view === 'sanpham') {
    $sql = "SELECT * FROM sanpham WHERE 1=1";
    $types = "";
    $params = [];

    if (!empty($danh_muc_filter)) {
        $sql .= " AND danh_muc_id = ?";
        $types .= "i";
        $params[] = $danh_muc_filter;
    }

    if ($stock_filter === 'low') {
        $sql .= " AND so_luong_ton <= 3";
    }

    $stmt_list = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt_list->bind_param($types, ...$params);
    }
    $stmt_list->execute();
    $result_sanpham = $stmt_list->get_result();
}
$categories_result = $conn->query("SELECT id, ten_danh_muc FROM danhmuc");

// --- TRUY VẤN DỮ LIỆU TAB KHÁCH HÀNG ---
$result_khachhang = null;
if ($view === 'khachhang') {
    $result_khachhang = $conn->query("SELECT * FROM khachhang ORDER BY id DESC");
}

// --- TRUY VẤN DỮ LIỆU TAB NGƯỜI DÙNG ---
$result_nguoidung = null;
$num_nguoidung = 0;
if ($view === 'nguoidung') {
    $result_nguoidung = $conn->query("SELECT * FROM nguoidung ORDER BY id ASC");
    if ($result_nguoidung) {
        $num_nguoidung = $result_nguoidung->num_rows;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Sneaker Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link { transition: all 0.2s ease; border-radius: 8px; font-size: 0.95rem; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.08); color: #ffc107 !important; }
        .sidebar-link.active { background-color: #0d6efd; color: #fff !important; font-weight: 600; }
        .sidebar-btn { border-radius: 8px; font-size: 0.9rem; text-align: left; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm px-4 py-2 sticky-top">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold text-warning"><i class="bi bi-shop me-2"></i>Sneaker Hub Portal</span>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="text-white small fw-medium">
                <i class="bi bi-person-circle text-info me-1"></i> Admin: <?= htmlspecialchars($_SESSION['user']['name']) ?>
            </span>
            <a href="../trangchu.php" class="btn btn-outline-light btn-sm rounded-2 text-decoration-none small"><i class="bi bi-house-door"></i> Ra Shop</a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 bg-dark min-vh-100 p-3 pt-4 d-flex flex-column gap-2 shadow">
            <div class="text-white-50 small text-uppercase fw-bold px-2 mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Kho dữ liệu</div>
            
            <a href="index.php?view=sanpham" class="nav-link text-white sidebar-link p-2.5 px-3 d-flex align-items-center justify-content-between <?= $view === 'sanpham' ? 'active' : '' ?>">
                <span><i class="bi bi-box-seam-fill me-2"></i>Quản lý giày</span>
                <span class="badge bg-secondary text-white rounded-pill small"><?= $total_sp['tong'] ?? 0 ?></span>
            </a>
            
            <a href="index.php?view=khachhang" class="nav-link text-white sidebar-link p-2.5 px-3 d-flex align-items-center justify-content-between <?= $view === 'khachhang' ? 'active' : '' ?>">
                <span><i class="bi bi-people-fill me-2"></i>Quản lý khách hàng</span>
                <span class="badge bg-secondary text-white rounded-pill small"><?= $total_kh['tong'] ?? 0 ?></span>
            </a>

            <a href="index.php?view=nguoidung" class="nav-link text-white sidebar-link p-2.5 px-3 d-flex align-items-center <?= $view === 'nguoidung' ? 'active' : '' ?>">
                <i class="bi bi-person-badge-fill me-2"></i>Quản lý người dùng
            </a>
            
            <hr class="text-secondary my-2">
            <div class="text-white-50 small text-uppercase fw-bold px-2 mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Thao tác nhanh</div>
            
            <?php if ($view === 'sanpham'): ?>
                <a href="them.php" class="btn btn-success sidebar-btn py-2.5 px-3 text-white d-flex align-items-center gap-2 shadow-sm mb-1">
                    <i class="bi bi-plus-circle-fill"></i> Thêm giày mới
                </a>
                <a href="nhapkho.php" class="btn btn-outline-warning sidebar-btn py-2.5 px-3 d-flex align-items-center gap-2">
                    <i class="bi bi-arrow-down-square-fill"></i> Nhập kho
                </a>
            <?php elseif ($view === 'khachhang'): ?>
                <a href="addkhach.php" class="btn btn-info sidebar-btn py-2.5 px-3 text-white d-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-person-plus-fill"></i> Thêm khách hàng
                </a>
            <?php elseif ($view === 'nguoidung'): ?>
                <a href="/test/add.php" class="btn btn-success sidebar-btn py-2.5 px-3 text-white d-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-plus-lg"></i> Thêm mới user
                </a>
            <?php endif; ?>
            
            <hr class="text-secondary my-2">
            <div class="text-white-50 small text-uppercase fw-bold px-2 mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Hệ thống</div>
            <a href="../logout.php" class="nav-link text-danger sidebar-link p-2.5 px-3 d-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-right"></i> Đăng xuất
            </a>
        </div>

        <div class="col-md-9 col-lg-10 px-4 py-4">
            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm fw-semibold mb-4 rounded-3 p-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= $_SESSION['success_msg']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success_msg']); ?>
            <?php endif; ?>

            <?php if ($view === 'sanpham'): ?>
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <h2 class="fw-bold text-dark m-0 d-flex align-items-center">
                        <i class="bi bi-box-seam-fill text-primary me-2"></i> Kho giày Sneaker
                    </h2>
                    <div class="d-flex gap-2">
                        <a href="index.php?view=sanpham&stock_status=low" class="btn btn-sm btn-outline-danger fw-semibold shadow-sm d-flex align-items-center p-2 px-3 rounded-3">
                            Cần nhập hàng (<3) <span class="badge bg-danger text-white ms-1"><?= $total_low_stock['tong'] ?></span>
                        </a>
                        <span class="fs-6 fw-semibold text-muted bg-white border rounded-3 p-2 px-3 shadow-sm">
                            Tổng sản phẩm: <span class="text-primary fw-bold"><?= $total_sp['tong'] ?? 0 ?></span>
                        </span>
                    </div>
                </div>

                <div class="d-flex gap-3 mb-4 align-items-center">
                    <div class="col-12 col-md-4 p-0">
                        <form method="GET" action="index.php">
                            <input type="hidden" name="view" value="sanpham">
                            <?php if(!empty($stock_filter)): ?>
                                <input type="hidden" name="stock_status" value="<?= htmlspecialchars($stock_filter) ?>">
                            <?php endif; ?>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-funnel-fill"></i></span>
                                <select name="danh_muc_id" class="form-select border-start-0 fw-medium text-dark py-2" onchange="this.form.submit()">
                                    <option value="">-- Tất cả phân loại --</option>
                                    <?php if ($categories_result && $categories_result->num_rows > 0): ?>
                                        <?php while($cat = $categories_result->fetch_assoc()): ?>
                                            <option value="<?= $cat['id'] ?>" <?= ($danh_muc_filter == $cat['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($cat['ten_danh_muc']) ?>
                                            </option> 
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center py-3">ID</th>
                                        <th class="py-3">Hình ảnh</th>
                                        <th class="py-3">Tên Giày</th>
                                        <th class="py-3">Loại</th>
                                        <th class="text-end py-3">Giá</th>
                                        <th class="text-center py-3">Tồn kho</th>
                                        <th class="py-3">Mô tả ngắn</th>
                                        <th class="text-center py-3">Trạng thái</th>
                                        <th class="text-center py-3">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result_sanpham && $result_sanpham->num_rows > 0): ?>
                                        <?php while($row = $result_sanpham->fetch_assoc()): ?>
                                            <tr>
                                                <td class="text-center fw-bold text-secondary">#<?= $row['id'] ?></td>
                                                <td><img src="img/<?= htmlspecialchars($row['hinh_anh']) ?>" class="img-thumbnail border shadow-sm rounded-3" style="width: 60px; height: 60px; object-fit: cover;"></td>
                                                <td class="fw-bold text-dark"><?= htmlspecialchars($row['ten_sp']) ?></td>
                                                <td><span class="badge bg-light text-dark border">ID: <?= $row['danh_muc_id'] ?></span></td>
                                                <td class="text-end text-danger fw-bold"><?= number_format($row['gia_goc']) ?>đ</td>
                                                <td class="text-center fw-semibold"><?= $row['so_luong_ton'] ?></td>
                                                <td class="text-muted small"><?= substr($row['mo_ta_chi_tiet'], 0, 50) ?>...</td>
                                                <td class="text-center"><span class="badge bg-success-subtle text-success rounded-pill">Sẵn sàng</span></td>
                                                <td class="text-center">
                                                    <a href="sua.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                                    <a href="xoa.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa giày này?')"><i class="bi bi-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="9" class="py-5 text-center text-muted">Chưa có giày nào trong kho.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($view === 'khachhang'): ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold text-dark"><i class="bi bi-people-fill text-info me-2"></i> Quản lý khách hàng</h2>
                </div>
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-dark">
                                <tr><th>ID</th><th>Họ tên</th><th>Số ĐT</th><th>Địa chỉ</th><th>Hành động</th></tr>
                            </thead>
                            <tbody>
                                <?php if ($result_khachhang && $result_khachhang->num_rows > 0): 
                                    while($row = $result_khachhang->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?= $row['id'] ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($row['ho_ten']) ?></td>
                                        <td><?= htmlspecialchars($row['sdt']) ?></td>
                                        <td><?= htmlspecialchars($row['dia_chi']) ?></td>
                                        <td>
                                            <a href="sua_khachhang.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                                            <a href="xoa_khachhang.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Xóa</a>
                                        </td>
                                    </tr>
                                <?php endwhile; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($view === 'nguoidung'): ?>
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <h2 class="fw-bold text-dark m-0 d-flex align-items-center">
                        <i class="bi bi-people-fill text-primary me-2"></i> Danh sách người dùng
                    </h2>
                    <div class="d-flex gap-2">
                        <span class="fs-6 fw-semibold text-muted bg-white border rounded-3 p-2 px-3 shadow-sm">
                            Tổng số user: <span class="text-primary fw-bold"><?= $num_nguoidung; ?></span>
                        </span>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0 text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Tên đăng nhập</th>
                                        <th>Email</th>
                                        <th>Vai trò</th>
                                        <th>Trạng thái</th>
                                        <th>Ngày tạo</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result_nguoidung && $num_nguoidung > 0): 
                                        while ($row = $result_nguoidung->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $row['id']; ?></td>
                                            <td class="fw-bold text-start ps-3"><?= htmlspecialchars($row['ten_dang_nhap']); ?></td>
                                            <td class="text-start ps-3"><?= htmlspecialchars($row['email']); ?></td>
                                            <td>
                                                <?php if($row['vai_tro'] == 'Admin') { ?>
                                                    <span class="badge bg-danger px-2.5 py-1.5">Admin</span>
                                                <?php } elseif($row['vai_tro'] == 'Staff') { ?>
                                                    <span class="badge bg-warning text-dark px-2.5 py-1.5">Staff</span>
                                                <?php } else { ?>
                                                    <span class="badge bg-secondary px-2.5 py-1.5">Customer</span>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php if($row['trang_thai'] == 1): ?>
                                                    <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> 1</span>
                                                <?php else: ?>
                                                    <span class="text-muted"><i class="bi bi-x-circle-fill"></i> 0</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-muted small"><?= $row['ngay_tao']; ?></td>  
                                            <td>
                                                <a class="btn btn-outline-success btn-sm me-1" href="edit.php?id=<?= $row['id']; ?>" role="button">Sửa</a>
                                                <a class="btn btn-outline-danger btn-sm"
                                                   href="quanlynguoidung.php?action=delete&id=<?= $row['id']; ?>"
                                                   onclick="return confirm('Bạn có chắc chắn muốn xóa dữ liệu này không?')"
                                                   role="button">Xóa</a>
                                            </td>  
                                        </tr>
                                    <?php endwhile; else: ?>
                                        <tr><td colspan="7" class="text-center text-muted py-4">Không có người dùng nào trong hệ thống.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
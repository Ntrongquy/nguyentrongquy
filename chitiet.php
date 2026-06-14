<?php
session_start();
include 'cornect_db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM sanpham WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "<div class='container mt-5 text-center'><h3>Sản phẩm không tồn tại!</h3><a href='trangchu.php' class='btn btn-primary'>Quay về trang chủ</a></div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['ten_sp']) ?> | E-Reader Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .product-price { color: #d0021c; font-size: 2rem; font-weight: 700; }
        .nav-tabs .nav-link { color: #555; font-weight: 600; border: none; border-bottom: 3px solid transparent; }
        .nav-tabs .nav-link.active { color: #198754; border-bottom: 3px solid #198754; background: none; }
        .service-box i { color: #198754; }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="row bg-white p-4 rounded-4 shadow-sm">
        <div class="col-md-5">
            <img src="sanpham/img/<?= htmlspecialchars($product['hinh_anh']) ?>" class="img-fluid rounded-4 shadow-sm" alt="<?= htmlspecialchars($product['ten_sp']) ?>">
        </div>
        
        <div class="col-md-7 ps-md-5">
            <h2 class="fw-bold text-dark"><?= htmlspecialchars($product['ten_sp']) ?></h2>
            <div class="product-price my-3"><?= number_format($product['gia_goc'], 0, ',', '.') ?>đ</div>
            <p class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i> Còn hàng</p>
            <hr>
            
            <form action="trangchu.php" method="POST" class="mt-4">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id_sp" value="<?= $product['id'] ?>">
                <input type="hidden" name="ten_sp" value="<?= htmlspecialchars($product['ten_sp']) ?>">
                <input type="hidden" name="gia_goc" value="<?= $product['gia_goc'] ?>">
                <input type="hidden" name="hinh_anh" value="<?= htmlspecialchars($product['hinh_anh'] ?? '') ?>">
                
                <div class="mb-4 d-flex align-items-center">
                    <label class="fw-bold me-3">Số lượng:</label>
                    <input type="number" name="quantity" value="1" min="1" class="form-control w-25">
                </div>

                <button type="submit" class="btn btn-success btn-lg px-5 rounded-3 fw-bold shadow-sm">
                    <i class="bi bi-cart-plus-fill me-2"></i>ĐẶT MUA
                </button>
                <a href="trangchu.php" class="btn btn-outline-secondary btn-lg px-4 rounded-3 ms-2">Quay lại</a>
            </form>

            <div class="row mt-4 service-box">
                <div class="col-6 col-md-3 text-center small"><i class="bi bi-headset fs-3 d-block"></i>Tư vấn miễn phí</div>
                <div class="col-6 col-md-3 text-center small"><i class="bi bi-tools fs-3 d-block"></i>Hỗ trợ trọn đời</div>
                <div class="col-6 col-md-3 text-center small"><i class="bi bi-truck fs-3 d-block"></i>Giao hàng nhanh</div>
                <div class="col-6 col-md-3 text-center small"><i class="bi bi-credit-card fs-3 d-block"></i>Thanh toán dễ dàng</div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12 bg-white p-4 rounded-4 shadow-sm">
            <ul class="nav nav-tabs mb-3" id="productTab" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#mota">Mô tả chi tiết</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#trainghiem">Trải nghiệm thực tế</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#thongso">Thông số kỹ thuật</button></li>
            </ul>
            <div class="tab-content p-3 text-secondary" id="productTabContent">
              <div class="tab-pane fade show active" id="mota">
    <?= nl2br(htmlspecialchars($product['mo_ta_chi_tiet'] ?? 'Chưa có mô tả chi tiết cho sản phẩm này.')) ?>
</div>
                <div class="tab-pane fade" id="trainghiem">Nội dung đánh giá và trải nghiệm thực tế sản phẩm...</div>
                <div class="tab-pane fade" id="thongso">Thông tin thông số kỹ thuật chi tiết của sản phẩm...</div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
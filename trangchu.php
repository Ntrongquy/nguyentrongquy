<?php
session_start();
include 'cornect_db.php'; 

// Khởi tạo giỏ hàng
if (!isset($_SESSION['gio_hang'])) {
    $_SESSION['gio_hang'] = [];
}

$vua_them_gio_hang = false;

// Xử lý thêm vào giỏ hàng
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $id_sp = intval($_POST['id_sp']);
    $ten_sp = $_POST['ten_sp'];
    $gia_goc = floatval($_POST['gia_goc']);
    $hinh_anh = $_POST['hinh_anh'];

    if (isset($_SESSION['gio_hang'][$id_sp])) {
        $_SESSION['gio_hang'][$id_sp]['soluong'] += 1;
    } else {
        $_SESSION['gio_hang'][$id_sp] = [
            'ten_sp' => $ten_sp,
            'gia_goc' => $gia_goc,
            'hinh_anh' => $hinh_anh,
            'soluong' => 1
        ];
    }
    $vua_them_gio_hang = true;
}

// Tính tổng số lượng trong giỏ
$tong_so_luong = 0;
foreach ($_SESSION['gio_hang'] as $item) {
    $tong_so_luong += $item['soluong'];
}

// XỬ LÝ BỘ LỌC TÌM KIẾM
$search_query = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_query = $conn->real_escape_string(trim($_GET['search']));
    $sql_sp = "SELECT * FROM sanpham WHERE ten_sp LIKE '%$search_query%' ORDER BY id DESC";
} else {
    $sql_sp = "SELECT * FROM sanpham ORDER BY id DESC";
}
$result_sp = $conn->query($sql_sp);

$all_products = [];
if ($result_sp && $result_sp->num_rows > 0) {
    while($row = $result_sp->fetch_assoc()) {
        $all_products[] = $row;
    }
}

// Lấy danh sách danh mục
$categories_res = $conn->query("SELECT * FROM danhmuc ORDER BY id ASC");
$categories = [];
if ($categories_res && $categories_res->num_rows > 0) {
    while($cat = $categories_res->fetch_assoc()) {
        $categories[] = $cat;
    }
}

// Lấy tin tức
$sql_tin = "SELECT * FROM tintuc ORDER BY id DESC LIMIT 3";
$result_tin = $conn->query($sql_tin);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Reader Store | Không gian Máy đọc sách chính hãng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; color: #2d3748; }
        .text-orange-ki { color: #f37021 !important; }
        .bg-orange-ki { background-color: #f37021 !important; }
        .nav-link-ki { font-weight: 500; color: #4a5568 !important; font-size: 14.5px; transition: all 0.2s; }
        .nav-link-ki:hover { color: #f37021 !important; }
        /* ===== PRODUCT CARD ===== */
        .product-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none !important;
            border-radius: 16px !important;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(0,0,0,0.10) !important;
        }
        .product-img-wrapper {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            padding: 15px;
            position: relative;
        }
        .product-img-wrapper img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
            transition: transform 0.45s ease;
        }
        .product-card:hover .product-img-wrapper img { transform: scale(1.06); }

        /* ===== PRODUCT BUTTON STYLES ===== */
        .btn-detail-ki {
            border: 1.5px solid #ced4da;
            color: #495057;
            background: transparent;
            font-weight: 600;
            font-size: 0.82rem;
            border-radius: 10px !important;
            transition: all 0.2s;
        }
        .btn-detail-ki:hover {
            border-color: #6c757d;
            background: #f1f3f5;
            color: #212529;
        }
        .btn-buy-ki {
            background-color: #f37021;
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 0.82rem;
            border-radius: 10px !important;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(243,112,33,0.22);
        }
        .btn-buy-ki:hover {
            background-color: #d9601a;
            color: #fff;
            box-shadow: 0 4px 14px rgba(243,112,33,0.35);
            transform: translateY(-1px);
        }

        /* ===== STICKY MOBILE ACTION BAR ===== */
        .sticky-mobile-bar {
            display: none;
        }
        @media (max-width: 767.98px) {
            body { padding-bottom: 72px; }
            .sticky-mobile-bar {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 1050;
                background: #fff;
                border-top: 1px solid #dee2e6;
                box-shadow: 0 -4px 16px rgba(0,0,0,0.10);
                padding: 10px 16px;
                gap: 10px;
            }
            .sticky-mobile-bar .btn-zalo-ki {
                flex: 1;
                border: 2px solid #0068ff;
                color: #0068ff;
                background: transparent;
                font-weight: 700;
                font-size: 0.9rem;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                padding: 10px 0;
                transition: all 0.2s;
            }
            .sticky-mobile-bar .btn-zalo-ki:hover {
                background: #e8f0ff;
            }
            .sticky-mobile-bar .btn-buynow-ki {
                flex: 1;
                background: #f37021;
                border: none;
                color: #fff;
                font-weight: 700;
                font-size: 0.9rem;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                padding: 10px 0;
                box-shadow: 0 2px 10px rgba(243,112,33,0.30);
                transition: all 0.2s;
            }
            .sticky-mobile-bar .btn-buynow-ki:hover {
                background: #d9601a;
            }
        }

        /* ===== BANNER & MISC ===== */
        .main-slider-img { height: 380px; object-fit: cover; border-radius: 16px; width: 100%; }
        .side-banner-img { height: 182px; object-fit: cover; border-radius: 16px; width: 100%; transition: opacity 0.2s; }
        .side-banner-img:hover { opacity: 0.95; }
        .category-section { scroll-margin-top: 100px; }
        .category-title-box { display: inline-block; border-bottom: 3px solid #f37021; padding-bottom: 8px; margin-bottom: 24px; font-size: 1.4rem; font-weight: 700; color: #1a202c; text-transform: uppercase; }
    </style>
    
</head>
<body>

<header class="bg-white border-bottom shadow-sm sticky-top py-3">
    <div class="container d-flex align-items-center justify-content-between">
        
        <div class="d-flex align-items-center gap-5">
          <a href="trangchu.php" class="text-dark text-decoration-none fw-bold fs-4 d-flex align-items-center m-0" style="letter-spacing: -0.5px;">
    <i class="bi bi-shop text-warning me-2 fs-3"></i>
    Giày<span class="text-warning fw-light">Sneaker</span>
</a>

            <nav class="d-none d-lg-block">
                <ul class="nav gap-3">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-2 text-primary active-link" href="trangchu.php">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-2 text-secondary custom-hover" href="#">Giới thiệu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-2 text-secondary custom-hover" href="#">Sản phẩm</a>
                    </li>
                   <li class="nav-item">
    <a class="nav-link fw-semibold px-2 text-secondary custom-hover" href="#tin-tuc-section">Tin tức</a>
</li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-2 text-secondary custom-hover" href="#">Liên hệ</a>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="d-flex align-items-center gap-4 ms-auto flex-grow-1 justify-content-end" style="max-width: 650px;">
            
            <div class="flex-grow-1 d-none d-md-block" style="max-width: 380px;">
                <form action="trangchu.php" method="GET" class="m-0">
                    <div class="input-group rounded-pill overflow-hidden border bg-light custom-search-group" style="transition: all 0.3s ease;">
                        <span class="input-group-text bg-transparent border-0 text-muted pe-1 ps-3"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-transparent border-0 py-2 ps-2 small text-dark shadow-none" placeholder="Tìm kiếm sản phẩm..." value="<?= htmlspecialchars($search_query) ?>">
                    </div>
                </form>
            </div>

            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-dark border rounded-circle d-flex align-items-center justify-content-center p-0 position-relative shadow-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasGioHang" style="width: 44px; height: 44px; transition: all 0.2s;">
                    <i class="bi bi-cart3 fs-5"></i>
                    <?php if ($tong_so_luong > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-badge" style="font-size: 0.65rem; padding: 0.35em 0.5em;"><?= $tong_so_luong ?></span>
                    <?php endif; ?>
                </button>
                
                <?php if(isset($_SESSION['user']) && !empty($_SESSION['user']['name'])): ?>
                    <div class="dropdown">
                        <button class="btn btn-light border p-0 rounded-circle d-flex align-items-center justify-content-center shadow-sm position-relative dropdown-toggle no-caret" type="button" data-bs-toggle="dropdown" style="width: 44px; height: 44px; background-color: #f8f9fa;">
                            <i class="bi bi-person-circle fs-4 text-dark"></i>
                            <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle"></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-3" style="min-width: 220px;">
                            <li class="px-3 py-2.5 border-bottom">
                                <div class="fw-bold text-dark text-truncate small">Xin chào, <?= htmlspecialchars($_SESSION['user']['name']) ?></div>
                                <span class="text-muted" style="font-size: 0.75rem;">Thành viên hệ thống</span>
                            </li>
                            <?php if(isset($_SESSION['user']['role']) && ($_SESSION['user']['role'] == 1 || $_SESSION['user']['role'] === 'Admin')): ?>
                                <li><a class="dropdown-item py-2 small fw-bold text-danger" href="sanpham/index.php"><i class="bi bi-speedometer2 me-2"></i>Quản lý Hệ Thống</a></li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item py-2 small" href="#"><i class="bi bi-person me-2"></i>Trang cá nhân</a></li>
                            <li><a class="dropdown-item py-2 small text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-dark border rounded-circle d-flex align-items-center justify-content-center p-0 shadow-sm" title="Đăng nhập" style="width: 44px; height: 44px; transition: all 0.2s;">
                        <i class="bi bi-person fs-4"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</header>

<style>
    /* Ẩn mũi tên tam giác mặc định của Dropdown Bootstrap */
    .no-caret::after { display: none !important; }
    
    /* Hover menu chữ đổi màu mượt mà */
    .custom-hover { transition: color 0.2s ease-in-out; }
    .custom-hover:hover { color: #0d6efd !important; }
    
    /* Tạo đường gạch chân nhỏ cách chữ một khoảng hợp lý */
    .active-link { position: relative; color: #0d6efd !important; }
    .active-link::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 6px;
        right: 6px;
        height: 2px;
        background-color: #0d6efd;
        border-radius: 2px;
    }
    
    /* Hiệu ứng các nút hành động tròn */
    .btn-outline-dark:hover { background-color: #f8f9fa; color: #212529; border-color: #dee2e6; }
    
    /* Hiệu ứng focus ô tìm kiếm sang trọng */
    .custom-search-group:focus-within { border-color: #86b7fe !important; background-color: #fff !important; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); }
</style>

<div class="container my-4">
    <div class="row g-3">
        <div class="col-lg-8">
            <div id="heroCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active"><img src="./image/1.jpg" class="d-block w-100 main-slider-img" onerror="this.src='https://placehold.co/800x380?text=Banner+E-Reader+1'" alt="Slider 1"></div>
                    <div class="carousel-item"><img src="./image/2.jpg" class="d-block w-100 main-slider-img" onerror="this.src='https://placehold.co/800x380?text=Banner+E-Reader+2'" alt="Slider 2"></div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
            </div>
        </div>
        <div class="col-lg-4 d-flex flex-column justify-content-between gap-3 gap-lg-0">
            <img src="./image/3.jpg" class="side-banner-img shadow-sm" onerror="this.src='https://placehold.co/400x180?text=Khuyen+Mai+1'" alt="Banner Right 1">
            <img src="./image/4.jpg" class="side-banner-img shadow-sm" onerror="this.src='https://placehold.co/400x180?text=Khuyen+Mai+2'" alt="Banner Right 2">
        </div>
    </div>
</div>

<div class="container my-4 text-center">
    <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="#tat-ca-san-pham" class="btn btn-dark rounded-pill px-4 btn-sm fw-medium shadow-sm">Tất Cả Sản Phẩm</a>
        <?php foreach($categories as $dm): ?>
            <a href="#khu-vuc-<?= $dm['id'] ?>" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-medium shadow-sm custom-cate-btn"><?= htmlspecialchars($dm['ten_danh_muc']) ?></a>
        <?php endforeach; ?>
    </div>
</div>

<div class="container my-5" id="tat-ca-san-pham" style="scroll-margin-top: 100px;">
    <?php if (!empty($search_query)): ?>
        <h4 class="mb-4 fw-bold text-dark border-bottom pb-3">
            <i class="bi bi-search text-primary me-2"></i>Kết quả tìm kiếm cho: 
            <span class="text-danger">"<?= htmlspecialchars($search_query) ?>"</span> 
            <a href="trangchu.php" class="btn btn-sm btn-outline-secondary ms-3 rounded-pill">Xóa tìm kiếm</a>
        </h4>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            <?php 
            if(count($all_products) > 0) {
                foreach($all_products as $row) { renderProductCard($row); }
            } else { echo '<div class="col-12 text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Không tìm thấy sản phẩm nào phù hợp.</div>'; }
            ?>
        </div>
    <?php else: ?>
        
        <?php foreach($categories as $dm): 
            $san_pham_trong_danh_muc = array_filter($all_products, function($sp) use ($dm) { return (int)$sp['danh_muc_id'] === (int)$dm['id']; });
            if (count($san_pham_trong_danh_muc) > 0): ?>
                <div class="category-section mb-5" id="khu-vuc-<?= $dm['id'] ?>" style="scroll-margin-top: 110px;">
                    <div class="border-bottom pb-3 mb-4">
                        <h4 class="mb-0 fw-bold text-dark text-uppercase position-relative custom-section-title">
                            <i class="bi bi-collection text-primary me-2"></i><?= htmlspecialchars($dm['ten_danh_muc']) ?>
                        </h4>
                    </div>
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                        <?php foreach($san_pham_trong_danh_muc as $row): renderProductCard($row); endforeach; ?>
                    </div>
                </div>
            <?php endif; endforeach; ?>

        <?php 
        $san_pham_khac = array_filter($all_products, function($sp) { return empty($sp['danh_muc_id']) || $sp['danh_muc_id'] == 0; });
        if (count($san_pham_khac) > 0): ?>
            <div class="category-section mb-5" id="khu-vuc-khac" style="scroll-margin-top: 110px;">
                <div class="border-bottom pb-3 mb-4">
                    <h4 class="mb-0 fw-bold text-dark text-uppercase position-relative custom-section-title">
                        <i class="bi bi-box-seam text-primary me-2"></i>SẢN PHẨM KHÁC
                    </h4>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                    <?php foreach($san_pham_khac as $row): renderProductCard($row); endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
    /* Hiệu ứng thanh gạch chân xanh dưới tiêu đề danh mục sản phẩm giống khu Tin tức */
    .custom-section-title::after {
        content: '';
        position: absolute;
        bottom: -16px; /* Canh chuẩn nằm ngay trên đường border-bottom */
        left: 0;
        width: 60px;
        height: 3px;
        background-color: #0d6efd; /* Màu xanh giống chữ Tin tức của ông */
        border-radius: 2px;
    }

    /* Hiệu ứng nhỏ cho các nút chọn danh mục ở trên khi hover */
    .custom-cate-btn {
        transition: all 0.2s ease;
    }
    .custom-cate-btn:hover {
        background-color: #f8f9fa;
        color: #0d6efd;
        border-color: #0d6efd;
    }
</style>
<div class="container my-5" id="tin-tuc-section" style="scroll-margin-top: 100px;">
    <div class="border-bottom pb-3 mb-4 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold text-dark text-uppercase position-relative section-title">
            <i class="bi bi-newspaper text-primary me-2"></i> Tin tức cập nhật
        </h4>
    </div>
    
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
            <div class="card h-100 border-0 shadow-sm product-card rounded-3 overflow-hidden">
                <img src="/test/image/z.webp" class="card-img-top" style="height: 200px; object-fit: cover;" onerror="this.src='https://placehold.co/400x200?text=Tin+Tuc+1'" alt="Tin 1">
                <div class="card-body p-3.5">
                    <h6 class="fw-bold text-dark mb-2 news-title">Vinstyle ra mắt thương hiệu giày công sở Geometra</h6>
                    <p class="text-muted small mb-2"><i class="bi bi-calendar-event me-1"></i> 14/06/2026</p>
                    <p class="card-text text-secondary small" style="height: 60px; overflow: hidden;">Ngày 21/12, Công ty Cổ phần Thương mại xúc tiến đầu tư Vinstyle vừa ra mắt thương hiệu giày công sở cao cấp Geometra tại showroom số 9 Nguyễn An Ninh, phường Dĩ An, TP HCM. Sự kiện đánh dấu bước đi chiến lược trong hệ sinh thái thời trang của doanh nghiệp và ghi nhận cột mốc quan trọng khi Geometra trở thành đối tác chiến lược của thương hiệu Việt Tiến – "ông lớn" ngành thời trang công sở Việt Nam. Theo kế hoạch, các dòng sản phẩm Geometra sẽ được phân phối tại 8 chi nhánh trọng điểm ở Hà Nội và TP HCM ngay đầu năm 2026.</p>
                    <a href="#" class="text-primary fw-bold text-decoration-none small news-link">Xem thêm &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 border-0 shadow-sm product-card rounded-3 overflow-hidden">
                <img src="/test/image/x.webp" class="card-img-top" style="height: 200px; object-fit: cover;" onerror="this.src='https://placehold.co/400x200?text=Tin+Tuc+2'" alt="Tin 2">
                <div class="card-body p-3.5">
                    <h6 class="fw-bold text-dark mb-2 news-title">Có nên giặt giày bằng máy giặt?</h6>
                    <p class="text-muted small mb-2"><i class="bi bi-calendar-event me-1"></i> 14/06/2026</p>
                    <p class="card-text text-secondary small" style="height: 60px; overflow: hidden;">Nhà tôi dùng máy giặt cửa ngang, trước giờ chủ yếu bật chế độ tự động, không thay đổi cài đặt gì thì có dùng để giặt giày được không? Xin hỏi chuyên gia và các độc giả đã dùng cách này thì giày có sạch và có bị nhanh hỏng hơn không?.</p>
                    <a href="#" class="text-primary fw-bold text-decoration-none small news-link">Xem thêm &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 border-0 shadow-sm product-card rounded-3 overflow-hidden">
                <img src="/test/image/c.webp" class="card-img-top" style="height: 200px; object-fit: cover;" onerror="this.src='https://placehold.co/400x200?text=Tin+Tuc+3'" alt="Tin 3">
                <div class="card-body p-3.5">
                    <h6 class="fw-bold text-dark mb-2 news-title">Loewe hợp tác On ra mắt bộ sưu tập thời trang mới</h6>
                    <p class="text-muted small mb-2"><i class="bi bi-calendar-event me-1"></i> 14/06/2026</p>
                    <p class="card-text text-secondary small" style="height: 60px; overflow: hidden;">Tháng 10 này, nhà mốt Tây Ban Nha Loewe và thương hiệu công nghệ Thụy Sĩ On tiếp tục hợp tác khi các bộ sưu tập trước đó đều thành công. Cả hai giới thiệu bộ sưu tập giày thể thao với tâm điểm là thiết kế giày Cloudsolo mới (mẫu giày chạy bộ đường phố của thương hiệu Thụy Sĩ On Running), đồng thời mở rộng danh mục "ready to wear" với một tủ đồ "sport wear" ấn tượng..</p>
                    <a href="#" class="text-primary fw-bold text-decoration-none small news-link">Xem thêm &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Cuộn mượt mà toàn trang */
    html { scroll-behavior: smooth; }

    /* Hiệu ứng gạch chân tiêu đề phân khu */
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -16px;
        left: 0;
        width: 60px;
        height: 3px;
        background-color: #0d6efd;
        border-radius: 2px;
    }
    
    /* Hiệu ứng hover nhẹ vào thẻ tin tức */
    .product-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
    .news-title { transition: color 0.2s; }
    .product-card:hover .news-title { color: #0d6efd !important; }
    .news-link { transition: padding-left 0.2s; }
    .product-card:hover .news-link { padding-left: 4px; }
</style>




<footer class="bg-dark text-white pt-5 pb-3 mt-5 border-top border-secondary border-opacity-25" style="background-color: #1a1d20 !important;">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-12 col-md-4">
                <a href="trangchu.php" class="text-white text-decoration-none fw-bold fs-4 d-flex align-items-center mb-3">
                    <i class="bi bi-shop text-warning me-2 fs-3"></i>Giày<span class="text-warning fw-light">Sneaker</span>
                </a>
                <p class="text-muted small lh-lg mb-3">
                    Giày Sneaker — Hệ thống phân phối giày thể thao chính hãng cao cấp, mang lại phong cách và trải nghiệm thoải mái nhất cho từng bước chân của bạn.
                </p>
                <div class="text-muted small">
                    <p class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt text-warning"></i> Quận 7, Thành phố Hồ Chí Minh
                    </p>
                    <p class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-telephone text-warning"></i> HotLine: 090X.XXX.XXX
                    </p>
                    <p class="mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-envelope text-warning"></i> Email: support@giaysneaker.vn
                    </p>
                </div>
            </div>

            <div class="col-6 col-md-3 offset-md-1">
                <h6 class="text-white fw-bold text-uppercase mb-3 position-relative footer-title-under">Chính Sách Cửa Hàng</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="#" class="text-muted text-decoration-none footer-link-hover">Chính sách đổi trả hàng</a></li>
                    <li><a href="#" class="text-muted text-decoration-none footer-link-hover">Chính sách vận chuyển</a></li>
                    <li><a href="#" class="text-muted text-decoration-none footer-link-hover">Hướng dẫn chọn size</a></li>
                    <li><a href="#" class="text-muted text-decoration-none footer-link-hover">Cam kết hàng chính hãng</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4">
                <h6 class="text-white fw-bold text-uppercase mb-3 position-relative footer-title-under">Hệ thống & Bản Đồ</h6>
                <div class="rounded overflow-hidden border border-secondary border-opacity-25 mb-3 shadow-sm" style="height: 120px;">
                    <iframe src="https://www.google.com/maps/embed?..." width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center p-0 footer-social-icon" style="width: 32px; height: 32px;"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center p-0 footer-social-icon" style="width: 32px; height: 32px;"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center p-0 footer-social-icon" style="width: 32px; height: 32px;"><i class="bi bi-globe"></i></a>
                </div>
            </div>
        </div>

        <hr class="border-secondary border-opacity-25 my-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center small text-muted">
            <p class="mb-md-0 mb-2">© <?= date('Y') ?> <strong>Giày Sneaker</strong>. Tất cả quyền được bảo lưu.</p>
            <div class="d-flex gap-3">
                <span>Phát triển bởi <a href="#" class="text-warning text-decoration-none fw-medium">Dev Quý</a></span>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Hiệu ứng rê chuột đổi màu chữ của menu chính sách */
/* --- ĐỘ LẠI MÀU CHO FOOTER SÁNG BỪNG --- */

/* 1. Tiêu đề các cột (Chính sách, Hệ thống) bắt buộc màu trắng */
footer h6, footer .text-white {
    color: #ffffff !important;
}

/* 2. Nội dung text mô tả và các icon liên hệ (Địa chỉ, SĐT, Email) */
footer .text-muted, footer p.small, footer .text-white-50 {
    color: #e0e0e0 !important; /* Màu xám trắng rất dễ đọc trên nền tối */
}

/* 3. Chỉnh lại các đường link menu chính sách */
.footer-link-hover {
    color: #cccccc !important; /* Màu chữ mặc định khi chưa hover */
    transition: all 0.2s ease-in-out;
}

/* Khi rê chuột vào link: Chữ đổi sang màu trắng sáng và nhích nhẹ */
.footer-link-hover:hover {
    color: #ffffff !important; 
    padding-left: 6px; /* Tạo hiệu ứng chuyển động mượt */
}

/* 4. Gạch chân nhỏ dưới tiêu đề cột đổi thành màu vàng sáng rực */
.footer-title-under::after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 35px;
    height: 2px;
    background-color: #ffc107; /* Màu vàng thương hiệu */
    border-radius: 1px;
}

/* 5. Độ lại các nút Icon Mạng Xã Hội tròn phía dưới bản đồ */
.footer-social-icon {
    border-color: rgba(255, 255, 255, 0.4) !important; /* Viền trắng trong suốt nhẹ */
    color: #ffffff !important; /* Icon biến thành màu trắng hẳn */
    transition: all 0.2s;
}

/* Khi hover vào các vòng tròn mạng xã hội */
.footer-social-icon:hover {
    background-color: #ffc107 !important; /* Nền chuyển vàng */
    border-color: #ffc107 !important;
    color: #1a1d20 !important; /* Icon chuyển đen để nổi bật */
    transform: translateY(-2px);
}

/* 6. Đường kẻ ngang (hr) phân cách dòng bản quyền */
footer hr {
    border-color: rgba(255, 255, 255, 0.15) !important;
}
</style>

<div class="offcanvas offcanvas-end rounded-start-4" tabindex="-1" id="offcanvasGioHang">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold" id="offcanvasGioHangLabel"><i class="bi bi-bag-check text-success me-2"></i>Giỏ hàng của bạn</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <div class="overflow-y-auto" style="max-height: 70vh;">
            <?php if (!empty($_SESSION['gio_hang'])): 
                $tong_tien_gio = 0;
                foreach ($_SESSION['gio_hang'] as $id => $item): 
                    $thanh_tien = floatval($item['gia_goc'] ?? 0) * $item['soluong'];
                    $tong_tien_gio += $thanh_tien;
            ?>
                <div class="d-flex align-items-center justify-content-between p-2 mb-3 bg-light rounded-3 border">
                    <div class="d-flex align-items-center w-75">
                        <div class="bg-white p-1 rounded border me-2" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <img src="sanpham/img/<?= htmlspecialchars($item['hinh_anh']) ?>" class="w-100 h-100" style="object-fit: contain;" onerror="this.src='https://placehold.co/50x50?text=SP'">
                        </div>
                        <div class="text-truncate">
                            <h6 class="mb-0 small fw-bold text-dark text-truncate"><?= htmlspecialchars($item['ten_sp']) ?></h6>
                            <small class="text-danger fw-semibold"><?= number_format($item['gia_goc'] ?? 0, 0, ',', '.') ?>đ</small>
                            <span class="text-muted small">x<?= $item['soluong'] ?></span>
                        </div>
                    </div>
                    <div class="text-end ps-2"><span class="small fw-bold text-dark d-block"><?= number_format($thanh_tien, 0, ',', '.') ?>đ</span></div>
                </div>
            <?php endforeach; else: ?>
                <div class="text-center py-5 text-muted"><i class="bi bi-cart-x display-4 text-secondary"></i><p class="mt-2">Giỏ hàng của bạn đang trống rỗng.</p></div>
            <?php endif; ?>
        </div>
        <?php if (!empty($_SESSION['gio_hang'])): ?>
            <div class="border-top pt-3 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-secondary">Tổng thanh toán:</span>
                    <span class="fs-4 fw-bold text-danger"><?= number_format($tong_tien_gio, 0, ',', '.') ?>đ</span>
                </div>
                <form action="xuly_thanhtoan.php" method="POST">
                    <button type="submit" class="btn btn-success w-100 py-2 rounded-3 fw-bold shadow-sm">
                        <i class="bi bi-credit-card me-2"></i>Tiến hành thanh toán
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ===== STICKY MOBILE ACTION BAR ===== -->
<div class="sticky-mobile-bar d-md-none">
    <a href="https://zalo.me/0856878889" target="_blank" class="btn-zalo-ki text-decoration-none">
        <svg width="20" height="20" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink:0">
            <rect width="32" height="32" rx="8" fill="#0068FF"/>
            <text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#fff" font-size="13" font-weight="bold" font-family="Arial">Z</text>
        </svg>
        Tư vấn Zalo
    </a>
    <button class="btn-buynow-ki" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasGioHang">
        <i class="bi bi-cart-plus fs-5"></i>
        Mua ngay
    </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($vua_them_gio_hang): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var myOffcanvas = document.getElementById('offcanvasGioHang');
        new bootstrap.Offcanvas(myOffcanvas).show();
    });
</script>
<?php endif; ?>

<?php
// HÀM HIỂN THỊ THẺ SẢN PHẨM HOÀN CHỈNH
function renderProductCard($row) {
    // Xử lý đường dẫn ảnh
    $duong_dan_anh = "sanpham/img/" . $row['hinh_anh'];
    if(empty($row['hinh_anh']) || !file_exists($duong_dan_anh)){ 
        $duong_dan_anh = "img/" . $row['hinh_anh']; 
    }
    
    $gia_goc_num = floatval($row['gia_goc']);
?>
    <div class="col">
        <div class="card h-100 product-card shadow-sm p-3 d-flex flex-column justify-content-between bg-white border-0 rounded-4">
            <div>
                <div class="product-img-wrapper rounded-4 mb-3 overflow-hidden">
                    <img src="<?= htmlspecialchars($duong_dan_anh) ?>" 
                         class="img-fluid" 
                         onerror="this.src='https://placehold.co/240x240?text=E-Reader'" 
                         alt="<?= htmlspecialchars($row['ten_sp']) ?>">
                </div>
                
                <h6 class="text-dark fw-bold mb-2 px-1" style="height: 42px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                    <?= htmlspecialchars($row['ten_sp']) ?>
                </h6>
                <div class="mb-2 px-1">
                    <div class="fw-bold fs-5" style="color: #e53935;"><?= number_format($gia_goc_num, 0, ',', '.') ?>đ</div>
                </div>
            </div>

            <div class="mt-2 pt-3 border-top">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="chitiet.php?id=<?= $row['id'] ?>" class="btn btn-detail-ki btn-sm w-100">
                            <i class="bi bi-eye me-1"></i>Chi tiết
                        </a>
                    </div>
                    <div class="col-6">
                        <form action="trangchu.php" method="POST" class="m-0">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id_sp" value="<?= $row['id'] ?>">
                            <input type="hidden" name="ten_sp" value="<?= htmlspecialchars($row['ten_sp']) ?>">
                            <input type="hidden" name="gia_goc" value="<?= $gia_goc_num ?>">
                            <input type="hidden" name="hinh_anh" value="<?= htmlspecialchars($row['hinh_anh']) ?>">
                            <button type="submit" class="btn btn-buy-ki btn-sm w-100">
                                <i class="bi bi-cart-plus me-1"></i>Mua ngay
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
</body>
</html>
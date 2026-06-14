<?php
session_start();
include 'cornect_db.php'; // Tệp kết nối database gốc của ông

$error = "";

// 1. XỬ LÝ ĐĂNG NHẬP GOOGLE VIA FETCH
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['google_auth'])) {
    ob_clean(); 
    header('Content-Type: application/json');
    
    $email = $conn->real_escape_string(trim($_POST['email']));
    $name = $conn->real_escape_string(trim($_POST['name']));
    $role = 0; 

    $sql_check = "SELECT id, email, vai_tro FROM nguoidung WHERE email = '$email'";
    $res_check = $conn->query($sql_check);

    if ($res_check && $res_check->num_rows > 0) {
        $user = $res_check->fetch_assoc();
        $u_id = $user['id'];
        $role = $user['vai_tro'];
        
        $res_kh = $conn->query("SELECT ho_ten FROM khachhang WHERE nguoi_dung_id = $u_id");
        if($res_kh && $res_kh->num_rows > 0) {
            $name = $res_kh->fetch_assoc()['ho_ten'];
        }
    } else {
        $sql_insert_user = "INSERT INTO nguoidung (email, mat_khau, vai_tro, trang_thai) VALUES ('$email', '', 0, 1)";
        if ($conn->query($sql_insert_user)) {
            $new_user_id = $conn->insert_id;
            $sql_insert_kh = "INSERT INTO khachhang (nguoi_dung_id, ho_ten, sdt, dia_chi) VALUES ($new_user_id, '$name', '', '')";
            $conn->query($sql_insert_kh);
            $u_id = $new_user_id;
        }
    }

    $_SESSION['user'] = [
        'id' => $u_id,
        'name' => $name,
        'email' => $email,
        'role' => $role
    ];
    
    echo json_encode(['status' => 'success', 'role' => $role]);
    exit;
}

// 2. XỬ LÝ ĐĂNG NHẬP FORM TRUYỀN THỐNG
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['google_auth'])) {
    $email = $conn->real_escape_string(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? ''); 

    if (empty($email) || empty($password)) {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    } else {
        $sql = "SELECT id, email, vai_tro FROM nguoidung WHERE email = '$email' AND mat_khau = '$password'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $u_id = $user['id'];
            $display_name = "Thành viên";

            $res_kh = $conn->query("SELECT ho_ten FROM khachhang WHERE nguoi_dung_id = $u_id");
            if($res_kh && $res_kh->num_rows > 0) {
                $display_name = $res_kh->fetch_assoc()['ho_ten'];
            }

            $_SESSION['user'] = [
                'id' => $u_id,
                'name' => $display_name,
                'email' => $user['email'],
                'role' => $user['vai_tro']
            ];

            // Kiểm tra phân quyền linh hoạt (chấp nhận cả số 1, chuỗi '1' hoặc chữ 'Admin')
            if ($user['vai_tro'] == 1 || $user['vai_tro'] === 'Admin') {
                header('Location: sanpham/index.php'); 
            } else {
                header('Location: trangchu.php');
            }
            exit;
        } else {
            $error = "Tài khoản hoặc mật khẩu không chính xác!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập hệ thống | E-Reader Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <style>
        :root {
            --bg-dark: #1a1d20;
            --brand-yellow: #ffc107;
        }
        body { 
            background: linear-gradient(135deg, #111315 0%, #22262a 100%); 
            font-family: 'Inter', sans-serif; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            position: relative;
            overflow: hidden;
        }
        /* Các khối màu mờ trang trí phía sau nền tạo chiều sâu */
        body::before, body::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,193,7,0.08) 0%, rgba(255,193,7,0) 70%);
            z-index: 0;
        }
        body::before { top: -50px; left: -50px; }
        body::after { bottom: -50px; right: -50px; }

        .login-card { 
            max-width: 420px; 
            width: 100%; 
            border: 1px solid rgba(255, 255, 255, 0.08); 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); 
            z-index: 1;
            background: rgba(255, 255, 255, 0.98);
            transition: transform 0.3s ease;
        }
        .form-control {
            padding: 10px 14px;
            border: 1px solid #dee2e6;
            transition: all 0.2s ease-in-out;
        }
        .form-control:focus {
            border-color: var(--brand-yellow);
            box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.2);
            color: #212529;
        }
        .btn-custom-dark { 
            background-color: var(--bg-dark); 
            color: var(--brand-yellow); 
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.2s ease;
        }
        .btn-custom-dark:hover { 
            background-color: #2c3136; 
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .text-brand-color {
            color: #dfa000 !important;
        }
        .text-brand-color:hover {
            color: var(--bg-dark) !important;
        }
        .back-link {
            transition: all 0.2s ease;
        }
        .back-link:hover {
            color: var(--bg-dark) !important;
            transform: translateX(-3px);
        }
    </style>
</head>
<body>

<div class="card login-card p-4">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark mb-1"><i class="bi bi-book-half text-warning me-2"></i>
<span class="fw-light">Giày
Sneaker
</span></h3>
        <p class="text-muted small">Đăng nhập để tiếp tục mua sắm và quản trị</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger py-2.5 px-3 small rounded-3 d-flex align-items-center mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i>
            <div><?= $error ?></div>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['registered']) && $_GET['registered'] == 1): ?>
    <div class="alert alert-success py-2 small text-center" role="alert">
        <i class="bi bi-check-circle-fill me-1"></i> Đăng ký thành công! Vui lòng đăng nhập lại.
    </div>
<?php endif; ?>

    <form method="POST" action="login.php">
        <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Địa chỉ Email</label>
            <input type="email" name="email" class="form-control rounded-3" placeholder="name@example.com" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Mật khẩu</label>
            <input type="password" name="password" class="form-control rounded-3" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-custom-dark w-100 py-2.5 rounded-3 fw-bold mb-3">Đăng nhập</button>
        <div class="text-center mb-2">
            <span class="small text-muted">Chưa có tài khoản? </span>
            <a href="register.php" class="small fw-bold text-decoration-none text-brand-color">Đăng ký ngay</a>
        </div>
    </form>

    <div class="position-relative my-4 text-center">
        <hr class="text-muted opacity-25">
        <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">Hoặc đăng nhập với</span>
    </div>

    <div class="d-flex justify-content-center mt-2 mb-3">
        <div id="g_id_onload"
             data-client_id="362830888219-sdl4ikg6suvj6cbknemvs4c2pj8jq94a.apps.googleusercontent.com"
             data-context="signin"
             data-ux_mode="popup"
             data-callback="handleCredentialResponse"
             data-auto_prompt="false">
        </div>
        <div class="g_id_signin" data-type="standard" data-shape="rectangular" data-theme="outline" data-text="signin_with" data-size="large" data-logo_alignment="left" data-width="100%"></div>
    </div>
    
    <div class="text-center mt-3 border-top pt-3 opacity-75">
        <a href="trangchu.php" class="text-decoration-none small text-secondary d-inline-flex align-items-center back-link">
            <i class="bi bi-arrow-left me-1.5"></i> Quay lại Trang chủ
        </a>
    </div>
</div>

<script>
function handleCredentialResponse(response) {
    const responsePayload = parseJwt(response.credential);
    
    const formData = new FormData();
    formData.append('google_auth', '1');
    formData.append('email', responsePayload.email);
    formData.append('name', responsePayload.name);

    fetch('login.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data && data.status === 'success') {
            if (data.role == 1 || data.role === 'Admin') {
                window.location.href = 'sanpham/index.php';
            } else {
                window.location.href = 'trangchu.php';
            }
        } else {
            alert("Đăng nhập bằng Google thất bại!");
        }
    })
    .catch(err => {
        console.error("Lỗi:", err);
        window.location.href = 'trangchu.php';
    });
}

function parseJwt (token) {
    var base64Url = token.split('.')[1];
    var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
    var jsonPayload = decodeURIComponent(window.atob(base64).split('').map(function(c) {
        return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
    }).join(''));
    return JSON.parse(jsonPayload);
}

</script>
</body>
</html>
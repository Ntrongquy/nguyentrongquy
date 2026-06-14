<?php
session_start();

// Bỏ qua mọi kiểm tra đăng nhập database, cứ có yêu cầu gửi đến là xử lý thành công luôn
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Xóa sạch giỏ hàng hiện tại trong Session để khách mua lại lượt mới
    if (isset($_SESSION['gio_hang'])) {
        unset($_SESSION['gio_hang']);
    }
    
    // 2. Chuyển hướng thẳng sang trang thông báo đặt hàng thành công
    header("Location: thongbao_thanhcong.php");
    exit();
} else {
    // Nếu khách cố tình truy cập link trực tiếp bằng URL không qua nút bấm thì đá về trang chủ
    header("Location: trangchu.php");
    exit();
}
?>
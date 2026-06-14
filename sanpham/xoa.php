<?php
session_start();
include 'db.php';
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $sp = $conn->query("SELECT hinh_anh FROM sanpham WHERE id = $id")->fetch_assoc();
    if ($sp && !empty($sp['hinh_anh'])) {
        $file_path = "img/" . $sp['hinh_anh'];
        if (file_exists($file_path)) {
            unlink($file_path); 
        }
    }
    $sql = "DELETE FROM sanpham WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_msg'] = "Đã xóa sản phẩm thành công! 🗑️";
    } else {
        $_SESSION['success_msg'] = "Lỗi khi xóa sản phẩm: " . $conn->error;
    }
} else {
    $_SESSION['success_msg'] = "Không tìm thấy sản phẩm cần xóa hoặc ID không hợp lệ!";
}


header("Location: index.php");
exit();
?>
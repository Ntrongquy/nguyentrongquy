    <?php
include "cornect_db.php";

$id = isset($_GET['id']) ? $_GET['id'] : 0;
// Lấy dữ liệu cũ
$sql = "SELECT * FROM nguoidung WHERE id = $id";
$result = mysqli_query($conn, $sql);
$old_data = mysqli_fetch_assoc($result);


// Xử lý cập nhật
if (isset($_POST['btn_sua'])) {

    $email = $_POST['email'];
    $vai_tro = $_POST['vai_tro'];
    $trang_thai = $_POST['trang_thai'];

    // UPDATE
    $query = "UPDATE nguoidung SET
                email = '$email',
                vai_tro = '$vai_tro',
                trang_thai = '$trang_thai'
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {

        header("Location: quanlynguoidung.php");
        exit();

    } else {

        echo "Lỗi: " . mysqli_error($conn);

    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Sửa Người dùng</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <h3 class="mb-4">Chỉnh sửa Người dùng</h3>

            <form method="POST">

                <div class="mb-3">
                    <label>Tên đăng nhập</label>

                    <input type="text"
                           value="<?php echo $old_data['ten_dang_nhap']; ?>"
                           class="form-control"
                           readonly>
                </div>

                <div class="mb-3">
                    <label>Email</label>

                    <input type="email"
                           name="email"
                           value="<?php echo $old_data['email']; ?>"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Vai trò</label>

                    <select name="vai_tro" class="form-select">

                        <option value="Customer"
                        <?php if($old_data['vai_tro'] == 'Customer') echo 'selected'; ?>>
                            Khách hàng
                        </option>

                        <option value="Staff"
                        <?php if($old_data['vai_tro'] == 'Staff') echo 'selected'; ?>>
                            Nhân viên
                        </option>

                        <option value="Admin"
                        <?php if($old_data['vai_tro'] == 'Admin') echo 'selected'; ?>>
                            Quản trị viên
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label>Trạng thái</label>

                    <select name="trang_thai" class="form-select">

                        <option value="1"
                        <?php if($old_data['trang_thai'] == 1) echo 'selected'; ?>>
                            Hoạt động
                        </option>

                        <option value="0"
                        <?php if($old_data['trang_thai'] == 0) echo 'selected'; ?>>
                            Bị khóa
                        </option>

                    </select>
                </div>

                <button type="submit" name="btn_sua" class="btn btn-primary">
                    Cập nhật
                </button>

                <a href="quanlynguoidung.php" class="btn btn-secondary">
                    Quay lại
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>
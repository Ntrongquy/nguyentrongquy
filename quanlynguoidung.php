<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
<?php
include "cornect_db.php";
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
   
   
    $stmt = mysqli_prepare($conn, "DELETE FROM nguoidung WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
   
    if (mysqli_stmt_execute($stmt)) {
   
        header("Location: quanlynguoidung.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Lỗi xóa dữ liệu: " . mysqli_error($conn) . "</div>";
    }
}


$query = "SELECT * FROM nguoidung";
$data = mysqli_query($conn, $query);
$num = mysqli_num_rows($data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="container mt-4">
        <h1>Danh sách người dùng</h1>
       
        <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
            <button class="btn btn-primary me-2" disabled>
                Tổng số user: <span class="badge bg-light text-primary"><?php echo $num; ?></span>
            </button>
           
            <a class="btn btn-success" href="add.php" role="button">Thêm mới</a>
        </div>


        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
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
                    <?php
                    if ($num > 0) {
                        while ($row = mysqli_fetch_assoc($data)) {
                    ?>
                            <tr>
                                <td class="text-center"><?php echo $row['id']; ?></td>
                                <td><?php echo $row['ten_dang_nhap']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td class="text-center">
                                    <?php if($row['vai_tro'] == 'Admin') { ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php } elseif($row['vai_tro'] == 'Staff') { ?>
                                        <span class="badge bg-warning text-dark">Staff</span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary">Customer</span>
                                    <?php } ?>
                                </td>
                                <td><?php echo $row['trang_thai']; ?></td>
                                <td><?php echo $row['ngay_tao']; ?></td>  
                                <td>
                                   
                                    <a class="btn btn-outline-success bth-sm" href="edit.php?id=<?php echo $row['id']; ?>" role="button">Sửa</a>
                                    <a class="btn btn-outline-danger bth-sm"
                                       href="?action=delete&id=<?php echo $row['id']; ?>"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa dữ liệu này không?')"
                                       role="button">Xóa</a>
                                </td>  
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted py-3'>Không có người dùng nào trong hệ thống.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
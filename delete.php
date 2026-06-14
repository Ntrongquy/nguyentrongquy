<?php
include "cornect_db.php";


if (!isset($_GET['id'])) {

    die("Thiếu ID");

}

$id = $_GET['id'];


$sql_check = "SELECT * FROM nguoidung WHERE id = '$id'";
$result_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result_check) == 0) {

    die("Người dùng không tồn tại");

}



$sql_delete = "DELETE FROM nguoidung WHERE id = '$id'";

if (mysqli_query($conn, $sql_delete)) {

    header("Location: quanlynguoidung.php");
    exit();

} else {

    echo "Lỗi: " . mysqli_error($conn);

}
?>
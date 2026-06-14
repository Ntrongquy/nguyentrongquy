<?php
$conn = new mysqli("localhost", "root", "", "ban_may_doc_sach");
if ($conn->connect_error) die("Kết nối lỗi: " . $conn->connect_error);
$conn->set_charset("utf8mb4");
?>
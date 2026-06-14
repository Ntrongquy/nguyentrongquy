-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 14, 2026 at 01:18 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ban_may_doc_sach`
--

-- --------------------------------------------------------

--
-- Table structure for table `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `id` int(11) NOT NULL,
  `don_hang_id` int(11) NOT NULL,
  `san_pham_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL DEFAULT 1,
  `gia_ban` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `danhmuc`
--

CREATE TABLE `danhmuc` (
  `id` int(11) NOT NULL,
  `ten_danh_muc` varchar(100) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `danhmuc`
--

INSERT INTO `danhmuc` (`id`, `ten_danh_muc`, `mo_ta`, `slug`) VALUES
(6, 'Nike', 'Giày thể thao Nike', 'nike'),
(7, 'Adidas', 'Giày thể thao Adidas', 'adidas'),
(8, 'Vans', 'Giày Vans', 'vans'),
(9, 'Converse', 'Giày Converse', 'converse'),
(10, 'Puma', 'Giày Puma', 'puma');

-- --------------------------------------------------------

--
-- Table structure for table `donhang`
--

CREATE TABLE `donhang` (
  `id` int(11) NOT NULL,
  `khach_hang_id` int(11) DEFAULT NULL,
  `nhan_vien_id` int(11) DEFAULT NULL,
  `ngay_dat` datetime DEFAULT current_timestamp(),
  `tong_tien` decimal(15,2) DEFAULT NULL,
  `trang_thai_don_hang` enum('Mới','Đã xác nhận','Đang giao','Hoàn tất','Hủy') DEFAULT 'Mới',
  `dia_chi_giao_hang` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `khachhang`
--

CREATE TABLE `khachhang` (
  `id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) DEFAULT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `sdt` varchar(15) DEFAULT NULL,
  `dia_chi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `khachhang`
--

INSERT INTO `khachhang` (`id`, `nguoi_dung_id`, `ho_ten`, `email`, `sdt`, `dia_chi`) VALUES
(2, 29, 'nguyenthanhduy', 'nguyenthanhduy@gmail.com', '', 'Chưa cập nhật'),
(3, 30, 'Trọng quý Nguyễn', 'quy2005@gmail.com', '', 'Chưa cập nhật');

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung`
--

CREATE TABLE `nguoidung` (
  `id` int(11) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `vai_tro` enum('Admin','Staff','Customer') DEFAULT 'Customer',
  `trang_thai` tinyint(1) DEFAULT 1,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nguoidung`
--

INSERT INTO `nguoidung` (`id`, `ten_dang_nhap`, `mat_khau`, `email`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES
(1, 'nguyenvan_a', 'hashed_pass_1', 'a.nguyen@gmail.com', '', 0, '2024-01-09 17:00:00'),
(2, 'tran_thi_b', 'hashed_pass_2', 'b.tran@gmail.com', '', 0, '2024-01-11 17:00:00'),
(3, 'le_hoang_c', 'hashed_pass_3', 'c.le@gmail.com', '', 0, '2024-01-31 17:00:00'),
(4, 'admin_duy', 'hashed_pass_4', 'duy.nv@shop.com', '', 0, '2023-11-30 17:00:00'),
(5, 'sale_huong', 'hashed_pass_5', 'huong.sale@shop.com', '', 0, '2023-12-14 17:00:00'),
(6, 'admin', 'password123', 'admin@shop.com', 'Admin', 1, '2026-05-12 07:19:28'),
(7, 'nhanvien1', 'password123', 'nv1@shop.com', 'Staff', 1, '2026-05-12 07:19:28'),
(8, 'khachhang1', 'password123', 'kh1@gmail.com', 'Customer', 1, '2026-05-12 07:19:28'),
(10, '', '12345', 'nguyentrongquy@gmail.com', 'Admin', 1, '2026-06-14 02:54:11'),
(29, 'nguyenthanhduy', '123', 'nguyenthanhduy@gmail.com', '', 1, '2026-06-14 10:48:55'),
(30, 'quy2005', '12345', 'quy2005@gmail.com', '', 1, '2026-06-14 10:50:51');

-- --------------------------------------------------------

--
-- Table structure for table `nhanvien`
--

CREATE TABLE `nhanvien` (
  `id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) DEFAULT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `chuc_vu` varchar(50) DEFAULT NULL,
  `sdt` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sanpham`
--

CREATE TABLE `sanpham` (
  `id` int(11) NOT NULL,
  `danh_muc_id` int(11) DEFAULT NULL,
  `ten_sp` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `gia_goc` decimal(12,2) NOT NULL,
  `gia_khuyen_mai` decimal(12,2) DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `so_luong_ton` int(11) DEFAULT 0,
  `mo_ta_chi_tiet` text DEFAULT NULL,
  `trang_thai` enum('DangBan','NgungBan') DEFAULT 'DangBan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sanpham`
--

INSERT INTO `sanpham` (`id`, `danh_muc_id`, `ten_sp`, `slug`, `gia_goc`, `gia_khuyen_mai`, `hinh_anh`, `so_luong_ton`, `mo_ta_chi_tiet`, `trang_thai`) VALUES
(23, 6, 'Online Sneaker Store ', 'NIKE', 1000000.00, NULL, 'Q.jpg', 1, 'The Nike Killshot 2 Leather Baroque Brown Light British Tan Sesame Cacao Wow dresses the classic Killshot 2 silhouette in various shades of neutral brown for a retro look.\r\n\r\nAdding a sophisticated touch, premium leather replaces mesh on the upper, complementing the soft suede mudguard, heel counter, and eyelets. The base comes in Baroque Brown, while chocolatey Cacao Wow appears on the laces, mudguard, eyelets, Swoosh logos, and tongue. Providing an extra shade of brown, the heel counter and leather heel tab showcase Light British Tan. The suede and leather are designed to wear in over time, while the rubber outsole contributes to the sneaker’s vintage aesthetic.', 'DangBan'),
(24, 6, 'Nike Pegasus 41 - Gunsmoke', '1', 1200000.00, NULL, 'W.jpg', 2, 'Springy foam plus snappy Air Zoom units equals our most energised ride.\r\n\r\nResponsive cushioning in the Pegasus provides an energised ride for everyday road running. Experience lighter-weight energy return with dual Air Zoom units and a ReactX foam midsole. Plus, improved engineered mesh on the upper decreases weight and increases breathability.', 'DangBan'),
(25, 7, 'Samba OG', '112', 150000.00, NULL, 'E.avif', 1, 'Ra đời trên sân bóng, giày Samba là biểu tượng kinh điển của phong cách đường phố. Phiên bản này trung thành với di sản, thể hiện qua thân giày bằng da mềm, dáng thấp, nhã nhặn, các chi tiết phủ ngoài bằng da lộn và đế gum, biến đôi giày trở thành item không thể thiếu trong tủ đồ của tất cả mọi người - cả trong và ngoài sân cỏ.', 'DangBan'),
(26, 7, 'BW ARMY', '11', 300000.00, NULL, 'R.avif', 1, 'Các chi tiết phủ bằng da lộn và lớp lót da mang lại cảm giác cao cấp, trong khi đế ngoài cao su đảm bảo độ bền và lực bám vượt trội. Thiết kế Dây buộc mang lại sự vừa vặn chắc chắn.', 'DangBan'),
(27, 8, 'sneaker vải canvas', '11111', 200000.00, NULL, 'T.jpg', 2, 'Mã sản phẩm: 1010SNK0071\r\nLoại sản phẩm: Giày Sneaker\r\nLoại mũi: Bít mũi tròn\r\nChất liệu: Canvas\r\nKiểu giày: Sneakers\r\nPhù hợp sử dụng: Đi chơi, đi làm, đi học', 'DangBan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `don_hang_id` (`don_hang_id`),
  ADD KEY `san_pham_id` (`san_pham_id`);

--
-- Indexes for table `danhmuc`
--
ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `khach_hang_id` (`khach_hang_id`),
  ADD KEY `nhan_vien_id` (`nhan_vien_id`);

--
-- Indexes for table `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Indexes for table `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Indexes for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `danh_muc_id` (`danh_muc_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `donhang`
--
ALTER TABLE `donhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `chitietdonhang_ibfk_1` FOREIGN KEY (`don_hang_id`) REFERENCES `donhang` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chitietdonhang_ibfk_2` FOREIGN KEY (`san_pham_id`) REFERENCES `sanpham` (`id`);

--
-- Constraints for table `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`khach_hang_id`) REFERENCES `khachhang` (`id`),
  ADD CONSTRAINT `donhang_ibfk_2` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhanvien` (`id`);

--
-- Constraints for table `khachhang`
--
ALTER TABLE `khachhang`
  ADD CONSTRAINT `khachhang_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoidung` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD CONSTRAINT `nhanvien_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `sanpham_ibfk_1` FOREIGN KEY (`danh_muc_id`) REFERENCES `danhmuc` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

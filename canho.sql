-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: sql200.byethost24.com
-- Thời gian đã tạo: Th6 04, 2024 lúc 03:15 AM
-- Phiên bản máy phục vụ: 10.4.17-MariaDB
-- Phiên bản PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `b24_36541277_quanlycanho`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `canho`
--

CREATE TABLE `canho` (
  `id` int(11) NOT NULL,
  `loaicanho` varchar(30) NOT NULL,
  `hinhanh` varchar(50) NOT NULL,
  `hinh1` varchar(100) NOT NULL,
  `hinh2` varchar(100) NOT NULL,
  `hinh3` varchar(100) NOT NULL,
  `hinh4` varchar(100) NOT NULL,
  `tinhtrang` varchar(30) NOT NULL,
  `gia` varchar(30) NOT NULL,
  `vitri` varchar(100) NOT NULL,
  `kcach` varchar(20) NOT NULL,
  `thoigian` varchar(20) NOT NULL,
  `dientich` varchar(20) NOT NULL,
  `mota1` varchar(300) NOT NULL,
  `mota2` varchar(300) NOT NULL,
  `mota3` varchar(300) NOT NULL,
  `mota4` varchar(300) NOT NULL,
  `mota5` varchar(300) NOT NULL,
  `thucung` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `canho`
--

INSERT INTO `canho` (`id`, `loaicanho`, `hinhanh`, `hinh1`, `hinh2`, `hinh3`, `hinh4`, `tinhtrang`, `gia`, `vitri`, `kcach`, `thoigian`, `dientich`, `mota1`, `mota2`, `mota3`, `mota4`, `mota5`, `thucung`) VALUES
(1, '1 phòng ngủ', 'index1.1.svg', '1.1.jpg', '2.1.1.jpg', '3.1.1.jpg', '4.1.1.jpg', 'Trống', '17.500.000', 'Mỹ An,Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '65', 'Đầy đủ nội thất sang trọng, có ban công view biển.', '2 nhà vệ sinh và 1 phòng ngủ rộng rãi.', 'Dọn phòng miễn phí 3 ngày/lần.', 'Miễn phí sử dụng bể bơi tại địa phương.', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Cho phép'),
(2, '2 phòng ngủ', 'index2.svg', '1.2.jpg', '2.2.jpg', '3.2.jpg', '4.2.jpg', 'Đã thuê', '27.000.000', 'Gần biển Mỹ Khê, Sơn Trà, Đà Nẵng', '03 01 3.5 02', '06 02 07 03', '80', 'Đầy đủ nội thất, có giặt sấy riêng, tủ lạnh, bếp rộng rãi, có sofa ở phòng khách.', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Dọn phòng hằng tuần.', 'Ngay gần biển Mỹ Khê, khu yên tĩnh.', 'Thanh toán linh hoạt.', 'Không cho phép'),
(3, '1 phòng ngủ', 'index3.SVG', '1.3.jpg', '2.3.jpg', '3.3.jpg', '4.3.jpg', 'Đã thuê', '9.500.000', 'Gần cầu Trần Thị Lý, Sơn Trà, Đà Nẵng', '04 3.1 3.7 04 ', '08 06 07 08 ', '40', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Có ban công rộng rãi, view đẹp.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Thanh toán linh hoạt', 'Ưu tiên hợp đồng dài hạn', 'Không cho phép'),
(4, 'Studio', 'index4.svg', '1.4.jpg', '2.4.jpg', '3.4.jpg', '4.4.jpg', 'Trống', '6.000.000', 'Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '40', 'Đầy đủ nội thất, miễn phí wifi, dọn phòng..', 'Camera an ninh 24/24, khu phố văn minh.', 'Bãi biển cách chỉ 5p đi bộ.', 'Phòng rộng rãi, thoáng mát.', 'Điện 3.800kwh, nước 50.000/người', 'Cho phép'),
(5, '1 phòng ngủ', 'index5.svg', '1.5.jpg', '2.5.jpg', '3.5.jpg', '4.5.jpg', 'Trống', 'Liên hệ', 'An Đồn, Sơn Trà, Đà Nẵng', '03 04 01 2.6', '07 08 01 06', '45', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Dọn phòng miễn phí 3 ngày/lần.', 'Có ban công rộng rãi, view đẹp.', 'Ưu tiên hợp đồng dài hạn', 'Không cho phép'),
(6, '2 phòng ngủ', 'index6.svg', '1.6.jpg', '2.6.jpg', '3.6.jpg', '4.6.jpg', 'Đã thuê', '8.500.000', 'Gần biển Mỹ Khê, Sơn Trà, Đà Nẵng', '03 01 3.5 02', '06 02 07 03', '65', 'Đầy đủ tiện nghi, tủ lạnh, máy giặt, đồ dùng bếp,...', 'Ngay khu yên tĩnh', 'Dọn phòng. thay ga gối 2 lần/tuần, ', 'Có thang máy, wifi, camera an ninh.', 'Ban công, cửa sổ thoáng mát.', 'Không cho phép'),
(7, 'Studio, 2 phòng ngủ', 'index7.svg', '1.7.jpg', '2.7.jpg', '3.7.jpg', '4.7.jpg', 'Trống', 'Liên hệ', 'Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '50', 'Đầy đủ nội thất, miễn phí wifi, dọn phòng..', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Thanh toán linh hoạt.', 'Có ban công rộng rãi, view đẹp.', 'Dọn phòng. thay ga gối 2 lần/tuần, ', 'Cho phép'),
(8, '1 phòng ngủ', 'index8.svg', '1.8.jpg', '2.8.jpg', '3.8.jpg', '4.8.jpg', 'Trống', '6.500.000', 'Lê Văn Hiến, Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '50', 'Đầy đủ nội thất sang trọng, có ban công view đẹp.', 'Camera an ninh 24/24, khu phố văn minh.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Dọn phòng miễn phí 3 ngày/lần.', 'Phòng rộng rãi, thoáng mát.', 'Không cho phép'),
(9, '1 phòng ngủ', 'index9.svg', '1.9.jpg', '2.9.jpg', '3.9.jpg', '4.9.jpg', 'Đã thuê', '9.000.000', 'Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '45', 'Đầy đủ nội thất, miễn phí wifi, dọn phòng..', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Phòng rộng rãi, thoáng mát.', 'Thanh toán linh hoạt.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Cho phép'),
(10, '1 phòng ngủ', 'index10.svg', '1.10.jpg', '2.10.svg', '3.10.jpg', '4.10.jpg', 'Trống', '8.500.000', 'Mỹ An, Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '55', 'Đầy đủ nội thất sang trọng, có ban công view biển.', 'Camera an ninh 24/24, khu phố văn minh.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Dọn phòng miễn phí 3 ngày/lần.', 'Phòng rộng rãi, thoáng mát.', 'Cho phép'),
(11, 'Studio', 'index11.svg', '1.11.jpg', '2.11.jpg', '3.11.jpg', '4.11.jpg', 'Đã thuê', '4.700.000', 'Mỹ An, Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '70', 'Đầy đủ nội thất, miễn phí wifi, dọn phòng..', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Phòng rộng rãi, thoáng mát.', 'Có thang máy, wifi, camera an ninh.', 'Không cho phép'),
(12, 'Studio', 'index12.svg', '1.12.jpg', '2.12.jpg', '3.12.jpg', '4.12.jpg', 'Trống', '6.500.000', 'Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '50', 'Đầy đủ nội thất sang trọng, có ban công view đẹp.', 'Có thang máy, wifi, camera an ninh.', 'Phòng rộng rãi, thoáng mát.', 'Ban công, cửa sổ thoáng mát.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Không cho phép'),
(13, 'Studio', 'index13.svg', '1.13.jpg', '2.13.jpg', '3.13.jpg', '4.13.jpg', 'Đã thuê', '6.000.000', 'Mỹ An, Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '65', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Camera an ninh 24/24, khu phố văn minh.', 'Có thang máy, wifi, camera an ninh.', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Thanh toán linh hoạt.', 'Cho phép'),
(14, 'Studio', 'index14.svg', '1.14.jpg', '2.14.jpg', '3.14.jpg', '4.14.jpg', 'Đã thuê', '9.000.000', 'Mỹ An, Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '75', 'Đầy đủ nội thất sang trọng, có ban công view đẹp.', 'Phòng rộng rãi, thoáng mát.', 'Thanh toán linh hoạt.', 'Dọn phòng miễn phí 3 ngày/lần.', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Cho phép'),
(15, '1 phòng ngủ', 'index15..svg', '1.15.jpg', '2.15.jpg', '3.15.jpg', '4.15.jpg', 'Trống', '12.000.000', 'Gần biển Mỹ Khê, Sơn Trà, Đà Nẵng', '03 01 3.5 02', '06 06 07 08', '55', 'Đầy đủ nội thất, miễn phí wifi, dọn phòng..', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Ban công, cửa sổ thoáng mát.', 'Thanh toán linh hoạt.', 'Không cho phép'),
(16, '1 phòng ngủ', 'index16...svg', '1.16.jpg', '2.16.jpg', '3.16.jpg', '4.16.jpg', 'Trống', '5.500.000', 'Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '50', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Camera an ninh 24/24, khu phố văn minh.', 'Có thang máy, wifi, camera an ninh.', 'Thanh toán linh hoạt.', 'Ban công, cửa sổ thoáng mát.', 'Cho phép'),
(17, 'Studio', 'index17.svg', '1.17.jpg', '2.17.jpg', '3.17.jpg', '4.17.jpg', 'Trống', '7.000.000', 'Mỹ An, Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '45', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Có thang máy, wifi, camera an ninh.', 'Ban công, cửa sổ thoáng mát.', 'Cho phép'),
(18, 'Studio', 'index18.svg', '1.18.jpg', '2.18.jpg', '3.18.jpg', '4.18.jpg', 'Trống', '8.500.000', 'Phạm Văn Đồng, Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '50', 'Đầy đủ nội thất sang trọng, có ban công view đẹp.', 'Phòng rộng rãi, thoáng mát.', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Dọn phòng miễn phí 3 ngày/lần.', 'Thanh toán linh hoạt.', 'Không cho phép'),
(19, '1 phòng ngủ', 'index19...svg', '1.19.jpg', '2.19.jpg', '3.19.jpg', '4.19.jpg', 'Đã thuê', '5.500.000', 'Mỹ An, Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '50', 'Đầy đủ nội thất, miễn phí wifi, dọn phòng..', 'Có thang máy, wifi, camera an ninh.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', '', 'Cho phép'),
(20, '1 phòng ngủ', 'index20.svg', '1.20.jpg', '2.20.jpg', '3.20.jpg', '4.20.jpg', 'Đã thuê', 'Liên hệ', 'Mỹ An, Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '70', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Camera an ninh 24/24, khu phố văn minh.', 'Có thang máy, wifi, camera an ninh.', 'Thanh toán linh hoạt.', 'Ban công, cửa sổ thoáng mát.', 'Không cho phép'),
(21, 'Studio', 'index21.svg', '1.21.jpg', '2.21.jpg', '3.21.jpg', '4.21.jpg', 'Trống', '5.600.000', 'Đường 30 tháng 4, Hải Châu, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '60', 'Đầy đủ nội thất sang trọng, có ban công view đẹp.', 'Có thang máy, wifi, camera an ninh.', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Ban công, cửa sổ thoáng mát.', 'Thanh toán linh hoạt.', 'Cho phép'),
(22, '1 phòng ngủ', 'index22..svg', '1.22.jpg', '2.22.jpg', '3.22.jpg', '4.22.jpg', 'Trống', '13.000.000', 'Mỹ An, Ngũ Hành Sơn, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '55', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Ban công, cửa sổ thoáng mát.', 'Thanh toán linh hoạt.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Không cho phép'),
(23, '1 phòng ngủ', 'index23..svg', '1.23.jpg', '2.23.jpg', '3.23.jpg', '4.23.jpg', 'Trống', 'Liên hệ', 'Phạm Văn Đồng, Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '50', 'Đầy đủ nội thất, miễn phí wifi, dọn phòng..', 'Camera an ninh 24/24, khu phố văn minh.', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Phòng rộng rãi, thoáng mát.', 'Có thang máy, wifi, camera an ninh.', 'Cho phép'),
(24, '1 phòng ngủ', 'index24..svg', '1.24.jpg', '2.24.jpg', '3.24.jpg', '4.24.jpg', 'Trống', '9.000.000', 'Lý Tự Trọng, Hải Châu, Đà Nẵng', '5.1 01 4.7 2.6', '10 03 08 06', '45', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Camera an ninh 24/24, khu phố văn minh.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Ban công, cửa sổ thoáng mát.', 'Thanh toán linh hoạt.', 'Không cho phép'),
(25, 'Studio', 'index25..svg', '1.25.jpg', '2.25.jpg', '3.25.jpg', '4.25.jpg', 'Trống', '6.000.000', 'Phạm Văn Đồng, Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '60', 'Đầy đủ nội thất sang trọng, có ban công view đẹp.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Dọn phòng miễn phí 3 ngày/lần.', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Cho phép'),
(26, '2 phòng ngủ', 'index26..svg', '1.26.jpg', '2.26.jpg', '3.26.jpg', '4.26.jpg', 'Trống', 'Liên hệ', 'Hà Bổng, Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '65', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Ban công, cửa sổ thoáng mát.', 'Dọn phòng miễn phí 3 ngày/lần.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Cho phép'),
(27, 'Studio, 1 phòng ngủ', 'index27..svg', '1.27.jpg', '2.27.jpg', '3.27.jpg', '4.27.jpg', 'Trống', 'Liên hệ', 'Gần biển Mỹ Khê, Sơn Trà, Đà Nẵng', '03 01 3.5 02', '06 02 07 03', '50', 'Đầy đủ nội thất, miễn phí wifi, dọn phòng..', 'Phòng rộng rãi, thoáng mát.', 'Ban công, cửa sổ thoáng mát.', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Cho phép'),
(28, '1 phòng ngủ', 'index28..svg', '1.28.jpg', '2.28.jpg', '3.28.jpg', '4.28.jpg', 'Đã thuê', 'Liên hệ', 'Chính Hữu, Sơn Trà, Đà Nẵng', '03 3.1 3.5 04', '06 06 07 08', '40', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Phòng rộng rãi, thoáng mát.', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Cho phép'),
(29, 'Studio', 'index29.svg', '1.29.jpg', '2.29.jpg', '3.29.jpg', '4.29.jpg', 'Trống', '9.000.000', 'Mỹ An, Ngũ Hành Sơn, Đà Nẵng', '03 3.1 3.5 04', '10 03 08 06', '55', 'Đầy đủ nội thất, máy giặt riêng, tủ quần áo, sofa...', 'Camera an ninh 24/24, khu phố văn minh.', 'Ban công, cửa sổ thoáng mát.', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Gần siêu thị, gần sông, ngay khi tiện ích', 'Không cho phép'),
(30, '2 phòng ngủ', 'index30.svg', '1.30.jpg', '2.30.jpg', '3.30.jpg', '4.30.jpg', 'Trống', '7.500.000', 'Gần biển Mỹ Khê, Sơn Trà, Đà Nẵng', '03 01 3.5 02', '06 02 07 03', '75', 'Đầy đủ nội thất sang trọng, có ban công view đẹp.', 'Có phòng gym, có ban công lớn, rộng, thang máy.', 'Phòng rộng rãi, thoáng mát.', 'Khách sạn miễn phí giặt là 3 lần/tuần, mỗi lần không quá 4kg, nếu vượt đơn giá tăng 15k/kg, sẽ nhận và giao đồ tại phòng cho khách.', 'Dọn phòng miễn phí 3 ngày/lần.', 'Cho phép');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `canho`
--
ALTER TABLE `canho`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `canho`
--
ALTER TABLE `canho`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

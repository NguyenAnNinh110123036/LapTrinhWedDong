-- =========================================================
-- 222_online_shop.sql - CSDL cho đề 111 (tìm kiếm sách) và đề 222 (đơn hàng)
-- Cách import: phpMyAdmin > Import > chọn file này
-- (file tự tạo CSDL online_shop_222, không ảnh hưởng CSDL online_shop cũ)
-- =========================================================

DROP DATABASE IF EXISTS `online_shop_222`;
CREATE DATABASE `online_shop_222` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `online_shop_222`;

-- ---------- Loại sách ----------
CREATE TABLE `loai_sach` (
  `maloai`  varchar(5)   NOT NULL,
  `tenloai` varchar(100) NOT NULL,
  PRIMARY KEY (`maloai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `loai_sach` (`maloai`, `tenloai`) VALUES
('ML001', 'Du lịch'),
('ML002', 'Xây dựng'),
('ML003', 'Công nghệ thông tin'),
('ML004', 'Văn học'),
('ML005', 'Phát triển bản thân');

-- ---------- Gian hàng ----------
CREATE TABLE `gian_hang` (
  `magh`     varchar(5)   NOT NULL,
  `tengh`    varchar(100) NOT NULL,
  `taikhoan` varchar(20)  NOT NULL,          -- tài khoản đăng nhập của chủ gian hàng
  `matkhau`  varchar(255) NOT NULL,          -- mật khẩu đã băm (password_hash)
  PRIMARY KEY (`magh`),
  UNIQUE KEY `taikhoan` (`taikhoan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mật khẩu của cả 4 tài khoản: 123456
INSERT INTO `gian_hang` (`magh`, `tengh`, `taikhoan`, `matkhau`) VALUES
('GH001', 'Nhà sách Tri Thức', 'tritue',  '$2y$10$0eWR5scTHH5XnJEiQnSL4uSB89FmqXryzh8ppvPJ.nTGWTQMqEAqi'),
('GH002', 'Sách Hay Online',   'sachhay', '$2y$10$0eWR5scTHH5XnJEiQnSL4uSB89FmqXryzh8ppvPJ.nTGWTQMqEAqi'),
('GH003', 'Hiệu sách Victor',  'victor',  '$2y$10$0eWR5scTHH5XnJEiQnSL4uSB89FmqXryzh8ppvPJ.nTGWTQMqEAqi'),
('GH004', 'Kho sách Bình Dân', 'binhdan', '$2y$10$0eWR5scTHH5XnJEiQnSL4uSB89FmqXryzh8ppvPJ.nTGWTQMqEAqi');

-- ---------- Sách ----------
CREATE TABLE `sach` (
  `idsach`   int(11)      NOT NULL AUTO_INCREMENT,
  `tensach`  varchar(100) NOT NULL,
  `tacgia`   varchar(100) NOT NULL,
  `dongia`   int(11)      NOT NULL,
  `soluong`  int(11)      NOT NULL DEFAULT 0,
  `hinhsach` text         NOT NULL,
  `maloai`   varchar(5)   NOT NULL,
  `magh`     varchar(5)   NOT NULL,
  PRIMARY KEY (`idsach`),
  KEY `maloai` (`maloai`),
  KEY `magh` (`magh`),
  CONSTRAINT `sach_ibfk_1` FOREIGN KEY (`maloai`) REFERENCES `loai_sach` (`maloai`),
  CONSTRAINT `sach_ibfk_2` FOREIGN KEY (`magh`)   REFERENCES `gian_hang` (`magh`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sach` (`tensach`, `tacgia`, `dongia`, `soluong`, `hinhsach`, `maloai`, `magh`) VALUES
('Một vòng quanh châu Á',                'Nhiều tác giả',        85000, 12, 'hinhanh/136452.jpg', 'ML001', 'GH001'),
('Du lịch thế giới - Châu Á',            'Nhiều tác giả',        92000,  8, 'hinhanh/139075.jpg', 'ML001', 'GH002'),
('Du lịch thế giới - Châu Âu',           'Nhiều tác giả',        95000,  0, 'hinhanh/139076.jpg', 'ML001', 'GH002'),
('Các phương pháp thi công xây dựng',    'Nguyễn Văn Thi',      135000,  5, 'hinhanh/143801.jpg', 'ML002', 'GH003'),
('Một đời bất tuyệt',                    'Nguyễn Tường Bách',    68000, 20, 'hinhanh/144220.jpg', 'ML004', 'GH001'),
('Các mẹo hay khi sử dụng máy tính',     'Phan Hoàng Nam',       59000, 15, 'hinhanh/144337.jpg', 'ML003', 'GH004'),
('Tin học văn phòng Windows XP',         'Nhiều tác giả',        72000,  3, 'hinhanh/144343.jpg', 'ML003', 'GH004'),
('Vượt qua thử thách',                   'Nhiều tác giả',        54000, 25, 'hinhanh/144349.jpg', 'ML005', 'GH003'),
('Tự học JavaScript',                    'Phan Anh Tuấn',       110000,  9, 'hinhanh/144571.jpg', 'ML003', 'GH001'),
('Kỹ thuật số - Flip-flop, thanh ghi, bộ đếm', 'Nguyễn Hữu Phương', 125000, 0, 'hinhanh/73900.jpg', 'ML003', 'GH002');

-- ---------- Đơn hàng (đề 222) ----------
-- trangthai: cho_xac_nhan | dang_giao | da_giao | da_huy
CREATE TABLE `don_hang` (
  `madh`      int(11)      NOT NULL AUTO_INCREMENT,
  `hoten_kh`  varchar(100) NOT NULL,
  `ngaydat`   date         NOT NULL,
  `diachi`    varchar(255) NOT NULL,
  `trangthai` varchar(20)  NOT NULL DEFAULT 'cho_xac_nhan',
  PRIMARY KEY (`madh`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mỗi dòng = 1 cuốn sách trong đơn; dongia lưu giá tại thời điểm mua
CREATE TABLE `chi_tiet_don_hang` (
  `madh`     int(11) NOT NULL,
  `idsach`   int(11) NOT NULL,
  `soluong`  int(11) NOT NULL,
  `dongia`   int(11) NOT NULL,
  PRIMARY KEY (`madh`, `idsach`),
  KEY `idsach` (`idsach`),
  CONSTRAINT `ct_ibfk_1` FOREIGN KEY (`madh`)   REFERENCES `don_hang` (`madh`),
  CONSTRAINT `ct_ibfk_2` FOREIGN KEY (`idsach`) REFERENCES `sach` (`idsach`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `don_hang` (`madh`, `hoten_kh`, `ngaydat`, `diachi`, `trangthai`) VALUES
(1, 'Trần Minh Anh',   '2026-12-01', '12 Lê Lợi, Quận 1, TP. Hồ Chí Minh',   'cho_xac_nhan'),
(2, 'Lê Thu Hà',       '2026-12-03', '45 Nguyễn Trãi, Thanh Xuân, Hà Nội',   'dang_giao'),
(3, 'Phạm Quốc Bảo',   '2026-12-05', '8 Trần Phú, Hải Châu, Đà Nẵng',        'da_giao'),
(4, 'Nguyễn Thị Lan',  '2026-12-10', '99 Hùng Vương, Ninh Kiều, Cần Thơ',    'cho_xac_nhan'),
(5, 'Võ Hoàng Nam',    '2026-12-15', '3 Pasteur, Quận 3, TP. Hồ Chí Minh',   'da_huy'),
(6, 'Đặng Gia Hân',    '2026-12-20', '27 Lý Thường Kiệt, TP. Huế',           'cho_xac_nhan');

INSERT INTO `chi_tiet_don_hang` (`madh`, `idsach`, `soluong`, `dongia`) VALUES
(1, 1, 2,  85000), (1, 9, 1, 110000), (1, 6, 1, 59000),
(2, 5, 1,  68000), (2, 2, 1,  92000),
(3, 4, 1, 135000), (3, 8, 3,  54000),
(4, 9, 2, 110000), (4, 10, 1, 125000),
(5, 7, 1,  72000), (5, 3, 1,  95000),
(6, 1, 1,  85000), (6, 5, 2,  68000), (6, 8, 1, 54000);

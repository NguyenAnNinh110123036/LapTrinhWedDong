<?php
// Đăng xuất chủ gian hàng: xóa thông tin gian hàng khỏi session rồi về trang đăng nhập.
include_once __DIR__ . '/includes/111_functions.php';

unset($_SESSION['magh'], $_SESSION['tengh']);
chuyenTrang('222_dangnhap.php', 'Bạn đã đăng xuất.', 'ok');

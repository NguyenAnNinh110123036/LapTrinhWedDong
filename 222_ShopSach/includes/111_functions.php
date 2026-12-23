<?php
// Các hàm tiện ích dùng chung
include_once __DIR__ . '/111_cauhinh.php';

// Luôn bật session (dùng cho đăng nhập chủ gian hàng và thông báo)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Lưu thông báo vào session rồi chuyển trang
function chuyenTrang($url, $noiDung = '', $loai = 'loi')
{
    if ($noiDung !== '') {
        $_SESSION['thongbao'] = array($loai, $noiDung);
    }
    header('Location: ' . $url);
    exit();
}

// Hiển thị thông báo (chỉ hiện 1 lần) - được gọi trong 111_header.php
function hienThongBao()
{
    if (!empty($_SESSION['thongbao'])) {
        list($loai, $nd) = $_SESSION['thongbao'];
        unset($_SESSION['thongbao']);
        echo '<div class="thongbao thongbao-' . ($loai === 'ok' ? 'ok' : 'loi') . '">' . e($nd) . '</div>';
    }
}

// Chống XSS khi in dữ liệu ra HTML
function e($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Lấy tham số GET dạng chuỗi (đã trim), không có thì trả về chuỗi rỗng
function layGet($key)
{
    return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : '';
}

// 85000 -> "85.000 đ"
function dinhDangGia($gia)
{
    return number_format($gia, 0, ',', '.') . ' đ';
}

// Tạo đường dẫn giữ nguyên bộ lọc hiện tại và đổi sang trang $trang
function duongDanTrang($boLoc, $trang)
{
    return '111_index.php?' . http_build_query(array_merge($boLoc, array('trang' => $trang)));
}

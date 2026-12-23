<?php
// Đăng nhập / phân quyền cho chủ gian hàng
include_once __DIR__ . '/111_functions.php';
include_once __DIR__ . '/111_truyvan.php';

function laChuGianHang()
{
    return isset($_SESSION['magh']);
}

// Bắt buộc đã đăng nhập, nếu chưa thì chuyển tới trang đăng nhập
function yeuCauChuGianHang()
{
    if (!laChuGianHang()) {
        chuyenTrang('222_dangnhap.php', 'Vui lòng đăng nhập bằng tài khoản chủ gian hàng.');
    }
}

// Kiểm tra tài khoản; đúng thì lưu thông tin gian hàng vào session
function dangNhapGianHang($kn, $taiKhoan, $matKhau)
{
    $kq = chayTruyVan($kn, 'SELECT magh, tengh, matkhau FROM gian_hang WHERE taikhoan = ?', 's', array($taiKhoan));
    $gh = mysqli_fetch_assoc($kq);

    if (!$gh || !password_verify($matKhau, $gh['matkhau'])) {
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['magh']  = $gh['magh'];
    $_SESSION['tengh'] = $gh['tengh'];
    return true;
}

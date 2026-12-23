<?php
// Xử lý form cập nhật trạng thái đơn hàng (gửi từ 222_donhang.php)
include_once __DIR__ . '/111_ketnoi.php';
include_once __DIR__ . '/includes/222_taikhoan.php';
include_once __DIR__ . '/includes/222_truyvan.php';

yeuCauChuGianHang();   // chưa đăng nhập thì chuyển về trang đăng nhập

// 1. Đọc dữ liệu form: mã đơn, trạng thái mới, bộ lọc đang xem (để quay lại đúng chỗ)

$madh      = isset($_POST['madh']) ? (int)$_POST['madh'] : 0;
$trangThai = isset($_POST['trangthai']) && is_string($_POST['trangthai']) ? $_POST['trangthai'] : '';
$quayLai   = isset($_POST['loc']) && array_key_exists($_POST['loc'], TRANG_THAI_DON)
           ? '222_donhang.php?loc=' . $_POST['loc'] : '222_donhang.php';

// 2. Kiểm tra trạng thái gửi lên có nằm trong danh sách cho phép không
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !array_key_exists($trangThai, TRANG_THAI_DON)) {
    chuyenTrang($quayLai, 'Dữ liệu không hợp lệ!');
}
// 3. Chỉ được sửa đơn có sách của gian hàng mình
if (!donThuocGianHang($kn, $madh, $_SESSION['magh'])) {
    chuyenTrang($quayLai, 'Bạn không có quyền cập nhật đơn hàng này!');
}

// 4. Lưu vào CSDL rồi quay lại trang đơn hàng kèm thông báo
capNhatTrangThai($kn, $madh, $trangThai);
chuyenTrang($quayLai, 'Đã cập nhật đơn #' . $madh . ' thành "' . TRANG_THAI_DON[$trangThai] . '".', 'ok');

<?php
// Truy vấn đơn hàng của một gian hàng (chủ gian hàng chỉ thấy các sách thuộc gian hàng mình).
include_once __DIR__ . '/111_truyvan.php';

// Trạng thái đơn: khóa lưu trong CSDL => nhãn hiển thị
const TRANG_THAI_DON = array(
    'cho_xac_nhan' => 'Chờ xác nhận',
    'dang_giao'    => 'Đang giao',
    'da_giao'      => 'Đã giao',
    'da_huy'       => 'Đã hủy',
);

/*
 * Lấy các đơn có chứa sách của gian hàng $magh (lọc thêm theo trạng thái nếu có).
 * Trả về mảng đơn, mỗi đơn có: thông tin khách + 'dong' (các sách của gian hàng trong đơn) + 'tong'.
 */
function dsDonHang($kn, $magh, $trangThai = '')
{
    $sql = "SELECT d.madh, d.hoten_kh, d.ngaydat, d.diachi, d.trangthai,
                   s.tensach, s.hinhsach, c.soluong, c.dongia
            FROM don_hang d
            JOIN chi_tiet_don_hang c ON c.madh   = d.madh
            JOIN sach s              ON s.idsach = c.idsach
            WHERE s.magh = ?";
    $kieu   = 's';
    $thamSo = array($magh);

    if ($trangThai !== '') {
        $sql      .= ' AND d.trangthai = ?';
        $kieu     .= 's';
        $thamSo[]  = $trangThai;
    }
    $sql .= ' ORDER BY d.ngaydat DESC, d.madh DESC, s.tensach';

    $dsDon = array();
    $kq = chayTruyVan($kn, $sql, $kieu, $thamSo);
    while ($r = mysqli_fetch_assoc($kq)) {
        $id = $r['madh'];
        if (!isset($dsDon[$id])) {
            $dsDon[$id] = array(
                'madh'      => $id,
                'hoten_kh'  => $r['hoten_kh'],
                'ngaydat'   => $r['ngaydat'],
                'diachi'    => $r['diachi'],
                'trangthai' => $r['trangthai'],
                'dong'      => array(),
                'tong'      => 0,
            );
        }
        $r['thanhtien']          = $r['soluong'] * $r['dongia'];
        $dsDon[$id]['dong'][]    = $r;
        $dsDon[$id]['tong']     += $r['thanhtien'];
    }
    return $dsDon;
}

// Đơn $madh có chứa sách của gian hàng $magh không?
function donThuocGianHang($kn, $madh, $magh)
{
    $kq = chayTruyVan($kn,
        'SELECT 1 FROM chi_tiet_don_hang c JOIN sach s ON s.idsach = c.idsach
         WHERE c.madh = ? AND s.magh = ? LIMIT 1',
        'is', array($madh, $magh));
    return mysqli_num_rows($kq) > 0;
}

function capNhatTrangThai($kn, $madh, $trangThai)
{
    $stmt = mysqli_prepare($kn, 'UPDATE don_hang SET trangthai = ? WHERE madh = ?');
    mysqli_stmt_bind_param($stmt, 'si', $trangThai, $madh);
    return mysqli_stmt_execute($stmt);
}

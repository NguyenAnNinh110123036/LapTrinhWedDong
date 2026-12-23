<?php
// Truy vấn dữ liệu sách. Dùng prepared statement để tránh SQL injection.
include_once __DIR__ . '/111_cauhinh.php';

// Các kiểu sắp xếp: khóa => [nhãn hiển thị, mệnh đề ORDER BY]
const KIEU_SAP_XEP = array(
    'moi'      => array('Mới nhất',     's.idsach DESC'),
    'gia_tang' => array('Giá tăng dần', 's.dongia ASC'),
    'gia_giam' => array('Giá giảm dần', 's.dongia DESC'),
    'ten'      => array('Tên A → Z',    's.tensach ASC'),
);

// Chuẩn bị + chạy câu lệnh, trả về mysqli_result
function chayTruyVan($kn, $sql, $kieu = '', $thamSo = array())
{
    $stmt = mysqli_prepare($kn, $sql);
    if ($kieu !== '') {
        mysqli_stmt_bind_param($stmt, $kieu, ...$thamSo);
    }
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

// Tạo mệnh đề WHERE từ từ khóa (tìm tương đối theo tên) và loại sách
function taoDieuKien($tuKhoa, $maLoai)
{
    $dieuKien = array();
    $kieu     = '';
    $thamSo   = array();

    if ($tuKhoa !== '') {
        $dieuKien[] = 's.tensach LIKE ?';
        $kieu      .= 's';
        $thamSo[]   = '%' . addcslashes($tuKhoa, '%_\\') . '%';   // escape % _ để tìm đúng ký tự
    }
    if ($maLoai !== '') {
        $dieuKien[] = 's.maloai = ?';
        $kieu      .= 's';
        $thamSo[]   = $maLoai;
    }

    $where = $dieuKien ? 'WHERE ' . implode(' AND ', $dieuKien) : '';
    return array($where, $kieu, $thamSo);
}

function dsLoaiSach($kn)
{
    return chayTruyVan($kn, 'SELECT maloai, tenloai FROM loai_sach ORDER BY tenloai');
}

function demSach($kn, $tuKhoa, $maLoai)
{
    list($where, $kieu, $thamSo) = taoDieuKien($tuKhoa, $maLoai);
    $kq = chayTruyVan($kn, "SELECT COUNT(*) AS tong FROM sach s $where", $kieu, $thamSo);
    return (int)mysqli_fetch_assoc($kq)['tong'];
}

// Lấy 1 trang sách: ảnh, tên, loại, giá, gian hàng, số lượng còn
function timSach($kn, $tuKhoa, $maLoai, $sapXep, $trang)
{
    list($where, $kieu, $thamSo) = taoDieuKien($tuKhoa, $maLoai);

    $kieu    .= 'ii';
    $thamSo[] = SACH_MOI_TRANG;
    $thamSo[] = ($trang - 1) * SACH_MOI_TRANG;

    $sql = "SELECT s.idsach, s.tensach, s.tacgia, s.dongia, s.soluong, s.hinhsach,
                   l.tenloai, g.tengh
            FROM sach s
            JOIN loai_sach l ON l.maloai = s.maloai
            JOIN gian_hang g ON g.magh   = s.magh
            $where
            ORDER BY " . KIEU_SAP_XEP[$sapXep][1] . "
            LIMIT ? OFFSET ?";

    return chayTruyVan($kn, $sql, $kieu, $thamSo);
}

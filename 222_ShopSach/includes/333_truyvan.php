<?php
// Truy vấn sách theo gian hàng (đề 333)
include_once __DIR__ . '/111_truyvan.php';

// Danh sách gian hàng kèm số đầu sách, dùng cho menu
function dsGianHang($kn)
{
    $kq = chayTruyVan($kn,
        'SELECT g.magh, g.tengh, COUNT(s.idsach) AS soluong
         FROM gian_hang g
         LEFT JOIN sach s ON s.magh = g.magh
         GROUP BY g.magh, g.tengh
         ORDER BY g.tengh');
    return mysqli_fetch_all($kq, MYSQLI_ASSOC);
}

// Sách của một gian hàng: ảnh, tên, giá, loại, số lượng còn (cùng cột với timSach() để dùng chung thẻ sách)
function dsSachTheoGianHang($kn, $magh)
{
    return chayTruyVan($kn,
        'SELECT s.idsach, s.tensach, s.tacgia, s.dongia, s.soluong, s.hinhsach, l.tenloai, g.tengh
         FROM sach s
         JOIN loai_sach l ON l.maloai = s.maloai
         JOIN gian_hang g ON g.magh   = s.magh
         WHERE s.magh = ?
         ORDER BY s.tensach',
        's', array($magh));
}

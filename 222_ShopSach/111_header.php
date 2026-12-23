<?php
// Header dùng chung cho mọi trang: <head>, banner (thông tin sinh viên) và thanh menu.
// Mỗi trang đặt $tieuDe, $trangHienTai, $cssThem TRƯỚC khi include file này.
include_once __DIR__ . '/includes/111_functions.php';
include_once __DIR__ . '/includes/222_taikhoan.php';   // cần hàm laChuGianHang() cho thanh menu
if (!isset($tieuDe))       $tieuDe = 'Tìm kiếm sách';
if (!isset($trangHienTai)) $trangHienTai = 'timkiem';
if (!isset($cssThem))      $cssThem = array();       // CSS riêng của từng trang
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($tieuDe); ?> - Shop sách</title>
    <link rel="stylesheet" href="css/111_style.css">
<?php foreach ($cssThem as $css): ?>
    <link rel="stylesheet" href="<?php echo e($css); ?>">
<?php endforeach; ?>
</head>
<body>

<!-- Banner: logo + thông tin sinh viên và mã đề -->
<header class="dau-trang">
    <div class="khung">
        <a class="logo" href="111_index.php">📚 Shop Sách</a>
        <div class="thong-tin-sv">
            <span class="ma-de">Đề <?php echo e(MA_DE); ?></span>
            <span><?php echo e(SV_HOTEN); ?></span>
            <span>MSSV: <?php echo e(SV_MSSV); ?></span>
            <span>Lớp: <?php echo e(SV_MALOP); ?></span>
        </div>
    </div>
</header>

<!-- Thanh menu: chuyển giữa 3 trang + đăng nhập/thoát của chủ gian hàng -->
<nav class="thanh-menu">
    <div class="khung">
        <a href="111_index.php"<?php echo $trangHienTai === 'timkiem' ? ' class="dang-chon"' : ''; ?>>Tìm kiếm sách</a>
        <a href="333_gianhang.php"<?php echo $trangHienTai === 'gianhang' ? ' class="dang-chon"' : ''; ?>>Sách theo gian hàng</a>
        <a href="222_donhang.php"<?php echo $trangHienTai === 'donhang' ? ' class="dang-chon"' : ''; ?>>Đơn hàng của gian hàng</a>
        <span class="menu-phai">
<?php if (laChuGianHang()): ?>
            Xin chào, <b><?php echo e($_SESSION['tengh']); ?></b>
            <a href="222_thoat.php">Thoát</a>
<?php else: ?>
            <a href="222_dangnhap.php"<?php echo $trangHienTai === 'dangnhap' ? ' class="dang-chon"' : ''; ?>>Đăng nhập chủ gian hàng</a>
<?php endif; ?>
        </span>
    </div>
</nav>

<!-- Nội dung trang nằm trong <main>, được đóng ở 111_footer.php -->
<main class="khung noi-dung">
<?php hienThongBao(); ?>   <!-- thông báo thành công/lỗi (chỉ hiện 1 lần) -->
<!-- ===== Hết header: bên dưới là nội dung trang ===== -->

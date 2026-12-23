<?php
// Trang đơn hàng của chủ gian hàng (đề 222): xem đơn có sách của gian hàng mình và cập nhật trạng thái.
include_once __DIR__ . '/111_ketnoi.php';
include_once __DIR__ . '/includes/222_taikhoan.php';
include_once __DIR__ . '/includes/222_truyvan.php';

yeuCauChuGianHang();   // chưa đăng nhập thì chuyển về trang đăng nhập

// Bộ lọc trạng thái (rỗng = tất cả)
$loc = array_key_exists(layGet('loc'), TRANG_THAI_DON) ? layGet('loc') : '';

// Lấy đơn của gian hàng đang đăng nhập (có lọc theo trạng thái nếu chọn)
$dsDon = dsDonHang($kn, $_SESSION['magh'], $loc);

$tieuDe       = 'Đơn hàng của gian hàng';
$trangHienTai = 'donhang';
$cssThem      = array('css/222_style.css');
include_once __DIR__ . '/111_header.php';
?>

<h1 class="tieu-de-trang">Đơn hàng - <?php echo e($_SESSION['tengh']); ?></h1>

<!-- Lọc theo trạng thái -->
<div class="loc-trang-thai">
    <a href="222_donhang.php"<?php echo $loc === '' ? ' class="hien-tai"' : ''; ?>>Tất cả</a>
    <?php foreach (TRANG_THAI_DON as $khoa => $nhan): ?>
        <a href="222_donhang.php?loc=<?php echo $khoa; ?>"<?php echo $loc === $khoa ? ' class="hien-tai"' : ''; ?>><?php echo e($nhan); ?></a>
    <?php endforeach; ?>
</div>

<?php if (!$dsDon): ?>
    <div class="khong-co">Không có đơn hàng nào.</div>
<?php else: ?>
    <!-- Mỗi đơn hàng là một khối (xem includes/222_the_donhang.php) -->
    <?php foreach ($dsDon as $don): ?>
        <?php include __DIR__ . '/includes/222_the_donhang.php'; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php include_once __DIR__ . '/111_footer.php'; ?>

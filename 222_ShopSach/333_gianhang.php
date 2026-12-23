<?php
// Trang sách theo gian hàng (đề 333): menu gian hàng bên trái, bấm vào thì hiện sách của gian hàng đó.
include_once __DIR__ . '/111_ketnoi.php';
include_once __DIR__ . '/includes/111_functions.php';
include_once __DIR__ . '/includes/333_truyvan.php';

// 1. Menu gian hàng + gian hàng đang chọn (không hợp lệ thì lấy gian hàng đầu tiên)
$dsGianHang  = dsGianHang($kn);
$maGianHang  = layGet('magh');
$gianHangChon = null;
foreach ($dsGianHang as $gh) {
    if ($gh['magh'] === $maGianHang) $gianHangChon = $gh;
}
if ($gianHangChon === null) {
    $gianHangChon = $dsGianHang[0];
    $maGianHang   = $gianHangChon['magh'];
}

// 2. Sách của gian hàng đã chọn
$dsSach = dsSachTheoGianHang($kn, $maGianHang);

$tieuDe       = 'Sách theo gian hàng';
$trangHienTai = 'gianhang';
$cssThem      = array('css/333_style.css');
include_once __DIR__ . '/111_header.php';
?>

<!-- Bố cục 2 cột: menu gian hàng | danh sách sách -->
<div class="bo-cuc-gh">
    <?php include __DIR__ . '/includes/333_menu_gianhang.php'; ?>

    <section>
        <h1 class="tieu-de-trang"><?php echo e($gianHangChon['tengh']); ?></h1>
        <p class="ket-qua-tim">Gian hàng có <b><?php echo (int)$gianHangChon['soluong']; ?></b> đầu sách</p>

        <?php if ($gianHangChon['soluong'] == 0): ?>
            <div class="khong-co">Gian hàng này chưa có sách.</div>
        <?php else: ?>
            <!-- Dùng lại thẻ sách của đề 111 -->
            <div class="luoi-sach luoi-3-cot">
                <?php while ($sach = mysqli_fetch_assoc($dsSach)): ?>
                    <?php include __DIR__ . '/includes/111_the_sach.php'; ?>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php include_once __DIR__ . '/111_footer.php'; ?>

<?php
// Thanh phân trang. Cần: $trang (trang hiện tại), $tongTrang, $boLoc (bộ lọc đang áp dụng).
if ($tongTrang <= 1) return;

$dau  = max(1, $trang - 2);               // hiện tối đa 5 số trang quanh trang hiện tại
$cuoi = min($tongTrang, $trang + 2);
?>
<nav class="phan-trang" aria-label="Phân trang">
    <?php if ($trang > 1): ?>
        <a href="<?php echo e(duongDanTrang($boLoc, $trang - 1)); ?>">&laquo; Trước</a>
    <?php endif; ?>

    <?php for ($i = $dau; $i <= $cuoi; $i++): ?>
        <a href="<?php echo e(duongDanTrang($boLoc, $i)); ?>"<?php echo $i === $trang ? ' class="hien-tai"' : ''; ?>><?php echo $i; ?></a>
    <?php endfor; ?>

    <?php if ($trang < $tongTrang): ?>
        <a href="<?php echo e(duongDanTrang($boLoc, $trang + 1)); ?>">Sau &raquo;</a>
    <?php endif; ?>
</nav>

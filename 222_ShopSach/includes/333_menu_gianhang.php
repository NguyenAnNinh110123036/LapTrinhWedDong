<?php
// Menu danh sách gian hàng. Cần: $dsGianHang (từ dsGianHang()) và $maGianHang (gian hàng đang chọn).
?>
<aside class="menu-gh">
    <h2>Gian hàng</h2>
    <ul>
        <?php foreach ($dsGianHang as $gh): ?>
            <li>
                <a href="333_gianhang.php?magh=<?php echo e($gh['magh']); ?>"<?php echo $gh['magh'] === $maGianHang ? ' class="dang-chon"' : ''; ?>>
                    <?php echo e($gh['tengh']); ?>
                    <span class="so-sach"><?php echo (int)$gh['soluong']; ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</aside>

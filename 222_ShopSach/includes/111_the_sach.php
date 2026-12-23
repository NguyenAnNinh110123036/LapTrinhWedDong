<?php
// Thẻ hiển thị 1 cuốn sách. Cần biến $sach (1 dòng kết quả từ timSach()).
$conHang = $sach['soluong'] > 0;
?>
<article class="the-sach">
    <div class="the-sach-anh">
        <img src="<?php echo e($sach['hinhsach']); ?>" alt="<?php echo e($sach['tensach']); ?>">
    </div>
    <div class="the-sach-nd">
        <span class="nhan-loai"><?php echo e($sach['tenloai']); ?></span>
        <h3><?php echo e($sach['tensach']); ?></h3>
        <p class="tac-gia"><?php echo e($sach['tacgia']); ?></p>
        <p class="gia"><?php echo dinhDangGia($sach['dongia']); ?></p>
        <ul class="chi-tiet">
            <li><span>Gian hàng</span><b><?php echo e($sach['tengh']); ?></b></li>
            <li>
                <span>Số lượng còn</span>
                <b class="<?php echo $conHang ? 'con-hang' : 'het-hang'; ?>">
                    <?php echo $conHang ? (int)$sach['soluong'] : 'Hết hàng'; ?>
                </b>
            </li>
        </ul>
    </div>
</article>

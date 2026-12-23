<?php
// Footer dùng chung: đóng <main>, hiển thị thông tin sinh viên + mã đề, đóng <body>/<html>.
include_once __DIR__ . '/includes/111_functions.php';
?>
<!-- ===== Hết nội dung trang ===== -->
</main>

<!-- Chân trang: thông tin cá nhân sinh viên kèm mã đề -->
<footer class="chan-trang">
    <div class="khung">
        <strong>Đề <?php echo e(MA_DE); ?></strong> &middot;
        <?php echo e(SV_HOTEN); ?> &middot;
        MSSV: <?php echo e(SV_MSSV); ?> &middot;
        Lớp: <?php echo e(SV_MALOP); ?>
        <br>
        I am Iron Man
    </div>
</footer>

</body>
</html>

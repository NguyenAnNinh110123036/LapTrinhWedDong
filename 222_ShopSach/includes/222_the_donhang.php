<?php
// Khối hiển thị 1 đơn hàng. Cần biến $don (từ dsDonHang()) và $loc (bộ lọc đang chọn).
?>
<section class="don-hang">
    <!-- Thông tin khách hàng + trạng thái đơn -->
    <div class="don-hang-dau">
        <div class="thong-tin-kh">
            <h3>Đơn #<?php echo (int)$don['madh']; ?> &mdash; <?php echo e($don['hoten_kh']); ?></h3>
            <p><span>Ngày đặt:</span> <?php echo e(date('d/m/Y', strtotime($don['ngaydat']))); ?></p>
            <p><span>Địa chỉ giao hàng:</span> <?php echo e($don['diachi']); ?></p>
        </div>

        <!-- Cập nhật trạng thái đơn -->
        <form class="form-trang-thai" method="post" action="222_capnhat_trangthai.php">
            <span class="nhan-trang-thai tt-<?php echo e($don['trangthai']); ?>"><?php echo e(TRANG_THAI_DON[$don['trangthai']] ?? $don['trangthai']); ?></span>
            <input type="hidden" name="madh" value="<?php echo (int)$don['madh']; ?>">
            <input type="hidden" name="loc" value="<?php echo e($loc); ?>">
            <select name="trangthai">
                <?php foreach (TRANG_THAI_DON as $khoa => $nhan): ?>
                    <option value="<?php echo $khoa; ?>"<?php echo $khoa === $don['trangthai'] ? ' selected' : ''; ?>><?php echo e($nhan); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Cập nhật</button>
        </form>
    </div>

    <!-- Các sách của gian hàng trong đơn, kèm thành tiền từng dòng và tổng thành tiền -->
    <table class="bang-sp">
        <thead>
            <tr><th>Hình ảnh</th><th>Tên sản phẩm</th><th>Giá</th><th>Số lượng mua</th><th>Thành tiền</th></tr>
        </thead>
        <tbody>
            <?php foreach ($don['dong'] as $dong): ?>
                <tr>
                    <td><img src="<?php echo e($dong['hinhsach']); ?>" alt="<?php echo e($dong['tensach']); ?>"></td>
                    <td class="ten"><?php echo e($dong['tensach']); ?></td>
                    <td><?php echo dinhDangGia($dong['dongia']); ?></td>
                    <td><?php echo (int)$dong['soluong']; ?></td>
                    <td><?php echo dinhDangGia($dong['thanhtien']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="4">Tổng thành tiền</td><td><?php echo dinhDangGia($don['tong']); ?></td></tr>
        </tfoot>
    </table>
</section>

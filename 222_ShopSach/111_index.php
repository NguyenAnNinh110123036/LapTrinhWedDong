<?php
// Trang tìm kiếm sách (đề 111): tìm tương đối theo tên, lọc loại, sắp xếp, phân trang 4 sách/trang.
include_once __DIR__ . '/111_ketnoi.php';
include_once __DIR__ . '/includes/111_functions.php';
include_once __DIR__ . '/includes/111_truyvan.php';

// 1. Đọc bộ lọc từ URL (GET để có thể chia sẻ link và giữ nguyên khi chuyển trang)
$tuKhoa = layGet('tukhoa');
$maLoai = layGet('maloai');
$sapXep = array_key_exists(layGet('sapxep'), KIEU_SAP_XEP) ? layGet('sapxep') : 'moi';
$boLoc  = array('tukhoa' => $tuKhoa, 'maloai' => $maLoai, 'sapxep' => $sapXep);

// 2. Tính phân trang
$tongSach  = demSach($kn, $tuKhoa, $maLoai);
$tongTrang = max(1, (int)ceil($tongSach / SACH_MOI_TRANG));
$trang     = min(max(1, (int)layGet('trang')), $tongTrang);

// 3. Lấy dữ liệu để hiển thị (sách của trang hiện tại + danh sách loại cho ô chọn)
$dsSach = timSach($kn, $tuKhoa, $maLoai, $sapXep, $trang);
$dsLoai = dsLoaiSach($kn);

$tieuDe = 'Tìm kiếm sách';   // tiêu đề tab trình duyệt
include_once __DIR__ . '/111_header.php';
?>

<h1 class="tieu-de-trang">Tìm kiếm sách</h1>

<!-- Form tìm kiếm -->
<form class="form-tim" method="get" action="111_index.php">
    <input type="text" name="tukhoa" value="<?php echo e($tuKhoa); ?>" placeholder="Nhập tên sách cần tìm..." autofocus>

    <select name="maloai">
        <option value="">Tất cả loại</option>
        <?php while ($loai = mysqli_fetch_assoc($dsLoai)): ?>
            <option value="<?php echo e($loai['maloai']); ?>"<?php echo $loai['maloai'] === $maLoai ? ' selected' : ''; ?>>
                <?php echo e($loai['tenloai']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <select name="sapxep">
        <?php foreach (KIEU_SAP_XEP as $khoa => $kieu): ?>
            <option value="<?php echo $khoa; ?>"<?php echo $khoa === $sapXep ? ' selected' : ''; ?>><?php echo e($kieu[0]); ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Tìm kiếm</button>
    <a class="nut-xoa" href="111_index.php">Xóa lọc</a>
</form>

<p class="ket-qua-tim">
    Tìm thấy <b><?php echo $tongSach; ?></b> sách
    <?php if ($tuKhoa !== ''): ?>với từ khóa "<b><?php echo e($tuKhoa); ?></b>"<?php endif; ?>
    &mdash; trang <?php echo $trang; ?>/<?php echo $tongTrang; ?>
</p>

<!-- Danh sách sách -->
<?php if ($tongSach === 0): ?>
    <div class="khong-co">Không tìm thấy sách nào phù hợp.</div>
<?php else: ?>
    <section class="luoi-sach">
        <?php while ($sach = mysqli_fetch_assoc($dsSach)): ?>
            <?php include __DIR__ . '/includes/111_the_sach.php'; ?>
        <?php endwhile; ?>
    </section>
    <?php include __DIR__ . '/includes/111_phantrang.php'; ?>
<?php endif; ?>

<?php include_once __DIR__ . '/111_footer.php'; ?>

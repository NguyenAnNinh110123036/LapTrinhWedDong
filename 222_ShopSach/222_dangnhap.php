<?php
// Trang đăng nhập của chủ gian hàng (đề 222). Hiển thị form và xử lý form ngay trong file này.
include_once __DIR__ . '/111_ketnoi.php';
include_once __DIR__ . '/includes/222_taikhoan.php';

// Đã đăng nhập rồi thì vào thẳng trang đơn hàng
if (laChuGianHang()) {
    chuyenTrang('222_donhang.php');
}

// Khi bấm nút Đăng nhập (gửi POST): kiểm tra tài khoản
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taiKhoan = isset($_POST['taikhoan']) ? trim($_POST['taikhoan']) : '';
    $matKhau  = isset($_POST['matkhau'])  ? $_POST['matkhau']        : '';

    if (dangNhapGianHang($kn, $taiKhoan, $matKhau)) {
        chuyenTrang('222_donhang.php', 'Đăng nhập thành công!', 'ok');
    }
    chuyenTrang('222_dangnhap.php', 'Sai tài khoản hoặc mật khẩu!');
}

$tieuDe       = 'Đăng nhập chủ gian hàng';
$trangHienTai = 'dangnhap';
$cssThem      = array('css/222_style.css');
include_once __DIR__ . '/111_header.php';
?>

<!-- Form đăng nhập: gửi POST về chính trang này -->
<form class="form-dangnhap" method="post" action="222_dangnhap.php">
    <h2>Đăng nhập chủ gian hàng</h2>

    <label for="taikhoan">Tài khoản</label>
    <input type="text" id="taikhoan" name="taikhoan" required autofocus>

    <label for="matkhau">Mật khẩu</label>
    <input type="password" id="matkhau" name="matkhau" required>

    <button type="submit">Đăng nhập</button>
    <p class="goi-y">Tài khoản mẫu: <b>tritue</b>, <b>sachhay</b>, <b>victor</b>, <b>binhdan</b> &mdash; mật khẩu: <b>123456</b></p>
</form>

<?php include_once __DIR__ . '/111_footer.php'; ?>

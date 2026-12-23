<?php
// Kết nối CSDL online_shop_222 (import từ CSDL/222_online_shop.sql)
// 1. Kết nối tới MySQL (XAMPP mặc định: user root, không mật khẩu)
$kn = mysqli_connect("localhost", "root", "") or die("Không thể kết nối đến server: " . mysqli_connect_error());
// 2. Chọn CSDL
mysqli_select_db($kn, "online_shop_222") or die("Không thể chọn được CSDL online_shop_222: " . mysqli_error($kn));
// 3. Dùng UTF-8 để hiển thị đúng tiếng Việt
mysqli_set_charset($kn, "utf8mb4");

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>
</head>
<body>

<h1>Trang chủ người dùng</h1>

<?php if(isset($_SESSION['nguoi_dung'])): ?>
    Xin chào <b><?= htmlspecialchars($_SESSION['nguoi_dung']['ten']) ?></b>  
    Chúc bạn có một ngày mua sắm vui vẻ 🛍️
<?php else: ?>
    <p>Bạn chưa đăng nhập. <a href="?action=DangNhapNguoiDung">Đăng nhập ngay</a></p>
<?php endif; ?>

</body>
</html>

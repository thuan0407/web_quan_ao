<?php
$admin = $_SESSION['admin'];
$id    = $admin['id'];
$name  = $admin['ten'];
$img   = $admin['anh'];
$email = $admin['email'];
$quyen = $admin['quyen'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <div class="trai">
            <div class="the_nav" onclick="toggle_navber()" id="navbar">☰</div>
            <div class="tieu_de">Quản lý hệ thống </div>
        </div>

        <div class="phai">
            <p  >Xin chào: <?= $name ?></p> 
            <a href=""> <img src="<?= BASE_ASSETS_UPLOADS_IA.$img ?>" alt="" width="70" height="70"></a>
        </div>
    </header>


    <div class="thung_chua">
        <div class="the_dieu_huong">
            <ul>
                <li><a href="?action=HomeAdmin">Home</a></li>
                <li><a href="?action=quan_ly_nhan_vien">Quản lý nhân viên</a></li>
                <li><a href="?action=quan_ly_danh_muc">Quản lý danh mục</a></li>
                <li><a href="?action=quan_ly_san_pham">Quản lý sản phẩm</a></li>
                <li><a href="?action=quan_ly_tk_khach">Quản lý tài khoản khách</a></li>

                <li><a href="#">Quản lý tài khoản</a></li>
                <li><a href="#">Quản lý chốt đơn</a></li>
            </ul>
        </div>

        <div class="noi_dung_dieu_huong"> 
            <!-- Nội dung hiển thị ở đây -->
           
        </div>
    </div>
    
    <script>
        function toggle_navber(){
            document.body.classList.toggle('sidebar-open');
        }
    </script>

</body>
</html>
<style>
    body{
        font-family: 'Times New Roman', Times, serif;
        font-size: 15;
        width:auto;
    }
    .tieu_de{
        color:white;
        font-size: 45px;;
    }
    header{
        transition: margin-left 0.3s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: rgb(241, 147, 163);
        padding:20px 20px;
    }
    .the_nav{
        font-size: 50px;
        margin-right:20px;
    }
    .trai, .phai{
        display: flex;
        justify-content:center;
        align-items: center;
    }
    .trai .the_nav:hover{
        cursor: pointer;
    }
    .phai img{
        border-radius: 50%;
    }
    .thung_chua{
        display: flex;
        position: absolute;
    }
    .the_dieu_huong{
        width: 300px;
        background-color: rgb(237, 165, 177);

        position: fixed;
        top:0px; /* đúng bằng chiều cao header */
        left: 0;
        height: 100vh;
        
        transform: translateX(-100%);
        transition: margin-left 0.3s ease;
    }
    .the_dieu_huong ul li{
        list-style: none;
        margin:20px;
        border-bottom: 1px solid black;
    }
    .the_dieu_huong ul a{
        text-decoration: none;
        color:white;
        font-size: 25px;
    }
    .the_dieu_huong ul :hover{
        text-decoration: none;
        background-color: red;
        font-size: 25px;
    }
    .noi_dung_dieu_huong{
        max-width: 100%;
        padding:20px;
        transition: margin-left 0.3s ease;
    }

    body.sidebar-open .the_dieu_huong{
    transform: translateX(0);
    }

    body.sidebar-open .noi_dung_dieu_huong{
        margin-left: 300px;
    }

    body.sidebar-open header{
        margin-left: 300px;
    }
</style>
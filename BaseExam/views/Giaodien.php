<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            text-align: center;
        }
        h1{
            text-align: center;
            margin:20px;
            color:white !important;
            background-color: rgb(252, 176, 188);
            padding:20px;
        }
        .muc_cha{
            display:flex;
            justify-content: center;
        }
        a{
            border:1px solid transparent;
            padding:20px 50px;
            border-radius: 5px;
            margin:50px;
            text-align: center;
            text-decoration: none !important;
            color:rgb(233, 132, 149) !important;
            font-size: 30px;
            box-shadow: 1px 1px 10px pink;
        }
        a:hover{
            color:white !important;
            border:1px solid white;
            background-color:rgb(239, 152, 167);
            cursor: pointer;
            box-shadow: 0px 0px 0px white;
        }
        a:focus{
            background-color:rgb(202, 79, 99);
        } 
        i{
            display:block !important;
            margin:20px;
            font-size: 50px;
        }

    </style>
</head>
<body>
    <h1>Website Quần Áo</h1>
    <div class="muc_cha"> 
        <a href="?action=DangNhapAdmin">
            <p>Đăng nhập Quản trị viên</p>
            <i class="bi bi-android2"></i>
        </a>
        

        <a href="?action=DangNhapNguoiDung" >
            <p>Đăng nhập NGười dùng</p>
            <i class="bi bi-person-circle"></i>
        </a>

    
        <a href="?action=DangNhapGiaoHang">
            <p>Đăng nhập Giao hàng</p>
            <i class="bi bi-truck"></i>
        </a>
        
    </div>


</body>
</html>
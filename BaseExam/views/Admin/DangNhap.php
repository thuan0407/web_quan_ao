<?php

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
            body{
                background-color: pink !important;
                width:100%;
                height:100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            form{
                border:1px solid transparent;
                padding:20px;
                width:500px;
                background-color: white;
                text-align: center;
                border-radius:5px !important;
            }
            input{
                display: block;
                width:300px;
                height:35px;
                border-radius:20px !important;
                margin:0 auto;
                padding-right: 40px; /* chừa chỗ cho icon mắt */
            }
            h1{
                color:blue !important;
                margin:20px !important;
            }
            a{
                text-decoration: none !important;
            }
            a:focus{
                cursor: pointer;
            }
            div{
                display: flex;
                justify-content: space-between;
                margin:5px 20px;
            }
            button{
                margin:20px !important;
            }
            .password-box{
                position: relative;
                margin: 0 auto;
            }

            .password-box input{
                width: 100%;
                height: 35px;
                border-radius: 20px;
                padding-right: 40px; /* chừa chỗ cho icon mắt */
            }

            .password-box span{
                position: absolute;
                right: 15px;
                top: 30%;
                transform: translateY(-50%);
                cursor: pointer;
                user-select: none;
            }
            span{
                cursor: pointer;
            }
        </style>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <h1>Trang đăng nhập admin</h1>
        <input type="text" placeholder="Nhập email"  name="email" require class="form-control mb-3">
        <div class="password-box">
            <input type="password" placeholder="Nhập mật khẩu" id="password" name="mat_khau" require class="form-control mb-3">
            <span onclick="nhap()" id="mat">👁️</span>
        </div>
        <div>
            <a href="">Quên mật khẩu</a>
            <a href="?action=DangKyAdmin">Đăng ký</a>
        </div>

        <button type="submit" name="dangNhap" class="btn btn-primary mb-3">Đăng nhập</button>
    </form>
</body>
</html>
<script>
    function nhap(){
        const pass = document.getElementById('password');
        const mat  = document.getElementById('mat');
        if(pass.type =="password"){
            pass.type = "text";
            mat.innerHTML ='🙈';
        }else{
             pass.type = "password";
             mat.innerHTML ='👁️';

        }
    }
</script>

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
                color:pink !important;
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
                color:red;
            }
            button{
                background-color: pink;
                color:white;
                border-radius: 5px !important;
                border:none;
                padding:10px 20px;
            }
            button:hover{
                background-color:rgb(232, 138, 154) ;
            }
            a{
                color:pink !important;
            }
        </style>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <h1>Đăng nhập </h1>
        <input type="text" placeholder="Nhập email" id="email"  name="email" require class="form-control mb-3">
        <span id="loi_email"></span>

        <div class="password-box">
            <input type="password" placeholder="Nhập mật khẩu" id="mat_khau" name="mat_khau" require class="form-control mb-3">
            <span onclick="nhap()" id="mat">👁️</span>
        </div>
        <span id="loi_mat_khau"></span>

        <div>
            <a href="">Quên mật khẩu</a>
            <a href="?action=DangKyNguoiDung">Đăng ký</a>
        </div>

        <button type="button" onclick="kiem_tra()" name="dangNhap">Đăng nhập</button>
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

    function kiem_tra(){
        const email    = document.getElementById("email").value.trim();
        const mat_khau = document.getElementById("mat_khau").value.trim();

        // biến kiểm tra
        let k_tra = true

        // xóa thông báo lỗi
        document.querySelectorAll("span").forEach(span=>{
            span.innerHTML = "";
        })

        if(email ==""){
            document.getElementById("loi_email").innerHTML = "Không được bỏ trống email";
            k_tra = false
        }
        if(mat_khau ==""){
            document.getElementById("loi_mat_khau").innerHTML = "Không được bỏ trống mật khẩu";
            k_tra = false
        }

        if(k_tra){
            document.querySelector("form").submit()
        }

    }
</script>
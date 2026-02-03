<?php
require_once __DIR__."./../navbar.php";

$thong_bao = '';
$loi = "";

if (isset($_GET['msg']) && $_GET['msg'] == 1) {
    $thong_bao = "Thêm thành công";
}

if (isset($_GET['loi']) && $_GET['loi'] == 1) {
    $loi = "Email đã tồn tại không thể đăng ký";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form{
            text-align: center;
            width:700px;
            border:1px solid pink;
            padding :50px;
            margin:0 auto;
            box-shadow: 5px 5px 5px pink;
        }
        h2{
            color: pink !important;;
        }
        input{
            width:600px;
            border-radius:5px;
            height:40px;
            border: 1px solid rgb(239, 152, 167);
            margin: 0px;
        }
        .nut{
            display:flex;
            justify-content: space-between;
        }
        span {
            display: block;
            height: 16px; /* chỗ hiển thị lỗi */
            color: red;
            font-size: 13px;
            margin-bottom: 10px;
        }

    </style>
</head>
<body>
    <div class="noi_dung_dieu_huong"> 

        <?php if (!empty($thong_bao)) : ?>
            <div class="alert alert-success"><?= $thong_bao ?></div>
        <?php endif; ?>

        <?php if(!empty($loi)):?>
            <div id="loi" class="alert alert-danger"><?= $loi ?></div>
        <?php endif;?>

        <script>
            let loi = "<?= $loi ?>>"
            if(loi !==""){
                setTimeout(()=>{
                    document.getElementById('loi').style.display = "none";
                },3000);
            }
        </script>

        
        
        <form action="" method="POST" enctype="multipart/form-data">
            <h2>Thêm nhân mới</h2>

            <input type="text" placeholder="Nhập tên nhân viên" class="form-control" id="ten" name="ten">
            <span id="err_ten"></span>

            <input type="email" placeholder="Nhập email" class=" form-control" id="email" name="email">
            <span id="err_email"></span>

            <input type="password" placeholder="Nhập mật khẩu" class="form-control" id="mat_khau" name="mat_khau">
            <span id="err_mat_khau"></span>

            <input type="date" placeholder="Nhập ngày sinh" class="form-control" id="ngay_sinh" name="ngay_sinh">
            <span id="err_ngay_sinh"></span>

            <div>
                <div style="display:flex;">
                    <input type="text" style="width:50px; border:1px solid #c7c5c5;" placeholder="+84">
                    <input type="number" placeholder="Nhập số điện thoại" class="form-control" id="sdt" name="sdt">
                </div>
                <span id="err_sdt"></span>
            </div>

            <input type="file" placeholder="Nhập ảnh đại diện" class="form-control" id="anh" name="anh">
            <span id="err_anh"></span>

            <div class="nut">
                <a href="?action=quan_ly_nhan_vien" class="btn btn-dark">Quay lại</a>
                <button type="button" class="btn btn-success" onclick="kiem_tra()" name="them">Thêm</button>
            </div>
            
        </form>
    </div>

    <script>
        function kiem_tra(){
            const ten        = document.getElementById("ten").value;
            const email      = document.getElementById("email").value;
            const mat_khau   = document.getElementById("mat_khau").value;
            const ngay_sinh  = document.getElementById("ngay_sinh").value;
            const sdt        = document.getElementById("sdt").value;
            const anh        = document.getElementById("anh").value;

            // tất cả thông báo về rỗng
            document.querySelectorAll("span").forEach(span => {
                span.innerHTML = "";
            });

            // regest email
            let regexEmail = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

            // biến kiểm tra
            let check = true;

            if(ten == ""){
                document.getElementById("err_ten").innerHTML ="Không được bỏ trống tên";
                check = false;
            }
            if(email == ""){
                document.getElementById("err_email").innerHTML ="Không được bỏ trống email";
                check = false;
            }else if(!regexEmail.test(email)){
                document.getElementById("err_email").innerHTML ="Không đđúng định dạng eamil";
                check = false;
            }
            if(sdt == ""){
                document.getElementById("err_sdt").innerHTML ="Không được bỏ trống sdt";
                check = false;
            }else if(sdt.length <9 || sdt.length>9){
                document.getElementById("err_sdt").innerHTML ="Phải là số và có 9 số";
                check = false;
            }
            if(ngay_sinh == ""){
                document.getElementById("err_ngay_sinh").innerHTML ="Không được bỏ trống ngày sinh";
                check = false;
            }
            if(anh == ""){
                document.getElementById("err_anh").innerHTML ="Không được bỏ trống ảnh";
                check = false;
            }
            if(mat_khau == ""){
                document.getElementById("err_mat_khau").innerHTML ="Không được bỏ trống mật khẩu";
                check = false;
            }else if(mat_khau.length < 6 || mat_khau.length >15){
                document.getElementById("err_mat_khau").innerHTML ="mật khẩu phải dài từ 6 đến 15 lý tự";
                check = false;
            }

            if(check){
                document.querySelector("form").submit();
            }
        }
    </script>
</body>
</html>
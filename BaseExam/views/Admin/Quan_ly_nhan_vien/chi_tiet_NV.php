<?php
require_once __DIR__ .'/../navbar.php';
$thanh_cong = $_GET['thanh_cong'] ?? '';

if(isset($_GET['sua_nv']) && $_GET['sua_nv'] ==1){
    $thanh_cong = "Sửa thành công nhân viên";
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

    <!-- Thông báo khi thành công -->
    <?php if(!empty($thanh_cong)):?>
        <div id="thanh_cong" class="alert alert-success"><?= $thanh_cong ?></div>
    <?php endif;?>

        <form action="" method="POST" enctype="multipart/form-data">
            <h2>Chi tiết nhân viên</h2>

            <input type="text" placeholder="Nhập tên nhân viên" class="form-control" id="ten" name="ten" value="<?= $nhan_vien->ten ?>">
            <span id="err_ten"></span>

            <input type="email" placeholder="Nhập email" class=" form-control" id="email" name="email" value="<?= $nhan_vien->email ?>">
            <span id="err_email"></span>

            <input type="date" placeholder="Nhập ngày sinh" class="form-control" id="ngay_sinh" name="ngay_sinh" value="<?= $nhan_vien->ngay_sinh ?>">
            <span id="err_ngay_sinh"></span>

            <div>
                <div style="display:flex;">
                    <input type="text" style="width:50px; border:1px solid #c7c5c5;" placeholder="+84">
                    <input type="number" placeholder="Nhập số điện thoại" class="form-control" id="sdt" name="sdt" value="<?= $nhan_vien->sdt ?>">
                </div>
                <span id="err_sdt"></span>
            </div>

            <input type="file" placeholder="Nhập ảnh đại diện" class="form-control" id="anh" name="anh">
            <img src="<?= BASE_ASSETS_UPLOADS_IA.$nhan_vien->anh ?>" width="200">

            <div class="nut">
                <a href="?action=quan_ly_nhan_vien" class="btn btn-dark">Quay lại</a>
                <button type="button" class="btn btn-warning" onclick="kiem_tra()">Sửa</button>
            </div>
            
        </form>
        
    </div>

    <script>
        function kiem_tra(){
            const ten        = document.getElementById("ten").value;
            const email      = document.getElementById("email").value;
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

            if(check){
                document.querySelector("form").submit();
            }
        }


        // hàm xét thời gian chạy thông báo
        let thanh_cong = "<?= $thanh_cong ?>";
        if(thanh_cong !== ""){
            setTimeout(()=>{
                document.getElementById('thanh_cong').style.display = "none";
            },3000);
        }
    </script>
</body>
</html>
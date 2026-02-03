<?php
require_once __DIR__ .'/../navbar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        span{
            color:red;
        }
    </style>

</head>
<body>
    <div class="noi_dung_dieu_huong">
        <form action="" method="POST">
            <?php if(isset($_SESSION['thong_bao'])):?>
                <div class="alert alert-success" id="thanh_cong"><?= $_SESSION['thong_bao'] ?></div>
                <?php unset($_SESSION['thong_bao'])?>
            <?php endif;?>
            <h2>Trang sửa danh mục</h2>
            <div>
                <input type="text" id="danh_muc" name="danh_muc" class="form-control mb-3" value="<?= $danh_muc->ten ?>">
                <span id="loi"></span>
                <div class="nut">
                    <a href="?action=quan_ly_danh_muc" class="btn btn-dark mb-3">Quay lại</a>
                    <button type="button" class="btn btn-success mb-3" onclick="kiem_tra()">Sửa</button>
                </div>
                
            </div>
        </form>
    </div>

    <script>
        function kiem_tra(){
            const danh_muc = document.getElementById("danh_muc").value;
            let check = true;
            //xóa thông báo lỗi
            if(danh_muc.trim()==""){
                check = false;
                document.getElementById("loi").innerHTML = "Không được bỏ trống";
            }else if(danh_muc.length >20){
                check = false;
                document.getElementById("loi").innerHTML = "Không được dài hơn 20 ký tự";
            }

            if(check){
                document.querySelector("form").submit();
            }
        }

        //thông báo
        const thanh_cong = document.getElementById("thanh_cong");
        if(thanh_cong){
            setTimeout(()=>{
                thanh_cong.style.display = "none";
            },3000);
        }
    </script>


</body>
</html>
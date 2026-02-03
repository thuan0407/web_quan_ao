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
        .khung {
            display: flex;
            justify-content: center; /* Căn giữa theo chiều ngang */
            align-items: center;     /* Căn giữa theo chiều dọc */
            height: 30vh;           /* Chiều cao của .khung bằng chiều cao cửa sổ */
            padding: 20px;
        }

        .mau {
            display: flex;             /* Sử dụng Flexbox thay vì Grid */
            flex-wrap: wrap;           /* Cho phép các phần tử "quấn" xuống dòng nếu cần */
            justify-content: center;   /* Căn giữa các phần tử theo chiều ngang */
            gap: 10px;                 /* Khoảng cách giữa các thẻ a */
            width: 100%;               /* Đảm bảo thẻ .mau chiếm hết chiều rộng */
            max-width: 800px;          /* Giới hạn chiều rộng tối đa */
        }

        .mau a {
            width: 200px;              /* Đặt chiều rộng của mỗi thẻ a */
            height: 100px;              /* Chiều cao của mỗi thẻ */
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .mau a:hover {
            background-color: black;
            color: white;
        }

        .mau a:active {
            background-color: #0056b3;
        }
        .form{
            display: flex;
            justify-content: center;
        }
        .form button{
            width:100px;
            height:90px;
            margin:0px 20px;
        }
        span{
            color:red;
            display: block;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="noi_dung_dieu_huong">

        <?php if(!empty($_SESSION['thanh_cong'])):?>
            <div id="thong_bao" class="alert alert-success"><?= $_SESSION['thanh_cong'] ?></div>
            <?php unset($_SESSION['thanh_cong']) ?>
        <?php endif ;?>

        <?php if(!empty($_SESSION['xoa_mau_thanh_cong'])):?>
            <div id="xoa_mau_thanh_cong" class="alert alert-success"><?= $_SESSION['xoa_mau_thanh_cong'] ?></div>
            <?php unset($_SESSION['xoa_mau_thanh_cong']) ?>
        <?php endif ;?>


        <form action="" method="POST" enctype="multipart/form-data">
            
            <input type="text" class="form-control mb-3" id="ten_mau" name="ten_mau" placeholder="Nhập tên màu mới">
            <span id="loi_ten_mau"></span>

            <input type="file" id="anh" class="form-control mb-3" name="anh">
            <span id="loi_anh"></span>
            
            <button class="btn btn-success" type="button" onclick="kiem_tra()">Thêm</button>
        </form>

        <div class="khung">
            <div class="mau">
                <?php foreach($mau as $key=>$m):?>
                    <a href="?action=kich_co&id=<?= $m->id ?>&id_sp=<?= $id_sp ?>"><?= $m->ten?></a>
                <?php endforeach;?>
            </div>
        </div>

        <a href="?action=quan_ly_san_pham" class="btn btn-dark">Quay lại</a>

    </div>


    <script>
        //hàm kiểm tra trước khi gửi lên server
        function kiem_tra(){
            const ten_mau = document.getElementById("ten_mau").value
            const anh     = document.getElementById("anh").value
            //xóa thông báo lỗi
                document.querySelectorAll("span").forEach(span=>{
                    span.innerHTML = "";
                })

            let k_tra = true;

            if(ten_mau.trim() ==""){
                k_tra = false;
                document.getElementById("loi_ten_mau").innerHTML = "Không được bỏ trống";
            }else if(ten_mau.length>20){
                k_tra = false;
                document.getElementById("loi_ten_mau").innerHTML = "Không được vượt quá 20 ký tự";
            }

            if(anh.trim() ==""){
                k_tra = false;
                document.getElementById("loi_anh").innerHTML = "Không được bỏ trống";
            }

            if(k_tra){
                document.querySelector("form").submit();
            }

        }

        //ngắt thông báo sau 3 giây
        const thong_bao = document.getElementById("thong_bao")
        if(thong_bao){
            setTimeout(()=>{
                thong_bao.style.display = "none";
            },3000)
        }

        //ngắt thông báo sau 3 giây
        const xoa_mau_thanh_cong = document.getElementById("xoa_mau_thanh_cong")
        if(xoa_mau_thanh_cong){
            setTimeout(()=>{
                xoa_mau_thanh_cong.style.display = "none";
            },3000)
        }

    </script>
</body>
</html>
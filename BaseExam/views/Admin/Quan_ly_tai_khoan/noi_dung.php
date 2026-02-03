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

    <!-- // thông báo khóa thành công sản phẩm -->
    <?php if(!empty($_SESSION['khoa_thanh_cong']) || !empty($_SESSION['mo_khoa_thanh_cong'])):?>
        <div id="khoa_thanh_cong" class="alert alert-success"><?= $_SESSION['khoa_thanh_cong']??'' ?><?= $_SESSION['mo_khoa_thanh_cong']??'' ?></div>
        <?php unset($_SESSION['khoa_thanh_cong']) ?>
        <?php unset($_SESSION['mo_khoa_thanh_cong']) ?>
    <?php endif ;?>


    <h2>Quản lý tài khoản khách hàng</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <input type="text" id="tu_khoa" name="tu_khoa" class="form-control mb-3" placeholder="Nhập tên hoặc email">
        <span id="loi"><?= $loi ?></span>
        <button class="btn btn-primary" onclick="tim()" type="button">Tìm</button>
    </form>

        <table class="table table-hover">
            <tr>
                <th>STT</th>
                <th>Ảnh</th>
                <th>Tên</th>
                <th>email</th>
                <th>Số điện thoại</th>
                <th>Ngày sinh</th>
                <th>Trang thai</th>
                <th>Vip</th>
                <th>Hành động</th>
            </tr>

            <?php $i =1;
             foreach($ds_nguoi_dung as$key=>$nd):?>
                <tr>
                    <td><?= $key+1 ?></td>
                    <td>
                        <img src="<?= BASE_ASSETS_UPLOADS_IA.$nd->anh ?>" alt="" width="100">
                    </td>
                    <td><?= $nd->ten ?></td>
                    <td><?= $nd->email ?></td>
                    <td><?php 
                        $sdt = $nd->so_dien_thoai;
                        echo '0 ' . substr($sdt,0,3) . ' ' . substr($sdt,3,3) . ' ' . substr($sdt,6);
                    ?></td>
                    <td><?= $nd->ngay_sinh ?></td>
                    <td>
                        <?php if($nd->trang_thai ==1):?>
                            <p class="btn btn-outline-success">Đang hoạt động</p>
                        <?php else:?>
                            <p class="btn btn-outline-danger">Ngưng hoạt động</p>
                        <?php endif;?>
                    </td>
                    <td><?= $nd->vip ?></td>
                    <td>
                        <?php if($nd->trang_thai ==1):?>
                            <a href="?action=khoa_tk&id=<?= $nd->id ?>" class="btn btn-dark" onclick="return confirm('Bạn có chắc là muốn khóa không?')">Khóa tài khoản</a>
                        <?php else:?>
                            <a href="?action=mo_khoa_tk&id=<?= $nd->id ?>" class="btn btn-primary" onclick="return confirm('Bạn có chắc là muốn mở không?')">Mở tài khoản</a>
                        <?php endif;?>
                        <a href="?action=chi_tiet_nguoi_dung&id=<?= $nd->id ?>" class="btn btn-warning">Chi tiết</a>
                    </td>
                </tr>
            <?php endforeach;?> 

        </table>
    </div>

    <script>

        function tim(){
            const tu_khoa = document.getElementById("tu_khoa").value
            let ktra = true
            if(tu_khoa==""){
                ktra= false
                document.getElementById("loi").innerHTML = "Bạn chưa nhập từ khóa";
            }
            if(ktra){
                document.querySelector("form").submit()
            }

        }

        //thông báo 
        const khoa_thanh_cong = document.getElementById("khoa_thanh_cong")
        if(khoa_thanh_cong){
            setTimeout(()=>{
                khoa_thanh_cong.style.display = "none";
            },3000)
        }


    </script>

</body>
</html>
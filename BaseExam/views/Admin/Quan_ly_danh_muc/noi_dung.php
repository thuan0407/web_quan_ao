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
        form{
            width:50%;
            display:flex;
            margin:0 auto;
        }
        input{
            margin:20px;
            width:90%;
        }
        button{
            margin:20px;
        }
        .bao_loi{
            color:red;
            margin-left:20px;
        }
    </style>
</head>
<body>
    <div class="noi_dung_dieu_huong">

        <!-- Thông báo thêm thành công -->
        <?php if(!empty($_SESSION['them_thanh_cong'])):?>
            <div id="thong_bao_them_danh_muc" class="alert alert-success"><?= $_SESSION['them_thanh_cong'] ?></div>
            <?php unset($_SESSION['them_thanh_cong']); ?>
        <?php endif;?>

        <!-- Thông báo xóa thành công -->
        <?php if(!empty($_SESSION['xoa_thanh_cong'])):?>
            <div id="thong_bao_xoa_thanh_cong" class="alert alert-success"><?= $_SESSION['xoa_thanh_cong'] ?></div>
            <?php unset($_SESSION['xoa_thanh_cong']); ?>
        <?php endif;?>

        <!-- Thông báo khóa thành công -->
        <?php if(!empty($_SESSION['khoa_danh_muc'])):?>
            <div id="thong_bao_khoa_thanh_cong" class="alert alert-success"><?= $_SESSION['khoa_danh_muc'] ?></div>
            <?php unset($_SESSION['khoa_danh_muc']); ?>
        <?php endif;?>

        <!-- Thông báo mở khóa thành công -->
        <?php if(!empty($_SESSION['mo_khoa_danh_muc'])):?>
            <div id="thong_bao_mo_khoa_thanh_cong" class="alert alert-success"><?= $_SESSION['mo_khoa_danh_muc'] ?></div>
            <?php unset($_SESSION['mo_khoa_danh_muc']); ?>
        <?php endif;?>

        <!-- xoa_that_bai -->
        <?php if(!empty($_SESSION['xoa_that_bai'])):?>
            <div id="xoa_that_bai" class="alert alert-danger"><?= $_SESSION['xoa_that_bai'] ?></div>
            <?php unset($_SESSION['xoa_that_bai']); ?>
        <?php endif;?>

        
        <h2>Quản lý danh mục sản phẩm</h2>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="ten_danh_muc" class="form-control mb-3" id="ten_danh_muc" placeholder="Nhập tên danh mục mới">
            <button type="button" class="btn btn-success mb-3" onclick="kiem_tra()">+Thêm</button>
            <span class="bao_loi"></span>
        </form>

        <table class="table table-hover">
            <tr>
                <th>STT</th>
                <th>Tên danh mục</th>
                <th>Trang thái</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
            <?php $i =1; foreach($danh_sach_danh_muc as $ds_dm):?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $ds_dm->ten ?></td>
                    <td>
                        <?php if($ds_dm->trang_thai == 1):?>
                            <a href="#" class="btn btn-outline-success">Đang hoạt động</a>
                        <?php else:?>
                            <a href="#" class="btn btn-outline-danger">Ngưng hoạt động</a>
                        <?php endif;?>
                    </td>
                    <td><?= $ds_dm->ngay ?></td>
                    <td>
                        <a href="?action=xoa_danh_muc&id=<?= $ds_dm->id ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc là muốn xóa danh mục này không')">Xóa</a>

                        <?php if($ds_dm->trang_thai == 1):?>
                            <a href="?action=khoa_danh_muc&id=<?= $ds_dm->id ?>" class="btn btn-dark" onclick="return confirm('Bạn có chắc là muốn khóa danh mục này không')">Khóa</a>
                        <?php else: ?>
                            <a href="?action=mo_khoa_danh_muc&id=<?= $ds_dm->id ?>" class="btn btn-primary" onclick="return confirm('Bạn có chắc là muốn mở khóa danh mục này không')">Mở Khóa</a>
                        <?php endif;?>
                        

                        <a href="?action=sua_danh_muc&id=<?= $ds_dm->id ?>"class="btn btn-warning">Sửa</a>


                    </td>
                </tr>
            <?php endforeach ;?>

        </table>
    </div>

    <script>
        function kiem_tra(){
            const ten_danh_muc = document.getElementById('ten_danh_muc').value

            //biến kiểm tra
            let k_tra = true;

            //làm trống thông báo
            document.querySelector('.bao_loi').innerHTML = "";

            if(ten_danh_muc.length == ""){
                document.querySelector('.bao_loi').innerHTML  = "Bạn chưa nhập giữ liệu";
                k_tra = false;
            }else if(ten_danh_muc.length <2 || ten_danh_muc.length > 25){
                document.querySelector('.bao_loi').innerHTML  = "Số ký tự chỉ trong khoảng 2 - 25";
                k_tra = false;
            }

            if(k_tra){
                document.querySelector("form").submit()
            }
        }

        //thông báo
        const thongBao = document.getElementById('thong_bao_them_danh_muc');
        if (thongBao) {
            setTimeout(() => {
                thongBao.style.display = "none";
            }, 3000);
        }

        const thong_bao_xoa = document.getElementById('thong_bao_xoa_thanh_cong');
        if (thong_bao_xoa) {
            setTimeout(() => {
                thong_bao_xoa.style.display = "none";
            }, 3000);
        }

        const thong_bao_khoa = document.getElementById('thong_bao_khoa_thanh_cong');
        if (thong_bao_khoa) {
            setTimeout(() => {
                thong_bao_khoa.style.display = "none";
            }, 3000);
        }

        const thong_bao_mo_khoa = document.getElementById('thong_bao_mo_khoa_thanh_cong');
        if (thong_bao_mo_khoa) {
            setTimeout(() => {
                thong_bao_mo_khoa.style.display = "none";
            }, 3000);
        }

        const xoa_that_bai = document.getElementById('xoa_that_bai');
        if (xoa_that_bai) {
            setTimeout(() => {
                xoa_that_bai.style.display = "none";
            }, 5000);
        }
    </script>
</body>
</html>
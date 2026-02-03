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
            display: flex;
            padding:20px;
            width :90%;
        }
        form button{
            height:50px;
            margin:0px 10px;
        }
        form input{
            height:50px;
        }
        span{
            color:red;
        }
        .giam_gia{
            color:red;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="noi_dung_dieu_huong">

    <!-- // thông báo khóa thành công sản phẩm -->
    <?php if(!empty($_SESSION['khoa_thanh_cong']) || !empty($_SESSION['thong_bao_xoa'])):?>
        <div id="khoa_sp" class="alert alert-success"><?= $_SESSION['khoa_thanh_cong']??'' ?><?= $_SESSION['thong_bao_xoa']??'' ?></div>
        <?php unset($_SESSION['khoa_thanh_cong']) ?>
        <?php unset($_SESSION['thong_bao_xoa']) ?>
    <?php endif ;?>

    <!-- // thông báo mở khóa thành công sản phẩm -->
    <?php if(!empty($_SESSION['mo_khoa_thanh_cong'])):?>
        <div id="mo_khoa_sp" class="alert alert-success"><?= $_SESSION['mo_khoa_thanh_cong'] ?></div>
        <?php unset($_SESSION['mo_khoa_thanh_cong']) ?>
    <?php endif ;?>

    <!-- // thông báo xóa thất bại -->
    <?php if(!empty($_SESSION['thong_bao_loi'])):?>
        <div id="loi" class="alert alert-danger"><?= $_SESSION['thong_bao_loi'] ?></div>
        <?php unset($_SESSION['thong_bao_loi']) ?>
    <?php endif ;?>

    <h2>Quản lý sản phẩm</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <input type="text" id="tu_khoa" name="tu_khoa" class="form-control mb-3" placeholder="Nhập tên sản phẩm hoặc tên danh mục">
        <span id="loi"><?= $loi ?></span>
        <button class="btn btn-primary" onclick="tim()" type="button">Tìm</button>
    </form>

    <a href="?action=them_san_pham" class="btn btn-success mb-3">++Thêm</a>

        <table class="table table-hover">
            <tr>
                <th>STT</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục sản phẩm</th>
                <th>Giảm giá</th>
                <th>Trang thai</th>
                <th>Hành động</th>
            </tr>

            <?php $i =1;
             foreach($danh_sach_sp as $sp):?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td>
                        <img src="<?= BASE_ASSETS_UPLOADS_IA.$sp->anh ?>" alt="" width="100">
                    </td>
                    <td><?= $sp->ten ?></td>
                    <td><?= $sp->ten_danh_muc ?></td>
                    <td>
                        <span class="giam_gia"><?= number_format($sp->giam_gia,0,',','.') ?>VND</span>
                    </td>
                    
                    <td>
                        <?php if($sp->trang_thai ==1):?>
                            <p class="btn btn-outline-success">Đang hoạt động</p>
                        <?php else:?>
                            <p class="btn btn-outline-danger">Ngưng hoạt động</p>
                        <?php endif;?>
                    </td>
                    <td>
                        <a href="?action=xoa_san_pham&id=<?= $sp->id ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc là muốn xóa nhân viên này không?')">Xóa</a>

                        <?php  if($sp->trang_thai ==1):?>
                           <a href="?action=khoa_sp&id=<?= $sp->id ?>" class="btn btn-primary" onclick="return confirm('Bạn có chắc là muốn khóa sản phẩm này không?')">Khóa</a>
                        <?php else:?>
                            <a href="?action=mo_khoa_sp&id=<?= $sp->id ?>" class="btn btn-dark" onclick="return confirm('Bạn có chắc là muốn mở khóa sản phẩm này không?')">Mở Khóa</a>
                        <?php endif;?>

                        <a href="?action=chi_tiet_sp&id=<?= $sp->id ?>" class="btn btn-warning" >Xem chi tiết</a>
                        <a href="?action=mau&id=<?= $sp->id ?>" class="btn btn-dark" >Thêm</a>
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
        // thông báo
        const tb_khoa_sp = document.getElementById("khoa_sp");
        if(tb_khoa_sp){
            setTimeout(()=>{
                tb_khoa_sp.style.display = "none";
            },3000);
        }

        const tb_mo_khoa_sp = document.getElementById("mo_khoa_sp");
        if(tb_mo_khoa_sp){
            setTimeout(()=>{
                tb_mo_khoa_sp.style.display = "none";
            },3000);
        }

        const loi = document.getElementById("loi");
        if(loi){
            setTimeout(()=>{
                loi.style.display = "none";
            },5000);
        }
    </script>

</body>
</html>